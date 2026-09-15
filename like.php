<?php


require_once $_SERVER["DOCUMENT_ROOT"] . "/photogram/libs/load.php";

$post_id = $_GET["id"];

$user = getLoggedInUser();

$post = new Post();

$result = $post->getById($post_id);

if ($result->num_rows == 0) {
    die("Post not found");
}
$like = new Like();

if (!$like->hasLiked($user->id, $post_id)) {

    $like->addLike($user->id, $post_id);
}

header("Location: /photogram/index.php");
exit;
