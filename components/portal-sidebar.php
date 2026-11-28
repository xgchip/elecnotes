<?php
if (!defined('__TYPECHO_ROOT_DIR__')) exit;
foreach ($portalModules as $key => $module) {
    ob_start();
    $enPortalWidgetEnabled = true;
    require __DIR__ . '/widgets/' . $module['file'];
    unset($enPortalWidgetEnabled);
    $html = trim(ob_get_clean());
    if ($html !== '') {
        echo '<div class="en-portal-widget" data-portal-widget="' . enEscape($key) . '">' . $html . '</div>';
    }
}
