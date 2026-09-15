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
    die("You are not allowed to edit this post");
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $caption = $_POST["caption"];
    $result = $post->update($post_id, $caption);

    if ($result) {
        header("Location: /photogram/index.php");
        exit;
    }
}
?>



<?php load_template("__header"); ?>

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-8 col-lg-6">

            <div class="card shadow-sm">

                <div class="card-body">

                    <h3 class="mb-4">Edit Post</h3>

                    <!-- Current Image -->
                    <img
                        src="/photogram/uploads/<?php echo $row["image"]; ?>"
                        class="img-fluid rounded mb-4"
                        alt="Post image">

                    <form method="POST">

                        <div class="mb-3">

                            <label class="form-label">
                                Caption
                            </label>

                            <input
                                type="text"
                                name="caption"
                                class="form-control"
                                value="<?php echo $row["caption"]; ?>">

                        </div>

                        <button
                            type="submit"
                            class="btn btn-primary">
                            Update Post
                        </button>

                        <a
                            href="/photogram/index.php"
                            class="btn btn-secondary">
                            Cancel
                        </a>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>


<?php load_template("__footer"); ?>