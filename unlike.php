<?php

require_once $_SERVER["DOCUMENT_ROOT"] . "/photogram/libs/load.php";

$post_id = $_GET["id"];

$user = getLoggedInUser();
$like = new Like();

$result = $like->removeLike($user->id, $post_id);

header("Location: /photogram/index.php");
exit;
