<?php include "views/header.php"; ?>

<h3>Edit Task</h3>

<form method="post">
    <input type="hidden" name="id" value="<?php echo $task['id']; ?>">

    <input type="text" name="title" value="<?php echo $task['title']; ?>" required><br><br>

    <textarea name="description"><?php echo $task['description']; ?></textarea><br><br>

    <input type="date" name="due_date" value="<?php echo $task['due_date']; ?>"><br><br>

    <select name="status">
        <option value="Pending" <?php if($task['status']=='Pending') echo 'selected'; ?>>Pending</option>
        <option value="Completed" <?php if($task['status']=='Completed') echo 'selected'; ?>>Completed</option>
    </select><br><br>

    <textarea name="remarks"><?php echo $task['remarks']; ?></textarea><br><br>

    <button type="submit" name="update_task">Update Task</button>
</form>

<?php include "views/footer.php"; ?>
