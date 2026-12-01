<?php
declare(strict_types=1);
require __DIR__ . '/../app/bootstrap.php';

if (defined('DB_ERROR')) {
    http_response_code(503);
    echo '<!DOCTYPE html><html lang="zh-CN"><meta charset="utf-8"><title>站点初始化</title>'
        . '<div style="max-width:680px;margin:80px auto;font:16px/1.8 system-ui;padding:24px;color:#222">'
        . '<h1>请先安装站点</h1><p>数据库尚未就绪。请确认 MySQL 已启动，然后访问 <a href="/install.php">/install.php</a> 完成初始化。</p>'
        . '<p style="color:#999;font-size:13px">错误信息：' . e(DB_ERROR) . '</p></div></html>';
    exit;
}

$settings = Repository::settings();
$nav = Repository::navTree();
$banners = Repository::banners();
$cards = Repository::cards();
$news = Repository::news(3);
$footer = Repository::footer();

$addressParts = preg_split('#<br\s*/?>#i', Repository::setting('address', '')) ?: [];
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title><?= e(Repository::setting('seo_title', '海能技术')) ?></title>
  <meta name="keywords" content="<?= e(Repository::setting('seo_keywords')) ?>">
  <meta name="description" content="<?= e(Repository::setting('seo_description')) ?>">
  <meta name="theme-color" content="#ff8000">
  <link rel="icon" href="https://www.hanon.cc/favicon.ico">
  <link rel="preconnect" href="https://www.hanon.cc">
  <link rel="stylesheet" href="<?= url('assets/css/tokens.css') ?>">
  <link rel="stylesheet" href="<?= url('assets/css/main.css') ?>">
  <script src="<?= url('assets/js/main.js') ?>" defer></script>
</head>
<body>
<a class="skip-link" href="#main">跳转到主要内容</a>

<!-- 顶部工具栏：位置与原站一致 -->
<div class="topbar">
  <div class="container topbar__inner">
    <div class="topbar__brand" aria-label="品牌标识">
      <span><?= e(Repository::setting('brand_cn')) ?></span>
      <span class="topbar__code"><?= e(Repository::setting('brand_number')) ?></span>
    </div>
    <div class="topbar__tools">
      <a class="tool-icon" href="<?= e(link_url(Repository::setting('email_url'))) ?>" target="_blank" rel="nofollow noopener" aria-label="企业邮箱">
        <img src="<?= e(Repository::setting('email_icon')) ?>" alt="" width="18" height="18">
      </a>
      <div class="popover-host">
        <button class="tool-icon" type="button" data-popover-trigger aria-expanded="false" aria-label="官网移动端二维码">
          <img src="<?= e(Repository::setting('phone_icon')) ?>" alt="" width="16" height="16">
        </button>
        <div class="popover" data-popover-panel hidden>
          <img src="<?= e(Repository::setting('qr_phone')) ?>" alt="海能官网移动端二维码" width="112" height="112" loading="lazy">
          <span>海能官网移动端</span>
        </div>
      </div>
      <div class="popover-host">
        <button class="tool-icon" type="button" data-popover-trigger aria-expanded="false" aria-label="官方微信二维码">
          <img src="<?= e(Repository::setting('wechat_icon')) ?>" alt="" width="20" height="20">
        </button>
        <div class="popover" data-popover-panel hidden>
          <img src="<?= e(Repository::setting('qr_wechat')) ?>" alt="海能官方微信二维码" width="112" height="112" loading="lazy">
          <span>海能官方微信</span>
        </div>
      </div>
      <div class="popover-host language">
        <button class="tool-icon tool-icon--text" type="button" data-popover-trigger aria-expanded="false" aria-label="切换语言">
          <?= e(Repository::setting('language_text', 'Language')) ?>
          <svg viewBox="0 0 12 12" aria-hidden="true"><path d="M2 4l4 4 4-4" fill="none" stroke="currentColor" stroke-width="1.6"/></svg>
        </button>
        <div class="popover popover--lang" data-popover-panel hidden>
          <span class="popover__title">Language</span>
          <a href="<?= e(link_url(Repository::setting('lang_cn_url', '/'))) ?>"><img src="<?= e(Repository::setting('lang_cn_flag')) ?>" alt="" width="24" height="16">简体中文</a>
          <a href="<?= e(Repository::setting('lang_en_url')) ?>" target="_blank" rel="noopener"><img src="<?= e(Repository::setting('lang_en_flag')) ?>" alt="" width="24" height="16">English</a>
          <a href="<?= e(Repository::setting('lang_ru_url')) ?>" target="_blank" rel="noopener"><img src="<?= e(Repository::setting('lang_ru_flag')) ?>" alt="" width="24" height="16">Pусский</a>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- 导航区：Logo / 主导航 / 搜索，位置与原站一致 -->
<header class="site-header">
  <div class="container header__inner">
    <a class="brand" href="<?= url() ?>" aria-label="海能技术首页">
      <img src="<?= e(Repository::setting('logo_url')) ?>" alt="海能技术 - 科学仪器服务商">
    </a>
    <form class="header-search" method="post" action="<?= e(Repository::setting('search_action')) ?>" role="search">
      <label class="visually-hidden" for="site-search">搜索产品与内容</label>
      <input id="site-search" type="search" name="keywords" placeholder="搜索产品、应用与资料" required>
      <button type="submit" aria-label="提交搜索">
        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5" fill="none" stroke="currentColor" stroke-width="2"/><path d="M15.5 15.5L21 21" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
      </button>
    </form>
    <button class="nav-toggle" type="button" aria-controls="mainNav" aria-expanded="false" aria-label="打开导航菜单">
      <span></span><span></span><span></span>
    </button>
  </div>
  <nav class="main-nav" id="mainNav" aria-label="主导航">
    <div class="container">
      <ul class="nav-list">
        <?php foreach ($nav[0] ?? [] as $item): ?>
          <?php $itemId = (int) $item['id']; $children = $nav[$itemId] ?? []; $hasChildren = $children !== []; ?>
          <li class="nav-item<?= $hasChildren ? ' nav-item--has-children' : '' ?>">
            <a class="nav-link" href="<?= e(link_url($item['url'])) ?>"<?= $item['target'] === '_blank' ? ' target="_blank" rel="noopener"' : '' ?>>
              <?= e($item['title']) ?>
            </a>
            <?php if ($hasChildren): ?>
              <button class="nav-caret" type="button" aria-label="展开<?= e($item['title']) ?>子栏目" aria-expanded="false">
                <svg viewBox="0 0 12 12" aria-hidden="true"><path d="M2 4l4 4 4-4" fill="none" stroke="currentColor" stroke-width="1.6"/></svg>
              </button>
              <div class="nav-dropdown">
                <div class="nav-dropdown__head"><span><?= e($item['title']) ?></span><a href="<?= e(link_url($item['url'])) ?>">查看全部 →</a></div>
                <ul class="nav-dropdown__list">
                  <?php foreach ($children as $child): ?>
                    <li><a href="<?= e(link_url($child['url'])) ?>"<?= $child['target'] === '_blank' ? ' target="_blank" rel="noopener"' : '' ?>><?= e($child['title']) ?></a></li>
                  <?php endforeach; ?>
                </ul>
              </div>
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </nav>
</header>

<main id="main">
  <!-- 首屏轮播 -->
  <section class="hero" aria-label="首页轮播" aria-roledescription="carousel">
    <?php if ($banners === []): ?>
      <div class="hero__empty">暂未配置轮播图</div>
    <?php else: ?>
      <div class="hero__stage">
        <?php foreach ($banners as $index => $banner): ?>
          <a class="hero__slide<?= $index === 0 ? ' is-active' : '' ?>" href="<?= e(link_url($banner['link_url'])) ?>"<?= $index === 0 ? '' : ' aria-hidden="true" tabindex="-1"' ?>>
            <img src="<?= e($banner['image_url']) ?>" alt="<?= e($banner['title']) ?>" width="1920" height="620"<?= $index === 0 ? ' fetchpriority="high"' : ' loading="lazy"' ?>>
          </a>
        <?php endforeach; ?>
      </div>
      <?php if (count($banners) > 1): ?>
        <button class="hero__arrow hero__arrow--prev" type="button" aria-label="上一张">‹</button>
        <button class="hero__arrow hero__arrow--next" type="button" aria-label="下一张">›</button>
        <div class="hero__dots" role="tablist" aria-label="选择轮播图">
          <?php foreach ($banners as $index => $banner): ?>
            <button type="button" role="tab" aria-label="第 <?= $index + 1 ?> 张：<?= e($banner['title']) ?>" aria-selected="<?= $index === 0 ? 'true' : 'false' ?>" class="hero__dot<?= $index === 0 ? ' is-active' : '' ?>" data-index="<?= $index ?>"></button>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    <?php endif; ?>
  </section>

  <!-- 三宫格入口 -->
  <section class="section container" aria-label="核心业务入口">
    <div class="feature-grid">
      <?php foreach ($cards as $card): ?>
        <?php $cardLinks = json_decode($card['links'] ?? '[]', true); $cardLinks = is_array($cardLinks) ? $cardLinks : []; ?>
        <article class="feature-card reveal">
          <img src="<?= e($card['image_url']) ?>" alt="<?= e($card['title']) ?>" loading="lazy" width="400" height="320">
          <div class="feature-card__body">
            <span class="feature-card__eyebrow">HANON · <?= e(strtoupper((string) $card['code'])) ?></span>
            <h2><?= e($card['title']) ?></h2>
            <p><?= e($card['subtitle']) ?></p>
            <div class="feature-card__links">
              <?php foreach ($cardLinks as $link): ?>
                <a href="<?= e(link_url((string) ($link['url'] ?? '#'))) ?>"><?= e($link['label'] ?? '') ?></a>
              <?php endforeach; ?>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- 新闻 -->
  <section class="section section--news container" aria-labelledby="news-title">
    <div class="section__head reveal">
      <div>
        <span class="section__eyebrow">NEWS &amp; EVENTS</span>
        <h2 id="news-title">新闻</h2>
      </div>
      <a class="section__more" href="<?= e(link_url('/news/gsxw')) ?>">更多新闻 <span aria-hidden="true">→</span></a>
    </div>
    <?php if ($news === []): ?>
      <p class="empty-state">暂无新闻内容，请在后台添加。</p>
    <?php else: ?>
      <div class="news-grid">
        <?php foreach ($news as $article): ?>
          <article class="news-card reveal">
            <a class="news-card__image" href="<?= e(link_url($article['url'])) ?>">
              <?php if ($article['image_url'] !== ''): ?>
                <img src="<?= e($article['image_url']) ?>" alt="" loading="lazy" width="390" height="280">
              <?php else: ?>
                <span class="news-card__placeholder">海能技术</span>
              <?php endif; ?>
              <?php if ($article['publish_date']): ?>
                <time datetime="<?= e($article['publish_date']) ?>"><?= e(date('m-d', strtotime((string) $article['publish_date']))) ?></time>
              <?php endif; ?>
            </a>
            <h3><a href="<?= e(link_url($article['url'])) ?>"><?= e($article['title']) ?></a></h3>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>
</main>

<!-- 页脚：栏目链接 + 二维码与联系方式，位置与原站一致 -->
<footer class="site-footer">
  <div class="container footer__inner">
    <div class="footer__columns">
      <?php foreach ($footer as $column): ?>
        <section class="footer-col">
          <h2><?= e($column['title']) ?></h2>
          <div class="footer-col__links<?= $column['title'] === '快速链接' ? ' footer-col__links--logos' : '' ?>">
            <?php foreach ($column['links'] as $link): ?>
              <?php if ($link['image_url'] !== ''): ?>
                <a href="<?= e(link_url($link['url'])) ?>" target="_blank" rel="noopener" title="<?= e($link['label']) ?>">
                  <img src="<?= e($link['image_url']) ?>" alt="<?= e($link['label']) ?>" width="100" height="48" loading="lazy">
                </a>
              <?php else: ?>
                <a href="<?= e(link_url($link['url'])) ?>" target="_blank" rel="noopener"><?= e($link['label']) ?></a>
              <?php endif; ?>
            <?php endforeach; ?>
          </div>
        </section>
      <?php endforeach; ?>
    </div>
    <aside class="footer-contact">
      <div class="footer-contact__qr">
        <img src="<?= e(Repository::setting('qr_wechat')) ?>" alt="海能官方微信二维码" width="112" height="112" loading="lazy">
        <span>海能官方微信</span>
      </div>
      <div class="footer-contact__qr">
        <img src="<?= e(Repository::setting('qr_phone')) ?>" alt="海能官网移动端二维码" width="112" height="112" loading="lazy">
        <span>海能官网移动端</span>
      </div>
      <address>
        <?php foreach ($addressParts as $part): ?><?= e($part) ?><br><?php endforeach; ?>
        <strong><?= e(Repository::setting('phone')) ?></strong>
      </address>
    </aside>
  </div>
</footer>
<div class="copyright">
  <div class="container copyright__inner">
    <p><?= e(Repository::setting('copyright')) ?> | <a href="http://beian.miit.gov.cn" target="_blank" rel="noopener"><?= e(Repository::setting('icp')) ?></a></p>
    <nav aria-label="底部辅助导航">
      <a href="<?= e(link_url('/links')) ?>">友情链接</a>
      <a href="<?= e(link_url('/flsm')) ?>">法律声明</a>
      <a href="<?= e(link_url('/sitemap.xml')) ?>">网站地图</a>
      <a href="<?= url('admin/login.php') ?>">后台管理</a>
    </nav>
  </div>
</div>
</body>
</html>
