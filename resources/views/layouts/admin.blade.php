<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - Quản lý điểm rèn luyện</title>
    <style>
        :root {
            --bg: #f5f7fb;
            --panel: #ffffff;
            --line: #e6ebf3;
            --text: #243b57;
            --muted: #8d9bb2;
            --blue: #0f62fe;
            --blue-soft: #eaf2ff;
            --green: #16a34a;
            --orange: #f59e0b;
            --red: #dc2626;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
            font-family: "Inter", "Segoe UI", Arial, sans-serif;
        }

        .admin-shell {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 360px minmax(0, 1fr);
        }

        .admin-sidebar {
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            background: var(--panel);
            border-right: 1px solid var(--line);
            padding: 20px;
        }

        .admin-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 16px 22px;
            border-bottom: 1px solid var(--line);
            margin-bottom: 16px;
        }

        .brand-mark {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            border-radius: 10px;
            background: var(--blue);
            color: #fff;
            font-weight: 800;
        }

        .brand-title {
            font-size: 17px;
            font-weight: 800;
            line-height: 1.2;
        }

        .brand-subtitle {
            color: var(--muted);
            font-size: 12px;
            font-weight: 700;
            margin-top: 3px;
            text-transform: uppercase;
        }

        .menu-section {
            padding: 14px 0 18px;
            border-bottom: 1px solid var(--line);
        }

        .menu-section-title {
            padding: 0 16px 10px;
            color: var(--muted);
            font-size: 14px;
            font-weight: 900;
            letter-spacing: .05em;
            text-transform: uppercase;
        }

        .menu-item {
            display: grid;
            grid-template-columns: 34px minmax(0, 1fr) auto 18px;
            align-items: center;
            gap: 12px;
            min-height: 54px;
            padding: 10px 14px;
            color: var(--text);
            text-decoration: none;
            border-radius: 9px;
            font-size: 20px;
            font-weight: 650;
        }

        .menu-item:hover,
        .menu-item.active {
            background: var(--blue-soft);
            color: var(--blue);
        }

        .menu-icon {
            width: 28px;
            height: 28px;
            display: grid;
            place-items: center;
            border: 1px solid #b6c2d4;
            border-radius: 7px;
            color: currentColor;
            font-size: 12px;
            font-weight: 900;
        }

        .menu-code {
            color: var(--muted);
            font-size: 13px;
            font-weight: 900;
        }

        .menu-arrow {
            color: var(--muted);
            font-size: 24px;
            line-height: 1;
        }

        .admin-main {
            min-width: 0;
            padding: 26px 30px 42px;
        }

        .topbar {
            min-height: 72px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 24px;
        }

        .page-title {
            margin: 0;
            font-size: 28px;
            letter-spacing: 0;
        }

        .page-subtitle {
            margin-top: 6px;
            color: var(--muted);
            font-weight: 600;
        }

        .user-pill {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border: 1px solid var(--line);
            border-radius: 12px;
            background: var(--panel);
            color: var(--text);
            font-weight: 700;
        }

        .avatar {
            width: 34px;
            height: 34px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: var(--blue-soft);
            color: var(--blue);
            font-weight: 900;
        }

        .card {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 8px;
            box-shadow: 0 10px 24px rgba(31, 45, 61, .04);
        }

        .stat-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 20px;
        }

        .stat-card {
            padding: 18px;
        }

        .stat-label {
            color: var(--muted);
            font-size: 13px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .stat-value {
            margin-top: 10px;
            font-size: 30px;
            font-weight: 900;
        }

        .module-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
        }

        .module-card {
            display: block;
            padding: 16px;
            text-decoration: none;
            color: var(--text);
        }

        .module-card:hover {
            border-color: #b7cdfc;
            background: #fbfdff;
        }

        .module-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 10px;
        }

        .module-name {
            font-size: 16px;
            font-weight: 850;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 42px;
            padding: 5px 8px;
            border-radius: 6px;
            background: var(--blue-soft);
            color: var(--blue);
            font-size: 12px;
            font-weight: 900;
        }

        .module-desc {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.45;
        }

        .panel-header {
            padding: 18px 20px;
            border-bottom: 1px solid var(--line);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .panel-title {
            margin: 0;
            font-size: 18px;
            font-weight: 900;
        }

        .panel-body {
            padding: 20px;
        }

        .toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 16px;
        }

        .search-form {
            display: flex;
            align-items: center;
            gap: 10px;
            width: min(560px, 100%);
        }

        .search-box {
            width: min(420px, 100%);
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 11px 12px;
            color: var(--text);
            font: inherit;
            background: #fff;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            padding: 0 14px;
            border: 0;
            border-radius: 8px;
            background: var(--blue);
            color: #fff;
            font-weight: 800;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-secondary {
            background: #eef3fb;
            color: var(--text);
            border: 1px solid var(--line);
        }

        .alert {
            padding: 12px 14px;
            border-radius: 8px;
            margin-bottom: 16px;
            font-weight: 700;
        }

        .alert-success {
            background: #ecfdf3;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .alert-danger {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .table-wrap {
            overflow-x: auto;
            border: 1px solid var(--line);
            border-radius: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 760px;
        }

        th,
        td {
            padding: 12px 14px;
            border-bottom: 1px solid var(--line);
            text-align: left;
            vertical-align: top;
            font-size: 14px;
        }

        th {
            color: var(--muted);
            background: #f9fbff;
            font-size: 12px;
            font-weight: 900;
            text-transform: uppercase;
        }

        tr:last-child td {
            border-bottom: 0;
        }

        .row-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            white-space: nowrap;
        }

        .row-actions form {
            margin: 0;
        }

        .link-action,
        .link-danger {
            border: 0;
            background: transparent;
            padding: 0;
            color: var(--blue);
            font: inherit;
            font-weight: 800;
            text-decoration: none;
            cursor: pointer;
        }

        .link-danger {
            color: var(--red);
        }

        .pagination-wrap {
            margin-top: 16px;
        }

        .pagination-wrap nav > div:first-child {
            display: none;
        }

        .pagination-wrap nav > div:last-child {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            color: var(--muted);
            font-size: 14px;
        }

        .pagination-wrap a,
        .pagination-wrap span {
            color: var(--text);
        }

        .crud-form {
            max-width: 1120px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .form-field {
            display: flex;
            flex-direction: column;
            gap: 8px;
            font-weight: 800;
        }

        .form-field strong {
            color: var(--red);
        }

        .form-field input,
        .form-field select,
        .form-field textarea {
            width: 100%;
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 11px 12px;
            color: var(--text);
            font: inherit;
            font-weight: 600;
            background: #fff;
        }

        .form-field textarea {
            resize: vertical;
        }

        .form-field small {
            color: var(--muted);
            font-weight: 600;
        }

        .span-2 {
            grid-column: span 2;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 22px;
            padding-top: 18px;
            border-top: 1px solid var(--line);
        }

        .empty-state {
            padding: 32px;
            text-align: center;
            color: var(--muted);
            font-weight: 700;
        }

        @media (max-width: 1100px) {
            .admin-shell {
                grid-template-columns: 1fr;
            }

            .admin-sidebar {
                position: relative;
                height: auto;
                max-height: 70vh;
            }

            .stat-grid,
            .module-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 640px) {
            .admin-main {
                padding: 18px;
            }

            .topbar,
            .toolbar {
                align-items: stretch;
                flex-direction: column;
            }

            .search-form,
            .form-grid {
                grid-template-columns: 1fr;
                width: 100%;
            }

            .span-2 {
                grid-column: span 1;
            }

            .stat-grid,
            .module-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="admin-shell">
        <aside class="admin-sidebar">
            <div class="admin-brand">
                <div class="brand-mark">RL</div>
                <div>
                    <div class="brand-title">Admin ĐRL</div>
                    <div class="brand-subtitle">Quản trị hệ thống</div>
                </div>
            </div>

            @foreach($menu as $section)
                <div class="menu-section">
                    <div class="menu-section-title">{{ $section['title'] }}</div>
                    @foreach($section['items'] as $navItem)
                        <a class="menu-item {{ $activeCode === $navItem['code'] ? 'active' : '' }}" href="{{ route('admin.module', $navItem['code']) }}">
                            <span class="menu-icon">{{ substr($navItem['code'], 0, 2) }}</span>
                            <span>{{ $navItem['label'] }}</span>
                            <span class="menu-code">{{ $navItem['code'] }}</span>
                            <span class="menu-arrow">›</span>
                        </a>
                    @endforeach
                </div>
            @endforeach
        </aside>

        <main class="admin-main">
            <div class="topbar">
                <div>
                    <h1 class="page-title">@yield('heading', 'Dashboard')</h1>
                    <div class="page-subtitle">@yield('subtitle', 'Quản lý hệ thống điểm rèn luyện sinh viên')</div>
                </div>
                <div class="user-pill">
                    <span class="avatar">{{ strtoupper(substr(Auth::user()->email ?? 'A', 0, 1)) }}</span>
                    <span>{{ Auth::user()->email ?? 'admin' }}</span>
                </div>
            </div>

            @yield('content')
        </main>
    </div>
</body>
</html>
