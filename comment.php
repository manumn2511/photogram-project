<?php

require_once $_SERVER["DOCUMENT_ROOT"] . "/photogram/libs/load.php";

$user = getLoggedInUser();
$post_id = $_POST["post_id"];

$comment_text = $_POST["comment"];
$post = new Post();

$result = $post->getById($post_id);

if ($result->num_rows == 0) {
    die("Post not found");
}
$comment = new Comment();

$result = $comment->addComment(
    $user->id,
    $post_id,
    $comment_text
);

if ($result) {
    header("Location: /photogram/index.php");
    exit;
}

die("Unable to add comment");
