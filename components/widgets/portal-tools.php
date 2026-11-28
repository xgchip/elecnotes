<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
<section class="en-tools"><h2>工具与资源</h2><?php foreach ($tools as $item): ?><a href="<?php echo enEscape($item['url']); ?>"><h3><?php echo enEscape($item['title']); ?> <span aria-hidden="true">↗</span></h3><p><?php echo enEscape($item['description']); ?></p></a><?php endforeach; ?></section>
