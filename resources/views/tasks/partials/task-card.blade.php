<div class="task-card priority-{{ $task->priority }}" data-id="{{ $task->id }}" draggable="true">
    <div class="task-header">
        <h3>{{ $task->title }}</h3>
        <span class="priority-badge {{ $task->priority }}">{{ ucfirst($task->priority) }}</span>
    </div>
    <p>{{ $task->description }}</p>
    <div class="task-buttons">
        <div class="status-buttons">
            @if($task->status !== 'todo')
                <button class="status-button move-left" onclick="moveTask({{ $task->id }}, 'left')">←</button>
            @endif
            @if($task->status !== 'done')
                <button class="status-button move-right" onclick="moveTask({{ $task->id }}, 'right')">→</button>
            @endif
            <button class="status-button" onclick="editTask({{ $task->id }})" style="background-color: #e8f4fd; color: #3498db;">✎</button>
        </div>
        <form action="{{ route('tasks.destroy', $task) }}" method="POST" style="display: inline;">
            @csrf
            @method('DELETE')
            <button type="submit" class="delete-button" onclick="return confirm('Are you sure you want to delete this task?')">×</button>
        </form>
    </div>
</div>