# 开发接续

先读 README.md 与 ATTRIBUTION.md。该目录是独立 Git 仓库，源自 MoluRead 2.1.7；旧主题的技术记录保留在 docs/ 中供参考。

新首页只在 index/front 生效，分类、搜索、文章、页面继续使用原模板。两种首页共享 post-list.php 的查询、排除分类、数量和分页，避免修改永久链接或文章数据。

部署：先备份服务器主题及选项，再安装到 usr/themes/elecnotes，复制原主题选项到独立 theme:elecnotes 后启用。仅将站点配置保存于数据库，禁止写入主题仓库。切回原主题即可回退。

核验：两种模式、首页/第二页/分类/搜索/文章、手机与深浅色；确认排除分类不出现在最新文章与专题入口。新增 CSS 直接加载，其他继承资源修改时遵循原有 min 产物流程。

## 1.1 视觉规范

用户要求不只借鉴布局，线条、颜色和整体风格也向 Electronics Notes 对齐。2026-11-17 浏览器读取参考页 computed style：正文 #333、链接 #005555，导航上边线 2px solid #333；侧栏标题背景 #f0f0f0；主栏 620px、侧栏内容 300px。新 CSS 置于站点原有自定义样式之后，覆盖继承的霓虹、阴影、圆角与淡入。保留站点 Logo、文章和配置，不复制参考站的品牌、广告或源代码。

## 1.1.1 页眉与菜单

首页不再重复站名和介绍框，elecnotesIntro 保持原字段，统一在页眉右上角渲染，手机为 Logo 下方导语。旧 sub-menu li>a 使用 translateY(-30px) + text-shadow 复制文字，新皮肤去掉阴影后必须同步取消 transform，否则菜单空白直到单项 hover。覆盖取消 transform/transition，并用 focus-within 提供键盘展开。

## 1.2 首页阅读顺序

用户要求访客进来首先看到最新内容。资料首页的 en-primary 首元素为 en-latest；搜索、en-topics 和 en-featured 都位于 en-sidebar。分类目录展示名称与计数，精选展示标题与短介绍。手机 DOM 顺序保持主栏在前、侧栏在后；分页仍保留资料入口。经典模式不改。

## 1.3 资料侧栏配置

core/elecnotes.php 中 enPortalSidebarDefinitions 定义栏目白名单、原生 Select 开关字段和模板文件，enPortalSidebarModules 合并排序、过滤未知/隐藏/空内容。components/portal-sidebar.php 只从白名单渲染。新增 portal-* 小组件复用旧内容，不改站点数据库结构。

后台 elecnotesSidebarOrder 为 Text 原生保存字段，sidebar-order.js 增强为拖动/上下排序；七个独立 Select 保存 1/0，全部关闭无空值歧义。新开关不改变 sidebarBlock，原经典/文章侧栏不受影响。热门/一言组件的本地 enPortalWidgetEnabled 参数只在受控资料组件渲染时启用。
