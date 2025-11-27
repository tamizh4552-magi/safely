<?php
// password.php
// PHP 5.6 compatible password handler without password_hash()

class SimplePassword {

    // Generate a random salt
    public static function generateSalt($length = 16) {
        return substr(str_shuffle("abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789./"), 0, $length);
    }

    // Create password hash
    public static function hash($password) {
        $salt = self::generateSalt();
        $hash = hash('sha256', $salt . $password);
        return $salt . ':' . $hash;
    }

    // Verify password
    public static function verify($password, $stored) {
        $parts = explode(':', $stored);

        if (count($parts) !== 2) {
            return false;
        }

        $salt = $parts[0];
        $stored_hash = $parts[1];

        $check_hash = hash('sha256', $salt . $password);

        return ($stored_hash === $check_hash);
    }
}
?>
