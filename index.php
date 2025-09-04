<?php get_header(); ?>

<div id="primary" class="content-area">
    <main id="main" class="site-main" role="main">
        <?php
        if ( have_posts() ) :
            while ( have_posts() ) : the_post();
                // Đây là The Loop
                // Hiển thị tiêu đề bài viết
                the_title( '<h1>', '</h1>' );
                // Hiển thị nội dung bài viết
                the_content();
            endwhile;
        else :
            echo 'Không tìm thấy bài viết nào.';
        endif;
        ?>
    </main>
</div>

<?php get_footer(); ?>