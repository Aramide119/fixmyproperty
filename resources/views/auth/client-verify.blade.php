<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Code - Fix My Property</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700&family=Work+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary-blue: #1E40AF;
            --accent-orange: #F97316;
            --bg-light: #F9FAFB;
            --text-dark: #111827;
            --border-gray: #E5E7EB;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Work Sans', sans-serif;
            background: linear-gradient(135deg, #f0f9ff 0%, #ffffff 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        h1, h2, h3 {
            font-family: 'Sora', sans-serif;
        }
        
        .verify-container {
            max-width: 500px;
            width: 100%;
            padding: 0 1.5rem;
        }
        
        .verify-card {
            background: white;
            border-radius: 1.5rem;
            padding: 3rem;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        }
        
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--primary-blue);
            text-decoration: none;
            font-weight: 600;
            margin-bottom: 2rem;
            font-size: 0.875rem;
        }
        
        .back-link:hover {
            text-decoration: underline;
        }
        
        .logo {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .logo-icon {
            width: 80px;
            height: 80px;
            background: rgba(30, 64, 175, 0.1);
            color: var(--primary-blue);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            margin: 0 auto 1rem;
        }
        
        .logo h2 {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .logo p {
            color: #6B7280;
            font-size: 0.938rem;
        }
        
        .email-display {
            text-align: center;
            margin-bottom: 1.5rem;
        }
        
        .email-badge {
            background: rgba(30, 64, 175, 0.1);
            color: var(--primary-blue);
            padding: 0.5rem 1rem;
            border-radius: 2rem;
            font-weight: 600;
            font-size: 0.875rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .code-inputs {
            display: flex;
            gap: 0.75rem;
            justify-content: center;
            margin-bottom: 2rem;
        }
        
        .code-input {
            width: 60px;
            height: 60px;
            text-align: center;
            font-size: 1.5rem;
            font-weight: 700;
            border: 2px solid var(--border-gray);
            border-radius: 0.75rem;
            transition: all 0.3s;
        }
        
        .code-input:focus {
            outline: none;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(30, 64, 175, 0.1);
        }
        
        .code-input.is-invalid {
            border-color: #DC2626;
        }
        
        .alert {
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1.5rem;
        }
        
        .alert-success {
            background: rgba(22, 163, 74, 0.1);
            color: #16A34A;
            border: 1px solid rgba(22, 163, 74, 0.2);
        }
        
        .alert-danger {
            background: rgba(220, 38, 38, 0.1);
            color: #DC2626;
            border: 1px solid rgba(220, 38, 38, 0.2);
        }
        
        .btn-primary {
            width: 100%;
            background: var(--primary-blue);
            color: white;
            border: none;
            padding: 0.938rem;
            border-radius: 0.5rem;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s;
            margin-bottom: 1rem;
        }
        
        .btn-primary:hover:not(:disabled) {
            background: #1e3a8a;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(30, 64, 175, 0.3);
        }
        
        .btn-primary:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }
        
        .resend-section {
            text-align: center;
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid var(--border-gray);
        }
        
        .resend-text {
            color: #6B7280;
            font-size: 0.875rem;
            margin-bottom: 0.75rem;
        }
        
        .btn-resend {
            background: transparent;
            border: none;
            color: var(--primary-blue);
            font-weight: 600;
            cursor: pointer;
            text-decoration: underline;
        }
        
        .btn-resend:hover {
            color: #1e3a8a;
        }
        
        .timer {
            color: var(--accent-orange);
            font-weight: 600;
        }
    </style>
</head>
<body>
    
    <div class="verify-container">
        <div class="verify-card">
            <a href="{{ route('client.login') }}" class="back-link">
                <i class="fas fa-arrow-left"></i> Back to Login
            </a>
            
            <div class="logo">
                <div class="logo-icon">
                    <i class="fas fa-envelope-open"></i>
                </div>
                <h2>Check Your Email</h2>
                <p>We've sent a 6-digit code to</p>
            </div>
            
            <div class="email-display">
                <span class="email-badge">
                    <i class="fas fa-envelope"></i>
                    {{ session('verification_email') }}
                </span>
            </div>
            
            @if (session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif
            
            @if ($errors->any())
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}
                </div>
            @endif
            
            <form method="POST" action="{{ route('client.verify')}}" id="verifyForm">
                @csrf
                
                <input type="hidden" name="code" id="codeInput">
                
                <div class="code-inputs">
                    <input type="text" class="code-input" maxlength="1" pattern="[0-9]" inputmode="numeric" autocomplete="off">
                    <input type="text" class="code-input" maxlength="1" pattern="[0-9]" inputmode="numeric" autocomplete="off">
                    <input type="text" class="code-input" maxlength="1" pattern="[0-9]" inputmode="numeric" autocomplete="off">
                    <input type="text" class="code-input" maxlength="1" pattern="[0-9]" inputmode="numeric" autocomplete="off">
                    <input type="text" class="code-input" maxlength="1" pattern="[0-9]" inputmode="numeric" autocomplete="off">
                    <input type="text" class="code-input" maxlength="1" pattern="[0-9]" inputmode="numeric" autocomplete="off">
                </div>
                
                <button type="submit" class="btn-primary" id="submitBtn" disabled>
                    <i class="fas fa-check"></i> Verify Code
                </button>
            </form>
            
            <div class="resend-section">
                <p class="resend-text">Didn't receive the code?</p>
                <form method="POST" action="{{ route('resend.code') }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn-resend" id="resendBtn">
                        <i class="fas fa-redo"></i> Resend Code <span class="timer" id="timer"></span>
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Code input handling
        const codeInputs = document.querySelectorAll('.code-input');
        const codeField = document.getElementById('codeInput');
        const submitBtn = document.getElementById('submitBtn');
        
        codeInputs.forEach((input, index) => {
            input.addEventListener('input', (e) => {
                const value = e.target.value;
                
                // Only allow numbers
                if (!/^[0-9]$/.test(value) && value !== '') {
                    e.target.value = '';
                    return;
                }
                
                // Move to next input
                if (value !== '' && index < codeInputs.length - 1) {
                    codeInputs[index + 1].focus();
                }
                
                // Update hidden field and enable button
                updateCodeField();
            });
            
            input.addEventListener('keydown', (e) => {
                // Move to previous input on backspace
                if (e.key === 'Backspace' && e.target.value === '' && index > 0) {
                    codeInputs[index - 1].focus();
                }
            });
            
            // Handle paste
            input.addEventListener('paste', (e) => {
                e.preventDefault();
                const pastedData = e.clipboardData.getData('text');
                const digits = pastedData.replace(/\D/g, '').slice(0, 6);
                
                digits.split('').forEach((digit, i) => {
                    if (codeInputs[i]) {
                        codeInputs[i].value = digit;
                    }
                });
                
                if (digits.length === 6) {
                    codeInputs[5].focus();
                }
                
                updateCodeField();
            });
        });
        
        function updateCodeField() {
            const code = Array.from(codeInputs).map(input => input.value).join('');
            codeField.value = code;
            submitBtn.disabled = code.length !== 6;
        }
        
        // Auto-focus first input
        codeInputs[0].focus();
        
        // Resend timer (60 seconds)
        let timeLeft = 60;
        const timerElement = document.getElementById('timer');
        const resendBtn = document.getElementById('resendBtn');
        
        function updateTimer() {
            if (timeLeft > 0) {
                timerElement.textContent = `(${timeLeft}s)`;
                resendBtn.disabled = true;
                resendBtn.style.opacity = '0.5';
                resendBtn.style.cursor = 'not-allowed';
                timeLeft--;
                setTimeout(updateTimer, 1000);
            } else {
                timerElement.textContent = '';
                resendBtn.disabled = false;
                resendBtn.style.opacity = '1';
                resendBtn.style.cursor = 'pointer';
            }
        }
        
        updateTimer();
    </script>
    
</body>
</html>