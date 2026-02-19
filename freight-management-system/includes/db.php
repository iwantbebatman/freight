<?php

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');

define('DB_HR', 'hr1_subsystem');
define('DB_HR1', 'hr1_subsystem');
define('DB_HR2', 'hr1_subsystem');
define('DB_HR3', 'hr1_subsystem');
define('DB_HR4', 'hr1_subsystem');
define('DB_LOG1', 'log1_subsystem');
define('DB_LOG2', 'log2_subsystem');
define('DB_CORE1', 'core1_subsystem');
define('DB_CORE2', 'core2_subsystem');
define('DB_FIN', 'fin_subsystem');

function getDBConnection($subsystem) {
    static $connections = [];
    
    $subsystem = strtolower($subsystem);
    
    if (isset($connections[$subsystem])) {
        return $connections[$subsystem];
    }
    
    $dbMap = [
        'hr' => DB_HR,
        'hr1' => DB_HR1,
        'hr2' => DB_HR2,
        'hr3' => DB_HR3,
        'hr4' => DB_HR4,
        'log1' => DB_LOG1,
        'log2' => DB_LOG2,
        'core1' => DB_CORE1,
        'core2' => DB_CORE2,
        'fin' => DB_FIN,
    ];
    
    if (!isset($dbMap[$subsystem])) {
        throw new Exception("Unknown subsystem: {$subsystem}");
    }
    
    $dbName = $dbMap[$subsystem];
    
    try {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, $dbName);
        
        if ($conn->connect_error) {
            throw new Exception("Connection failed for {$subsystem}: " . $conn->connect_error);
        }
        
        $conn->set_charset("utf8mb4");
        
        $connections[$subsystem] = $conn;
        
        return $conn;
    } catch (Exception $e) {
        error_log("DB Connection Error ({$subsystem}): " . $e->getMessage());
        throw $e;
    }
}

function getHRDBConnection() {
    return getDBConnection('hr');
}

function getHR1DBConnection() {
    return getDBConnection('hr1');
}

function getHR2DBConnection() {
    return getDBConnection('hr2');
}

function getHR3DBConnection() {
    return getDBConnection('hr3');
}

function getHR4DBConnection() {
    return getDBConnection('hr4');
}

function getLOG1DBConnection() {
    return getDBConnection('log1');
}

function getLOG2DBConnection() {
    return getDBConnection('log2');
}

function getCORE1DBConnection() {
    return getDBConnection('core1');
}

function getCORE2DBConnection() {
    return getDBConnection('core2');
}

function getFINDBConnection() {
    return getDBConnection('fin');
}
