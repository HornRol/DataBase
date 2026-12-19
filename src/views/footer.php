<footer>
    <button type="submit" form="student" formaction="create.php" name="type" value="edit">Редагувати</button>

    <button type="submit" form="student" formaction="student.php" name="type" value="confirm_delete">Видалити</button>

    <a href="create.php">Додати</a>
    
    <div style="margin-top: 15px;">
        <?php if ($page > 1): ?>
            <button type="button"
                onclick="window.location.href='<?= h(prev_page_url($page, $_GET)) ?>'">&laquo; Попередня
            </button>
        <?php endif; ?>
        
        <span> Сторінка <?= (int)$page ?> з <?= (int)$allpages ?> </span>

        <?php if ($page < $allpages): ?>
            <button type="button"
                onclick="window.location.href='<?= h(next_page_url($page, $_GET)) ?>'"> Наступна &raquo;
            </button>
        <?php endif; ?>
    </div>
</footer>