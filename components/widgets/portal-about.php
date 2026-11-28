<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
<section class="en-about"><h2>关于博主</h2><p><?php echo enEscape($this->options->blogmeabout ?: $this->options->description); ?></p><a href="<?php $this->options->feedUrl(); ?>">订阅更新 RSS ↗</a></section>
