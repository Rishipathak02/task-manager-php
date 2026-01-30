<?php
include "models/Task.php";

class TaskController {

    private $conn;
    private $task;

    public function __construct($conn) {
        $this->conn = $conn;
        $this->task = new Task($conn);
    }

    public function handleRequest() {

        // ADD TASK
        if (isset($_POST['add_task'])) {
            $this->task->insertTask($_POST);
            header("Location: index.php");
            exit;
        }

        // DELETE TASK
        if (isset($_GET['delete'])) {
            $this->task->deleteTask($_GET['delete']);
            header("Location: index.php");
            exit;
        }

        // UPDATE TASK
        if (isset($_POST['update_task'])) {
            $this->task->updateTask($_POST['id'], $_POST);
            header("Location: index.php");
            exit;
        }

        // LOAD VIEW
        $action = isset($_GET['action']) ? $_GET['action'] : 'list';

        if ($action == 'add') {
            include "views/add_task.php";
        } 
        else if ($action == 'edit') {
            $taskData = $this->task->getTaskById($_GET['id']);
            $task = mysqli_fetch_assoc($taskData);
            include "views/edit_task.php";
        } 
        else {
            $search = isset($_GET['search']) ? $_GET['search'] : "";
            $tasks = $this->task->getAllTasks($search);
            include "views/task_list.php";
        }
    }
}
