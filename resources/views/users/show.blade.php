<x-app-layout>
    <div class="row justify-content-center py-6">
        <div class="col-8">

            <div class="row mb-4">
                <div class="col-md-6">
                    <h2>
                        <i class="bi bi-person-circle"></i> User Details
                    </h2>
                </div>
                <div class="col-md-6 text-end">
                    <a href="{{ route('users.edit', $user) }}" class="btn btn-warning">
                        <i class="bi bi-pencil"></i> Edit User
                    </a>
                    <a href="{{ route('users.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Back to List
                    </a>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body text-center">
                            <div class="mb-3">
                                <i class="bi bi-person-circle" style="font-size: 5rem; color: #6c757d;"></i>
                            </div>
                            <h4>{{ $user->name }}</h4>
                            <p class="text-muted">{{ $user->email }}</p>

                            @if ($user->role === 'admin')
                                <span class="badge bg-warning text-dark mb-2">
                                    <i class="bi bi-shield-check"></i> Administrator
                                </span>
                            @else
                                <span class="badge bg-secondary mb-2">
                                    <i class="bi bi-person"></i> Regular User
                                </span>
                            @endif

                            <br>

                            @if ($user->is_active)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-danger">Inactive</span>
                            @endif

                            <hr>

                            <div class="text-start">
                                <p class="mb-1">
                                    <i class="bi bi-calendar"></i>
                                    <strong>Joined:</strong> {{ $user->created_at->format('M d, Y') }}
                                </p>
                                <p class="mb-0">
                                    <i class="bi bi-clock-history"></i>
                                    <strong>Last Update:</strong> {{ $user->updated_at->format('M d, Y') }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Task Statistics</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3 text-center mb-3">
                                    <h2 class="text-info">{{ $stats['total_tasks'] }}</h2>
                                    <p class="text-muted mb-0">Total Tasks</p>
                                </div>
                                <div class="col-md-3 text-center mb-3">
                                    <h2 class="text-warning">{{ $stats['pending'] }}</h2>
                                    <p class="text-muted mb-0">Pending</p>
                                </div>
                                <div class="col-md-3 text-center mb-3">
                                    <h2 class="text-primary">{{ $stats['in_progress'] }}</h2>
                                    <p class="text-muted mb-0">In Progress</p>
                                </div>
                                <div class="col-md-3 text-center mb-3">
                                    <h2 class="text-success">{{ $stats['completed'] }}</h2>
                                    <p class="text-muted mb-0">Completed</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Recent Tasks</h5>
                            <a href="{{ route('tasks.index') }}?user_id={{ $user->id }}" class="btn btn-sm btn-primary">
                                View All Tasks
                            </a>
                        </div>
                        <div class="card-body">
                            @if ($recentTasks->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Title</th>
                                                <th>Status</th>
                                                <th>Due Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($recentTasks as $task)
                                                <tr>
                                                    <td>{{ $task->title }}</td>
                                                    <td>
                                                        <span class="badge {{ $task->getStatusBadgeClass() }}">
                                                            {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        {{ $task->due_date->format('M d, Y') }}
                                                        @if ($task->isOverdue())
                                                            <span class="badge bg-danger">Overdue</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <p class="text-center text-muted mb-0">No tasks yet</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
