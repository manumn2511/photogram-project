<?php

require_once $_SERVER["DOCUMENT_ROOT"] . "/photogram/libs/load.php";

$user = getLoggedInUser();

$comment_id = $_GET["id"];
$comment = new Comment();

$result = $comment->getCommentById($comment_id);

if ($result->num_rows == 0) {
    die("Comment not found");
}

$comment_row = $result->fetch_assoc();

if ($user->id != $comment_row["uid"]) {
    die("You are not allowed to delete this comment");
}
$result = $comment->deleteComment($comment_id);

if ($result) {
    header("Location: /photogram/index.php");
    exit;
}

die("Unable to delete comment");
