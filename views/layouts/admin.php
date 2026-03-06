<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Admin') ?> - Vyabari</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root { --sidebar-width: 260px; --primary: #667eea; --primary-dark: #764ba2; }
        body { font-family: 'Segoe UI', sans-serif; background: #f5f6fa; }
        .sidebar { width: var(--sidebar-width); background: linear-gradient(180deg, #2c3e50 0%, #1a252f 100%); min-height: 100vh; position: fixed; left: 0; top: 0; z-index: 100; transition: transform .3s; }
        .sidebar-brand { padding: 1.5rem; color: white; text-align: center; border-bottom: 1px solid rgba(255,255,255,.1); }
        .sidebar-brand h4 { margin: 0; font-weight: 700; }
        .sidebar-nav { padding: 1rem 0; }
        .sidebar-nav .nav-link { color: rgba(255,255,255,.7); padding: .75rem 1.5rem; display: flex; align-items: center; gap: .75rem; transition: all .2s; border-left: 3px solid transparent; }
        .sidebar-nav .nav-link:hover, .sidebar-nav .nav-link.active { color: white; background: rgba(255,255,255,.08); border-left-color: var(--primary); }
        .sidebar-nav .nav-link i { font-size: 1.1rem; width: 24px; text-align: center; }
        .sidebar-divider { border-top: 1px solid rgba(255,255,255,.1); margin: .5rem 1.5rem; }
        .main-content { margin-left: var(--sidebar-width); padding: 0; }
        .top-bar { background: white; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 4px rgba(0,0,0,.05); position: sticky; top: 0; z-index: 50; }
        .page-content { padding: 2rem; }
        .stat-card { border-radius: 12px; border: none; box-shadow: 0 2px 12px rgba(0,0,0,.06); transition: transform .2s; }
        .stat-card:hover { transform: translateY(-2px); }
        .stat-card .stat-icon { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; }
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <h4><i class="bi bi-coin"></i> Vyabari</h4>
            <small class="text-white-50">Admin Panel</small>
        </div>
        <nav class="sidebar-nav">
            <a href="<?= View::url('admin/dashboard') ?>" class="nav-link <?= strpos($_GET['route'] ?? '', 'admin/dashboard') !== false || ($_GET['route'] ?? '') === 'admin' ? 'active' : '' ?>">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a href="<?= View::url('admin/users') ?>" class="nav-link <?= strpos($_GET['route'] ?? '', 'admin/users') !== false ? 'active' : '' ?>">
                <i class="bi bi-people"></i> Users
            </a>
            <a href="<?= View::url('admin/kuri') ?>" class="nav-link <?= strpos($_GET['route'] ?? '', 'admin/kuri') !== false ? 'active' : '' ?>">
                <i class="bi bi-collection"></i> Kuri Management
            </a>
            <div class="sidebar-divider"></div>
            <a href="<?= View::url('admin/payments') ?>" class="nav-link <?= strpos($_GET['route'] ?? '', 'admin/payments') !== false ? 'active' : '' ?>">
                <i class="bi bi-cash-stack"></i> Payments
            </a>
            <a href="<?= View::url('admin/payments/dues') ?>" class="nav-link <?= strpos($_GET['route'] ?? '', 'payments/dues') !== false ? 'active' : '' ?>">
                <i class="bi bi-exclamation-triangle"></i> Payment Dues
            </a>
            <div class="sidebar-divider"></div>
            <a href="<?= View::url('admin/accounts') ?>" class="nav-link <?= strpos($_GET['route'] ?? '', 'admin/accounts') !== false ? 'active' : '' ?>">
                <i class="bi bi-journal-text"></i> Accounts
            </a>
            <a href="<?= View::url('admin/ledger') ?>" class="nav-link <?= strpos($_GET['route'] ?? '', 'admin/ledger') !== false ? 'active' : '' ?>">
                <i class="bi bi-book"></i> Ledger
            </a>
            <a href="<?= View::url('admin/journal') ?>" class="nav-link <?= strpos($_GET['route'] ?? '', 'admin/journal') !== false ? 'active' : '' ?>">
                <i class="bi bi-journal-bookmark"></i> Journal
            </a>
            <div class="sidebar-divider"></div>
            <a href="<?= View::url('admin/meetings') ?>" class="nav-link <?= strpos($_GET['route'] ?? '', 'admin/meetings') !== false ? 'active' : '' ?>">
                <i class="bi bi-calendar-event"></i> Meetings
            </a>
            <a href="<?= View::url('admin/announcements') ?>" class="nav-link <?= strpos($_GET['route'] ?? '', 'admin/announcements') !== false ? 'active' : '' ?>">
                <i class="bi bi-megaphone"></i> Announcements
            </a>
            <a href="<?= View::url('admin/notifications') ?>" class="nav-link <?= strpos($_GET['route'] ?? '', 'admin/notifications') !== false ? 'active' : '' ?>">
                <i class="bi bi-bell"></i> Notifications
            </a>
            <div class="sidebar-divider"></div>
            <a href="<?= View::url('admin/reports') ?>" class="nav-link <?= strpos($_GET['route'] ?? '', 'admin/reports') !== false ? 'active' : '' ?>">
                <i class="bi bi-graph-up"></i> Reports
            </a>
            <div class="sidebar-divider"></div>
            <a href="<?= View::url('logout') ?>" class="nav-link text-danger">
                <i class="bi bi-box-arrow-left"></i> Logout
            </a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="top-bar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-link d-md-none p-0" onclick="document.getElementById('sidebar').classList.toggle('show')">
                    <i class="bi bi-list fs-4"></i>
                </button>
                <h5 class="mb-0"><?= htmlspecialchars($pageTitle ?? 'Dashboard') ?></h5>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="text-muted"><i class="bi bi-person-circle"></i> <?= htmlspecialchars(Auth::user()['name'] ?? 'Admin') ?></span>
            </div>
        </div>

        <div class="page-content">
            <?php if ($success = View::flash('success')): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle"></i> <?= htmlspecialchars($success) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if ($error = View::flash('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-circle"></i> <?= htmlspecialchars($error) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php View::render($content_view, get_defined_vars()); ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Close sidebar on mobile when clicking outside
        document.addEventListener('click', function(e) {
            const sidebar = document.getElementById('sidebar');
            if (window.innerWidth <= 768 && sidebar.classList.contains('show') && !sidebar.contains(e.target)) {
                sidebar.classList.remove('show');
            }
        });
    </script>
</body>
</html>
