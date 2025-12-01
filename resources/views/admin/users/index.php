<?php
$title = 'Quản lý Người dùng';
$currentPage = 'users';
ob_start();
?>

<style>
.user-avatar {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 600;
    font-size: 1.1rem;
    text-transform: uppercase;
}
.user-name-cell {
    font-weight: 500;
    color: #0b132b;
}
.user-email-cell {
    color: #64748b;
    font-size: 0.9rem;
}
.role-badge {
    display: inline-block;
    padding: 0.35rem 0.75rem;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 500;
}
.role-admin {
    background: #fee2e2;
    color: #dc2626;
}
.role-customer {
    background: #dbeafe;
    color: #0b5ed7;
}
.user-info {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}
</style>

<div class="admin-header">
    <h1>Quản lý Người dùng</h1>
    <a href="/admin/users/create" class="btn btn-primary">+ Thêm người dùng</a>
</div>

<div class="admin-table">
    <table>
        <thead>
            <tr>
                <th style="width: 80px;">Avatar</th>
                <th>Họ tên</th>
                <th>Email</th>
                <th>Username</th>
                <th>Số điện thoại</th>
                <th>Vai trò</th>
                <th style="width: 150px;">Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($users)): ?>
            <tr>
                <td colspan="7" style="text-align: center; padding: 3rem; color: #64748b;">
                    Chưa có người dùng nào. <a href="/admin/users/create">Thêm người dùng đầu tiên</a>
                </td>
            </tr>
            <?php else: ?>
                <?php foreach ($users as $user): 
                    $initials = '';
                    $nameParts = explode(' ', $user['full_name'] ?? '');
                    if (count($nameParts) >= 2) {
                        $initials = mb_substr($nameParts[0], 0, 1) . mb_substr($nameParts[count($nameParts) - 1], 0, 1);
                    } else {
                        $initials = mb_substr($user['full_name'] ?? 'U', 0, 2);
                    }
                    $initials = mb_strtoupper($initials);
                ?>
                <tr>
                    <td>
                        <div class="user-avatar">
                            <?= htmlspecialchars($initials) ?>
                        </div>
                    </td>
                    <td>
                        <div class="user-info">
                            <div>
                                <div class="user-name-cell"><?= htmlspecialchars($user['full_name'] ?? '') ?></div>
                            </div>
                        </div>
                    </td>
                    <td class="user-email-cell"><?= htmlspecialchars($user['email'] ?? '') ?></td>
                    <td><code style="background: #f1f5f9; padding: 0.25rem 0.5rem; border-radius: 4px;"><?= htmlspecialchars($user['username'] ?? '') ?></code></td>
                    <td><?= htmlspecialchars($user['phone'] ?? '—') ?></td>
                    <td>
                        <span class="role-badge <?= ($user['role'] ?? 'customer') === 'admin' ? 'role-admin' : 'role-customer' ?>">
                            <?= ($user['role'] ?? 'customer') === 'admin' ? 'Quản trị' : 'Khách hàng' ?>
                        </span>
                    </td>
                    <td>
                        <div style="display: flex; gap: 0.5rem;">
                            <a href="/admin/users/edit?id=<?= $user['id'] ?? '' ?>" 
                               class="btn btn-outline btn-sm" 
                               style="flex: 1; text-align: center;">Sửa</a>
                            <form method="POST" 
                                  action="/admin/users/delete" 
                                  style="display: inline; flex: 1;" 
                                  onsubmit="return confirm('Bạn chắc chắn muốn xóa người dùng này?');">
                                <input type="hidden" name="id" value="<?= $user['id'] ?? '' ?>">
                                <button type="submit" 
                                        class="btn btn-outline btn-sm" 
                                        style="width: 100%; color: #dc2626; border-color: #dc2626;">
                                    Xóa
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
?>

