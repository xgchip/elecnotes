<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit;
$first = $this->_currentPage <= 1;
$featured = enLinks($this->options->elecnotesFeatured);
$tools = enLinks($this->options->elecnotesTools);
$portalModules = enPortalSidebarModules($this->options);
?>
<div class="en-home"><div class="en-columns<?php echo $portalModules ? '' : ' en-no-sidebar'; ?>"><div class="en-primary">


    <section class="en-latest" aria-labelledby="en-latest-title"><div class="en-section-head"><h2 id="en-latest-title"><?php echo $first ? '最新文章' : '更多文章'; ?></h2><span>持续记录，持续更新</span></div><?php $this->need('components/post-list.php'); ?></section>
    <?php if ($first && (string) $this->options->elecnotesBanner === '1') $this->need('components/widgets/widget-swiper.php'); ?>
    </div>
    <?php if ($portalModules): ?>
    <aside class="en-sidebar" aria-label="关于与推荐"><?php require __DIR__ . '/portal-sidebar.php'; ?></aside>
    <?php endif; ?>
  </div>
</div>
