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
