<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To Do List Gwehj</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: Arial, sans-serif;
        }
        .container {
            max-width: 800px;
            margin-top: 50px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        .card {
            border: none;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .card-header {
            background-color: #fff;
            border-bottom: 1px solid #dee2e6;
            font-weight: bold;
        }
        .task-item {
            padding: 15px;
            border-bottom: 1px solid #dee2e6;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .task-item:last-child {
            border-bottom: none;
        }
        .task-info h5 {
            margin: 0 0 5px 0;
            font-size: 1.1rem;
        }
        .task-info p {
            margin: 0;
            color: #6c757d;
            font-size: 0.9rem;
        }
        .task-actions {
            display: flex;
            gap: 10px;
        }
        .badge-pending {
            background-color: #ffc107;
            color: #fff;
        }
        .badge-completed {
            background-color: #28a745;
            color: #fff;
        }
        .no-tasks {
            padding: 15px;
            background-color: #d1ecf1;
            border-radius: 5px;
            color: #0c5460;
        }
        .alert {
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Selamat Datang, {{ Auth::user()->name }}</h1>
            <form action="/logout" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="btn btn-danger">Logout</button>
            </form>
        </div>

        <h2 class="text-center mb-4">My To Do List Gwehj</h2>

        <!-- Success Message -->
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        <!-- Add New Task Form -->
        <div class="card">
            <div class="card-header">
                Add New Task
            </div>
            <div class="card-body">
                <form action="/tasks" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">Task Name</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3" required>{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary">Add Task</button>
                </form>
            </div>
        </div>

        <!-- Task List -->
        @if($tasks->isEmpty())
        <div class="no-tasks">
            <p>No task available</p>
        </div>
        @else
        <div class="card">
            <div class="card-body p-0">
                @foreach($tasks as $task)
                <div class="task-item">
                    <div class="task-info">
                        <h5>{{ $task->name }}</h5>
                        <p>{{ $task->description }}</p>
                        <span class="badge {{ $task->status == 'pending' ? 'badge-pending' : 'badge-completed' }}">
                            {{ ucfirst($task->status) }}
                        </span>
                    </div>
                    <div class="task-actions">
                        <a href="/tasks/{{ $task->id }}/edit" class="btn btn-warning btn-sm text-white">Edit</a>
                        <form action="/tasks/{{ $task->id }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this task?')">Delete</button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
