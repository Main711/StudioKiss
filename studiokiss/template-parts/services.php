<?php
if (!defined('ABSPATH')) exit;
$base=sk_page_url('services');
$cat=isset($_GET['sk_category'])&&is_string($_GET['sk_category'])?sanitize_title(wp_unslash($_GET['sk_category'])):'';
$paged=isset($_GET['sk_page'])&&is_string($_GET['sk_page'])?max(1,absint($_GET['sk_page'])):1;
$terms=get_terms(array('taxonomy'=>'sk_service_category','hide_empty'=>true));
if(is_wp_error($terms))$terms=array();
if($cat && !get_term_by('slug',$cat,'sk_service_category'))$cat='';
$args=array('post_type'=>'sk_service','post_status'=>'publish','posts_per_page'=>4,'paged'=>$paged,'orderby'=>array('menu_order'=>'ASC','ID'=>'ASC'));
if($cat)$args['tax_query']=array(array('taxonomy'=>'sk_service_category','field'=>'slug','terms'=>$cat));
$query=new WP_Query($args);
if($query->max_num_pages>0 && $paged>$query->max_num_pages){$paged=$query->max_num_pages;$args['paged']=$paged;$query=new WP_Query($args);}
?>
<nav class="filter-bar" aria-label="Категории услуг"><a class="<?php echo !$cat?'active':''; ?>" href="<?php echo esc_url($base); ?>">Все услуги</a>
<?php foreach($terms as $term): ?><a class="<?php echo $cat===$term->slug?'active':''; ?>" href="<?php echo esc_url(add_query_arg('sk_category',$term->slug,$base)); ?>"><?php echo esc_html($term->name); ?></a><?php endforeach; ?>
</nav>
<?php if($query->have_posts()): ?><div class="cards"><?php foreach($query->posts as $service) sk_card($service->ID); ?></div><?php else: ?><p class="empty">Услуги в этой категории пока не добавлены.</p><?php endif; ?>
<?php if($query->max_num_pages>1): ?>
<nav class="pagination" aria-label="Страницы услуг">
<?php for($i=1;$i<=$query->max_num_pages;$i++):
    $link=add_query_arg(array('sk_page'=>$i,'sk_category'=>$cat?:false),$base);
    if($i===$paged) echo '<span aria-current="page">'.esc_html($i).'</span>';
    else echo '<a href="'.esc_url($link).'" aria-label="Страница '.esc_attr($i).'">'.esc_html($i).'</a>';
endfor; ?>
</nav>
<?php endif; ?>
