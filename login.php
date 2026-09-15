<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
include 'libs/load.php';

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);

    $password = $_POST["password"];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address";
    }
    if (empty($password)) {
        $errors[] = "Password is required";
    }

    if (empty($errors)) {

        $username = User::login($email, $password);

        if ($username === "inactive") {

            $errors[] = "Your account is inactive";
        } elseif ($username === "blocked") {

            $errors[] = "Your account has been blocked";
        } elseif ($username) {

            $result = UserSession::authenticate($username);
            if ($result) {

                header("Location: index.php");
                exit;
            }
        } else {

            $errors[] = "Invalid email or password";
        }
    }
}



load_template("__header");




load_template("__login", [
    "errors" => $errors
]);




load_template("__footer");
