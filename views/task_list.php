<?php include "views/header.php"; ?>

<a href="index.php?action=add">➕ Add Task</a>

<form method="get" style="margin-top:10px;">
    <input type="text" name="search" placeholder="Search task">
    <button type="submit">Search</button>
</form>

<br>

<table border="1" width="100%" cellpadding="5">
    <tr>
        <th>Title</th>
        <th>Status</th>
        <th>Due Date</th>
        <th>Action</th>
    </tr>

    <?php while($row = mysqli_fetch_assoc($tasks)) { ?>
    <tr>
        <td><?php echo $row['title']; ?></td>
        <td><?php echo $row['status']; ?></td>
        <td><?php echo $row['due_date']; ?></td>
        <td>
            <a href="index.php?action=edit&id=<?php echo $row['id']; ?>">Edit</a> |
            <a href="index.php?delete=<?php echo $row['id']; ?>" 
               onclick="return confirm('Delete this task?')">Delete</a>
        </td>
    </tr>
    <?php } ?>
</table>

<?php include "views/footer.php"; ?>
