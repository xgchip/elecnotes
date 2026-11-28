<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
<section class="en-intro" aria-label="站内搜索">
    <form class="en-search" method="get" action="<?php $this->options->siteUrl(); ?>" role="search">
      <label for="en-search">查找电路、器件与工程实践</label>
      <div><input id="en-search" type="search" name="s" placeholder="搜索你遇到的技术问题" required><button type="submit">搜索 <span aria-hidden="true">↗</span></button></div>
    </form>
  </section>
