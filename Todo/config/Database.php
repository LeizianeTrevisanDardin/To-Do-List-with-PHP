<?php
class Database{
    private $host = "localhost";
    private $db_name = "todo";
    private $username = "root";
    private $password = "";
    private $conn;

    public function connect(){
        // avoid warinings from sql paths)
        mysqli_report(MYSQLI_REPORT_OFF);

        $this->conn = @new mysqli(
            $this->host,
            $this->username,
            $this->password,
            $this->db_name
        );

        if ($this->conn->connect_errno) {
            // message to show as not running and then the taks cannot be added.
            $_SESSION["message"] = "Database connection has failed. Task can not be added or deleted.";
            $_SESSION["message_type"] = "error";
            return null;
        }

        return $this->conn;
    }
}
