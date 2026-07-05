<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">
            Dashboard
        </h2>
    </x-slot>

    <style>
        .dash-wrap {
            max-width: 1200px;
            margin: 0 auto;
            padding: 1.5rem 1rem 3rem;
            font-family: inherit;
        }

        /* ---------- Stat cards ---------- */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.25rem;
            margin-bottom: 2rem;
        }
        @media (max-width: 992px) {
            .stat-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 576px) {
            .stat-grid { grid-template-columns: 1fr; }
        }

        .stat-card {
            border-radius: 18px;
            padding: 1.5rem;
            color: #fff;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 14px rgba(0,0,0,.08);
            transition: transform .2s ease, box-shadow .2s ease;
        }
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 14px 28px rgba(0,0,0,.16);
        }
        .stat-card::after {
            content: "";
            position: absolute;
            right: -30px;
            top: -30px;
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: rgba(255,255,255,.12);
        }
        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.25rem;
            position: relative;
            z-index: 2;
        }
        .stat-icon {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            background: rgba(255,255,255,.22);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
        }
        .stat-number {
            font-size: 2.25rem;
            font-weight: 800;
            line-height: 1;
            margin-bottom: .35rem;
            position: relative;
            z-index: 2;
        }
        .stat-label {
            font-size: .85rem;
            font-weight: 500;
            opacity: .9;
            text-transform: uppercase;
            letter-spacing: .4px;
            position: relative;
            z-index: 2;
        }

        .stat-projects  { background: linear-gradient(135deg, #4338ca, #6366f1); }
        .stat-tasks     { background: linear-gradient(135deg, #0369a1, #38bdf8); }
        .stat-completed { background: linear-gradient(135deg, #15803d, #22c55e); }
        .stat-pending   { background: linear-gradient(135deg, #b45309, #fbbf24); }

        /* ---------- Panels ---------- */
        .panel-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.25rem;
        }
        @media (max-width: 900px) {
            .panel-grid { grid-template-columns: 1fr; }
        }

        .panel {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 2px 12px rgba(0,0,0,.06);
            overflow: hidden;
        }
        .panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1.1rem 1.4rem;
            border-bottom: 1px solid #f1f1f4;
        }
        .panel-header .title {
            font-weight: 700;
            font-size: 1rem;
            display: flex;
            align-items: center;
            gap: .6rem;
            color: #1f2937;
        }
        .panel-header .title .dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
        }
        .panel-header .count {
            font-size: .75rem;
            font-weight: 700;
            padding: .25rem .65rem;
            border-radius: 20px;
        }
        .count-projects { background: #eef2ff; color: #4338ca; }
        .count-tasks    { background: #e0f2fe; color: #0369a1; }

        .panel-body { padding: .5rem 0; }
        .panel-item {
            display: flex;
            align-items: center;
            gap: .85rem;
            padding: .8rem 1.4rem;
            border-bottom: 1px solid #f6f6f8;
            transition: background .15s ease;
        }
        .panel-item:last-child { border-bottom: none; }
        .panel-item:hover { background: #fafbff; }
        .panel-item .bullet {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            flex-shrink: 0;
        }
        .panel-item .text {
            font-size: .92rem;
            color: #374151;
        }

        .empty-state {
            text-align: center;
            padding: 2.5rem 1rem;
            color: #9ca3af;
        }
        .empty-state .icon {
            font-size: 2rem;
            margin-bottom: .5rem;
        }
        .empty-state .msg { font-size: .9rem; }
    </style>

    <div class="dash-wrap">

        <div class="stat-grid">

            <div class="stat-card stat-projects">
                <div class="stat-top">
                    <div class="stat-icon"><i class="bi bi-kanban"></i></div>
                </div>
                <div class="stat-number">{{ $projects }}</div>
                <div class="stat-label">Total Projects</div>
            </div>

            <div class="stat-card stat-tasks">
                <div class="stat-top">
                    <div class="stat-icon"><i class="bi bi-list-check"></i></div>
                </div>
                <div class="stat-number">{{ $tasks }}</div>
                <div class="stat-label">Total Tasks</div>
            </div>

            <div class="stat-card stat-completed">
                <div class="stat-top">
                    <div class="stat-icon"><i class="bi bi-check-circle"></i></div>
                </div>
                <div class="stat-number">{{ $completed }}</div>
                <div class="stat-label">Completed</div>
            </div>

            <div class="stat-card stat-pending">
                <div class="stat-top">
                    <div class="stat-icon"><i class="bi bi-hourglass-split"></i></div>
                </div>
                <div class="stat-number">{{ $pending }}</div>
                <div class="stat-label">Pending</div>
            </div>

        </div>

        <div class="panel-grid">

            <div class="panel">
                <div class="panel-header">
                    <div class="title">
                        <span class="dot" style="background:#4338ca;"></span>
                        Recent Projects
                    </div>
                    <span class="count count-projects">{{ count($recentProjects) }}</span>
                </div>
                <div class="panel-body">
                    @forelse($recentProjects as $project)
                        <div class="panel-item">
                            <span class="bullet" style="background:#4338ca;"></span>
                            <span class="text">{{ $project->name }}</span>
                        </div>
                    @empty
                        <div class="empty-state">
                            <div class="icon"><i class="bi bi-inbox"></i></div>
                            <div class="msg">No projects found.</div>
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="panel">
                <div class="panel-header">
                    <div class="title">
                        <span class="dot" style="background:#0369a1;"></span>
                        Recent Tasks
                    </div>
                    <span class="count count-tasks">{{ count($recentTasks) }}</span>
                </div>
                <div class="panel-body">
                    @forelse($recentTasks as $task)
                        <div class="panel-item">
                            <span class="bullet" style="background:#0369a1;"></span>
                            <span class="text">{{ $task->title }}</span>
                        </div>
                    @empty
                        <div class="empty-state">
                            <div class="icon"><i class="bi bi-inbox"></i></div>
                            <div class="msg">No tasks found.</div>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</x-app-layout>