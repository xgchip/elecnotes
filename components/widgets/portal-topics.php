<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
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
