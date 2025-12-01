<?php

require_once __DIR__ . '/config.php';

$GLOBALS['db_connection'] = null;

function db_connect() {
    if ($GLOBALS['db_connection'] !== null) {
        return $GLOBALS['db_connection'];
    }
    
    $config = config_get('database');
    if ($config === null) {
        return null;
    }
    
    try {
        $driver = $config['driver'] ?? 'mysql';
        if ($driver === 'mysql') {
            $dsn = sprintf(
                'mysql:host=%s;port=%d;dbname=%s;charset=%s',
                $config['host'],
                $config['port'],
                $config['database'],
                $config['charset'] ?? 'utf8mb4'
            );
        } elseif ($driver === 'sqlsrv') {
            $dsn = sprintf(
                'sqlsrv:Server=%s,%d;Database=%s',
                $config['host'],
                $config['port'],
                $config['database']
            );
        } else {
            throw new PDOException(sprintf('Driver %s chưa được hỗ trợ', $driver));
        }
        
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ];
        
        $GLOBALS['db_connection'] = new PDO($dsn, $config['username'], $config['password'], $options);
        
        try {
            $GLOBALS['db_connection']->exec("SET time_zone = '+07:00'");
        } catch (PDOException $e) {
            error_log("Warning: Could not set MySQL timezone: " . $e->getMessage());
        }
        
        return $GLOBALS['db_connection'];
    } catch (PDOException $e) {
        if (!($config['fallback_to_sample'] ?? false)) {
            throw $e;
        }
        return null;
    }
}

