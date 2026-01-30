<?php
include "config/db.php";
include "controllers/TaskController.php";

$taskController = new TaskController($conn);
$taskController->handleRequest();
