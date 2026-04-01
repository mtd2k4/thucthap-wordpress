<form role="search" method="get" class="search-form card search-form-card" action="<?php echo esc_url(home_url('/')); ?>">
    <label>
        <span class="screen-reader-text"><?php echo esc_html_x('Tìm kiếm:', 'label', 'dung-shop'); ?></span>
        <input type="search" class="search-field" placeholder="<?php echo esc_attr_x('Nhập từ khóa...', 'placeholder', 'dung-shop'); ?>" value="<?php echo get_search_query(); ?>" name="s">
    </label>
    <button type="submit" class="button button-primary"><?php echo esc_html_x('Tìm', 'submit button', 'dung-shop'); ?></button>
</form>
