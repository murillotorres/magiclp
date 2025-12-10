<?php
/**
 * Header template.
 *
 * @package magiclp
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    />
    <?php wp_head(); ?>
</head>
<body <?php body_class( 'bg-slate-950 text-slate-50' ); ?>>
<?php wp_body_open(); ?>

<div id="page" class="min-h-screen flex flex-col">
    <header class="border-b border-slate-800">
        <div class="container-page py-4 flex items-center justify-between gap-4">
            <div class="text-lg font-semibold">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                    <?php bloginfo( 'name' ); ?>
                </a>
            </div>

            <nav class="text-sm">
                <?php
                wp_nav_menu(
                    array(
                        'theme_location' => 'primary',
                        'container'      => false,
                        'fallback_cb'    => false,
                        'items_wrap'     => '<ul class="flex gap-4">%3$s</ul>',
                    )
                );
                ?>
            </nav>
        </div>
    </header>

    <div id="content" class="flex-1">
