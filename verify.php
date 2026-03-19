<?php
include "config.php";

if (isset($_GET['cert'])) {
    $cert = $conn->real_escape_string($_GET['cert']); // Prevent SQL injection

    $sql = "SELECT * FROM certificates WHERE cert_number = '$cert'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows === 1) {
        $row = $result->fetch_assoc();
?>
        <!DOCTYPE html>
        <html lang="en">

        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Certificate Verification - Verified</title>
            <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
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

                .main-container {
                    background: rgba(255, 255, 255, 0.95);
                    backdrop-filter: blur(20px);
                    border-radius: 24px;
                    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
                    padding: 40px;
                    max-width: 600px;
                    width: 100%;
                    border: 1px solid rgba(255, 255, 255, 0.2);
                    position: relative;
                    overflow: hidden;
                }

                .main-container::before {
                    content: '';
                    position: absolute;
                    top: 0;
                    left: 0;
                    right: 0;
                    height: 4px;
                    background: linear-gradient(90deg, #10b981, #059669, #047857);
                    border-radius: 24px 24px 0 0;
                }

                .verification-header {
                    text-align: center;
                    margin-bottom: 40px;
                    position: relative;
                }

                .success-icon {
                    width: 80px;
                    height: 80px;
                    background: linear-gradient(135deg, #10b981, #047857);
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    margin: 0 auto 20px;
                    animation: scaleIn 0.5s ease-out;
                    box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
                }

                .success-icon i {
                    font-size: 36px;
                    color: white;
                    animation: checkMark 0.6s ease-out 0.2s both;
                }

                @keyframes scaleIn {
                    from {
                        transform: scale(0);
                        opacity: 0;
                    }

                    to {
                        transform: scale(1);
                        opacity: 1;
                    }
                }

                @keyframes checkMark {
                    from {
                        transform: scale(0) rotate(45deg);
                        opacity: 0;
                    }

                    to {
                        transform: scale(1) rotate(0deg);
                        opacity: 1;
                    }
                }

                .verification-title {
                    font-size: 28px;
                    font-weight: 700;
                    color: #047857;
                    margin-bottom: 8px;
                    animation: fadeInUp 0.6s ease-out 0.3s both;
                }

                .verification-subtitle {
                    color: #6b7280;
                    font-size: 16px;
                    animation: fadeInUp 0.6s ease-out 0.4s both;
                }

                @keyframes fadeInUp {
                    from {
                        transform: translateY(20px);
                        opacity: 0;
                    }

                    to {
                        transform: translateY(0);
                        opacity: 1;
                    }
                }

                .certificate-details {
                    background: #f8fafc;
                    border-radius: 16px;
                    padding: 30px;
                    margin-bottom: 30px;
                    border: 1px solid #e2e8f0;
                    animation: slideUp 0.6s ease-out 0.5s both;
                }

                @keyframes slideUp {
                    from {
                        transform: translateY(30px);
                        opacity: 0;
                    }

                    to {
                        transform: translateY(0);
                        opacity: 1;
                    }
                }

                .detail-row {
                    display: flex;
                    align-items: center;
                    margin-bottom: 20px;
                    padding: 12px 0;
                    border-bottom: 1px solid #e2e8f0;
                }

                .detail-row:last-child {
                    margin-bottom: 0;
                    border-bottom: none;
                }

                .detail-icon {
                    width: 40px;
                    height: 40px;
                    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
                    border-radius: 10px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    margin-right: 16px;
                    flex-shrink: 0;
                }

                .detail-icon i {
                    color: white;
                    font-size: 16px;
                }

                .detail-content {
                    flex: 1;
                }

                .detail-label {
                    font-size: 12px;
                    font-weight: 600;
                    color: #6b7280;
                    text-transform: uppercase;
                    letter-spacing: 0.5px;
                    margin-bottom: 4px;
                }

                .detail-value {
                    font-size: 16px;
                    font-weight: 600;
                    color: #1f2937;
                    word-break: break-word;
                }

                .status-badge {
                    display: inline-flex;
                    align-items: center;
                    padding: 8px 16px;
                    border-radius: 50px;
                    font-size: 14px;
                    font-weight: 600;
                    text-transform: uppercase;
                    letter-spacing: 0.5px;
                }

                .status-fit,
                .status-unfit,
                .status-active {
                    background: linear-gradient(135deg, #10b981, #047857);
                    color: white;
                    box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
                }

                .status-expired {
                    background: linear-gradient(135deg, #ef4444, #dc2626);
                    color: white;
                    box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
                }

                .pdf-viewer-section {
                    background: #f8fafc;
                    border-radius: 16px;
                    padding: 30px;
                    margin-bottom: 30px;
                    border: 1px solid #e2e8f0;
                    animation: slideUp 0.6s ease-out 0.6s both;
                }

                .pdf-viewer-header {
                    display: flex;
                    align-items: center;
                    margin-bottom: 20px;
                    padding-bottom: 15px;
                    border-bottom: 1px solid #e2e8f0;
                }

                .pdf-icon {
                    width: 40px;
                    height: 40px;
                    background: linear-gradient(135deg, #dc2626, #b91c1c);
                    border-radius: 10px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    margin-right: 16px;
                }

                .pdf-icon i {
                    color: white;
                    font-size: 16px;
                }

                .pdf-title {
                    font-size: 18px;
                    font-weight: 600;
                    color: #1f2937;
                    margin: 0;
                }

                .pdf-container {
                    width: 100%;
                    height: 600px;
                    border: 2px solid #e2e8f0;
                    border-radius: 12px;
                    overflow: hidden;
                    background: white;
                    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
                    position: relative;
                }

                .pdf-embed {
                    width: 100%;
                    height: 100%;
                    border: none;
                }

                .pdf-loading {
                    position: absolute;
                    top: 50%;
                    left: 50%;
                    transform: translate(-50%, -50%);
                    display: flex;
                    flex-direction: column;
                    align-items: center;
                    gap: 16px;
                    z-index: 1;
                }

                .pdf-loading i {
                    font-size: 32px;
                    color: #6366f1;
                    animation: spin 1s linear infinite;
                }

                @keyframes spin {
                    from {
                        transform: rotate(0deg);
                    }

                    to {
                        transform: rotate(360deg);
                    }
                }

                .pdf-fallback {
                    display: flex;
                    flex-direction: column;
                    align-items: center;
                    justify-content: center;
                    height: 100%;
                    background: #f9fafb;
                    color: #6b7280;
                    text-align: center;
                    padding: 40px;
                }

                .pdf-fallback i {
                    font-size: 48px;
                    color: #dc2626;
                    margin-bottom: 16px;
                }

                .pdf-download-btn {
                    display: inline-flex;
                    align-items: center;
                    gap: 8px;
                    background: linear-gradient(135deg, #dc2626, #b91c1c);
                    color: white;
                    text-decoration: none;
                    padding: 12px 20px;
                    border-radius: 8px;
                    font-weight: 600;
                    font-size: 14px;
                    transition: all 0.3s ease;
                    margin-top: 16px;
                }

                .pdf-download-btn:hover {
                    transform: translateY(-1px);
                    box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);
                }

                .toggle-pdf-btn {
                    display: inline-flex;
                    align-items: center;
                    gap: 8px;
                    background: linear-gradient(135deg, #059669, #047857);
                    color: white;
                    border: none;
                    padding: 12px 20px;
                    border-radius: 8px;
                    font-weight: 600;
                    font-size: 14px;
                    cursor: pointer;
                    transition: all 0.3s ease;
                    margin-bottom: 20px;
                }

                .toggle-pdf-btn:hover {
                    transform: translateY(-1px);
                    box-shadow: 0 4px 12px rgba(5, 150, 105, 0.3);
                }

                .pdf-viewer-section.hidden {
                    display: none;
                }

                .view-pdf-btn {
                    display: inline-flex;
                    align-items: center;
                    gap: 12px;
                    background: linear-gradient(135deg, #6366f1, #4f46e5);
                    color: white;
                    text-decoration: none;
                    padding: 16px 32px;
                    border-radius: 12px;
                    font-weight: 600;
                    font-size: 16px;
                    transition: all 0.3s ease;
                    box-shadow: 0 8px 20px rgba(99, 102, 241, 0.3);
                    animation: fadeIn 0.6s ease-out 0.7s both;
                }

                .back-button:hover {
                    transform: translateY(-2px);
                    box-shadow: 0 12px 28px rgba(99, 102, 241, 0.4);
                }

                .back-button:active {
                    transform: translateY(0);
                }

                @keyframes fadeIn {
                    from {
                        opacity: 0;
                    }

                    to {
                        opacity: 1;
                    }
                }

                .security-footer {
                    text-align: center;
                    margin-top: 30px;
                    padding-top: 20px;
                    border-top: 1px solid #e2e8f0;
                    color: #6b7280;
                    font-size: 14px;
                    animation: fadeIn 0.6s ease-out 0.8s both;
                }

                .security-footer i {
                    color: #10b981;
                    margin-right: 8px;
                }

                @media (max-width: 768px) {
                    .main-container {
                        margin: 20px;
                        padding: 30px 24px;
                    }

                    .verification-title {
                        font-size: 24px;
                    }

                    .certificate-details {
                        padding: 24px;
                    }

                    .detail-row {
                        flex-direction: column;
                        align-items: flex-start;
                        text-align: left;
                    }

                    .detail-icon {
                        margin-bottom: 12px;
                        margin-right: 0;
                    }
                }
            </style>
        </head>

        <body>
            <div class="main-container">
                <div class="verification-header">
                    <div class="success-icon">
                        <i class="fas fa-check"></i>
                    </div>
                    <h1 class="verification-title">Certificate Verified</h1>
                    <p class="verification-subtitle">This certificate is authentic and valid</p>
                </div>

                <div class="certificate-details">
                    <div class="detail-row">
                        <div class="detail-icon">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="detail-content">
                            <div class="detail-label">Certificate Holder</div>
                            <div class="detail-value"><?= htmlspecialchars($row['name']) ?></div>
                        </div>
                    </div>

                    <div class="detail-row">
                        <div class="detail-icon">
                            <i class="fas fa-certificate"></i>
                        </div>
                        <div class="detail-content">
                            <div class="detail-label">Certificate Number</div>
                            <div class="detail-value"><?= htmlspecialchars($row['cert_number']) ?></div>
                        </div>
                    </div>

                    <div class="detail-row">
                        <div class="detail-icon">
                            <i class="fas fa-building"></i>
                        </div>
                        <div class="detail-content">
                            <div class="detail-label">Issued By</div>
                            <div class="detail-value"><?= htmlspecialchars($row['issued_by']) ?></div>
                        </div>
                    </div>

                    <div class="detail-row">
                        <div class="detail-icon">
                            <i class="fas fa-calendar-plus"></i>
                        </div>
                        <div class="detail-content">
                            <div class="detail-label">Issue Date</div>
                            <div class="detail-value"><?= htmlspecialchars(date('F j, Y', strtotime($row['issued_date']))) ?></div>
                        </div>
                    </div>

                    <div class="detail-row">
                        <div class="detail-icon">
                            <i class="fas fa-calendar-times"></i>
                        </div>
                        <div class="detail-content">
                            <div class="detail-label">Expiry Date</div>
                            <div class="detail-value"><?= htmlspecialchars(date('F j, Y', strtotime($row['expiry_date']))) ?></div>
                        </div>
                    </div>

                    <div class="detail-row">
                        <div class="detail-icon">
                            <i class="fas fa-info-circle"></i>
                        </div>
                        <div class="detail-content">
                            <div class="detail-label">Status</div>
                            <div class="detail-value">
                                <?php
                                $status = strtolower($row['status']);
                                $statusClass = '';
                                if ($status === 'active' || $status === 'fit' || $status === 'unfit') {
                                    $statusClass = 'status-fit';
                                } else {
                                    $statusClass = 'status-expired';
                                }
                                ?>
                                <span class="status-badge <?= $statusClass ?>">
                                    <?= htmlspecialchars($row['status']) ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <?php
                // Check if PDF exists in uploads folder
                $pdfPath = '';
                $pdfExists = false;

                if (!empty($row['pdf_path'])) {
                    // If pdf_path already includes uploads/, use as is
                    if (strpos($row['pdf_path'], 'uploads/') === 0) {
                        $pdfPath = $row['pdf_path'];
                    } else {
                        // Otherwise, prepend uploads/
                        $pdfPath = 'uploads/' . $row['pdf_path'];
                    }
                    $pdfExists = file_exists($pdfPath);
                } elseif (!empty($row['cert_number'])) {
                    // Try common PDF naming patterns
                    $possiblePaths = [
                        'uploads/' . $row['cert_number'] . '.pdf',
                        'uploads/cert_' . $row['cert_number'] . '.pdf',
                        'uploads/certificate_' . $row['cert_number'] . '.pdf',
                        'uploads/' . strtolower($row['cert_number']) . '.pdf'
                    ];

                    foreach ($possiblePaths as $path) {
                        if (file_exists($path)) {
                            $pdfPath = $path;
                            $pdfExists = true;
                            break;
                        }
                    }
                }
                ?>

                <?php if ($pdfExists): ?>
                    <a href="<?= htmlspecialchars($pdfPath) ?>" target="_blank" class="view-pdf-btn">
                        <i class="fas fa-file-pdf"></i>
                        <span>View Certificate PDF</span>
                    </a>
                <?php endif; ?>


                <a href="index.php" class="back-button">
                    <i class="fas fa-arrow-left"></i>
                    <span>Back to Search</span>
                </a>

                <div class="security-footer">
                    <i class="fas fa-shield-alt"></i>
                    Verification completed securely • <?= date('F j, Y \a\t g:i A') ?>
                </div>
            </div>

            <script>
                function hidePdfLoading() {
                    const loading = document.getElementById('pdfLoading');
                    if (loading) {
                        loading.style.display = 'none';
                    }
                }

                function showPdfFallback() {
                    const loading = document.getElementById('pdfLoading');
                    const pdfEmbed = document.getElementById('pdfEmbed');
                    const pdfFallback = document.getElementById('pdfFallback');

                    if (loading) loading.style.display = 'none';
                    if (pdfEmbed) pdfEmbed.style.display = 'none';
                    if (pdfFallback) pdfFallback.style.display = 'flex';
                }

                function togglePdfViewer() {
                    const pdfSection = document.getElementById('pdfViewerSection');
                    const toggleText = document.getElementById('toggleText');
                    const pdfEmbed = document.getElementById('pdfEmbed');
                    const pdfFallback = document.getElementById('pdfFallback');
                    const pdfLoading = document.getElementById('pdfLoading');

                    if (pdfSection.classList.contains('hidden')) {
                        pdfSection.classList.remove('hidden');
                        toggleText.textContent = 'Hide Certificate PDF';

                        // Show loading indicator
                        if (pdfLoading) pdfLoading.style.display = 'flex';

                        // Check if PDF embed is supported after a delay
                        setTimeout(() => {
                            try {
                                if (pdfEmbed && (pdfEmbed.offsetHeight === 0 || !pdfEmbed.contentDocument)) {
                                    showPdfFallback();
                                } else {
                                    hidePdfLoading();
                                }
                            } catch (e) {
                                showPdfFallback();
                            }
                        }, 2000);
                    } else {
                        pdfSection.classList.add('hidden');
                        toggleText.textContent = 'View Certificate PDF';

                        // Reset states
                        if (pdfLoading) pdfLoading.style.display = 'flex';
                        if (pdfEmbed) pdfEmbed.style.display = 'block';
                        if (pdfFallback) pdfFallback.style.display = 'none';
                    }
                }

                // Auto-detect PDF support on page load
                document.addEventListener('DOMContentLoaded', function() {
                    const pdfEmbed = document.getElementById('pdfEmbed');
                    const pdfFallback = document.getElementById('pdfFallback');

                    if (pdfEmbed && pdfFallback) {
                        // Check browser PDF support
                        const userAgent = navigator.userAgent.toLowerCase();
                        const isMobile = /android|webos|iphone|ipad|ipod|blackberry|iemobile|opera mini/i.test(userAgent);

                        // For mobile devices, show fallback immediately when PDF is opened
                        if (isMobile) {
                            // Don't auto-show fallback, wait for user interaction
                        }
                    }
                });

                document.addEventListener('DOMContentLoaded', function() {
                    const pdfButton = document.querySelector('.view-pdf-btn');
                    if (pdfButton) {
                        pdfButton.addEventListener('click', function() {
                            // Optional: Add analytics tracking here
                            console.log('PDF opened in new tab:', this.href);
                        });
                    }
                });
            </script>
        </body>

        </html>
    <?php
    } else {
    ?>
        <!DOCTYPE html>
        <html lang="en">

        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Certificate Verification - Not Found</title>
            <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
            <style>
                * {
                    margin: 0;
                    padding: 0;
                    box-sizing: border-box;
                }

                body {
                    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
                    min-height: 100vh;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    padding: 20px;
                }

                .error-container {
                    background: rgba(255, 255, 255, 0.95);
                    backdrop-filter: blur(20px);
                    border-radius: 24px;
                    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
                    padding: 40px;
                    max-width: 500px;
                    width: 100%;
                    text-align: center;
                    border: 1px solid rgba(255, 255, 255, 0.2);
                    position: relative;
                    overflow: hidden;
                }

                .error-container::before {
                    content: '';
                    position: absolute;
                    top: 0;
                    left: 0;
                    right: 0;
                    height: 4px;
                    background: linear-gradient(90deg, #ef4444, #dc2626, #b91c1c);
                    border-radius: 24px 24px 0 0;
                }

                .error-icon {
                    width: 80px;
                    height: 80px;
                    background: linear-gradient(135deg, #ef4444, #dc2626);
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    margin: 0 auto 20px;
                    animation: scaleIn 0.5s ease-out;
                    box-shadow: 0 8px 20px rgba(239, 68, 68, 0.3);
                }

                .error-icon i {
                    font-size: 36px;
                    color: white;
                    animation: shake 0.6s ease-out 0.2s both;
                }

                @keyframes scaleIn {
                    from {
                        transform: scale(0);
                        opacity: 0;
                    }

                    to {
                        transform: scale(1);
                        opacity: 1;
                    }
                }

                @keyframes shake {

                    0%,
                    100% {
                        transform: translateX(0);
                    }

                    25% {
                        transform: translateX(-5px);
                    }

                    75% {
                        transform: translateX(5px);
                    }
                }

                .error-title {
                    font-size: 28px;
                    font-weight: 700;
                    color: #dc2626;
                    margin-bottom: 12px;
                    animation: fadeInUp 0.6s ease-out 0.3s both;
                }

                .error-message {
                    color: #6b7280;
                    font-size: 16px;
                    margin-bottom: 30px;
                    line-height: 1.6;
                    animation: fadeInUp 0.6s ease-out 0.4s both;
                }

                @keyframes fadeInUp {
                    from {
                        transform: translateY(20px);
                        opacity: 0;
                    }

                    to {
                        transform: translateY(0);
                        opacity: 1;
                    }
                }

                .back-button {
                    display: inline-flex;
                    align-items: center;
                    gap: 12px;
                    background: linear-gradient(135deg, #6366f1, #4f46e5);
                    color: white;
                    text-decoration: none;
                    padding: 16px 32px;
                    border-radius: 12px;
                    font-weight: 600;
                    font-size: 16px;
                    transition: all 0.3s ease;
                    box-shadow: 0 8px 20px rgba(99, 102, 241, 0.3);
                    animation: fadeIn 0.6s ease-out 0.5s both;
                }

                .back-button:hover {
                    transform: translateY(-2px);
                    box-shadow: 0 12px 28px rgba(99, 102, 241, 0.4);
                }

                @keyframes fadeIn {
                    from {
                        opacity: 0;
                    }

                    to {
                        opacity: 1;
                    }
                }

                @media (max-width: 768px) {
                    .error-container {
                        margin: 20px;
                        padding: 30px 24px;
                    }

                    .error-title {
                        font-size: 24px;
                    }
                }
            </style>
        </head>

        <body>
            <div class="error-container">
                <div class="error-icon">
                    <i class="fas fa-times"></i>
                </div>
                <h1 class="error-title">Certificate Not Found</h1>
                <p class="error-message">
                    The certificate number you entered could not be found in our database.
                    Please check the number and try again.
                </p>
                <a href="index.php" class="back-button">
                    <i class="fas fa-arrow-left"></i>
                    <span>Back to Search</span>
                </a>
            </div>
        </body>

        </html>
    <?php
    }
} else {
    ?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Certificate Verification - Invalid Request</title>
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 20px;
            }

            .warning-container {
                background: rgba(255, 255, 255, 0.95);
                backdrop-filter: blur(20px);
                border-radius: 24px;
                box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
                padding: 40px;
                max-width: 500px;
                width: 100%;
                text-align: center;
                border: 1px solid rgba(255, 255, 255, 0.2);
                position: relative;
                overflow: hidden;
            }

            .warning-container::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                height: 4px;
                background: linear-gradient(90deg, #f59e0b, #d97706, #b45309);
                border-radius: 24px 24px 0 0;
            }

            .warning-icon {
                width: 80px;
                height: 80px;
                background: linear-gradient(135deg, #f59e0b, #d97706);
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0 auto 20px;
                animation: scaleIn 0.5s ease-out;
                box-shadow: 0 8px 20px rgba(245, 158, 11, 0.3);
            }

            .warning-icon i {
                font-size: 36px;
                color: white;
                animation: bounce 1s ease-out 0.2s both;
            }

            @keyframes scaleIn {
                from {
                    transform: scale(0);
                    opacity: 0;
                }

                to {
                    transform: scale(1);
                    opacity: 1;
                }
            }

            @keyframes bounce {

                0%,
                20%,
                50%,
                80%,
                100% {
                    transform: translateY(0);
                }

                40% {
                    transform: translateY(-10px);
                }

                60% {
                    transform: translateY(-5px);
                }
            }

            .warning-title {
                font-size: 28px;
                font-weight: 700;
                color: #d97706;
                margin-bottom: 12px;
                animation: fadeInUp 0.6s ease-out 0.3s both;
            }

            .warning-message {
                color: #6b7280;
                font-size: 16px;
                margin-bottom: 30px;
                line-height: 1.6;
                animation: fadeInUp 0.6s ease-out 0.4s both;
            }

            @keyframes fadeInUp {
                from {
                    transform: translateY(20px);
                    opacity: 0;
                }

                to {
                    transform: translateY(0);
                    opacity: 1;
                }
            }

            .back-button {
                display: inline-flex;
                align-items: center;
                gap: 12px;
                background: linear-gradient(135deg, #6366f1, #4f46e5);
                color: white;
                text-decoration: none;
                padding: 16px 32px;
                border-radius: 12px;
                font-weight: 600;
                font-size: 16px;
                transition: all 0.3s ease;
                box-shadow: 0 8px 20px rgba(99, 102, 241, 0.3);
                animation: fadeIn 0.6s ease-out 0.5s both;
            }

            .back-button:hover {
                transform: translateY(-2px);
                box-shadow: 0 12px 28px rgba(99, 102, 241, 0.4);
            }

            @keyframes fadeIn {
                from {
                    opacity: 0;
                }

                to {
                    opacity: 1;
                }
            }

            @media (max-width: 768px) {
                .warning-container {
                    margin: 20px;
                    padding: 30px 24px;
                }

                .warning-title {
                    font-size: 24px;
                }
            }
        </style>
    </head>

    <body>
        <div class="warning-container">
            <div class="warning-icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <h1 class="warning-title">Invalid Request</h1>
            <p class="warning-message">
                No certificate number was provided. Please enter a valid certificate number to verify.
            </p>
            <a href="index.php" class="back-button">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Search</span>
            </a>
        </div>
    </body>

    </html>
<?php
}
?>