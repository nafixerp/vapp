<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?= htmlspecialchars($pageTitle ?? 'Vyabari') ?></title>
    <link rel="manifest" href="<?= View::url('manifest.json') ?>">
    <meta name="theme-color" content="#667eea">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root { --primary: #667eea; --primary-dark: #764ba2; }
        body { font-family: 'Segoe UI', sans-serif; background: #f5f6fa; padding-bottom: 80px; }
        .mobile-header { background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%); color: white; padding: 1rem; position: sticky; top: 0; z-index: 50; }
        .mobile-header h5 { margin: 0; font-weight: 600; }
        .bottom-nav { position: fixed; bottom: 0; left: 0; right: 0; background: white; display: flex; box-shadow: 0 -2px 10px rgba(0,0,0,.1); z-index: 100; }
        .bottom-nav a { flex: 1; text-align: center; padding: .5rem .25rem; color: #666; text-decoration: none; font-size: .7rem; display: flex; flex-direction: column; align-items: center; gap: .15rem; }
        .bottom-nav a.active { color: var(--primary); }
        .bottom-nav a i { font-size: 1.3rem; }
        .mobile-card { border-radius: 12px; border: none; box-shadow: 0 2px 8px rgba(0,0,0,.06); margin-bottom: 1rem; }
        .badge-pending { background: #ffeaa7; color: #d63031; }
        .amount-large { font-size: 1.5rem; font-weight: 700; }
        .page-content { padding: 1rem; max-width: 480px; margin: 0 auto; }
    </style>
</head>
<body>
    <!-- Mobile Header -->
    <div class="mobile-header d-flex justify-content-between align-items-center">
        <h5><i class="bi bi-coin"></i> <?= htmlspecialchars($pageTitle ?? 'Vyabari') ?></h5>
        <div class="d-flex gap-2">
            <?php
            $unreadCount = 0;
            if (Auth::check()) {
                require_once __DIR__ . '/../../services/NotificationService.php';
                $unreadCount = NotificationService::getUnreadCount(Auth::id());
            }
            ?>
            <a href="<?= View::url('user/notifications') ?>" class="text-white position-relative">
                <i class="bi bi-bell fs-5"></i>
                <?php if ($unreadCount > 0): ?>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:.6rem"><?= $unreadCount ?></span>
                <?php endif; ?>
            </a>
        </div>
    </div>

    <!-- Content -->
    <div class="page-content">
        <?php if ($success = View::flash('success')): ?>
            <div class="alert alert-success alert-dismissible fade show py-2">
                <small><i class="bi bi-check-circle"></i> <?= htmlspecialchars($success) ?></small>
                <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($error = View::flash('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show py-2">
                <small><i class="bi bi-exclamation-circle"></i> <?= htmlspecialchars($error) ?></small>
                <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php View::render($content_view, get_defined_vars()); ?>
    </div>

    <!-- Bottom Navigation -->
    <?php $currentRoute = $_GET['route'] ?? ''; ?>
    <div class="bottom-nav">
        <a href="<?= View::url('user/dashboard') ?>" class="<?= $currentRoute === 'user' || $currentRoute === 'user/dashboard' ? 'active' : '' ?>">
            <i class="bi bi-house"></i> Home
        </a>
        <a href="<?= View::url('user/kuri') ?>" class="<?= strpos($currentRoute, 'user/kuri') !== false ? 'active' : '' ?>">
            <i class="bi bi-collection"></i> My Kuri
        </a>
        <a href="<?= View::url('user/payments') ?>" class="<?= strpos($currentRoute, 'user/pay') !== false ? 'active' : '' ?>">
            <i class="bi bi-cash-stack"></i> Payments
        </a>
        <a href="<?= View::url('user/ledger') ?>" class="<?= strpos($currentRoute, 'user/ledger') !== false ? 'active' : '' ?>">
            <i class="bi bi-book"></i> Ledger
        </a>
        <a href="<?= View::url('user/profile') ?>" class="<?= strpos($currentRoute, 'user/profile') !== false ? 'active' : '' ?>">
            <i class="bi bi-person"></i> Profile
        </a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Register service worker for PWA
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('<?= View::url('sw.js') ?>');
        }
    </script>
</body>
</html>
