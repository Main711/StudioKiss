<?php get_header(); while(have_posts()): the_post(); $type=get_post_type(); $id=get_the_ID(); ?>
<?php if(in_array($type,array('sk_service','sk_room'),true)): ?>
    <?php sk_intro(get_the_title(),sk_short($id)); ?>
    <div class="wrap page-content detail-layout"><div><?php echo sk_image($id,'full'); ?></div><div class="entry-content"><p class="price"><?php echo esc_html(sk_price($id)); ?></p><?php the_content(); ?><a class="btn" href="<?php echo esc_url(add_query_arg('event',($type==='sk_service'?'service-':'room-').$id,sk_page_url('booking'))); ?>">Заказать мероприятие →</a></div></div>
<?php elseif($type==='sk_work'): ?>
    <?php sk_intro(get_the_title()); ?><div class="wrap page-content detail-layout"><?php echo sk_image($id,'full'); ?><div class="entry-content"><?php the_content(); ?><a class="arrow-link" href="<?php echo esc_url(sk_page_url('gallery')); ?>">← В галерею</a></div></div>
<?php else: ?>
    <?php sk_intro(get_the_title()); ?><div class="wrap page-content entry-content"><?php the_content(); ?></div>
<?php endif; ?>
<?php endwhile; get_footer(); ?>
