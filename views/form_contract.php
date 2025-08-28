<form method="POST" action="<?= $formAction ?>" class="form-container">
    <div class="form-group">
        <label for="name">Наименование:*</label>
        <input type="text" id="name" name="name"
               value="<?= $item ? htmlspecialchars($item['name']) : '' ?>"
               required>
    </div>
    <div class="form-group">
        <label for="amount">Сумма:</label>
        <input type="number" id="amount" name="amount"
               value="<?= $item ? $item['amount'] : '' ?>"
               step="0.01">
    </div>
    <div class="form-actions">
        <button type="submit" class="btn">
            <?= $item ? 'Сохранить' : 'Создать' ?>
        </button>
        <a href="index.php?type=contracts<?= $item ? '&id=' . $item['id'] : '' ?>"
           class="btn-cancel">Отмена</a>
    </div>
</form>