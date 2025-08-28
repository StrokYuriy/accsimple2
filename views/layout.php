<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>База знаний</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="container">
    <div class="header">
        <h1>База знаний</h1>
    </div>
    <div class="content">
        <?php include 'views/menu.php'; ?>
        <div class="main-content">
            <div class="list-panel">
                <?php include 'views/list.php'; ?>
            </div>
            <div class="content-panel">
                <?php include 'views/content.php'; ?>
            </div>
        </div>
    </div>
</div>
</body>
</html>