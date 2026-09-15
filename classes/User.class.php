<?php

class User
{
    private $conn;
    public $id;
    public $username;
    public static function signup($username, $email, $phone, $password)
    {

        $conn = Database::getConnection();
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO auth (username, email, password, phone)
        VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "ssss",
            $username,
            $email,
            $hashed_password,
            $phone
        );
        $result = $stmt->execute();

        if (!$result) {
            throw new Exception($conn->error);
        }

        return $result;
    }

    public static function login($email, $password)
    {
        $conn = Database::getConnection();
        $sql = "SELECT * FROM auth WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user["password"])) {

                if ($user["active"] != 1) {
                    return "inactive";
                }
                if ($user["blocked"] == 1) {
                    return "blocked";
                }

                return $user["username"];
            }
        }
        return false;
    }

    public function __construct($username)
    {
        $this->conn = Database::getconnection();
        $this->username = $username;
        $this->id = null;

        $sql = "SELECT id, username
        FROM auth
        WHERE username = ? OR id = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("ss", $username, $username);

        $stmt->execute();

        $result = $stmt->get_result();
        if ($result->num_rows) {
            $row = $result->fetch_assoc();
            $this->id = $row["id"];
            $this->username = $row["username"];
        } else {
            throw new Exception("Username doesn't exist");
        }
    }
}
