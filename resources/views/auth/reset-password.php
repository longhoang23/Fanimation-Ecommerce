<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt lại mật khẩu - Fanimation</title>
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
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <h1>Đặt lại mật khẩu</h1>
            
            <?php if ($error = session_flash('error')): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <?php if (isset($otp_verified) && $otp_verified): ?>
                <div class="otp-info" style="background: rgba(34, 197, 94, 0.15); color: #047857; margin-bottom: 1.5rem;">
                    ✓ Xác thực OTP thành công! Vui lòng đặt lại mật khẩu mới.
                    <?php if (!empty($identifier)): ?>
                        <br><small>Email: <?= htmlspecialchars($identifier) ?></small>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="/reset-password" class="auth-form">
                <?php if (isset($token) && !empty($token)): ?>
                    <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
                <?php endif; ?>
                <div>
                    <label for="password">Mật khẩu mới *</label>
                    <input type="password" id="password" name="password" required autocomplete="new-password" minlength="6">
                </div>
                <div>
                    <label for="confirm_password">Xác nhận mật khẩu *</label>
                    <input type="password" id="confirm_password" name="confirm_password" required minlength="6">
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 0.5rem;">
                    Đặt lại mật khẩu
                </button>
            </form>
        </div>
    </div>
</body>
</html>

