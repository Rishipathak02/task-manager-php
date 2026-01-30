<?php include "views/header.php"; ?>

<h3>Add New Task</h3>

<form method="post">
    <input type="text" name="title" placeholder="Task Title" required><br><br>

    <textarea name="description" placeholder="Task Description"></textarea><br><br>

    <input type="date" name="due_date"><br><br>

    <select name="status">
        <option value="Pending">Pending</option>
        <option value="Completed">Completed</option>
    </select><br><br>

    <textarea name="remarks" placeholder="Remarks"></textarea><br><br>

    <button type="submit" name="add_task">Add Task</button>
</form>

<?php include "views/footer.php"; ?>
