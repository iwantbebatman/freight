<?php

function startSubsystemSession($sessionName, $lifetime = 3600) {
    if (session_status() === PHP_SESSION_NONE) {
        session_name($sessionName);
        session_set_cookie_params([
            'lifetime' => $lifetime,
            'path' => '/',
            'domain' => '',
            'secure' => false,
            'httponly' => true,
            'samesite' => 'Lax'
        ]);
        session_start();
    } else {
        $currentSessionName = session_name();
        if ($currentSessionName !== $sessionName) {
            session_write_close();
            session_name($sessionName);
            session_set_cookie_params([
                'lifetime' => $lifetime,
                'path' => '/',
                'domain' => '',
                'secure' => false,
                'httponly' => true,
                'samesite' => 'Lax'
            ]);
            session_start();
        }
    }
}

function checkRole($userRole, $requiredRole) {
    return $userRole === $requiredRole;
}

function checkAnyRole($userRole, $roles) {
    return in_array($userRole, $roles);
}
