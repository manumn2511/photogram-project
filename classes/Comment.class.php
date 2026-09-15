<?php

class Comment
{
    private $conn;

    public function __construct()
    {
        $this->conn = Database::getConnection();
    }
    public function addComment($uid, $post_id, $comment)
    {
        $sql = "INSERT INTO comments (uid, post_id, comment)
        VALUES (?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("iis", $uid, $post_id, $comment);

        $result = $stmt->execute();

        return $result;
    }
    public function getComments($post_id)
    {
        $sql = "SELECT comments.*, auth.username
        FROM comments
        JOIN auth ON comments.uid = auth.id
        WHERE comments.post_id = ?
        ORDER BY comments.created_at DESC";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("i", $post_id);

        $stmt->execute();

        $result = $stmt->get_result();

        return $result;
    }
    public function getCommentById($comment_id)
    {
        $sql = "SELECT * FROM comments WHERE id = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("i", $comment_id);

        $stmt->execute();

        $result = $stmt->get_result();

        return $result;
    }
    public function deleteComment($comment_id)
    {
        $sql = "DELETE FROM comments WHERE id = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("i", $comment_id);

        $stmt->execute();

        $result = $stmt->get_result();

        return $result;
    }
    public function getCommentCount($post_id)
    {
        $sql = "SELECT COUNT(*) AS total
        FROM comments
        WHERE post_id = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("i", $post_id);

        $stmt->execute();

        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        return $row["total"];
    }
}
