<?php
/**
 * Footer template.
 *
 * @package magiclp
 */
?>
    </div><!-- #content -->

    <footer class="border-t border-slate-800">
        <div class="container-page py-6 text-xs text-slate-400 flex flex-col sm:flex-row justify-between gap-2">
            <span>&copy; <?php echo esc_html( date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?></span>
            <span><?php bloginfo( 'description' ); ?></span>
        </div>
    </footer>
</div><!-- #page -->

<?php wp_footer(); ?>
</body>
</html>
