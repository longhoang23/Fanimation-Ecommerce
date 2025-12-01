<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - Fanimation</title>
    <link rel="stylesheet" href="/assets/css/app.css">
    <style>
        .auth-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #0b5ed7, #00a8e8);
            padding: 2rem;
        }
        .auth-card {
            background: #fff;
            border-radius: 20px;
            padding: 2.5rem;
            width: 100%;
            max-width: 420px;
            max-height: 95vh;
            overflow-y: auto;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }
        .auth-card h1 {
            margin: 0 0 1.5rem;
            color: #0b132b;
            font-size: 1.8rem;
        }
        .auth-form {
            display: grid;
            gap: 1.2rem;
        }
        .auth-form label {
            font-weight: 600;
            color: #405067;
            font-size: 0.9rem;
        }
        .auth-form input {
            width: 100%;
            padding: 0.75rem 1rem;
            border-radius: 12px;
            border: 1px solid rgba(11, 19, 43, 0.15);
            font-size: 1rem;
        }
        .auth-form input:focus {
            outline: none;
            border-color: #0b5ed7;
            box-shadow: 0 0 0 3px rgba(11, 94, 215, 0.1);
        }
        .alert {
            padding: 0.75rem 1rem;
            border-radius: 12px;
            margin-bottom: 1rem;
            font-weight: 600;
        }
        .alert-error {
            background: rgba(239, 68, 68, 0.15);
            color: #b91c1c;
        }
        .alert-success {
            background: rgba(34, 197, 94, 0.15);
            color: #047857;
        }
        .auth-link {
            text-align: center;
            margin-top: 1.5rem;
            color: #61708a;
        }
        .auth-link a {
            color: #0b5ed7;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <h1>Đăng nhập</h1>
            
            <?php if ($error = session_flash('error')): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            
            <?php if ($success = session_flash('success')): ?>
                <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <form method="POST" action="/login" class="auth-form">
                <div>
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required autocomplete="email">
                </div>
                <div>
                    <label for="password">Mật khẩu</label>
                    <input type="password" id="password" name="password" required autocomplete="current-password">
                </div>
                <div style="text-align: right; margin-top: -0.5rem;">
                    <a href="/forgot-password" style="color: #0b5ed7; font-size: 0.85rem; text-decoration: none;">Quên mật khẩu?</a>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 0.5rem;">
                    Đăng nhập
                </button>
            </form>

            <div style="margin: 1.5rem 0; text-align: center; position: relative; height: 1.5rem;">
                <div style="position: absolute; inset: 0; display: flex; align-items: center; z-index: 1;">
                    <div style="flex: 1; height: 1px; background: rgba(11, 19, 43, 0.15);"></div>
                    <span style="padding: 0 1rem; background: #fff; color: #61708a; font-size: 0.85rem; position: relative; z-index: 2;">Hoặc</span>
                    <div style="flex: 1; height: 1px; background: rgba(11, 19, 43, 0.15);"></div>
                </div>
            </div>

            <div style="display: grid; gap: 0.75rem; margin-top: 0.5rem;">
                <a href="/auth/google" class="btn btn-outline" style="width: 100%; display: flex; align-items: center; justify-content: center; gap: 0.5rem; text-decoration: none;">
                    <svg width="18" height="18" viewBox="0 0 24 24"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/></svg>
                    Đăng nhập với Google
                </a>
                <a href="/auth/facebook" class="btn btn-outline" style="width: 100%; display: flex; align-items: center; justify-content: center; gap: 0.5rem; background: #1877F2; color: #fff; border-color: #1877F2; text-decoration: none;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    Đăng nhập với Facebook
                </a>
            </div>

            <div class="auth-link">
                Chưa có tài khoản? <a href="/register">Đăng ký ngay</a>
            </div>
            <div class="auth-link" style="margin-top: 0.5rem;">
                <a href="/">← Về trang chủ</a>
            </div>
        </div>
    </div>
</body>
</html>

