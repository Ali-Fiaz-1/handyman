<?php
require_once __DIR__ . '/seo.php';

/** Start a public page. $p is the page row. */
function page_head(array $p, bool $preview = false): void {
    global $__faqs; $__faqs = faqs_for_page((int)$p['id']);
    $solid = ($p['template'] === 'thanks');
    ?><!DOCTYPE html>
<html lang="<?= e(substr($p['locale'] ?: 'en-US', 0, 2)) ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?= seo_head_tags($p, $preview, $__faqs) ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400;1,500&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script>
tailwind.config = { theme: { extend: {
  colors: { bone:'#F3EFE8', stone:'#E7E1D6', ink:'#0E0F0D', forest:'#16231D', brass:'#B08D57', brassd:'#8A6B3C' },
  fontFamily: { disp:['Cormorant Garamond','serif'], body:['Inter','sans-serif'] }
}}}
</script>
<link rel="stylesheet" href="/assets/site.css">
</head>
<body class="bg-bone text-ink font-body font-light antialiased">
<?php if ($preview): ?><div style="position:fixed;bottom:12px;left:50%;transform:translateX(-50%);z-index:9999;background:#B08D57;color:#0E0F0D;padding:8px 18px;border-radius:99px;font:500 12px Inter,sans-serif;letter-spacing:.12em;text-transform:uppercase">Preview, not public</div><?php endif; ?>
<?php if (c('discourage') === '1' && is_admin()): ?><div style="position:fixed;top:0;left:0;right:0;z-index:9999;background:#b91c1c;color:#fff;text-align:center;padding:6px;font:500 12px Inter,sans-serif">Search engines are discouraged for this site (set in SEO tools).</div><?php endif; ?>
<div id="tape" class="fixed top-0 left-0 w-full z-[60] origin-left scale-x-0"></div>
<header id="hdr" class="fixed top-0 inset-x-0 z-50 <?= $solid ? 'scrolled solid' : '' ?>" data-solid="<?= $solid ? 1 : 0 ?>">
  <div class="hin max-w-[88rem] mx-auto px-6 md:px-10 h-16 md:h-[4.5rem] flex items-center justify-between">
    <a href="/" class="hlink leading-none whitespace-nowrap">
      <span class="disp text-lg md:text-xl font-medium tracking-[.14em] uppercase block"><?= e(c('brand')) ?></span>
      <span class="hidden md:block text-[.55rem] tracking-[.35em] uppercase opacity-70 mt-1"><?= e(c('city')) ?>, <?= e(c('state')) ?></span>
    </a>
    <nav class="hidden lg:flex gap-9 text-[.66rem] font-medium tracking-[.22em] uppercase" aria-label="Main">
      <?php foreach (menu_items('header') as $m): ?><a class="hlink opacity-80 hover:opacity-100 transition-opacity" href="<?= e($m['href']) ?>"><?= e($m['label']) ?></a><?php endforeach; ?>
    </nav>
    <div class="flex items-center gap-5">
      <a href="tel:<?= e(c('phone_raw')) ?>" class="hlink hidden xl:block text-[.8rem] tracking-wide whitespace-nowrap"><?= e(c('phone')) ?></a>
      <a href="/#list" class="hbtn hidden lg:inline-flex whitespace-nowrap">Request a quote</a>
      <button id="burger" class="hlink lg:hidden w-10 h-10 grid place-items-center" aria-label="Menu" aria-expanded="false" aria-controls="mobileMenu"><svg width="24" height="12" fill="none" stroke="currentColor" stroke-width="1.3" viewBox="0 0 26 14"><path d="M0 1h26M8 13h18"/></svg></button>
    </div>
  </div>
</header>
<nav id="mobileMenu" class="lg:hidden fixed inset-x-0 top-16 bottom-0 z-40 bg-ink text-bone px-8 pt-12 flex-col gap-6 disp text-5xl font-light" aria-label="Mobile">
  <?php foreach (menu_items('header') as $m): ?><a href="<?= e($m['href']) ?>"><?= e($m['label']) ?></a><?php endforeach; ?>
  <a href="tel:<?= e(c('phone_raw')) ?>" class="text-base font-body tracking-widest mt-8 text-brass"><?= e(c('phone')) ?></a>
</nav>
<div id="cursor" class="hidden md:block fixed top-0 left-0 z-[90] pointer-events-none -translate-x-1/2 -translate-y-1/2"></div>
<main>
<?php }

function page_foot(): void {
    $fb = block_get('footer'); $cols = [];
    foreach (db()->query("SELECT DISTINCT col FROM menus WHERE location='footer' ORDER BY sort,id")->fetchAll(PDO::FETCH_COLUMN) as $col) $cols[$col ?: 'Explore'] = [];
    foreach (menu_items('footer') as $m) $cols[$m['col'] ?: 'Explore'][] = $m;
    $consent = c('consent_required') === '1' && (trim(c('ga4')) || trim(c('gtm')) || trim(c('fb_pixel')));
    ?>
</main>
<footer class="relative bg-ink text-bone mt-32 md:mt-44 overflow-hidden photo mx-3 md:mx-6 mb-3 md:mb-6 rounded-[2.5rem] md:rounded-[3.5rem]">
  <img src="/img/workshop.jpg" alt="" aria-hidden="true" loading="lazy" class="absolute inset-0 w-full h-full object-cover opacity-45">
  <div class="absolute inset-0 bg-gradient-to-b from-ink via-ink/70 to-ink/90"></div>
  <div class="absolute -top-32 left-1/4 w-[520px] h-[520px] rounded-full bg-brass/25 blur-[120px]"></div>
  <div class="relative max-w-[88rem] mx-auto px-6 md:px-10 pt-24 pb-8">
    <div class="grid lg:grid-cols-12 gap-10 items-end mb-12">
      <p class="lg:col-span-8 disp text-[clamp(2.4rem,5vw,4.6rem)] leading-[1.04] font-light"><?= em($fb['title'] ?? 'Small jobs, finished *properly*.') ?></p>
      <div class="lg:col-span-4 lg:text-right"><a href="/#list" class="btn btn-brass">Request a quote <span class="ar">&#8594;</span></a></div>
    </div>
    <div class="glass-dark !rounded-[2rem] md:!rounded-[3rem] p-8 md:p-12 grid md:grid-cols-12 gap-10 text-sm">
      <div class="md:col-span-4">
        <div class="disp text-3xl uppercase tracking-[.1em] font-normal"><?= e(c('brand')) ?></div>
        <div class="text-[.6rem] tracking-[.35em] uppercase text-brass mt-2"><?= e(c('city')) ?>, <?= e(c('state')) ?></div>
        <p class="mt-6 text-bone/70 leading-relaxed max-w-xs"><?= e($fb['blurb'] ?? '') ?></p>
      </div>
      <?php foreach ($cols as $title => $items): ?>
      <div class="md:col-span-2"><div class="lbl light mb-6"><?= e($title) ?></div><ul class="space-y-3 text-bone/80"><?php foreach ($items as $m): ?><li><a class="hover:text-brass transition-colors" href="<?= e($m['href']) ?>"><?= e($m['label']) ?></a></li><?php endforeach; ?></ul></div>
      <?php endforeach; ?>
      <div class="md:col-span-3"><div class="lbl light mb-6">Get in touch</div>
        <ul class="space-y-4 text-bone/85">
          <li><span class="block text-[.6rem] tracking-[.25em] uppercase text-bone/45 mb-1">Email</span><a class="hover:text-brass transition-colors break-all" href="mailto:<?= e(c('email')) ?>"><?= e(c('email')) ?></a></li>
          <li><span class="block text-[.6rem] tracking-[.25em] uppercase text-bone/45 mb-1">Phone</span><a class="hover:text-brass transition-colors" href="tel:<?= e(c('phone_raw')) ?>"><?= e(c('phone')) ?></a></li>
          <li><span class="block text-[.6rem] tracking-[.25em] uppercase text-bone/45 mb-1">Hours</span><?= e(c('hours')) ?></li>
          <?php if (c('street')): ?><li><span class="block text-[.6rem] tracking-[.25em] uppercase text-bone/45 mb-1">Address</span><?= e(c('street')) ?>, <?= e(c('city')) ?>, <?= e(c('state')) ?> <?= e(c('postal')) ?></li><?php endif; ?>
        </ul></div>
      <div class="md:col-span-3"><div class="lbl light mb-6">Service area</div><ul class="grid grid-cols-2 gap-x-4 gap-y-3 text-bone/80"><?php foreach (areas_list() as $a): ?><li><a class="hover:text-brass transition-colors" href="/contact.php?city=<?= urlencode($a) ?>"><?= e($a) ?></a></li><?php endforeach; ?></ul></div>
    </div>
    <div class="glass-dark !rounded-[2rem] md:!rounded-full mt-5 px-6 md:px-8 py-4 flex flex-wrap items-center justify-between gap-3 text-xs tracking-wider text-bone/65">
      <span>&copy; <?= date('Y') ?> <?= e(c('brand')) ?>. All rights reserved. Designed and developed by <a href="https://systematicitsolutions.com/" target="_blank" rel="noopener" class="text-brass hover:text-bone underline underline-offset-4 transition-colors">Systematic IT Solutions</a></span>
      <a href="#" onclick="window.scrollTo({top:0,behavior:'smooth'});return false;" class="hover:text-brass transition-colors tracking-[.2em] uppercase">Back to top &#8593;</a>
    </div>
  </div>
</footer>
<?php if ($consent): ?><div id="consent" style="display:none;position:fixed;left:12px;right:12px;bottom:12px;z-index:9998;max-width:520px;margin:auto" class="glass-dark !rounded-[2rem] px-6 py-4 text-sm text-bone"><span>We use analytics cookies to improve this site.</span> <button type="button" onclick="localStorage.setItem('cookie_ok','1');window.__loadTracking&&window.__loadTracking();document.getElementById('consent').remove()" class="ml-3 underline text-brass">Accept</button> <button type="button" onclick="localStorage.setItem('cookie_ok','0');document.getElementById('consent').remove()" class="ml-2 underline">Decline</button></div><script>if(localStorage.getItem('cookie_ok')===null)document.getElementById('consent').style.display='block'</script><?php endif; ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/lenis@1.1.13/dist/lenis.min.js"></script>
<script src="/assets/site.js"></script>
</body></html>
<?php }

function words(string $s): string {
    return implode(' ', array_map(fn($x) => '<span class="inline-block overflow-hidden align-bottom pb-[.14em] -mb-[.14em]"><span class="w inline-block">' . e($x) . '</span></span>', explode(' ', $s)));
}
function scrub_words(string $s): string { return implode(' ', array_map(fn($w) => '<span class="sw">' . e($w) . '</span>', explode(' ', $s))); }

function lead_form(string $source): void { ?>
<form action="/contact.php" method="post" class="space-y-7" id="leadform">
  <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
  <input type="hidden" name="source" value="<?= e($source) ?>">
  <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off">
  <input type="hidden" name="tasks" id="tasksField">
  <div class="grid sm:grid-cols-2 gap-x-8 gap-y-7">
    <label class="fld">Name<input required name="name" class="inp" autocomplete="name"></label>
    <label class="fld">Phone<input required name="phone" type="tel" class="inp" autocomplete="tel"></label>
    <label class="fld">Email (optional)<input name="email" type="email" class="inp" autocomplete="email"></label>
    <label class="fld">City<select name="city" class="inp"><?php foreach (areas_list() as $a): ?><option><?= e($a) ?></option><?php endforeach; ?><option>Other Valley city</option></select></label>
  </div>
  <label class="fld">Notes<textarea name="message" rows="2" class="inp" placeholder="Door height, wall type, preferred days"></textarea></label>
  <button class="btn w-full justify-between">Get my price <span class="ar">&#8594;</span></button>
  <p class="text-xs text-ink/55">We only use your details to reply about this request.</p>
</form>
<?php }

function hero_banner(array $p, array $d): void {
    $img = $d['image'] ?? ''; ?>
<section class="relative min-h-[80svh] bg-ink text-bone overflow-hidden flex items-end photo rounded-b-[2.5rem] md:rounded-b-[3.5rem]">
  <?= img($img, 'absolute inset-0 w-full h-[115%] object-cover', ['eager' => true, 'attr' => ' data-parallax="60"']) ?>
  <div class="absolute inset-0 bg-gradient-to-t from-ink/90 via-ink/45 to-ink/60"></div>
  <div class="relative w-full max-w-[88rem] mx-auto px-6 md:px-10 pb-16 md:pb-24 pt-40">
    <?php if (!empty($d['kicker'])): ?><p class="hero-in lbl light"><?= e($d['kicker']) ?></p><?php endif; ?>
    <h1 data-words class="disp text-[clamp(2.4rem,5.4vw,5rem)] mt-7 leading-[1.04] font-light max-w-4xl"><?= words($p['h1']) ?></h1>
    <?php if (!empty($d['sub'])): ?><p class="hero-in mt-7 text-base md:text-lg text-bone/75 max-w-lg leading-relaxed"><?= e($d['sub']) ?></p><?php endif; ?>
  </div>
</section>
<?php }

function cta_band(array $own = []): void {
    $b = block_get('cta'); $title = trim($own['title'] ?? '') !== '' ? $own['title'] : ($b['title'] ?? 'Your list will not shrink on its own.'); ?>
<section class="relative mt-32 md:mt-44 bg-ink text-bone overflow-hidden photo mx-3 md:mx-6 rounded-[2.5rem] md:rounded-[3.5rem]">
  <?= img('img/workshop.jpg', 'absolute inset-0 w-full h-full object-cover opacity-30', ['attr' => ' data-zoom']) ?>
  <div class="relative max-w-[88rem] mx-auto px-6 md:px-10 py-24 md:py-36"><div class="glass-dark !rounded-[2.5rem] md:!rounded-[3.5rem] px-6 py-20 md:py-28 text-center">
    <p data-rise class="lbl light justify-center"><?= e($b['kicker'] ?? 'Start here') ?></p>
    <h2 data-rise class="disp text-[clamp(2.6rem,6.5vw,6rem)] leading-[1.03] mt-8 max-w-4xl mx-auto font-light"><?= em($title) ?></h2>
    <div data-rise class="mt-12 flex flex-wrap justify-center gap-4"><a href="/#list" class="btn btn-brass"><?= e($b['btn'] ?? 'Request a quote') ?> <span class="ar">&#8594;</span></a><a href="tel:<?= e(c('phone_raw')) ?>" class="btn-line">Call <?= e(c('phone')) ?></a></div>
  </div></div>
</section>
<?php }

function faq_block(array $d = []): void {
    global $__faqs; if (empty($__faqs)) return; ?>
<section id="faq" class="max-w-[88rem] mx-auto px-6 md:px-10 pt-32 md:pt-44 grid lg:grid-cols-12 gap-12">
  <div class="lg:col-span-4"><p data-rise class="lbl">FAQ</p><h2 data-rise class="disp text-[clamp(2.4rem,4.5vw,4.2rem)] leading-[1.05] mt-6 font-light"><?= em($d['title'] ?? 'Questions people ask *first*.') ?></h2></div>
  <div class="lg:col-span-8 border-t border-ink/20">
    <?php foreach ($__faqs as $i => $f): ?>
    <div data-rise class="faq border-b border-ink/20"><button class="faq-q w-full grid grid-cols-[3rem_1fr_auto] items-center gap-4 text-left py-7" aria-expanded="false"><span class="text-xs tracking-widest text-brassd"><?= str_pad($i + 1, 2, '0', STR_PAD_LEFT) ?></span><span class="disp text-2xl md:text-3xl"><?= e($f['q']) ?></span><span class="plus text-2xl font-extralight">+</span></button><div class="faq-a h-0 overflow-hidden"><p class="pb-8 pl-[4rem] text-ink/70 max-w-2xl leading-relaxed"><?= nl2br(e($f['a'])) ?></p></div></div>
    <?php endforeach; ?>
  </div>
</section>
<?php }
