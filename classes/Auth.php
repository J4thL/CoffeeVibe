<?php
class Auth {
    private PDO $db;

    public function __construct(PDO $database) {
        $this->db = $database;
    }

    public function register(string $name, string $email, string $password): bool|string {
        $check = $this->db->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);

        if ($check->fetch()) {
            return "That email address is already registered.";
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare(
            "INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)"
        );
        $stmt->execute([$name, $email, $hash]);

        return true;
    }

    public function login(string $email, string $password): bool {
        $stmt = $this->db->prepare(
            "SELECT id, full_name, email, password FROM users WHERE email = ?"
        );
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user["password"])) {
            return false;
        }

        session_regenerate_id(true);
        $_SESSION["user_id"] = (int)$user["id"];
        $_SESSION["user_name"] = $user["full_name"];
        $_SESSION["user_email"] = $user["email"];

        return true;
    }

    public function isLoggedIn(): bool {
        return isset($_SESSION["user_id"]);
    }

    public function logout(): void {
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), "", time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
    }
}
