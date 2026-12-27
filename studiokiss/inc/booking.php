<?php
if (!defined('ABSPATH')) exit;
function sk_booking_events() {
    $events=array();
    foreach(sk_queries('sk_service') as $post) $events['service-'.$post->ID]=$post->post_title;
    foreach(sk_queries('sk_room') as $post) $events['room-'.$post->ID]='Аренда зала '.$post->post_title;
    $events['other']='Другое мероприятие';
    return $events;
}
function sk_input($key) {
    return isset($_POST[$key]) && is_string($_POST[$key])?sanitize_text_field(wp_unslash($_POST[$key])):'';
}
function sk_redirect_booking($status,$source) {
    $url=$source==='home'?home_url('/'):sk_page_url('booking');
    wp_safe_redirect(add_query_arg('sk_booking',$status,$url).'#booking-form');
    exit;
}
function sk_handle_booking() {
    $source=sk_input('sk_source')==='home'?'home':'booking';
    if($_SERVER['REQUEST_METHOD']!=='POST' || !wp_verify_nonce(sk_input('sk_nonce'),'sk_booking')) sk_redirect_booking('expired',$source);
    if(sk_input('website')!=='') sk_redirect_booking('invalid',$source);
    $events=sk_booking_events();$event=sk_input('event');$name=sk_input('name');$phone=sk_input('phone');$email=sanitize_email(sk_input('email'));$date=sk_input('date');
    $parts=explode('-',$date);
    $valid_date=count($parts)===3&&preg_match('/^\d{4}-\d{2}-\d{2}$/D',$date)&&checkdate((int)$parts[1],(int)$parts[2],(int)$parts[0])&&$date>=wp_date('Y-m-d');
    if(!isset($events[$event]) || strlen($name)<4 || strlen($name)>360 || !preg_match('/^[+0-9][0-9+()\s-]{5,29}$/D',$phone) || strlen(preg_replace('/\D/','',$phone))<7 || !is_email($email) || !$valid_date || sk_input('consent')!=='1') sk_redirect_booking('invalid',$source);
    $id=wp_insert_post(array('post_type'=>'sk_booking','post_status'=>'private','post_title'=>$events[$event].' — '.$date,'post_content'=>''),true);
    if(is_wp_error($id)) sk_redirect_booking('error',$source);
    foreach(array('event'=>$events[$event],'name'=>$name,'phone'=>$phone,'email'=>$email,'date'=>$date,'status'=>'new') as $key=>$value) update_post_meta($id,'_sk_'.$key,$value);
    sk_redirect_booking('ok',$source);
}
add_action('admin_post_sk_booking','sk_handle_booking');
add_action('admin_post_nopriv_sk_booking','sk_handle_booking');
function sk_booking_form($source='booking') {
    $status=isset($_GET['sk_booking']) && is_string($_GET['sk_booking'])?sanitize_key(wp_unslash($_GET['sk_booking'])):'';
    $selected=isset($_GET['event']) && is_string($_GET['event'])?sanitize_key(wp_unslash($_GET['event'])):'';
    $messages=array('ok'=>'Спасибо! Заявка получена. Администратор свяжется с вами для уточнения деталей.','invalid'=>'Проверьте поля и дату. Для отправки необходимо согласие на обработку контактных данных.','expired'=>'Срок действия формы истёк. Заполните её ещё раз.','error'=>'Не удалось сохранить заявку. Попробуйте ещё раз.');
    ?>
    <form class="booking-form" id="booking-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
        <?php if(isset($messages[$status])): ?><p class="form-notice <?php echo $status==='ok'?'':'error'; ?>" role="status"><?php echo esc_html($messages[$status]); ?></p><?php endif; ?>
        <input type="hidden" name="action" value="sk_booking"><input type="hidden" name="sk_source" value="<?php echo esc_attr($source); ?>">
        <?php wp_nonce_field('sk_booking','sk_nonce'); ?>
        <div class="hp" aria-hidden="true"><label>Оставьте пустым<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
        <div class="form-grid">
            <div class="field full"><label for="sk-event">Мероприятие</label><select required name="event" id="sk-event"><option value="">Выберите мероприятие</option><?php foreach(sk_booking_events() as $key=>$label): ?><option value="<?php echo esc_attr($key); ?>" <?php selected($selected,$key); ?>><?php echo esc_html($label); ?></option><?php endforeach; ?></select></div>
            <div class="field full"><label for="sk-name">ФИО</label><input id="sk-name" name="name" autocomplete="name" placeholder="Фамилия Имя Отчество" maxlength="120" required></div>
            <div class="field"><label for="sk-phone">Телефон</label><input id="sk-phone" name="phone" type="tel" autocomplete="tel" placeholder="+7 (___) ___-__-__" maxlength="30" required></div>
            <div class="field"><label for="sk-email">Email</label><input id="sk-email" name="email" type="email" autocomplete="email" placeholder="name@example.com" required></div>
            <div class="field full"><label for="sk-date">Предполагаемая дата</label><input id="sk-date" name="date" type="date" min="<?php echo esc_attr(wp_date('Y-m-d')); ?>" required></div>
            <label class="check-field full"><input type="checkbox" name="consent" value="1" required>Согласен на использование контактных данных для связи по заявке.</label>
        </div>
        <div class="submit-row"><button type="submit" class="btn">Отправить <span aria-hidden="true">→</span></button><span class="privacy-note">Дата и стоимость уточняются администратором.</span></div>
    </form>
    <?php
}
