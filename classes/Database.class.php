<?php
class Database
{
    public static $conn = null;
    public static function getConnection()
    {
        if (Database::$conn == null) {
            $servername = get_config("db_servername");
            $username = get_config("db_username");
            $password = get_config("db_password");
            $dbname = get_config("db_dbname");
            // Create connection
            $conn = new mysqli($servername, $username, $password, $dbname);

            // Check connection
            if ($conn->connect_error) {
                throw new Exception("Connection failed: " . $conn->connect_error);
            }
            Database::$conn = $conn;
        }
        return Database::$conn;
    }
}
