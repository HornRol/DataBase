<footer>
    <button type="submit" form="selection" formaction="../create/create.php" name="type" value="edit">Редагувати</button>

    <button type="submit" form="selection" name="type" value="confirm_delete">Видалити</button>

    <a href="../create/create.php">Додати</a>
    
    <div class="pagination">
        <?php if ($page > 1): ?>
            <a href="<?= h(prev_page_url($page, $_GET)) ?>">&laquo; Попередня</a>
        <?php endif; ?>
        
        <span> Сторінка <?= (int)$page ?> з <?= (int)$allpages ?> </span>

        <?php if ($page < $allpages): ?>
            <a href="<?= h(next_page_url($page, $_GET)) ?>">Наступна &raquo;</a>
        <?php endif; ?>
    </div>
</footer>