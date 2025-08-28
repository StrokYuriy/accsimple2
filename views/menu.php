<div class="menu">
    <h2>Меню</h2>
    <ul>
        <li><a href="index.php?type=contracts" class="<?= $type === 'contracts' ? 'active' : '' ?>">Сделки</a></li>
        <li><a href="index.php?type=users" class="<?= $type === 'users' ? 'active' : '' ?>">Контакты</a></li>
    </ul>
    <div class="create-buttons">
        <?php if ($type === 'contracts'): ?>
            <a href="index.php?action=create&type=contracts" class="btn">Новая сделка</a>
        <?php else: ?>
            <a href="index.php?action=create&type=users" class="btn">Новый контакт</a>
        <?php endif; ?>
    </div>
</div>