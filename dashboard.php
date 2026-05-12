<?php
session_start();
require 'db/connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch tasks
$stmt = $pdo->prepare("SELECT * FROM tasks WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$tasks = $stmt->fetchAll();

// Group tasks by status
$kanban = [
    'todo' => [],
    'in_progress' => [],
    'done' => []
];

foreach ($tasks as $task) {
    if (array_key_exists($task['status'], $kanban)) {
        $kanban[$task['status']][] = $task;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Task Manager</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body class="dark-mode dashboard-body">
    <nav class="navbar">
        <div class="nav-brand">TaskManager</div>
        <div class="nav-user">
            <span>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
            <a href="logout.php" class="btn btn-logout">Logout</a>
        </div>
    </nav>
    <main class="board-container">
        <div class="board-header">
            <h2>Your Board</h2>
            <button class="btn btn-primary" id="openAddModalBtn">+ Add Task</button>
        </div>
        
        <div class="kanban-board">
            <!-- To Do Column -->
            <div class="kanban-col" id="col-todo" data-status="todo">
                <div class="col-header">
                    <h3>To Do</h3>
                    <span class="count"><?php echo count($kanban['todo']); ?></span>
                </div>
                <div class="col-body" id="list-todo">
                    <?php foreach($kanban['todo'] as $task): ?>
                        <div class="task-card" data-id="<?php echo $task['id']; ?>">
                            <div class="task-title"><?php echo htmlspecialchars($task['title']); ?></div>
                            <div class="task-desc"><?php echo nl2br(htmlspecialchars($task['description'])); ?></div>
                            <div class="task-actions">
                                <button class="btn-icon edit-btn" onclick="openEditModal(<?php echo $task['id']; ?>, '<?php echo addslashes(htmlspecialchars($task['title'])); ?>', '<?php echo addslashes(htmlspecialchars($task['description'])); ?>', '<?php echo $task['status']; ?>')">✏️</button>
                                <button class="btn-icon delete-btn" onclick="deleteTask(<?php echo $task['id']; ?>)">🗑️</button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- In Progress Column -->
            <div class="kanban-col" id="col-in_progress" data-status="in_progress">
                <div class="col-header">
                    <h3>In Progress</h3>
                    <span class="count"><?php echo count($kanban['in_progress']); ?></span>
                </div>
                <div class="col-body" id="list-in_progress">
                    <?php foreach($kanban['in_progress'] as $task): ?>
                        <div class="task-card" data-id="<?php echo $task['id']; ?>">
                            <div class="task-title"><?php echo htmlspecialchars($task['title']); ?></div>
                            <div class="task-desc"><?php echo nl2br(htmlspecialchars($task['description'])); ?></div>
                            <div class="task-actions">
                                <button class="btn-icon edit-btn" onclick="openEditModal(<?php echo $task['id']; ?>, '<?php echo addslashes(htmlspecialchars($task['title'])); ?>', '<?php echo addslashes(htmlspecialchars($task['description'])); ?>', '<?php echo $task['status']; ?>')">✏️</button>
                                <button class="btn-icon delete-btn" onclick="deleteTask(<?php echo $task['id']; ?>)">🗑️</button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Done Column -->
            <div class="kanban-col" id="col-done" data-status="done">
                <div class="col-header">
                    <h3>Done</h3>
                    <span class="count"><?php echo count($kanban['done']); ?></span>
                </div>
                <div class="col-body" id="list-done">
                    <?php foreach($kanban['done'] as $task): ?>
                        <div class="task-card done-task" data-id="<?php echo $task['id']; ?>">
                            <div class="task-title"><?php echo htmlspecialchars($task['title']); ?></div>
                            <div class="task-desc"><?php echo nl2br(htmlspecialchars($task['description'])); ?></div>
                            <div class="task-actions">
                                <button class="btn-icon edit-btn" onclick="openEditModal(<?php echo $task['id']; ?>, '<?php echo addslashes(htmlspecialchars($task['title'])); ?>', '<?php echo addslashes(htmlspecialchars($task['description'])); ?>', '<?php echo $task['status']; ?>')">✏️</button>
                                <button class="btn-icon delete-btn" onclick="deleteTask(<?php echo $task['id']; ?>)">🗑️</button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </main>

    <!-- Modal for Add Task -->
    <div id="taskModal" class="modal">
        <div class="modal-content">
            <span class="close-btn">&times;</span>
            <h2 id="modalTitle">Add New Task</h2>
            <form id="taskForm">
                <input type="hidden" id="taskId" name="id">
                <div class="input-group">
                    <label>Title</label>
                    <input type="text" id="taskTitle" name="title" required>
                </div>
                <div class="input-group">
                    <label>Description</label>
                    <textarea id="taskDesc" name="description" rows="3"></textarea>
                </div>
                <div class="input-group">
                    <label>Status</label>
                    <select id="taskStatus" name="status">
                        <option value="todo">To Do</option>
                        <option value="in_progress">In Progress</option>
                        <option value="done">Done</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary w-100" id="saveTaskBtn">Save Task</button>
            </form>
        </div>
    </div>

    <script src="js/main.js"></script>
</body>
</html>
