<?php
defined('BASEPATH') or exit('No direct script access allowed');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Trang không tồn tại | Mobaloops</title>
    <style>
        :root {
            --bg-color: #191D20;
            --accent-color: #00CFBC; /* Màu xanh đặc trưng của tech/gaming */
            --text-main: #ffffff;
            --text-muted: #9BA3AF;
            --card-bg: #21262B;
        }

        body, html {
            margin: 0;
            padding: 0;
            height: 100%;
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: var(--bg-color);
            color: var(--text-main);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        /* Hiệu ứng nền mờ ảo giống Blitz */
        .background-glow {
            position: absolute;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(0, 207, 188, 0.05) 0%, rgba(25, 29, 32, 0) 70%);
            z-index: 0;
        }

        .container {
            text-align: center;
            z-index: 1;
            padding: 20px;
        }

        .error-code {
            font-size: 150px;
            font-weight: 900;
            margin: 0;
            line-height: 1;
            background: linear-gradient(180deg, #ffffff 30%, #3a424b 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -5px;
        }

        .title {
            font-size: 24px;
            font-weight: 600;
            margin-top: 10px;
            text-transform: uppercase;
        }

        .description {
            color: var(--text-muted);
            max-width: 450px;
            margin: 20px auto 30px;
            line-height: 1.6;
        }

        .actions {
            display: flex;
            gap: 15px;
            justify-content: center;
        }

        .btn {
            padding: 12px 28px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.2s ease;
        }

        .btn-primary {
            background-color: #ff2f4f;
            color: #000;
        }

        .btn-primary:hover {
            background-color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 207, 188, 0.3);
        }

        .btn-secondary {
            background-color: transparent;
            border: 1px solid #3a424b;
            color: var(--text-main);
        }

        .btn-secondary:hover {
            background-color: #2a3138;
            border-color: #4e5966;
        }

        .logo {
            margin-bottom: 30px;
            font-weight: 800;
            font-size: 28px;
            letter-spacing: 1px;
        }

        .logo span {
            color: #ff2f4f;
        }

        /* Decor nhỏ cho chất gaming */
        .glitch-line {
            width: 50px;
            height: 4px;
            background-color: #ff2f4f;
            margin: 0 auto;
        }
    </style>
</head>
<body>

    <div class="background-glow"></div>

    <div class="container">
        <div class="logo">MOBAL<span>OOPS</span></div>
        <div class="glitch-line"></div>
        <h1 class="error-code">404</h1>
        <div class="title">Mất kết nối với dữ liệu</div>
        <p class="description">
            Trang bạn đang tìm kiếm đã bị dịch chuyển hoặc không còn tồn tại trong hệ thống dữ liệu của Mobaloops.
        </p>
        
        <div class="actions">
            <a href="/" class="btn btn-primary">VỀ TRANG CHỦ</a>
            <a href="javascript:history.back()" class="btn btn-secondary">QUAY LẠI</a>
        </div>
    </div>

</body>
</html>