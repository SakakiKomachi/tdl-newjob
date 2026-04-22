<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ultra Beautiful To-Do</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background: #f4f7f6; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .glass-card { background: rgba(255, 255, 255, 0.95); border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border: none; }
        .nav-tabs .nav-link.active { font-weight: bold; border-bottom: 3px solid #0d6efd; color: #0d6efd; background: transparent; border-top: none; border-left: none; border-right: none;}
        .nav-tabs .nav-link { color: #6c757d; border: none; }
        .task-row:hover { background-color: #f8f9fa; transition: 0.3s; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            
            <h1 class="text-center mb-4 fw-bold text-primary">
                <i class="bi bi-stars"></i> Daily Activities
            </h1>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-pill shadow-sm" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card glass-card mb-4">
                <div class="card-body p-4">
                    <form action="{{ route('tasks.store') }}" method="POST" class="d-flex gap-2">
                        @csrf
                        <input type="text" name="name" class="form-control form-control-lg rounded-pill" placeholder="What needs to be done?" required>
                        <select name="flair" class="form-select form-select-lg rounded-pill w-auto" required>
                            <option value="ongoing">Ongoing</option>
                            <option value="completed">Completed</option>
                            <option value="incompleted">Incompleted</option>
                            <option value="deprecated">Deprecated</option>
                        </select>
                        <button type="submit" class="btn btn-primary btn-lg rounded-pill px-4 shadow-sm">Add</button>
                    </form>
                </div>
            </div>

            <ul class="nav nav-tabs mb-3 justify-content-center border-0 fs-5">
                <li class="nav-item">
                    <a class="nav-link {{ $currentFlair == 'all' ? 'active' : '' }}" href="{{ route('tasks.index', ['flair' => 'all']) }}">All</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $currentFlair == 'ongoing' ? 'active' : '' }}" href="{{ route('tasks.index', ['flair' => 'ongoing']) }}">Ongoing</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $currentFlair == 'completed' ? 'active' : '' }}" href="{{ route('tasks.index', ['flair' => 'completed']) }}">Completed</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $currentFlair == 'incompleted' ? 'active' : '' }}" href="{{ route('tasks.index', ['flair' => 'incompleted']) }}">Incompleted</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $currentFlair == 'deprecated' ? 'active' : '' }}" href="{{ route('tasks.index', ['flair' => 'deprecated']) }}">Deprecated</a>
                </li>
            </ul>

            <div class="card glass-card overflow-hidden">
                <ul class="list-group list-group-flush">
                    @forelse($tasks as $task)
                        <li class="list-group-item task-row p-4 d-flex justify-content-between align-items-center border-bottom">
                            
                            <div class="d-flex align-items-center gap-3 w-100">
                                @php
                                    $badgeColor = match($task->flair) {
                                        'ongoing' => 'bg-primary',
                                        'completed' => 'bg-success',
                                        'incompleted' => 'bg-warning text-dark',
                                        'deprecated' => 'bg-secondary',
                                    };
                                @endphp
                                <span class="badge rounded-pill {{ $badgeColor }} shadow-sm px-3 py-2 text-uppercase" style="font-size: 0.75rem; width: 110px;">
                                    {{ $task->flair }}
                                </span>
                                
                                <span class="fs-5 {{ $task->flair == 'completed' ? 'text-decoration-line-through text-muted' : 'fw-semibold' }}">
                                    {{ $task->name }}
                                </span>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-outline-secondary btn-sm rounded-circle" data-bs-toggle="modal" data-bs-target="#editModal{{ $task->id }}">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                
                                <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to purge this activity?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm rounded-circle">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </form>
                            </div>
                        </li>

                        <div class="modal fade" id="editModal{{ $task->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow">
                                    <div class="modal-header border-0">
                                        <h5 class="modal-title fw-bold">Edit Activity</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="{{ route('tasks.update', $task->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label">Activity Name</label>
                                                <input type="text" name="name" class="form-control form-control-lg" value="{{ $task->name }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Flair Status</label>
                                                <select name="flair" class="form-select form-select-lg" required>
                                                    <option value="ongoing" {{ $task->flair == 'ongoing' ? 'selected' : '' }}>Ongoing</option>
                                                    <option value="completed" {{ $task->flair == 'completed' ? 'selected' : '' }}>Completed</option>
                                                    <option value="incompleted" {{ $task->flair == 'incompleted' ? 'selected' : '' }}>Incompleted</option>
                                                    <option value="deprecated" {{ $task->flair == 'deprecated' ? 'selected' : '' }}>Deprecated</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-0">
                                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-primary px-4">Save Changes</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <li class="list-group-item p-5 text-center text-muted border-0">
                            <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                            No activities found in this flair. Add one above!
                        </li>
                    @endforelse
                </ul>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>