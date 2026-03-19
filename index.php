<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Medicheks Certificate Verification">
    <meta name="google-site-verification" content="iuCuEteQ46iGJcTrNQdKcM5KShBLbiJe3vAXnOz1Zbo" />
    <title>Medicheks Certificate Verification</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 450px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .medical-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(45deg, #4CAF50, #45a049);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        h2 {
            color: #333;
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #666;
            font-size: 16px;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
            font-size: 16px;
        }

        .input-container {
            position: relative;
        }

        input[type="text"] {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid #e1e5e9;
            border-radius: 12px;
            font-size: 18px;
            font-weight: 600;
            letter-spacing: 2px;
            text-align: center;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }

        input[type="text"]:focus {
            outline: none;
            border-color: #667eea;
            background: white;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            transform: translateY(-2px);
        }

        input[type="text"]:valid {
            border-color: #4CAF50;
        }

        .input-help {
            font-size: 14px;
            color: #666;
            margin-top: 8px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .verify-button {
            width: 100%;
            padding: 16px;
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .verify-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }

        .verify-button:active {
            transform: translateY(0);
        }

        .verify-button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .loading {
            display: none;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .spinner {
            width: 20px;
            height: 20px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-top: 2px solid white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .error-message {
            background: #fee;
            color: #c33;
            padding: 12px;
            border-radius: 8px;
            border-left: 4px solid #c33;
            margin-top: 15px;
            display: none;
        }

        .success-message {
            background: #efe;
            color: #363;
            padding: 12px;
            border-radius: 8px;
            border-left: 4px solid #4CAF50;
            margin-top: 15px;
            display: none;
        }

        .security-notice {
            background: #f0f8ff;
            border: 1px solid #b8d4f0;
            border-radius: 8px;
            padding: 15px;
            margin-top: 20px;
            font-size: 14px;
            color: #2c5aa0;
        }

        .security-icon {
            display: inline-block;
            margin-right: 8px;
        }

        @media (max-width: 480px) {
            .container {
                padding: 30px 20px;
                margin: 10px;
            }
            
            h2 {
                font-size: 24px;
            }
            
            input[type="text"] {
                font-size: 16px;
                padding: 12px 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <img src="Medicheks-Logo-bg.png" alt="" style="width: 200px; height: auto; display: block; margin: 0 auto 20px;">
        <div class="header">
            <h2>Certificate Verification</h2>
            <p class="subtitle">Enter your 6-digit certificate number to verify authenticity</p>
        </div>

        <form method="GET" action="verify.php" id="verificationForm">
            <div class="form-group">
                <label for="cert">Certificate Number</label>
                <div class="input-container">
                    <input 
                        type="text" 
                        id="cert"
                        name="cert" 
                        required 
                        pattern="\d{6}"
                        maxlength="6"
                        placeholder="000000"
                        autocomplete="off"
                    >
                </div>
                <div class="input-help">
                    <svg width="16" height="16" fill="#666" viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12S6.48 22 12 22 22 17.52 22 12 17.48 2 12 2ZM13 17H11V11H13V17ZM13 9H11V7H13V9Z"/>
                    </svg>
                    6-digit number found on your medical certificate
                </div>
            </div>

            <button type="submit" class="verify-button" id="submitBtn">
                <span class="button-text">Verify Certificate</span>
                <div class="loading" id="loading">
                    <div class="spinner"></div>
                    <span>Verifying...</span>
                </div>
            </button>

            <div class="error-message" id="errorMessage"></div>
            <div class="success-message" id="successMessage"></div>
        </form>

        <div class="security-notice">
            <span class="security-icon">🔒</span>
            <strong>Security Notice:</strong> All verification requests are encrypted and logged for security purposes. Only enter valid certificate numbers issued by authorized medical institutions.
        </div>
    </div>

    <script>
        const form = document.getElementById('verificationForm');
        const input = document.getElementById('cert');
        const submitBtn = document.getElementById('submitBtn');
        const buttonText = document.querySelector('.button-text');
        const loading = document.getElementById('loading');
        const errorMessage = document.getElementById('errorMessage');
        const successMessage = document.getElementById('successMessage');

        // Format input as user types
        input.addEventListener('input', function(e) {
            // Remove non-digits
            let value = e.target.value.replace(/\D/g, '');
            
            // Limit to 6 digits
            if (value.length > 6) {
                value = value.slice(0, 6);
            }
            
            e.target.value = value;
            
            // Clear previous messages
            hideMessages();
            
            // Validate length
            if (value.length === 6) {
                e.target.style.borderColor = '#4CAF50';
                submitBtn.disabled = false;
            } else {
                e.target.style.borderColor = '#e1e5e9';
                submitBtn.disabled = value.length === 0 ? false : true;
            }
        });

        // Form submission handling
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const certNumber = input.value.trim();
            
            // Validation
            if (!certNumber) {
                showError('Please enter a certificate number');
                return;
            }
            
            if (!/^\d{6}$/.test(certNumber)) {
                showError('Certificate number must be exactly 6 digits');
                return;
            }
            
            // Show loading state
            showLoading();
            
            // Simulate verification process (replace with actual API call)
            setTimeout(() => {
                window.location.href = `verify.php?cert=${certNumber}`;
                
                // Demo response
                hideLoading();
                if (Math.random() > 0.3) {
                    showSuccess('Certificate verified successfully!');
                } else {
                    showError('Certificate not found. Please check the number and try again.');
                }
            }, 2000);
        });

        function showLoading() {
            buttonText.style.display = 'none';
            loading.style.display = 'flex';
            submitBtn.disabled = true;
            hideMessages();
        }

        function hideLoading() {
            buttonText.style.display = 'block';
            loading.style.display = 'none';
            submitBtn.disabled = false;
        }

        function showError(message) {
            errorMessage.textContent = message;
            errorMessage.style.display = 'block';
            successMessage.style.display = 'none';
        }

        function showSuccess(message) {
            successMessage.textContent = message;
            successMessage.style.display = 'block';
            errorMessage.style.display = 'none';
        }

        function hideMessages() {
            errorMessage.style.display = 'none';
            successMessage.style.display = 'none';
        }

        // Auto-focus input on page load
        window.addEventListener('load', () => {
            input.focus();
        });
    </script>
</body>
</html>