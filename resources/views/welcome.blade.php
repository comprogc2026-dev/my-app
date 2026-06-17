<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>{{ config('app.name', 'Laravel') }} | Modern Web Platform</title>
    <meta name="description" content="Build secure, scalable web applications with a professional interface designed for modern organizations.">
    <!-- favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('images/logo.png') }}">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('images/logo.png') }}">

    <style>
        /* ---------- RESET & GLOBAL VARIABLES ---------- */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #2563eb;
            --primary-dark: #1e40af;
            --primary-light: #eff6ff;
            --secondary: #06b6d4;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-800: #1f2937;
            --gray-900: #111827;
            --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
            --shadow-xl: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
            --radius-xl: 1.5rem;
            --radius-2xl: 2rem;
            --transition: all 0.2s ease;
        }

        body {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            color: var(--gray-800);
            font-family: 'Segoe UI', system-ui, -apple-system, BlinkMacSystemFont, 'Inter', sans-serif;
            line-height: 1.5;
            scroll-behavior: smooth;
        }

        /* ---------- UTILITY ---------- */
        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* ---------- NAVBAR ---------- */
        .navbar {
            width: calc(100% - 32px);
            max-width: 1280px;
            margin: 20px auto;
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(4px);
            border-radius: 100px;
            padding: 12px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: var(--shadow-lg);
            transition: var(--transition);
            border: 1px solid rgba(255,255,255,0.5);
        }

        .navbar:hover {
            box-shadow: var(--shadow-xl);
        }

        .logo {
            font-size: 1.75rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
            letter-spacing: -0.02em;
        }

        .menu {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            flex-wrap: wrap;
        }

        .menu a {
            text-decoration: none;
            color: var(--gray-700);
            font-weight: 500;
            transition: var(--transition);
            font-size: 0.95rem;
        }

        .menu a:not(.btn):hover {
            color: var(--primary);
        }

        .btn {
            background: var(--primary);
            color: white !important;
            padding: 8px 20px;
            border-radius: 40px;
            transition: var(--transition);
            box-shadow: var(--shadow-sm);
        }

        .btn:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: var(--shadow-md);
        }

        /* ---------- HERO SECTION ---------- */
        .hero {
            max-width: 1280px;
            margin: 64px auto 48px;
            padding: 0 24px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 56px;
            align-items: center;
        }

        .hero-content h1 {
            font-size: 3.5rem;
            line-height: 1.2;
            font-weight: 800;
            letter-spacing: -0.02em;
            background: linear-gradient(to right, var(--gray-800), var(--gray-600));
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
            margin-bottom: 1.25rem;
        }

        .hero-content span {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
        }

        .hero-content p {
            font-size: 1.125rem;
            color: var(--gray-600);
            margin-bottom: 2rem;
            max-width: 90%;
        }

        .action-buttons {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .action-buttons a {
            text-decoration: none;
            padding: 12px 28px;
            border-radius: 40px;
            font-weight: 600;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .primary {
            background: var(--primary);
            color: white;
            box-shadow: var(--shadow-sm);
        }

        .primary:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .secondary {
            background: white;
            color: var(--gray-700);
            border: 1px solid var(--gray-200);
        }

        .secondary:hover {
            border-color: var(--primary);
            color: var(--primary);
            transform: translateY(-2px);
            background: #ffffff;
            box-shadow: var(--shadow-sm);
        }

        /* ---------- DASHBOARD PREVIEW SECTION ---------- */
        .dashboard-preview {
            background: white;
            border-radius: 28px;
            padding: 24px;
            box-shadow: var(--shadow-xl);
            transition: var(--transition);
            border: 1px solid rgba(255,255,255,0.3);
        }

        .dashboard-preview:hover {
            transform: scale(1.01);
        }

        .banner {
            height: 110px;
            border-radius: 20px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            display: flex;
            align-items: flex-end;
            justify-content: flex-start;
            padding: 16px 20px;
            color: white;
            font-weight: 600;
            font-size: 1rem;
            box-shadow: inset 0 1px 2px rgba(0,0,0,0.05), 0 2px 4px rgba(0,0,0,0.05);
        }

        .banner-text {
            background: rgba(255,255,255,0.2);
            backdrop-filter: blur(8px);
            padding: 6px 14px;
            border-radius: 40px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin: 24px 0;
        }

        .metric-card {
            background: var(--gray-50);
            border-radius: 20px;
            padding: 18px 12px;
            text-align: center;
            transition: var(--transition);
            border: 1px solid var(--gray-100);
        }

        .metric-card:hover {
            background: white;
            border-color: var(--primary-light);
            box-shadow: var(--shadow-md);
        }

        .metric-card h3 {
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            color: var(--gray-600);
            margin-bottom: 8px;
        }

        .metric-card .value {
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--primary);
            line-height: 1.2;
        }

        .metric-card .trend {
            font-size: 0.7rem;
            color: #10b981;
            margin-top: 6px;
        }

        .chart-area {
            background: var(--gray-50);
            border-radius: 20px;
            padding: 18px;
            margin-top: 8px;
            border: 1px solid var(--gray-100);
        }

        .chart-title {
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--gray-600);
            margin-bottom: 16px;
            letter-spacing: 0.03em;
        }

        .bar-chart {
            display: flex;
            align-items: flex-end;
            gap: 12px;
            justify-content: space-between;
            height: 140px;
        }

        .bar-item {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
        }

        .bar {
            background: var(--primary);
            width: 100%;
            border-radius: 12px;
            transition: height 0.3s ease;
            min-height: 8px;
        }

        .bar-label {
            font-size: 0.7rem;
            color: var(--gray-600);
        }

        /* ---------- FEATURES SECTION ---------- */
        .features-section {
            max-width: 1280px;
            margin: 100px auto 48px;
            padding: 0 24px;
            text-align: center;
        }

        .section-badge {
            display: inline-block;
            background: var(--primary-light);
            color: var(--primary);
            padding: 6px 16px;
            border-radius: 40px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-bottom: 24px;
        }

        .features-section h2 {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 48px;
            color: var(--gray-900);
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
        }

        .feature-card {
            background: white;
            border-radius: 28px;
            padding: 32px 24px;
            text-align: center;
            transition: var(--transition);
            box-shadow: var(--shadow-md);
            border: 1px solid rgba(0,0,0,0.03);
        }

        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-xl);
        }

        .feature-icon {
            font-size: 2.8rem;
            margin-bottom: 1.5rem;
        }

        .feature-card h3 {
            font-size: 1.5rem;
            margin-bottom: 12px;
            font-weight: 700;
        }

        .feature-card p {
            color: var(--gray-600);
            line-height: 1.5;
        }

        /* ---------- STATS SECTION ---------- */
        .stats-section {
            max-width: 1280px;
            margin: 80px auto;
            padding: 0 24px;
        }

        .stats-grid {
            display: flex;
            justify-content: center;
            gap: 40px;
            flex-wrap: wrap;
        }

        .stat-card {
            background: white;
            padding: 36px 32px;
            min-width: 220px;
            text-align: center;
            border-radius: 40px;
            box-shadow: var(--shadow-lg);
            transition: var(--transition);
            flex: 1;
            max-width: 260px;
            border: 1px solid rgba(255,255,255,0.4);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-xl);
        }

        .stat-card h2 {
            color: var(--primary);
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .stat-card p {
            color: var(--gray-600);
            font-weight: 500;
            letter-spacing: 0.02em;
        }

        /* ---------- FOOTER ---------- */
        .footer {
            background: white;
            border-top: 1px solid var(--gray-200);
            margin-top: 80px;
            padding: 40px 24px 30px;
        }

        .footer-inner {
            max-width: 1280px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .footer-links {
            display: flex;
            gap: 28px;
        }

        .footer-links a {
            text-decoration: none;
            color: var(--gray-600);
            transition: var(--transition);
            font-size: 0.9rem;
        }

        .footer-links a:hover {
            color: var(--primary);
        }

        .copyright {
            color: var(--gray-500);
            font-size: 0.85rem;
        }

        /* ---------- RESPONSIVE ---------- */
        @media (max-width: 900px) {
            .hero {
                grid-template-columns: 1fr;
                gap: 40px;
                text-align: center;
            }
            .hero-content p {
                max-width: 100%;
            }
            .action-buttons {
                justify-content: center;
            }
            .navbar {
                flex-direction: column;
                gap: 16px;
                border-radius: 32px;
                padding: 16px 24px;
            }
            .menu {
                justify-content: center;
            }
            .hero-content h1 {
                font-size: 2.5rem;
            }
            .features-section h2 {
                font-size: 2rem;
            }
        }

        @media (max-width: 640px) {
            .stats-grid {
                gap: 20px;
            }
            .stat-card {
                min-width: 160px;
                padding: 24px 16px;
            }
            .stat-card h2 {
                font-size: 2rem;
            }
            .cards-grid {
                gap: 10px;
            }
            .metric-card .value {
                font-size: 1.3rem;
            }
            .footer-inner {
                flex-direction: column;
                text-align: center;
            }
            .container {
                padding: 0 16px;
            }
            .hero {
                margin-top: 30px;
            }
        }

        /* accessibility & focus */
        a:focus-visible, button:focus-visible {
            outline: 2px solid var(--primary);
            outline-offset: 2px;
            border-radius: 8px;
        }

        .btn:active {
            transform: translateY(1px);
        }
    </style>
</head>
<body>

<nav class="navbar" aria-label="Main navigation">
    <div class="logo">
        {{ config('app.name', 'Laravel') }}
    </div>
    <div class="menu">
        <a href="#features">Features</a>
        <a href="#stats-section">Statistics</a>
        @auth
            <a href="{{ route('dashboard') }}" class="btn">Dashboard</a>
        @else
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}" class="btn">Get Started</a>
        @endauth
    </div>
</nav>

<main>
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>
                Build Modern<br>
                <span>Web Applications</span>
            </h1>
            <p>
                Create secure, scalable and high-performance applications
                with a professional interface designed for modern organizations.
            </p>
            <div class="action-buttons">
                @auth
                    <a href="{{ route('dashboard') }}" class="primary">
                        ✨ Dashboard
                    </a>
                @else
                    <a href="{{ route('register') }}" class="primary">
                        🚀 Get Started
                    </a>
                    <a href="{{ route('login') }}" class="secondary">
                        🔐 Sign In
                    </a>
                @endauth
            </div>
        </div>

        <div class="dashboard-preview" aria-label="Dashboard preview mockup">
            <div class="banner">
                <span class="banner-text">📊 Analytics Overview · This week</span>
            </div>
            <div class="cards-grid">
                <div class="metric-card">
                    <h3>Total Revenue</h3>
                    <div class="value">$47,892</div>
                    <div class="trend">↑ +12.5%</div>
                </div>
                <div class="metric-card">
                    <h3>Active Users</h3>
                    <div class="value">3,201</div>
                    <div class="trend">↑ +8.2%</div>
                </div>
                <div class="metric-card">
                    <h3>Conversion</h3>
                    <div class="value">24.6%</div>
                    <div class="trend">↑ +3.1%</div>
                </div>
            </div>
            <div class="chart-area">
                <div class="chart-title">📈 Weekly engagement (last 7 days)</div>
                <div class="bar-chart">
                    <div class="bar-item"><div class="bar" style="height: 68px; background: #2563eb;"></div><span class="bar-label">Mon</span></div>
                    <div class="bar-item"><div class="bar" style="height: 52px; background: #3b82f6;"></div><span class="bar-label">Tue</span></div>
                    <div class="bar-item"><div class="bar" style="height: 84px; background: #2563eb;"></div><span class="bar-label">Wed</span></div>
                    <div class="bar-item"><div class="bar" style="height: 98px; background: #1e40af;"></div><span class="bar-label">Thu</span></div>
                    <div class="bar-item"><div class="bar" style="height: 74px; background: #3b82f6;"></div><span class="bar-label">Fri</span></div>
                    <div class="bar-item"><div class="bar" style="height: 110px; background: #2563eb;"></div><span class="bar-label">Sat</span></div>
                    <div class="bar-item"><div class="bar" style="height: 92px; background: #2563eb;"></div><span class="bar-label">Sun</span></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section (matching menu "Features") -->
    <section id="features" class="features-section">
        <span class="section-badge">Why choose us</span>
        <h2>Everything you need to succeed</h2>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">⚡</div>
                <h3>Blazing Fast</h3>
                <p>Optimized for performance with edge-ready architecture and instant page loads.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🔒</div>
                <h3>Enterprise Security</h3>
                <p>Bank-level encryption, CSRF protection, and proactive threat detection.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">📱</div>
                <h3>Responsive Design</h3>
                <p>Flawless experience on desktop, tablet, and mobile — accessible everywhere.</p>
            </div>
        </div>
    </section>

    <!-- Statistics Section (enhanced with anchor) -->
    <section id="stats-section" class="stats-section">
        <div class="stats-grid">
            <div class="stat-card">
                <h2>10K+</h2>
                <p>Active Users</p>
            </div>
            <div class="stat-card">
                <h2>99.9%</h2>
                <p>Uptime SLA</p>
            </div>
            <div class="stat-card">
                <h2>24/7</h2>
                <p>Priority Support</p>
            </div>
        </div>
    </section>
</main>

<footer class="footer">
    <div class="footer-inner">
        <div class="logo" style="font-size: 1.4rem;">{{ config('app.name', 'Laravel') }}</div>
        <div class="footer-links">
            <a href="#features">Features</a>
            <a href="#stats-section">Statistics</a>
            @auth
                <a href="{{ route('dashboard') }}">Dashboard</a>
            @else
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Register</a>
            @endauth
            <a href="#">Privacy</a>
            <a href="#">Terms</a>
        </div>
        <div class="copyright">
            &copy; {{ date('Y') }} {{ config('app.name', 'Laravel') }}. All rights reserved.
        </div>
    </div>
</footer>

</body>
</html>