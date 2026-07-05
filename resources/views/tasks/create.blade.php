<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Create Task
        </h2>
    </x-slot>

    <style>
        .form-wrap {
            max-width: 720px;
            margin: 0 auto;
            padding: 1.5rem 1rem 3rem;
        }

        .project-context {
            display: flex;
            align-items: center;
            gap: .6rem;
            background: #eef2ff;
            color: #4338ca;
            padding: .7rem 1.1rem;
            border-radius: 12px;
            font-size: .85rem;
            font-weight: 600;
            margin-bottom: 1.25rem;
        }
        .project-context i { font-size: 1rem; }

        .form-panel {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 2px 12px rgba(0,0,0,.06);
            overflow: hidden;
        }

        .form-panel-header {
            display: flex;
            align-items: center;
            gap: .75rem;
            padding: 1.5rem 2rem;
            border-bottom: 1px solid #f1f2f5;
        }
        .form-panel-header .icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: linear-gradient(135deg, #0369a1, #38bdf8);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }
        .form-panel-header h3 {
            margin: 0;
            font-weight: 700;
            font-size: 1.15rem;
            color: #1f2937;
        }
        .form-panel-header p {
            margin: 0;
            font-size: .85rem;
            color: #9ca3af;
        }

        .form-body { padding: 2rem; }

        .field-group { margin-bottom: 1.4rem; }
        .field-group label {
            display: block;
            font-weight: 600;
            font-size: .85rem;
            color: #374151;
            margin-bottom: .4rem;
        }
        .field-group label .req { color: #ef4444; }

        .field-control {
            width: 100%;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: .65rem .9rem;
            font-size: .92rem;
            color: #1f2937;
            background: #fafbfc;
            transition: border-color .15s ease, box-shadow .15s ease, background .15s ease;
        }
        .field-control:focus {
            outline: none;
            border-color: #38bdf8;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(56,189,248,.18);
        }
        textarea.field-control {
            min-height: 110px;
            resize: vertical;
        }

        .field-error {
            color: #ef4444;
            font-size: .78rem;
            margin-top: .35rem;
            display: flex;
            align-items: center;
            gap: .3rem;
        }
        .field-control.is-invalid {
            border-color: #ef4444;
            background: #fef2f2;
        }

        .status-select {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%236b7280' stroke-width='2'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right .9rem center;
            background-size: 16px;
            padding-right: 2.5rem;
        }

        .row-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.4rem;
        }
        @media (max-width: 576px) {
            .row-2 { grid-template-columns: 1fr; }
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: .75rem;
            margin-top: 1.75rem;
            padding-top: 1.5rem;
            border-top: 1px solid #f1f2f5;
        }
        .btn-save {
            background: linear-gradient(135deg, #16a34a, #22c55e);
            color: #fff;
            border: none;
            padding: .7rem 1.6rem;
            border-radius: 10px;
            font-weight: 600;
            font-size: .92rem;
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            cursor: pointer;
            box-shadow: 0 3px 10px rgba(22,163,74,.25);
            transition: transform .15s ease, box-shadow .15s ease;
        }
        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(22,163,74,.35);
        }
        .btn-cancel {
            background: #f3f4f6;
            color: #4b5563;
            border: none;
            padding: .7rem 1.6rem;
            border-radius: 10px;
            font-weight: 600;
            font-size: .92rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            transition: background .15s ease;
        }
        .btn-cancel:hover {
            background: #e5e7eb;
            color: #374151;
        }
    </style>

    <div class="form-wrap">

        <div class="project-context">
            <i class="bi bi-folder2-open"></i>
            Adding task to: {{ $project->name }}
        </div>

        <div class="form-panel">

            <div class="form-panel-header">
                <div class="icon"><i class="bi bi-clipboard-plus"></i></div>
                <div>
                    <h3>New Task</h3>
                    <p>Fill in the details below to add a task</p>
                </div>
            </div>

            <div class="form-body">
                <form action="{{ route('projects.tasks.store', $project) }}" method="POST">
                    @csrf

                    <div class="field-group">
                        <label>Task Title <span class="req">*</span></label>
                        <input
                            type="text"
                            name="title"
                            class="field-control @error('title') is-invalid @enderror"
                            value="{{ old('title') }}"
                            placeholder="e.g. Design homepage wireframe">
                        @error('title')
                            <div class="field-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field-group">
                        <label>Description</label>
                        <textarea
                            name="description"
                            class="field-control @error('description') is-invalid @enderror"
                            placeholder="Additional details about this task">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="field-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row-2">
                        <div class="field-group">
                            <label>Status</label>
                            <select name="status" class="field-control status-select @error('status') is-invalid @enderror">
                                <option value="Pending" {{ old('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                                <option value="In Progress" {{ old('status') == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                                <option value="Completed" {{ old('status') == 'Completed' ? 'selected' : '' }}>Completed</option>
                            </select>
                            @error('status')
                                <div class="field-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                            @enderror
                        </div>

                        <div class="field-group">
                            <label>Due Date</label>
                            <input
                                type="date"
                                name="due_date"
                                class="field-control @error('due_date') is-invalid @enderror"
                                value="{{ old('due_date') }}">
                            @error('due_date')
                                <div class="field-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-actions">
                        <a href="{{ route('projects.show', $project) }}" class="btn-cancel">
                            <i class="bi bi-x-lg"></i> Cancel
                        </a>
                        <button type="submit" class="btn-save">
                            <i class="bi bi-check-lg"></i> Save Task
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</x-app-layout>