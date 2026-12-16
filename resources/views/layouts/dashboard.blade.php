<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard - FoodCourt')</title>
    <style>
        :root {
            --color-primary: #006989;
            --color-primary-medium: #007090;
            --color-primary-light: #01A7C2;
            --color-secondary: #A3BAC3;
            --color-bg-primary: #FDFEFD;
            --color-bg-secondary: #FFFFFF;
            --color-bg-tertiary: #F5F6F7;
            --color-text-primary: #1A1A2E;
            --color-text-secondary: #4A4A5A;
            --color-text-muted: #6B7B8C;
            --color-text-on-primary: #FFFFFF;
            --color-border: #D1D9E0;
            --color-border-light: #E8ECEF;
            --color-success: #10B981;
            --color-warning: #F59E0B;
            --color-error: #EF4444;
            --color-info: #3B82F6;
            
            --shadow-xs: 0 1px 2px rgba(0, 0, 0, 0.03);
            --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.05), 0 1px 2px rgba(0, 0, 0, 0.04);
            --shadow-md: 0 4px 6px rgba(0, 0, 0, 0.04), 0 2px 4px rgba(0, 0, 0, 0.03);
            --shadow-lg: 0 10px 15px rgba(0, 0, 0, 0.05), 0 4px 6px rgba(0, 0, 0, 0.03);
            --shadow-xl: 0 20px 25px rgba(0, 0, 0, 0.06), 0 10px 10px rgba(0, 0, 0, 0.02);
            
            --radius-sm: 6px;
            --radius-md: 10px;
            --radius-lg: 16px;
            --radius-xl: 24px;
            --radius-full: 9999px;
            
            --transition-fast: 150ms ease;
            --transition-base: 250ms ease;
            
            --sidebar-width: 280px;
            --header-height: 72px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            font-size: 16px;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-size: 15px;
            line-height: 1.6;
            color: var(--color-text-primary);
            background-color: var(--color-bg-primary);
            min-height: 100vh;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button {
            font-family: inherit;
            font-size: inherit;
            border: none;
            background: none;
            cursor: pointer;
        }

        /* Dashboard Layout */
        .admin-layout {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: var(--sidebar-width);
            background: var(--color-bg-secondary);
            border-right: 1px solid var(--color-border-light);
            display: flex;
            flex-direction: column;
            z-index: 200;
            transition: transform var(--transition-base);
        }

        .sidebar-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: var(--header-height);
            padding: 0 20px;
            border-bottom: 1px solid var(--color-border-light);
        }

        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
            font-size: 17px;
            color: var(--color-primary);
        }

        .sidebar-logo-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            border-radius: var(--radius-sm);
            background: var(--color-primary-medium);
            flex-shrink: 0;
        }

        .sidebar-logo-icon img {
            width: 22px;
            height: 22px;
            filter: brightness(0) invert(1);
        }

        .sidebar-logo svg {
            color: var(--color-primary-light);
        }

        .sidebar-close {
            display: none;
            width: 40px;
            height: 40px;
            align-items: center;
            justify-content: center;
            color: var(--color-text-muted);
            border-radius: var(--radius-md);
        }

        .sidebar-close:hover {
            background: var(--color-bg-tertiary);
            color: var(--color-text-primary);
        }

        .sidebar-nav {
            flex: 1;
            overflow-y: auto;
            padding: 20px 16px;
        }

        .nav-section {
            margin-bottom: 24px;
        }

        .nav-section:first-child {
            margin-top: 0;
        }

        .nav-section-title {
            display: block;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--color-text-muted);
            padding: 0 12px;
            margin-bottom: 8px;
        }

        .nav-list {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            font-size: 13px;
            font-weight: 500;
            color: var(--color-text-secondary);
            border-radius: var(--radius-md);
            transition: all var(--transition-fast);
        }

        .nav-item:hover {
            background: #E0F4F9;
            color: var(--color-primary-medium);
        }

        .nav-item.active {
            background: var(--color-primary-medium);
            color: var(--color-text-on-primary);
        }

        .nav-item.active svg {
            stroke: currentColor;
        }

        .nav-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            border-radius: var(--radius-sm);
            background: var(--color-primary-medium);
            flex-shrink: 0;
        }

        .nav-icon img {
            width: 18px;
            height: 18px;
            filter: brightness(0) invert(1);
        }

        .nav-item.active .nav-icon {
            background: rgba(255, 255, 255, 0.25);
        }

        .nav-badge {
            margin-left: auto;
            padding: 2px 8px;
            font-size: 10px;
            font-weight: 700;
            background: var(--color-error);
            color: white;
            border-radius: var(--radius-full);
        }

        .nav-item.active .nav-badge {
            background: rgba(255, 255, 255, 0.2);
        }

        .sidebar-footer {
            padding: 20px 16px;
            border-top: 1px solid var(--color-border-light);
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            margin-bottom: 16px;
            background: var(--color-bg-tertiary);
            border-radius: var(--radius-md);
        }

        .profile-avatar {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--color-primary-medium);
            color: white;
            font-weight: 700;
            font-size: 13px;
            border-radius: var(--radius-full);
        }

        .profile-name {
            font-size: 13px;
            font-weight: 600;
            color: var(--color-text-primary);
        }

        .profile-role {
            font-size: 11px;
            color: var(--color-text-muted);
        }

        .sidebar-logout {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 16px;
            color: var(--color-text-secondary);
            border: 1px solid var(--color-border);
            border-radius: var(--radius-md);
            font-size: 13px;
            font-weight: 500;
            transition: all var(--transition-fast);
        }

        .sidebar-logout:hover {
            background: #FEF2F2;
            border-color: var(--color-error);
            color: var(--color-error);
        }

        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 150;
            opacity: 0;
            transition: opacity var(--transition-base);
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: var(--sidebar-width);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            transition: margin-left var(--transition-base);
        }

        /* Top Bar */
        .top-bar {
            position: sticky;
            top: 0;
            z-index: 100;
            height: var(--header-height);
            background: var(--color-bg-secondary);
            border-bottom: 1px solid var(--color-border-light);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 24px;
        }

        .top-bar-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .sidebar-toggle {
            display: none;
            width: 44px;
            height: 44px;
            align-items: center;
            justify-content: center;
            color: var(--color-text-secondary);
            border-radius: var(--radius-md);
        }

        .sidebar-toggle:hover {
            background: var(--color-bg-tertiary);
        }

        .page-title {
            font-size: 20px;
            font-weight: 700;
            color: var(--color-text-primary);
        }

        .top-bar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .top-bar-search {
            position: relative;
            display: none;
        }

        .top-bar-search svg {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--color-text-muted);
            pointer-events: none;
        }

        .search-input {
            width: 280px;
            padding: 10px 14px 10px 44px;
            font-size: 13px;
            color: var(--color-text-primary);
            background: var(--color-bg-tertiary);
            border: 2px solid transparent;
            border-radius: var(--radius-full);
            transition: all var(--transition-fast);
        }

        .search-input:focus {
            background: var(--color-bg-secondary);
            border-color: var(--color-primary-light);
            box-shadow: 0 0 0 3px #E0F4F9;
            outline: none;
            width: 320px;
        }

        .icon-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            border-radius: var(--radius-md);
            color: var(--color-text-secondary);
            transition: all var(--transition-fast);
        }

        .icon-btn:hover {
            background: var(--color-bg-tertiary);
            color: var(--color-text-primary);
        }

        .user-menu {
            position: relative;
        }

        .user-avatar-btn {
            width: 44px;
            height: 44px;
            border-radius: var(--radius-full);
            background: var(--color-primary-medium);
            color: white;
            font-weight: 700;
            font-size: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid transparent;
            transition: all var(--transition-fast);
        }

        .user-avatar-btn:hover {
            border-color: var(--color-primary-light);
            box-shadow: var(--shadow-md);
        }

        .user-dropdown {
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            width: 240px;
            background: var(--color-bg-secondary);
            border: 1px solid var(--color-border);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-xl);
            padding: 12px;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-8px);
            transition: all var(--transition-fast);
        }

        .user-dropdown.active {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-header {
            padding: 12px 16px;
            border-bottom: 1px solid var(--color-border-light);
            margin-bottom: 8px;
        }

        .dropdown-name {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--color-text-primary);
        }

        .dropdown-email {
            display: block;
            font-size: 11px;
            color: var(--color-text-muted);
            margin-top: 2px;
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            font-size: 13px;
            color: var(--color-text-secondary);
            border-radius: var(--radius-md);
            transition: all var(--transition-fast);
        }

        .dropdown-item:hover {
            background: var(--color-bg-tertiary);
            color: var(--color-text-primary);
        }

        .dropdown-item svg {
            color: var(--color-text-muted);
        }

        .dropdown-divider {
            margin: 8px 0;
            border-color: var(--color-border-light);
        }

        .dropdown-logout {
            color: var(--color-error);
        }

        .dropdown-logout svg {
            color: var(--color-error);
        }

        .dropdown-logout:hover {
            background: #FEF2F2;
        }

        /* Page Content */
        .page-content {
            flex: 1;
            padding: 24px;
            overflow-y: auto;
        }

        .tab-content {
            display: none;
            animation: fadeIn 0.3s ease;
        }

        .tab-content.active {
            display: block;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 24px;
        }

        .page-header .page-title {
            font-size: 24px;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .filter-select {
            padding: 10px 14px;
            font-size: 13px;
            color: var(--color-text-primary);
            background: var(--color-bg-secondary);
            border: 2px solid var(--color-border);
            border-radius: var(--radius-md);
            cursor: pointer;
            transition: all var(--transition-fast);
        }

        .filter-select:focus {
            border-color: var(--color-primary-light);
            box-shadow: 0 0 0 3px #E0F4F9;
            outline: none;
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 24px;
            font-weight: 600;
            font-size: 13px;
            border-radius: var(--radius-md);
            transition: all var(--transition-fast);
            white-space: nowrap;
        }

        .btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .btn-lg {
            padding: 16px 32px;
            font-size: 15px;
        }

        .btn-sm {
            padding: 8px 16px;
            font-size: 11px;
        }

        .btn-block {
            width: 100%;
        }

        .btn-primary {
            background: var(--color-primary-medium);
            color: var(--color-text-on-primary);
            box-shadow: var(--shadow-sm);
        }

        .btn-primary:hover:not(:disabled) {
            box-shadow: var(--shadow-md);
            transform: translateY(-1px);
        }

        .btn-outline {
            background: transparent;
            color: var(--color-primary-medium);
            border: 2px solid var(--color-primary-medium);
        }

        .btn-outline:hover:not(:disabled) {
            background: #E0F4F9;
        }

        .btn-ghost {
            background: transparent;
            color: var(--color-text-secondary);
        }

        .btn-ghost:hover:not(:disabled) {
            background: var(--color-bg-tertiary);
            color: var(--color-text-primary);
        }

        .btn-danger {
            background: var(--color-error);
            color: white;
        }

        .btn-danger:hover:not(:disabled) {
            background: #DC2626;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: var(--color-bg-secondary);
            border: 1px solid var(--color-border-light);
            box-shadow: var(--shadow-md);
            border-radius: var(--radius-xl);
            padding: 24px;
            display: flex;
            align-items: flex-start;
            gap: 20px;
            transition: all var(--transition-base);
        }

        .stat-card:hover {
            box-shadow: var(--shadow-lg);
            transform: translateY(-2px);
            border-color: #E0F4F9;
        }

        .stat-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 52px;
            height: 52px;
            border-radius: var(--radius-lg);
            flex-shrink: 0;
        }

        .stat-icon-primary { background: #E0F4F9; color: var(--color-primary-medium); }
        .stat-icon-success { background: #ECFDF5; color: var(--color-success); }
        .stat-icon-warning { background: #FFF8E1; color: var(--color-warning); }
        .stat-icon-info { background: #EFF6FF; color: var(--color-info); }

        .stat-info {
            flex: 1;
            min-width: 0;
        }

        .stat-value {
            display: block;
            font-size: 24px;
            font-weight: 700;
            color: var(--color-text-primary);
            line-height: 1.2;
            margin-bottom: 4px;
        }

        .stat-label {
            display: block;
            font-size: 13px;
            color: var(--color-text-secondary);
        }

        .stat-trend {
            display: block;
            font-size: 11px;
            font-weight: 500;
            margin-top: 8px;
        }

        .stat-trend.positive { color: var(--color-success); }
        .stat-trend.negative { color: var(--color-error); }
        .stat-trend.neutral { color: var(--color-text-muted); }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 24px;
        }

        .card {
            background: var(--color-bg-secondary);
            border: 1px solid var(--color-border-light);
            box-shadow: var(--shadow-md);
            border-radius: var(--radius-xl);
            overflow: hidden;
        }

        .content-card {
            background: var(--color-bg-secondary);
            border: 1px solid var(--color-border-light);
            box-shadow: var(--shadow-md);
            border-radius: var(--radius-xl);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .content-card form {
            padding: 24px;
        }

        .chart-card {
            grid-column: 1 / -1;
        }

        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px 24px;
            border-bottom: 1px solid var(--color-border-light);
            flex-wrap: wrap;
            gap: 12px;
        }

        .card-body {
            padding: 24px;
        }

        .card-title {
            font-size: 17px;
            font-weight: 600;
            color: var(--color-text-primary);
        }

        .card-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .card-link {
            font-size: 13px;
            font-weight: 600;
            color: var(--color-primary-medium);
        }

        .card-link:hover {
            text-decoration: underline;
        }

        .chart-container {
            padding: 24px;
            height: 280px;
            position: relative;
        }

        /* Tables */
        .table-responsive {
            overflow-x: auto;
            border-radius: var(--radius-lg);
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            background: var(--color-bg-secondary);
        }

        .table thead {
            background: var(--color-bg-tertiary);
        }

        .table th {
            padding: 16px 20px;
            text-align: left;
            font-weight: 600;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--color-text-muted);
            border-bottom: 1px solid var(--color-border);
            white-space: nowrap;
        }

        .table td {
            padding: 16px 20px;
            color: var(--color-text-secondary);
            border-bottom: 1px solid var(--color-border-light);
            vertical-align: middle;
        }

        .table tbody tr {
            transition: background var(--transition-fast);
        }

        .table tbody tr:hover {
            background: var(--color-bg-tertiary);
        }

        .table tbody tr:last-child td {
            border-bottom: none;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        .data-table thead {
            background: var(--color-bg-tertiary);
        }

        .data-table th {
            padding: 16px 20px;
            text-align: left;
            font-weight: 600;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--color-text-muted);
            border-bottom: 1px solid var(--color-border);
            white-space: nowrap;
        }

        .data-table td {
            padding: 16px 20px;
            color: var(--color-text-secondary);
            border-bottom: 1px solid var(--color-border-light);
            vertical-align: middle;
        }

        .data-table tbody tr {
            transition: background var(--transition-fast);
        }

        .data-table tbody tr:hover {
            background: var(--color-bg-tertiary);
        }

        .data-table tbody tr:last-child td {
            border-bottom: none;
        }

        .order-id {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            font-size: 11px;
            font-weight: 600;
            color: var(--color-primary-medium);
        }

        .amount {
            font-weight: 600;
            color: var(--color-text-primary);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        }

        .table-badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 10px;
            font-size: 11px;
            font-weight: 600;
            background: #E0F4F9;
            color: var(--color-primary-medium);
            border-radius: var(--radius-full);
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 12px;
            font-size: 11px;
            font-weight: 600;
            border-radius: var(--radius-full);
        }

        .status-new { background: #EFF6FF; color: var(--color-info); }
        .status-preparing { background: #FFF8E1; color: var(--color-warning); }
        .status-ready { background: #E0F4F9; color: var(--color-primary-medium); }
        .status-delivered { background: #ECFDF5; color: var(--color-success); }
        .status-cancelled { background: #FEF2F2; color: var(--color-error); }
        .status-accepted { background: #E0F4F9; color: var(--color-primary-medium); }
        .status-processing { background: #FFF8E1; color: var(--color-warning); }
        .status-pending { background: #F5F6F7; color: var(--color-text-muted); }

        .pagination {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-top: 24px;
        }

        .page-btn {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--color-text-secondary);
            border-radius: var(--radius-md);
            border: 1px solid var(--color-border);
            transition: all var(--transition-fast);
        }

        .page-btn:hover:not(:disabled) {
            background: var(--color-primary-medium);
            border-color: var(--color-primary-medium);
            color: white;
        }

        .page-btn:disabled {
            opacity: 0.4;
            cursor: not-allowed;
        }

        .page-info {
            font-size: 13px;
            color: var(--color-text-muted);
        }

        /* Menu Grid */
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
        }

        .menu-card-admin {
            background: var(--color-bg-secondary);
            border: 1px solid var(--color-border-light);
            box-shadow: var(--shadow-md);
            border-radius: var(--radius-xl);
            overflow: hidden;
            transition: all var(--transition-base);
        }

        .menu-card-admin:hover {
            box-shadow: var(--shadow-lg);
            transform: translateY(-2px);
        }

        .menu-card-image {
            height: 160px;
            background: var(--color-bg-tertiary);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--color-secondary);
            position: relative;
            overflow: hidden;
        }

        .menu-card-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .menu-card-content {
            padding: 20px;
        }

        .menu-card-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 8px;
        }

        .menu-card-title {
            font-size: 15px;
            font-weight: 600;
            color: var(--color-text-primary);
        }

        .menu-card-category {
            font-size: 11px;
            font-weight: 600;
            padding: 2px 8px;
            border-radius: var(--radius-full);
            text-transform: capitalize;
        }

        .category-makanan { background: #E0F4F9; color: var(--color-primary-medium); }
        .category-minuman { background: #ECFDF5; color: var(--color-success); }
        .category-snack { background: #FFF8E1; color: var(--color-warning); }
        .category-dessert { background: #FCE7F3; color: #EC4899; }

        .menu-card-desc {
            font-size: 13px;
            color: var(--color-text-secondary);
            margin-bottom: 12px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .menu-card-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 12px;
            border-top: 1px solid var(--color-border-light);
        }

        .menu-card-price {
            font-size: 17px;
            font-weight: 700;
            color: var(--color-primary-medium);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        }

        .menu-card-stock {
            font-size: 13px;
            color: var(--color-text-muted);
        }

        .menu-card-stock.low {
            color: var(--color-warning);
            font-weight: 600;
        }

        .menu-card-stock.empty {
            color: var(--color-error);
            font-weight: 600;
        }

        .menu-card-actions {
            display: flex;
            gap: 8px;
        }

        .menu-action-btn {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--color-text-muted);
            border-radius: var(--radius-md);
            transition: all var(--transition-fast);
        }

        .menu-action-btn:hover {
            background: var(--color-bg-tertiary);
            color: var(--color-text-primary);
        }

        .menu-action-btn.delete:hover {
            background: #FEF2F2;
            color: var(--color-error);
        }

        /* Tables Grid */
        .tables-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
            gap: 16px;
        }

        .table-card {
            aspect-ratio: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: var(--color-bg-secondary);
            border: 2px solid var(--color-border-light);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-md);
            text-align: center;
            transition: all var(--transition-base);
            position: relative;
        }

        .table-card:hover {
            box-shadow: var(--shadow-lg);
            transform: translateY(-2px);
        }

        .table-card.available {
            border-color: var(--color-success);
            background: #ECFDF5;
        }

        .table-card.occupied {
            border-color: var(--color-warning);
            background: #FFF8E1;
        }

        .table-card.reserved {
            border-color: var(--color-info);
            background: #EFF6FF;
        }

        .table-card.maintenance {
            border-color: var(--color-text-muted);
            background: var(--color-bg-tertiary);
            opacity: 0.6;
        }

        .table-number {
            font-size: 20px;
            font-weight: 700;
            color: var(--color-text-primary);
            margin-bottom: 8px;
        }

        .table-status {
            font-size: 13px;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: var(--radius-full);
        }

        .table-card.available .table-status {
            background: var(--color-success);
            color: white;
        }

        .table-card.occupied .table-status {
            background: var(--color-warning);
            color: white;
        }

        .table-card.reserved .table-status {
            background: var(--color-info);
            color: white;
        }

        .table-card.maintenance .table-status {
            background: var(--color-text-muted);
            color: white;
        }

        .table-order {
            font-size: 11px;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            color: var(--color-primary-medium);
            margin-top: 8px;
            padding: 2px 8px;
            background: rgba(1, 167, 194, 0.1);
            border-radius: var(--radius-sm);
        }

        /* Settings */
        .settings-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 24px;
        }

        .settings-card {
            background: var(--color-bg-secondary);
            border: 1px solid var(--color-border-light);
            box-shadow: var(--shadow-md);
            border-radius: var(--radius-xl);
            overflow: hidden;
        }

        .settings-form {
            padding: 24px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: var(--color-text-secondary);
            margin-bottom: 8px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 16px;
            font-size: 15px;
            color: var(--color-text-primary);
            background: var(--color-bg-secondary);
            border: 2px solid var(--color-border);
            border-radius: var(--radius-md);
            transition: all var(--transition-fast);
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: var(--color-primary-light);
            box-shadow: 0 0 0 3px #E0F4F9;
            outline: none;
        }

        .form-group input.input-error,
        .form-group input.input-error:focus {
            border-color: var(--color-error);
        }

        .form-group input.input-error:focus {
            box-shadow: 0 0 0 3px #FEE2E2;
        }

        .form-group textarea {
            min-height: 100px;
            resize: vertical;
        }

        .payment-methods {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
            padding: 24px;
        }

        .payment-method {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 16px;
            background: var(--color-bg-tertiary);
            border: 2px solid var(--color-border-light);
            border-radius: var(--radius-lg);
            cursor: pointer;
            transition: all var(--transition-fast);
        }

        .payment-method:hover {
            border-color: var(--color-primary-medium);
        }

        .payment-method:has(.payment-checkbox:checked) {
            border-color: var(--color-primary-medium);
            background: #E0F4F9;
        }

        .payment-checkbox {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .payment-info {
            display: flex;
            align-items: center;
            gap: 12px;
            flex: 1;
        }

        .payment-info svg {
            color: var(--color-secondary);
            flex-shrink: 0;
        }

        .payment-method:has(.payment-checkbox:checked) .payment-info svg {
            color: var(--color-primary-medium);
        }

        .payment-name {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--color-text-primary);
        }

        .payment-desc {
            display: block;
            font-size: 11px;
            color: var(--color-text-muted);
        }

        .toggle-list {
            padding: 24px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .toggle-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .toggle-info {
            flex: 1;
        }

        .toggle-title {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: var(--color-text-primary);
        }

        .toggle-desc {
            display: block;
            font-size: 11px;
            color: var(--color-text-muted);
            margin-top: 4px;
        }

        .toggle-input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .toggle-slider {
            width: 52px;
            height: 28px;
            background: var(--color-border);
            border-radius: var(--radius-full);
            position: relative;
            transition: all var(--transition-fast);
            flex-shrink: 0;
        }

        .toggle-slider::before {
            content: '';
            position: absolute;
            top: 3px;
            left: 3px;
            width: 22px;
            height: 22px;
            background: white;
            border-radius: 50%;
            box-shadow: var(--shadow-sm);
            transition: transform var(--transition-fast);
        }

        .toggle-input:checked + .toggle-slider {
            background: var(--color-primary-medium);
        }

        .toggle-input:checked + .toggle-slider::before {
            transform: translateX(24px);
        }

        .toggle-input:focus-visible + .toggle-slider {
            outline: 2px solid var(--color-primary-light);
            outline-offset: 2px;
        }

        .security-options {
            padding: 24px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .security-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px;
            background: var(--color-bg-tertiary);
            border-radius: var(--radius-lg);
        }

        .security-info h3 {
            font-size: 13px;
            font-weight: 600;
            color: var(--color-text-primary);
            margin-bottom: 4px;
        }

        .security-info p {
            font-size: 11px;
            color: var(--color-text-muted);
        }

        .status-active {
            color: var(--color-success);
            font-weight: 600;
        }

        /* Modals */
        .modal {
            position: fixed;
            inset: 0;
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }

        .modal-overlay {
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(4px);
            animation: fadeIn 0.2s ease;
        }

        .modal-container {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 520px;
            max-height: 90vh;
            background: var(--color-bg-secondary);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-xl);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            animation: slideUp 0.3s ease;
        }

        .modal-lg {
            max-width: 640px;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px 24px;
            border-bottom: 1px solid var(--color-border-light);
        }

        .modal-header h2 {
            font-size: 17px;
            font-weight: 600;
            color: var(--color-text-primary);
        }

        .modal-close {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--color-text-muted);
            border-radius: var(--radius-md);
            transition: all var(--transition-fast);
        }

        .modal-close:hover {
            background: var(--color-bg-tertiary);
            color: var(--color-text-primary);
        }

        .modal-body {
            padding: 24px;
            overflow-y: auto;
            flex: 1;
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            padding: 20px 24px;
            border-top: 1px solid var(--color-border-light);
            background: var(--color-bg-tertiary);
        }

        /* Toast */
        .toast-container {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 2000;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .toast {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 16px 20px;
            background: var(--color-bg-secondary);
            border: 1px solid var(--color-border-light);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-xl);
            min-width: 300px;
            max-width: 420px;
            animation: slideInRight 0.3s ease;
        }

        @keyframes slideInRight {
            from { opacity: 0; transform: translateX(100%); }
            to { opacity: 1; transform: translateX(0); }
        }

        .toast.success { border-left: 4px solid var(--color-success); }
        .toast.error { border-left: 4px solid var(--color-error); }
        .toast.warning { border-left: 4px solid var(--color-warning); }
        .toast.info { border-left: 4px solid var(--color-info); }

        .toast-icon {
            flex-shrink: 0;
            margin-top: 2px;
        }

        .toast.success .toast-icon { color: var(--color-success); }
        .toast.error .toast-icon { color: var(--color-error); }
        .toast.warning .toast-icon { color: var(--color-warning); }
        .toast.info .toast-icon { color: var(--color-info); }

        .toast-content {
            flex: 1;
        }

        .toast-title {
            font-size: 13px;
            font-weight: 600;
            color: var(--color-text-primary);
            margin-bottom: 2px;
        }

        .toast-message {
            font-size: 13px;
            color: var(--color-text-secondary);
        }

        .toast-close {
            flex-shrink: 0;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--color-text-muted);
            border-radius: var(--radius-sm);
            transition: all var(--transition-fast);
        }

        .toast-close:hover {
            background: var(--color-bg-tertiary);
            color: var(--color-text-primary);
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
            .chart-card {
                grid-column: 1;
            }
            .settings-grid {
                grid-template-columns: 1fr;
            }
            .payment-methods {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.open {
                transform: translateX(0);
            }
            .sidebar-close {
                display: flex;
            }
            .sidebar-overlay.active {
                display: block;
                opacity: 1;
            }
            .main-content {
                margin-left: 0;
            }
            .sidebar-toggle {
                display: flex;
            }
            .top-bar-search {
                display: none;
            }
            .page-header {
                flex-direction: column;
                align-items: flex-start;
            }
            .header-actions {
                width: 100%;
                justify-content: space-between;
            }
            .filter-select {
                flex: 1;
            }
            .stats-grid {
                grid-template-columns: 1fr;
            }
            .form-row {
                grid-template-columns: 1fr;
            }
            .menu-grid {
                grid-template-columns: 1fr;
            }
            .tables-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .modal-container {
                max-height: 100vh;
                max-width: 100%;
                border-radius: 0;
                height: 100vh;
            }
            .modal-body {
                max-height: calc(100vh - 140px);
            }
        }

        @media (max-width: 480px) {
            .tables-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar" role="navigation" aria-label="Navigasi admin">
            <div class="sidebar-header">
                @php
                    $userRole = auth()->user()->role ?? 'owner';
                    $dashboardRoute = match($userRole) {
                        'superadmin' => 'superadmin.dashboard',
                        'owner' => 'owner.dashboard',
                        'merchant' => 'merchant.dashboard',
                        default => 'owner.dashboard',
                    };
                    $logoIcon = match($userRole) {
                        'superadmin' => 'icons/Administrator.svg',
                        'owner' => 'icons/Food-Court.svg',
                        'merchant' => 'icons/Restaurant.svg',
                        default => 'icons/Food-Court.svg',
                    };
                    $logoLabel = match($userRole) {
                        'superadmin' => 'Superadmin Dashboard',
                        'owner' => 'FoodCourt Admin',
                        'merchant' => 'Admin Foodstall',
                        default => 'FoodCourt Admin',
                    };
                @endphp
                <a href="{{ route($dashboardRoute) }}" class="sidebar-logo" aria-label="{{ $logoLabel }}">
                    <span class="sidebar-logo-icon">
                        <img src="{{ asset($logoIcon) }}" alt="{{ $logoLabel }}" width="28" height="28">
                    </span>
                    <span>{{ $logoLabel }}</span>
                </a>
                <button class="sidebar-close" id="sidebarClose" aria-label="Tutup sidebar">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6L6 18M6 6l12 12"/></svg>
                </button>
            </div>
            
            <nav class="sidebar-nav" aria-label="Menu utama">
                @yield('sidebar-nav')
            </nav>
            
            <div class="sidebar-footer">
                <div class="admin-profile">
                    <div class="profile-avatar">{{ strtoupper(auth()->user()->name[0]) }}</div>
                    <div class="profile-info">
                        <span class="profile-name">{{ auth()->user()->name }}</span>
                        <span class="profile-role">{{ ucfirst(auth()->user()->role) }}</span>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="sidebar-logout">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 14l-4 -4l4 -4"/><path d="M5 10h11a4 4 0 1 1 0 8h-1"/></svg>
                        <span>Sign Out</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Sidebar Overlay for Mobile -->
        <div class="sidebar-overlay" id="sidebarOverlay" aria-hidden="true"></div>

        <!-- Main Content -->
        <main class="main-content" role="main">
            <!-- Top Bar -->
            <header class="top-bar">
                <div class="top-bar-left">
                    <button class="sidebar-toggle" id="sidebarToggle" aria-label="Buka menu navigasi" aria-expanded="false">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 6h16"/><path d="M4 12h16"/><path d="M4 18h16"/></svg>
                    </button>
                    <h1 class="page-title" id="pageTitle">@yield('page-title', 'Dashboard')</h1>
                </div>
                
                <div class="top-bar-right">
                    <div class="top-bar-search">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
                        <input type="search" placeholder="Cari..." aria-label="Cari" class="search-input">
                    </div>
                    
                    <div class="user-menu">
                        <button class="user-avatar-btn" id="userMenuBtn" aria-label="Menu pengguna" aria-haspopup="true" aria-expanded="false">
                            {{ strtoupper(auth()->user()->name[0]) }}
                        </button>
                        <div class="user-dropdown" id="userDropdown" role="menu" aria-hidden="true">
                            <div class="dropdown-header">
                                <span class="dropdown-name">{{ auth()->user()->name }}</span>
                                <span class="dropdown-email">{{ auth()->user()->email }}</span>
                            </div>
                            <a href="#" class="dropdown-item" role="menuitem">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 12a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"/><path d="M9 10a3 3 0 1 0 6 0a3 3 0 1 0 -6 0"/><path d="M6.168 18.849a4 4 0 0 1 3.832 -2.849h4a4 4 0 0 1 3.834 2.855"/></svg>
                                Profil
                            </a>
                            <a href="#" class="dropdown-item" role="menuitem">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0"/><path d="M6 21v-2a4 4 0 0 1 4 -4h2.5"/><path d="M17.001 19a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/><path d="M19.001 15.5v1.5"/><path d="M19.001 21v1.5"/><path d="M22.032 17.25l-1.299 .75"/><path d="M17.27 20l-1.3 .75"/><path d="M15.97 17.25l1.3 .75"/><path d="M20.733 20l1.3 .75"/></svg>
                                Pengaturan
                            </a>
                            <hr class="dropdown-divider">
                            <form action="{{ route('logout') }}" method="POST" style="width: 100%;">
                                @csrf
                                <button type="submit" class="dropdown-item dropdown-logout" role="menuitem" style="width: 100%; text-align: left; background: none; border: none;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 14l-4 -4l4 -4"/><path d="M5 10h11a4 4 0 1 1 0 8h-1"/></svg>
                                    Sign Out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <div class="page-content" id="pageContent">
                @yield('content')
            </div>
        </main>
    </div>

    <!-- Toast Container -->
    <div class="toast-container" id="toastContainer" aria-live="polite" aria-atomic="true"></div>

    <!-- Password change result popup -->
    @if(session('password_success') || $errors->hasAny(['current_password', 'new_password', 'new_password_confirmation']))
    @php($passwordFailed = ! session('password_success'))
    <div class="modal" id="passwordResultModal" role="dialog" aria-modal="true" aria-labelledby="passwordResultTitle">
        <div class="modal-overlay" data-close-password-modal></div>
        <div class="modal-container">
            <div class="modal-header">
                <h2 id="passwordResultTitle" style="color: {{ $passwordFailed ? 'var(--color-error)' : 'var(--color-success)' }};">
                    {{ $passwordFailed ? 'Failed to change password' : 'Password changed' }}
                </h2>
                <button type="button" class="modal-close" data-close-password-modal aria-label="Close">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>
            <div class="modal-body">
                @if($passwordFailed)
                    <p style="margin-bottom: 0.75rem; color: var(--color-text-secondary);">The password was not changed:</p>
                    <ul style="margin: 0; padding-left: 1.25rem; color: var(--color-error);">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                @else
                    <p style="margin: 0; color: var(--color-text-secondary);">{{ session('password_success') }}</p>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-close-password-modal>OK</button>
            </div>
        </div>
    </div>
    <script>
        (function () {
            const modal = document.getElementById('passwordResultModal');
            const close = () => modal.remove();
            modal.querySelectorAll('[data-close-password-modal]').forEach(el => el.addEventListener('click', close));
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') close();
            }, { once: true });
        })();
    </script>
    @endif

    @stack('scripts')
    <script>
        // Sidebar toggle
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('sidebar');
        const sidebarClose = document.getElementById('sidebarClose');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        
        if (sidebarToggle && sidebar) {
            sidebarToggle.addEventListener('click', () => {
                const isOpen = sidebar.classList.toggle('open');
                sidebarToggle.setAttribute('aria-expanded', isOpen);
                if (sidebarOverlay) sidebarOverlay.classList.toggle('active', isOpen);
            });
        }
        
        if (sidebarClose && sidebar) {
            sidebarClose.addEventListener('click', () => {
                sidebar.classList.remove('open');
                sidebarToggle?.setAttribute('aria-expanded', 'false');
                sidebarOverlay?.classList.remove('active');
            });
        }
        
        if (sidebarOverlay) {
            sidebarOverlay.addEventListener('click', () => {
                sidebar.classList.remove('open');
                sidebarToggle?.setAttribute('aria-expanded', 'false');
                sidebarOverlay.classList.remove('active');
            });
        }

        // User dropdown
        const userMenuBtn = document.getElementById('userMenuBtn');
        const userDropdown = document.getElementById('userDropdown');
        
        if (userMenuBtn && userDropdown) {
            userMenuBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                const isOpen = userDropdown.classList.toggle('active');
                userMenuBtn.setAttribute('aria-expanded', isOpen);
            });
            
            document.addEventListener('click', (e) => {
                if (!userMenuBtn.contains(e.target) && !userDropdown.contains(e.target)) {
                    userDropdown.classList.remove('active');
                    userMenuBtn.setAttribute('aria-expanded', 'false');
                }
            });
        }

        // Toast function
        window.showToast = function(type, title, message) {
            const container = document.getElementById('toastContainer');
            if (!container) return;
            
            const icons = {
                success: '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>',
                error: '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>',
                warning: '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>',
                info: '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>'
            };
            
            const toast = document.createElement('div');
            toast.className = `toast ${type}`;
            toast.innerHTML = `
                <div class="toast-icon">${icons[type]}</div>
                <div class="toast-content">
                    <div class="toast-title">${title}</div>
                    <div class="toast-message">${message}</div>
                </div>
                <button class="toast-close" aria-label="Tutup notifikasi">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            `;
            
            container.appendChild(toast);
            
            toast.querySelector('.toast-close').addEventListener('click', () => {
                toast.style.animation = 'slideInRight 0.3s ease reverse';
                setTimeout(() => toast.remove(), 300);
            });
            
            setTimeout(() => {
                if (toast.parentNode) {
                    toast.style.animation = 'slideInRight 0.3s ease reverse';
                    setTimeout(() => toast.remove(), 300);
                }
            }, 5000);
        };

        // Escape key to close modals/dropdowns
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                document.querySelectorAll('.user-dropdown.active').forEach(d => d.classList.remove('active'));
                document.querySelectorAll('[aria-expanded="true"]').forEach(el => el.setAttribute('aria-expanded', 'false'));
            }
        });
    </script>
</body>
</html>