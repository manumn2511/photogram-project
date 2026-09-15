<?php

class Post
{
    private $conn;
    public function __construct()
    {
        $this->conn = Database::getConnection();
    }
    public function create($uid, $image, $caption)
    {
        $sql = "INSERT INTO posts (uid, image, caption, created_at)
            VALUES (?, ?, ?, NOW())";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("iss", $uid, $image, $caption);

        $result = $stmt->execute();

        return $result;
    }
    public function getAll()
    {
        $sql = "SELECT posts.*, auth.username
        FROM posts
        JOIN auth ON posts.uid = auth.id
        ORDER BY posts.created_at DESC";

        $result = $this->conn->query($sql);

        return $result;
    }
    public function getById($post_id)
    {
        $sql = "SELECT * FROM posts WHERE id = ? LIMIT 1";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("i", $post_id);

        $stmt->execute();

        $result = $stmt->get_result();

        return $result;
    }
    public function delete($post_id)
    {
        $sql = "DELETE FROM posts WHERE id = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("i", $post_id);

        $result = $stmt->execute();

        return $result;
    }
    public function update($post_id, $caption)
    {
        $sql = "UPDATE posts
            SET caption = ?
            WHERE id = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("si", $caption, $post_id);

        $result = $stmt->execute();

        return $result;
    }
}
