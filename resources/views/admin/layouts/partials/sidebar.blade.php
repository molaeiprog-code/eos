<!-- Sidebar -->
<aside class="sidebar">
    <!-- Logo -->
    <div class="sidebar-logo">
        <div class="logo-icon">
            <i class="fas fa-microchip"></i>
        </div>
        <div class="logo-text">
            <h2>شرکت علم و صنعت</h2>
            <small>پنل مدیریت</small>
        </div>
        <button class="sidebar-toggle" id="sidebarToggle">
            <i class="fas fa-bars"></i>
        </button>
    </div>

    <!-- User Profile -->
    <div class="sidebar-profile">
        <div class="profile-avatar">
            <img src="{{ auth()->user()->getFullAvatarUrl() }}" alt="آواتار">
        </div>
        <div class="profile-info">
            <h4>{{ auth()->user()->name }}</h4>
            <small>{{ auth()->user()->role_label }}</small>
        </div>
    </div>

    <!-- Menu -->
    <nav class="sidebar-menu">
        <ul class="nav flex-column">
            <!-- Dashboard -->
            <li class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('admin.dashboard') }}">
                    <i class="icon fas fa-tachometer-alt"></i>
                    <span>داشبورد</span>
                </a>
            </li>

            <!-- Customers -->
            <li class="nav-item has-submenu {{ request()->routeIs('admin.customers.*') ? 'open' : '' }}">
                <a class="nav-link" href="#">
                    <i class="icon fas fa-users"></i>
                    <span>مشتریان</span>
                    <i class="arrow fas fa-angle-left"></i>
                </a>
                <ul class="submenu">
                    <li>
                        <a href="{{ route('admin.customers.index') }}">
                            <i class="fas fa-list"></i>
                            لیست مشتریان
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.customers.create') }}">
                            <i class="fas fa-user-plus"></i>
                            افزودن مشتری
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.customers.index', ['has_contract' => 'no']) }}">
                            <i class="fas fa-user-times"></i>
                            بدون قرارداد
                        </a>
                    </li>
                </ul>
            </li>

            <!-- Contracts -->
            <li class="nav-item has-submenu {{ request()->routeIs('admin.contracts.*') ? 'open' : '' }}">
                <a class="nav-link" href="#">
                    <i class="icon fas fa-file-contract"></i>
                    <span>قراردادها</span>
                    <i class="arrow fas fa-angle-left"></i>
                </a>
                <ul class="submenu">
                    <li>
                        <a href="{{ route('admin.contracts.index') }}">
                            <i class="fas fa-list"></i>
                            لیست قراردادها
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.contracts.create') }}">
                            <i class="fas fa-plus-circle"></i>
                            قرارداد جدید
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.contracts.expiring-soon') }}">
                            <i class="fas fa-clock"></i>
                            در حال اتمام
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.contract-types.index') }}">
                            <i class="fas fa-cog"></i>
                            انواع قرارداد
                        </a>
                    </li>
                </ul>
            </li>

            <!-- Appointments -->
            <li class="nav-item has-submenu {{ request()->routeIs('admin.appointments.*') ? 'open' : '' }}">
                <a class="nav-link" href="#">
                    <i class="icon fas fa-calendar-alt"></i>
                    <span>نوبت‌دهی</span>
                    <i class="arrow fas fa-angle-left"></i>
                </a>
                <ul class="submenu">
                    <li>
                        <a href="{{ route('admin.appointments.calendar') }}">
                            <i class="fas fa-calendar"></i>
                            تقویم نوبت‌ها
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.appointments.index') }}">
                            <i class="fas fa-list"></i>
                            لیست نوبت‌ها
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.appointments.create') }}">
                            <i class="fas fa-plus"></i>
                            نوبت جدید
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.appointments.index', ['status' => 'pending']) }}">
                            <i class="fas fa-clock"></i>
                            در انتظار تأیید
                        </a>
                    </li>
                </ul>
            </li>

            <!-- Devices -->
            <li class="nav-item has-submenu {{ request()->routeIs('admin.devices.*') ? 'open' : '' }}">
                <a class="nav-link" href="#">
                    <i class="icon fas fa-hdd"></i>
                    <span>دستگاه‌ها</span>
                    <i class="arrow fas fa-angle-left"></i>
                </a>
                <ul class="submenu">
                    <li>
                        <a href="{{ route('admin.devices.index') }}">
                            <i class="fas fa-list"></i>
                            لیست دستگاه‌ها
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.devices.create') }}">
                            <i class="fas fa-plus"></i>
                            افزودن دستگاه
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.devices.needs-maintenance') }}">
                            <i class="fas fa-tools"></i>
                            نیاز به تعمیر
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.maintenance-records.index') }}">
                            <i class="fas fa-history"></i>
                            تاریخچه تعمیرات
                        </a>
                    </li>
                </ul>
            </li>

            <!-- Services -->
            <li class="nav-item {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('admin.services.index') }}">
                    <i class="icon fas fa-cogs"></i>
                    <span>خدمات</span>
                </a>
            </li>

            <!-- Technicians -->
            <li class="nav-item {{ request()->routeIs('admin.technicians.*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('admin.technicians.index') }}">
                    <i class="icon fas fa-user-cog"></i>
                    <span>کارشناسان</span>
                </a>
            </li>

            <!-- Payments -->
            <li class="nav-item has-submenu {{ request()->routeIs('admin.payments.*') ? 'open' : '' }}">
                <a class="nav-link" href="#">
                    <i class="icon fas fa-credit-card"></i>
                    <span>مالی</span>
                    <i class="arrow fas fa-angle-left"></i>
                </a>
                <ul class="submenu">
                    <li>
                        <a href="{{ route('admin.payments.index') }}">
                            <i class="fas fa-list"></i>
                            تراکنش‌ها
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.payments.report') }}">
                            <i class="fas fa-chart-bar"></i>
                            گزارش مالی
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.payments.unpaid-invoices') }}">
                            <i class="fas fa-exclamation-triangle"></i>
                            فاکتورهای معوق
                        </a>
                    </li>
                </ul>
            </li>

            <!-- Reports -->
            <li class="nav-item has-submenu {{ request()->routeIs('admin.reports.*') ? 'open' : '' }}">
                <a class="nav-link" href="#">
                    <i class="icon fas fa-chart-line"></i>
                    <span>گزارش‌ها</span>
                    <i class="arrow fas fa-angle-left"></i>
                </a>
                <ul class="submenu">
                    <li>
                        <a href="{{ route('admin.reports.financial') }}">
                            <i class="fas fa-money-bill-wave"></i>
                            گزارش مالی
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.reports.appointments') }}">
                            <i class="fas fa-calendar-check"></i>
                            گزارش نوبت‌ها
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.reports.contracts') }}">
                            <i class="fas fa-file-signature"></i>
                            گزارش قراردادها
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.reports.technicians') }}">
                            <i class="fas fa-user-tie"></i>
                            عملکرد کارشناسان
                        </a>
                    </li>
                </ul>
            </li>

            <!-- Interactions -->
            <li class="nav-item has-submenu {{ request()->routeIs('admin.interactions.*') || request()->routeIs('admin.documents.*') ? 'open' : '' }}">
                <a class="nav-link" href="#">
                    <i class="icon fas fa-comments"></i>
                    <span>تعاملات</span>
                    <i class="arrow fas fa-angle-left"></i>
                </a>
                <ul class="submenu">
                    <li>
                        <a href="{{ route('admin.interactions.index') }}">
                            <i class="fas fa-history"></i>
                            تاریخچه تعاملات
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.documents.index') }}">
                            <i class="fas fa-folder-open"></i>
                            مدارک و مستندات
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.tickets.index') }}">
                            <i class="fas fa-ticket-alt"></i>
                            تیکت‌های پشتیبانی
                        </a>
                    </li>
                </ul>
            </li>

            <!-- Settings -->
            <li class="nav-item has-submenu {{ request()->routeIs('admin.settings.*') ? 'open' : '' }}">
                <a class="nav-link" href="#">
                    <i class="icon fas fa-cog"></i>
                    <span>تنظیمات</span>
                    <i class="arrow fas fa-angle-left"></i>
                </a>
                <ul class="submenu">
                    <li>
                        <a href="{{ route('admin.settings.index') }}">
                            <i class="fas fa-sliders-h"></i>
                            تنظیمات سیستم
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.branches.index') }}">
                            <i class="fas fa-code-branch"></i>
                            مدیریت شعب
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.settings.update-sms') }}">
                            <i class="fas fa-sms"></i>
                            تنظیمات پیامک
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.settings.backup') }}">
                            <i class="fas fa-database"></i>
                            پشتیبان‌گیری
                        </a>
                    </li>
                </ul>
            </li>
        </ul>
    </nav>

    <!-- Sidebar Footer -->
    <div class="sidebar-footer">
        <div class="system-status">
            <div class="status-indicator online"></div>
            <small>سیستم فعال</small>
        </div>
        <a href="{{ route('logout') }}" class="logout-btn" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="fas fa-sign-out-alt"></i>
            <span>خروج</span>
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    </div>
</aside>

<!-- CSS Styles -->
<style>
    .sidebar {
        width: 280px;
        height: 100vh;
        background: linear-gradient(180deg, #2c3e50 0%, #1a252f 100%);
        color: white;
        position: fixed;
        right: 0;
        top: 0;
        z-index: 1000;
        display: flex;
        flex-direction: column;
        box-shadow: 5px 0 15px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
    }

    .sidebar.collapsed {
        width: 80px;
    }

    .sidebar.collapsed .logo-text,
    .sidebar.collapsed .profile-info,
    .sidebar.collapsed .nav-link span,
    .sidebar.collapsed .arrow,
    .sidebar.collapsed .submenu,
    .sidebar.collapsed .sidebar-footer small,
    .sidebar.collapsed .logout-btn span {
        display: none;
    }

    .sidebar.collapsed .sidebar-toggle {
        transform: rotate(180deg);
    }

    .sidebar.collapsed .nav-link {
        justify-content: center;
        padding: 15px;
    }

    .sidebar.collapsed .sidebar-profile {
        justify-content: center;
        padding: 20px 0;
    }

    /* Logo */
    .sidebar-logo {
        padding: 25px 20px;
        border-bottom: 1px solid rgba(255,255,255,0.1);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .logo-icon {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #3498db, #2ecc71);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        color: white;
    }

    .logo-text {
        margin-right: 15px;
    }

    .logo-text h2 {
        font-size: 18px;
        font-weight: 700;
        margin: 0;
        color: white;
    }

    .logo-text small {
        font-size: 12px;
        color: rgba(255,255,255,0.7);
    }

    .sidebar-toggle {
        background: rgba(255,255,255,0.1);
        border: none;
        color: white;
        width: 35px;
        height: 35px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s;
    }

    .sidebar-toggle:hover {
        background: rgba(255,255,255,0.2);
        transform: rotate(90deg);
    }

    /* Profile */
    .sidebar-profile {
        padding: 25px 20px;
        border-bottom: 1px solid rgba(255,255,255,0.1);
        display: flex;
        align-items: center;
    }

    .profile-avatar {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        overflow: hidden;
        border: 3px solid #3498db;
        margin-left: 15px;
    }

    .profile-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .profile-info h4 {
        font-size: 16px;
        font-weight: 600;
        margin: 0 0 5px 0;
        color: white;
    }

    .profile-info small {
        font-size: 12px;
        color: rgba(255,255,255,0.7);
        background: rgba(52, 152, 219, 0.2);
        padding: 2px 8px;
        border-radius: 4px;
    }

    /* Menu */
    .sidebar-menu {
        flex: 1;
        overflow-y: auto;
        padding: 20px 0;
    }

    .sidebar-menu::-webkit-scrollbar {
        width: 5px;
    }

    .sidebar-menu::-webkit-scrollbar-track {
        background: rgba(255,255,255,0.1);
    }

    .sidebar-menu::-webkit-scrollbar-thumb {
        background: rgba(255,255,255,0.3);
        border-radius: 3px;
    }

    .nav {
        padding: 0;
        margin: 0;
        list-style: none;
    }

    .nav-item {
        margin-bottom: 5px;
    }

    .nav-item.active > .nav-link {
        background: rgba(52, 152, 219, 0.2);
        color: white;
        border-right: 4px solid #3498db;
    }

    .nav-link {
        color: rgba(255,255,255,0.8);
        padding: 15px 25px;
        display: flex;
        align-items: center;
        text-decoration: none;
        transition: all 0.3s;
        position: relative;
        font-size: 14px;
        font-weight: 500;
    }

    .nav-link:hover {
        background: rgba(255,255,255,0.1);
        color: white;
        padding-right: 30px;
    }

    .nav-link .icon {
        font-size: 18px;
        margin-left: 15px;
        width: 24px;
        text-align: center;
    }

    .nav-link span {
        flex: 1;
    }

    .nav-link .arrow {
        transition: transform 0.3s;
        font-size: 14px;
    }

    .has-submenu.open > .nav-link .arrow {
        transform: rotate(-90deg);
    }

    /* Submenu */
    .submenu {
        list-style: none;
        padding: 0;
        margin: 0;
        background: rgba(0,0,0,0.2);
        display: none;
        animation: slideDown 0.3s ease;
    }

    .has-submenu.open > .submenu {
        display: block;
    }

    .submenu a {
        display: flex;
        align-items: center;
        padding: 12px 25px 12px 60px;
        color: rgba(255,255,255,0.7);
        text-decoration: none;
        font-size: 13px;
        transition: all 0.3s;
        border-right: 3px solid transparent;
    }

    .submenu a:hover {
        background: rgba(255,255,255,0.05);
        color: white;
        border-right-color: #2ecc71;
        padding-right: 30px;
    }

    .submenu a i {
        margin-left: 10px;
        font-size: 12px;
    }

    /* Footer */
    .sidebar-footer {
        padding: 20px;
        border-top: 1px solid rgba(255,255,255,0.1);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .system-status {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .status-indicator {
        width: 10px;
        height: 10px;
        border-radius: 50%;
    }

    .status-indicator.online {
        background: #2ecc71;
        box-shadow: 0 0 10px #2ecc71;
    }

    .status-indicator.offline {
        background: #e74c3c;
        box-shadow: 0 0 10px #e74c3c;
    }

    .sidebar-footer small {
        font-size: 12px;
        color: rgba(255,255,255,0.7);
    }

    .logout-btn {
        display: flex;
        align-items: center;
        color: rgba(255,255,255,0.8);
        text-decoration: none;
        padding: 8px 15px;
        border-radius: 6px;
        background: rgba(231, 76, 60, 0.1);
        transition: all 0.3s;
    }

    .logout-btn:hover {
        background: rgba(231, 76, 60, 0.3);
        color: white;
        transform: translateY(-2px);
    }

    .logout-btn i {
        margin-left: 8px;
    }

    /* Animations */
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

    /* Responsive */
    @media (max-width: 768px) {
        .sidebar {
            transform: translateX(100%);
        }

        .sidebar.show {
            transform: translateX(0);
        }

        .sidebar-toggle {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 999;
            background: #2c3e50;
        }
    }
</style>

<!-- JavaScript -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sidebar = document.querySelector('.sidebar');
        const sidebarToggle = document.getElementById('sidebarToggle');
        const submenuToggles = document.querySelectorAll('.has-submenu > .nav-link');

        // Toggle sidebar
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('collapsed');
        });

        // Toggle submenus
        submenuToggles.forEach(toggle => {
            toggle.addEventListener('click', function(e) {
                if (sidebar.classList.contains('collapsed')) {
                    sidebar.classList.remove('collapsed');
                    return;
                }

                e.preventDefault();
                const parent = this.parentElement;
                parent.classList.toggle('open');
            });
        });

        // Close sidebar on mobile when clicking outside
        document.addEventListener('click', function(e) {
            if (window.innerWidth <= 768 &&
                !sidebar.contains(e.target) &&
                !sidebarToggle.contains(e.target)) {
                sidebar.classList.remove('show');
            }
        });

        // Auto close other submenus when opening one
        submenuToggles.forEach(toggle => {
            toggle.addEventListener('click', function() {
                const currentParent = this.parentElement;
                document.querySelectorAll('.has-submenu').forEach(item => {
                    if (item !== currentParent) {
                        item.classList.remove('open');
                    }
                });
            });
        });
    });
</script>
