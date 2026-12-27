<?php get_header(); ?>
<?php $home_id=get_queried_object_id(); ?>
<section class="hero">
    <div class="wrap">
        <div class="hero-grid">
            <div class="hero-copy">
                <p class="kicker">Фотостудия StudioKiss</p>
                <h1><?php if(sk_setting('hero_title')==='Свет, в котором вы — собой.'): ?>Свет, в котором вы — <em>собой.</em><?php else: echo esc_html(sk_setting('hero_title')); endif; ?></h1>
                <p><?php echo esc_html(sk_setting('hero_text')); ?></p>
                <div class="hero-actions"><a class="btn" href="#booking-form">Записаться на съёмку <span aria-hidden="true">→</span></a><a class="arrow-link" href="<?php echo esc_url(sk_page_url('gallery')); ?>">Смотреть работы <span aria-hidden="true">→</span></a></div>
            </div>
            <div class="hero-media">
                <?php if(has_post_thumbnail($home_id)): echo sk_image($home_id,'full',array('loading'=>'eager','fetchpriority'=>'high')); else: ?>
                    <img src="<?php echo esc_url(get_template_directory_uri().'/assets/images/hero.jpg'); ?>" alt="Портрет в тёплом студийном свете" fetchpriority="high">
                <?php endif; ?>
            </div>
        </div>
        <div class="hero-note"><span>Портреты · Семейные истории · Коммерческая съёмка</span><span>Москва</span></div>
    </div>
</section>
<div class="wrap quick-nav" aria-label="Быстрая навигация">
    <a href="<?php echo esc_url(sk_page_url('about')); ?>">О нас <span>→</span></a>
    <a href="<?php echo esc_url(sk_page_url('services')); ?>">Наши услуги <span>→</span></a>
    <a href="<?php echo esc_url(sk_page_url('contacts')); ?>">Контакты <span>→</span></a>
</div>
<section class="section">
    <div class="wrap">
        <div class="section-head"><div><p class="kicker">Портфолио</p><h2>Галерея работ</h2></div><a class="arrow-link" href="<?php echo esc_url(sk_page_url('gallery')); ?>">Вся галерея →</a></div>
        <?php $works=sk_queries('sk_work',8); if($works): ?>
        <div class="carousel" data-carousel data-autoplay="true" data-gallery>
            <div class="carousel-track"><?php foreach($works as $work): ?><div><?php sk_work($work->ID); ?></div><?php endforeach; ?></div>
            <div class="section-head"><p>Нажмите на фотографию, чтобы рассмотреть её.</p><?php sk_carousel_controls(); ?></div>
        </div>
        <?php else: ?><p class="empty">Галерея пока не содержит фотографий.</p><?php endif; ?>
    </div>
</section>
<section class="section">
    <div class="wrap">
        <div class="section-head"><div><p class="kicker">Съёмки</p><h2>Наши услуги</h2></div><a class="arrow-link" href="<?php echo esc_url(sk_page_url('services')); ?>">Все услуги →</a></div>
        <div class="cards"><?php foreach(sk_queries('sk_service',3) as $service) sk_card($service->ID); ?></div>
    </div>
</section>
<section class="section">
    <div class="wrap">
        <div class="section-head"><div><p class="kicker">Пространства</p><h2>Интерьерные студии</h2></div><a class="arrow-link" href="<?php echo esc_url(sk_page_url('studios')); ?>">Все залы →</a></div>
        <div class="carousel room-carousel" data-carousel data-autoplay="true">
            <div class="carousel-track"><?php foreach(sk_queries('sk_room') as $room) sk_card($room->ID); ?></div>
            <div class="section-head"><p>Выберите пространство под вашу идею.</p><?php sk_carousel_controls(); ?></div>
        </div>
    </div>
</section>
<section class="section booking-band">
    <div class="wrap booking-layout">
        <div class="booking-info"><p class="kicker">Запись</p><h2>Заказать мероприятие</h2><p>Расскажите о вашей идее — мы подберём зал, удобное время и формат съёмки.</p><p>Или позвоните нам: <a class="arrow-link" href="tel:<?php echo esc_attr(sk_phone_href()); ?>"><?php echo esc_html(sk_setting('phone')); ?></a></p></div>
        <?php sk_booking_form('home'); ?>
    </div>
</section>
<?php get_footer(); ?>
