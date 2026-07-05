<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My Projects') }}
        </h2>
    </x-slot>

    <style>
        .projects-wrap {
            max-width: 1200px;
            margin: 0 auto;
            padding: 1.5rem 1rem 3rem;
        }

        .alert-modern {
            border: none;
            border-radius: 12px;
            background: #ecfdf5;
            color: #065f46;
            padding: .9rem 1.2rem;
            display: flex;
            align-items: center;
            gap: .6rem;
            margin-bottom: 1.5rem;
            font-weight: 500;
        }
        .alert-modern i { font-size: 1.1rem; }
        .alert-modern .btn-close { margin-left: auto; }

        .page-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            gap: 1rem;
        }
        .page-toolbar h4 {
            margin: 0;
            font-weight: 700;
            font-size: 1.4rem;
            color: #1f2937;
            display: flex;
            align-items: center;
            gap: .6rem;
        }
        .page-toolbar .count-badge {
            background: #eef2ff;
            color: #4338ca;
            font-size: .8rem;
            font-weight: 700;
            padding: .25rem .7rem;
            border-radius: 20px;
        }
        .btn-new {
            background: linear-gradient(135deg, #4338ca, #6366f1);
            color: #fff;
            border: none;
            padding: .6rem 1.2rem;
            border-radius: 10px;
            font-weight: 600;
            font-size: .9rem;
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            text-decoration: none;
            box-shadow: 0 3px 10px rgba(67,56,202,.25);
            transition: transform .15s ease, box-shadow .15s ease;
        }
        .btn-new:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(67,56,202,.35);
            color: #fff;
        }

        /* ---------- Card panel ---------- */
        .projects-panel {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 2px 12px rgba(0,0,0,.06);
            overflow: hidden;
        }

        table.projects-table {
            width: 100%;
            border-collapse: collapse;
        }
        table.projects-table thead th {
            background: #f9fafb;
            color: #6b7280;
            font-size: .75rem;
            text-transform: uppercase;
            letter-spacing: .5px;
            font-weight: 700;
            padding: .9rem 1.2rem;
            border-bottom: 1px solid #eef0f3;
            text-align: left;
        }
        table.projects-table tbody td {
            padding: 1rem 1.2rem;
            border-bottom: 1px solid #f2f3f6;
            font-size: .92rem;
            color: #374151;
            vertical-align: middle;
        }
        table.projects-table tbody tr:last-child td { border-bottom: none; }
        table.projects-table tbody tr {
            transition: background .15s ease;
        }
        table.projects-table tbody tr:hover {
            background: #fafbff;
        }
        .project-name {
            font-weight: 600;
            color: #1f2937;
        }

        /* ---------- Status badges ---------- */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            padding: .3rem .75rem;
            border-radius: 20px;
            font-size: .78rem;
            font-weight: 600;
            text-transform: capitalize;
        }
        .status-badge .dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
        }
        .status-completed { background: #ecfdf5; color: #15803d; }
        .status-completed .dot { background: #22c55e; }

        .status-in_progress, .status-in-progress, .status-ongoing {
            background: #eff6ff; color: #1d4ed8;
        }
        .status-in_progress .dot, .status-in-progress .dot, .status-ongoing .dot { background: #3b82f6; }

        .status-pending, .status-not_started, .status-not-started {
            background: #fffbeb; color: #b45309;
        }
        .status-pending .dot, .status-not_started .dot, .status-not-started .dot { background: #f59e0b; }

        .status-cancelled, .status-on_hold, .status-on-hold {
            background: #fef2f2; color: #b91c1c;
        }
        .status-cancelled .dot, .status-on_hold .dot, .status-on-hold .dot { background: #ef4444; }

        .status-default { background: #f3f4f6; color: #4b5563; }
        .status-default .dot { background: #9ca3af; }

        /* ---------- Action buttons ---------- */
        .actions-cell {
            display: flex;
            gap: .4rem;
            flex-wrap: nowrap;
        }
        .btn-action {
            border: none;
            padding: .4rem .7rem;
            border-radius: 8px;
            font-size: .8rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            text-decoration: none;
            cursor: pointer;
            transition: opacity .15s ease;
        }
        .btn-action:hover { opacity: .85; }
        .btn-view   { background: #e0f2fe; color: #0369a1; }
        .btn-edit   { background: #fef3c7; color: #92400e; }
        .btn-delete { background: #fee2e2; color: #b91c1c; }

        /* ---------- Empty state ---------- */
        .empty-state {
            text-align: center;
            padding: 4rem 1.5rem;
        }
        .empty-state .icon {
            font-size: 3rem;
            color: #d1d5db;
            margin-bottom: 1rem;
        }
        .empty-state h5 {
            color: #4b5563;
            font-weight: 600;
            margin-bottom: 1.25rem;
        }

        @media (max-width: 768px) {
            table.projects-table thead { display: none; }
            table.projects-table, table.projects-table tbody, table.projects-table tr, table.projects-table td {
                display: block;
                width: 100%;
            }
            table.projects-table tbody tr {
                padding: 1rem 1.2rem;
                border-bottom: 8px solid #f4f5f9;
            }
            table.projects-table tbody td {
                border: none;
                padding: .35rem 0;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }
            table.projects-table tbody td::before {
                content: attr(data-label);
                font-weight: 700;
                color: #9ca3af;
                font-size: .72rem;
                text-transform: uppercase;
                letter-spacing: .4px;
            }
            .actions-cell { justify-content: flex-end; }
        }
    </style>

    <div class="projects-wrap">

        @if(session('success'))
            <div class="alert-modern">
                <i class="bi bi-check-circle-fill"></i>
                <span>{{ session('success') }}</span>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="page-toolbar">
            <h4>
                My Projects
                <span class="count-badge">{{ $projects->count() }}</span>
            </h4>

            <a href="{{ route('projects.create') }}" class="btn-new">
                <i class="bi bi-plus-lg"></i> New Project
            </a>
            <form method="GET" action="{{ route('projects.index') }}" class="mb-3">

                <div class="input-group">

                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Search projects..."
                        value="{{ request('search') }}">

                    <button class="btn btn-primary">
                        Search
                    </button>

                </div>

            </form>
        </div>

        <div class="projects-panel">
            @if($projects->total())
                <table class="projects-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Status</th>
                            <th>Start Date</th>
                            <th>Due Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($projects as $project)
                            @php
                                $statusKey = strtolower(str_replace(' ', '_', $project->status));
                                $statusClass = match(true) {
                                    str_contains($statusKey, 'complete') => 'status-completed',
                                    str_contains($statusKey, 'progress') || str_contains($statusKey, 'ongoing') => 'status-in_progress',
                                    str_contains($statusKey, 'pending') || str_contains($statusKey, 'not_start') => 'status-pending',
                                    str_contains($statusKey, 'cancel') || str_contains($statusKey, 'hold') => 'status-cancelled',
                                    default => 'status-default',
                                };
                            @endphp
                            <tr>
                                <td data-label="Name">
                                    <span class="project-name">{{ $project->name }}</span>
                                </td>
                                <td data-label="Status">
                                    <span class="status-badge {{ $statusClass }}">
                                        <span class="dot"></span>
                                        {{ str_replace('_', ' ', $project->status) }}
                                    </span>
                                </td>
                                <td data-label="Start Date">{{ $project->start_date }}</td>
                                <td data-label="Due Date">{{ $project->due_date }}</td>
                                <td data-label="Actions">
                                    <div class="actions-cell">
                                        <a href="{{ route('projects.show', $project) }}" class="btn-action btn-view">
                                            <i class="bi bi-eye"></i> View
                                        </a>
                                        <a href="{{ route('projects.edit', $project) }}" class="btn-action btn-edit">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>
                                        <form action="{{ route('projects.destroy', $project) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="btn-action btn-delete"
                                                    onclick="return confirm('Are you sure you want to delete this project?')">
                                                <i class="bi bi-trash"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="d-flex justify-content-center mt-4">
                    {{ $projects->withQueryString()->links() }}
                </div>
            @else
                <div class="empty-state">
                    <div class="icon"><i class="bi bi-folder2-open"></i></div>
                    <h5>No projects found</h5>
                    
                </div>
            @endif
        </div>

    </div>
</x-app-layout>