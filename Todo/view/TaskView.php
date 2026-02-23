<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo List</title>

    <link rel="stylesheet" href="/Demo/Todo/Todo/public/style.css?v=1">
</head>
<body>

<h1 class="title">My To Do List</h1>

<div class="container">

    <div id="flip">
        <div class="flip-track">
            <div class="flip-item">Oh Lord, I forgot that!</div>
            <div class="flip-item">I got this</div>
            <div class="flip-item">Let's do it</div>
            <div class="flip-item">Oh Lord, I forgot that!</div>
        </div>
    </div>

    <!-- MESSAGE AREA -->
    <?php if (isset($_SESSION["message"])): ?>
        <?php $type = $_SESSION["message_type"] ?? "success"; ?>
        <p class="msg <?php echo $type === "error" ? "msg-error" : "msg-success"; ?>">
            <?php echo $_SESSION["message"]; ?>
            <span class="close-btn">&times;</span> 
        </p>
        <?php 
            unset($_SESSION["message"]);
            unset($_SESSION["message_type"]);
        ?>
    <?php endif; ?>

    <!-- ADD TASK FORM -->
    <form method="POST">
        <input class="placeholder" type="text" name="task" placeholder="Enter a new task" required>
        <button class="btn" type="submit" name="add_task">Add Task</button>
    </form>

    <hr>

    <!-- TASK LIST -->
    <?php if ($tasks): ?>
        <?php while ($task = $tasks->fetch_assoc()): ?>
            <div>
                <p class="<?php echo $task["is_completed"] ? "completed" : ""; ?>">
                    <?php echo $task["task"]; ?>
                </p>

                <?php if (!$task["is_completed"]): ?>
                    <form method="POST" class="inline">
                        <input type="hidden" name="id" value="<?php echo $task["id"]; ?>">
                        <button class="btn" type="submit" name="complete_task">Complete</button>
                    </form>
                <?php else: ?>
                    <form method="POST" class="inline">
                        <input type="hidden" name="id" value="<?php echo $task["id"]; ?>">
                        <button class="btn" type="submit" name="undo_complete_task">Undo</button>
                    </form>
                <?php endif; ?>

                <form method="POST" class="inline">
                    <input type="hidden" name="id" value="<?php echo $task["id"]; ?>">
                    <button class="btn" type="submit" name="delete_task">Delete</button>
                </form>
            </div>
        <?php endwhile; ?>
    <?php endif; ?>
</div>

<script>

    document.querySelectorAll('.close-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            this.parentElement.remove();
        });
    });

    // Auto-hide messages after 3 seconds
    setTimeout(() => {
        const msg = document.querySelector('.msg');
        if (msg) {
            msg.style.display = 'none';
        }
    }, 6000);
</script>
</body>
</html>