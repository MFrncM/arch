<?php
class login extends config {
    private $username;
    private $password;

    public function __construct($username, $password) {
        parent::__construct();
        $this->username = $username;
        $this->password = $password;
    }

    public function process_login() {
        try {
            $con = $this->con();
            $stmt = $con->prepare("SELECT id, password, name, credentials FROM tbl_account WHERE uname = ? LIMIT 1");
            $stmt->execute([$this->username]);
            
            if ($stmt->rowCount() === 1) {
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                $id = $row['id'];
                $hashedPassword = $row['password'];
                $name = $row['name'];
                $credentials = $row['credentials'];

                // Verify password — supports bcrypt and legacy MD5 (auto-migrates on login)
                $verified = false;

                if (password_verify($this->password, $hashedPassword)) {
                    // Modern bcrypt hash — verified
                    $verified = true;
                } elseif (strlen($hashedPassword) === 32 && ctype_xdigit($hashedPassword)) {
                    // Legacy MD5 hash — verify then migrate to bcrypt silently
                    if (md5($this->password) === $hashedPassword) {
                        $verified = true;
                        $newHash = password_hash($this->password, PASSWORD_BCRYPT, ['cost' => 12]);
                        $migrate = $con->prepare("UPDATE tbl_account SET password = ? WHERE id = ?");
                        $migrate->execute([$newHash, $id]);
                    }
                }

                if ($verified) {
                    // Check account is active
                    $statusCheck = $con->prepare("SELECT status FROM tbl_account WHERE id = ?");
                    $statusCheck->execute([$id]);
                    $acc = $statusCheck->fetch(PDO::FETCH_ASSOC);
                    if ($acc && isset($acc['status']) && (int)$acc['status'] === 0) {
                        throw new Exception('Your account has been deactivated. Contact the administrator.');
                    }

                    // Update last login timestamp
                    try {
                        $upd = $con->prepare("UPDATE tbl_account SET last_login = NOW() WHERE id = ?");
                        $upd->execute([$id]);
                    } catch (Exception $e) { /* column may not exist yet */ }

                    // Set session variables
                    $_SESSION['id'] = $id;
                    $_SESSION['uname'] = $this->username;
                    $_SESSION['name'] = $name;
                    $_SESSION['credentials'] = $credentials;
                    $_SESSION['last_activity'] = time();

                    // Set user role for modern dashboard
                    $_SESSION['user_role'] = ($credentials === '1') ? 'admin' : 'user';

                    return true;
                } else {
                    throw new Exception('Invalid username or password.');
                }
            } else {
                throw new Exception('Invalid username or password.');
            }
        } catch (PDOException $e) {
            error_log('Login database error: ' . $e->getMessage());
            throw new Exception('Login failed. Please try again later.');
        }
    }
}
?>
