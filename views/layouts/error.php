<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Error <?= $code ?? 404 ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f5f6fa; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
    </style>
</head>
<body>
    <div class="text-center">
        <h1 class="display-1 fw-bold text-muted"><?= $code ?? 404 ?></h1>
        <p class="lead"><?= htmlspecialchars($message ?? 'Page Not Found') ?></p>
        <a href="<?= View::url('') ?>" class="btn btn-primary">Go Home</a>
    </div>
</body>
</html>
