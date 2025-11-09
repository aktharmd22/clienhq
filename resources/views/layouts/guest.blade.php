<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'ClientHQ') }}</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- DM Sans Font -->
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Global Styles -->
    <style>
        :root {
            --primary-gradient: linear-gradient(90deg, #6f42c1 0%, #0d6efd 100%);
            --font-family: 'DM Sans', sans-serif;
        }

        body {
            font-family: var(--font-family);
            background-color: #f8f9fa;
        }

        .auth-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .auth-card {
            background-color: #fff;
            border-radius: 14px;
            border: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
            width: 100%;
            max-width: 420px;
            overflow: hidden;
        }

        .btn-gradient {
            background: var(--primary-gradient);
            border: none;
            color: #fff;
            transition: all 0.3s ease;
        }

        .btn-gradient:hover {
            background: linear-gradient(90deg, #0d6efd 0%, #6f42c1 100%);
            transform: scale(1.02);
            color: #fff;
        }

        .auth-footer {
            font-size: 12.5px;
            color: #6c757d;
            background-color: #fff;
            border-top: 1px solid #f1f1f1;
            text-align: center;
            padding: 12px 15px;
        }

        .auth-footer a {
            color: #0d6efd;
            text-decoration: none;
        }

        .auth-footer a:hover {
            text-decoration: underline;
        }

        @media (max-width: 576px) {
            .auth-card {
                border-radius: 10px;
            }
        }
    </style>
</head>

<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="card-body p-4 p-md-5">
                {{ $slot }}
            </div>

            <div class="auth-footer">
                By clicking “Sign In”, you agree to ClientHQ’s
                <a href="#">User Agreement</a> and
                <a href="#">Privacy Policy</a>.
                <div class="mt-1">© {{ date('Y') }} ClientHQ 2.0. All rights reserved.</div>
            </div>
        </div>
    </div>
</body>
</html>
