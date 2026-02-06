<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title ?? 'Playground Booking App' }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }
            
            body {
                font-family: var(--font-sans, system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif);
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                min-height: 100vh;
                color: #1a202c;
                line-height: 1.6;
            }
            
            .container {
                max-width: 1200px;
                margin: 0 auto;
                padding: 2rem;
            }
            
            .btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: 0.75rem 1.5rem;
                border-radius: 0.75rem;
                font-size: 0.9rem;
                font-weight: 600;
                border: none;
                cursor: pointer;
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                text-decoration: none;
                position: relative;
                overflow: hidden;
                box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            }
            
            .btn::before {
                content: '';
                position: absolute;
                top: 0;
                left: -100%;
                width: 100%;
                height: 100%;
                background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
                transition: left 0.5s;
            }
            
            .btn:hover::before {
                left: 100%;
            }
            
            .btn-primary {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                transform: translateY(0);
            }
            
            .btn-primary:hover {
                transform: translateY(-2px);
                box-shadow: 0 10px 15px -3px rgba(102, 126, 234, 0.4), 0 4px 6px -2px rgba(102, 126, 234, 0.3);
            }
            
            .btn-outline {
                background: rgba(255, 255, 255, 0.9);
                backdrop-filter: blur(10px);
                color: #4a5568;
                border: 2px solid rgba(255, 255, 255, 0.3);
            }
            
            .btn-outline:hover {
                background: rgba(255, 255, 255, 1);
                transform: translateY(-2px);
                box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            }
            
            .btn-danger {
                background: linear-gradient(135deg, #f56565 0%, #ed64a6 100%);
                color: white;
            }
            
            .btn-danger:hover {
                transform: translateY(-2px);
                box-shadow: 0 10px 15px -3px rgba(245, 101, 101, 0.4);
            }
            
            .card {
                background: rgba(255, 255, 255, 0.95);
                backdrop-filter: blur(20px);
                border-radius: 1.5rem;
                padding: 2rem;
                box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
                border: 1px solid rgba(255, 255, 255, 0.2);
                transition: all 0.3s ease;
            }
            
            .card:hover {
                transform: translateY(-5px);
                box-shadow: 0 25px 30px -5px rgba(0, 0, 0, 0.15), 0 15px 15px -5px rgba(0, 0, 0, 0.08);
            }
            
            .badge {
                display: inline-flex;
                align-items: center;
                padding: 0.375rem 0.875rem;
                border-radius: 2rem;
                font-size: 0.75rem;
                font-weight: 600;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                text-transform: uppercase;
                letter-spacing: 0.025em;
                box-shadow: 0 2px 4px rgba(102, 126, 234, 0.3);
            }
            
            .nav-link {
                font-size: 0.9rem;
                font-weight: 500;
                color: #4a5568;
                padding: 0.5rem 1rem;
                border-radius: 0.75rem;
                text-decoration: none;
                transition: all 0.3s ease;
                position: relative;
            }
            
            .nav-link::after {
                content: '';
                position: absolute;
                bottom: 0;
                left: 50%;
                width: 0;
                height: 2px;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                transition: all 0.3s ease;
                transform: translateX(-50%);
            }
            
            .nav-link:hover {
                background: rgba(102, 126, 234, 0.1);
                color: #667eea;
                transform: translateY(-1px);
            }
            
            .nav-link:hover::after {
                width: 80%;
            }
            
            .nav-link-active {
                color: #667eea;
                background: rgba(102, 126, 234, 0.15);
            }
            
            .nav-link-active::after {
                width: 80%;
            }
            
            .nav-dropdown:hover .nav-dropdown-menu {
                display: block;
                animation: slideDown 0.3s ease;
            }
            
            @keyframes slideDown {
                from {
                    opacity: 0;
                    transform: translateY(-10px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
            
            .nav-dropdown-item:hover {
                background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
                color: #667eea;
            }
            
            .table {
                width: 100%;
                border-collapse: separate;
                border-spacing: 0;
                font-size: 0.9rem;
                background: rgba(255, 255, 255, 0.9);
                border-radius: 1rem;
                overflow: hidden;
                box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            }
            
            .table th,
            .table td {
                padding: 1rem;
                text-align: left;
                border-bottom: 1px solid rgba(226, 232, 240, 0.5);
            }
            
            .table th {
                font-size: 0.8rem;
                text-transform: uppercase;
                letter-spacing: 0.05em;
                color: #4a5568;
                background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
                font-weight: 600;
            }
            
            .table tr:hover td {
                background: rgba(102, 126, 234, 0.05);
            }
            
            .form-control {
                width: 100%;
                border-radius: 0.75rem;
                border: 2px solid rgba(226, 232, 240, 0.5);
                padding: 0.75rem 1rem;
                font-size: 0.9rem;
                background: rgba(255, 255, 255, 0.9);
                backdrop-filter: blur(10px);
                transition: all 0.3s ease;
            }
            
            .form-control:focus {
                outline: none;
                border-color: #667eea;
                box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
                background: rgba(255, 255, 255, 1);
            }
            
            .form-label {
                font-size: 0.85rem;
                font-weight: 600;
                color: #4a5568;
                margin-bottom: 0.5rem;
                display: block;
                text-transform: uppercase;
                letter-spacing: 0.025em;
            }
            
            .form-error {
                font-size: 0.8rem;
                color: #f56565;
                margin-top: 0.25rem;
                font-weight: 500;
            }
            
            .alert {
                border-radius: 1rem;
                padding: 1rem 1.5rem;
                font-size: 0.9rem;
                margin-bottom: 1.5rem;
                backdrop-filter: blur(10px);
                border-left: 4px solid;
                animation: slideInRight 0.3s ease;
            }
            
            @keyframes slideInRight {
                from {
                    opacity: 0;
                    transform: translateX(20px);
                }
                to {
                    opacity: 1;
                    transform: translateX(0);
                }
            }
            
            .alert-success {
                background: linear-gradient(135deg, rgba(72, 187, 120, 0.1) 0%, rgba(56, 178, 172, 0.1) 100%);
                border-left-color: #48bb78;
                color: #22543d;
            }
            
            .alert-danger {
                background: linear-gradient(135deg, rgba(245, 101, 101, 0.1) 0%, rgba(237, 100, 166, 0.1) 100%);
                border-left-color: #f56565;
                color: #742a2a;
            }
            
            /* Scrollbar styling */
            ::-webkit-scrollbar {
                width: 8px;
            }
            
            ::-webkit-scrollbar-track {
                background: rgba(255, 255, 255, 0.1);
            }
            
            ::-webkit-scrollbar-thumb {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                border-radius: 4px;
            }
            
            ::-webkit-scrollbar-thumb:hover {
                background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%);
            }
            
            /* Responsive Design */
            @media (max-width: 768px) {
                .container {
                    padding: 1rem;
                }
                
                .card {
                    padding: 1.5rem;
                    margin: 0.5rem;
                }
                
                .btn {
                    padding: 0.6rem 1.2rem;
                    font-size: 0.85rem;
                }
                
                .table {
                    font-size: 0.8rem;
                }
                
                .table th,
                .table td {
                    padding: 0.75rem 0.5rem;
                }
                
                nav {
                    display: none;
                    position: absolute;
                    top: 100%;
                    left: 0;
                    right: 0;
                    background: rgba(255, 255, 255, 0.95);
                    backdrop-filter: blur(20px);
                    border-radius: 1rem;
                    padding: 1rem;
                    margin-top: 0.5rem;
                    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.15);
                    flex-direction: column;
                    gap: 0.5rem;
                }
                
                nav.mobile-active {
                    display: flex;
                }
                
                .nav-link {
                    color: #4a5568 !important;
                    padding: 0.75rem 1rem;
                    border-radius: 0.5rem;
                }
                
                .mobile-menu-toggle {
                    display: block;
                    background: none;
                    border: none;
                    color: white;
                    font-size: 1.5rem;
                    cursor: pointer;
                    padding: 0.5rem;
                    border-radius: 0.5rem;
                    transition: all 0.3s ease;
                }
                
                .mobile-menu-toggle:hover {
                    background: rgba(255, 255, 255, 0.1);
                }
            }
            
            @media (min-width: 769px) {
                .mobile-menu-toggle {
                    display: none;
                }
            }
            
            /* Loading Animation */
            .loading {
                display: inline-block;
                width: 20px;
                height: 20px;
                border: 3px solid rgba(255, 255, 255, 0.3);
                border-radius: 50%;
                border-top-color: white;
                animation: spin 1s ease-in-out infinite;
            }
            
            @keyframes spin {
                to { transform: rotate(360deg); }
            }
            
            /* Pulse Animation */
            .pulse {
                animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
            }
            
            @keyframes pulse {
                0%, 100% {
                    opacity: 1;
                }
                50% {
                    opacity: 0.5;
                }
            }
            
            /* Floating Animation */
            .float {
                animation: float 3s ease-in-out infinite;
            }
            
            @keyframes float {
                0%, 100% {
                    transform: translateY(0px);
                }
                50% {
                    transform: translateY(-10px);
                }
            }
            
            /* Gradient Text */
            .gradient-text {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
                font-weight: 700;
            }
            
            /* Status Indicators */
            .status-online {
                width: 8px;
                height: 8px;
                background: #48bb78;
                border-radius: 50%;
                display: inline-block;
                animation: pulse 2s infinite;
            }
            
            .status-offline {
                width: 8px;
                height: 8px;
                background: #cbd5e0;
                border-radius: 50%;
                display: inline-block;
            }
            
            /* Tooltips */
            .tooltip {
                position: relative;
                cursor: help;
            }
            
            .tooltip::before {
                content: attr(data-tooltip);
                position: absolute;
                bottom: 125%;
                left: 50%;
                transform: translateX(-50%);
                background: rgba(0, 0, 0, 0.9);
                color: white;
                padding: 0.5rem 0.75rem;
                border-radius: 0.5rem;
                font-size: 0.75rem;
                white-space: nowrap;
                opacity: 0;
                pointer-events: none;
                transition: opacity 0.3s ease;
                z-index: 100;
            }
            
            .tooltip:hover::before {
                opacity: 1;
            }
            
            /* Progress Bar */
            .progress {
                width: 100%;
                height: 8px;
                background: rgba(226, 232, 240, 0.5);
                border-radius: 4px;
                overflow: hidden;
            }
            
            .progress-bar {
                height: 100%;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                border-radius: 4px;
                transition: width 0.3s ease;
            }
        </style>
        @stack('head')
    </head>
    <body>
        @include('layouts._nav')

        <main class="container" style="padding-top:1.75rem;padding-bottom:2.5rem;">
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul style="margin:0;padding-left:1.25rem;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>

        @stack('scripts')
    </body>
</html>

