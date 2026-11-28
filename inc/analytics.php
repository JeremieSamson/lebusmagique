<?php

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

const MKWVS_UMAMI_SCRIPT_URL = 'https://analytics.symfolidity.com/script.js';
const MKWVS_UMAMI_WEBSITE_ID = 'ec988829-7a24-4ab3-a515-c90d23d31efb';
const MKWVS_UMAMI_TRACKED_HOST = 'lebusmagiquelille.fr';

function mkwvs_umami_inject(): void
{
    if (is_admin() || is_user_logged_in()) {
        return;
    }

    if (wp_parse_url(home_url(), PHP_URL_HOST) !== MKWVS_UMAMI_TRACKED_HOST) {
        return;
    }

    echo '<script data-no-optimize="1" data-no-defer="1">window.umamiBeforeSend=function(t,p){var s=window.screen||{},d=s.width+"x"+s.height;if(navigator.webdriver||navigator.language==="zh-CN"||["1280x1200","1366x1366","1600x1600"].indexOf(d)!==-1){p.tag="robot";}else{p.tag="humain";}return p;};</script>' . "\n";
    printf(
        '<script defer src="%s" data-website-id="%s" data-before-send="umamiBeforeSend"></script>' . "\n",
        esc_url(MKWVS_UMAMI_SCRIPT_URL),
        esc_attr(MKWVS_UMAMI_WEBSITE_ID)
    );
}
add_action('wp_head', 'mkwvs_umami_inject', 5);
