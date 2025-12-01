<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quên mật khẩu - Fanimation</title>
    <link rel="stylesheet" href="/assets/css/app.css">
    <style>
        * {
            box-sizing: border-box;
        }
        .auth-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 2rem;
            position: relative;
            overflow: hidden;
        }
        .auth-container::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: pulse 15s ease-in-out infinite;
        }
        @keyframes pulse {
            0%, 100% { transform: scale(1) rotate(0deg); }
            50% { transform: scale(1.1) rotate(180deg); }
        }
        .auth-card {
            background: #fff;
            border-radius: 24px;
            padding: 2.5rem;
            width: 100%;
            max-width: 480px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            position: relative;
            z-index: 1;
            animation: slideUp 0.5s ease-out;
        }
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .auth-card h1 {
            margin: 0 0 0.5rem;
            color: #1a202c;
            font-size: 2rem;
            font-weight: 700;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .auth-card .subtitle {
            color: #718096;
            font-size: 0.95rem;
            margin-bottom: 2rem;
            line-height: 1.6;
        }
        .auth-form {
            display: grid;
            gap: 1.5rem;
        }
        .method-selection {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.75rem;
            margin-bottom: 0.5rem;
        }
        .method-option {
            position: relative;
            cursor: pointer;
        }
        .method-option input[type="radio"] {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
        }
        .method-option-content {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 1rem;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            transition: all 0.3s ease;
            background: #f7fafc;
        }
        .method-option-content:hover {
            border-color: #667eea;
            background: #f0f4ff;
        }
        .method-option input[type="radio"]:checked + .method-option-content {
            border-color: #667eea;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.2);
        }
        .method-icon {
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #667eea;
        }
        .method-option input[type="radio"]:checked + .method-option-content .method-icon {
            color: #667eea;
        }
        .method-label {
            font-weight: 600;
            color: #2d3748;
            font-size: 0.95rem;
        }
        .method-option input[type="radio"]:checked + .method-option-content .method-label {
            color: #667eea;
        }
        .auth-form .field-group {
            display: grid;
            gap: 0.5rem;
        }
        .auth-form label {
            font-weight: 600;
            color: #2d3748;
            font-size: 0.9rem;
        }
        .auth-form input {
            width: 100%;
            padding: 0.875rem 1.25rem;
            border-radius: 12px;
            border: 2px solid #e2e8f0;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #fff;
        }
        .auth-form input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        }
        .auth-form input::placeholder {
            color: #a0aec0;
        }
        .btn-submit {
            width: 100%;
            padding: 0.875rem 1.5rem;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 0.5rem;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.5);
        }
        .btn-submit:active {
            transform: translateY(0);
        }
        .alert {
            padding: 1rem 1.25rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            font-weight: 500;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border-left: 4px solid #ef4444;
        }
        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border-left: 4px solid #10b981;
        }
        .auth-link {
            text-align: center;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid #e2e8f0;
        }
        .auth-link a {
            color: #667eea;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: color 0.3s ease;
        }
        .auth-link a:hover {
            color: #764ba2;
        }
        .field-animation {
            animation: fadeIn 0.3s ease-out;
        }
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <h1>Quên mật khẩu</h1>
            <p class="subtitle">Chọn phương thức xác thực và nhập thông tin để nhận mã OTP đặt lại mật khẩu.</p>
            
            <?php if ($error = session_flash('error')): ?>
                <div class="alert alert-error">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                    </svg>
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success = session_flash('success')): ?>
                <div class="alert alert-success">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <?= htmlspecialchars($success) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="/forgot-password" class="auth-form" id="forgotPasswordForm">
                <div>
                    <label style="margin-bottom: 0.75rem; display: block;">Phương thức xác thực</label>
                    <div class="method-selection">
                        <label class="method-option">
                            <input type="radio" name="method" value="email" checked onchange="toggleMethod()">
                            <div class="method-option-content">
                                <div class="method-icon">
                                    <svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor">
                                        <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                        <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                                    </svg>
                                </div>
                                <span class="method-label">Email</span>
                            </div>
                        </label>
                        <label class="method-option">
                            <input type="radio" name="method" value="sms" onchange="toggleMethod()">
                            <div class="method-option-content">
                                <div class="method-icon">
                                    <svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor">
                                        <path d="M2 2a2 2 0 012-2h8a2 2 0 012 2v12.793a.5.5 0 01-.854.353l-2.853-2.853a1 1 0 00-.707-.293H4a2 2 0 01-2-2V2z"/>
                                        <path d="M3 3h10v10H3V3z"/>
                                    </svg>
                                </div>
                                <span class="method-label">Số điện thoại</span>
                            </div>
                        </label>
                    </div>
                </div>
                <div class="field-group" id="emailField">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" autocomplete="email" placeholder="Nhập địa chỉ email của bạn">
                </div>
                <div class="field-group" id="phoneField" style="display: none;">
                    <label for="phone">Số điện thoại</label>
                    <input type="tel" id="phone" name="phone" placeholder="0912345678">
                </div>
                <button type="submit" class="btn-submit">
                    Gửi mã OTP
                </button>
            </form>

            <script>
                function toggleMethod() {
                    const method = document.querySelector('input[name="method"]:checked').value;
                    const emailField = document.getElementById('emailField');
                    const phoneField = document.getElementById('phoneField');
                    const emailInput = document.getElementById('email');
                    const phoneInput = document.getElementById('phone');

                    if (method === 'email') {
                        phoneField.style.display = 'none';
                        emailField.style.display = 'block';
                        emailField.classList.add('field-animation');
                        emailInput.required = true;
                        phoneInput.required = false;
                        phoneInput.value = '';
                        setTimeout(() => emailField.classList.remove('field-animation'), 300);
                    } else {
                        emailField.style.display = 'none';
                        phoneField.style.display = 'block';
                        phoneField.classList.add('field-animation');
                        emailInput.required = false;
                        phoneInput.required = true;
                        emailInput.value = '';
                        setTimeout(() => phoneField.classList.remove('field-animation'), 300);
                    }
                }

                document.getElementById('forgotPasswordForm').addEventListener('submit', function(e) {
                    const method = document.querySelector('input[name="method"]:checked').value;
                    const submitBtn = document.querySelector('.btn-submit');
                    
                    if (method === 'email' && !document.getElementById('email').value.trim()) {
                        e.preventDefault();
                        alert('Vui lòng nhập email');
                        return false;
                    }
                    if (method === 'sms' && !document.getElementById('phone').value.trim()) {
                        e.preventDefault();
                        alert('Vui lòng nhập số điện thoại');
                        return false;
                    }
                    
                    // Disable button during submission
                    submitBtn.disabled = true;
                    submitBtn.textContent = 'Đang gửi...';
                });
            </script>

            <div class="auth-link">
                <a href="/login">← Quay lại đăng nhập</a>
            </div>
        </div>
    </div>
</body>
</html>

