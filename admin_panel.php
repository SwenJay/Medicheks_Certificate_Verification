<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}

// Get admin info
$admin_name = $_SESSION['admin'];
$login_time = isset($_SESSION['login_time']) ? date('M d, Y H:i', $_SESSION['login_time']) : 'Unknown';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Medical Certificate System</title>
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
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
        }

        .header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
            border-radius: 20px 20px 0 0;
            padding: 25px 30px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .admin-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .admin-avatar {
            width: 50px;
            height: 50px;
            background: linear-gradient(45deg, #667eea, #764ba2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 18px;
        }

        .admin-details h3 {
            color: #333;
            font-size: 20px;
            margin-bottom: 5px;
        }

        .admin-details p {
            color: #666;
            font-size: 14px;
        }

        .header-nav {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .nav-link {
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 25px;
            font-weight: 500;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .nav-link.change-password {
            background: linear-gradient(45deg, #4CAF50, #45a049);
            color: white;
        }

        .nav-link.logout {
            background: linear-gradient(45deg, #ff6b6b, #ee5a52);
            color: white;
        }

        .nav-link:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .main-content {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
            border-radius: 0 0 20px 20px;
            padding: 35px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .page-title {
            color: #333;
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .title-icon {
            width: 45px;
            height: 45px;
            background: linear-gradient(45deg, #667eea, #764ba2);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .page-subtitle {
            color: #666;
            font-size: 16px;
            margin-bottom: 30px;
        }

        .upload-form {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 30px;
            border: 2px solid #e9ecef;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 25px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        label {
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .required {
            color: #e74c3c;
        }

        input[type="text"],
        input[type="date"],
        select {
            padding: 12px 15px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: white;
        }

        input[type="text"]:focus,
        input[type="date"]:focus,
        select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            transform: translateY(-1px);
        }

        .file-upload {
            position: relative;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .file-input {
            position: absolute;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }

        .file-button {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 500;
        }

        .file-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }

        .file-info {
            color: #666;
            font-size: 14px;
        }

        .selected-file {
            color: #4CAF50;
            font-weight: 500;
        }

        .status-selector {
            display: flex;
            gap: 15px;
            margin-top: 8px;
        }

        .status-option {
            flex: 1;
            position: relative;
        }

        .status-radio {
            position: absolute;
            opacity: 0;
        }

        .status-label {
            display: block;
            padding: 12px 20px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .status-radio:checked + .status-label.fit {
            background: linear-gradient(45deg, #4CAF50, #45a049);
            color: white;
            border-color: #4CAF50;
        }

        .status-radio:checked + .status-label.unfit {
            background: linear-gradient(45deg, #ff6b6b, #ee5a52);
            color: white;
            border-color: #ff6b6b;
        }

        .submit-section {
            background: white;
            border-radius: 12px;
            padding: 25px;
            margin-top: 25px;
            border: 2px solid #e9ecef;
            text-align: center;
        }

        .submit-button {
            background: linear-gradient(45deg, #4CAF50, #45a049);
            color: white;
            border: none;
            padding: 15px 40px;
            border-radius: 25px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            position: relative;
            overflow: hidden;
        }

        .submit-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(76, 175, 80, 0.4);
        }

        .submit-button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .loading {
            display: none;
            align-items: center;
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

        .form-tips {
            background: #e8f4fd;
            border-left: 4px solid #3498db;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 25px;
        }

        .form-tips h4 {
            color: #2980b9;
            margin-bottom: 10px;
            font-size: 16px;
        }

        .form-tips ul {
            color: #34495e;
            padding-left: 20px;
        }

        .form-tips li {
            margin-bottom: 5px;
            font-size: 14px;
        }

        @media (max-width: 768px) {
            .container {
                margin: 0;
                padding: 0 10px;
            }

            .header {
                flex-direction: column;
                align-items: flex-start;
                border-radius: 15px 15px 0 0;
                padding: 20px;
            }

            .header-nav {
                width: 100%;
                justify-content: flex-end;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .main-content {
                padding: 25px 20px;
                border-radius: 0 0 15px 15px;
            }

            .page-title {
                font-size: 28px;
            }

            .status-selector {
                flex-direction: column;
                gap: 10px;
            }
        }

        .cert-preview {
            background: #f8f9fa;
            border: 2px dashed #dee2e6;
            border-radius: 12px;
            padding: 25px;
            text-align: center;
            margin-top: 15px;
            display: none;
        }

        .cert-preview.active {
            display: block;
            border-color: #4CAF50;
            background: #f0f8f0;
        }

        .preview-icon {
            width: 60px;
            height: 60px;
            background: #4CAF50;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="admin-info">
                <div class="admin-avatar">
                    <?php echo strtoupper(substr($admin_name, 0, 1)); ?>
                </div>
                <div class="admin-details">
                    <h3>Welcome, <?php echo htmlspecialchars($admin_name); ?></h3>
                    <p>Last login: <?php echo $login_time; ?></p>
                </div>
            </div>
            <div class="header-nav">
                <a href="change_password.php" class="nav-link change-password">
                    <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12,17A2,2 0 0,0 14,15C14,13.89 13.1,13 12,13A2,2 0 0,0 10,15A2,2 0 0,0 12,17M18,8A2,2 0 0,1 20,10V20A2,2 0 0,1 18,22H6A2,2 0 0,1 4,20V10C4,8.89 4.9,8 6,8H7V6A5,5 0 0,1 12,1A5,5 0 0,1 17,6V8H18M12,3A3,3 0 0,0 9,6V8H15V6A3,3 0 0,0 12,3Z"/>
                    </svg>
                    Change Password
                </a>
                <a href="logout.php" class="nav-link logout">
                    <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M16,17V14H9V10H16V7L21,12L16,17M14,2A2,2 0 0,1 16,4V6H14V4H5V20H14V18H16V20A2,2 0 0,1 14,22H5A2,2 0 0,1 3,20V4A2,2 0 0,1 5,2H14Z"/>
                    </svg>
                    Logout
                </a>
            </div>
        </div>

        <div class="main-content">
            <h1 class="page-title">
                <div class="title-icon">
                    <svg width="25" height="25" fill="white" viewBox="0 0 24 24">
                        <path d="M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20H6V4H13V9H18V20Z"/>
                    </svg>
                </div>
                Upload Medical Certificate
            </h1>
            <p class="page-subtitle">Add a new medical certificate to the verification system</p>

            <div class="form-tips">
                <h4>📋 Upload Guidelines</h4>
                <ul>
                    <li>Certificate number must be exactly 6 digits</li>
                    <li>Only PDF files are accepted (max 10MB)</li>
                    <li>Ensure all dates are accurate before submission</li>
                    <li>Double-check certificate number for uniqueness</li>
                </ul>
            </div>

            <form action="upload_certificate.php" method="POST" enctype="multipart/form-data" id="uploadForm" class="upload-form">
                <div class="form-row">
                    <div class="form-group">
                        <label for="name">
                            <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12,4A4,4 0 0,1 16,8A4,4 0 0,1 12,12A4,4 0 0,1 8,8A4,4 0 0,1 12,4M12,14C16.42,14 20,15.79 20,18V20H4V18C4,15.79 7.58,14 12,14Z"/>
                            </svg>
                            Full Name <span class="required">*</span>
                        </label>
                        <input type="text" id="name" name="name" required placeholder="Enter patient's full name">
                    </div>
                    <div class="form-group">
                        <label for="cert_number">
                            <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12,1L3,5V11C3,16.55 6.84,21.74 12,23C17.16,21.74 21,16.55 21,11V5L12,1M10,17L6,13L7.41,11.59L10,14.17L16.59,7.58L18,9L10,17Z"/>
                            </svg>
                            Certificate Number <span class="required">*</span>
                        </label>
                        <input type="text" id="cert_number" name="cert_number" required pattern="\d{6}" maxlength="6" placeholder="000000">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="issued_by">
                            <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12,2A3,3 0 0,1 15,5V7A3,3 0 0,1 12,10A3,3 0 0,1 9,7V5A3,3 0 0,1 12,2M12,11C14.67,11 20,12.33 20,15V18H4V15C4,12.33 9.33,11 12,11Z"/>
                            </svg>
                            Issued By <span class="required">*</span>
                        </label>
                        <input type="text" id="issued_by" name="issued_by" required placeholder="Dr. Name / Medical Institution">
                    </div>
                    <div class="form-group">
                        <label for="issued_date">
                            <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M19,3H18V1H16V3H8V1H6V3H5A2,2 0 0,0 3,5V19A2,2 0 0,0 5,21H19A2,2 0 0,0 21,19V5A2,2 0 0,0 19,3M19,19H5V8H19V19Z"/>
                            </svg>
                            Issue Date <span class="required">*</span>
                        </label>
                        <input type="date" id="issued_date" name="issued_date" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="expiry_date">
                            <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M15,13H16.5V15.82L18.94,17.23L18.19,18.53L15,16.69V13M19,8H5V19H9.67C9.24,18.09 9,17.07 9,16A7,7 0 0,1 16,9C17.07,9 18.09,9.24 19,9.67V8M5,21C3.89,21 3,20.1 3,19V5C3,3.89 3.89,3 5,3H6V1H8V3H16V1H18V3H19A2,2 0 0,1 21,5V11.1C22.24,12.36 23,14.09 23,16A7,7 0 0,1 16,23C14.09,23 12.36,22.24 11.1,21H5M16,11.15A4.85,4.85 0 0,0 11.15,16C11.15,18.68 13.32,20.85 16,20.85A4.85,4.85 0 0,0 20.85,16C20.85,13.32 18.68,11.15 16,11.15Z"/>
                            </svg>
                            Expiry Date <span class="required">*</span>
                        </label>
                        <input type="date" id="expiry_date" name="expiry_date" required>
                    </div>
                    <div class="form-group">
                        <label>
                            <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12,2C13.1,2 14,2.9 14,4C14,5.1 13.1,6 12,6C10.9,6 10,5.1 10,4C10,2.9 10.9,2 12,2M21,9V7L15,4V6C15,7.1 14.1,8 13,8V22H11V16H5V22H3V8C3,6.9 3.9,6 5,6H13C14.1,6 15,6.9 15,8V9L21,9Z"/>
                            </svg>
                            Medical Status <span class="required">*</span>
                        </label>
                        <div class="status-selector">
                            <div class="status-option">
                                <input type="radio" id="fit" name="status" value="Fit" class="status-radio" required>
                                <label for="fit" class="status-label fit">✓ Fit for Work</label>
                            </div>
                            <div class="status-option">
                                <input type="radio" id="unfit" name="status" value="Unfit" class="status-radio">
                                <label for="unfit" class="status-label unfit">✗ Unfit for Work</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-group full-width">
                    <label>
                        <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20H6V4H13V9H18V20Z"/>
                        </svg>
                        Certificate PDF File <span class="required">*</span>
                    </label>
                    <div class="file-upload">
                        <input type="file" name="pdf" accept="application/pdf" required class="file-input" id="pdfFile">
                        <div class="file-button">
                            <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20H6V4H13V9H18V20Z"/>
                            </svg>
                            Choose PDF File
                        </div>
                        <div class="file-info" id="fileInfo">No file selected (Max: 10MB)</div>
                    </div>
                    <div class="cert-preview" id="certPreview">
                        <div class="preview-icon">
                            <svg width="30" height="30" fill="white" viewBox="0 0 24 24">
                                <path d="M23,12L20.56,9.22L20.9,5.54L17.29,4.72L15.4,1.54L12,3L8.6,1.54L6.71,4.72L3.1,5.53L3.44,9.21L1,12L3.44,14.78L3.1,18.47L6.71,19.29L8.6,22.47L12,21L15.4,22.46L17.29,19.28L20.9,18.46L20.56,14.78L23,12M10,17L6,13L7.41,11.59L10,14.17L16.59,7.58L18,9L10,17Z"/>
                            </svg>
                        </div>
                        <h4>PDF Ready for Upload</h4>
                        <p id="fileName"></p>
                    </div>
                </div>

                <div class="submit-section">
                    <button type="submit" class="submit-button" id="submitBtn">
                        <span class="button-text">
                            <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M9,16V10H5L12,3L19,10H15V16H9M5,20V18H19V20H5Z"/>
                            </svg>
                            Upload Certificate
                        </span>
                        <div class="loading" id="loading">
                            <div class="spinner"></div>
                            <span>Uploading...</span>
                        </div>
                    </button>
                    <p style="margin-top: 15px; color: #666; font-size: 14px;">
                        Please review all information before uploading
                    </p>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Certificate number formatting
        const certInput = document.getElementById('cert_number');
        certInput.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 6) {
                value = value.slice(0, 6);
            }
            e.target.value = value;
        });

        // File upload handling
        const fileInput = document.getElementById('pdfFile');
        const fileInfo = document.getElementById('fileInfo');
        const certPreview = document.getElementById('certPreview');
        const fileName = document.getElementById('fileName');

        fileInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const fileSize = (file.size / 1024 / 1024).toFixed(2);
                if (file.size > 10 * 1024 * 1024) { // 10MB limit
                    fileInfo.textContent = 'File too large! Maximum size is 10MB';
                    fileInfo.style.color = '#e74c3c';
                    certPreview.classList.remove('active');
                    e.target.value = '';
                } else {
                    fileInfo.innerHTML = `<span class="selected-file">${file.name} (${fileSize} MB)</span>`;
                    fileName.textContent = file.name;
                    certPreview.classList.add('active');
                }
            } else {
                fileInfo.textContent = 'No file selected (Max: 10MB)';
                fileInfo.style.color = '#666';
                certPreview.classList.remove('active');
            }
        });

        // Date validation
        const issuedDateInput = document.getElementById('issued_date');
        const expiryDateInput = document.getElementById('expiry_date');

        issuedDateInput.addEventListener('change', function() {
            const issueDate = new Date(this.value);
            const today = new Date();
            
            if (issueDate > today) {
                alert('Issue date cannot be in the future');
                this.value = '';
            }
        });

        expiryDateInput.addEventListener('change', function() {
            const expiryDate = new Date(this.value);
            const issueDate = new Date(issuedDateInput.value);
            
            if (issueDate && expiryDate <= issueDate) {
                alert('Expiry date must be after the issue date');
                this.value = '';
            }
        });

        // Form submission
        const uploadForm = document.getElementById('uploadForm');
        const submitBtn = document.getElementById('submitBtn');
        const buttonText = document.querySelector('.button-text');
        const loading = document.getElementById('loading');

        uploadForm.addEventListener('submit', function(e) {
            // Show loading state
            buttonText.style.display = 'none';
            loading.style.display = 'flex';
            submitBtn.disabled = true;
        });

        // Set default issue date to today
        document.getElementById('issued_date').valueAsDate = new Date();
        
        // Set default expiry date to one year from today
        const nextYear = new Date();
        nextYear.setFullYear(nextYear.getFullYear() + 1);
        document.getElementById('expiry_date').valueAsDate = nextYear;
    </script>
</body>
</html>