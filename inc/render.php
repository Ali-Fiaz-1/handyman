<?php
// Turns a page row (with its sections) into the public HTML. Markup matches the original design.
require_once __DIR__ . '/layout.php';

function render_page(array $p, bool $preview = false): void {
    if ($p['template'] === 'thanks') { render_thanks($p, $preview); return; }
    page_head($p, $preview);
    if ($p['template'] === 'home') render_loader();
    foreach (page_sections($p) as $s) {
        if (!$s['visible']) continue;
        $fn = 'sec_' . $s['type'];
        if (function_exists($fn)) $fn($p, $s['data']);
    }
    page_foot();
}
function render_loader(): void { ?>
<div id="loader" class="fixed inset-0 z-[100] bg-ink text-bone grid place-items-center">
  <div class="w-[min(560px,80vw)]">
    <div class="disp text-4xl md:text-6xl font-light uppercase tracking-[.1em] overflow-hidden text-center"><div id="loadName"><?= e(c('brand')) ?></div></div>
    <div class="mt-10 h-px bg-bone/15 relative"><div id="loadTape" class="absolute inset-0 bg-brass origin-left scale-x-0"></div></div>
    <div class="mt-4 flex justify-between text-[.62rem] tracking-[.3em] uppercase text-bone/50"><span><?= e(c('city')) ?>, <?= e(c('state')) ?></span><span id="loadNum">0%</span></div>
  </div>
</div>
<?php }

function sec_hero(array $p, array $d): void { hero_banner($p, $d); }

function sec_hero_home(array $p, array $d): void { ?>
<section id="hero" class="relative h-[100svh] min-h-[620px] overflow-hidden bg-ink text-bone photo rounded-b-[2.5rem] md:rounded-b-[3.5rem]">
  <?= img($d['image'], 'absolute inset-0 w-full h-full object-cover', ['eager' => true, 'attr' => ' id="heroBg"']) ?>
  <div class="absolute inset-0 bg-gradient-to-t from-ink/90 via-ink/40 to-ink/55"></div>
  <div class="absolute inset-0 bg-gradient-to-r from-ink/55 via-transparent to-transparent"></div>
  <div class="relative h-full max-w-[88rem] mx-auto px-6 md:px-10 flex flex-col justify-end pb-10 md:pb-14 pt-28">
    <p class="hero-in lbl light"><?= e($d['kicker']) ?></p>
    <h1 data-words class="disp text-[clamp(2.5rem,5.8vw,5.6rem)] leading-[1.02] mt-6 font-light max-w-4xl"><?= words($p['h1']) ?></h1>
    <div class="mt-8 grid lg:grid-cols-12 gap-8 items-end">
      <div class="lg:col-span-6">
        <p class="hero-in text-base md:text-lg text-bone/75 max-w-md leading-relaxed"><?= e($d['sub']) ?></p>
        <div class="hero-in mt-8 flex flex-wrap gap-3"><a data-magnet href="#list" class="btn btn-brass"><?= e($d['btn']) ?> <span class="ar">&#8594;</span></a><a href="tel:<?= e(c('phone_raw')) ?>" class="btn-line">Call <?= e(c('phone')) ?></a></div>
      </div>
      <div class="hero-in lg:col-span-6 glass-dark tube !rounded-[2rem] md:!rounded-full grid grid-cols-3 gap-2 md:gap-6 px-6 md:px-10 py-4 md:py-3.5 text-[.6rem] tracking-[.22em] uppercase text-bone/70">
        <?php foreach (array_slice($d['facts'], 0, 3) as $f): ?><div><?= e($f[0]) ?><div class="disp normal-case tracking-normal text-xl md:text-2xl text-bone mt-1"><?= e($f[1]) ?></div></div><?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
<?php }

function sec_marquee(array $p, array $d): void { $t = service_titles(); if (!$t) return; ?>
<section class="bg-ink py-7 overflow-hidden mx-3 md:mx-6 mt-3 md:mt-6 rounded-[2.5rem] md:rounded-full" aria-hidden="true">
  <div class="marquee disp text-5xl md:text-7xl font-light outline-text"><?php for ($i = 0; $i < 2; $i++) foreach ($t as $x): ?><span class="px-8 whitespace-nowrap"><?= e($x) ?><span class="px-8 text-brass" style="-webkit-text-stroke:0">&#10022;</span></span><?php endforeach; ?></div>
</section>
<?php }

function sec_about_home(array $p, array $d): void { ?>
<section id="about" class="max-w-[88rem] mx-auto px-6 md:px-10 pt-32 md:pt-48 grid lg:grid-cols-12 gap-14 items-start">
  <div class="lg:col-span-5 photo">
    <div data-mask class="aspect-[4/5] overflow-hidden"><?= img($d['image'], 'w-full h-full object-cover', ['attr' => ' data-zoom', 'sizes' => '(min-width:1024px) 40vw, 100vw']) ?></div>
    <p class="mt-3 text-[.62rem] tracking-[.28em] uppercase text-ink/50"><?= e($d['caption']) ?></p>
  </div>
  <div class="lg:col-span-7 lg:pt-16">
    <p data-rise class="lbl"><?= e($d['label']) ?></p>
    <p class="scrub disp text-[clamp(1.9rem,3.4vw,3.2rem)] leading-[1.18] mt-10 font-light"><?= scrub_words($d['text']) ?></p>
    <a data-rise href="<?= e(url_for_id(3)) ?>" class="btn-line dark mt-12"><?= e($d['link']) ?> <span class="ar">&#8594;</span></a>
    <div class="mt-20 grid grid-cols-2 md:grid-cols-4 border-t border-ink/20">
      <?php foreach ($d['stats'] as $i => $s): ?>
      <div data-rise class="py-8 <?= $i ? 'md:border-l md:pl-6 border-ink/15' : '' ?>"><div class="disp text-6xl font-light"><span data-count="<?= e($s[0]) ?>">0</span></div><div class="mt-2 text-[.64rem] tracking-[.24em] uppercase text-ink/55"><?= e($s[1]) ?></div></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php }

function sec_services_home(array $p, array $d): void { $svc = services_all(true); ?>
<section id="services" class="bg-ink text-bone mt-32 md:mt-48 py-28 md:py-40 mx-3 md:mx-6 rounded-[2.5rem] md:rounded-[3.5rem]">
  <div class="max-w-[88rem] mx-auto px-6 md:px-10">
    <div class="grid lg:grid-cols-12 gap-8 items-end mb-20">
      <div class="lg:col-span-8"><p data-rise class="lbl light"><?= e($d['label']) ?></p><h2 data-rise class="disp text-[clamp(2.6rem,6vw,5.6rem)] leading-[1.02] mt-8 font-light"><?= em($d['title']) ?></h2></div>
      <p data-rise class="lg:col-span-4 text-bone/60 leading-relaxed"><?= e($d['intro']) ?></p>
    </div>
    <div id="svcList">
    <?php foreach (services_all() as $i => $s): ?>
      <a href="#list" data-add="<?= e($s['title']) ?>" data-img="/<?= e($s['image']) ?>" data-rise class="row">
        <span class="text-xs tracking-[.2em] text-bone/40"><?= str_pad($i + 1, 2, '0', STR_PAD_LEFT) ?></span>
        <span><span class="disp text-3xl md:text-5xl font-light block"><?= e($s['title']) ?></span><span class="block mt-2 text-sm text-bone/50 max-w-xl"><?= e($s['summary']) ?></span></span>
        <span class="arr text-2xl self-center">&#8594;</span>
      </a>
    <?php endforeach; ?>
    </div>
  </div>
</section>
<div id="preview" class="rnd"><img alt="" src="/<?= e(services_all()[0]['image'] ?? '') ?>"></div>
<?php }

function sec_why(array $p, array $d): void { ?>
<section class="max-w-[88rem] mx-auto px-6 md:px-10 pt-32 md:pt-48">
  <div class="grid lg:grid-cols-12 gap-8 mb-16"><div class="lg:col-span-7"><p data-rise class="lbl"><?= e($d['label']) ?></p><h2 data-rise class="disp text-[clamp(2.6rem,5.4vw,5rem)] leading-[1.03] mt-8 font-light"><?= em($d['title']) ?></h2></div></div>
  <div class="grid md:grid-cols-3 gap-4 md:gap-5">
    <?php foreach ($d['items'] as $i => $w): ?>
    <div data-rise class="border border-ink/15 rounded-[2rem] p-8 md:p-10 min-h-[280px] flex flex-col justify-between group hover:bg-ink hover:text-bone transition-colors duration-500">
      <span class="disp text-5xl text-brassd font-light group-hover:text-brass"><?= str_pad($i + 1, 2, '0', STR_PAD_LEFT) ?></span>
      <div><h3 class="disp text-3xl font-normal"><?= e($w[0]) ?></h3><p class="mt-3 text-sm leading-relaxed opacity-70"><?= e($w[1]) ?></p></div>
    </div>
    <?php endforeach; ?>
  </div>
</section>
<?php }

function sec_band(array $p, array $d): void { ?>
<section id="band" class="relative mt-32 md:mt-48 h-[85vh] overflow-hidden photo mx-3 md:mx-6 rounded-[2.5rem] md:rounded-[3.5rem]">
  <?= img($d['image'], 'absolute inset-x-0 top-0 w-full h-[140%] object-cover', ['attr' => ' data-parallax="140"']) ?>
  <div class="absolute inset-0 bg-ink/45"></div>
  <div class="relative h-full grid place-items-center text-center px-6"><p class="band-text disp text-bone text-[clamp(3rem,9vw,9rem)] leading-[.95] font-light"><?= nl2br(em($d['title'])) ?></p></div>
</section>
<?php }

function sec_process(array $p, array $d): void { ?>
<section id="process" class="max-w-[88rem] mx-auto px-6 md:px-10 pt-32 md:pt-48">
  <p data-rise class="lbl"><?= e($d['label']) ?></p>
  <h2 data-rise class="disp text-[clamp(2.6rem,5.4vw,5rem)] leading-[1.03] mt-8 max-w-3xl font-light"><?= em($d['title']) ?></h2>
  <div class="relative mt-20">
    <div class="h-px bg-ink/15 relative"><div id="proLine" class="absolute inset-0 bg-brass origin-left"></div></div>
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-10 md:gap-8 pt-10">
      <?php foreach ($d['steps'] as $i => $s): ?>
      <div data-rise><div class="disp text-7xl text-brassd/70 font-light"><?= str_pad($i + 1, 2, '0', STR_PAD_LEFT) ?></div><h3 class="disp text-3xl mt-4"><?= e($s[0]) ?></h3><p class="mt-3 text-ink/65 leading-relaxed"><?= e($s[1]) ?></p></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php }

function sec_list(array $p, array $d): void { ?>
<section id="list" class="mt-32 md:mt-48 bg-stone py-24 md:py-36 mx-3 md:mx-6 rounded-[2.5rem] md:rounded-[3.5rem]">
  <div class="max-w-[88rem] mx-auto px-6 md:px-10 grid lg:grid-cols-12 gap-16">
    <div class="lg:col-span-6">
      <p data-rise class="lbl"><?= e($d['label']) ?></p>
      <h2 data-rise class="disp text-[clamp(2.6rem,5vw,4.8rem)] leading-[1.03] mt-8 font-light"><?= em($d['title']) ?></h2>
      <p data-rise class="mt-6 text-ink/65 max-w-md leading-relaxed"><?= e($d['intro']) ?></p>
      <div class="mt-12 border-t border-ink/15">
        <?php foreach (service_titles() as $t): ?><div data-rise class="task" data-t="<?= e($t) ?>" role="checkbox" tabindex="0"><span class="box"></span><span class="disp text-2xl"><?= e($t) ?></span></div><?php endforeach; ?>
      </div>
    </div>
    <div class="lg:col-span-6"><div class="lg:sticky lg:top-28 bg-bone p-8 md:p-14 rounded-[2rem] md:rounded-[2.5rem]">
      <h3 class="disp text-4xl font-light"><?= e($d['form_title']) ?></h3>
      <p id="picked" class="text-xs tracking-[.2em] uppercase text-brassd mt-3 mb-10">Tap the jobs you need done</p>
      <?php lead_form('home-list'); ?></div></div>
  </div>
</section>
<?php }

function sec_gallery(array $p, array $d): void {
    $cols = [0 => [], 1 => [], 2 => []];
    foreach (db()->query("SELECT * FROM projects WHERE visible=1 ORDER BY sort,id")->fetchAll() as $pj) $cols[min(2, max(0, (int)$pj['col']))][] = $pj;
    $hs = [[['h-72 md:h-[500px]'], ['h-48 md:h-[300px]']], [['h-48 md:h-[320px]'], ['h-72 md:h-[480px]']], [['h-72 md:h-[480px]'], ['h-48 md:h-[320px]']]];
    ?>
<section id="gallery" class="pt-32 md:pt-48 overflow-hidden">
  <div class="max-w-[88rem] mx-auto px-6 md:px-10 grid lg:grid-cols-12 gap-8 items-end">
    <div class="lg:col-span-8"><p data-rise class="lbl"><?= e($d['label']) ?></p><h2 data-rise class="disp text-[clamp(2.6rem,5.4vw,5rem)] leading-[1.03] mt-8 font-light"><?= em($d['title']) ?></h2></div>
    <p data-rise class="lg:col-span-4 text-ink/65 leading-relaxed"><?= e($d['intro']) ?></p>
  </div>
  <div class="max-w-[88rem] mx-auto px-6 md:px-10 mt-16 md:mt-40 grid grid-cols-2 md:grid-cols-3 gap-4 md:gap-8 photo">
    <?php foreach ($cols as $ci => $col): if (!$col) continue; ?>
    <div data-col="<?= [60, -60, 110][$ci] ?>" class="<?= $ci === 2 ? 'col-span-2 md:col-span-1 grid grid-cols-2 md:grid-cols-1' : 'grid' ?> gap-4 md:gap-8 content-start">
      <?php foreach ($col as $gi => $g): ?><div data-mask class="overflow-hidden <?= $hs[$ci][$gi % 2][0] ?>"><?= img($g['image'], 'w-full h-full object-cover', ['attr' => ' data-zoom', 'sizes' => '(min-width:768px) 33vw, 50vw']) ?></div><?php endforeach; ?>
    </div>
    <?php endforeach; ?>
  </div>
</section>
<?php }

function sec_pricing(array $p, array $d): void { ?>
<section class="max-w-[88rem] mx-auto px-6 md:px-10 pt-32 md:pt-48">
  <p data-rise class="lbl"><?= e($d['label']) ?></p>
  <h2 data-rise class="disp text-[clamp(2.6rem,5.4vw,5rem)] leading-[1.03] mt-8 font-light"><?= em($d['title']) ?></h2>
  <div class="mt-16 grid md:grid-cols-3 border-t border-ink/20">
    <?php foreach ($d['items'] as $i => $x): ?>
    <div data-rise class="py-12 md:pr-10 <?= $i ? 'md:border-l md:pl-10 border-ink/15' : '' ?> border-b md:border-b-0 border-ink/15"><span class="text-xs tracking-[.2em] text-brassd"><?= str_pad($i + 1, 2, '0', STR_PAD_LEFT) ?></span><h3 class="disp text-4xl mt-4"><?= e($x[0]) ?></h3><p class="mt-4 text-ink/65 leading-relaxed max-w-xs"><?= e($x[1]) ?></p><a href="/#list" class="inline-block mt-8 text-[.7rem] tracking-[.22em] uppercase border-b border-ink pb-1 hover:text-brassd hover:border-brassd transition-colors">Get my price</a></div>
    <?php endforeach; ?>
  </div>
</section>
<?php }

function sec_areas(array $p, array $d): void {
    $live = []; foreach (db()->query("SELECT * FROM pages WHERE type='area' AND status!='trash'")->fetchAll() as $ap) if (page_live($ap)) $live[strtolower($ap['title'])] = $ap; ?>
<section class="max-w-[88rem] mx-auto px-6 md:px-10 pt-32 md:pt-48">
  <p data-rise class="lbl"><?= e($d['label']) ?></p>
  <h2 data-rise class="disp text-[clamp(2.6rem,5.4vw,5rem)] leading-[1.03] mt-8 max-w-4xl font-light"><?= em($d['title']) ?></h2>
  <div class="mt-16 grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-4">
    <?php foreach (areas_list() as $a): $href = isset($live[strtolower($a)]) ? page_href($live[strtolower($a)]) : '/contact.php?city=' . urlencode($a); ?><a href="<?= e($href) ?>" data-rise class="border border-ink/15 rounded-full px-7 md:px-10 py-6 md:py-8 disp text-3xl md:text-4xl font-light hover:bg-ink hover:text-bone transition-colors duration-500 flex justify-between items-end"><?= e($a) ?><span class="text-sm font-body tracking-widest text-brassd"><?= e(c('state')) ?></span></a><?php endforeach; ?>
  </div>
</section>
<?php }

function sec_faq(array $p, array $d): void { faq_block($d); }
function sec_cta(array $p, array $d): void { cta_band($d); }

function sec_svclist(array $p, array $d): void { $svc = services_all(); ?>
<section class="max-w-[88rem] mx-auto px-6 md:px-10 pt-28 md:pt-40 space-y-28 md:space-y-44">
  <?php foreach ($svc as $i => $s): $flip = $i % 2; ?>
  <article class="grid lg:grid-cols-12 gap-10 md:gap-16 items-center">
    <div class="lg:col-span-7 photo <?= $flip ? 'lg:order-2' : '' ?>"><div data-mask class="overflow-hidden aspect-[4/3] !rounded-[2rem] md:!rounded-[3rem]"><?= img($s['image'], 'w-full h-full object-cover', ['attr' => ' data-zoom', 'alt' => ($m = media_get($s['image'])) && $m['alt'] ? $m['alt'] : $s['title'], 'sizes' => '(min-width:1024px) 58vw, 100vw']) ?></div></div>
    <div class="lg:col-span-5 <?= $flip ? 'lg:order-1' : '' ?>">
      <span data-rise class="disp text-8xl md:text-9xl font-light text-brassd/35 leading-none"><?= str_pad($i + 1, 2, '0', STR_PAD_LEFT) ?></span>
      <h2 data-rise class="disp text-4xl md:text-6xl leading-[1.05] mt-2 font-light"><?php $live = !$s['placeholder'] && page_live($s); echo $live ? '<a href="' . e(page_href($s)) . '">' . e($s['title']) . '</a>' : e($s['title']); ?></h2>
      <p data-rise class="mt-6 text-ink/65 leading-relaxed max-w-sm"><?= e($s['summary']) ?></p>
      <a data-rise href="/#list" class="btn-line dark mt-10">Add to my list <span class="ar">&#8594;</span></a>
    </div>
  </article>
  <?php endforeach; ?>
</section>
<?php }

function sec_note(array $p, array $d): void { ?>
<section class="max-w-[88rem] mx-auto px-6 md:px-10 pt-32 md:pt-44">
  <div data-rise class="border border-ink/15 rounded-[2.5rem] px-8 md:px-14 py-12 grid md:grid-cols-12 gap-8 items-center">
    <h2 class="disp text-4xl md:text-5xl font-light md:col-span-5"><?= em($d['title']) ?></h2>
    <p class="md:col-span-7 text-ink/65 text-lg leading-relaxed"><?= e($d['body']) ?></p>
  </div>
</section>
<?php }

function sec_story(array $p, array $d): void { $paras = paragraphs($d['body']); if (!$paras) return; ?>
<section class="max-w-5xl mx-auto px-6 md:px-10 pt-28 md:pt-44">
  <p class="scrub disp text-[clamp(2rem,3.8vw,3.6rem)] leading-[1.18] font-light"><?= scrub_words($paras[0]) ?></p>
  <div class="mt-16 grid md:grid-cols-2 gap-10 text-ink/70 leading-relaxed text-lg"><?php foreach (array_slice($paras, 1) as $x): ?><p data-rise><?= nl2br(e($x)) ?></p><?php endforeach; ?></div>
</section>
<?php }

function sec_photos3(array $p, array $d): void { ?>
<section class="max-w-[88rem] mx-auto px-6 md:px-10 pt-28 md:pt-44 grid md:grid-cols-3 gap-4 md:gap-8 photo">
  <div data-mask class="overflow-hidden md:mt-20 aspect-[3/4]"><?= img($d['a'], 'w-full h-full object-cover', ['attr' => ' data-zoom', 'sizes' => '(min-width:768px) 33vw, 100vw']) ?></div>
  <div data-mask class="overflow-hidden aspect-[3/4]"><?= img($d['b'], 'w-full h-full object-cover', ['attr' => ' data-zoom', 'sizes' => '(min-width:768px) 33vw, 100vw']) ?></div>
  <div data-mask class="overflow-hidden md:mt-40 aspect-[3/4]"><?= img($d['c'], 'w-full h-full object-cover', ['attr' => ' data-zoom', 'sizes' => '(min-width:768px) 33vw, 100vw']) ?></div>
</section>
<?php }

function sec_values(array $p, array $d): void { ?>
<section class="max-w-[88rem] mx-auto px-6 md:px-10 pt-32 md:pt-48">
  <p data-rise class="lbl"><?= e($d['label']) ?></p><h2 data-rise class="disp text-[clamp(2.6rem,5.4vw,5rem)] leading-[1.03] mt-8 font-light"><?= em($d['title']) ?></h2>
  <div class="mt-16 grid md:grid-cols-3 gap-4 md:gap-5">
    <?php foreach ($d['items'] as $i => $v): ?>
    <div data-rise class="border border-ink/15 rounded-[2rem] p-10 min-h-[300px] flex flex-col justify-between hover:bg-ink hover:text-bone transition-colors duration-500"><span class="disp text-6xl text-brassd font-light"><?= str_pad($i + 1, 2, '0', STR_PAD_LEFT) ?></span><div><h3 class="disp text-3xl"><?= e($v[0]) ?></h3><p class="mt-3 text-sm opacity-70 leading-relaxed"><?= e($v[1]) ?></p></div></div>
    <?php endforeach; ?>
  </div>
</section>
<?php }

function sec_stats(array $p, array $d): void { ?>
<section class="max-w-[88rem] mx-auto px-6 md:px-10 pt-24 grid grid-cols-2 md:grid-cols-4 border-t border-ink/20 mt-24">
  <?php foreach ($d['items'] as $i => $s): ?>
  <div data-rise class="py-8 <?= $i ? 'md:border-l md:pl-8 border-ink/15' : '' ?>"><div class="disp text-7xl font-light"><span data-count="<?= e($s[0]) ?>">0</span></div><div class="mt-2 text-[.64rem] tracking-[.24em] uppercase text-ink/55"><?= e($s[1]) ?></div></div>
  <?php endforeach; ?>
</section>
<?php }

function sec_contact(array $p, array $d): void { ?>
<section class="max-w-[88rem] mx-auto px-6 md:px-10 pt-24 md:pt-36 grid lg:grid-cols-12 gap-16">
  <div class="lg:col-span-5">
    <dl class="border-t border-ink/20">
      <div data-rise class="py-8 border-b border-ink/20"><dt class="lbl">Phone</dt><dd class="disp text-5xl mt-4 font-light"><a href="tel:<?= e(c('phone_raw')) ?>"><?= e(c('phone')) ?></a></dd></div>
      <div data-rise class="py-8 border-b border-ink/20"><dt class="lbl">Email</dt><dd class="disp text-3xl mt-4 font-light"><?= e(c('email')) ?></dd></div>
      <div data-rise class="py-8 border-b border-ink/20"><dt class="lbl">Hours</dt><dd class="disp text-3xl mt-4 font-light"><?= e(c('hours')) ?></dd></div>
      <div data-rise class="py-8 border-b border-ink/20"><dt class="lbl">Service area</dt><dd class="mt-5 flex flex-wrap gap-x-6 gap-y-2"><?php foreach (areas_list() as $a): ?><a href="/contact.php?city=<?= urlencode($a) ?>" class="disp text-2xl hover:text-brassd transition-colors"><?= e($a) ?></a><?php endforeach; ?></dd></div>
    </dl>
    <div data-mask class="mt-12 overflow-hidden aspect-[4/3] photo"><?= img($d['image'], 'w-full h-full object-cover', ['attr' => ' data-zoom', 'sizes' => '(min-width:1024px) 40vw, 100vw']) ?></div>
  </div>
  <div class="lg:col-span-7"><div data-rise class="lg:sticky lg:top-28 bg-stone p-8 md:p-14 rounded-[2rem] md:rounded-[2.5rem]">
    <?php if (isset($_GET['err'])): ?><p class="mb-6 bg-red-50 text-red-700 px-4 py-3 text-sm" role="alert">Please add your name and a working phone number.</p><?php endif; ?>
    <h2 class="disp text-4xl md:text-5xl font-light mb-10"><?= e($d['form_title']) ?></h2>
    <?php lead_form('contact-page'); ?>
  </div></div>
</section>
<?php if (!empty($_GET['city'])): ?><script>document.addEventListener('DOMContentLoaded',function(){var s=document.querySelector('select[name=city]');if(s)for(var o of s.options)if(o.text==<?= json_encode((string)$_GET['city']) ?>)s.value=o.text})</script><?php endif; ?>
<?php }

function sec_body(array $p, array $d): void { ?>
<section class="max-w-3xl mx-auto px-6 md:px-10 pt-24 md:pt-36">
  <div class="rich text-ink/75 text-lg leading-relaxed"><?= render_rich($d['html']) ?></div>
</section>
<?php }

function sec_children(array $p, array $d): void {
    $q = db()->prepare("SELECT * FROM pages WHERE parent_id=? AND status!='trash' ORDER BY sort,title"); $q->execute([$p['id']]);
    $kids = array_filter($q->fetchAll(), fn($k) => page_live($k) && !$k['placeholder']); if (!$kids) return; ?>
<section class="max-w-[88rem] mx-auto px-6 md:px-10 pt-24">
  <h2 data-rise class="disp text-4xl md:text-5xl font-light"><?= e($d['title']) ?></h2>
  <div class="mt-10 grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-4"><?php foreach ($kids as $k): ?><a href="<?= e(page_href($k)) ?>" class="border border-ink/15 rounded-full px-7 py-6 disp text-3xl hover:bg-ink hover:text-bone transition-colors duration-500"><?= e($k['title']) ?></a><?php endforeach; ?></div>
</section>
<?php }

function sec_related(array $p, array $d): void {
    $others = array_filter(services_all(true), fn($s) => $s['id'] != $p['id'] && !$s['placeholder']); if (!$others) return; ?>
<section class="max-w-[88rem] mx-auto px-6 md:px-10 pt-24">
  <h2 data-rise class="disp text-4xl md:text-5xl font-light"><?= e($d['title']) ?></h2>
  <div class="mt-10 grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-4"><?php foreach (array_slice($others, 0, 8) as $k): ?><a href="<?= e(page_href($k)) ?>" class="border border-ink/15 rounded-[2rem] px-6 py-5 disp text-2xl hover:bg-ink hover:text-bone transition-colors duration-500"><?= e($k['title']) ?></a><?php endforeach; ?></div>
</section>
<?php }

function render_thanks(array $p, bool $preview): void {
    $d = page_sections($p)[0]['data'] ?? ['text' => ''];
    page_head($p, $preview); ?>
<section class="relative overflow-hidden min-h-[100svh] pt-20 grid place-items-center px-5 text-center">
  <div class="blob absolute -top-20 -left-20 w-96 h-96 rounded-full bg-brass/20 blur-3xl"></div>
  <div class="blob absolute bottom-0 right-0 w-96 h-96 rounded-full bg-ink/10 blur-3xl"></div>
  <canvas id="confetti" class="absolute inset-0 w-full h-full pointer-events-none"></canvas>
  <div class="relative max-w-2xl">
    <svg class="mx-auto" width="120" height="120" viewBox="0 0 120 120" fill="none" aria-hidden="true"><circle id="tkC" cx="60" cy="60" r="54" stroke="#0E0F0D" stroke-width="1.5"/><path id="tkP" d="M34 62l17 17 35-38" stroke="#B08D57" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
    <h1 data-words class="disp font-light text-[clamp(3rem,7vw,6rem)] mt-10 leading-[1.02]"><?= words($p['h1']) ?></h1>
    <p class="hero-in mt-6 text-lg text-ink/65 max-w-md mx-auto"><?= e($d['text']) ?> <a class="text-brassd underline" href="tel:<?= e(c('phone_raw')) ?>"><?= e(c('phone')) ?></a>.</p>
    <a data-magnet href="/" class="hero-in btn-line dark mt-10">Back to home</a>
  </div>
</section>
<script>
addEventListener('load',function(){
  if(!window.gsap) return;
  var c=document.getElementById('tkC'),p=document.getElementById('tkP');
  [c,p].forEach(function(el){var l=el.getTotalLength();el.style.strokeDasharray=l;el.style.strokeDashoffset=l;});
  gsap.to(c,{strokeDashoffset:0,duration:1,ease:'power2.inOut'});
  gsap.to(p,{strokeDashoffset:0,duration:.6,delay:.9,ease:'power2.out'});
  if(matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  var cv=document.getElementById('confetti'),x=cv.getContext('2d'),W,H,bits=[];
  function size(){W=cv.width=cv.offsetWidth;H=cv.height=cv.offsetHeight}size();
  var cols=['#B08D57','#C9A66B','#0E0F0D','#8A6B3C'];
  for(var i=0;i<90;i++)bits.push({x:W/2,y:H*.35,vx:(Math.random()-.5)*14,vy:-Math.random()*13-3,r:Math.random()*3+2,a:Math.random()*6,c:cols[i%4],life:1});
  var t0=null;(function f(t){if(!t0)t0=t;x.clearRect(0,0,W,H);var alive=0;
    bits.forEach(function(b){b.vy+=.3;b.x+=b.vx;b.y+=b.vy;b.a+=.15;b.life-=.006;if(b.life>0&&b.y<H+20){alive++;x.save();x.globalAlpha=Math.max(b.life,0);x.translate(b.x,b.y);x.rotate(b.a);x.fillStyle=b.c;x.fillRect(-b.r,-b.r/2,b.r*2,b.r);x.restore();}});
    if(alive)requestAnimationFrame(f);})(0);
});
</script>
<?php page_foot(); }
