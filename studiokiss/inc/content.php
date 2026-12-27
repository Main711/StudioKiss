<?php
if (!defined('ABSPATH')) exit;

function sk_register_content() {
    foreach (array('sk_service'=>array('Услуги','Услуга','service','dashicons-camera'), 'sk_room'=>array('Интерьерные студии','Зал','studio','dashicons-building'), 'sk_work'=>array('Галерея работ','Работа','work','dashicons-format-gallery')) as $type=>$v) {
        register_post_type($type,array(
            'labels'=>array('name'=>$v[0],'singular_name'=>$v[1],'add_new'=>'Добавить','add_new_item'=>'Добавить: '.$v[1],'edit_item'=>'Редактировать: '.$v[1]),
            'public'=>true,'show_in_rest'=>true,'has_archive'=>false,'rewrite'=>array('slug'=>$v[2]),
            'menu_icon'=>$v[3],'supports'=>array('title','editor','thumbnail','page-attributes'),
        ));
    }
    register_taxonomy('sk_service_category',array('sk_service'),array(
        'labels'=>array('name'=>'Категории услуг','singular_name'=>'Категория услуги'),
        'public'=>true,'hierarchical'=>true,'show_in_rest'=>true,'show_admin_column'=>true,
        'rewrite'=>array('slug'=>'service-category')
    ));
    register_post_type('sk_booking',array(
        'labels'=>array('name'=>'Заявки StudioKiss','singular_name'=>'Заявка','edit_item'=>'Просмотр заявки'),
        'public'=>false,'show_ui'=>true,'show_in_menu'=>true,'show_in_rest'=>false,'publicly_queryable'=>false,
        'exclude_from_search'=>true,'menu_icon'=>'dashicons-calendar-alt','supports'=>array('title'),
        'capabilities'=>array('create_posts'=>'do_not_allow'),'map_meta_cap'=>true,
    ));
}
add_action('init','sk_register_content');
function sk_add_meta_boxes() {
    foreach(array('sk_service','sk_room') as $type) add_meta_box('sk_details','Стоимость и краткое описание','sk_price_box',$type,'normal','high');
    add_meta_box('sk_booking_details','Данные заявки','sk_booking_box','sk_booking','normal','high');
}
add_action('add_meta_boxes','sk_add_meta_boxes');
function sk_price_box($post) {
    wp_nonce_field('sk_save_details','sk_details_nonce');
    $price = get_post_meta($post->ID,'_sk_price',true);
    $unit = get_post_meta($post->ID,'_sk_unit',true);
    $short = get_post_meta($post->ID,'_sk_short',true);
    ?>
    <p><label for="sk-price">Цена, ₽</label><br><input id="sk-price" type="number" min="0" max="10000000" step="1" name="sk_price" value="<?php echo esc_attr($price); ?>"></p>
    <p><label for="sk-unit">Единица (например, час)</label><br><input id="sk-unit" type="text" name="sk_unit" maxlength="30" value="<?php echo esc_attr($unit); ?>"></p>
    <p><label for="sk-short">Краткое описание карточки</label><br><textarea id="sk-short" name="sk_short" rows="3" maxlength="300" class="widefat"><?php echo esc_textarea($short); ?></textarea></p>
    <?php
}
function sk_save_details($post_id) {
    if (!isset($_POST['sk_details_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['sk_details_nonce'])),'sk_save_details')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE || !current_user_can('edit_post',$post_id)) return;
    if (!in_array(get_post_type($post_id),array('sk_service','sk_room'),true)) return;
    update_post_meta($post_id,'_sk_price',min(10000000,max(0,absint($_POST['sk_price'] ?? 0))));
    update_post_meta($post_id,'_sk_unit',sanitize_text_field(wp_unslash($_POST['sk_unit'] ?? '')));
    update_post_meta($post_id,'_sk_short',sanitize_textarea_field(wp_unslash($_POST['sk_short'] ?? '')));
}
add_action('save_post','sk_save_details');
function sk_booking_box($post) {
    wp_nonce_field('sk_status_save','sk_booking_nonce');
    foreach(array('event'=>'Мероприятие','name'=>'ФИО','phone'=>'Телефон','email'=>'Email','date'=>'Предполагаемая дата') as $key=>$label) {
        echo '<p><strong>'.esc_html($label).':</strong> '.esc_html(get_post_meta($post->ID,'_sk_'.$key,true)).'</p>';
    }
    $status = get_post_meta($post->ID,'_sk_status',true) ?: 'new';
    echo '<p><label for="sk-status">Статус</label> <select name="sk_status" id="sk-status">';
    foreach(array('new'=>'Новая','contacted'=>'Связались','confirmed'=>'Подтверждена','closed'=>'Закрыта') as $k=>$label) echo '<option value="'.esc_attr($k).'" '.selected($status,$k,false).'>'.esc_html($label).'</option>';
    echo '</select></p>';
}
function sk_booking_save_status($post_id) {
    if (!isset($_POST['sk_booking_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['sk_booking_nonce'])),'sk_status_save') || !current_user_can('edit_post',$post_id)) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    $s=sanitize_key($_POST['sk_status'] ?? '');
    if (in_array($s,array('new','contacted','confirmed','closed'),true)) update_post_meta($post_id,'_sk_status',$s);
}
add_action('save_post_sk_booking','sk_booking_save_status');
add_filter('manage_sk_booking_posts_columns', function($cols) {return array('cb'=>$cols['cb'],'title'=>'Заявка','sk_event'=>'Мероприятие','sk_client'=>'Клиент','sk_date'=>'Дата съёмки','sk_status'=>'Статус','date'=>'Получена');});
add_action('manage_sk_booking_posts_custom_column', function($column,$post_id) {
    $key=array('sk_event'=>'event','sk_client'=>'name','sk_date'=>'date','sk_status'=>'status')[$column]??'';
    $value=$key?get_post_meta($post_id,'_sk_'.$key,true):'';
    if($key==='status') $value=array('new'=>'Новая','contacted'=>'Связались','confirmed'=>'Подтверждена','closed'=>'Закрыта')[$value]??'Новая';
    echo esc_html($value);
},10,2);
