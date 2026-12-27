<?php get_header(); sk_intro(is_search()?'Поиск':'StudioKiss'); ?>
<div class="wrap page-content">
<?php if(have_posts()): ?>
    <div class="cards"><?php while(have_posts()):the_post(); ?><article class="card"><a class="card-media" href="<?php the_permalink(); ?>"><?php echo sk_image(get_the_ID()); ?></a><div class="card-body"><h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3><?php the_excerpt(); ?></div></article><?php endwhile; ?></div>
    <?php the_posts_pagination(); ?>
<?php else: ?><p class="empty">Ничего не найдено.</p><?php endif; ?>
</div>
<?php get_footer(); ?>
