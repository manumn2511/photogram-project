
<?php


class UserSession
{
    private $conn;
    private $token;
    private $data;
    private $uid;

    public static function authenticate($username)
    {



        $user = new User($username);
        $conn = Database::getConnection();
        $ip = $_SERVER["REMOTE_ADDR"];
        $agent = $_SERVER["HTTP_USER_AGENT"];
        $visitorId = $_COOKIE["visitorId"];
        $token = bin2hex(random_bytes(32));
        $sql = "INSERT INTO `session`
        (`uid`, `token`, `login_time`, `ip`, `user_agent`, `active`, `visitorId`)
        VALUES (?, ?, NOW(), ?, ?, 1, ?)";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "issss",
            $user->id,
            $token,
            $ip,
            $agent,
            $visitorId
        );

        $result = $stmt->execute();
        if ($result) {
            Session::set("session_token", $token);
            return true;
        } else {
            return false;
        }
    }
    // Token Authorisation
    public static function authorize($token)
    {
        try {
            $session = new UserSession($token);
            if ($session->isValid() && $session->isActive()) {
                if ($_SERVER["REMOTE_ADDR"] == $session->getIP()) {
                    if ($_SERVER["HTTP_USER_AGENT"] == $session->getUserAgent()) {
                        if ($_COOKIE["visitorId"] == $session->getVisitorId()) {

                            return true;
                        }
                    }
                }
            }
            return false;
        } catch (Exception $e) {

            return false;
        }
    }

    public function __construct($token)
    {
        $this->conn = Database::getConnection();
        $this->token = $token;
        $sql = "SELECT * FROM session WHERE token = ? LIMIT 1";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("s", $token);

        $stmt->execute();

        $result = $stmt->get_result();
        if ($result->num_rows) {
            $row = $result->fetch_assoc();
            $this->data = $row;
            $this->uid = $row["uid"];
        } else {
            throw new Exception("Session is invalid");
        }
    }

    public function getUser()
    {
        return new User($this->uid);
    }

    public function isValid()
    {
        if (isset($this->data["login_time"])) {
            $login_time = DateTime::createFromFormat(
                'Y-m-d H:i:s',
                $this->data["login_time"]
            );
            if (3600 > time() - $login_time->getTimestamp()) {
                return true;
            } else {
                return false;
            }
        } else {
            throw new Exception("Login time is null");
        }
    }

    public function isActive()
    {
        if (isset($this->data["active"])) {
            return $this->data["active"] ? true : false;
        }
    }

    public function getIP()
    {
        return isset($this->data["ip"]) ? $this->data["ip"] : false;
    }
    public function getUserAgent()
    {
        return isset($this->data["user_agent"])
            ? $this->data["user_agent"]
            : false;
    }
    public function getVisitorId()
    {
        return isset($this->data["visitorId"])
            ? $this->data["visitorId"]
            : false;
    }

    public function logout()
    {
        $sql = "UPDATE session
        SET active = 0
        WHERE token = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("s", $this->token);

        return $stmt->execute();

        return $this->conn->query($sql);
    }
}
