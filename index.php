<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="MM Archive System - Internal Document Request System for the Office of the University Registrar">
    <meta name="author" content="MM Archive">

    <meta http-equiv="X-Content-Type-Options" content="nosniff">
    <meta http-equiv="X-Frame-Options" content="DENY">
    <meta http-equiv="X-XSS-Protection" content="1; mode=block">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <title>MM Archive System</title>
    <style>
        :root {
            --primary-color: #4f46e5;
            --primary-hover: #4338ca;
            --admin-primary: #8b5cf6;
            --admin-secondary: #7c3aed;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --info-color: #3b82f6;
            --danger-color: #ef4444;
            --text-primary: #1f2937;
            --text-secondary: #6b7280;
            --border-color: #e5e7eb;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
            --shadow-xl: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
            --border-radius: 0.75rem;
            --border-radius-lg: 1rem;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * { box-sizing: border-box; }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            color: var(--text-primary);
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            background-color: var(--gray-50);
        }

        /* ── NAVBAR ── */
        .navbar-landing {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            padding: 1rem 2rem;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
        }

        .navbar-landing.scrolled {
            background: rgba(255, 255, 255, 0.98);
            box-shadow: var(--shadow-md);
        }

        .navbar-brand-wrap {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
        }

        .navbar-logo-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--admin-primary), var(--admin-secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: var(--shadow-md);
        }

        .navbar-logo-circle img {
            width: 32px;
            height: 32px;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid rgba(255,255,255,0.4);
        }

        .navbar-brand-text {
            font-size: 1.25rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--admin-primary), var(--admin-secondary));
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -0.025em;
        }

        .btn-nav-login {
            background: linear-gradient(135deg, var(--admin-primary), var(--admin-secondary));
            color: white;
            border: none;
            border-radius: var(--border-radius);
            padding: 0.5rem 1.25rem;
            font-weight: 600;
            font-size: 0.875rem;
            text-decoration: none;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
        }

        .btn-nav-login:hover {
            color: white;
            transform: translateY(-1px);
            box-shadow: var(--shadow-md);
            background: linear-gradient(135deg, var(--admin-secondary), #6d28d9);
        }

        /* ── HERO ── */
        .hero-section {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
            padding-top: 5rem;
        }

        .bg-elements {
            position: absolute;
            inset: 0;
            pointer-events: none;
        }

        .bg-circle {
            position: absolute;
            border-radius: 50%;
            background: linear-gradient(45deg, rgba(255,255,255,0.1), rgba(255,255,255,0.05));
            animation: float 6s ease-in-out infinite;
        }

        .bg-circle-1 { width: 350px; height: 350px; top: 5%; left: -5%; animation-delay: 0s; }
        .bg-circle-2 { width: 250px; height: 250px; top: 50%; right: -3%; animation-delay: 2s; }
        .bg-circle-3 { width: 180px; height: 180px; bottom: 10%; left: 25%; animation-delay: 4s; }
        .bg-circle-4 { width: 120px; height: 120px; top: 20%; right: 20%; animation-delay: 1s; }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            25%  { transform: translateY(-20px) rotate(90deg); }
            50%  { transform: translateY(0px) rotate(180deg); }
            75%  { transform: translateY(-10px) rotate(270deg); }
        }

        @keyframes shimmer {
            0%   { background-position: -200% 0; }
            100% { background-position:  200% 0; }
        }

        @keyframes slideInUp {
            from { opacity: 0; transform: translateY(40px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to   { opacity: 1; }
        }

        .hero-content {
            position: relative;
            z-index: 1;
            color: white;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.25);
            border-radius: 50px;
            padding: 0.4rem 1rem;
            font-size: 0.8rem;
            font-weight: 600;
            color: rgba(255,255,255,0.95);
            margin-bottom: 1.5rem;
            animation: fadeIn 0.6s ease both;
        }

        .hero-badge i { font-size: 0.75rem; }

        .hero-title {
            font-size: clamp(2.25rem, 5vw, 4rem);
            font-weight: 800;
            line-height: 1.1;
            letter-spacing: -0.03em;
            margin-bottom: 1.5rem;
            animation: slideInUp 0.7s ease 0.1s both;
        }

        .hero-title span {
            background: linear-gradient(135deg, #fbbf24, #f59e0b);
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-description {
            font-size: 1.125rem;
            line-height: 1.7;
            color: rgba(255,255,255,0.85);
            margin-bottom: 2.5rem;
            max-width: 520px;
            animation: slideInUp 0.7s ease 0.2s both;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 3rem;
            animation: slideInUp 0.7s ease 0.3s both;
        }

        .btn-hero-primary {
            background: white;
            color: var(--admin-secondary);
            border: none;
            border-radius: var(--border-radius);
            padding: 0.875rem 2rem;
            font-weight: 700;
            font-size: 1rem;
            text-decoration: none;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: var(--shadow-lg);
        }

        .btn-hero-primary:hover {
            color: var(--admin-secondary);
            transform: translateY(-3px);
            box-shadow: 0 20px 30px -5px rgba(0,0,0,0.25);
        }

        .btn-hero-secondary {
            background: rgba(255,255,255,0.15);
            color: white;
            border: 2px solid rgba(255,255,255,0.4);
            border-radius: var(--border-radius);
            padding: 0.875rem 2rem;
            font-weight: 600;
            font-size: 1rem;
            text-decoration: none;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            backdrop-filter: blur(10px);
        }

        .btn-hero-secondary:hover {
            color: white;
            background: rgba(255,255,255,0.25);
            transform: translateY(-3px);
        }

        .hero-stats {
            display: flex;
            gap: 2.5rem;
            flex-wrap: wrap;
            animation: slideInUp 0.7s ease 0.4s both;
        }

        .hero-stat {
            text-align: center;
        }

        .hero-stat-number {
            font-size: 1.75rem;
            font-weight: 800;
            color: white;
            line-height: 1;
        }

        .hero-stat-label {
            font-size: 0.8rem;
            color: rgba(255,255,255,0.7);
            font-weight: 500;
            margin-top: 0.25rem;
        }

        .hero-stat-divider {
            width: 1px;
            background: rgba(255,255,255,0.2);
            align-self: stretch;
        }

        /* Hero visual card */
        .hero-visual {
            position: relative;
            z-index: 1;
            animation: slideInUp 0.8s ease 0.2s both;
        }

        .hero-card-preview {
            background: rgba(255,255,255,0.95);
            border-radius: var(--border-radius-lg);
            box-shadow: 0 40px 60px -15px rgba(0,0,0,0.3);
            overflow: hidden;
            backdrop-filter: blur(20px);
        }

        .hero-card-header {
            background: linear-gradient(135deg, var(--admin-primary), var(--admin-secondary));
            padding: 1.25rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .hero-card-header-dots {
            display: flex;
            gap: 0.4rem;
        }

        .dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: rgba(255,255,255,0.4);
        }

        .dot.red   { background: #ef4444; }
        .dot.yellow{ background: #f59e0b; }
        .dot.green { background: #10b981; }

        .hero-card-title {
            color: white;
            font-size: 0.875rem;
            font-weight: 600;
            flex: 1;
            text-align: center;
        }

        .hero-card-body { padding: 1.5rem; }

        .preview-stat-row {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 0.75rem;
            margin-bottom: 1rem;
        }

        .preview-stat {
            background: var(--gray-50);
            border-radius: 0.5rem;
            padding: 0.875rem;
            border-top: 3px solid var(--admin-primary);
        }

        .preview-stat.green { border-top-color: var(--success-color); }
        .preview-stat.yellow{ border-top-color: var(--warning-color); }
        .preview-stat.blue  { border-top-color: var(--info-color); }

        .preview-stat-num {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-primary);
        }

        .preview-stat-lbl {
            font-size: 0.7rem;
            color: var(--text-secondary);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .preview-table-row {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.6rem 0;
            border-bottom: 1px solid var(--gray-100);
            font-size: 0.8rem;
        }

        .preview-table-row:last-child { border-bottom: none; }

        .preview-avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--admin-primary), var(--admin-secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 0.65rem;
            font-weight: 700;
            flex-shrink: 0;
        }

        .preview-name { flex: 1; color: var(--text-primary); font-weight: 500; }
        .preview-doc  { color: var(--text-secondary); font-size: 0.75rem; }

        .preview-badge {
            padding: 0.2rem 0.5rem;
            border-radius: 0.25rem;
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .preview-badge.pending  { background: #dbeafe; color: #1e40af; }
        .preview-badge.scanned  { background: #fef3c7; color: #92400e; }
        .preview-badge.pulled   { background: #e0e7ff; color: #4338ca; }

        /* ── SECTION COMMONS ── */
        section { padding: 5rem 0; }

        .section-label {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: linear-gradient(135deg, rgba(139,92,246,0.1), rgba(124,58,237,0.05));
            border: 1px solid rgba(139,92,246,0.2);
            border-radius: 50px;
            padding: 0.35rem 1rem;
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--admin-primary);
            margin-bottom: 1rem;
        }

        .section-title {
            font-size: clamp(1.75rem, 3vw, 2.5rem);
            font-weight: 800;
            letter-spacing: -0.025em;
            color: var(--text-primary);
            margin-bottom: 1rem;
        }

        .section-title .gradient {
            background: linear-gradient(135deg, var(--admin-primary), var(--admin-secondary));
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .section-subtitle {
            font-size: 1.0625rem;
            color: var(--text-secondary);
            line-height: 1.7;
            max-width: 560px;
        }

        /* ── FEATURES ── */
        .features-section { background: white; }

        .feature-card {
            background: white;
            border: 1px solid var(--gray-200);
            border-radius: var(--border-radius-lg);
            padding: 2rem;
            height: 100%;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--admin-primary), var(--admin-secondary), var(--admin-primary));
            background-size: 200% 100%;
            animation: shimmer 2s linear infinite;
            opacity: 0;
            transition: var(--transition);
        }

        .feature-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-xl);
            border-color: rgba(139,92,246,0.2);
        }

        .feature-card:hover::before { opacity: 1; }

        .feature-icon {
            width: 56px;
            height: 56px;
            border-radius: var(--border-radius);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            margin-bottom: 1.25rem;
            box-shadow: var(--shadow-md);
        }

        .feature-icon.purple { background: linear-gradient(135deg, rgba(139,92,246,0.15), rgba(124,58,237,0.1)); color: var(--admin-primary); }
        .feature-icon.green  { background: linear-gradient(135deg, rgba(16,185,129,0.15), rgba(5,150,105,0.1));  color: var(--success-color); }
        .feature-icon.blue   { background: linear-gradient(135deg, rgba(59,130,246,0.15), rgba(37,99,235,0.1));  color: var(--info-color); }
        .feature-icon.yellow { background: linear-gradient(135deg, rgba(245,158,11,0.15), rgba(217,119,6,0.1));  color: var(--warning-color); }
        .feature-icon.red    { background: linear-gradient(135deg, rgba(239,68,68,0.15),  rgba(220,38,38,0.1));  color: var(--danger-color); }
        .feature-icon.indigo { background: linear-gradient(135deg, rgba(79,70,229,0.15),  rgba(67,56,202,0.1));  color: var(--primary-color); }

        .feature-title {
            font-size: 1.0625rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }

        .feature-desc {
            font-size: 0.9rem;
            color: var(--text-secondary);
            line-height: 1.65;
            margin: 0;
        }

        /* ── HOW IT WORKS ── */
        .how-section { background: var(--gray-50); }

        .step-card {
            text-align: center;
            padding: 2rem 1.5rem;
        }

        .step-number {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--admin-primary), var(--admin-secondary));
            color: white;
            font-size: 1.5rem;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.25rem;
            box-shadow: 0 8px 25px -5px rgba(139,92,246,0.5);
            position: relative;
        }

        .step-connector {
            position: absolute;
            top: 50%;
            left: calc(50% + 32px);
            width: calc(100% - 64px);
            height: 2px;
            background: linear-gradient(90deg, var(--admin-primary), transparent);
            transform: translateY(-50%);
        }

        .step-title {
            font-size: 1.0625rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }

        .step-desc {
            font-size: 0.875rem;
            color: var(--text-secondary);
            line-height: 1.65;
            margin: 0;
        }

        /* ── DOCUMENT TYPES ── */
        .documents-section { background: white; }

        .doc-type-card {
            background: var(--gray-50);
            border: 1px solid var(--gray-200);
            border-radius: var(--border-radius-lg);
            padding: 1.75rem;
            text-align: center;
            transition: var(--transition);
            height: 100%;
        }

        .doc-type-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-lg);
            border-color: rgba(139,92,246,0.25);
            background: white;
        }

        .doc-type-icon {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--admin-primary), var(--admin-secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.75rem;
            color: white;
            margin: 0 auto 1rem;
            box-shadow: 0 8px 20px -5px rgba(139,92,246,0.4);
        }

        .doc-type-title {
            font-size: 1rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 0.4rem;
        }

        .doc-type-desc {
            font-size: 0.85rem;
            color: var(--text-secondary);
            margin: 0;
        }

        /* ── WORKFLOW STATUS ── */
        .workflow-section { background: var(--gray-50); }

        .status-badge-demo {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.6rem 1.25rem;
            border-radius: var(--border-radius);
            font-weight: 700;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .status-badge-demo.pending  { background: linear-gradient(135deg, #dbeafe, #bfdbfe); color: #1e40af; }
        .status-badge-demo.pulled   { background: linear-gradient(135deg, #e0e7ff, #c7d2fe); color: #4338ca; }
        .status-badge-demo.filed    { background: linear-gradient(135deg, #d1fae5, #a7f3d0); color: #065f46; }
        .status-badge-demo.scanned  { background: linear-gradient(135deg, #fef3c7, #fde68a); color: #92400e; }

        .workflow-card {
            background: white;
            border-radius: var(--border-radius-lg);
            padding: 1.75rem;
            height: 100%;
            border: 1px solid var(--gray-200);
            transition: var(--transition);
        }

        .workflow-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-lg);
        }

        .workflow-arrow {
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--admin-primary);
            font-size: 1.5rem;
            padding: 1rem 0;
        }

        /* ── CTA ── */
        .cta-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            position: relative;
            overflow: hidden;
        }

        .cta-section .bg-elements { z-index: 0; }

        .cta-content {
            position: relative;
            z-index: 1;
            text-align: center;
            color: white;
        }

        .cta-title {
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 800;
            letter-spacing: -0.025em;
            margin-bottom: 1rem;
        }

        .cta-subtitle {
            font-size: 1.0625rem;
            color: rgba(255,255,255,0.85);
            margin-bottom: 2.5rem;
            line-height: 1.7;
        }

        /* ── FOOTER ── */
        .site-footer {
            background: #1f2937;
            color: rgba(255,255,255,0.7);
            padding: 3rem 0 1.5rem;
        }

        .footer-logo-text {
            font-size: 1.25rem;
            font-weight: 700;
            color: white;
            margin-bottom: 0.5rem;
        }

        .footer-tagline {
            font-size: 0.875rem;
            color: rgba(255,255,255,0.5);
        }

        .footer-divider {
            border-color: rgba(255,255,255,0.1);
            margin: 2rem 0 1.5rem;
        }

        .footer-copy {
            font-size: 0.8rem;
            color: rgba(255,255,255,0.45);
            text-align: center;
        }

        /* ── RESPONSIVE ── */
        @media (max-width: 992px) {
            section { padding: 3.5rem 0; }
            .hero-section { padding-top: 5rem; min-height: auto; padding-bottom: 3rem; }
            .hero-visual { margin-top: 3rem; }
            .step-connector { display: none; }
        }

        @media (max-width: 768px) {
            .navbar-landing { padding: 0.875rem 1.25rem; }
            .hero-stats { gap: 1.5rem; }
            .hero-stat-divider { display: none; }
            section { padding: 3rem 0; }
        }

        @media (max-width: 576px) {
            .hero-actions { flex-direction: column; }
            .btn-hero-primary, .btn-hero-secondary { justify-content: center; }
            .bg-circle-1, .bg-circle-2, .bg-circle-3, .bg-circle-4 { display: none; }
        }

        @media (prefers-reduced-motion: reduce) {
            * {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>
<body>

<!-- ── NAVBAR ── -->
<nav class="navbar-landing" id="mainNav">
    <div class="container d-flex align-items-center justify-content-between">
        <a href="#" class="navbar-brand-wrap">
            <div class="navbar-logo-circle">
                <img src="resource/img/ceu_logo.jpg" alt="CEU Logo">
            </div>
            <span class="navbar-brand-text">MM Archive</span>
        </a>
        <div class="d-flex align-items-center gap-3">
            <a href="#features" class="d-none d-md-inline text-decoration-none" style="color:var(--text-secondary);font-size:.875rem;font-weight:500;">Features</a>
            <a href="#how-it-works" class="d-none d-md-inline text-decoration-none" style="color:var(--text-secondary);font-size:.875rem;font-weight:500;">How It Works</a>
            <a href="#documents" class="d-none d-md-inline text-decoration-none" style="color:var(--text-secondary);font-size:.875rem;font-weight:500;">Documents</a>
            <a href="login.php" class="btn-nav-login">
                <i class="fas fa-sign-in-alt"></i> Sign In
            </a>
        </div>
    </div>
</nav>

<!-- ── HERO ── -->
<section class="hero-section">
    <div class="bg-elements">
        <div class="bg-circle bg-circle-1"></div>
        <div class="bg-circle bg-circle-2"></div>
        <div class="bg-circle bg-circle-3"></div>
        <div class="bg-circle bg-circle-4"></div>
    </div>

    <div class="container">
        <div class="row align-items-center gy-5">
            <div class="col-lg-6 hero-content">
                <div class="hero-badge">
                    <i class="fas fa-building"></i>
                    Office of the University Registrar — Internal System
                </div>
                <h1 class="hero-title">
                    Internal Records Request,<br><span>Streamlined.</span>
                </h1>
                <p class="hero-description">
                    MM Archive is the internal document request platform for the Office of the University Registrar. Staff submit requests for physical records, and the Records Department handles pulling, scanning, and filing — all tracked in one place.
                </p>
                <div class="hero-actions">
                    <a href="login.php" class="btn-hero-primary">
                        <i class="fas fa-sign-in-alt"></i> Get Started
                    </a>
                    <a href="#how-it-works" class="btn-hero-secondary">
                        <i class="fas fa-play-circle"></i> See How It Works
                    </a>
                </div>
                <div class="hero-stats">
                    <div class="hero-stat">
                        <div class="hero-stat-number">4</div>
                        <div class="hero-stat-label">Document Types</div>
                    </div>
                    <div class="hero-stat-divider"></div>
                    <div class="hero-stat">
                        <div class="hero-stat-number">2</div>
                        <div class="hero-stat-label">User Roles</div>
                    </div>
                    <div class="hero-stat-divider"></div>
                    <div class="hero-stat">
                        <div class="hero-stat-number">4</div>
                        <div class="hero-stat-label">Workflow Stages</div>
                    </div>
                    <div class="hero-stat-divider"></div>
                    <div class="hero-stat">
                        <div class="hero-stat-number">30s</div>
                        <div class="hero-stat-label">Auto Refresh</div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 hero-visual">
                <div class="hero-card-preview">
                    <div class="hero-card-header">
                        <div class="hero-card-header-dots">
                            <div class="dot red"></div>
                            <div class="dot yellow"></div>
                            <div class="dot green"></div>
                        </div>
                        <div class="hero-card-title">
                            <i class="fas fa-archive me-2"></i>MM Archive — Records Department View
                        </div>
                    </div>
                    <div class="hero-card-body">
                        <div class="preview-stat-row">
                            <div class="preview-stat">
                                <div class="preview-stat-num">24</div>
                                <div class="preview-stat-lbl">Total Requests</div>
                            </div>
                            <div class="preview-stat green">
                                <div class="preview-stat-num">9</div>
                                <div class="preview-stat-lbl">Processed Today</div>
                            </div>
                            <div class="preview-stat yellow">
                                <div class="preview-stat-num">15</div>
                                <div class="preview-stat-lbl">Pending</div>
                            </div>
                            <div class="preview-stat blue">
                                <div class="preview-stat-num">●</div>
                                <div class="preview-stat-lbl">System Online</div>
                            </div>
                        </div>
                        <div>
                            <div class="preview-table-row">
                                <div class="preview-avatar">SRA</div>
                                <div>
                                    <div class="preview-name">Req: J. Dela Cruz</div>
                                    <div class="preview-doc">Transcript of Records</div>
                                </div>
                                <span class="preview-badge pending">Pending</span>
                            </div>
                            <div class="preview-table-row">
                                <div class="preview-avatar">SRA</div>
                                <div>
                                    <div class="preview-name">Req: M. Santos</div>
                                    <div class="preview-doc">Diploma</div>
                                </div>
                                <span class="preview-badge pulled">Pulled</span>
                            </div>
                            <div class="preview-table-row">
                                <div class="preview-avatar">SRA</div>
                                <div>
                                    <div class="preview-name">Req: A. Reyes</div>
                                    <div class="preview-doc">Certificate</div>
                                </div>
                                <span class="preview-badge scanned">Scanned</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ── FEATURES ── -->
<section class="features-section" id="features">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-label mx-auto">
                <i class="fas fa-star"></i> Key Features
            </div>
            <h2 class="section-title">Built for the Registrar's Office, <span class="gradient">Inside and Out</span></h2>
            <p class="section-subtitle mx-auto">
                Every feature is designed around the daily workflow of Student Records Assistants and Records Department personnel.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon purple">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <h3 class="feature-title">Internal Document Requests</h3>
                    <p class="feature-desc">Student Records Assistants log requests for physical records on behalf of students. The Records Department receives and acts on them immediately.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon green">
                        <i class="fas fa-sync-alt"></i>
                    </div>
                    <h3 class="feature-title">Live Status Updates</h3>
                    <p class="feature-desc">Dashboards auto-refresh every 30 seconds. Both the requester and the Records Department always see the current state of every request.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon blue">
                        <i class="fas fa-users-cog"></i>
                    </div>
                    <h3 class="feature-title">Two-Role Staff System</h3>
                    <p class="feature-desc">Student Records Assistants submit and monitor requests. Records Department personnel manage the physical pulling, scanning, and filing workflow.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon yellow">
                        <i class="fas fa-tasks"></i>
                    </div>
                    <h3 class="feature-title">Records Workflow Controls</h3>
                    <p class="feature-desc">Records staff can mark documents as Pulled, Filed, or Scanned with a single click — keeping the physical archive accurately tracked at all times.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon indigo">
                        <i class="fas fa-search"></i>
                    </div>
                    <h3 class="feature-title">Smart Search & Filter</h3>
                    <p class="feature-desc">Powered by DataTables — instantly search, sort, and paginate through all requests without any page reloads.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon red">
                        <i class="fas fa-lock"></i>
                    </div>
                    <h3 class="feature-title">Staff-Only Access</h3>
                    <p class="feature-desc">Access is restricted to authorized Registrar Office personnel only. Session-based login with rate limiting and security headers keeps the system protected.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ── HOW IT WORKS ── -->
<section class="how-section" id="how-it-works">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-label mx-auto">
                <i class="fas fa-map-signs"></i> How It Works
            </div>
            <h2 class="section-title">From Request to Delivery in <span class="gradient">4 Simple Steps</span></h2>
            <p class="section-subtitle mx-auto">
                The entire internal records workflow runs through MM Archive — clear, traceable, and paperless.
            </p>
        </div>

        <div class="row g-4 justify-content-center">
            <div class="col-sm-6 col-lg-3">
                <div class="step-card">
                    <div class="step-number">1</div>
                    <h4 class="step-title">Staff Logs a Request</h4>
                    <p class="step-desc">A Student Records Assistant logs into MM Archive and submits a request for a specific student's record, specifying the document type and student details.</p>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="step-card">
                    <div class="step-number">2</div>
                    <h4 class="step-title">Records Staff Pulls the Document</h4>
                    <p class="step-desc">The assigned Records Department personnel retrieves the physical document from the archive and marks it as <strong>Pulled</strong> in the system.</p>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="step-card">
                    <div class="step-number">3</div>
                    <h4 class="step-title">Document Handed & Scanned</h4>
                    <p class="step-desc">The pulled document is given to the requesting Student Records Assistant. Records staff marks it as <strong>Scanned</strong> once digitized.</p>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="step-card">
                    <div class="step-number">4</div>
                    <h4 class="step-title">Returned & Filed</h4>
                    <p class="step-desc">The original document is returned to the archive. Records staff marks it as <strong>Filed</strong>, closing out the request.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ── DOCUMENT TYPES ── -->
<section class="documents-section" id="documents">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-label mx-auto">
                <i class="fas fa-folder-open"></i> Supported Documents
            </div>
            <h2 class="section-title">Physical Records Handled <span class="gradient">by the Department</span></h2>
            <p class="section-subtitle mx-auto">
                MM Archive covers all major record types stored in the Registrar's archive that staff may need to request and pull.
            </p>
        </div>

        <div class="row g-4 justify-content-center">
            <div class="col-sm-6 col-lg-3">
                <div class="doc-type-card">
                    <div class="doc-type-icon">
                        <i class="fas fa-scroll"></i>
                    </div>
                    <h4 class="doc-type-title">Transcript of Records</h4>
                    <p class="doc-type-desc">Physical TOR folders stored in the archive, requested for scanning or processing by Registrar staff.</p>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="doc-type-card">
                    <div class="doc-type-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h4 class="doc-type-title">Diploma</h4>
                    <p class="doc-type-desc">Archived diploma records that need to be pulled out and handed to the requesting Student Records Assistant.</p>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="doc-type-card">
                    <div class="doc-type-icon">
                        <i class="fas fa-award"></i>
                    </div>
                    <h4 class="doc-type-title">Certificate</h4>
                    <p class="doc-type-desc">Various certifications kept in the physical archive that staff may need to retrieve, scan, or process.</p>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="doc-type-card">
                    <div class="doc-type-icon">
                        <i class="fas fa-file-invoice"></i>
                    </div>
                    <h4 class="doc-type-title">Other Documents</h4>
                    <p class="doc-type-desc">Any other physical record in the Registrar's archive that a staff member may need to request and have pulled out.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ── WORKFLOW STATUSES ── -->
<section class="workflow-section">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-label mx-auto">
                <i class="fas fa-exchange-alt"></i> Request Statuses
            </div>
            <h2 class="section-title">Every Request, <span class="gradient">Fully Traceable</span></h2>
            <p class="section-subtitle mx-auto">
                Each request moves through clearly defined stages so both the requesting staff and the Records Department always know exactly where a document stands.
            </p>
        </div>

        <div class="row g-3 align-items-center justify-content-center">
            <div class="col-sm-6 col-lg-2">
                <div class="workflow-card text-center">
                    <div class="mb-2"><span class="status-badge-demo pending"><i class="fas fa-hourglass-half"></i> Pending</span></div>
                    <p class="mt-2 mb-0" style="font-size:.825rem;color:var(--text-secondary);">Request submitted by staff, awaiting Records Department action.</p>
                </div>
            </div>
            <div class="col-auto d-none d-lg-block">
                <div class="workflow-arrow"><i class="fas fa-arrow-right"></i></div>
            </div>
            <div class="col-sm-6 col-lg-2">
                <div class="workflow-card text-center">
                    <div class="mb-2"><span class="status-badge-demo pulled"><i class="fas fa-hand-paper"></i> Pulled</span></div>
                    <p class="mt-2 mb-0" style="font-size:.825rem;color:var(--text-secondary);">Physical record pulled from archive by Records Department personnel.</p>
                </div>
            </div>
            <div class="col-auto d-none d-lg-block">
                <div class="workflow-arrow"><i class="fas fa-arrow-right"></i></div>
            </div>
            <div class="col-sm-6 col-lg-2">
                <div class="workflow-card text-center">
                    <div class="mb-2"><span class="status-badge-demo scanned"><i class="fas fa-scanner"></i> Scanned</span></div>
                    <p class="mt-2 mb-0" style="font-size:.825rem;color:var(--text-secondary);">Document handed to the Student Records Assistant and digitized.</p>
                </div>
            </div>
            <div class="col-auto d-none d-lg-block">
                <div class="workflow-arrow"><i class="fas fa-arrow-right"></i></div>
            </div>
            <div class="col-sm-6 col-lg-2">
                <div class="workflow-card text-center">
                    <div class="mb-2"><span class="status-badge-demo filed"><i class="fas fa-archive"></i> Filed</span></div>
                    <p class="mt-2 mb-0" style="font-size:.825rem;color:var(--text-secondary);">Original document returned to the archive by Records staff. Request closed.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ── CTA ── -->
<section class="cta-section">
    <div class="bg-elements">
        <div class="bg-circle bg-circle-1"></div>
        <div class="bg-circle bg-circle-2"></div>
        <div class="bg-circle bg-circle-3"></div>
    </div>
    <div class="container py-3">
        <div class="cta-content">
            <h2 class="cta-title">Authorized Personnel Only</h2>
            <p class="cta-subtitle">MM Archive is exclusively for staff of the Office of the University Registrar. Sign in with your provided credentials to access the system.</p>
            <a href="login.php" class="btn-hero-primary" style="display:inline-flex;">
                <i class="fas fa-sign-in-alt"></i> Sign In Now
            </a>
        </div>
    </div>
</section>

<!-- ── FOOTER ── -->
<footer class="site-footer">
    <div class="container">
        <div class="row align-items-start g-4">
            <div class="col-md-5">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <div class="navbar-logo-circle">
                        <img src="resource/img/ceu_logo.jpg" alt="CEU Logo">
                    </div>
                    <span class="footer-logo-text">MM Archive System</span>
                </div>
                <p class="footer-tagline">An internal document request and archive management system for the Office of the University Registrar — for authorized staff use only.</p>
            </div>
            <div class="col-md-3 offset-md-1">
                <p style="font-size:.8rem;font-weight:600;color:rgba(255,255,255,.6);text-transform:uppercase;letter-spacing:.05em;margin-bottom:.75rem;">Quick Links</p>
                <ul class="list-unstyled" style="font-size:.875rem;">
                    <li class="mb-1"><a href="#features" class="text-decoration-none" style="color:rgba(255,255,255,.55);">Features</a></li>
                    <li class="mb-1"><a href="#how-it-works" class="text-decoration-none" style="color:rgba(255,255,255,.55);">How It Works</a></li>
                    <li class="mb-1"><a href="#documents" class="text-decoration-none" style="color:rgba(255,255,255,.55);">Documents</a></li>
                    <li class="mb-1"><a href="login.php" class="text-decoration-none" style="color:rgba(255,255,255,.55);">Sign In</a></li>
                </ul>
            </div>
            <div class="col-md-3">
                <p style="font-size:.8rem;font-weight:600;color:rgba(255,255,255,.6);text-transform:uppercase;letter-spacing:.05em;margin-bottom:.75rem;">Document Types</p>
                <ul class="list-unstyled" style="font-size:.875rem;">
                    <li class="mb-1" style="color:rgba(255,255,255,.55);"><i class="fas fa-scroll me-2" style="width:16px;"></i>Transcript of Records</li>
                    <li class="mb-1" style="color:rgba(255,255,255,.55);"><i class="fas fa-graduation-cap me-2" style="width:16px;"></i>Diploma</li>
                    <li class="mb-1" style="color:rgba(255,255,255,.55);"><i class="fas fa-award me-2" style="width:16px;"></i>Certificate</li>
                    <li class="mb-1" style="color:rgba(255,255,255,.55);"><i class="fas fa-file-invoice me-2" style="width:16px;"></i>Other Documents</li>
                </ul>
            </div>
        </div>
        <hr class="footer-divider">
        <p class="footer-copy">&copy; <?php echo date('Y'); ?> MM Archive System. All rights reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Navbar scroll effect
    const nav = document.getElementById('mainNav');
    window.addEventListener('scroll', () => {
        nav.classList.toggle('scrolled', window.scrollY > 30);
    });

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    // Intersection Observer for scroll animations
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.animation = 'slideInUp 0.6s cubic-bezier(0.4,0,0.2,1) both';
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.feature-card, .step-card, .doc-type-card, .workflow-card').forEach(el => {
        el.style.opacity = '0';
        observer.observe(el);
    });
</script>
</body>
</html>
