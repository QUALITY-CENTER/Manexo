<?php
// Script à usage unique : formulaire public « Recrutement Informatique » + groupe + catégorie.
// Lancement : php artisan tinker scripts/creer-formulaire-recrutement-it.php

use App\Enums\FormStatus;
use App\Helpers\CacheHelper;
use App\Models\Form;
use App\Models\FormField;
use App\Models\Organization;
use App\Models\Scopes\OrganizationScope;
use App\Models\TicketCategory;
use App\Models\TicketGroup;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

$orgKey = 'recrutement-quality-center';                          // nom exact, slug ou id de l'organisation ; vide = la seule organisation existante
$name = 'Recrutement Informatique';    // nom du formulaire, du groupe et de la catégorie
$slug = Str::slug($name);              // adresse publique : /f/<slug>

$org = $orgKey !== ''
    ? (Organization::where('slug', $orgKey)->first() ?? Organization::whereRaw('lower(name) = ?', [mb_strtolower($orgKey)])->first() ?? (ctype_digit($orgKey) ? Organization::find((int) $orgKey) : null))
    : (Organization::count() === 1 ? Organization::first() : null);

if (! $org) {
    echo "ERREUR : organisation introuvable ou ambiguë. Renseignez \$orgKey. Organisations : "
        .Organization::pluck('slug', 'id')->toJson().PHP_EOL;

    return;
}

$existing = Form::withoutGlobalScope(OrganizationScope::class)->withTrashed()->where('slug', $slug)->first();
if ($existing) {
    echo "ARRÊT : le slug « {$slug} » est déjà utilisé par le formulaire « {$existing->name} » (id {$existing->id}). Rien n'a été créé.".PHP_EOL;

    return;
}

$fields = [
    ['linkedin', 'Page LinkedIn', 'text', ['placeholder' => 'https://www.linkedin.com/in/…']],
    ['github', 'Page GitHub', 'text', ['placeholder' => 'https://github.com/…']],
    ['telephone', 'Numéro de téléphone', 'text', []],
    ['postes', 'Quels sont les postes qui vous intéressent ?', 'checkbox', ['options' => [
        'Ingénieur Réseau et Système',
        'Développeur Back-end maîtrisant NestJS',
        'Développeur Front-end maîtrisant Angular',
    ]]],
    ['cv', 'Joignez votre CV', 'file', ['accept' => '.pdf', 'help_text' => 'Importez 1 fichier PDF. 10 Mo max.']],
    ['presentation', 'Parlez-nous de vous', 'textarea', []],
    ['realisations', 'Vos réalisations ou votre portfolio', 'textarea', ['help_text' => 'Mettez une URL ou plusieurs.']],
    ['culture_geek', 'Votre culture geek en court ?', 'textarea', ['help_text' => 'Quels mangas regardez-vous ? Quelle est votre culture mème ? Hobbies, etc.']],
];

DB::transaction(function () use ($org, $name, $slug, $fields) {
    $groupSlug = Str::slug($name);

    // Le groupe porte le nom du formulaire : c'est lui qui reçoit les tickets de candidature.
    $group = TicketGroup::withoutGlobalScope(OrganizationScope::class)
        ->where('organization_id', $org->id)->where('slug', $groupSlug)->first()
        ?? TicketGroup::withoutGlobalScope(OrganizationScope::class)->create([
            'organization_id' => $org->id,
            'name' => $name,
            'slug' => $groupSlug,
            'is_active' => true,
            'sort_order' => (int) TicketGroup::withoutGlobalScope(OrganizationScope::class)
                ->where('organization_id', $org->id)->max('sort_order') + 1,
        ]);

    $category = TicketCategory::withoutGlobalScope(OrganizationScope::class)
        ->where('organization_id', $org->id)->where('slug', $groupSlug)->first()
        ?? TicketCategory::withoutGlobalScope(OrganizationScope::class)->create([
            'organization_id' => $org->id,
            'name' => $name,
            'slug' => $groupSlug,
            'is_active' => true,
            'default_ticket_group_id' => $group->id,
        ]);

    $form = Form::withoutGlobalScope(OrganizationScope::class)->create([
        'organization_id' => $org->id,
        'name' => $name,
        'slug' => $slug,
        'description' => 'Candidatures aux postes informatiques.',
        'status' => FormStatus::Published,
        'is_public' => true,
        'creates_ticket' => true,
        'ticket_category_id' => $category->id,
        'public_title' => $name,
        'public_description' => 'Postulez à l\'un de nos postes informatiques. Les champs marqués d\'un astérisque sont obligatoires.',
        'public_thank_you' => 'Merci, votre candidature a bien été envoyée. Nous revenons vers vous rapidement.',
        'current_version' => 1,
    ]);

    foreach ($fields as $i => [$key, $label, $type, $config]) {
        FormField::create([
            'form_id' => $form->id,
            'key' => $key,
            'label' => $label,
            'type' => $type,
            'required' => true,
            'configuration' => $config ?: (object) [],
            'sort_order' => ($i + 1) * 10,
            'form_version' => 1,
        ]);
    }
});

CacheHelper::invalidateForms((int) $org->id);
CacheHelper::invalidateTicketGroups((int) $org->id);
CacheHelper::invalidateCategories((int) $org->id);

echo "OK : formulaire « {$name} » créé pour « {$org->name} » avec son groupe et sa catégorie.".PHP_EOL;
echo 'URL publique : '.url('/f/'.$slug).PHP_EOL;
