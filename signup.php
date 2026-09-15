<?php

include 'libs/load.php';

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $password = $_POST["password"];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address";
    }

    if (strlen($username) < 3) {
        $errors[] = "Username must be at least 3 characters";
    }

    if (strlen($phone) != 10) {
        $errors[] = "Phone must be 10 digits";
    }
    if (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters";
    }

    if (empty($errors)) {

        try {

            $result = User::signup(
                $username,
                $email,
                $phone,
                $password
            );
            if ($result) {
                header("Location: login.php");
                exit;
            }
        } catch (Exception $e) {

            $errors[] = $e->getMessage();
        }
    }
}

load_template("__header");
load_template("__signup", [
    "errors" => $errors
]);
load_template("__footer");
