document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('taskModal');
    const openBtn = document.getElementById('openAddModalBtn');
    const closeBtn = document.querySelector('.close-btn');
    const form = document.getElementById('taskForm');
    const modalTitle = document.getElementById('modalTitle');

    if (openBtn) {
        openBtn.addEventListener('click', () => {
            form.reset();
            document.getElementById('taskId').value = '';
            modalTitle.innerText = 'Add New Task';
            modal.style.display = 'block';
        });
    }

    if (closeBtn) {
        closeBtn.addEventListener('click', () => {
            modal.style.display = 'none';
        });
    }

    window.addEventListener('click', (e) => {
        if (e.target == modal) {
            modal.style.display = 'none';
        }
    });

    if (form) {
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            const id = document.getElementById('taskId').value;
            const title = document.getElementById('taskTitle').value;
            const desc = document.getElementById('taskDesc').value;
            const status = document.getElementById('taskStatus').value;

            const url = id ? 'update_task.php' : 'add_task.php';
            const formData = new FormData();
            if (id) formData.append('id', id);
            formData.append('title', title);
            formData.append('description', desc);
            formData.append('status', status);

            fetch(url, {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    location.reload(); // Simple reload to reflect changes
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(err => {
                console.error(err);
                alert('Something went wrong.');
            });
        });
    }
});

function openEditModal(id, title, desc, status) {
    const modal = document.getElementById('taskModal');
    const form = document.getElementById('taskForm');
    const modalTitle = document.getElementById('modalTitle');
    
    document.getElementById('taskId').value = id;
    document.getElementById('taskTitle').value = title;
    document.getElementById('taskDesc').value = desc;
    document.getElementById('taskStatus').value = status;
    
    modalTitle.innerText = 'Edit Task';
    modal.style.display = 'block';
}

function deleteTask(id) {
    if (confirm("Are you sure you want to delete this task?")) {
        const formData = new FormData();
        formData.append('id', id);
        
        fetch('delete_task.php', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        });
    }
}
