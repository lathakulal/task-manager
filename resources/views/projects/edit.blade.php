<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Edit Project
        </h2>
    </x-slot>

    <style>
        .form-wrap {
            max-width: 720px;
            margin: 0 auto;
            padding: 1.5rem 1rem 3rem;
        }

        .form-panel {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 2px 12px rgba(0,0,0,.06);
            overflow: hidden;
        }

        .form-panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1.5rem 2rem;
            border-bottom: 1px solid #f1f2f5;
        }
        .form-panel-header .title-group {
            display: flex;
            align-items: center;
            gap: .75rem;
        }
        .form-panel-header .icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: linear-gradient(135deg, #b45309, #f59e0b);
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
        .btn-back {
            background: #f3f4f6;
            color: #4b5563;
            border: none;
            padding: .5rem 1rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: .82rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            transition: background .15s ease;
        }
        .btn-back:hover {
            background: #e5e7eb;
            color: #374151;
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
            border-color: #6366f1;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(99,102,241,.15);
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

        .row-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.4rem;
        }
        @media (max-width: 576px) {
            .row-2 { grid-template-columns: 1fr; }
        }

        .status-select {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%236b7280' stroke-width='2'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right .9rem center;
            background-size: 16px;
            padding-right: 2.5rem;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: .75rem;
            margin-top: 1.75rem;
            padding-top: 1.5rem;
            border-top: 1px solid #f1f2f5;
        }
        .btn-update {
            background: linear-gradient(135deg, #4338ca, #6366f1);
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
            box-shadow: 0 3px 10px rgba(67,56,202,.25);
            transition: transform .15s ease, box-shadow .15s ease;
        }
        .btn-update:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(67,56,202,.35);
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
        <div class="form-panel">

            <div class="form-panel-header">
                <div class="title-group">
                    <div class="icon"><i class="bi bi-pencil-square"></i></div>
                    <div>
                        <h3>Edit Project</h3>
                        <p>Update the details for this project</p>
                    </div>
                </div>
                <a href="{{ route('projects.index') }}" class="btn-back">
                    <i class="bi bi-arrow-left"></i> Back
                </a>
            </div>

            <div class="form-body">
                <form action="{{ route('projects.update', $project) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="field-group">
                        <label>Project Name <span class="req">*</span></label>
                        <input
                            type="text"
                            name="name"
                            class="field-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $project->name) }}"
                            required>
                        @error('name')
                            <div class="field-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field-group">
                        <label>Description</label>
                        <textarea
                            name="description"
                            class="field-control @error('description') is-invalid @enderror">{{ old('description', $project->description) }}</textarea>
                        @error('description')
                            <div class="field-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field-group">
                        <label>Status</label>
                        <select name="status" class="field-control status-select @error('status') is-invalid @enderror">
                            <option value="Active"
                                {{ old('status', $project->status) == 'Active' ? 'selected' : '' }}>
                                Active
                            </option>
                            <option value="Completed"
                                {{ old('status', $project->status) == 'Completed' ? 'selected' : '' }}>
                                Completed
                            </option>
                        </select>
                        @error('status')
                            <div class="field-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row-2">
                        <div class="field-group">
                            <label>Start Date</label>
                            <input
                                type="date"
                                name="start_date"
                                class="field-control @error('start_date') is-invalid @enderror"
                                value="{{ old('start_date', $project->start_date) }}">
                            @error('start_date')
                                <div class="field-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                            @enderror
                        </div>

                        <div class="field-group">
                            <label>Due Date</label>
                            <input
                                type="date"
                                name="due_date"
                                class="field-control @error('due_date') is-invalid @enderror"
                                value="{{ old('due_date', $project->due_date) }}">
                            @error('due_date')
                                <div class="field-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-actions">
                        <a href="{{ route('projects.index') }}" class="btn-cancel">
                            <i class="bi bi-x-lg"></i> Cancel
                        </a>
                        <button type="submit" class="btn-update">
                            <i class="bi bi-check-lg"></i> Update Project
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</x-app-layout>