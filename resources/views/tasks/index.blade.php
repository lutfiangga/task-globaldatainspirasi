<x-app-layout>
    <div class="row justify-content-center py-12">
        <div class="col-8">

            <div class="row mb-3">
                <div class="col-md-6">
                    <h2>My Tasks</h2>
                </div>
                <div class="col-md-6 text-end">
                    <a href="{{ route('tasks.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Add New Task
                    </a>
                    <a href="{{ route('tasks.export') }}" class="btn btn-success">
                        <i class="bi bi-download"></i> Export CSV
                    </a>
                </div>
            </div>

            <!-- Filters -->
            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" action="{{ route('tasks.index') }}" class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Filter by Status</label>
                            <select name="status" class="form-select" onchange="this.form.submit()">
                                <option value="">All</option>
                                <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="in_progress" {{ $status === 'in_progress' ? 'selected' : '' }}>In
                                    Progress</option>
                                <option value="completed" {{ $status === 'completed' ? 'selected' : '' }}>Completed
                                </option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Search</label>
                            <input type="text" name="search" class="form-control" placeholder="Search by title..."
                                value="{{ $search }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">&nbsp;</label>
                            <button type="submit" class="btn btn-secondary w-100">
                                <i class="bi bi-search"></i> Search
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Tasks Table -->
            <div class="card">
                <div class="card-body">
                    @if ($tasks->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        @if (Auth::user()->isAdmin())
                                            <th>Owner</th>
                                        @endif
                                        <th>Status</th>
                                        <th>Due Date</th>
                                        <th width="200">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($tasks as $task)
                                        <tr class="{{ $task->isOverdue() ? 'table-danger' : '' }}">
                                            <td>
                                                <strong>{{ $task->title }}</strong>
                                                @if ($task->description)
                                                    <br><small
                                                        class="text-muted">{{ Str::limit($task->description, 50) }}</small>
                                                @endif
                                            </td>
                                            @if (Auth::user()->isAdmin())
                                                <td>{{ $task->user->name }}</td>
                                            @endif
                                            <td>
                                                <select class="form-select form-select-sm status-select"
                                                    data-task-id="{{ $task->id }}">
                                                    <option value="pending"
                                                        {{ $task->status === 'pending' ? 'selected' : '' }}>Pending
                                                    </option>
                                                    <option value="in_progress"
                                                        {{ $task->status === 'in_progress' ? 'selected' : '' }}>In
                                                        Progress</option>
                                                    <option value="completed"
                                                        {{ $task->status === 'completed' ? 'selected' : '' }}>Completed
                                                    </option>
                                                </select>
                                            </td>
                                            <td>
                                                {{ $task->due_date->format('M d, Y') }}
                                                @if ($task->isOverdue())
                                                    <br><span class="badge bg-danger">Overdue</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('tasks.edit', $task) }}"
                                                    class="btn btn-sm btn-warning">
                                                    <i class="bi bi-pencil"></i> Edit
                                                </a>
                                                <form action="{{ route('tasks.destroy', $task) }}" method="POST"
                                                    class="d-inline" onsubmit="return confirm('Are you sure?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger">
                                                        <i class="bi bi-trash"></i> Delete
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="mt-3">
                            {{ $tasks->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                            <p class="text-muted mt-3">No tasks found</p>
                            <a href="{{ route('tasks.create') }}" class="btn btn-primary">Create Your First Task</a>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const statusSelects = document.querySelectorAll('.status-select');

                statusSelects.forEach(select => {
                    select.addEventListener('change', function() {
                        const taskId = this.dataset.taskId;
                        const newStatus = this.value;

                        fetch(`/tasks/${taskId}/status`, {
                                method: 'PATCH',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector(
                                        'meta[name="csrf-token"]').content
                                },
                                body: JSON.stringify({
                                    status: newStatus
                                })
                            })
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    // hapus alert lama
                                    const oldAlert = document.querySelector('.col-8 .alert');
                                    if (oldAlert) oldAlert.remove();

                                    const alert = document.createElement('div');
                                    alert.className =
                                        'alert alert-success alert-dismissible fade show mt-3';
                                    alert.innerHTML =
                                        `${data.message}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>`;

                                    document.querySelector('.col-8').prepend(alert);

                                    setTimeout(() => alert.remove(), 1000);
                                }
                            })
                    });
                });
            });
        </script>
    @endpush
</x-app-layout>
