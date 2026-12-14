<?php 
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<!doctype html>
<html <?php language_attributes(); ?>>

<head>

    <meta charset="<?php bloginfo( 'charset' ); ?>">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <?php wp_head(); ?>

</head>

<body <?php body_class(); ?>>
    <div class="print-logo">
        <?php echo get_custom_logo(); ?>
    </div>

    <?php wp_body_open(); ?>

    <?php if ( get_theme_mod( 'rm_christmas_mode', true ) ) : ?>
    <div class="christmas-decorations" aria-hidden="true">
        <div class="christmas-lights"></div>
        <div class="christmas-snow"></div>
    </div>
    <div class="christmas-intro-overlay" aria-hidden="true">
        <div class="christmas-intro-content">
            <span>❄</span>
            <p>Merry Christmas</p>
            <span>✦</span>
        </div>
    </div>
    <?php endif; ?>