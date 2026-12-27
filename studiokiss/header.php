<!doctype html>
<html lang="ru">
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main-content">Перейти к содержимому</a>
<header class="site-header">
    <div class="wrap header-top">
        <div class="header-contact"><a href="tel:<?php echo esc_attr(sk_phone_href()); ?>"><?php echo esc_html(sk_setting('phone')); ?></a><a href="mailto:<?php echo esc_attr(sk_setting('email')); ?>"><?php echo esc_html(sk_setting('email')); ?></a></div>
        <?php sk_socials(); ?>
    </div>
    <div class="wrap header-main">
        <a class="wordmark" href="<?php echo esc_url(home_url('/')); ?>" aria-label="StudioKiss — главная">Studio<span>Kiss.</span></a>
        <button class="menu-trigger" type="button" aria-expanded="false" aria-controls="primary-nav">Меню ☰</button>
        <nav class="site-nav" id="primary-nav" aria-label="Главное меню"><?php sk_menu('primary'); ?></nav>
    </div>
</header>
<main id="main-content">
