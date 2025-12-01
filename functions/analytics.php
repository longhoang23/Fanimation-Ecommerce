<?php

require_once __DIR__ . '/../includes/database.php';

function analytics_increment_visit() {
    $conn = db_connect();
    $storageFile = __DIR__ . '/../storage/analytics.json';
    
    if ($conn === null) {
        $data = analytics_read_from_file($storageFile);
        $data['visits']++;
        $data['last_visit'] = date('c');
        analytics_write_to_file($storageFile, $data);
        return $data;
    }
    
    try {
        $conn->exec(
            "CREATE TABLE IF NOT EXISTS analytics (
                id INT PRIMARY KEY,
                visits INT NOT NULL DEFAULT 0,
                last_visit DATETIME NULL
            )"
        );
        
        $conn->exec(
            "INSERT INTO analytics (id, visits, last_visit)
             VALUES (1, 0, NOW())
             ON DUPLICATE KEY UPDATE last_visit = last_visit"
        );
        
        $conn->exec("UPDATE analytics SET visits = visits + 1, last_visit = NOW() WHERE id = 1");
        $stmt = $conn->prepare("SELECT visits, last_visit FROM analytics WHERE id = 1");
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($row === false || empty($row)) {
            return [
                'visits' => 1,
                'last_visit' => date('c')
            ];
        }
        
        return [
            'visits' => (int) ($row['visits'] ?? 1),
            'last_visit' => $row['last_visit'] ? (string) $row['last_visit'] : date('c')
        ];
    } catch (PDOException $e) {
        error_log("Error in analytics_increment_visit: " . $e->getMessage());
        $data = analytics_read_from_file($storageFile);
        $data['visits']++;
        $data['last_visit'] = date('c');
        analytics_write_to_file($storageFile, $data);
        return $data;
    }
}

function analytics_get_visit_count() {
    $conn = db_connect();
    $storageFile = __DIR__ . '/../storage/analytics.json';
    
    if ($conn === null) {
        return analytics_read_from_file($storageFile);
    }
    
    try {
        $conn->exec(
            "CREATE TABLE IF NOT EXISTS analytics (
                id INT PRIMARY KEY,
                visits INT NOT NULL DEFAULT 0,
                last_visit DATETIME NULL
            )"
        );
        
        // Đảm bảo có record với id = 1
        $conn->exec(
            "INSERT INTO analytics (id, visits, last_visit)
             VALUES (1, 0, NOW())
             ON DUPLICATE KEY UPDATE id = id"
        );
        
        $stmt = $conn->prepare("SELECT visits, last_visit FROM analytics WHERE id = 1");
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($row === false || empty($row)) {
            // Nếu không có dữ liệu, tạo mới
            $conn->exec("INSERT INTO analytics (id, visits, last_visit) VALUES (1, 0, NOW())");
            return [
                'visits' => 0,
                'last_visit' => null
            ];
        }
        
        return [
            'visits' => (int) ($row['visits'] ?? 0),
            'last_visit' => $row['last_visit'] ? (string) $row['last_visit'] : null
        ];
    } catch (PDOException $e) {
        error_log("Error in analytics_get_visit_count: " . $e->getMessage());
        error_log("Stack trace: " . $e->getTraceAsString());
        return analytics_read_from_file($storageFile);
    } catch (Exception $e) {
        error_log("Unexpected error in analytics_get_visit_count: " . $e->getMessage());
        return analytics_read_from_file($storageFile);
    }
}

function analytics_read_from_file($file) {
    if (!file_exists($file)) {
        return ['visits' => 0, 'last_visit' => null];
    }
    
    $content = file_get_contents($file);
    $decoded = json_decode($content, true);
    if (!is_array($decoded)) {
        return ['visits' => 0, 'last_visit' => null];
    }
    return $decoded;
}

function analytics_write_to_file($file, $data) {
    $dir = dirname($file);
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
    file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

