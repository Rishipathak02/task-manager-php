# Task Management Application

This is a simple Task Management web application developed using PHP and MySQL.
The project follows a basic MVC structure and allows users to manage daily tasks.

## Features
- Add new task
- View all tasks
- Edit task details
- Delete task
- Search task

## Technologies Used
- PHP (Core PHP)
- MySQL
- HTML, CSS
- MVC pattern

## Database Design
Database Name: task_manager

Table: tasks

Fields:
- id (Primary Key)
- title
- description
- due_date
- status
- remarks
- created_on
- updated_on
- created_by
- updated_by

## Application Structure
- Model: Handles database operations
- View: Handles UI
- Controller: Handles logic and routing

This project uses server-side rendering with MVC approach.

## How to Run the Project
1. Install XAMPP
2. Copy project folder into htdocs
3. Create database `task_manager`
4. Import the SQL file or create table manually
5. Open browser and run:
   http://localhost/task_manager/

## Database Setup

1. Create a database named `task_manager`
2. Open phpMyAdmin
3. Import the file: database/task_manager.sql
4. Tables will be created automatically

## Notes
This project was created by Rishi Pathak

