<!-- Header -->
<?php


require_once $_SERVER["DOCUMENT_ROOT"] . "/photogram/libs/load.php";

$token = Session::get("session_token");

if (!UserSession::authorize($token)) {
    header("Location: login.php");
    exit;
}
$session = new UserSession($token);
$user = $session->getUser();
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $caption = $_POST["caption"];

    $image = $_FILES["image"];

    $tmp_name = $image["tmp_name"];
    $file_extension = pathinfo(
        $image["name"],
        PATHINFO_EXTENSION
    );

    $file_name = uniqid() . "." . $file_extension;

    $upload_path = $_SERVER["DOCUMENT_ROOT"]
        . "/photogram/uploads/"
        . $file_name;

    $result = move_uploaded_file($tmp_name, $upload_path);
    if ($result) {

        $post = new Post();

        $post_created = $post->create(
            $user->id,
            $file_name,
            $caption
        );
    }
}
$post = new Post();
$posts = $post->getAll();


load_template("__header");

// <!-- body -->

load_template("__navbar", [
    "user" => $user
]);


?>

<div class="container mt-5">

    <h1 class="ont-italicc text-white">Welcome, <?php echo $user->username; ?>😎</h1>

</div>


<!-- footer -->
<?php
load_template("__upload", ["user" => $user]);
load_template("__feeds", [
    "posts" => $posts,
    "user" => $user
]);

require $_SERVER["DOCUMENT_ROOT"] . "/photogram/__templates/__footer.php";
?>