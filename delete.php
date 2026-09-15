<?php

require_once $_SERVER["DOCUMENT_ROOT"] . "/photogram/libs/load.php";

$post_id = $_GET["id"];
$user = getLoggedInUser();
$post = new Post();

$result = $post->getById($post_id);
if ($result->num_rows == 0) {
    die("Post not found");
}
$row = $result->fetch_assoc();


if ($user->id != $row["uid"]) {
    die("You are not allowed to delete this post");
}

$image_path = $_SERVER["DOCUMENT_ROOT"]
    . "/photogram/uploads/"
    . $row["image"];
if (file_exists($image_path)) {
    unlink($image_path);
}
$result = $post->delete($post_id);
if ($result) {
    header("Location: /photogram/index.php");
    exit;
}
