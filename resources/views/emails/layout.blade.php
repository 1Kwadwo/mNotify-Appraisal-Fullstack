<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $subject ?? 'mNotify Appraisal System' }}</title>
    <style>
        /* Reset styles */
        body, table, td, p, a, li, blockquote {
            -webkit-text-size-adjust: 100%;
            -ms-text-size-adjust: 100%;
        }
        table, td {
            mso-table-lspace: 0pt;
            mso-table-rspace: 0pt;
        }
        img {
            -ms-interpolation-mode: bicubic;
        }

        /* Base styles */
        body {
            margin: 0;
            padding: 0;
            width: 100% !important;
            min-width: 100%;
            background-color: #f4f4f4;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333333;
        }

        /* Container */
        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        /* Header */
        .email-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 30px 40px;
            text-align: center;
        }

        .logo {
            color: #ffffff;
            font-size: 28px;
            font-weight: bold;
            text-decoration: none;
            margin: 0;
        }

        .tagline {
            color: #e8eaff;
            font-size: 14px;
            margin: 5px 0 0 0;
        }

        /* Content */
        .email-content {
            padding: 40px;
        }

        .greeting {
            font-size: 18px;
            font-weight: 600;
            color: #333333;
            margin: 0 0 20px 0;
        }

        .content-text {
            font-size: 16px;
            line-height: 1.6;
            color: #555555;
            margin: 0 0 20px 0;
        }

        /* Button */
        .button-container {
            text-align: center;
            margin: 30px 0;
        }

        .cta-button {
            display: inline-block;
            padding: 14px 28px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #ffffff !important;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .cta-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(102, 126, 234, 0.3);
        }

        /* Info box */
        .info-box {
            background-color: #f8f9ff;
            border-left: 4px solid #667eea;
            padding: 20px;
            margin: 20px 0;
            border-radius: 0 6px 6px 0;
        }

        .info-title {
            font-weight: 600;
            color: #333333;
            margin: 0 0 10px 0;
        }

        .info-content {
            color: #555555;
            margin: 0;
        }

        /* Footer */
        .email-footer {
            background-color: #f8f9fa;
            padding: 30px 40px;
            text-align: center;
            border-top: 1px solid #e9ecef;
        }

        .footer-text {
            font-size: 14px;
            color: #6c757d;
            margin: 0 0 10px 0;
        }

        .footer-links {
            margin: 15px 0 0 0;
        }

        .footer-link {
            color: #667eea;
            text-decoration: none;
            font-size: 14px;
            margin: 0 15px;
        }

        .footer-link:hover {
            text-decoration: underline;
        }

        /* Responsive */
        @media only screen and (max-width: 600px) {
            .email-container {
                width: 100% !important;
                margin: 0 !important;
                border-radius: 0 !important;
            }

            .email-header,
            .email-content,
            .email-footer {
                padding: 20px !important;
            }

            .logo {
                font-size: 24px;
            }

            .greeting {
                font-size: 16px;
            }

            .content-text {
                font-size: 14px;
            }

            .cta-button {
                display: block !important;
                width: 100% !important;
                box-sizing: border-box;
            }
        }

        /* Dark mode support */
        @media (prefers-color-scheme: dark) {
            .email-container {
                background-color: #1a1a1a !important;
            }

            .email-content {
                background-color: #1a1a1a !important;
            }

            .greeting,
            .content-text {
                color: #e0e0e0 !important;
            }

            .info-box {
                background-color: #2a2a2a !important;
            }

            .email-footer {
                background-color: #0f0f0f !important;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="email-header">
            <h1 class="logo">mNotify</h1>
            <p class="tagline">Performance Appraisal System</p>
        </div>

        <!-- Content -->
        <div class="email-content">
            @yield('content')
        </div>

        <!-- Footer -->
        <div class="email-footer">
            <p class="footer-text">
                This is an automated message from the mNotify Appraisal System.<br>
                Please do not reply to this email.
            </p>
            <div class="footer-links">
                <a href="#" class="footer-link">Help Center</a>
                <a href="#" class="footer-link">Contact Support</a>
                <a href="#" class="footer-link">Privacy Policy</a>
            </div>
            <p class="footer-text" style="margin-top: 20px; font-size: 12px;">
                © {{ date('Y') }} mNotify. All rights reserved.
            </p>
        </div>
    </div>
</body>
</html>