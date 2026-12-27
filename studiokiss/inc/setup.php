<?php
if (!defined('ABSPATH')) exit;

/** Copy original local assets into the media library; reuse already imported files. */
function sk_import_image($file,$title) {
    $existing=get_posts(array('post_type'=>'attachment','post_status'=>'inherit','numberposts'=>1,'meta_key'=>'_sk_asset','meta_value'=>$file));
    if($existing) return $existing[0]->ID;
    $path=get_template_directory().'/assets/images/'.$file;
    if(!is_readable($path)) return 0;
    $upload=wp_upload_bits($file,null,file_get_contents($path));
    if(!empty($upload['error'])) return 0;
    $id=wp_insert_attachment(array('post_mime_type'=>'image/jpeg','post_title'=>$title,'post_status'=>'inherit'),$upload['file'],0,true);
    if(is_wp_error($id)) return 0;
    require_once ABSPATH.'wp-admin/includes/image.php';
    $metadata=wp_generate_attachment_metadata($id,$upload['file']);
    if(is_array($metadata)) wp_update_attachment_metadata($id,$metadata);
    update_post_meta($id,'_wp_attachment_image_alt',$title);
    update_post_meta($id,'_sk_asset',$file);
    return $id;
}
function sk_seed_post($type,$slug,$title,$content,$order,$file='',$price=0,$unit='',$short='',$cat='') {
    $existing=get_page_by_path($slug,OBJECT,$type);
    if($existing) return $existing->ID;
    $id=wp_insert_post(array('post_type'=>$type,'post_name'=>$slug,'post_title'=>$title,'post_content'=>$content,'post_status'=>'publish','menu_order'=>$order),true);
    if(is_wp_error($id)) return 0;
    if($file && ($image=sk_import_image($file,$title))) set_post_thumbnail($id,$image);
    if(in_array($type,array('sk_service','sk_room'),true)) {
        update_post_meta($id,'_sk_price',$price);
        update_post_meta($id,'_sk_unit',$unit);
        update_post_meta($id,'_sk_short',$short);
    }
    if($cat) wp_set_object_terms($id,$cat,'sk_service_category');
    return $id;
}
function sk_setup_site() {
    if(get_option('sk_setup_complete')) return;
    if(!add_option('sk_setup_lock',time(),'','no')) {
        if((int)get_option('sk_setup_lock')>time()-300) return;
        delete_option('sk_setup_lock');
        if(!add_option('sk_setup_lock',time(),'','no')) return;
    }
    try {
    if(!post_type_exists('sk_service')) sk_register_content();
    $pages=array(
        'home'=>array('Главная','', 'hero.jpg'),
        'about'=>array('О нас','<p>StudioKiss — пространство для живых, внимательных и выразительных фотографий. Мы объединили светлые интерьерные залы и команду, которая помогает подготовиться к съёмке, найти удачный свет и сохранить настоящие эмоции.</p><h2>Съёмка как встреча</h2><p>Мы работаем с индивидуальными портретами, семейными историями, парами и коммерческими проектами. Перед съёмкой обсуждаем настроение, образ и желаемый результат, а в день встречи берём техническую часть на себя.</p><p>В студии есть естественный свет, циклорама, гримёрная зона и съёмочное оборудование. Вы можете выбрать готовую программу или арендовать зал для собственной идеи.</p>','room-5.jpg'),
        'gallery'=>array('Галерея работ','', ''),
        'booking'=>array('Заказать мероприятие','', ''),
        'services'=>array('Наши услуги','', ''),
        'studios'=>array('Интерьерные студии','', ''),
        'contacts'=>array('Контакты','', ''),
    );
    $page_ids=array();$order=0;
    foreach($pages as $slug=>$v) $page_ids[$slug]=sk_seed_post('page',$slug,$v[0],$v[1],$order++,$v[2]);
    $services=array(
        array('portrait','Индивидуальный портрет','<p>Персональная фотосессия в одном из залов студии. Вместе подбираем настроение, свет и несколько образов. Фотограф помогает с позированием и направляет процесс без суеты.</p><p>В программе: консультация, 60 минут съёмки, подбор и обработка фотографий.</p>','work-0.jpg',6500,'съёмка','Портретная съёмка с вниманием к деталям и вашему характеру.','Портрет'),
        array('lovestory','Love Story','<p>История вашей пары в естественном движении. Спокойная атмосфера и свет помогают получить живые кадры, без жёстких постановок.</p><p>В программе: подбор зала, 60–90 минут съёмки, обработанная серия фотографий.</p>','work-1.jpg',8500,'съёмка','Романтическая серия для двоих без искусственных поз.','Семья и пары'),
        array('family','Семейная съёмка','<p>Семейная фотосессия для родителей и детей. Подбираем удобный зал и время, оставляем место спонтанным эмоциям.</p><p>В программе: 60 минут съёмки, помощь с выбором одежды, серия обработанных кадров.</p>','work-4.jpg',9500,'съёмка','Тёплые кадры всей семьи в уютном интерьерном зале.','Семья и пары'),
        array('brand','Съёмка для брендов','<p>Контент для каталога, сайта и социальных сетей. Продумываем визуальный язык, свет и композицию, чтобы подчеркнуть характер продукта.</p><p>Объём работ и срок обработки согласовываются заранее.</p>','work-3.jpg',12000,'съёмка','Предметная и имиджевая фотография для вашего бренда.','Коммерция'),
        array('wedding','Свадебная история','<p>Индивидуальная студийная программа для молодожёнов. Помогаем подобрать интерьер и выразительные детали, сохраняя атмосферу дня.</p><p>В программу входит консультация и до двух часов съёмки.</p>','work-5.jpg',15000,'съёмка','Элегантные студийные кадры для особенного дня.','Семья и пары'),
        array('business','Деловой портрет','<p>Профессиональный портрет для сайта, резюме или личного бренда. Снимаем варианты с нейтральным светом и минималистичным фоном.</p><p>В программу входит 45 минут съёмки и обработка выбранных кадров.</p>','work-2.jpg',5500,'съёмка','Современный портрет для профессионального профиля.','Портрет'),
    );
    foreach($services as $i=>$v) sk_seed_post('sk_service',$v[0],$v[1],$v[2],$i,$v[3],$v[4],$v[5],$v[6],$v[7]);
    $rooms=array(
        array('atelier','Atelier','<p>Светлый интерьер с классическими молдингами, большими окнами и нейтральным декором. Подходит для портретов, семейных и свадебных съёмок.</p><p>Оборудование: естественный свет, кресла, мобильный фон, отражатель.</p>','room-0.jpg',1800,'час','Классическая архитектура, мягкий дневной свет и светлые тона.'),
        array('loft','Loft','<p>Просторный зал с панорамными заводскими окнами и спокойной фактурной отделкой. Для fashion-съёмок, портретов и контента брендов.</p><p>Оборудование: импульсный свет, стойки, несколько нейтральных фонов.</p>','room-1.jpg',2000,'час','Урбанистичные формы, высокие потолки и выразительные тени.'),
        array('white','White','<p>Белая циклорама, чистые линии, универсальное освещение. Хорошо подходит для каталога, коммерческой фотографии и минималистичных портретов.</p><p>Оборудование: циклорама, студийные источники света и стойки.</p>','room-2.jpg',2200,'час','Чистое белое пространство для любого творческого проекта.'),
    );
    foreach($rooms as $i=>$v) sk_seed_post('sk_room',$v[0],$v[1],$v[2],$i,$v[3],$v[4],$v[5],$v[6]);
    $works=array('Мягкий свет','Вместе','Чёрное и белое','Предметная композиция','Семейная история','Свадебный портрет','Тихий час','Личный портрет','Цветы и свет','Две истории','Фактура','Встреча');
    foreach($works as $i=>$title) sk_seed_post('sk_work','frame-'.($i+1),$title,'',$i,'work-'.$i.'.jpg');
    if($page_ids['home'] && !get_option('page_on_front')) {
        update_option('show_on_front','page');update_option('page_on_front',$page_ids['home']);
    }
    if(in_array(get_option('blogname'),array('My WordPress Website','WordPress','My WordPress Site'),true)) {
        update_option('blogname','StudioKiss');
        if(!get_option('WPLANG')) update_option('WPLANG','ru_RU');
    }
    $menu_name='StudioKiss — навигация';$menu=wp_get_nav_menu_object($menu_name);
    $menu_id=$menu ? $menu->term_id : wp_create_nav_menu($menu_name);
    if(!is_wp_error($menu_id)) {
        if(!wp_get_nav_menu_items($menu_id)) {
            foreach(array('home','about','gallery','services','studios','contacts','booking') as $slug) {
                if(!$page_ids[$slug]) continue;
                wp_update_nav_menu_item($menu_id,0,array('menu-item-title'=>$pages[$slug][0],'menu-item-object'=>'page','menu-item-object-id'=>$page_ids[$slug],'menu-item-type'=>'post_type','menu-item-status'=>'publish','menu-item-classes'=>$slug==='booking'?'book-nav':''));
            }
        }
        $locations=get_theme_mod('nav_menu_locations',array());
        if(empty($locations['primary'])) $locations['primary']=$menu_id;
        if(empty($locations['footer'])) $locations['footer']=$menu_id;
        set_theme_mod('nav_menu_locations',$locations);
    }
    if(!get_option('permalink_structure')) update_option('permalink_structure','/%postname%/');
    flush_rewrite_rules(false);
    update_option('sk_setup_complete',1);
    } finally {delete_option('sk_setup_lock');}
}
add_action('after_switch_theme','sk_setup_site');
function sk_maybe_setup_site() {
    if(!get_option('sk_setup_complete') && !wp_installing()) sk_setup_site();
}
add_action('init','sk_maybe_setup_site',99);

function sk_setup_admin() {
    add_theme_page('Настройка StudioKiss','StudioKiss','manage_options','studiokiss-setup','sk_setup_admin_page');
}
add_action('admin_menu','sk_setup_admin');
function sk_setup_admin_page() {
    if(!current_user_can('manage_options')) return;
    ?>
    <div class="wrap"><h1>StudioKiss</h1>
    <p>Управляйте страницами, услугами, залами и галереей через соответствующие разделы WordPress. Стоимость и краткое описание задаются в карточках услуг и залов; изображение — через «Изображение записи».</p>
    <p>Контакты и ссылки на социальные сети доступны в разделе <a href="<?php echo esc_url(admin_url('customize.php')); ?>">Внешний вид → Настроить</a>. Входящие сообщения — в разделе «Заявки StudioKiss».</p>
    <?php if(!get_option('sk_setup_complete')): ?>
       <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>"><?php wp_nonce_field('sk_setup','sk_setup_nonce'); ?><input type="hidden" name="action" value="sk_setup"><button class="button button-primary">Создать начальное содержимое</button></form>
    <?php else: ?><p>Начальное содержимое создано. <a href="<?php echo esc_url(home_url('/')); ?>">Открыть сайт</a>.</p><?php endif; ?>
    </div>
    <?php
}
add_action('admin_post_sk_setup',function(){
    if(!current_user_can('manage_options')) wp_die('Доступ запрещён',403);
    check_admin_referer('sk_setup','sk_setup_nonce');
    sk_setup_site();wp_safe_redirect(admin_url('themes.php?page=studiokiss-setup'));exit;
});
