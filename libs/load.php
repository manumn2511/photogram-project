<?php

require_once $_SERVER["DOCUMENT_ROOT"] . "/photogram/classes/Database.class.php";
require_once $_SERVER["DOCUMENT_ROOT"] . "/photogram/classes/Session.class.php";
require_once $_SERVER["DOCUMENT_ROOT"] . "/photogram/classes/User.class.php";
require_once $_SERVER["DOCUMENT_ROOT"] . "/photogram/classes/UserSession.class.php";
require_once $_SERVER["DOCUMENT_ROOT"] . "/photogram/classes/Post.class.php";
require_once $_SERVER["DOCUMENT_ROOT"] . "/photogram/classes/Like.class.php";
require_once $_SERVER["DOCUMENT_ROOT"] . "/photogram/classes/Comment.class.php";

//Load configuration
global $__site_config;

$__site_config_path =
    dirname(
        is_link($_SERVER["DOCUMENT_ROOT"])
            ? readlink($_SERVER["DOCUMENT_ROOT"])
            : $_SERVER["DOCUMENT_ROOT"]
    ) . "/photogramconfig.json";

$__site_config = file_get_contents($__site_config_path);


//configuration helper
function get_config($key, $default = null)
{
    global $__site_config;

    $array = json_decode($__site_config, true);

    if (isset($array[$key])) {
        return $array[$key];
    }

    return $default;
}
//start session
Session::start();

//set cookie while page loads
if (!isset($_COOKIE["visitorId"])) {

    $visitorId = bin2hex(random_bytes(16));

    setcookie(
        "visitorId",
        $visitorId,
        time() + (86400 * 30),
        "/"
    );
}

//Load templates
function load_template($name, $data = [])
{
    extract($data);

    include $_SERVER["DOCUMENT_ROOT"]
        . get_config("base_path")
        . "__templates/$name.php";
}

//get the logged in user details
function getLoggedInUser()
{
    $token = Session::get("session_token");

    if (!$token || !UserSession::authorize($token)) {
        die("Unauthorized");
    }

    $session = new UserSession($token);

    return $session->getUser();
}
