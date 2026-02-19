<?php

require_once dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'db.php';
require_once dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'auth_helpers.php';

/**
 * Start HR session
 * @param int $lifetime Session lifetime in seconds
 */
function startHRSession($lifetime = 3600) {
    startSubsystemSession('hr_session', $lifetime);
}

/**
 * Start HR1 session (backward compatibility)
 * Maps to the unified HR session
 * @param int $lifetime Session lifetime in seconds
 */
function startHR1Session($lifetime = 3600) {
    startHRSession($lifetime);
}


define('HR_SESSION_TIMEOUT', 3600);
define('HR_SESSION_NAME', 'hr_session');
