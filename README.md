# elecnotes

面向电子工程内容的 Typecho 主题。提供资料导航与经典卡片两种首页；沿用 Typecho 原生文章、分类、搜索、评论和永久链接。

## 安装

将整个目录放在 `usr/themes/elecnotes/`，在控制台 → 外观中启用。在设置外观的「外观与布局」中选择首页模式。

- **资料导航**：站点介绍、站内搜索、专题分类、精选教程、最新文章、工具与推荐侧栏。
- **经典卡片**：保留原有卡片、轮播和可排序侧栏。
- 分类 ID 决定专题展示顺序；留空展示最多八个非空且未排除的分类。
- 精选与工具配置格式为每行 `标题|介绍|HTTPS或站内链接`，最多四条。留空隐藏；拒绝危险链接协议。
- 专题和精选仅首页第一页展示；后续页显示文章列表与分页。
- 首页排除分类、文章数量与现有功能继续生效；不更改文章地址。

## 开发

PHP 7.4–8.x / Typecho 1.2+。新首页入口 `components/home-portal.php`，辅助函数 `core/elecnotes.php`，样式 `assets/css/elecnotes.css`。新样式直接加载，无需构建。经典首页复用 `components/layout.php`；列表共享查询和分页。

主题目录保持 `elecnotes`。部署前备份现有主题设置；站点数据库、凭证、运维脚本及私人设置不放入仓库。正式站试用采用独立安装，原主题保留回退。

## 来源与许可

本主题由半隐基于 MoluRead 2.1.7（基线 `0fd934c`）继续开发，原始上游为星语社长的 HarmonyHues。遵循上游 CC BY-NC-SA 4.0 标注，不改为 MIT。详见 [ATTRIBUTION.md](ATTRIBUTION.md) 与 [上游 README](docs/upstream/HarmonyHues-README.md)。第三方资源保留各自声明。

## 1.0.0

新增双首页模式、资料分类入口、搜索、精选教程与工具设置，以及适配手机和深浅色的列表布局。文章、分类及归档地址保持原生规则。

## 首页预览

![资料导航首页](docs/screenshots/home-desktop.jpg)
