<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $formTitle ?> <?= $type === 'contracts' ? 'сделки' : 'контакта' ?></title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="container">
    <div class="header">
        <h1><?= $formTitle ?> <?= $type === 'contracts' ? 'сделки' : 'контакта' ?></h1>
        <a href="index.php?type=<?= $type ?>" class="back-link">Назад к списку</a>
    </div>
    <?php if ($type === 'contracts'): ?>
        <?php include 'views/form_contract.php'; ?>
    <?php else: ?>
        <?php include 'views/form_user.php'; ?>
    <?php endif; ?>
</div>
</body>
</html>