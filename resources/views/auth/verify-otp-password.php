<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xác thực OTP - Đặt lại mật khẩu - Fanimation</title>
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
            text-align: center;
            letter-spacing: 0.5rem;
            font-size: 1.5rem;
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
        .otp-info {
            background: #f0f6ff;
            padding: 1rem;
            border-radius: 12px;
            margin-bottom: 1rem;
            text-align: center;
            color: #405067;
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <h1>Xác thực OTP</h1>
            
            <?php if ($error = session_flash('error')): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <div class="otp-info">
                Mã OTP đã được gửi đến: <strong><?= htmlspecialchars($identifier ?? '') ?></strong>
                <br><small style="color: #61708a;">(<?= ($type ?? 'email') === 'email' ? 'Email' : 'Số điện thoại' ?>)</small>
            </div>

            <form method="POST" action="/verify-otp-password" class="auth-form">
                <div>
                    <label for="otp">Nhập mã OTP (6 chữ số)</label>
                    <input type="text" id="otp" name="otp" required maxlength="6" pattern="[0-9]{6}" autocomplete="off">
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 0.5rem;">
                    Xác thực
                </button>
            </form>

            <div style="text-align: center; margin-top: 1rem;">
                <button type="button" id="resendOtp" class="btn btn-outline" style="font-size: 0.85rem;">
                    Gửi lại mã OTP
                </button>
            </div>
        </div>
    </div>
    <script>
        document.getElementById('resendOtp').addEventListener('click', async () => {
            const identifier = '<?= htmlspecialchars($identifier ?? '') ?>';
            const type = '<?= htmlspecialchars($type ?? 'email') ?>';
            
            try {
                const response = await fetch('/send-otp', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ identifier, type })
                });
                const data = await response.json();
                if (data.success) {
                    alert('Mã OTP đã được gửi lại!');
                } else {
                    alert('Không thể gửi lại OTP: ' + data.message);
                }
            } catch (error) {
                alert('Lỗi: ' + error.message);
            }
        });
    </script>
</body>
</html>

