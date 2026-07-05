<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $project->name }}
        </h2>
    </x-slot>

    <style>
        .show-wrap {
            max-width: 1100px;
            margin: 0 auto;
            padding: 1.5rem 1rem 3rem;
        }

        /* ---------- Project detail card ---------- */
        .project-hero {
            background: linear-gradient(135deg, #4338ca, #6366f1);
            border-radius: 18px;
            padding: 2rem;
            color: #fff;
            margin-bottom: 1.75rem;
            position: relative;
            overflow: hidden;
        }
        .project-hero::after {
            content: "";
            position: absolute;
            right: -40px;
            top: -40px;
            width: 180px;
            height: 180px;
            border-radius: 50%;
            background: rgba(255,255,255,.1);
        }
        .project-hero-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 1rem;
            position: relative;
            z-index: 2;
        }
        .project-hero h4 {
            font-size: 1.5rem;
            font-weight: 800;
            margin-bottom: .5rem;
        }
        .project-hero p.desc {
            opacity: .9;
            font-size: .92rem;
            max-width: 600px;
            margin-bottom: 0;
        }
        .hero-status-badge {
            background: rgba(255,255,255,.22);
            padding: .35rem .9rem;
            border-radius: 20px;
            font-size: .8rem;
            font-weight: 700;
        }
        .hero-meta {
            display: flex;
            gap: 2rem;
            margin-top: 1.5rem;
            position: relative;
            z-index: 2;
            flex-wrap: wrap;
        }
        .hero-meta .meta-item {
            display: flex;
            align-items: center;
            gap: .5rem;
            font-size: .85rem;
            opacity: .95;
        }
        .hero-meta .meta-item i { font-size: 1rem; }

        /* ---------- Tasks section ---------- */
        .section-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.25rem;
            flex-wrap: wrap;
            gap: 1rem;
        }
        .section-toolbar h4 {
            margin: 0;
            font-weight: 700;
            font-size: 1.2rem;
            color: #1f2937;
        }
        .btn-add-task {
            background: linear-gradient(135deg, #4338ca, #6366f1);
            color: #fff;
            border: none;
            padding: .6rem 1.2rem;
            border-radius: 10px;
            font-weight: 600;
            font-size: .88rem;
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            text-decoration: none;
            box-shadow: 0 3px 10px rgba(67,56,202,.25);
            transition: transform .15s ease, box-shadow .15s ease;
        }
        .btn-add-task:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(67,56,202,.35);
            color: #fff;
        }

        /* ---------- Task stat cards ---------- */
        .task-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.1rem;
            margin-bottom: 1.75rem;
        }
        @media (max-width: 640px) {
            .task-stats { grid-template-columns: 1fr; }
        }
        .task-stat-card {
            background: #fff;
            border-radius: 14px;
            padding: 1.25rem;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,.05);
            border-top: 3px solid transparent;
        }
        .task-stat-card h3 {
            font-size: 1.8rem;
            font-weight: 800;
            margin-bottom: .15rem;
        }
        .task-stat-card p {
            margin: 0;
            font-size: .8rem;
            color: #9ca3af;
            text-transform: uppercase;
            letter-spacing: .4px;
            font-weight: 600;
        }
        .stat-total { border-top-color: #6366f1; }
        .stat-total h3 { color: #4338ca; }
        .stat-done { border-top-color: #22c55e; }
        .stat-done h3 { color: #15803d; }
        .stat-wait { border-top-color: #f59e0b; }
        .stat-wait h3 { color: #b45309; }

        /* ---------- Task table ---------- */
        .task-panel {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 2px 12px rgba(0,0,0,.06);
            overflow: hidden;
        }
        table.task-table {
            width: 100%;
            border-collapse: collapse;
        }
        table.task-table thead th {
            background: #f9fafb;
            color: #6b7280;
            font-size: .73rem;
            text-transform: uppercase;
            letter-spacing: .5px;
            font-weight: 700;
            padding: .9rem 1.2rem;
            border-bottom: 1px solid #eef0f3;
            text-align: left;
        }
        table.task-table tbody td {
            padding: .95rem 1.2rem;
            border-bottom: 1px solid #f2f3f6;
            font-size: .9rem;
            color: #374151;
            vertical-align: middle;
        }
        table.task-table tbody tr:last-child td { border-bottom: none; }
        table.task-table tbody tr:hover { background: #fafbff; }
        .task-title { font-weight: 600; color: #1f2937; }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            padding: .3rem .75rem;
            border-radius: 20px;
            font-size: .76rem;
            font-weight: 600;
        }
        .status-badge .dot { width: 7px; height: 7px; border-radius: 50%; }
        .badge-pending { background: #fffbeb; color: #b45309; }
        .badge-pending .dot { background: #f59e0b; }
        .badge-progress { background: #eff6ff; color: #1d4ed8; }
        .badge-progress .dot { background: #3b82f6; }
        .badge-completed { background: #ecfdf5; color: #15803d; }
        .badge-completed .dot { background: #22c55e; }

        .actions-cell {
            display: flex;
            gap: .4rem;
        }
        .btn-action {
            border: none;
            padding: .4rem .7rem;
            border-radius: 8px;
            font-size: .78rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            text-decoration: none;
            cursor: pointer;
            transition: opacity .15s ease;
        }
        .btn-action:hover { opacity: .85; }
        .btn-edit { background: #fef3c7; color: #92400e; }
        .btn-delete { background: #fee2e2; color: #b91c1c; }

        .empty-tasks {
            text-align: center;
            padding: 3rem 1.5rem;
            color: #9ca3af;
        }
        .empty-tasks .icon { font-size: 2.5rem; margin-bottom: .75rem; color: #d1d5db; }

        @media (max-width: 700px) {
            table.task-table thead { display: none; }
            table.task-table, table.task-table tbody, table.task-table tr, table.task-table td {
                display: block;
                width: 100%;
            }
            table.task-table tbody tr {
                padding: 1rem 1.2rem;
                border-bottom: 8px solid #f4f5f9;
            }
            table.task-table tbody td {
                border: none;
                padding: .35rem 0;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }
            table.task-table tbody td::before {
                content: attr(data-label);
                font-weight: 700;
                color: #9ca3af;
                font-size: .7rem;
                text-transform: uppercase;
            }
            .actions-cell { justify-content: flex-end; }
        }
    </style>

    <div class="show-wrap">

        <div class="project-hero">
            <div class="project-hero-top">
                <div>
                    <h4>{{ $project->name }}</h4>
                    <p class="desc">{{ $project->description }}</p>
                </div>
                <span class="hero-status-badge">{{ $project->status }}</span>
            </div>
            <div class="hero-meta">
                <div class="meta-item"><i class="bi bi-calendar-event"></i> Start: {{ $project->start_date }}</div>
                <div class="meta-item"><i class="bi bi-calendar-check"></i> Due: {{ $project->due_date }}</div>
            </div>
        </div>

        <div class="section-toolbar">
            <h4>Tasks</h4>
            <a href="{{ route('projects.tasks.create', $project) }}" class="btn-add-task">
                <i class="bi bi-plus-lg"></i> Add Task
            </a>
        </div>

        @if($project->tasks->count())

            <div class="task-stats">
                <div class="task-stat-card stat-total">
                    <h3>{{ $project->tasks->count() }}</h3>
                    <p>Total Tasks</p>
                </div>
                <div class="task-stat-card stat-done">
                    <h3>{{ $project->tasks->where('status','Completed')->count() }}</h3>
                    <p>Completed</p>
                </div>
                <div class="task-stat-card stat-wait">
                    <h3>{{ $project->tasks->where('status','Pending')->count() }}</h3>
                    <p>Pending</p>
                </div>
            </div>

            <div class="task-panel">
                <table class="task-table">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Status</th>
                            <th>Due Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($project->tasks as $task)
                            <tr>
                                <td data-label="Title">
                                    <span class="task-title">{{ $task->title }}</span>
                                </td>
                                <td data-label="Status">
                                    @if($task->status == 'Pending')
                                        <span class="status-badge badge-pending"><span class="dot"></span>Pending</span>
                                    @elseif($task->status == 'In Progress')
                                        <span class="status-badge badge-progress"><span class="dot"></span>In Progress</span>
                                    @else
                                        <span class="status-badge badge-completed"><span class="dot"></span>Completed</span>
                                    @endif
                                </td>
                                <td data-label="Due Date">{{ $task->due_date }}</td>
                                <td data-label="Actions">
                                    <div class="actions-cell">
                                        <a href="{{ route('projects.tasks.edit', [$project, $task]) }}" class="btn-action btn-edit">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>
                                        <form action="{{ route('projects.tasks.destroy', [$project, $task]) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-action btn-delete" onclick="return confirm('Delete this task?')">
                                                <i class="bi bi-trash"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        @else
            <div class="task-panel">
                <div class="empty-tasks">
                    <div class="icon"><i class="bi bi-clipboard-x"></i></div>
                    <p>No tasks added yet.</p>
                </div>
            </div>
        @endif

    </div>
</x-app-layout>