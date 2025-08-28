<h2>Содержимое</h2>
<?php if ($selectedItem): ?>
    <div class="item-details">
        <?php if ($type === 'contracts'): ?>
            <table>
                <tr><th>ID сделки:</th><td><?= $selectedItem['id'] ?></td></tr>
                <tr><th>Наименование:</th><td><?= htmlspecialchars($selectedItem['name']) ?></td></tr>
                <tr><th>Сумма:</th><td><?= number_format($selectedItem['amount'], 0, ',', ' ') ?></td></tr>
            </table>
            <h3>Привязанные контакты:</h3>
            <?php if ($relatedItems): ?>
                <table class="related-table">
                    <?php foreach ($relatedItems as $user): ?>
                        <tr>
                            <td>id контакта: <?= $user['id'] ?></td>
                            <td><?= htmlspecialchars($user['last_name'] . ' ' . $user['first_name']) ?></td>
                            <td>
                                <a href="index.php?action=unlink&contract_id=<?= $selectedItem['id'] ?>&user_id=<?= $user['id'] ?>"
                                   class="btn-unlink">Отвязать</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php else: ?>
                <p>Нет привязанных контактов</p>
            <?php endif; ?>
            <form method="POST" action="index.php?action=link">
                <input type="hidden" name="contract_id" value="<?= $selectedItem['id'] ?>">
                <select name="user_id" required>
                    <option value="">Выберите контакт</option>
                    <?php foreach ($allUsers as $user): ?>
                        <option value="<?= $user['id'] ?>">
                            <?= htmlspecialchars($user['last_name'] . ' ' . $user['first_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit">Привязать контакт</button>
            </form>
        <?php else: ?>
            <table>
                <tr><th>ID контакта:</th><td><?= $selectedItem['id'] ?></td></tr>
                <tr><th>Имя:</th><td><?= htmlspecialchars($selectedItem['first_name']) ?></td></tr>
                <tr><th>Фамилия:</th><td><?= htmlspecialchars($selectedItem['last_name']) ?></td></tr>
            </table>
            <h3>Привязанные сделки:</h3>
            <?php if ($relatedItems): ?>
                <table class="related-table">
                    <?php foreach ($relatedItems as $contract): ?>
                        <tr>
                            <td>id сделки: <?= $contract['id'] ?></td>
                            <td><?= htmlspecialchars($contract['name']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php else: ?>
                <p>Нет привязанных сделок</p>
            <?php endif; ?>
            <form method="POST" action="index.php?action=link">
                <input type="hidden" name="user_id" value="<?= $selectedItem['id'] ?>">
                <select name="contract_id" required>
                    <option value="">Выберите сделку</option>
                    <?php foreach ($allContracts as $contract): ?>
                        <option value="<?= $contract['id'] ?>">
                            <?= htmlspecialchars($contract['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit">Привязать сделку</button>
            </form>
        <?php endif; ?>
    </div>
<?php else: ?>
    <p>Выберите элемент из списка для просмотра содержимого</p>
<?php endif; ?>
