<?php
/**
 * StudioKiss theme bootstrap.
 */
if (!defined('ABSPATH')) exit;
define('SK_VERSION', '1.0.0');
require_once get_template_directory() . '/inc/content.php';
require_once get_template_directory() . '/inc/setup.php';
require_once get_template_directory() . '/inc/booking.php';

function sk_theme_support() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'comment-form', 'gallery', 'caption', 'style', 'script'));
    add_theme_support('automatic-feed-links');
    register_nav_menus(array('primary' => 'Главное меню', 'footer' => 'Нижнее меню'));
}
add_action('after_setup_theme', 'sk_theme_support');
function sk_assets() {
    wp_enqueue_style('studiokiss', get_stylesheet_uri(), array(), SK_VERSION);
    wp_enqueue_script('studiokiss', get_template_directory_uri() . '/assets/js/main.js', array(), SK_VERSION, true);
}
add_action('wp_enqueue_scripts', 'sk_assets');
function sk_setting($key) {
    $defaults = array(
        'phone' => '+7 (900) 000-00-00',
        'email' => 'hello@studiokiss.example',
        'address' => 'Москва, ул. Студийная, 12',
        'hours' => 'Ежедневно, 10:00–21:00',
        'legal' => 'StudioKiss · фотостудия',
        'vk' => 'https://vk.com/',
        'telegram' => 'https://t.me/',
        'hero_title' => 'Свет, в котором вы — собой.',
        'hero_text' => 'Фотосессии, индивидуальные съёмки и интерьерные пространства для ваших самых важных историй.',
    );
    return get_theme_mod('sk_' . $key, $defaults[$key] ?? '');
}
function sk_customize($wp_customize) {
    $wp_customize->add_section('sk_details', array('title' => 'StudioKiss — контакты и главная', 'priority' => 28));
    foreach (array('phone'=>'Телефон','email'=>'Email','address'=>'Адрес','hours'=>'Часы работы','legal'=>'Реквизиты / информация об организации','vk'=>'Ссылка ВКонтакте','telegram'=>'Ссылка Telegram','hero_title'=>'Заголовок главной','hero_text'=>'Текст главной') as $key=>$label) {
        $sanitize = in_array($key,array('vk','telegram'),true) ? 'esc_url_raw' : ($key==='email'?'sanitize_email':'sanitize_text_field');
        $wp_customize->add_setting('sk_'.$key,array('default'=>sk_setting($key),'sanitize_callback'=>$sanitize));
        $wp_customize->add_control('sk_'.$key,array('label'=>$label,'section'=>'sk_details','type'=>in_array($key,array('vk','telegram'),true)?'url':'text'));
    }
}
add_action('customize_register','sk_customize');
function sk_page_url($slug) {
    $page = get_page_by_path($slug);
    return $page ? get_permalink($page) : home_url('/');
}
function sk_menu_fallback($args = array()) {
    $items = array('home'=>'Главная','about'=>'О нас','gallery'=>'Галерея работ','services'=>'Наши услуги','studios'=>'Интерьерные студии','contacts'=>'Контакты','booking'=>'Заказать мероприятие');
    echo '<ul class="nav-list">';
    foreach ($items as $slug=>$label) {
        echo '<li'.($slug==='booking'?' class="book-nav"':'').'><a href="'.esc_url($slug==='home'?home_url('/'):sk_page_url($slug)).'">'.esc_html($label).'</a></li>';
    }
    echo '</ul>';
}
function sk_menu($location) {
    wp_nav_menu(array('theme_location'=>$location,'container'=>false,'menu_class'=>'nav-list','fallback_cb'=>'sk_menu_fallback','depth'=>1));
}
function sk_phone_href() {
    return preg_replace('/[^+0-9]/','',sk_setting('phone'));
}
function sk_socials() {
    echo '<div class="socials" aria-label="Социальные сети">';
    if (sk_setting('vk')) echo '<a href="'.esc_url(sk_setting('vk')).'" target="_blank" rel="noopener noreferrer" aria-label="ВКонтакте">VK</a>';
    if (sk_setting('telegram')) echo '<a href="'.esc_url(sk_setting('telegram')).'" target="_blank" rel="noopener noreferrer" aria-label="Telegram">TG</a>';
    echo '</div>';
}
function sk_image($post_id, $size='large', $attr=array()) {
    if (has_post_thumbnail($post_id)) return get_the_post_thumbnail($post_id,$size,$attr);
    return '<img src="'.esc_url(get_template_directory_uri().'/assets/images/room-1.jpg').'" alt="'.esc_attr(get_the_title($post_id)).'" loading="lazy">';
}
function sk_price($post_id) {
    $price = (int)get_post_meta($post_id,'_sk_price',true);
    $unit = get_post_meta($post_id,'_sk_unit',true);
    return ($price>0 ? number_format_i18n($price).' ₽' : 'По запросу') . ($price>0 && $unit ? ' / '.$unit : '');
}
function sk_short($post_id) {
    return get_post_meta($post_id,'_sk_short',true) ?: wp_trim_words(wp_strip_all_tags(get_post_field('post_content',$post_id)),18);
}
function sk_card($post_id) {
    $link = get_permalink($post_id);
    ?>
    <article class="card">
        <a class="card-media" href="<?php echo esc_url($link); ?>"><?php echo sk_image($post_id); ?></a>
        <div class="card-body"><h3><a href="<?php echo esc_url($link); ?>"><?php echo esc_html(get_the_title($post_id)); ?></a></h3>
            <p><?php echo esc_html(sk_short($post_id)); ?></p>
            <div class="card-meta"><span class="price"><?php echo esc_html(sk_price($post_id)); ?></span><a class="arrow-link" href="<?php echo esc_url($link); ?>">Подробнее <span aria-hidden="true">→</span></a></div>
        </div>
    </article>
    <?php
}
function sk_work($post_id) {
    $full = get_the_post_thumbnail_url($post_id,'full') ?: get_template_directory_uri().'/assets/images/hero.jpg';
    ?>
    <button class="gallery-item" type="button" data-full="<?php echo esc_url($full); ?>" data-caption="<?php echo esc_attr(get_the_title($post_id)); ?>" aria-label="<?php echo esc_attr('Открыть фотографию: '.get_the_title($post_id)); ?>">
        <?php echo sk_image($post_id,'large'); ?>
        <span class="gallery-caption"><span><?php echo esc_html(get_the_title($post_id)); ?></span><span aria-hidden="true">→</span></span>
    </button>
    <?php
}
function sk_queries($type,$count=-1) {
    return get_posts(array('post_type'=>$type,'post_status'=>'publish','numberposts'=>$count,'orderby'=>array('menu_order'=>'ASC','ID'=>'ASC')));
}
function sk_carousel_controls() {
    echo '<div class="carousel-controls"><button type="button" data-prev aria-label="Предыдущий слайд">←</button><button type="button" data-next aria-label="Следующий слайд">→</button><button type="button" data-pause aria-label="Остановить">Ⅱ</button></div>';
}
function sk_intro($title,$description='') {
    echo '<div class="page-intro"><div class="wrap"><h1>'.esc_html($title).'</h1>';
    if($description) echo '<p>'.esc_html($description).'</p>';
    echo '</div></div>';
}
