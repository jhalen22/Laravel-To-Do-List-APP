import './bootstrap';
// CSRF Token setup
const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

// Edit Task Function
function editTask(taskId) {
    fetch(`/tasks/${taskId}/edit`)
        .then(response => response.json())
        .then(task => {
            document.getElementById('edit_title').value = task.title;
            document.getElementById('edit_description').value = task.description;
            document.getElementById('edit_status').value = task.status;
            document.getElementById('edit_priority').value = task.priority;
            document.getElementById('editForm').action = `/tasks/${task.id}`;
            document.getElementById('editModal').style.display = 'block';
        })
        .catch(error => console.error('Error:', error));
}

// Close modal
document.querySelector('.close').addEventListener('click', function() {
    document.getElementById('editModal').style.display = 'none';
});

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById('editModal');
    if (event.target == modal) {
        modal.style.display = 'none';
    }
}

// Move Task Function
function moveTask(taskId, direction) {
    const taskCard = document.querySelector(`[data-id="${taskId}"]`);
    const currentStatus = taskCard.closest('.task-list').id;
    
    const statusOrder = ['todo', 'inprogress', 'done'];
    const currentIndex = statusOrder.indexOf(currentStatus);
    
    let newStatus;
    if (direction === 'left' && currentIndex > 0) {
        newStatus = statusOrder[currentIndex - 1];
    } else if (direction === 'right' && currentIndex < statusOrder.length - 1) {
        newStatus = statusOrder[currentIndex + 1];
    } else {
        return;
    }

    // Update via AJAX
    fetch(`/tasks/${taskId}/status`, {
        method: 'PATCH',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify({ status: newStatus })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Move the card to new column
            const newColumn = document.getElementById(newStatus);
            newColumn.appendChild(taskCard);
            
            // Update buttons
            updateTaskButtons(taskCard, newStatus);
        }
    })
    .catch(error => console.error('Error:', error));
}

// Update task buttons based on status
function updateTaskButtons(taskCard, status) {
    const statusButtons = taskCard.querySelector('.status-buttons');
    statusButtons.innerHTML = '';
    
    if (status !== 'todo') {
        const moveLeftBtn = document.createElement('button');
        moveLeftBtn.className = 'status-button move-left';
        moveLeftBtn.innerHTML = '←';
        moveLeftBtn.onclick = function() { moveTask(taskCard.dataset.id, 'left'); };
        statusButtons.appendChild(moveLeftBtn);
    }
    
    if (status !== 'done') {
        const moveRightBtn = document.createElement('button');
        moveRightBtn.className = 'status-button move-right';
        moveRightBtn.innerHTML = '→';
        moveRightBtn.onclick = function() { moveTask(taskCard.dataset.id, 'right'); };
        statusButtons.appendChild(moveRightBtn);
    }
    
    const editBtn = document.createElement('button');
    editBtn.className = 'status-button';
    editBtn.style.cssText = 'background-color: #e8f4fd; color: #3498db;';
    editBtn.innerHTML = '✎';
    editBtn.onclick = function() { editTask(taskCard.dataset.id); };
    statusButtons.appendChild(editBtn);
}

// Drag and Drop functionality
let draggedElement = null;

document.addEventListener('DOMContentLoaded', function() {
    setupDragAndDrop();
});

function setupDragAndDrop() {
    const taskCards = document.querySelectorAll('.task-card');
    
    taskCards.forEach(card => {
        card.addEventListener('dragstart', function() {
            draggedElement = this;
            this.style.opacity = '0.5';
        });

        card.addEventListener('dragend', function() {
            this.style.opacity = '1';
        });
    });

    const taskLists = document.querySelectorAll('.task-list');
    
    taskLists.forEach(list => {
        list.addEventListener('dragover', function(e) {
            e.preventDefault();
        });

        list.addEventListener('drop', function(e) {
            e.preventDefault();
            if (draggedElement) {
                this.appendChild(draggedElement);
                const newStatus = this.id;
                const taskId = draggedElement.dataset.id;
                
                // Update status via AJAX
                fetch(`/tasks/${taskId}/status`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ status: newStatus })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        updateTaskButtons(draggedElement, newStatus);
                    }
                })
                .catch(error => console.error('Error:', error));
            }
        });
    });
}