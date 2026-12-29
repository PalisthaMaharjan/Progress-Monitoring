<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="color-scheme" content="light only">

        <title>@yield('title', config('app.name', 'Laravel'))</title>

        <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
        <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32x32.png') }}">
        <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/favicon-16x16.png') }}">
        <link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}">

        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

        <!-- Custom CSS (no Vite) -->
        <link rel="stylesheet" href="{{ asset('app.css') }}">
    </head>
    <body class="bg-light">
        <!-- Sticky Top Header -->
        <header class="navbar-expand-lg navbar-light bg-white border-bottom header-navbar sticky-top">
            <div class="container-fluid px-0">
                <div class="d-flex align-items-center justify-content-between w-100 gap-2 gap-md-3">
                    <div class="header-brand d-flex align-items-center gap-2 gap-md-3">
                        <button class="btn btn-link text-dark p-1 sidebar-toggle flex-shrink-0" id="sidebarToggle" type="button">
                            <svg class="w-5 h-5" width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                            </svg>
                        </button>
                        <img src="{{ asset('images/logo.png') }}" alt="Transmission Line Progress Monitoring" class="header-logo">
                    </div>

                    <!-- Header date -->
                    <div class="header-date d-flex align-items-center gap-2 px-2 px-md-3 py-2 rounded-pill border bg-light">
                        <svg width="18" height="18" fill="none" stroke="#006699" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"></path>
                        </svg>
                        <div class="d-flex flex-column lh-1">
                            <span class="header-date-day text-uppercase text-muted fw-semibold">{{ now()->format('l') }}</span>
                            <span class="header-date-value fw-semibold text-dark">{{ now()->format('M d, Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <div class="d-flex vh-100">
            <!-- Collapsible Sidebar -->
            <aside class="sidebar main-sidebar border-end sidebar-collapsible" id="sidebar">


                <!-- Sidebar Navigation -->
                <nav class="nav flex-column p-3">
                    <!-- <a href="{{ route('home') }}" class="nav-link d-flex align-items-center gap-3 px-3 py-2 text-white text-decoration-none rounded sidebar-link" data-section="home">
                        <svg class="w-5 h-5" width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                        <span class="sidebar-text">Home</span>
                    </a> -->
                    <a href="{{ route('projects.index') }}" class="nav-link d-flex align-items-center gap-3 px-3 py-2 text-white text-decoration-none rounded sidebar-link" data-section="projects">
                        <svg class="w-5 h-5" width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                        </svg>
                        <span class="sidebar-text">Projects</span>
                    </a>
                    <a href="{{ route('towers.index') }}" class="nav-link d-flex align-items-center gap-3 px-3 py-2 text-white text-decoration-none rounded sidebar-link" data-section="towers">
                        <svg class="w-5 h-5" width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                        <span class="sidebar-text">Towers</span>
                    </a>
                </nav>
            </aside>

            <!-- Main Content Area -->
            <main class="flex-grow-1 overflow-auto p-4">
                @if (session('success'))
                    <div class="alert alert-dismissible fade show alert-card alert-card--success d-flex align-items-baseline justify-content-between gap-3 mb-3" role="alert" id="successAlert" style="background: #bee3be!important;">
                        <div class="d-flex align-items-start flex-grow-1 gap-3">
                            <div class="d-flex align-items-center gap-2">
                            <svg class="alert-icon" viewBox="0 0 24 24" fill="none" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="width: 24px; height: 24px; color: #16a34a;">
                                <path d="M9 12l2 2 4-4" stroke="#16a34a" />
                                <circle cx="12" cy="12" r="9" stroke="#16a34a"/>
                            </svg>
                            </div>
                            <div class="flex-grow-1">
                                <p class="alert-title mb-1">Success</p>
                                <p class="alert-text mb-0">{{ session('success') }}</p>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-dismissible fade show alert-card alert-card--error d-flex align-items-baseline justify-content-between gap-3 mb-3" role="alert" id="errorAlert">
                        <div class="d-flex align-items-start flex-grow-1 gap-3">
                            <div class="d-flex align-items-center gap-2">
                            <svg class="alert-icon" viewBox="0 0 24 24" fill="none" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="width: 24px; height: 24px; color: #dc2626;">
                                <path d="M12 8v4m0 4h.01" stroke="#dc2626" />
                                <circle cx="12" cy="12" r="9" stroke="#dc2626"/>
                            </svg>
                            </div>
                            <div class="flex-grow-1">
                                <p class="alert-title mb-1">Error</p>
                                <p class="alert-text mb-0">{{ session('error') }}</p>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>

        <!-- Bootstrap JavaScript -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>

        <script>
            function dismissAlert(alertEl) {
                if (!alertEl) {
                    return;
                }

                if (window.bootstrap && bootstrap.Alert) {
                    bootstrap.Alert.getOrCreateInstance(alertEl).close();
                    return;
                }

                alertEl.remove();
            }

            document.addEventListener('DOMContentLoaded', function() {
                // Auto-dismiss alerts after 5 seconds
                const successAlert = document.getElementById('successAlert');
                const errorAlert = document.getElementById('errorAlert');

                if (successAlert) {
                    setTimeout(function() {
                        dismissAlert(successAlert);
                    }, 5000);
                }

                if (errorAlert) {
                    setTimeout(function() {
                        dismissAlert(errorAlert);
                    }, 5000);
                }

                const sidebarLinks = document.querySelectorAll('.sidebar-link');
                const mainContent = document.querySelector('main');
                const sidebar = document.getElementById('sidebar');
                const sidebarToggle = document.getElementById('sidebarToggle');
                const sidebarTexts = document.querySelectorAll('.sidebar-text');

                // Set active state for current page
                const currentPath = window.location.pathname;
                if (currentPath === '/' || currentPath === '/projects') {
                    document.querySelector('[data-section="projects"]').classList.add('active');
                } else if (currentPath === '/home') {
                    document.querySelector('[data-section="home"]').classList.add('active');
                } else if (currentPath.startsWith('/towers')) {
                    document.querySelector('[data-section="towers"]').classList.add('active');
                }

                // Handle sidebar navigation
                sidebarLinks.forEach(link => {
                    link.addEventListener('click', function(e) {
                        // Remove active state from all links
                        sidebarLinks.forEach(l => l.classList.remove('active'));

                        // Add active state to clicked link
                        this.classList.add('active');
                    });
                });

                // Handle sidebar toggle
                sidebarToggle.addEventListener('click', function() {
                    sidebar.classList.toggle('collapsed');

                    // Toggle text visibility
                    sidebarTexts.forEach(text => {
                        text.style.display = sidebar.classList.contains('collapsed') ? 'none' : 'inline';
                    });

                    // Rotate toggle icon
                    const icon = this.querySelector('svg');
                    icon.style.transform = sidebar.classList.contains('collapsed') ? 'rotate(180deg)' : 'rotate(0deg)';
                });

                // Check if sidebar should be collapsed on page load (from localStorage)
                const isCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
                if (isCollapsed) {
                    sidebar.classList.add('collapsed');
                    sidebarTexts.forEach(text => {
                        text.style.display = 'none';
                    });
                    const icon = sidebarToggle.querySelector('svg');
                    icon.style.transform = 'rotate(180deg)';
                }

                // Save sidebar state to localStorage
                sidebarToggle.addEventListener('click', function() {
                    const isCollapsed = sidebar.classList.contains('collapsed');
                    localStorage.setItem('sidebarCollapsed', isCollapsed);
                });
            });
        </script>

        <script>
            function formatNepaliInteger(digits) {
                if (!digits) {
                    return '';
                }

                digits = digits.replace(/^0+(?=\d)/, '');
                if (digits.length <= 3) {
                    return digits;
                }

                const lastThree = digits.slice(-3);
                const remaining = digits.slice(0, -3).replace(/\B(?=(\d{2})+(?!\d))/g, ',');
                return remaining + ',' + lastThree;
            }

            function formatNprValue(value) {
                if (value === null || value === undefined) {
                    return '';
                }

                let raw = String(value).replace(/,/g, '').replace(/[^\d.]/g, '');
                const firstDot = raw.indexOf('.');
                if (firstDot !== -1) {
                    raw = raw.slice(0, firstDot + 1) + raw.slice(firstDot + 1).replace(/\./g, '');
                }

                const endsWithDot = raw.endsWith('.');
                const parts = raw.split('.');
                const integerPart = parts[0] || '';
                const decimalPart = parts.length > 1 ? parts[1].slice(0, 2) : undefined;
                let formatted = formatNepaliInteger(integerPart);

                if (decimalPart !== undefined) {
                    formatted += '.' + decimalPart;
                } else if (endsWithDot) {
                    formatted += '.';
                }

                return formatted;
            }

            function applyNprFormatting(input) {
                const previous = input.value;
                const caret = input.selectionStart ?? previous.length;
                const digitsBeforeCaret = previous.slice(0, caret).replace(/[^\d.]/g, '').length;
                const formatted = formatNprValue(previous);
                input.value = formatted;

                let seen = 0;
                let nextCaret = formatted.length;
                for (let i = 0; i < formatted.length; i++) {
                    if (/[\d.]/.test(formatted[i])) {
                        seen++;
                    }
                    if (seen >= digitsBeforeCaret) {
                        nextCaret = i + 1;
                        break;
                    }
                }

                if (document.activeElement === input && typeof input.setSelectionRange === 'function') {
                    input.setSelectionRange(nextCaret, nextCaret);
                }
            }

            document.addEventListener('input', function(event) {
                if (event.target.classList && event.target.classList.contains('npr-amount')) {
                    applyNprFormatting(event.target);
                }
            });

            document.addEventListener('DOMContentLoaded', function() {
                document.querySelectorAll('.npr-amount').forEach(function(input) {
                    if (input.value) {
                        input.value = formatNprValue(input.value);
                    }
                });
            });
        </script>

        <!-- Custom JavaScript (no Vite) -->

        <!-- Page-specific scripts -->
        @stack('scripts')
    </body>
</html>
