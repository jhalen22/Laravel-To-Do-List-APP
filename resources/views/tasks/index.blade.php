<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Todo List App</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="container">
        <h1>Todo List App</h1>
        
        @if(session('success'))
            <div class="alert-success" style="background: rgba(46, 204, 113, 0.1); color: #27ae60; padding: 1rem; border-radius: 8px; margin-bottom: 1rem; text-align: center; font-weight: 600;">
                {{ session('success') }}
            </div>
        @endif

        <form class="task-form" action="{{ route('tasks.store') }}" method="POST">
            @csrf
            <input type="text" id="taskTitle" name="title" placeholder="Task Title" required value="{{ old('title') }}">
            <textarea id="taskDescription" name="description" placeholder="Task Description (Optional)">{{ old('description') }}</textarea>
            <select id="taskPriority" name="priority">
                <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>Low Priority</option>
                <option value="medium" {{ old('priority') == 'medium' ? 'selected' : '' }}>Medium Priority</option>
                <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>High Priority</option>
            </select>
            <button type="submit">Add Task</button>
        </form>

        <form class="board-controls" method="GET" action="{{ route('tasks.index') }}" id="filterForm">
            <div class="sort-controls">
                <label>Sort by:</label>
                <select name="sort" id="sortTasks" onchange="document.getElementById('filterForm').submit()">
                    <option value="priority" {{ request('sort') == 'priority' ? 'selected' : '' }}>Priority</option>
                    <option value="title" {{ request('sort') == 'title' ? 'selected' : '' }}>Title</option>
                </select>
            </div>
            <div class="filter-controls">
                <label>Filter:</label>
                <select name="filter" id="filterPriority" onchange="document.getElementById('filterForm').submit()">
                    <option value="all" {{ request('filter') == 'all' ? 'selected' : '' }}>All Priorities</option>
                    <option value="high" {{ request('filter') == 'high' ? 'selected' : '' }}>High Priority</option>
                    <option value="medium" {{ request('filter') == 'medium' ? 'selected' : '' }}>Medium Priority</option>
                    <option value="low" {{ request('filter') == 'low' ? 'selected' : '' }}>Low Priority</option>
                </select>
            </div>
        </form>

        <div class="board">
            <div class="column">
                <h2>To Do</h2>
                <div class="task-list" id="todo">
                    @foreach($tasks->get('todo', []) as $task)
                        @include('tasks.partials.task-card', ['task' => $task])
                    @endforeach
                </div>
            </div>
            
            <div class="column">
                <h2>In Progress</h2>
                <div class="task-list" id="inprogress">
                    @foreach($tasks->get('inprogress', []) as $task)
                        @include('tasks.partials.task-card', ['task' => $task])
                    @endforeach
                </div>
            </div>
            
            <div class="column">
                <div class="column-header">
                    <h2>Done</h2>
                    <form action="{{ route('tasks.clearCompleted') }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="clear-button" onclick="return confirm('Are you sure you want to delete all completed tasks?')">Clear All</button>
                    </form>
                </div>
                <div class="task-list" id="done">
                    @foreach($tasks->get('done', []) as $task)
                        @include('tasks.partials.task-card', ['task' => $task])
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" style="display:none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.4);">
        <div style="background: white; margin: 5% auto; padding: 2rem; border-radius: 15px; width: 90%; max-width: 500px; box-shadow: 0 4px 20px rgba(0,0,0,0.2);">
            <span class="close" style="float: right; font-size: 28px; font-weight: bold; cursor: pointer; color: #aaa;">&times;</span>
            <h2 style="margin-bottom: 1.5rem; color: #2c3e50;">Edit Task</h2>
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <input type="text" name="title" id="edit_title" placeholder="Task Title" required style="width: 100%; padding: 0.75rem; margin-bottom: 1rem; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 1rem;">
                <textarea name="description" id="edit_description" placeholder="Task Description" style="width: 100%; padding: 0.75rem; margin-bottom: 1rem; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 1rem; min-height: 100px; resize: vertical;"></textarea>
                <select name="status" id="edit_status" style="width: 100%; padding: 0.75rem; margin-bottom: 1rem; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 1rem;">
                    <option value="todo">To Do</option>
                    <option value="inprogress">In Progress</option>
                    <option value="done">Done</option>
                </select>
                <select name="priority" id="edit_priority" style="width: 100%; padding: 0.75rem; margin-bottom: 1rem; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 1rem;">
                    <option value="low">Low Priority</option>
                    <option value="medium">Medium Priority</option>
                    <option value="high">High Priority</option>
                </select>
                <button type="submit" style="width: 100%; padding: 0.75rem; background: linear-gradient(135deg, #3498db 0%, #2980b9 100%); color: white; border: none; border-radius: 8px; cursor: pointer; font-size: 1rem; font-weight: 600;">Update Task</button>
            </form>
        </div>
    </div>

    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>