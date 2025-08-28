<form method="POST" action="<?= $formAction ?>" class="form-container">
    <div class="form-group">
        <label for="first_name">Имя:*</label>
        <input type="text" id="first_name" name="first_name"
               value="<?= $item ? htmlspecialchars($item['first_name']) : '' ?>"
               required>
    </div>
    <div class="form-group">
        <label for="last_name">Фамилия:*</label>
        <input type="text" id="last_name" name="last_name"
               value="<?= $item ? htmlspecialchars($item['last_name']) : '' ?>"
               required>
    </div>
    <div class="form-actions">
        <button type="submit" class="btn">
            <?= $item ? 'Сохранить' : 'Создать' ?>
        </button>
        <a href="index.php?type=users<?= $item ? '&id=' . $item['id'] : '' ?>"
           class="btn-cancel">Отмена</a>
    </div>
</form>