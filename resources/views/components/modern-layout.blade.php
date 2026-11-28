<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'GoPub') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Icons (served locally so the UI never depends on a third-party CDN) -->
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.min.css') }}">

    <style>
        /* ============================================================
           GoPub design system
           ============================================================ */
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --primary-soft: #eff6ff;
            --accent: #0ea5e9;
            --success: #059669;
            --danger: #dc2626;
            --warning: #d97706;
            --info: #0284c7;
            --ink: #0f172a;
            --muted: #64748b;
            --subtle: #94a3b8;
            --bg: #f6f8fc;
            --surface: #ffffff;
            --border: #e5eaf2;
            --border-strong: #d5deeb;
            --radius-sm: 9px;
            --radius: 14px;
            --radius-lg: 20px;
            --shadow-sm: 0 1px 2px rgba(15, 23, 42, .04), 0 8px 24px -14px rgba(15, 23, 42, .10);
            --shadow-md: 0 4px 10px rgba(15, 23, 42, .05), 0 18px 40px -18px rgba(15, 23, 42, .18);
            --shadow-lg: 0 24px 60px -24px rgba(15, 23, 42, .30);
            --header-height: 68px;
        }

        *, *::before, *::after { box-sizing: border-box; }
        html { scroll-behavior: smooth; }

        body {
            margin: 0;
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            font-size: 15px;
            line-height: 1.6;
            color: var(--ink);
            background-color: var(--bg);
            background-image:
                radial-gradient(900px 420px at 8% -8%, rgba(99, 102, 241, .10), transparent 60%),
                radial-gradient(700px 380px at 100% 0%, rgba(14, 165, 233, .09), transparent 55%);
            background-attachment: fixed;
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3, h4, h5, h6 { margin-top: 0; letter-spacing: -.02em; }
        p { margin-top: 0; }
        img { max-width: 100%; display: block; }

        a { color: var(--primary); text-decoration: none; transition: color .18s ease; }
        a:hover { color: var(--primary-dark); }

        .container {
            width: 100%;
            max-width: 1180px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* ---------- Header ---------- */
        .site-header {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: rgba(255, 255, 255, .88);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(226, 232, 240, .85);
        }

        .header-inner {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            height: var(--header-height);
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: var(--ink);
            font-size: 1.28rem;
            font-weight: 800;
            letter-spacing: -.04em;
            white-space: nowrap;
        }
        .brand:hover { color: var(--ink); }
        .brand-mark {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            display: grid;
            place-items: center;
            color: #fff;
            font-size: .95rem;
            background: linear-gradient(135deg, var(--primary), #7c3aed);
            box-shadow: 0 8px 18px -6px rgba(37, 99, 235, .55);
        }
        .brand-text span { color: var(--primary); }

        .site-nav { display: flex; align-items: center; }

        .nav-list {
            display: flex;
            align-items: center;
            gap: 4px;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .nav-item { position: relative; }

        .nav-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 12px;
            border-radius: var(--radius-sm);
            color: var(--muted);
            font-size: .9rem;
            font-weight: 500;
            line-height: 1.2;
            transition: color .18s ease, background .18s ease;
        }
        .nav-link i { font-size: .82rem; opacity: .8; }
        .nav-link:hover { color: var(--primary); background: var(--primary-soft); }
        .nav-link.active { color: var(--primary); background: #e0e7ff; font-weight: 600; }

        .nav-toggle {
            display: none;
            width: 40px;
            height: 40px;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: #fff;
            color: var(--ink);
            font-size: 1.05rem;
            cursor: pointer;
        }

        /* Dropdown */
        .dropdown { position: relative; }
        .dropdown-toggle { cursor: pointer; }
        .dropdown-toggle::after {
            content: '';
            display: inline-block;
            margin-left: 4px;
            border-top: .3em solid currentColor;
            border-right: .3em solid transparent;
            border-left: .3em solid transparent;
            opacity: .6;
        }
        .dropdown-menu {
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            z-index: 1001;
            display: none;
            min-width: 190px;
            padding: 6px;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 12px;
            box-shadow: var(--shadow-md);
        }
        .dropdown-menu.show { display: block; }
        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 9px;
            width: 100%;
            padding: 9px 11px;
            border: 0;
            border-radius: 8px;
            background: transparent;
            color: #334155;
            font: inherit;
            font-size: .88rem;
            text-align: left;
            cursor: pointer;
        }
        .dropdown-item:hover { background: var(--primary-soft); color: var(--primary); }
        .dropdown-item i { width: 16px; text-align: center; color: var(--subtle); }
        .dropdown-item:hover i { color: var(--primary); }
        .dropdown-divider { height: 1px; margin: 6px 4px; background: var(--border); }

        /* ---------- Main layout ---------- */
        .main {
            padding: 34px 0 64px;
            min-height: calc(100vh - var(--header-height) - 220px);
        }

        .page-head { margin-bottom: 26px; }
        .page-title {
            margin: 0 0 4px;
            font-size: 1.9rem;
            font-weight: 800;
            letter-spacing: -.035em;
            color: var(--ink);
        }
        .page-subtitle { margin: 0; color: var(--muted); font-size: .95rem; }

        /* ---------- Cards ---------- */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow-sm);
            margin-bottom: 24px;
            overflow: hidden;
        }
        .card.h-100 { height: 100%; }
        .card-overflow { overflow: visible; }
        .card-hover { transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease; }
        .card-hover:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-md);
            border-color: #c7d7fe;
        }
        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 18px 24px;
            background: #fff;
            border-bottom: 1px solid var(--border);
        }
        .card-title { margin: 0; font-size: 1.05rem; font-weight: 700; letter-spacing: -.02em; }
        .card-body { padding: 24px; }
        .card-footer { padding: 16px 24px; background: #fbfcfe; border-top: 1px solid var(--border); }

        /* ---------- Buttons ---------- */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 10px 16px;
            border: 1px solid transparent;
            border-radius: 10px;
            background: transparent;
            color: var(--ink);
            font: inherit;
            font-size: .9rem;
            font-weight: 600;
            line-height: 1.2;
            text-align: center;
            text-decoration: none;
            white-space: nowrap;
            cursor: pointer;
            transition: transform .15s ease, box-shadow .15s ease, background .15s ease, border-color .15s ease, color .15s ease;
        }
        .btn i { font-size: .9em; }
        .btn:hover { transform: translateY(-1px); }
        .btn:active { transform: translateY(0); }
        .btn:focus-visible { outline: 3px solid rgba(37, 99, 235, .25); outline-offset: 2px; }

        .btn-sm { padding: 7px 11px; font-size: .8rem; border-radius: 8px; }
        .btn-lg { padding: 13px 22px; font-size: 1rem; border-radius: 12px; }
        .btn-block { width: 100%; }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: #fff;
            box-shadow: 0 8px 18px -8px rgba(37, 99, 235, .55);
        }
        .btn-primary:hover { color: #fff; box-shadow: 0 12px 24px -10px rgba(37, 99, 235, .65); }

        .btn-secondary { background: #475569; color: #fff; }
        .btn-secondary:hover { background: #334155; color: #fff; }

        .btn-success {
            background: linear-gradient(135deg, #10b981, var(--success));
            color: #fff;
            box-shadow: 0 8px 18px -8px rgba(5, 150, 105, .5);
        }
        .btn-success:hover { color: #fff; }

        .btn-danger {
            background: linear-gradient(135deg, #ef4444, var(--danger));
            color: #fff;
            box-shadow: 0 8px 18px -8px rgba(220, 38, 38, .45);
        }
        .btn-danger:hover { color: #fff; }

        .btn-light { background: #fff; color: var(--primary); border-color: #dbeafe; }
        .btn-light:hover { background: #eff6ff; color: var(--primary-dark); }

        .btn-outline-primary { background: #fff; color: var(--primary); border-color: #bfdbfe; }
        .btn-outline-primary:hover { background: var(--primary-soft); color: var(--primary-dark); border-color: #93c5fd; }

        .btn-outline-secondary { background: #fff; color: #475569; border-color: var(--border-strong); }
        .btn-outline-secondary:hover { background: #f8fafc; color: var(--ink); }

        .btn-outline-danger { background: #fff; color: var(--danger); border-color: #fecaca; }
        .btn-outline-danger:hover { background: #fef2f2; color: #b91c1c; }

        .btn-outline-light { background: transparent; color: #fff; border-color: rgba(255, 255, 255, .55); }
        .btn-outline-light:hover { background: rgba(255, 255, 255, .14); color: #fff; }

        .icon-btn {
            width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: #fff;
            color: var(--muted);
            font-size: .8rem;
            transition: all .15s ease;
        }
        .icon-btn:hover { color: var(--primary); border-color: #bfdbfe; background: var(--primary-soft); }
        .icon-btn--danger:hover { color: var(--danger); border-color: #fecaca; background: #fef2f2; }

        /* ---------- Badges ---------- */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 9px;
            border-radius: 999px;
            font-size: .7rem;
            font-weight: 700;
            letter-spacing: .02em;
            line-height: 1.2;
            white-space: nowrap;
        }
        .badge-primary { background: #e0e7ff; color: #3730a3; }
        .badge-secondary { background: #e2e8f0; color: #475569; }
        .badge-success { background: #d1fae5; color: #047857; }
        .badge-danger { background: #fee2e2; color: #b91c1c; }
        .badge-warning { background: #fef3c7; color: #92400e; }
        .badge-info { background: #e0f2fe; color: #0369a1; }

        /* ---------- Forms ---------- */
        .form-group { margin-bottom: 18px; }
        .form-label {
            display: block;
            margin-bottom: 7px;
            color: #334155;
            font-size: .8rem;
            font-weight: 600;
            letter-spacing: .01em;
        }
        .form-control {
            display: block;
            width: 100%;
            min-height: 44px;
            padding: 10px 13px;
            border: 1px solid var(--border-strong);
            border-radius: 10px;
            background: #fff;
            color: var(--ink);
            font: inherit;
            font-size: .92rem;
            line-height: 1.4;
            transition: border-color .15s ease, box-shadow .15s ease;
        }
        textarea.form-control { min-height: 120px; resize: vertical; }
        select.form-control {
            appearance: none;
            -webkit-appearance: none;
            padding-right: 38px;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath fill='%2364748b' d='M1.41 0 6 4.59 10.59 0 12 1.41 6 7.41 0 1.41z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 13px center;
        }
        .form-control::placeholder { color: var(--subtle); }
        .form-control:focus {
            outline: 0;
            border-color: #93c5fd;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, .12);
        }
        .form-control:disabled { background: #f8fafc; color: var(--muted); }
        .form-text { margin-top: 6px; color: var(--muted); font-size: .8rem; }
        .form-check { display: flex; align-items: center; gap: 9px; }
        .form-check-input { width: 16px; height: 16px; margin: 0; accent-color: var(--primary); }
        .form-check-label { margin: 0; color: #475569; font-size: .88rem; }

        .input-icon { position: relative; }
        .input-icon > i {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--subtle);
            font-size: .85rem;
            pointer-events: none;
        }
        .input-icon .form-control { padding-left: 38px; }

        .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; }
        .form-grid--wide { grid-template-columns: 2fr 1fr; }
        .form-grid .form-group { margin-bottom: 0; }
        .form-group--full { grid-column: 1 / -1; }
        .form-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid var(--border);
        }

        /* ---------- Alerts ---------- */
        .alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 13px 16px;
            margin-bottom: 18px;
            border: 1px solid transparent;
            border-radius: 12px;
            font-size: .88rem;
        }
        .alert i { margin-top: 2px; }
        .alert-success { color: #047857; background: #ecfdf5; border-color: #a7f3d0; }
        .alert-danger { color: #b91c1c; background: #fef2f2; border-color: #fecaca; }
        .alert-info { color: #0369a1; background: #f0f9ff; border-color: #bae6fd; }
        .alert-warning { color: #92400e; background: #fffbeb; border-color: #fde68a; }

        /* ---------- Tables ---------- */
        .table-responsive { width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch; }
        .table {
            width: 100%;
            margin: 0;
            border-collapse: collapse;
            color: var(--ink);
            font-size: .88rem;
        }
        .table th, .table td { padding: 13px 16px; border-bottom: 1px solid #eef2f7; vertical-align: middle; }
        .table thead th {
            background: #f8fafc;
            border-bottom: 1px solid var(--border);
            color: var(--muted);
            font-size: .7rem;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
            white-space: nowrap;
        }
        .table tbody tr { transition: background .15s ease; }
        .table tbody tr:hover { background: #f8fbff; }
        .table tbody tr:last-child td { border-bottom: 0; }
        .table-borderless th, .table-borderless td { border: 0; }
        .table-actions { display: flex; align-items: center; justify-content: center; gap: 6px; }
        .action-buttons { display: flex; align-items: center; justify-content: center; gap: 6px; }
        .action-btn { width: 34px; height: 34px; padding: 0; }

        /* ---------- Filters ---------- */
        .filter-card { padding: 20px 24px; }
        .filter-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 16px;
        }
        .filter-head h2, .filter-head h3, .filter-head h5 { margin: 0; font-size: 1rem; font-weight: 700; }
        .filter-head p { margin: 2px 0 0; color: var(--muted); font-size: .82rem; }
        .filter-grid { display: flex; flex-wrap: wrap; align-items: flex-end; gap: 12px; }
        .filter-item { flex: 1 1 160px; min-width: 0; }
        .filter-item--grow { flex: 2 1 260px; }
        .filter-item--xs { flex: 0 0 120px; }
        .filter-actions { flex: 0 0 auto; }
        .filter-actions .btn { height: 44px; }
        .search-field { position: relative; }
        .search-field > i {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--subtle);
            font-size: .85rem;
            pointer-events: none;
        }
        .search-field .form-control { padding-left: 38px; }

        /* ---------- Stat cards ---------- */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 26px;
        }
        .stat-card {
            position: relative;
            overflow: hidden;
            padding: 20px;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow-sm);
        }
        .stat-card::after {
            content: '';
            position: absolute;
            right: -34px;
            bottom: -52px;
            width: 130px;
            height: 130px;
            border-radius: 50%;
            background: var(--stat-soft, #eff6ff);
            opacity: .7;
        }
        .stat-top { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 10px; }
        .stat-label { color: var(--muted); font-size: .72rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; }
        .stat-icon {
            width: 40px;
            height: 40px;
            display: grid;
            place-items: center;
            border-radius: 11px;
            background: var(--stat-soft, #eff6ff);
            color: var(--stat-color, var(--primary));
            font-size: 1rem;
        }
        .stat-value { position: relative; z-index: 1; color: var(--ink); font-size: 1.8rem; font-weight: 800; letter-spacing: -.04em; line-height: 1.1; }
        .stat-card--blue { --stat-color: #2563eb; --stat-soft: #dbeafe; }
        .stat-card--green { --stat-color: #059669; --stat-soft: #d1fae5; }
        .stat-card--amber { --stat-color: #d97706; --stat-soft: #fef3c7; }
        .stat-card--violet { --stat-color: #7c3aed; --stat-soft: #ede9fe; }

        /* ---------- Hero ---------- */
        .hero {
            position: relative;
            overflow: hidden;
            margin-bottom: 40px;
            padding: 48px;
            border-radius: 24px;
            background: linear-gradient(135deg, #172554 0%, #1d4ed8 55%, #0284c7 100%);
            color: #fff;
            box-shadow: 0 28px 70px -30px rgba(37, 99, 235, .55);
        }
        .hero::before {
            content: '';
            position: absolute;
            top: -120px;
            right: -80px;
            width: 360px;
            height: 360px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .08);
        }
        .hero::after {
            content: '';
            position: absolute;
            bottom: -160px;
            left: -60px;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .06);
        }
        .hero-grid {
            position: relative;
            z-index: 1;
            display: grid;
            grid-template-columns: 1.1fr .9fr;
            gap: 44px;
            align-items: center;
        }
        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 6px 12px;
            border: 1px solid rgba(255, 255, 255, .2);
            border-radius: 999px;
            background: rgba(255, 255, 255, .12);
            color: #e0f2fe;
            font-size: .75rem;
            font-weight: 600;
            letter-spacing: .04em;
            text-transform: uppercase;
        }
        .hero-title {
            margin: 16px 0;
            color: #fff;
            font-size: clamp(2rem, 4vw, 2.9rem);
            font-weight: 800;
            letter-spacing: -.045em;
            line-height: 1.08;
        }
        .hero-text { max-width: 560px; margin-bottom: 0; color: rgba(255, 255, 255, .82); font-size: 1.02rem; }
        .hero-actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 26px; }
        .hero-visual { position: relative; }
        .hero-visual img {
            width: 100%;
            height: 320px;
            object-fit: cover;
            border-radius: 18px;
            border: 1px solid rgba(255, 255, 255, .22);
            box-shadow: 0 24px 50px -18px rgba(2, 6, 23, .6);
        }
        .hero-float {
            position: absolute;
            left: -18px;
            bottom: -18px;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 18px;
            border-radius: 14px;
            background: #fff;
            color: var(--ink);
            box-shadow: 0 18px 40px -18px rgba(2, 6, 23, .45);
        }
        .hero-float i { color: var(--primary); font-size: 1.1rem; }
        .hero-float strong { display: block; font-size: 1.05rem; line-height: 1.1; }
        .hero-float span { color: var(--muted); font-size: .75rem; }

        /* ---------- Sections ---------- */
        .section { margin-bottom: 44px; }
        .section-head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 20px;
        }
        .section-head h2 { margin: 0 0 4px; font-size: 1.4rem; font-weight: 800; letter-spacing: -.03em; }
        .section-head p { margin: 0; color: var(--muted); font-size: .9rem; }

        /* ---------- Feature cards ---------- */
        .feature-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 18px; }
        .feature-card {
            padding: 24px;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow-sm);
            transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
        }
        .feature-card:hover { transform: translateY(-4px); box-shadow: var(--shadow-md); border-color: #c7d7fe; }
        .feature-icon {
            width: 46px;
            height: 46px;
            display: grid;
            place-items: center;
            margin-bottom: 16px;
            border-radius: 13px;
            background: var(--soft, #eff6ff);
            color: var(--color, var(--primary));
            font-size: 1.1rem;
        }
        .feature-card h3 { margin: 0 0 8px; font-size: 1rem; font-weight: 700; }
        .feature-card p { margin: 0; color: var(--muted); font-size: .86rem; }
        .feature-card--blue { --color: #2563eb; --soft: #dbeafe; }
        .feature-card--green { --color: #059669; --soft: #d1fae5; }
        .feature-card--amber { --color: #d97706; --soft: #fef3c7; }
        .feature-card--violet { --color: #7c3aed; --soft: #ede9fe; }

        /* ---------- Publication cards ---------- */
        .pub-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 18px; }
        .pub-grid--3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .pub-card {
            display: flex;
            flex-direction: column;
            height: 100%;
            padding: 20px;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow-sm);
            transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
        }
        .pub-card:hover { transform: translateY(-3px); box-shadow: var(--shadow-md); border-color: #c7d7fe; }
        .pub-card-top { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 12px; }
        .pub-date { color: var(--muted); font-size: .72rem; white-space: nowrap; }
        .pub-title { margin: 0 0 6px; font-size: 1rem; font-weight: 700; line-height: 1.35; }
        .pub-title a { color: var(--ink); }
        .pub-title a:hover { color: var(--primary); }
        .pub-authors { margin: 0 0 10px; color: var(--muted); font-size: .8rem; }
        .pub-excerpt {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            margin: 0 0 16px;
            color: #475569;
            font-size: .84rem;
        }
        .pub-tags { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 14px; }
        .tag {
            display: inline-flex;
            align-items: center;
            padding: 3px 9px;
            border-radius: 999px;
            background: #f1f5f9;
            color: #475569;
            font-size: .7rem;
            font-weight: 500;
        }
        .pub-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-top: auto;
            padding-top: 14px;
            border-top: 1px solid #eef2f7;
        }
        .pub-meta { display: flex; align-items: center; gap: 12px; color: var(--muted); font-size: .74rem; }
        .pub-meta i { margin-right: 4px; }

        /* ---------- CTA ---------- */
        .cta-panel {
            position: relative;
            overflow: hidden;
            padding: 40px;
            border-radius: 20px;
            background: linear-gradient(135deg, #1e293b, #0f172a);
            color: #fff;
            text-align: center;
        }
        .cta-panel h2 { margin: 0 0 8px; color: #fff; font-size: 1.6rem; font-weight: 800; letter-spacing: -.03em; }
        .cta-panel p { max-width: 560px; margin: 0 auto 22px; color: #cbd5e1; }

        /* ---------- Empty state ---------- */
        .empty-state { padding: 56px 24px; text-align: center; }
        .empty-icon {
            width: 64px;
            height: 64px;
            display: grid;
            place-items: center;
            margin: 0 auto 16px;
            border-radius: 18px;
            background: #f1f5f9;
            color: #94a3b8;
            font-size: 1.5rem;
        }
        .empty-state h3 { margin: 0 0 6px; font-size: 1.05rem; font-weight: 700; }
        .empty-state p { max-width: 460px; margin: 0 auto 20px; color: var(--muted); font-size: .88rem; }

        /* ---------- Profile ---------- */
        .profile-card { text-align: center; }
        .avatar {
            width: 88px;
            height: 88px;
            display: grid;
            place-items: center;
            margin: 0 auto 16px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), #7c3aed);
            color: #fff;
            font-size: 2rem;
            font-weight: 800;
            box-shadow: 0 14px 30px -12px rgba(37, 99, 235, .55);
        }
        .avatar-sm {
            width: 38px;
            height: 38px;
            flex: 0 0 38px;
            margin: 0;
            font-size: .9rem;
            box-shadow: none;
        }
        .profile-name { margin: 0 0 2px; font-size: 1.25rem; font-weight: 800; letter-spacing: -.02em; }
        .profile-email { margin: 0 0 12px; color: var(--muted); font-size: .85rem; }
        .meta-list { display: grid; gap: 10px; margin-top: 20px; padding-top: 18px; border-top: 1px solid var(--border); }
        .meta-row { display: flex; align-items: flex-start; justify-content: space-between; gap: 14px; font-size: .85rem; }
        .meta-row > span:first-child { color: var(--muted); }
        .meta-row > span:last-child { font-weight: 600; text-align: right; }

        /* ---------- List group ---------- */
        .list-group { display: flex; flex-direction: column; }
        .list-group-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 15px 24px;
            border-bottom: 1px solid #eef2f7;
            color: var(--ink);
        }
        .list-group-item:last-child { border-bottom: 0; }
        .list-group-item:hover { background: #f8fbff; color: var(--ink); }
        .list-group-item > i {
            width: 38px;
            height: 38px;
            flex: 0 0 38px;
            display: grid;
            place-items: center;
            border-radius: 11px;
            background: var(--primary-soft);
            color: var(--primary);
            font-size: .95rem;
        }
        .list-group-item h6 { margin: 0; font-size: .88rem; font-weight: 700; }
        .list-group-item small { color: var(--muted); }

        /* ---------- Pagination ---------- */
        .pagination-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 16px 24px;
            border-top: 1px solid var(--border);
            background: #fbfcfe;
        }
        .pagination-nav { display: flex; align-items: center; gap: 8px; }
        .pagination-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 7px 12px;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: #fff;
            color: #475569;
            font-size: .8rem;
            font-weight: 600;
            transition: all .15s ease;
        }
        .pagination-btn:hover:not(.disabled) { border-color: #bfdbfe; background: var(--primary-soft); color: var(--primary); }
        .pagination-btn.disabled { opacity: .45; cursor: not-allowed; }
        .pagination-info { color: var(--muted); font-size: .8rem; }
        .pagination-current { color: var(--primary); font-weight: 700; }
        .card-footer .pagination-container { padding: 0; border: 0; background: transparent; }

        /* ---------- Auth ---------- */
        .auth-wrap { display: grid; place-items: center; min-height: calc(100vh - 260px); padding: 24px 0; }
        .auth-card {
            width: 100%;
            max-width: 460px;
            padding: 36px;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 20px;
            box-shadow: var(--shadow-lg);
        }
        .auth-icon {
            width: 64px;
            height: 64px;
            display: grid;
            place-items: center;
            margin: 0 auto 18px;
            border-radius: 18px;
            background: linear-gradient(135deg, var(--primary), #7c3aed);
            color: #fff;
            font-size: 1.5rem;
            box-shadow: 0 14px 28px -12px rgba(37, 99, 235, .55);
        }
        .auth-icon--green { background: linear-gradient(135deg, #10b981, #059669); box-shadow: 0 14px 28px -12px rgba(5, 150, 105, .55); }
        .auth-title { margin: 0 0 6px; font-size: 1.5rem; font-weight: 800; letter-spacing: -.03em; text-align: center; }
        .auth-subtitle { margin: 0 0 26px; color: var(--muted); font-size: .9rem; text-align: center; }
        .auth-footer { margin-top: 20px; color: var(--muted); font-size: .88rem; text-align: center; }
        .auth-back { display: block; margin-top: 18px; color: var(--muted); font-size: .82rem; text-align: center; }
        .auth-back:hover { color: var(--primary); }

        /* ---------- Content pages ---------- */
        .page-hero {
            padding: 36px;
            margin-bottom: 28px;
            border-radius: 20px;
            background: linear-gradient(135deg, #1e3a8a, #2563eb);
            color: #fff;
            box-shadow: 0 24px 60px -28px rgba(37, 99, 235, .5);
        }
        .page-hero h1 { margin: 0 0 8px; color: #fff; font-size: 2rem; font-weight: 800; letter-spacing: -.04em; }
        .page-hero p { max-width: 640px; margin: 0; color: rgba(255, 255, 255, .82); }
        .page-hero--green { background: linear-gradient(135deg, #064e3b, #059669); box-shadow: 0 24px 60px -28px rgba(5, 150, 105, .45); }
        .page-hero--violet { background: linear-gradient(135deg, #4c1d95, #7c3aed); box-shadow: 0 24px 60px -28px rgba(124, 58, 237, .45); }
        .page-hero--red { background: linear-gradient(135deg, #7f1d1d, #dc2626); box-shadow: 0 24px 60px -28px rgba(220, 38, 38, .4); }

        .prose { color: #334155; font-size: .95rem; line-height: 1.8; }
        .prose h2 { margin: 32px 0 12px; color: var(--ink); font-size: 1.35rem; font-weight: 800; }
        .prose h3 { margin: 22px 0 8px; color: var(--ink); font-size: 1.05rem; font-weight: 700; }
        .prose p { margin: 0 0 14px; }
        .prose ul { margin: 0 0 16px; padding-left: 20px; }
        .prose li { margin-bottom: 6px; }
        .prose .callout {
            padding: 16px 18px;
            margin: 18px 0;
            border-left: 4px solid var(--primary);
            border-radius: 0 10px 10px 0;
            background: #f0f9ff;
        }
        .prose .callout strong { color: #0369a1; }

        /* ---------- Footer ---------- */
        .site-footer { margin-top: 64px; padding: 40px 0 24px; background: #0f172a; color: #cbd5e1; }
        .footer-grid { display: grid; grid-template-columns: 1.5fr 1fr; gap: 32px; align-items: start; }
        .footer-brand .brand { color: #fff; }
        .footer-brand .brand:hover { color: #fff; }
        .footer-brand p { max-width: 420px; margin: 14px 0 0; color: #94a3b8; font-size: .86rem; }
        .footer-links { display: flex; flex-wrap: wrap; gap: 20px; justify-content: flex-end; }
        .footer-link { color: #cbd5e1; font-size: .86rem; }
        .footer-link:hover { color: #fff; }
        .footer-bottom { margin-top: 28px; padding-top: 18px; border-top: 1px solid rgba(255, 255, 255, .08); color: #94a3b8; font-size: .78rem; }

        /* ---------- Utilities ---------- */
        .d-flex { display: flex !important; }
        .d-block { display: block !important; }
        .d-none { display: none !important; }
        .flex-column { flex-direction: column !important; }
        .flex-wrap { flex-wrap: wrap !important; }
        .flex-grow-1 { flex-grow: 1 !important; }
        .justify-content-between { justify-content: space-between !important; }
        .justify-content-center { justify-content: center !important; }
        .justify-content-end { justify-content: flex-end !important; }
        .align-items-center { align-items: center !important; }
        .align-items-start { align-items: flex-start !important; }
        .gap-2 { gap: 8px !important; }
        .h-100 { height: 100% !important; }
        .text-center { text-align: center !important; }
        .text-right { text-align: right !important; }
        .text-primary { color: var(--primary) !important; }
        .text-secondary { color: var(--muted) !important; }
        .text-success { color: var(--success) !important; }
        .text-danger { color: var(--danger) !important; }
        .text-warning { color: var(--warning) !important; }
        .text-info { color: var(--info) !important; }
        .text-white { color: #fff !important; }
        .bg-primary { background: linear-gradient(135deg, var(--primary), var(--primary-dark)) !important; color: #fff; }
        .bg-light { background: #f8fafc !important; }
        .shadow-sm { box-shadow: var(--shadow-sm) !important; }
        .shadow { box-shadow: var(--shadow-sm) !important; }
        .shadow-md { box-shadow: var(--shadow-md) !important; }
        .shadow-lg { box-shadow: var(--shadow-lg) !important; }
        .rounded { border-radius: var(--radius-sm) !important; }
        .rounded-circle { border-radius: 50% !important; }

        .mb-0 { margin-bottom: 0 !important; }
        .mb-1 { margin-bottom: 4px !important; }
        .mb-2 { margin-bottom: 8px !important; }
        .mb-3 { margin-bottom: 16px !important; }
        .mb-4 { margin-bottom: 24px !important; }
        .mb-5 { margin-bottom: 40px !important; }
        .mt-0 { margin-top: 0 !important; }
        .mt-1 { margin-top: 4px !important; }
        .mt-2 { margin-top: 8px !important; }
        .mt-3 { margin-top: 16px !important; }
        .mt-4 { margin-top: 24px !important; }
        .mt-5 { margin-top: 40px !important; }
        .ml-1 { margin-left: 4px !important; }
        .ml-2 { margin-left: 8px !important; }
        .ml-3 { margin-left: 16px !important; }
        .mr-1 { margin-right: 4px !important; }
        .mr-2 { margin-right: 8px !important; }
        .mr-3 { margin-right: 16px !important; }
        .p-0 { padding: 0 !important; }
        .p-1 { padding: 4px !important; }
        .p-2 { padding: 8px !important; }
        .p-3 { padding: 16px !important; }
        .p-4 { padding: 24px !important; }
        .p-5 { padding: 40px !important; }
        .pt-4 { padding-top: 24px !important; }
        .py-4 { padding-top: 24px !important; padding-bottom: 24px !important; }
        .py-5 { padding-top: 40px !important; padding-bottom: 40px !important; }

        /* ---------- Grid ---------- */
        .row { display: flex; flex-wrap: wrap; margin: 0 -10px; }
        .row > * { padding: 0 10px; }
        .col, .col-1, .col-2, .col-3, .col-4, .col-5, .col-6,
        .col-7, .col-8, .col-9, .col-10, .col-11, .col-12 { flex: 0 0 auto; }
        .col { flex: 1 0 0%; }
        .col-1 { width: 8.333333%; }
        .col-2 { width: 16.666667%; }
        .col-3 { width: 25%; }
        .col-4 { width: 33.333333%; }
        .col-5 { width: 41.666667%; }
        .col-6 { width: 50%; }
        .col-7 { width: 58.333333%; }
        .col-8 { width: 66.666667%; }
        .col-9 { width: 75%; }
        .col-10 { width: 83.333333%; }
        .col-11 { width: 91.666667%; }
        .col-12 { width: 100%; }

        @media (min-width: 576px) {
            .col-sm-1 { flex: 0 0 auto; width: 8.333333%; }
            .col-sm-2 { flex: 0 0 auto; width: 16.666667%; }
            .col-sm-3 { flex: 0 0 auto; width: 25%; }
            .col-sm-4 { flex: 0 0 auto; width: 33.333333%; }
            .col-sm-5 { flex: 0 0 auto; width: 41.666667%; }
            .col-sm-6 { flex: 0 0 auto; width: 50%; }
            .col-sm-7 { flex: 0 0 auto; width: 58.333333%; }
            .col-sm-8 { flex: 0 0 auto; width: 66.666667%; }
            .col-sm-9 { flex: 0 0 auto; width: 75%; }
            .col-sm-10 { flex: 0 0 auto; width: 83.333333%; }
            .col-sm-11 { flex: 0 0 auto; width: 91.666667%; }
            .col-sm-12 { flex: 0 0 auto; width: 100%; }
        }

        @media (min-width: 768px) {
            .col-md-1 { flex: 0 0 auto; width: 8.333333%; }
            .col-md-2 { flex: 0 0 auto; width: 16.666667%; }
            .col-md-3 { flex: 0 0 auto; width: 25%; }
            .col-md-4 { flex: 0 0 auto; width: 33.333333%; }
            .col-md-5 { flex: 0 0 auto; width: 41.666667%; }
            .col-md-6 { flex: 0 0 auto; width: 50%; }
            .col-md-7 { flex: 0 0 auto; width: 58.333333%; }
            .col-md-8 { flex: 0 0 auto; width: 66.666667%; }
            .col-md-9 { flex: 0 0 auto; width: 75%; }
            .col-md-10 { flex: 0 0 auto; width: 83.333333%; }
            .col-md-11 { flex: 0 0 auto; width: 91.666667%; }
            .col-md-12 { flex: 0 0 auto; width: 100%; }
            .mb-md-0 { margin-bottom: 0 !important; }
            .mt-md-0 { margin-top: 0 !important; }
        }

        @media (min-width: 992px) {
            .col-lg-1 { flex: 0 0 auto; width: 8.333333%; }
            .col-lg-2 { flex: 0 0 auto; width: 16.666667%; }
            .col-lg-3 { flex: 0 0 auto; width: 25%; }
            .col-lg-4 { flex: 0 0 auto; width: 33.333333%; }
            .col-lg-5 { flex: 0 0 auto; width: 41.666667%; }
            .col-lg-6 { flex: 0 0 auto; width: 50%; }
            .col-lg-7 { flex: 0 0 auto; width: 58.333333%; }
            .col-lg-8 { flex: 0 0 auto; width: 66.666667%; }
            .col-lg-9 { flex: 0 0 auto; width: 75%; }
            .col-lg-10 { flex: 0 0 auto; width: 83.333333%; }
            .col-lg-11 { flex: 0 0 auto; width: 91.666667%; }
            .col-lg-12 { flex: 0 0 auto; width: 100%; }
            .mb-lg-0 { margin-bottom: 0 !important; }
        }

        @media (min-width: 1200px) {
            .col-xl-1 { flex: 0 0 auto; width: 8.333333%; }
            .col-xl-2 { flex: 0 0 auto; width: 16.666667%; }
            .col-xl-3 { flex: 0 0 auto; width: 25%; }
            .col-xl-4 { flex: 0 0 auto; width: 33.333333%; }
            .col-xl-5 { flex: 0 0 auto; width: 41.666667%; }
            .col-xl-6 { flex: 0 0 auto; width: 50%; }
            .col-xl-7 { flex: 0 0 auto; width: 58.333333%; }
            .col-xl-8 { flex: 0 0 auto; width: 66.666667%; }
            .col-xl-9 { flex: 0 0 auto; width: 75%; }
            .col-xl-10 { flex: 0 0 auto; width: 83.333333%; }
            .col-xl-11 { flex: 0 0 auto; width: 91.666667%; }
            .col-xl-12 { flex: 0 0 auto; width: 100%; }
        }

        /* ---------- Auto-suggest ---------- */
        .search-suggestions {
            position: absolute;
            top: calc(100% + 4px);
            left: 0;
            right: 0;
            z-index: 1000;
            display: none;
            max-height: 400px;
            overflow-y: auto;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 12px;
            box-shadow: var(--shadow-md);
        }
        .suggestion-item { padding: 11px 14px; border-bottom: 1px solid #f1f5f9; cursor: pointer; transition: background .15s ease; }
        .suggestion-item:last-child { border-bottom: 0; }
        .suggestion-item:hover { background: #f8fbff; }
        .suggestion-title { color: var(--ink); font-size: .88rem; font-weight: 500; line-height: 1.4; }
        .suggestion-subtitle { margin-top: 2px; color: var(--muted); font-size: .76rem; }
        .suggestion-highlight { padding: 1px 2px; border-radius: 3px; background: rgba(37, 99, 235, .12); color: var(--primary); font-weight: 700; }

        /* ---------- Responsive ---------- */
        @media (max-width: 991px) {
            .hero { padding: 36px; }
            .hero-grid { grid-template-columns: 1fr; gap: 28px; }
            .hero-visual img { height: 260px; }
            .feature-grid, .pub-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .pub-grid--3 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .stat-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 767px) {
            .nav-toggle { display: inline-flex; }
            .nav-list {
                display: none;
                position: absolute;
                top: calc(var(--header-height) - 6px);
                left: -20px;
                right: -20px;
                flex-direction: column;
                align-items: stretch;
                gap: 2px;
                padding: 10px 20px 16px;
                background: #fff;
                border-bottom: 1px solid var(--border);
                box-shadow: 0 18px 30px -18px rgba(15, 23, 42, .25);
            }
            .nav-list.show { display: flex; }
            .nav-item { width: 100%; }
            .nav-link { width: 100%; padding: 11px 12px; }
            .dropdown-menu { position: static; display: none; margin: 4px 0 8px; box-shadow: none; border-color: var(--border); }
            .dropdown-menu.show { display: block; }

            .main { padding-top: 26px; }
            .page-title { font-size: 1.6rem; }
            .hero { padding: 28px; border-radius: 18px; }
            .hero-title { font-size: 2rem; }
            .hero-visual img { height: 220px; }
            .hero-float { left: 12px; bottom: 12px; padding: 10px 14px; }
            .feature-grid, .pub-grid { grid-template-columns: 1fr; }
            .pub-grid--3 { grid-template-columns: 1fr; }
            .form-grid { grid-template-columns: 1fr; }
            .form-grid--wide { grid-template-columns: 1fr; }
            .form-actions { flex-direction: column-reverse; align-items: stretch; }
            .form-actions .btn { width: 100%; }
            .filter-head { flex-direction: column; align-items: flex-start; }
            .pagination-container { flex-direction: column; align-items: stretch; }
            .pagination-nav { justify-content: space-between; }
            .footer-grid { grid-template-columns: 1fr; }
            .footer-links { justify-content: flex-start; }
            .card-header { flex-wrap: wrap; }
        }

        @media (max-width: 575px) {
            .container { padding: 0 16px; }
            .card-body { padding: 20px; }
            .card-header, .card-footer { padding-left: 20px; padding-right: 20px; }
            .stat-grid { grid-template-columns: 1fr; }
            .auth-card { padding: 26px 22px; }
            .page-hero { padding: 26px; }
            .page-hero h1 { font-size: 1.6rem; }
            .filter-item, .filter-item--grow, .filter-item--xs, .filter-actions { flex: 1 1 100%; }
            .filter-actions .btn { width: 100%; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; scroll-behavior: auto !important; }
        }
    </style>
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <a href="{{ route('home') }}" class="brand">
                <span class="brand-mark"><i class="fas fa-book-open"></i></span>
                <span class="brand-text">Go<span>Pub</span></span>
            </a>

            <button class="nav-toggle" id="mobileToggle" type="button" aria-label="Toggle navigation" aria-expanded="false">
                <i class="fas fa-bars"></i>
            </button>

            <nav class="site-nav">
                <ul class="nav-list" id="navList">
                    <li class="nav-item">
                        <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                            <i class="fas fa-home"></i> Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('search') }}" class="nav-link {{ request()->routeIs('search') ? 'active' : '' }}">
                            <i class="fas fa-search"></i> Search
                        </a>
                    </li>
                    @auth
                        <li class="nav-item">
                            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                                <i class="fas fa-tachometer-alt"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('publications.index') }}" class="nav-link {{ request()->routeIs('publications.*') ? 'active' : '' }}">
                                <i class="fas fa-file-alt"></i> Publications
                            </a>
                        </li>
                        @if(Auth::user()->isAdmin())
                            <li class="nav-item">
                                <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                                    <i class="fas fa-users"></i> Users
                                </a>
                            </li>
                        @endif
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" id="userDropdown" role="button" tabindex="0">
                                <i class="fas fa-user-circle"></i> {{ Auth::user()->name }}
                            </a>
                            <div class="dropdown-menu" id="userDropdownMenu">
                                <a href="{{ route('profile.edit') }}" class="dropdown-item">
                                    <i class="fas fa-user"></i> Profile
                                </a>
                                <div class="dropdown-divider"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <i class="fas fa-sign-out-alt"></i> Logout
                                    </button>
                                </form>
                            </div>
                        </li>
                    @else
                        <li class="nav-item">
                            <a href="{{ route('login') }}" class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}">
                                <i class="fas fa-sign-in-alt"></i> Login
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('register') }}" class="nav-link {{ request()->routeIs('register') ? 'active' : '' }}">
                                <i class="fas fa-user-plus"></i> Register
                            </a>
                        </li>
                    @endauth
                </ul>
            </nav>
        </div>
    </header>

    <main class="main">
        <div class="container">
            @if (isset($header))
                <div class="page-head">
                    <h1 class="page-title">{{ $header }}</h1>
                    @if (isset($subheader))
                        <p class="page-subtitle">{{ $subheader }}</p>
                    @endif
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if (session('info'))
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i>
                    <span>{{ session('info') }}</span>
                </div>
            @endif

            {{ $slot }}
        </div>
    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <a href="{{ route('home') }}" class="brand">
                        <span class="brand-mark"><i class="fas fa-book-open"></i></span>
                        <span class="brand-text">Go<span>Pub</span></span>
                    </a>
                    <p>A modern platform for publishing, discovering, and managing academic work.</p>
                </div>
                <div class="footer-links">
                    <a href="{{ route('about') }}" class="footer-link">About</a>
                    <a href="{{ route('privacy') }}" class="footer-link">Privacy</a>
                    <a href="{{ route('terms') }}" class="footer-link">Terms</a>
                    <a href="{{ route('contact') }}" class="footer-link">Contact</a>
                </div>
            </div>
            <div class="footer-bottom">
                &copy; {{ date('Y') }} GoPub. All rights reserved.
            </div>
        </div>
    </footer>

    <script>
        window.appendHighlightedText = function (container, text, query) {
            text = String(text ?? '');
            query = String(query ?? '');
            container.textContent = '';

            if (query.length === 0) {
                container.textContent = text;
                return;
            }

            const index = text.toLowerCase().indexOf(query.toLowerCase());

            if (index === -1) {
                container.textContent = text;
                return;
            }

            container.appendChild(document.createTextNode(text.slice(0, index)));

            const highlight = document.createElement('span');
            highlight.className = 'suggestion-highlight';
            highlight.textContent = text.slice(index, index + query.length);
            container.appendChild(highlight);

            container.appendChild(document.createTextNode(text.slice(index + query.length)));
        };

        document.addEventListener('DOMContentLoaded', function () {
            const mobileToggle = document.getElementById('mobileToggle');
            const navList = document.getElementById('navList');

            if (mobileToggle && navList) {
                mobileToggle.addEventListener('click', function () {
                    const isOpen = navList.classList.toggle('show');
                    mobileToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                });
            }

            const userDropdown = document.getElementById('userDropdown');
            const userDropdownMenu = document.getElementById('userDropdownMenu');

            if (userDropdown && userDropdownMenu) {
                userDropdown.addEventListener('click', function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    userDropdownMenu.classList.toggle('show');
                });

                document.addEventListener('click', function (e) {
                    if (!userDropdown.contains(e.target) && !userDropdownMenu.contains(e.target)) {
                        userDropdownMenu.classList.remove('show');
                    }
                });
            }

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    if (userDropdownMenu) userDropdownMenu.classList.remove('show');
                    if (navList) navList.classList.remove('show');
                }
            });
        });
    </script>
</body>
</html>
