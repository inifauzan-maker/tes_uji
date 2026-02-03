<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title ?? config('app.name', 'Tesuji Konten Marketing') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=space-grotesk:400,500,600,700&display=swap" rel="stylesheet">
        <link href="https://fonts.bunny.net/css?family=spline-sans:400,500,600&display=swap" rel="stylesheet">
        <style>
            :root {
                --blue-900: #0b1b4d;
                --blue-700: #1a3fa6;
                --blue-600: #1f4dd6;
                --blue-200: #c9d7ff;
                --red-600: #d62828;
                --red-500: #e24343;
                --yellow-500: #f7c948;
                --ink-900: #0f172a;
                --ink-700: #2b3348;
                --ink-500: #5b6275;
                --surface: #ffffff;
                --surface-alt: #f4f7ff;
                --border: rgba(15, 23, 42, 0.12);
                --shadow: 0 18px 45px rgba(15, 23, 42, 0.12);
                --radius-lg: 18px;
                --radius-md: 12px;
                --radius-sm: 10px;
                --ease: cubic-bezier(0.2, 0.7, 0.2, 1);
            }

            * {
                box-sizing: border-box;
            }

            body {
                margin: 0;
                font-family: "Spline Sans", system-ui, sans-serif;
                color: var(--ink-900);
                background: radial-gradient(circle at top left, #e8f0ff 0%, #fdf9f5 35%, #fff3df 100%);
                min-height: 100vh;
            }

            body::before {
                content: "";
                position: fixed;
                inset: 0;
                background: linear-gradient(120deg, rgba(31, 77, 214, 0.08), transparent 40%),
                    linear-gradient(210deg, rgba(214, 40, 40, 0.1), transparent 45%),
                    radial-gradient(circle at 80% 20%, rgba(247, 201, 72, 0.15), transparent 38%);
                pointer-events: none;
                z-index: -1;
            }

            h1, h2, h3, h4 {
                font-family: "Space Grotesk", system-ui, sans-serif;
                margin: 0;
            }

            p {
                margin: 0;
                color: var(--ink-500);
                line-height: 1.6;
            }

            a {
                color: inherit;
                text-decoration: none;
            }

            .page {
                max-width: 1200px;
                margin: 0 auto;
                padding: 32px 24px 80px;
            }

            .nav {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 16px;
                padding: 12px 16px;
                border-radius: 999px;
                background: rgba(255, 255, 255, 0.85);
                box-shadow: var(--shadow);
                backdrop-filter: blur(10px);
            }

            .brand {
                display: flex;
                align-items: center;
                gap: 12px;
                font-weight: 700;
                letter-spacing: 0.3px;
                color: var(--blue-900);
            }

            .brand-mark {
                width: 38px;
                height: 38px;
                border-radius: 14px;
                background: linear-gradient(135deg, var(--blue-600), var(--red-500));
                display: grid;
                place-items: center;
                color: #fff;
                font-weight: 700;
                font-size: 14px;
            }

            .nav-actions {
                display: flex;
                gap: 10px;
                align-items: center;
                flex-wrap: wrap;
            }

            .btn {
                border: 0;
                padding: 10px 16px;
                border-radius: 999px;
                font-weight: 600;
                cursor: pointer;
                transition: transform 0.2s var(--ease), box-shadow 0.2s var(--ease);
            }

            .btn-primary {
                background: var(--blue-600);
                color: #fff;
                box-shadow: 0 10px 24px rgba(31, 77, 214, 0.35);
            }

            .btn-secondary {
                background: #fff;
                color: var(--blue-900);
                border: 1px solid rgba(31, 77, 214, 0.2);
            }

            .btn-danger {
                background: var(--red-600);
                color: #fff;
            }

            .btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 14px 26px rgba(31, 77, 214, 0.2);
            }

            .content {
                margin-top: 28px;
                display: grid;
                gap: 18px;
            }

            .card {
                background: var(--surface);
                border-radius: var(--radius-md);
                padding: 20px;
                border: 1px solid rgba(15, 23, 42, 0.08);
                box-shadow: 0 14px 32px rgba(15, 23, 42, 0.08);
            }

            .section-title {
                font-size: 1.5rem;
                color: var(--blue-900);
            }

            .subtle {
                color: var(--ink-500);
            }

            .grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
                gap: 16px;
            }

            .form-group {
                display: grid;
                gap: 6px;
            }

            label {
                font-size: 0.9rem;
                font-weight: 600;
                color: var(--ink-700);
            }

            input, select, textarea {
                padding: 10px 12px;
                border-radius: 10px;
                border: 1px solid rgba(15, 23, 42, 0.14);
                font-size: 0.95rem;
                font-family: inherit;
            }

            textarea {
                min-height: 110px;
                resize: vertical;
            }

            .table {
                width: 100%;
                border-collapse: collapse;
                font-size: 0.9rem;
            }

            .table th, .table td {
                text-align: left;
                padding: 12px 8px;
                border-bottom: 1px solid rgba(15, 23, 42, 0.08);
            }

            .table th {
                color: var(--ink-700);
                font-weight: 600;
                font-size: 0.85rem;
            }

            .badge {
                padding: 4px 10px;
                border-radius: 999px;
                font-size: 0.75rem;
                font-weight: 700;
                display: inline-flex;
                align-items: center;
            }

            .badge.blue {
                background: rgba(31, 77, 214, 0.12);
                color: var(--blue-700);
            }

            .badge.red {
                background: rgba(214, 40, 40, 0.14);
                color: var(--red-600);
            }

            .badge.yellow {
                background: rgba(247, 201, 72, 0.2);
                color: #7a5c00;
            }

            .alert {
                padding: 12px 16px;
                border-radius: 12px;
                background: rgba(31, 77, 214, 0.12);
                color: var(--blue-900);
                font-weight: 600;
            }

            .actions {
                display: flex;
                gap: 8px;
                flex-wrap: wrap;
            }

            .help {
                font-size: 0.85rem;
                color: var(--ink-500);
            }

            .error {
                color: var(--red-600);
                font-size: 0.82rem;
            }

            @media (max-width: 720px) {
                .nav {
                    flex-direction: column;
                    align-items: flex-start;
                }

                .actions {
                    width: 100%;
                }
            }
        </style>
    </head>
    <body>
        <div class="page">
            <nav class="nav">
                <div class="brand">
                    <div class="brand-mark">TM</div>
                    Tesuji Marketing Planner
                </div>
                <div class="nav-actions">
                    <a class="btn btn-secondary" href="{{ route('content-plans.index') }}">Daftar Konten</a>
                    <a class="btn btn-primary" href="{{ route('content-plans.create') }}">Tambah Rencana</a>
                </div>
            </nav>

            <div class="content">
                @if (session('status'))
                    <div class="alert">{{ session('status') }}</div>
                @endif

                @yield('content')
            </div>
        </div>
    </body>
</html>
