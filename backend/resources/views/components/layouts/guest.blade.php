<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'ClinicPro') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

        <!-- Global Styles -->
        <link rel="stylesheet" href="{{ asset('assets/css/clinic-system.css') }}">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body {
                font-family: 'Inter', sans-serif;
                min-height: 100vh;
                margin: 0;
                background: linear-gradient(180deg, #f8fafc 0%, #e0f2fe 100%);
            }

            .page-shell {
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 32px;
            }

            .auth-card {
                width: 100%;
                max-width: 420px;
                background: #ffffff;
                border-radius: 16px;
                padding: 32px;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            }

            .auth-header {
                margin-bottom: 32px;
            }

            .auth-brand {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-weight: 800;
                font-size: 1.125rem;
                color: #0f172a;
                margin-bottom: 10px;
            }

            .auth-title {
                font-size: 2rem;
                line-height: 1.1;
                font-weight: 800;
                color: #0f172a;
                margin: 0 0 10px;
            }

            .auth-copy {
                margin: 0;
                color: #64748b;
                font-size: 0.95rem;
                line-height: 1.7;
            }

            .form-group {
                margin-bottom: 16px;
            }

            .form-row {
                display: grid;
                gap: 16px;
            }

            .form-label-row {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
                margin-bottom: 8px;
            }

            .form-label {
                display: block;
                margin-bottom: 8px;
                color: #475569;
                font-size: 0.75rem;
                font-weight: 700;
                letter-spacing: 0.12em;
                text-transform: uppercase;
            }

            .form-input,
            .form-select {
                width: 100%;
                height: 48px;
                padding: 0 12px;
                border: 1px solid #e2e8f0;
                border-radius: 12px;
                background: #ffffff;
                color: #0f172a;
                font-size: 14px;
                transition: all 0.2s ease;
            }

            .form-input:focus,
            .form-select:focus {
                outline: none;
                border-color: #2563eb;
                box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
            }

            .primary-btn {
                width: 100%;
                height: 48px;
                border: none;
                border-radius: 12px;
                background: #2563eb;
                color: #ffffff;
                font-size: 15px;
                font-weight: 600;
                cursor: pointer;
                transition: background 0.2s ease;
            }

            .primary-btn:hover {
                background: #1d4ed8;
            }

            .form-link,
            .link-primary {
                color: #2563eb;
                font-size: 0.9rem;
                font-weight: 600;
                text-decoration: none;
                transition: color 0.2s ease;
            }

            .form-link:hover,
            .link-primary:hover {
                color: #1d4ed8;
                text-decoration: underline;
            }

            .form-footer {
                margin: 24px 0 0;
                text-align: center;
                color: #64748b;
                font-size: 0.9rem;
            }

            .checkbox-label {
                display: inline-flex;
                align-items: center;
                gap: 10px;
                color: #0f172a;
                font-size: 0.95rem;
                cursor: pointer;
            }

            .checkbox-input {
                width: 16px;
                height: 16px;
                border: 1px solid #cbd5e1;
                border-radius: 4px;
                accent-color: #2563eb;
            }

            .input-error {
                margin-top: 6px;
                color: #dc2626;
                font-size: 0.85rem;
            }

            .session-status {
                display: block;
                width: 100%;
                margin-bottom: 20px;
            }

            .radio-tabs {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
            }

            .tab-option {
                position: relative;
            }

            .tab-radio {
                position: absolute;
                opacity: 0;
                pointer-events: none;
            }

            .tab-content {
                height: 52px;
                display: flex;
                align-items: center;
                justify-content: center;
                border-radius: 12px;
                border: 1px solid transparent;
                background: #f8fafc;
                color: #64748b;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.2s ease;
            }

            .tab-content.active,
            .tab-option:hover .tab-content {
                background: #ffffff;
                border-color: #2563eb;
                color: #0f172a;
                box-shadow: 0 10px 30px rgba(37, 99, 235, 0.12);
            }

            @media (min-width: 640px) {
                .form-row {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                }
            }
        </style>
    </head>
    <body class="antialiased">
        <div class="page-shell">
            <div class="auth-card">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
