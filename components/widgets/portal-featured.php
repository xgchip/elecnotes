<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
<section class="en-featured"><div class="en-section-head"><h2>值得反复查阅</h2><span>精选教程 · 工程笔记</span></div><div class="en-featured-grid">
  <?php foreach ($featured as $item): ?><a href="<?php echo enEscape($item['url']); ?>"><h3><?php echo enEscape($item['title']); ?><span aria-hidden="true">↗</span></h3><p><?php echo enEscape($item['description']); ?></p></a><?php endforeach; ?>
  </div></section>
