<?php
// One page: head with search and sharing metadata, header, the page body from pages/, footer and scripts.
$cfg      = site()['pages'][$PAGE];
$other    = $LANG === 'sk' ? 'en' : 'sk';
$plain    = fn (string $k): string => html_entity_decode(strip_tags(t($k)), ENT_QUOTES, 'UTF-8');
$title    = $plain("seo.$PAGE.title");
$desc     = $plain("seo.$PAGE.desc");
$indexed  = $cfg['type'] !== 'error';
$here     = abs_url($PAGE);
// The page's own name for search engines, without the "| d20.sk" every title ends with.
$name     = preg_replace('/\s*\|\s*d20\.sk$/', '', $title);
$updated  = $cfg['updated'] ?? null;
// Each page's own sharing preview (made by build/og.js), or the general one with the logo.
$og       = is_file(__DIR__ . "/../img/og/$PAGE-$LANG.jpg") ? "/img/og/$PAGE-$LANG.jpg" : "/img/og-$LANG.jpg";

$graph = [];
if ($cfg['type'] === 'home') {
    $graph[] = ['@type' => 'WebSite', 'name' => site()['name'], 'url' => $here, 'inLanguage' => $LANG, 'description' => $desc,
                'publisher' => ['@id' => site()['url'] . '/#org']];
    // Who runs the site, with the logo search results can show next to it.
    $graph[] = ['@type' => 'Organization', '@id' => site()['url'] . '/#org', 'name' => site()['name'], 'url' => site()['url'] . '/',
                'logo' => site()['url'] . '/img/icon-512.png', 'email' => 'hello@d20.sk', 'founder' => ['@type' => 'Person', 'name' => site()['operator']]];
} elseif ($indexed) {
    $trail = [[$plain('crumb.home'), abs_url('domov')]];
    if (isset($cfg['parent'])) {
        $trail[] = [$plain("nav.{$cfg['parent']}"), abs_url($cfg['parent'])];
    }
    $trail[] = [$plain($PAGE === 'sukromie' ? 'pv.h1' : "nav.$PAGE"), $here];
    $graph[] = ['@type' => 'BreadcrumbList', 'itemListElement' => array_map(
        fn ($i, $c) => ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $c[0], 'item' => $c[1]],
        array_keys($trail), $trail
    )];
    $post = $cfg['type'] === 'post' ? content('posts')[$PAGE] : null;
    $node = $post
        ? ['@type' => 'Article', 'headline' => $name, 'url' => $here, 'description' => $desc, 'inLanguage' => $LANG,
           'datePublished' => $post['date'], 'wordCount' => words(pair($post['body'])),
           'author' => ['@type' => 'Person', 'name' => site()['operator'], 'url' => abs_url('projekt')],
           'publisher' => ['@type' => 'Organization', 'name' => site()['name'], 'url' => site()['url'] . '/', 'logo' => site()['url'] . '/img/icon-512.png'],
           'image' => site()['url'] . $og, 'mainEntityOfPage' => $here,
           'citation' => array_column($post['sources'] ?? [], 'u')]
        : ($cfg['type'] === 'app'
        ? ['@type' => 'WebApplication', 'name' => $name, 'url' => $here, 'description' => $desc, 'inLanguage' => $LANG,
           'applicationCategory' => 'GameApplication', 'operatingSystem' => 'Any', 'browserRequirements' => 'Requires JavaScript',
           'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'EUR']]
        : ['@type' => $cfg['type'] === 'about' ? 'AboutPage' : 'WebPage', 'name' => $name, 'url' => $here, 'description' => $desc, 'inLanguage' => $LANG]);
    // A screenshot of the tool for search results (data/shots.json); it shows the Slovak interface.
    $shot = $LANG === 'sk' ? (content('shots')[$PAGE] ?? null) : null;
    if ($shot && $cfg['type'] === 'app') {
        $node['screenshot'] = ['@type' => 'ImageObject', 'url' => site()['url'] . "/img/seo/{$shot['file']}.webp",
                               'width' => $shot['w'], 'height' => $shot['h'], 'caption' => $shot['alt']];
    }
    if ($updated) {
        // The same date as <lastmod> in the sitemap (sitemap.php), both from data/site.json.
        $node['dateModified'] = $updated;
    }
    $graph[] = $node;
    // The questions shown on the page (partials/article.php), word for word.
    if ($art = article($PAGE)) {
        $graph[] = ['@type' => 'FAQPage', 'url' => $here, 'inLanguage' => $LANG, 'mainEntity' => array_map(
            fn ($f) => ['@type' => 'Question', 'name' => pair($f['q']),
                        'acceptedAnswer' => ['@type' => 'Answer', 'text' => strip_tags(links(pair($f['a'])))]],
            $art['faq']
        )];
    }
    if ($PAGE === 'slovnik') {
        $graph[] = ['@type' => 'DefinedTermSet', 'name' => $plain('gl.h1'), 'url' => $here, 'inLanguage' => $LANG,
                    'hasDefinedTerm' => array_map(fn ($g) => ['@type' => 'DefinedTerm', 'name' => pair($g['term']),
                        'description' => pair($g['def']), 'url' => "$here#{$g['id']}"], content('glossary'))];
    }
}

// What the page scripts need: language, page, addresses in this language and the texts.
$boot = ['lang' => $LANG, 'page' => $PAGE, 'urls' => [], 'I' => []];
foreach (site()['pages'] as $key => $p) {
    $boot['urls'][$key] = $p['url'][$LANG];
}
// Only the text groups the scripts use; the rest is already in the HTML. Pages can add their own groups in data/site.json.
$groups = array_merge(['b', 'c', 'ct', 'd', 'hc', 'nav', 't'], $cfg['texts'] ?? []);
foreach (array_keys(texts()) as $key) {
    if (in_array(strtok($key, '.'), $groups, true)) {
        $boot['I'][$key] = t($key);
    }
}
$json = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP;
?>
<!doctype html>
<html lang="<?= $LANG ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<?php if ($indexed): ?>
<link rel="canonical" href="<?= e($here) ?>">
<link rel="alternate" hreflang="sk" href="<?= e(abs_url($PAGE, 'sk')) ?>">
<link rel="alternate" hreflang="en" href="<?= e(abs_url($PAGE, 'en')) ?>">
<link rel="alternate" hreflang="x-default" href="<?= e(abs_url($PAGE, 'en')) ?>">
<?php else: ?>
<meta name="robots" content="noindex">
<?php endif; ?>
<meta property="og:type" content="website">
<meta property="og:site_name" content="d20.sk">
<meta property="og:title" content="<?= e($title) ?>">
<meta property="og:description" content="<?= e($desc) ?>">
<meta property="og:url" content="<?= e($here) ?>">
<meta property="og:image" content="<?= e(site()['url'] . $og) ?>">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:locale" content="<?= $LANG === 'sk' ? 'sk_SK' : 'en_US' ?>">
<meta property="og:locale:alternate" content="<?= $LANG === 'sk' ? 'en_US' : 'sk_SK' ?>">
<meta property="og:image:alt" content="<?= e($name) ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="theme-color" content="#0d0918">
<link rel="icon" href="/favicon.ico" sizes="48x48">
<link rel="icon" type="image/png" sizes="96x96" href="/img/favicon-96.png">
<link rel="icon" type="image/png" sizes="192x192" href="/img/icon-192.png">
<link rel="apple-touch-icon" href="/apple-touch-icon.png">
<link rel="manifest" href="/site.webmanifest">
<link rel="preconnect" href="https://static.cloudflareinsights.com" crossorigin>
<link rel="preload" href="/fonts/new-rocker.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/fonts/grenze-gotisch.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/fonts/alegreya-sans-400.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?= asset('/css/fonts.css') ?>">
<link rel="stylesheet" href="<?= asset('/css/style.css') ?>">
<?php foreach ($cfg['styles'] ?? [] as $style): ?>
<link rel="stylesheet" href="<?= asset("/css/$style.css") ?>">
<?php endforeach; ?>
<script src="<?= asset('/js/boot.js') ?>"></script>
<?php if (adsense() && $indexed): ?>
<meta name="google-adsense-account" content="<?= e(adsense()) ?>">
<?php // Auto ads; the consent message for EU visitors (Privacy & messaging in AdSense) comes with this tag. ?>
<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=<?= e(adsense()) ?>" crossorigin="anonymous"></script>
<?php endif; ?>
<?php if ($graph): ?>
<script type="application/ld+json"><?= json_encode(['@context' => 'https://schema.org', '@graph' => $graph], $json) ?></script>
<?php endif; ?>
</head>
<body>
<div class="sky" aria-hidden="true"></div>
<div class="candle a" aria-hidden="true"></div>
<div class="candle b" aria-hidden="true"></div>
<canvas id="embers" aria-hidden="true"></canvas>

<?php require __DIR__ . '/sprite.php'; ?>

<div class="boot" aria-hidden="true"><div class="boot-c"><div class="boot-ring"></div><img src="/img/logo-176.webp" srcset="/img/logo-176.webp 176w, /img/logo-352.webp 352w" sizes="150px" alt=""><b>d20.sk</b></div></div>
<div class="warp" id="warp" aria-hidden="true"><div class="warp-c"><img src="/img/logo-176.webp" alt="" loading="lazy"></div></div>
<div class="shell">
<?php require __DIR__ . '/header.php'; ?>

  <main>
<?php require __DIR__ . '/../pages/' . ($cfg['type'] === 'post' ? 'clanok' : $PAGE) . '.php'; ?>
<?php require __DIR__ . '/article.php'; ?>
<?php require __DIR__ . '/related.php'; ?>
  </main>

<?php require __DIR__ . '/footer.php'; ?>
</div>

<script id="d20-boot" type="application/json"><?= json_encode($boot, $json) ?></script>
<script src="<?= asset('/js/core.js') ?>"></script>
<?php foreach ($cfg['scripts'] as $script): ?>
<script src="<?= asset("/js/$script.js") ?>"></script>
<?php endforeach; ?>
<script src="<?= asset('/js/site.js') ?>"></script>
<!-- Cloudflare Web Analytics --><script type='module' src='https://static.cloudflareinsights.com/beacon.min.js' data-cf-beacon='{"token": "a4364bdff4704985b782ef1f0c8e5ae7"}'></script><!-- End Cloudflare Web Analytics -->
</body>
</html>
