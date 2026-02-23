<?php
require_once __DIR__ . "/../model/Task.php";
require_once __DIR__ . "/../config/Database.php";


class TaskController{
    private $taskModel;

    public function __construct(){
        $database = new Database();
        $db = $database->connect();

        // if it didn't connect, doesnt create the model (avoid crash)
        if($db){
            $this->taskModel = new Task($db);
        } else {
            $this->taskModel = null;
        }
    }

  public function addTask($task){
    if(!$this->taskModel){
        $_SESSION["message"] = "Cannot add task: database is unavailable.";
        $_SESSION["message_type"] = "error";
        header("Location:".$_SERVER['PHP_SELF']);
        exit;
    }

    $task = trim($task);
    $this->taskModel->task = $task;

    $result = $this->taskModel->create();

    if ($result === true) {
        $_SESSION["message"] = "Task added successfully";
        $_SESSION["message_type"] = "success";
    } elseif ($result === "duplicate") {
        $_SESSION["message"] = "This task already exists";
        $_SESSION["message_type"] = "error";
    } else {
        $_SESSION["message"] = "Failed to add task";
        $_SESSION["message_type"] = "error";
    }

    header("Location:".$_SERVER['PHP_SELF']);
    exit;
}



    public function updateTask($id, $is_completed){
        if(!$this->taskModel){
            $_SESSION["message"] = "Cannot update task: database is unavailable.";
            $_SESSION["message_type"] = "error";
            header("Location:".$_SERVER['PHP_SELF']);
            exit;
        }

        $this->taskModel->id = $id;
        $this->taskModel->update($is_completed);
        header("Location:".$_SERVER['PHP_SELF']);
        exit;
    }

    public function deleteTask($id){
        if(!$this->taskModel){
            $_SESSION["message"] = "Cannot delete task: database is unavailable.";
            $_SESSION["message_type"] = "error";
            header("Location:".$_SERVER['PHP_SELF']);
            exit;
        }

        $this->taskModel->id = $id;
        $result = $this->taskModel->delete();

        if($result){
            $_SESSION["message"] = "Task was deleted successfully";
            $_SESSION["message_type"] = "success";
        } else {
            $_SESSION["message"] = "Failed to delete task";
            $_SESSION["message_type"] = "error";
        }

        header("Location:".$_SERVER['PHP_SELF']);
        exit;
    }

    public function index(){
        // loads only one DB
        if(!$this->taskModel){
            $tasks = null;
            include "view/TaskView.php";
            return;
        }

        $tasks = $this->taskModel->read();
        include "view/TaskView.php";
    }
}
