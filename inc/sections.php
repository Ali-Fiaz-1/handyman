<?php
// Section registry: which sections each template has, their editable fields and default text.
// Field types: text, textarea, rich, image, list (with 'item' sub-fields).
function services_default(): array {
    return [
     ['Hang a TV or mirror','Studs found, cables hidden, everything level and safe for the weight.','walldrill'],
     ['Fix a sticky or sagging door','Planed, rehung or re hinged so it closes quietly again.','door'],
     ['Patch and paint drywall','Holes, cracks and dents repaired and blended into the wall.','painting'],
     ['Assemble furniture','Beds, desks, wardrobes and outdoor sets built and anchored.','timber'],
     ['Install shelves or curtain rods','Straight, solid and fixed into the right wall type.','socket'],
     ['Replace faucet or fixtures','Like for like swaps of taps, showerheads and drains.','kitchen'],
     ['Caulk tub or shower','Old seal cut out, surface cleaned, new bead laid neatly.','handywoman'],
     ['Swap light fixtures or ceiling fans','Replacing existing fittings on existing wiring.','workshop'],
     ['Fix fence gate or latch','Sagging gates squared up and latches that actually catch.','hinge'],
     ['Replace door locks and handles','New knobs, deadbolts and strike plates fitted properly.','craftsman'],
     ['Touch up paint','Scuffs, trim and small rooms, with colour matched.','redshirt'],
     ['Mount grab bars or safety rails','Anchored into solid backing for real support.','slidingdoor'],
    ];
}

function section_types(): array {
    $why = [['Price before we drive','Send photos and get a real number, not a vague range that grows at the door.'],['Desert aware repairs','Heat warps doors, bakes caulk and dries out weatherstripping. We fix the cause, not only the symptom.'],['Tidy, on time, in touch','A text when we leave, a text when we arrive, and a clean floor when we go.'],['One visit, whole list','Bundle every small job into one trip and skip paying a call out fee six times.'],['Honest about limits','Panels, gas and major plumbing go to licensed trades. We say so up front.'],['Real people on the phone','Call and a person answers. Text a photo and a person replies.']];
    $steps = [['Tell us','Tick your jobs and share a photo or two. It takes about a minute.'],['Get a price','We look at the photos and reply with a clear number.'],['Pick a day','Choose a window that suits you. We confirm by text.'],['Done and tidy','We fix it, test it, clean up and send you photos.']];
    $price = [['Per job','One clear price for one clear task. Best for a single fix.'],['Bundled visit','Several jobs, one trip, one lower total. Made for a long list.'],['Half or full day','Long lists get a flat day rate so you never watch a clock.']];
    $stats = [['8','Valley cities'],['12','Everyday jobs'],['4','Steps to done'],['1','Visit per list']];
    $values = [['Straight prices','You hear the number before we drive. If the job changes, you hear that too.'],['Respect for your home','Shoe covers, floor protection and a tidy finish on every visit.'],['Honest limits','We say no to jobs that need a licensed trade and tell you who to call.']];
    $T = fn($k, $l, $d = '') => ['k' => $k, 'label' => $l, 'type' => 'text', 'default' => $d];
    $A = fn($k, $l, $d = '') => ['k' => $k, 'label' => $l, 'type' => 'textarea', 'default' => $d];
    $I = fn($k, $l, $d = '') => ['k' => $k, 'label' => $l, 'type' => 'image', 'default' => $d];
    $R = fn($k, $l, $d = '') => ['k' => $k, 'label' => $l, 'type' => 'rich', 'default' => $d];
    $L = fn($k, $l, $a, $b, $d) => ['k' => $k, 'label' => $l, 'type' => 'list', 'sub' => [$a, $b], 'default' => $d];
    return [
      'hero' => ['label' => 'Banner', 'fixed' => true, 'fields' => [$T('kicker', 'Small line above the headline', ''), $A('sub', 'Paragraph under the headline'), $I('image', 'Banner picture', 'img/walldrill.jpg')]],
      'hero_home' => ['label' => 'Home banner', 'fixed' => true, 'fields' => [$T('kicker', 'Small line above the headline', 'Handyman service in Phoenix, AZ'), $A('sub', 'Paragraph under the headline'), $I('image', 'Banner picture', 'img/painting.jpg'), $T('btn', 'Main button text', 'Request a quote'), $L('facts', 'Three facts strip', 'Label', 'Value', [['Coverage', '8 Valley cities'], ['Quote', 'From a photo'], ['Approach', 'One visit']])]],
      'marquee' => ['label' => 'Moving job strip (uses your services list)', 'fields' => []],
      'about_home' => ['label' => 'About teaser', 'fields' => [$T('label', 'Label', 'About us'), $A('text', 'Statement (lights up as you scroll)', 'We started because getting a handyman in Phoenix should not mean three missed callbacks and a quote that changes at the door. We keep the crew small on purpose, price the job before we arrive, and leave your home cleaner than we found it.'), $T('link', 'Link text', 'Our story'), $I('image', 'Picture', 'img/walldrill.jpg'), $T('caption', 'Picture caption', 'Fig. 01   On site, Phoenix'), $L('stats', 'Numbers', 'Number', 'Label', $stats)]],
      'services_home' => ['label' => 'Services list', 'fields' => [$T('label', 'Label', 'Services'), $T('title', 'Heading (use *stars* for italic)', 'Twelve everyday jobs, *one call*.'), $A('intro', 'Intro', 'Choose a job to add it to your list. Bundle as many as you like into a single visit.')]],
      'why' => ['label' => 'Why choose us', 'fields' => [$T('label', 'Label', 'Why locals call us'), $T('title', 'Heading', 'Built for the way Valley homes *wear out*.'), $L('items', 'Reasons', 'Title', 'Text', $why)]],
      'band' => ['label' => 'Full width picture', 'fields' => [$T('title', 'Words on the picture (new line allowed)', "Small fixes.\n*Big relief.*"), $I('image', 'Picture', 'img/slidingdoor.jpg')]],
      'process' => ['label' => 'How it works', 'fields' => [$T('label', 'Label', 'How it works'), $T('title', 'Heading', 'From text to fixed in *four steps*.'), $L('steps', 'Steps', 'Title', 'Text', $steps)]],
      'list' => ['label' => 'Quote form with job list', 'fixed' => true, 'fields' => [$T('label', 'Label', 'Your free price'), $T('title', 'Heading', 'Tick off what *needs fixing*.'), $A('intro', 'Intro', 'Little jobs pile up. Bundle them together and pay for one visit, not six.'), $T('form_title', 'Form heading', 'Where do we send your price?')]],
      'gallery' => ['label' => 'Photo gallery (uses Projects)', 'fields' => [$T('label', 'Label', 'On the job'), $T('title', 'Heading', 'Tools out. *Sleeves up*.'), $A('intro', 'Intro', 'Drills, levels, fillers and fixings all come with us. You do not need to buy a thing.')]],
      'pricing' => ['label' => 'Pricing', 'fields' => [$T('label', 'Label', 'How we price'), $T('title', 'Heading', 'Pricing that *makes sense*.'), $L('items', 'Options', 'Title', 'Text', $price)]],
      'areas' => ['label' => 'Service areas', 'fields' => [$T('label', 'Label', 'Where we work'), $T('title', 'Heading', 'Handyman service in Phoenix *and nearby*.')]],
      'faq' => ['label' => 'Questions and answers', 'fields' => [$T('title', 'Heading', 'Questions people ask *first*.')]],
      'cta' => ['label' => 'Call to action (edit once under Blocks)', 'fields' => [$T('title', 'Heading for this page only (leave empty to use the shared block)', '')]],
      'svclist' => ['label' => 'Services rows (uses your services list)', 'fields' => []],
      'note' => ['label' => 'Note box', 'fields' => [$T('title', 'Heading', 'What we pass to *licensed pros*.'), $A('body', 'Text', 'Electrical panels, gas lines and major plumbing need a licensed specialist. If your job falls in that group we will say so straight away and point you the right way.')]],
      'story' => ['label' => 'Our story', 'fields' => [$A('body', 'Text (blank line starts a new paragraph, first paragraph is large)', "We started this because getting a handyman in Phoenix should not mean three missed callbacks and a quote that changes at the door.\n\nWe keep the crew small on purpose. You get the same faces, honest prices before work starts, and a clean floor when we leave. Summer heat is hard on doors, seals, sprinklers and fans, so we know what actually fails out here and what is just cosmetic.\n\nSend a photo, get a price, pick a day. That is the whole process.")]],
      'photos3' => ['label' => 'Three photos', 'fields' => [$I('a', 'Photo 1', 'img/painting.jpg'), $I('b', 'Photo 2', 'img/workshop.jpg'), $I('c', 'Photo 3', 'img/hinge.jpg')]],
      'values' => ['label' => 'Principles', 'fields' => [$T('label', 'Label', 'Principles'), $T('title', 'Heading', 'What we *stand for*.'), $L('items', 'Principles', 'Title', 'Text', $values)]],
      'stats' => ['label' => 'Numbers', 'fields' => [$L('items', 'Numbers', 'Number', 'Label', $stats)]],
      'contact' => ['label' => 'Contact details and form', 'fixed' => true, 'fields' => [$T('form_title', 'Form heading', 'Get your free price'), $I('image', 'Picture', 'img/door.jpg')]],
      'body' => ['label' => 'Main text', 'fixed' => true, 'fields' => [$R('html', 'Content', '')]],
      'children' => ['label' => 'List of child pages', 'fields' => [$T('title', 'Heading', 'Pages in this section')]],
      'related' => ['label' => 'Related services', 'fields' => [$T('title', 'Heading', 'Other jobs we do')]],
      'thanks' => ['label' => 'Thank you message', 'fixed' => true, 'fields' => [$A('text', 'Message', 'Expect a call or text shortly. If it is urgent, ring the number below.')]],
    ];
}

function template_sections(): array {
    return [
      'home' => ['hero_home', 'marquee', 'about_home', 'services_home', 'why', 'band', 'process', 'list', 'gallery', 'pricing', 'areas', 'faq', 'cta'],
      'services' => ['hero', 'svclist', 'note', 'faq', 'cta'],
      'about' => ['hero', 'story', 'photos3', 'values', 'stats', 'cta'],
      'contact' => ['hero', 'contact', 'faq'],
      'thanks' => ['thanks'],
      'content' => ['hero', 'body', 'faq', 'cta'],
      'service' => ['hero', 'body', 'faq', 'related', 'cta'],
      'hub' => ['hero', 'body', 'children', 'cta'],
    ];
}
function template_label(string $t): string {
    return ['home' => 'Home', 'services' => 'Services hub', 'about' => 'About', 'contact' => 'Contact', 'thanks' => 'Thank you', 'content' => 'Standard page', 'service' => 'Service page', 'hub' => 'Section hub'][$t] ?? $t;
}

function section_default_data(string $type): array {
    $out = [];
    foreach (section_types()[$type]['fields'] ?? [] as $f) $out[$f['k']] = $f['default'];
    return $out;
}

/** Merge stored sections with the template list: keeps order, fills defaults, ignores unknown types. */
function page_sections(array $page): array {
    $types = section_types(); $order = template_sections()[$page['template']] ?? ['hero', 'body'];
    $stored = json_decode($page['sections'] ?: '[]', true) ?: [];
    $byType = []; $seq = [];
    foreach ($stored as $s) { if (isset($types[$s['type'] ?? '']) && in_array($s['type'], $order, true) && !isset($byType[$s['type']])) { $byType[$s['type']] = $s; $seq[] = $s['type']; } }
    foreach ($order as $t) if (!isset($byType[$t])) { $byType[$t] = ['type' => $t, 'visible' => true, 'data' => []]; $seq[] = $t; }
    $res = [];
    foreach ($seq as $t) {
        $s = $byType[$t];
        $d = array_merge(section_default_data($t), array_filter((array)($s['data'] ?? []), fn($v) => $v !== null));
        $vis = !empty($types[$t]['fixed']) ? true : (($s['visible'] ?? true) !== false);
        $res[] = ['type' => $t, 'visible' => $vis, 'data' => $d];
    }
    return $res;
}
