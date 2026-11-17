<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit;
$first = $this->_currentPage <= 1;
$featured = enLinks($this->options->elecnotesFeatured);
$tools = enLinks($this->options->elecnotesTools);
?>
<div class="en-home">
  <?php if ($first): ?>
  <section class="en-intro" aria-labelledby="en-title">
    <div><span class="en-eyebrow">ELECTRONICS · HARDWARE · EMBEDDED</span>
      <h1 id="en-title"><?php $this->options->title(); ?></h1>
      <p><?php echo enEscape($this->options->elecnotesIntro ?: $this->options->description); ?></p>
    </div>
    <form class="en-search" method="get" action="<?php $this->options->siteUrl(); ?>" role="search">
      <label for="en-search">查找电路、器件与工程实践</label>
      <div><input id="en-search" type="search" name="s" placeholder="搜索你遇到的技术问题" required><button type="submit">搜索 <span aria-hidden="true">↗</span></button></div>
    </form>
  </section>
  <?php if ((string) $this->options->elecnotesBanner === '1') $this->need('components/widgets/widget-swiper.php'); ?>
  <section class="en-topics" aria-labelledby="en-topic-title">
    <div class="en-section-head"><h2 id="en-topic-title">按主题查阅</h2><span>从一个问题，找到一组答案</span></div>
    <div class="en-topic-grid">
    <?php
    $this->widget('Widget_Metas_Category_List', 'ignore=1')->to($enCategories);
    $cats = array(); $excluded = moluReadExcludedCategoryIds($this->options->hideCategory ?? null);
    while ($enCategories->next()) {
        if (in_array((int) $enCategories->mid, $excluded, true) || !$enCategories->count) continue;
        $cats[(int) $enCategories->mid] = array('name'=>$enCategories->name, 'url'=>$enCategories->permalink, 'count'=>$enCategories->count, 'description'=>$enCategories->description);
    }
    $requested = moluReadExcludedCategoryIds($this->options->elecnotesTopics);
    $ids = $requested ?: array_keys($cats); $shown = 0;
    foreach ($ids as $id) { if (!isset($cats[$id])) continue; $cat = $cats[$id]; if (++$shown > 8) break; ?>
      <a class="en-topic" href="<?php echo enEscape($cat['url']); ?>"><span class="en-topic-number"><?php echo sprintf('%02d', $shown); ?></span><h3><?php echo enEscape($cat['name']); ?></h3><p><?php echo enEscape($cat['description'] ?: '原理、选型与实践记录'); ?></p><span class="en-topic-count"><?php echo (int) $cat['count']; ?> 篇文章 <b aria-hidden="true">↗</b></span></a>
    <?php } ?>
    </div>
  </section>
  <?php if ($featured): ?>
  <section class="en-featured"><div class="en-section-head"><h2>值得反复查阅</h2><span>精选教程 · 工程笔记</span></div><div class="en-featured-grid">
  <?php foreach ($featured as $item): ?><a href="<?php echo enEscape($item['url']); ?>"><h3><?php echo enEscape($item['title']); ?><span aria-hidden="true">↗</span></h3><p><?php echo enEscape($item['description']); ?></p></a><?php endforeach; ?>
  </div></section>
  <?php endif; endif; ?>
  <div class="en-columns">
    <section class="en-latest" aria-labelledby="en-latest-title"><div class="en-section-head"><h2 id="en-latest-title"><?php echo $first ? '最新文章' : '更多文章'; ?></h2><span>持续记录，持续更新</span></div><?php $this->need('components/post-list.php'); ?></section>
    <aside class="en-sidebar" aria-label="关于与推荐">
      <section class="en-about"><span class="en-eyebrow">BEHIND THE NOTES</span><h2>关于博主</h2><p><?php echo enEscape($this->options->blogmeabout ?: $this->options->description); ?></p><a href="<?php $this->options->feedUrl(); ?>">订阅更新 RSS ↗</a></section>
      <?php if ($tools): ?><section class="en-tools"><h2>工具与资源</h2><?php foreach ($tools as $item): ?><a href="<?php echo enEscape($item['url']); ?>"><h3><?php echo enEscape($item['title']); ?> <span aria-hidden="true">↗</span></h3><p><?php echo enEscape($item['description']); ?></p></a><?php endforeach; ?></section><?php endif; ?>
      <?php $this->need('components/widgets/widget-hotposts.php'); ?>
      <?php if (in_array('ShowSidebarYiyan', (array) $this->options->sidebarBlock, true)) $this->need('components/widgets/widget-yiyan.php'); ?>
    </aside>
  </div>
</div>
