<?php

return [
    'title' => 'Daily Report',
    'subtitle' => 'Daily summary of ticket activity and performance indicators',

    // Header / Filters
    'date' => 'Date',
    'filter_group' => 'Group',
    'filter_agent' => 'Agent',
    'filter_category' => 'Category',
    'filter_priority' => 'Priority',
    'all' => 'All',
    'no_group' => 'No group',
    'export_csv' => 'Export CSV',
    'reset_filters' => 'Reset',

    // KPI cards
    'created_today' => 'Created today',
    'resolved_today' => 'Resolved / Closed',
    'avg_first_response' => 'Avg. first response',
    'avg_resolution_time' => 'Avg. resolution time',
    'hours_short' => 'h',
    'minutes_short' => 'min',
    'na' => 'N/A',

    // Backlog
    'backlog' => 'Current backlog',
    'open' => 'Open',
    'in_progress' => 'In Progress',
    'pending' => 'Pending',

    // Status changes
    'status_changes' => 'Status changes (day)',
    'status_changes_hint' => 'Number of transitions to each status during the day.',
    'status_changes_unit' => 'changes',

    // At risk
    'at_risk' => 'At-risk tickets',
    'at_risk_empty' => 'No at-risk tickets for this date.',
    'overdue' => 'Overdue',
    'due_soon' => '< 24h',
    'reference' => 'Ref.',
    'subject' => 'Subject',
    'group' => 'Group',
    'priority' => 'Priority',
    'assignees' => 'Assignees',
    'due_date' => 'Due date',
    'status' => 'Status',
    'no_assignee' => 'Unassigned',
    'no_group_label' => '—',
    'no_priority' => '—',

    // Active tickets tabs
    'active_tickets' => 'Active tickets',
    'tab_in_progress' => 'In Progress',
    'tab_pending' => 'Pending',
    'tab_all_active' => 'All active',
    'active_empty' => 'No active tickets for these criteria.',
    'created_at' => 'Created',
    'updated_at' => 'Updated',

    // Agent performance
    'agent_performance' => 'Agent performance (day)',
    'agent' => 'Agent',
    'handled' => 'Handled',
    'resolved' => 'Resolved',
    'no_agent_data' => 'No agent activity for this date.',

    // Distribution
    'distribution' => 'Distribution',
    'by_category' => 'By category',
    'by_priority' => 'By priority',
    'count' => 'Count',
    'no_category' => 'No category',

    // Day summary
    'day_summary' => 'Day summary',
    'created_total' => 'Created (total)',
    'created_open' => 'Created → Open',
    'created_in_progress' => 'Created → In Progress',
    'created_pending' => 'Created → Pending',
    'created_resolved' => 'Created → Resolved',
    'created_closed' => 'Created → Closed',
    'resolved_closed_today' => 'Resolved/Closed today',

    // Export
    'export_title' => 'Daily Report',
    'export_date' => 'Date',
    'export_section_summary' => '--- SUMMARY ---',
    'export_section_at_risk' => '--- AT-RISK TICKETS ---',
    'export_section_active' => '--- ACTIVE TICKETS ---',
    'export_risk_type' => 'Risk type',
];
