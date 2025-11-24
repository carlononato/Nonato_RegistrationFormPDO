<?php
class Database {

    // Database credentials
    private $host = "localhost";
    private $db_name = "Nonato_RegistrationFormPDO"; // **CRITICAL: Must match your database name**
    private $username = "root";                     // Change if you set a password
    private $password = "";                         // Change if you set a password
    public $conn;

    // Get the database connection
    public function getConnection(){

        $this->conn = null;

        try{
            // PDO connection string
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name,
                                $this->username, $this->password);
            
            // Set error mode to exception for better debugging
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Set character set
            $this->conn->exec("set names utf8");

        }catch(PDOException $exception){
            die("Connection error: " . $exception->getMessage());
        }

        return $this->conn;
    }
}
?>