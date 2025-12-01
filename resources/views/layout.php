<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Fanimation') ?> - Fanimation</title>
    <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body>
<div class="app-shell">
    <?php include __DIR__ . '/partials/header.php'; ?>
    
    <main>
        <?= $content ?? '' ?>
    </main>
    
    <?php include __DIR__ . '/partials/footer.php'; ?>
    
    <div class="bottom-ticker">
        <div class="ticker-track" id="bottomTicker" data-i18n-key="ticker.loading">
            Đang tải dữ liệu...
        </div>
    </div>
</div>

<?php if (isset($initialData)): ?>
<script>
    window.__INITIAL_DATA__ = <?= json_encode($initialData, JSON_UNESCAPED_UNICODE) ?>;
</script>
<?php endif; ?>

<script src="/assets/js/app.js" type="module"></script>
<?php if (isset($additionalScripts)): ?>
    <?= $additionalScripts ?>
<?php endif; ?>
</body>
</html>
