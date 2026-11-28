<?php
if (!defined('__TYPECHO_ROOT_DIR__')) exit;
function elecnotesPortal($archive) {
    return ($archive->is('index') || $archive->is('front')) && (string) Helper::options()->elecnotesHomeMode !== 'cards';
}
function enEscape($text) { return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8'); }
function enLinks($value) {
    $result = array();
    foreach (preg_split('/\R/u', (string) $value) as $line) {
        $parts = array_map('trim', explode('|', $line, 3));
        if (count($parts) !== 3 || $parts[0] === '') continue;
        $url = $parts[2];
        if (!preg_match('~^https?://[^\s]+$~i', $url) && !preg_match('~^/(?!/)[^\s]*$~', $url)) continue;
        $result[] = array('title'=>$parts[0], 'description'=>$parts[1], 'url'=>$url);
        if (count($result) >= 4) break;
    }
    return $result;
}

function enPortalSidebarDefinitions() {
    return array(
        'search'=>array('label'=>'站内搜索','field'=>'elecnotesShowSearch','file'=>'portal-search.php'),
        'topics'=>array('label'=>'按主题查阅','field'=>'elecnotesShowTopics','file'=>'portal-topics.php'),
        'featured'=>array('label'=>'值得反复查阅','field'=>'elecnotesShowFeatured','file'=>'portal-featured.php'),
        'about'=>array('label'=>'关于博主','field'=>'elecnotesShowAbout','file'=>'portal-about.php'),
        'tools'=>array('label'=>'工具与资源','field'=>'elecnotesShowTools','file'=>'portal-tools.php'),
        'hot'=>array('label'=>'热门文章','field'=>'elecnotesShowHot','file'=>'widget-hotposts.php'),
        'yiyan'=>array('label'=>'一言','field'=>'elecnotesShowYiyan','file'=>'widget-yiyan.php')
    );
}
function enPortalSidebarModules($options) {
    $definitions = enPortalSidebarDefinitions();
    $requested = array_filter(array_map('trim', explode(',', (string) $options->elecnotesSidebarOrder)));
    $order = array_unique(array_merge($requested, array_keys($definitions)));
    $modules = array();
    foreach ($order as $key) {
        if (!isset($definitions[$key])) continue;
        $module = $definitions[$key];
        $value = $options->{$module['field']};
        if ((string) $value === '0') continue;
        // Preserve the old hot/quote visibility until the new controls are saved.
        if ($value === null && ($key === 'hot' || $key === 'yiyan')) {
            $legacyKey = $key === 'hot' ? 'ShowHotPosts' : 'ShowSidebarYiyan';
            if (!in_array($legacyKey, (array) $options->sidebarBlock, true)) continue;
        }
        if ($key === 'featured' && !enLinks($options->elecnotesFeatured)) continue;
        if ($key === 'tools' && !enLinks($options->elecnotesTools)) continue;
        $modules[$key] = $module;
    }
    return $modules;
}
