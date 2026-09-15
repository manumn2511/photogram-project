<?php

class Like
{
    private $conn;

    public function __construct()
    {
        $this->conn = Database::getConnection();
    }
    public function addLike($uid, $post_id)
    {
        $sql = "INSERT INTO likes (uid, post_id)
        VALUES (?, ?)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("ii", $uid, $post_id);

        $result = $stmt->execute();

        return $result;
    }
    public function hasLiked($uid, $post_id)
    {
        $sql = "SELECT id FROM likes
        WHERE uid = ?
        AND post_id = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("ii", $uid, $post_id);

        $stmt->execute();

        $result = $stmt->get_result();

        return $result->num_rows > 0;
    }
    public function removeLike($uid, $post_id)
    {
        $sql = "DELETE FROM likes
        WHERE uid = ?
        AND post_id = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("ii", $uid, $post_id);

        $result = $stmt->execute();

        return $result;
    }
    public function getLikeCount($post_id)
    {
        $sql = "SELECT COUNT(*) AS total
        FROM likes
        WHERE post_id = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("i", $post_id);

        $stmt->execute();

        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        return $row["total"];
    }
}
