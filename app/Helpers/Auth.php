<?php
class Auth {
    
    public static function login($user, $type = 'user') {
        $_SESSION['user'] = [
            'id' => $user['id'],
            'username' => $user['username'],
            'email' => $user['email'],
            'type' => $type
        ];
    }
    
    public static function check() {
        return isset($_SESSION['user']) && !empty($_SESSION['user']);
    }
    
    public static function user() {
        return $_SESSION['user'] ?? null;
    }
    
    public static function isAdmin() {
        return isset($_SESSION['user']['type']) && $_SESSION['user']['type'] == 'admin';
    }
    
    public static function logout() {
        session_destroy();
    }
}
?>