<?php
class Task {

    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function getAllTasks($search = "") {
        if ($search != "") {
            $query = "SELECT * FROM tasks 
                      WHERE title LIKE '%$search%' 
                      OR status LIKE '%$search%'
                      ORDER BY id DESC";
        } else {
            $query = "SELECT * FROM tasks ORDER BY id DESC";
        }

        return mysqli_query($this->conn, $query);
    }

    public function insertTask($data) {
        $title = $data['title'];
        $description = $data['description'];
        $due_date = $data['due_date'];
        $status = $data['status'];
        $remarks = $data['remarks'];
        $created_by = "Admin"; // simple user

        $query = "INSERT INTO tasks 
        (title, description, due_date, status, remarks, created_by, updated_by)
        VALUES 
        ('$title', '$description', '$due_date', '$status', '$remarks', '$created_by', '$created_by')";

        return mysqli_query($this->conn, $query);
    }

    public function deleteTask($id) {
        $query = "DELETE FROM tasks WHERE id = $id";
        return mysqli_query($this->conn, $query);
    }

    public function getTaskById($id) {
        $query = "SELECT * FROM tasks WHERE id = $id";
        return mysqli_query($this->conn, $query);
    }

    public function updateTask($id, $data) {
        $query = "UPDATE tasks SET
            title = '{$data['title']}',
            description = '{$data['description']}',
            due_date = '{$data['due_date']}',
            status = '{$data['status']}',
            remarks = '{$data['remarks']}',
            updated_by = 'Admin'
            WHERE id = $id";

        return mysqli_query($this->conn, $query);
    }
}
