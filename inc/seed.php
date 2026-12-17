<?php
// One time migration: moves what used to be written in the page files into the database.
require_once __DIR__ . '/sections.php';

function seed_all(PDO $p): void {
    if ($p->query("SELECT COUNT(*) FROM pages")->fetchColumn() > 0) return;
    $old = []; foreach ($p->query("SELECT k,v FROM content") as $r) $old[$r['k']] = $r['v'];
    $now = date('Y-m-d H:i:s');
    $ins = $p->prepare("INSERT INTO pages(type,template,system,slug,path,title,h1,status,seo_title,seo_desc,robots_index,in_sitemap,summary,image,sections,sort,listed,placeholder,parent_id,created_at,updated_at,published_at) VALUES(:type,:template,:system,:slug,:path,:title,:h1,:status,:seo_title,:seo_desc,:ri,:sm,:summary,:image,:sections,:sort,:listed,:ph,:parent,:now,:now,:now)");
    $add = function (array $a) use ($ins, $now) {
        $ins->execute($a + [':type' => 'page', ':system' => 0, ':summary' => '', ':image' => '', ':sections' => '[]', ':sort' => 0, ':listed' => 1, ':ph' => 0, ':parent' => null, ':ri' => 1, ':sm' => 1, ':status' => 'published', ':now' => $now]);
        return null;
    };
    $brand = $old['brand'] ?? 'Valley Fix Handyman';
    $sec = fn(array $over) => json_encode($over, JSON_UNESCAPED_UNICODE);
    $homeData = [['type' => 'hero_home', 'visible' => true, 'data' => ['sub' => $old['hero_sub'] ?? 'Sticky doors, loose railings, a TV that still sits on the floor. Tell us what is on your list and one local handyman shows up with the right tools and gets through it.']]];
    $add([':template' => 'home', ':system' => 1, ':slug' => '', ':path' => 'index.php', ':title' => 'Home', ':h1' => $old['hero_title'] ?? 'The to do list you keep moving to next weekend. Done in one visit.', ':seo_title' => $old['meta_title'] ?? "Handyman Service in Phoenix, AZ | $brand", ':seo_desc' => $old['meta_desc'] ?? 'Need a handyman in Phoenix? We fix doors, hang TVs, patch drywall, assemble furniture and clear your whole to do list. Free quotes, text us a photo.', ':sections' => $sec($homeData)]);
    $add([':template' => 'services', ':system' => 1, ':slug' => 'services', ':path' => 'services.php', ':title' => 'Services', ':h1' => 'Handyman services across Phoenix and the Valley.', ':seo_title' => "Handyman Services in Phoenix, AZ | $brand", ':seo_desc' => 'Door repair, TV mounting, drywall patching, fixture swaps, furniture assembly and more across Phoenix, Scottsdale, Tempe and Mesa.', ':sections' => $sec([['type' => 'hero', 'visible' => true, 'data' => ['kicker' => 'Services', 'sub' => 'Twelve everyday jobs, bundled into one visit whenever you like.', 'image' => 'img/walldrill.jpg']]])]);
    $aboutBody = $old['about_body'] ?? null;
    $aboutData = [['type' => 'hero', 'visible' => true, 'data' => ['kicker' => 'About us', 'sub' => '', 'image' => 'img/craftsman.jpg']]];
    if ($aboutBody) $aboutData[] = ['type' => 'story', 'visible' => true, 'data' => ['body' => $aboutBody]];
    $aboutData[] = ['type' => 'cta', 'visible' => true, 'data' => ['title' => 'Ready to cross a few things off?']];
    $add([':template' => 'about', ':system' => 1, ':slug' => 'about', ':path' => 'about.php', ':title' => 'About', ':h1' => $old['about_title'] ?? 'A small crew that treats your house like our own.', ':seo_title' => "About | $brand, Handyman in Phoenix, AZ", ':seo_desc' => "Meet the small local crew behind $brand. Honest prices, tidy work and fixes built for Arizona homes.", ':sections' => $sec($aboutData)]);
    $add([':template' => 'contact', ':system' => 1, ':slug' => 'contact', ':path' => 'contact.php', ':title' => 'Contact', ':h1' => 'Tell us what is broken.', ':seo_title' => "Contact | $brand, Handyman in Phoenix, AZ", ':seo_desc' => 'Request a free handyman quote in Phoenix, Scottsdale, Tempe, Mesa and nearby. Call or send a few details and photos.', ':sections' => $sec([['type' => 'hero', 'visible' => true, 'data' => ['kicker' => 'Contact', 'sub' => 'Call, or fill in the form and we will come back with a price. Photos help, and you can text them after.', 'image' => 'img/door.jpg']]])]);
    $add([':template' => 'thanks', ':system' => 1, ':slug' => 'thanks', ':path' => 'thanks.php', ':title' => 'Thank you', ':h1' => 'Got it. We are on it.', ':seo_title' => "Thank you | $brand", ':seo_desc' => 'We got your request.', ':ri' => 0, ':sm' => 0]);
    $add([':template' => 'hub', ':slug' => 'areas', ':path' => '/areas/', ':title' => 'Areas we cover', ':h1' => 'Areas we cover', ':status' => 'draft', ':ph' => 1, ':ri' => 0, ':seo_title' => '', ':seo_desc' => '']);
    // services as pages (draft placeholders until the owner writes real content)
    $svc = $p->prepare("INSERT INTO pages(type,template,slug,path,title,h1,status,placeholder,robots_index,in_sitemap,summary,image,sort,listed,parent_id,created_at,updated_at) VALUES('service','service',?,?,?,?, 'draft',1,0,1,?,?,?,1,2,?,?)");
    foreach (services_default() as $i => $s) { $slug = slugify($s[0]); $svc->execute([$slug, "/services/$slug/", $s[0], $s[0], $s[1], 'img/' . $s[2] . '.jpg', $i + 1, $now, $now]); }
    // FAQs
    $faq = json_decode($old['faq'] ?? '', true);
    if (!$faq) $faq = [
        ['How fast can someone come out?', 'It depends on the week and on your list. Tell us if it is urgent, like a door that will not lock, and we will give you the earliest day we have.'],
        ['Do you charge for quotes?', 'No. Send photos or a short description and we give you a price range before anyone drives out. If the job turns out different on site, we tell you before we continue.'],
        ['What jobs are too big for a handyman?', 'Anything that needs a licensed trade, like panel upgrades, gas lines or major plumbing, goes to a licensed pro. We will say so honestly instead of guessing.'],
        ['Can you bundle small jobs into one visit?', 'Yes, and it is the best way to save money. Tick everything on the list builder and we price the visit as a package instead of charging a trip each time.'],
        ['Do I need to be home?', 'For first visits we prefer it. After that, you can leave a lockbox code and we send photos when the work is done.'],
    ];
    $fi = $p->prepare("INSERT INTO faqs(q,a,sort,owner_page_id) VALUES(?,?,?,1)"); $fp = $p->prepare("INSERT OR IGNORE INTO faq_pages(faq_id,page_id) VALUES(?,?)");
    foreach ($faq as $i => $f) { $fi->execute([$f[0], $f[1], $i]); $id = $p->lastInsertId(); foreach ([1, 2, 4] as $pg) $fp->execute([$id, $pg]); }
    // menus
    $mi = $p->prepare("INSERT INTO menus(location,label,page_id,url,sort,col) VALUES(?,?,?,?,?,?)");
    foreach ([['header', 'Services', null, 'index.php#services'], ['header', 'About', 3, ''], ['header', 'FAQ', null, 'index.php#faq'], ['header', 'Contact', 4, ''], ['footer', 'Home', 1, ''], ['footer', 'Services', 2, ''], ['footer', 'About', 3, ''], ['footer', 'Contact', 4, '']] as $i => $m)
        $mi->execute([$m[0], $m[1], $m[2], $m[3], $i, $m[0] === 'footer' ? 'Explore' : '']);
    // projects (gallery)
    $pj = $p->prepare("INSERT INTO projects(title,image,sort,col) VALUES(?,?,?,?)");
    foreach ([['Wall drilling in a living room', 'img/walldrill.jpg', 0, 0], ['Bracket fixing with a drill', 'img/socket.jpg', 1, 0], ['Hard hat drilling into a wall', 'img/handywoman.jpg', 2, 1], ['Checking a cut piece of timber', 'img/timber.jpg', 3, 1], ['Screwing into a wall', 'img/redshirt.jpg', 4, 2], ['Fitting a door hinge', 'img/door.jpg', 5, 2]] as $r) $pj->execute($r);
    // blocks
    $b = $p->prepare("INSERT INTO blocks(k,label,data) VALUES(?,?,?)");
    $b->execute(['cta', 'Call to action band (before the footer)', json_encode(['kicker' => 'Start here', 'title' => 'Your list will not shrink on its own.', 'btn' => 'Request a quote'])]);
    $b->execute(['footer', 'Footer heading and blurb', json_encode(['title' => 'Small jobs, finished *properly*.', 'blurb' => 'A small local crew for the jobs that keep slipping to next weekend. Priced before we arrive, tidy when we leave.'])]);
    // media: register the pictures already on the site
    $alts = ['craftsman' => 'Handyman in overalls working at a bench', 'door' => 'Hands fitting a hinge on a door', 'drillman' => 'Grey haired handyman in overalls checking a cordless drill', 'handywoman' => 'Handywoman in a hard hat drilling into a wall', 'hinge' => 'Hand fitting a door hinge with a drill', 'kitchen' => 'Man adjusting an upper kitchen cabinet', 'painting' => 'Handyman painting trim around a window in a bright room', 'redshirt' => 'Man in a red shirt putting a screw into a wall', 'slidingdoor' => 'Bright finished Phoenix home interior with a white sliding door', 'socket' => 'Gloved hands fixing a wall bracket with a drill', 'timber' => 'Craftsman checking a cut piece of timber', 'walldrill' => 'Man drilling into a living room wall', 'workshop' => 'Craftsman in a workshop with a wall of hand tools'];
    $mi = $p->prepare("INSERT OR IGNORE INTO media(path,orig_name,alt,w,h,bytes,mime,created_at) VALUES(?,?,?,?,?,?,?,?)");
    foreach (glob(__DIR__ . '/../public/img/*.jpg') as $f) { $n = basename($f, '.jpg'); $sz = @getimagesize($f); $mi->execute(["img/$n.jpg", "$n.jpg", $alts[$n] ?? '', $sz[0] ?? 0, $sz[1] ?? 0, filesize($f), 'image/jpeg', $now]); }
    // settings from the old admin
    foreach (['brand','phone','phone_raw','email','hours'] as $k) if (isset($old[$k])) { /* already in content */ }
    $cl = $p->prepare("INSERT OR IGNORE INTO checklist(k,done) VALUES(?,0)");
    foreach (['robots', 'sitemap', 'canonical', 'analytics', 'search_console', 'redirects_old', 'real_phone', 'real_content', 'gbp', 'noindex_off'] as $k) $cl->execute([$k]);
}
