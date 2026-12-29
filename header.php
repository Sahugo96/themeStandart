<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="yandex-verification" content="1750603561eb4925" />
    <meta name="google" content="notranslate">
    <link rel="icon" href="<?= THEME_PATH; ?>/favicon.svg">
    <link rel="mask-icon" href="<?= THEME_PATH; ?>/favicon.svg">
    <link rel="shortcut icon" href="<?= THEME_PATH; ?>/favicon.svg">
    <link rel="apple-touch-icon" href="<?= THEME_PATH; ?>/favicon.svg">
    <?php wp_head(); ?>

    <!-- Yandex.Metrika counter -->
    <script type="text/javascript">
        (function(m,e,t,r,i,k,a){
            m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
            m[i].l=1*new Date();
            for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }}
            k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)
        })(window, document,'script','https://mc.yandex.ru/metrika/tag.js?id=114806739', 'ym');

        ym(114806739, 'init', {ssr:true, webvisor:true, clickmap:true, ecommerce:"dataLayer", referrer: document.referrer, url: location.href, accurateTrackBounce:true, trackLinks:true});
    </script>
    <noscript><div><img src="https://mc.yandex.ru/watch/114806739" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
    <!-- /Yandex.Metrika counter -->
</head>

<body class="load-on-vissible--js notranslate" data-module="./modules/lazyLoad.js,./modules/menu.js">
    <div class="wrapper">

        <header class="header load-on-vissible--js" data-module="./modules/lazyLoad.js,./modules/headerScroll.js,./modules/menu.js,./modules/headerServicesPanel.js,./modules/headerSearch.js,./modules/headerPhones.js,./modules/modal.js,./modules/animSection.js,./modules/anchorScroll.js">
                <?php
                    get_template_part('modules/header-menu');
                ?>
        </header>