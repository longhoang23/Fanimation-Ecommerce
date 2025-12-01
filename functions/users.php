<?php

require_once __DIR__ . '/../includes/database.php';

function users_find_by_email($email) {
    $conn = db_connect();
    if ($conn === null) {
        return null;
    }
    
    $stmt = $conn->prepare(
        "SELECT id, full_name, username, password, email, address, phone, province_id, province_name, ward_id, ward_name, role, created_at, updated_at
         FROM users
         WHERE email = :email AND deleted_at IS NULL"
    );
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch();
    
    return $user ?: null;
}

function users_find_by_username($username) {
    $conn = db_connect();
    if ($conn === null) {
        return null;
    }
    
    $stmt = $conn->prepare(
        "SELECT id, full_name, username, password, email, address, phone, province_id, province_name, ward_id, ward_name, role, created_at, updated_at
         FROM users
         WHERE username = :username AND deleted_at IS NULL"
    );
    $stmt->execute(['username' => $username]);
    $user = $stmt->fetch();
    
    return $user ?: null;
}

function users_find_by_id($id) {
    $conn = db_connect();
    if ($conn === null) {
        return null;
    }
    
    $stmt = $conn->prepare(
        "SELECT id, full_name, username, email, address, phone, province_id, province_name, ward_id, ward_name, role, created_at, updated_at
         FROM users
         WHERE id = :id AND deleted_at IS NULL"
    );
    $stmt->execute(['id' => $id]);
    $user = $stmt->fetch();
    
    return $user ?: null;
}

function users_find_by_oauth($provider, $providerId) {
    $conn = db_connect();
    if ($conn === null) {
        return null;
    }
    
    $conn->exec("
        CREATE TABLE IF NOT EXISTS oauth_users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            provider VARCHAR(50) NOT NULL,
            provider_id VARCHAR(255) NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY unique_provider (provider, provider_id),
            KEY idx_user_id (user_id),
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    
    $stmt = $conn->prepare(
        "SELECT u.id, u.full_name, u.username, u.email, u.address, u.phone, u.province_id, u.province_name, u.ward_id, u.ward_name, u.role, u.created_at, u.updated_at
         FROM users u
         INNER JOIN oauth_users ou ON ou.user_id = u.id
         WHERE ou.provider = :provider AND ou.provider_id = :provider_id AND u.deleted_at IS NULL"
    );
    $stmt->execute(['provider' => $provider, 'provider_id' => $providerId]);
    $user = $stmt->fetch();
    
    return $user ?: null;
}

function users_link_oauth($userId, $provider, $providerId) {
    $conn = db_connect();
    if ($conn === null) {
        return;
    }
    
    $stmt = $conn->prepare(
        "INSERT INTO oauth_users (user_id, provider, provider_id) 
         VALUES (:user_id, :provider, :provider_id)
         ON DUPLICATE KEY UPDATE provider_id = provider_id"
    );
    $stmt->execute([
        'user_id' => $userId,
        'provider' => $provider,
        'provider_id' => $providerId
    ]);
}

function users_create($data) {
    $conn = db_connect();
    if ($conn === null) {
        throw new RuntimeException('Database connection không khả dụng');
    }
    
    $hashedPassword = password_hash($data['password'], PASSWORD_BCRYPT);
    
    $stmt = $conn->prepare(
        "INSERT INTO users (full_name, username, password, email, address, phone, province_id, province_name, ward_id, ward_name, role) 
         VALUES (:full_name, :username, :password, :email, :address, :phone, :province_id, :province_name, :ward_id, :ward_name, :role)"
    );
    
    $stmt->execute([
        'full_name' => $data['full_name'],
        'username' => $data['username'],
        'password' => $hashedPassword,
        'email' => $data['email'],
        'address' => $data['address'] ?? null,
        'phone' => $data['phone'] ?? null,
        'province_id' => $data['province_id'] ?? null,
        'province_name' => $data['province_name'] ?? null,
        'ward_id' => $data['ward_id'] ?? null,
        'ward_name' => $data['ward_name'] ?? null,
        'role' => $data['role'] ?? 'customer',
    ]);
    
    $id = (int) $conn->lastInsertId();
    return users_find_by_id($id);
}

function users_update($id, $data) {
    $conn = db_connect();
    if ($conn === null) {
        return false;
    }
    
    $fields = [];
    $params = ['id' => $id];
    
    if (isset($data['full_name'])) {
        $fields[] = 'full_name = :full_name';
        $params['full_name'] = $data['full_name'];
    }
    if (isset($data['email'])) {
        $fields[] = 'email = :email';
        $params['email'] = $data['email'];
    }
    if (isset($data['address'])) {
        $fields[] = 'address = :address';
        $params['address'] = $data['address'];
    }
    if (isset($data['phone'])) {
        $fields[] = 'phone = :phone';
        $params['phone'] = $data['phone'];
    }
    if (isset($data['role'])) {
        $fields[] = 'role = :role';
        $params['role'] = $data['role'];
    }
    if (isset($data['password'])) {
        $fields[] = 'password = :password';
        $params['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
    }
    if (isset($data['province_id'])) {
        $fields[] = 'province_id = :province_id';
        $params['province_id'] = $data['province_id'];
    }
    if (isset($data['province_name'])) {
        $fields[] = 'province_name = :province_name';
        $params['province_name'] = $data['province_name'];
    }
    if (isset($data['ward_id'])) {
        $fields[] = 'ward_id = :ward_id';
        $params['ward_id'] = $data['ward_id'];
    }
    if (isset($data['ward_name'])) {
        $fields[] = 'ward_name = :ward_name';
        $params['ward_name'] = $data['ward_name'];
    }
    
    if (empty($fields)) {
        return false;
    }
    
    $sql = "UPDATE users SET " . implode(', ', $fields) . " WHERE id = :id AND deleted_at IS NULL";
    $stmt = $conn->prepare($sql);
    return $stmt->execute($params);
}

function users_verify_password($password, $hash) {
    return password_verify($password, $hash);
}

function users_all($filters = []) {
    $conn = db_connect();
    if ($conn === null) {
        return [];
    }
    
    $sql = "SELECT id, full_name, username, email, address, phone, role, created_at, updated_at
            FROM users
            WHERE deleted_at IS NULL";
    
    $params = [];
    
    if (!empty($filters['search'])) {
        $sql .= " AND (full_name LIKE :search OR email LIKE :search OR username LIKE :search)";
        $params['search'] = '%' . $filters['search'] . '%';
    }
    
    if (!empty($filters['role'])) {
        $sql .= " AND role = :role";
        $params['role'] = $filters['role'];
    }
    
    $sql .= " ORDER BY created_at DESC";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll() ?: [];
}

function users_find_by_phone($phone) {
    $conn = db_connect();
    if ($conn === null) {
        return null;
    }
    
    $stmt = $conn->prepare(
        "SELECT id, full_name, username, email, address, phone, province_id, province_name, ward_id, ward_name, role, created_at, updated_at
         FROM users
         WHERE phone = :phone AND deleted_at IS NULL"
    );
    $stmt->execute(['phone' => $phone]);
    return $stmt->fetch() ?: null;
}

