</main>
<footer class="footer">
    <div class="wrap">
        <div class="footer-grid">
            <div><a class="wordmark" href="<?php echo esc_url(home_url('/')); ?>">Studio<span>Kiss.</span></a><p><?php echo esc_html(sk_setting('legal')); ?></p><p><?php echo esc_html(sk_setting('address')); ?></p></div>
            <div><nav aria-label="Нижнее меню"><?php sk_menu('footer'); ?></nav></div>
            <div class="footer-contact"><a href="tel:<?php echo esc_attr(sk_phone_href()); ?>"><?php echo esc_html(sk_setting('phone')); ?></a><a href="mailto:<?php echo esc_attr(sk_setting('email')); ?>"><?php echo esc_html(sk_setting('email')); ?></a><span><?php echo esc_html(sk_setting('hours')); ?></span><?php sk_socials(); ?></div>
        </div>
        <div class="footer-bottom"><small>© <?php echo esc_html(wp_date('Y')); ?> StudioKiss</small><a class="arrow-link" href="<?php echo esc_url(sk_page_url('booking')); ?>">Заказать мероприятие →</a></div>
    </div>
</footer>
<dialog class="lightbox" id="sk-lightbox" aria-label="Фотография">
    <div class="lightbox-bar"><button type="button" data-light-prev aria-label="Предыдущая фотография">←</button><span data-caption></span><button type="button" data-light-next aria-label="Следующая фотография">→</button><button type="button" data-close aria-label="Закрыть">×</button></div><img alt="">
</dialog>
<?php wp_footer(); ?>
</body></html>
