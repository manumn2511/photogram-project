<?php

$like = new Like();
$comment = new Comment();

?>
<div class="container mt-3">

    <h4 class="mb-3 text-white">Latest Posts</h4>

    <div class="row">

        <?php while ($row = $posts->fetch_assoc()) { ?>
            <?php
            $isLiked = $like->hasLiked($user->id, $row["id"]);
            $likeCount = $like->getLikeCount($row["id"]);
            $comments = $comment->getComments($row["id"]);
            $commentCount = $comment->getCommentCount($row["id"]);
            ?>

            <div class="col-md-6 col-lg-4 mb-4">

                <div class="card shadow-sm h-100">

                    <div class="card-body">

                        <!-- User -->
                        <div class="d-flex align-items-center mb-3">

                            <i class="bi bi-person-circle fs-4 me-2"></i>

                            <strong>
                                <?php echo $row["username"]; ?>
                            </strong>

                        </div>

                        <!-- Image -->
                        <img
                            class="rounded"
                            src="/photogram/uploads/<?php echo $row["image"]; ?>"
                            style="width: 100%; height: 220px; object-fit: cover; display: block;"
                            alt="Post image">

                        <!-- Caption -->
                        <p class="mt-3 mb-0">
                            <span class="text-secondary">Caption:</span> <?php echo $row["caption"]; ?>
                        </p>


                        <!-- Like Controls -->

                        <div class="mt-3 d-flex align-items-center gap-2">

                            <?php if ($isLiked) { ?>

                                <a
                                    href="/photogram/unlike.php?id=<?php echo $row["id"]; ?>"
                                    class="btn btn-sm btn-danger">

                                    <i class="bi bi-heart-fill"></i>
                                    Liked

                                </a>

                            <?php } else { ?>

                                <a
                                    href="/photogram/like.php?id=<?php echo $row["id"]; ?>"
                                    class="btn btn-sm btn-outline-danger">

                                    <i class="bi bi-heart"></i>
                                    Like

                                </a>

                            <?php } ?>

                            <!-- Like Count -->
                            <span class="text-muted">

                                <?php echo $likeCount; ?>
                                <?php echo $likeCount == 1 ? "like" : "likes"; ?>

                            </span>

                            <!-- Comment Count -->
                            <span class="text-muted">
                                <i class="bi bi-chat"></i>

                                <?php echo $commentCount; ?>
                                <?php echo $commentCount == 1 ? "comment" : "comments"; ?>
                            </span>

                            <!-- Owner Controls -->
                            <?php if ($user->id == $row["uid"]) { ?>

                                <a
                                    href="/photogram/edit.php?id=<?php echo $row["id"]; ?>"
                                    class="btn btn-sm btn-primary">

                                    Edit

                                </a>

                                <a
                                    href="/photogram/delete.php?id=<?php echo $row["id"]; ?>"
                                    class="btn btn-sm btn-danger">

                                    Delete

                                </a>

                            <?php } ?>

                        </div>


                        <!-- Comment Form -->

                        <form
                            action="/photogram/comment.php"
                            method="POST"
                            class="my-3">

                            <input
                                type="hidden"
                                name="post_id"
                                value="<?php echo $row["id"]; ?>">

                            <div class="input-group">

                                <input
                                    type="text"
                                    name="comment"
                                    class="form-control"
                                    placeholder="Write a comment..."
                                    required>

                                <button
                                    type="submit"
                                    class="btn btn-primary">

                                    Comment

                                </button>

                            </div>

                        </form>

                        <!-- Comments -->

                        <!-- Comments -->

                        <div style="max-height: 85px; overflow-y: auto; padding-right: 8px;">

                            <?php while ($comment_row = $comments->fetch_assoc()) { ?>

                                <div class="mt-2 border-top pt-2 d-flex justify-content-between align-items-center">

                                    <div>
                                        <strong>
                                            <?php echo $comment_row["username"]; ?>
                                        </strong>

                                        <span>
                                            <?php echo htmlspecialchars($comment_row["comment"], ENT_QUOTES, "UTF-8"); ?>
                                        </span>
                                    </div>

                                    <?php if ($user->id == $comment_row["uid"]) { ?>

                                        <a
                                            href="/photogram/delete_comment.php?id=<?php echo $comment_row["id"]; ?>"
                                            class="text-danger text-decoration-none">

                                            <i class="bi bi-x-lg"></i>

                                        </a>

                                    <?php } ?>

                                </div>

                            <?php } ?>

                        </div>

                    </div>

                </div>

            </div>

        <?php } ?>

    </div>

</div>