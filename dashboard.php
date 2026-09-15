<?php


require_once $_SERVER["DOCUMENT_ROOT"] . "/photogram/libs/load.php";

$token = Session::get("session_token");

if (UserSession::authorize($token)) {

    echo "Welcome to Dashboard";
} else {

    header("Location: login.php");
    exit;
}
