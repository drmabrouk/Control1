<div class="pagination">
    <?php if ($total_pages > 1): ?>
        <button class="page-numbers prev <?php echo $current_page <= 1 ? 'disabled' : ''; ?>" data-page="<?php echo $current_page - 1; ?>">السابق</button>

        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <?php if ($i == 1 || $i == $total_pages || ($i >= $current_page - 2 && $i <= $current_page + 2)): ?>
                <button class="page-numbers <?php echo $i == $current_page ? 'current' : ''; ?>" data-page="<?php echo $i; ?>"><?php echo $i; ?></button>
            <?php elseif ($i == $current_page - 3 || $i == $current_page + 3): ?>
                <span class="dots">...</span>
            <?php endif; ?>
        <?php endfor; ?>

        <button class="page-numbers next <?php echo $current_page >= $total_pages ? 'disabled' : ''; ?>" data-page="<?php echo $current_page + 1; ?>">التالي</button>

        <div class="page-jump">
            <span>انتقل إلى صفحة:</span>
            <input type="number" id="page-jump-input" min="1" max="<?php echo $total_pages; ?>" value="<?php echo $current_page; ?>" />
        </div>
    <?php endif; ?>
</div>
