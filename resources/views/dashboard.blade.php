<x-app-layout>
   <div class="row justify-content-center py-12">
        <div class="col-md-8">
            <div class="row justify-content-center">

            <!-- Judul Dashboard -->
            <div class="row mb-4">
                <div class="col">
                    <h4>Dashboard</h4>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="row justify-content-center mb-4">

                <div class="col-md-3 mb-3">
                    <div class="card text-white bg-info">
                        <div class="card-body">
                            <h5 class="card-title">Total Tasks</h5>
                            <h2 class="card-text">{{ $stats['total'] }}</h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="card text-white bg-warning">
                        <div class="card-body">
                            <h5 class="card-title">Pending</h5>
                            <h2 class="card-text">{{ $stats['pending'] }}</h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="card text-white bg-primary">
                        <div class="card-body">
                            <h5 class="card-title">In Progress</h5>
                            <h2 class="card-text">{{ $stats['in_progress'] }}</h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="card text-white bg-success">
                        <div class="card-body">
                            <h5 class="card-title">Completed</h5>
                            <h2 class="card-text">{{ $stats['completed'] }}</h2>
                        </div>
                    </div>
                </div>

            </div>
            </div>

            <!-- Recent Tasks -->
            <div class="row justify-content-center">

                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Recent Tasks</h5>
                        </div>

                        <div class="card-body">

                            @if ($recentTasks->count() > 0)
                                <ul class="list-group list-group-flush">
                                    @foreach ($recentTasks as $task)
                                        <li class="list-group-item {{ $task->isOverdue() ? 'overdue' : '' }}">
                                            <div class="d-flex justify-content-between align-items-center">

                                                <div>
                                                    <strong>{{ $task->title }}</strong>
                                                    <br>
                                                    <small class="text-muted">
                                                        Due: {{ $task->due_date->format('M d, Y') }}
                                                        @if ($task->isOverdue())
                                                            <span class="badge bg-danger">Overdue</span>
                                                        @endif
                                                    </small>
                                                </div>

                                                <span class="badge {{ $task->getStatusBadgeClass() }}">
                                                    {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                                                </span>

                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <p class="text-center text-muted mb-0">No tasks yet</p>
                            @endif

                        </div>
                    </div>

            </div>

        </div>
    </div>
</x-app-layout>
