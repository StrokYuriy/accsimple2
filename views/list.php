<h2>Список</h2>
<ul>
    <?php foreach ($items as $item): ?>
        <li>
            <a href="index.php?type=<?= $type ?>&id=<?= $item['id'] ?>"
               class="<?= $id == $item['id'] ? 'active' : '' ?>">
                <?php if ($type === 'contracts'): ?>
                    <?= htmlspecialchars($item['name']) ?>
                <?php else: ?>
                    <?= htmlspecialchars($item['last_name'] . ' ' . $item['first_name']) ?>
                <?php endif; ?>
            </a>
            <div class="item-actions">
                <a href="index.php?action=edit&type=<?= $type ?>&id=<?= $item['id'] ?>" class="btn-edit">✏️</a>
                <a href="index.php?action=delete&type=<?= $type ?>&id=<?= $item['id'] ?>"
                   class="btn-delete" onclick="return confirm('Удалить?')">❌</a>
            </div>
        </li>
    <?php endforeach; ?>
</ul>