<?php get_header(); ?>
<?php while(have_posts()): the_post(); $slug=get_post_field('post_name',get_the_ID()); ?>
<?php if($slug==='about'): ?>
    <?php sk_intro(get_the_title(),'Свет, пространство и внимание к человеку.'); ?>
    <div class="wrap page-content about-layout"><div><?php echo sk_image(get_the_ID(),'large'); ?></div><div class="entry-content"><?php the_content(); ?><a class="btn" href="<?php echo esc_url(sk_page_url('booking')); ?>">Записаться →</a></div></div>
<?php elseif($slug==='gallery'): ?>
    <?php sk_intro(get_the_title(),'Портреты, семейные истории и творческие проекты.'); ?>
    <div class="wrap page-content"><div class="gallery-grid" data-gallery><?php foreach(sk_queries('sk_work') as $work) sk_work($work->ID); ?></div></div>
<?php elseif($slug==='services'): ?>
    <?php sk_intro(get_the_title(),'Выберите подходящий формат съёмки и познакомьтесь с программой.'); ?>
    <div class="wrap page-content"><?php get_template_part('template-parts/services'); ?></div>
<?php elseif($slug==='studios'): ?>
    <?php sk_intro(get_the_title(),'Три пространства с разным характером, светом и оформлением.'); ?>
    <div class="wrap page-content"><div class="cards"><?php foreach(sk_queries('sk_room') as $room) sk_card($room->ID); ?></div></div>
<?php elseif($slug==='booking'): ?>
    <?php sk_intro(get_the_title(),'Оставьте контакты и желаемую дату — администратор уточнит детали.'); ?>
    <div class="wrap page-content booking-layout"><div class="booking-info"><h2>Ваша история начинается здесь.</h2><p>Выберите съёмку или интерьерный зал. Мы обсудим настроение, время и организацию встречи.</p><p><?php echo esc_html(sk_setting('hours')); ?><br><a class="arrow-link" href="tel:<?php echo esc_attr(sk_phone_href()); ?>"><?php echo esc_html(sk_setting('phone')); ?></a></p></div><?php sk_booking_form('booking'); ?></div>
<?php elseif($slug==='contacts'): ?>
    <?php sk_intro(get_the_title(),'Свяжитесь с нами удобным способом.'); ?>
    <div class="wrap page-content contact-layout"><dl class="contact-details">
        <div><dt>Адрес</dt><dd><?php echo esc_html(sk_setting('address')); ?></dd></div>
        <div><dt>Телефон</dt><dd><a href="tel:<?php echo esc_attr(sk_phone_href()); ?>"><?php echo esc_html(sk_setting('phone')); ?></a></dd></div>
        <div><dt>Электронная почта</dt><dd><a href="mailto:<?php echo esc_attr(sk_setting('email')); ?>"><?php echo esc_html(sk_setting('email')); ?></a></dd></div>
        <div><dt>Режим работы</dt><dd><?php echo esc_html(sk_setting('hours')); ?></dd></div>
        <div><dt>Организация</dt><dd><?php echo esc_html(sk_setting('legal')); ?></dd></div>
        <div><dt>Социальные сети</dt><dd><?php sk_socials(); ?></dd></div>
    </dl><div class="contact-panel"><h2>Давайте обсудим съёмку.</h2><p>Отправьте заявку и мы согласуем подходящую дату и программу.</p><a class="btn" href="<?php echo esc_url(sk_page_url('booking')); ?>">Заказать мероприятие →</a></div></div>
<?php else: ?>
    <?php sk_intro(get_the_title()); ?><div class="wrap page-content entry-content"><?php the_content(); ?></div>
<?php endif; ?>
<?php endwhile; get_footer(); ?>
