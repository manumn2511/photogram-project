<?php

include 'libs/load.php';

$token = Session::get("session_token");

if ($token) {
    $session = new UserSession($token);
    $session->logout();
}

Session::destroy();

header("Location: login.php");
exit;
