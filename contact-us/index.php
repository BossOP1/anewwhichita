<?php
require __DIR__ . '/../includes/config.php';

$page_title       = 'Contact ANew Wichita | 8080 E Central Ave, Wichita, KS';
$page_description = 'Contact ANew Wichita (Wichita, Kansas). Schedule an appointment, call (316) 260-3777, find directions to 8080 E Central Ave, Suite 190, or reach our client portals.';
$canonical_path   = '/contact-us/';
$current_page     = 'contact';
$og_image         = '/assets/images/office/front-desk.jpg';

$address_full = $site['street'] . ', ' . $site['city'] . ', ' . $site['region'] . ' ' . $site['postal'];
$map_embed    = 'https://maps.google.com/maps?q=' . rawurlencode('ANew Wichita, ' . $address_full) . '&z=15&output=embed';

$routes = [
    ['New to ANew?', 'Send a quick inquiry and our team will reach out shortly to get you scheduled with the right provider.', [['Schedule an Appointment', $site['schedule_url'], true]]],
    ['Prefer to talk?', 'Call our front desk. We’re happy to answer questions, check your insurance, or help you find a starting point.', [['Call ' . $site['phone'], $site['phone_href'], false]]],
    ['Already a client?', 'Message your provider, manage appointments and complete paperwork in your client portal.', [['Client Portal', $site['portal_client'], true]]],
    $site['referral_page_live']
        ? ['Referring a patient?', 'Submit our professional referral form, or fax referrals to ' . $site['fax'] . '.', [['Provider referral form', $site['referral_url'], false]]]
        : ['Referring a patient?', 'Fax referrals to ' . $site['fax'] . ', or call us with any questions.', [['Call ' . $site['phone'], $site['phone_href'], false]]],
    ['Insurance or billing?', 'See which plans we accept, or call and our billing team will help.', [['Insurance & payment', '/insurance/', false]]],
    ['Want to join our team?', 'Therapists, interns and medication providers welcome.', [['Careers at ANew', '/mental-health-careers-wichita-ks/', false]]],
];

/* The page has its own map, so the footer's visit/map row is skipped here. */
$hide_footer_visit = true;

$front_desk = ['judy-smothermon', 'laurie-pelham', 'denise-maier', 'cari-smothermon'];

include __DIR__ . '/../includes/header.php';
?>

<main id="main">

    <!-- ============ PAGE HERO ============ -->
    <section class="mx-auto max-w-site px-5 pb-14 pt-10 sm:px-8 lg:pb-16 lg:pt-14" aria-labelledby="page-title">
        <div class="grid items-center gap-12 lg:grid-cols-12 lg:gap-20">
            <div class="lg:col-span-6">
                <nav aria-label="Breadcrumb" class="reveal text-sm text-ink-mute">
                    <a href="/" class="hover:text-ink">Home</a> <span aria-hidden="true">/</span> <span class="text-ink">Contact</span>
                </nav>
                <p class="eyebrow reveal mt-8 text-ivy">Contact ANew</p>
                <h1 id="page-title" class="reveal mt-5 font-serif text-[2.6rem] font-light leading-[1.05] tracking-tight sm:text-6xl lg:text-[4.2rem]">
                    We’d love to <em class="italic text-clay">hear from you.</em>
                </h1>
                <p class="reveal mt-7 max-w-xl text-lg leading-relaxed text-ink-soft">
                    Ready to schedule, have a question, or not sure where to start? Our front desk team is here to help.
                </p>
                <dl class="reveal mt-10 grid gap-6 sm:grid-cols-2">
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-[0.16em] text-ink-mute">Phone</dt>
                        <dd class="mt-1.5 text-[16px]"><a href="<?= e($site['phone_href']) ?>" class="underline decoration-cream-300 underline-offset-4 hover:text-ink"><?= e($site['phone']) ?></a></dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-[0.16em] text-ink-mute">Visit</dt>
                        <dd class="mt-1.5 text-[16px] leading-snug"><?= e($site['street']) ?><br><?= e($site['city']) ?>, <?= e($site['region']) ?> <?= e($site['postal']) ?></dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-[0.16em] text-ink-mute">Fax</dt>
                        <dd class="mt-1.5 text-[16px]"><?= e($site['fax']) ?></dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-[0.16em] text-ink-mute">Email</dt>
                        <dd class="mt-1.5 text-[16px]"><a href="mailto:<?= e($site['email']) ?>" class="underline decoration-cream-300 underline-offset-4 hover:text-ink"><?= e($site['email']) ?></a></dd>
                    </div>
                </dl>
            </div>
            <figure class="reveal lg:col-span-6" style="--d: 120ms">
                <img src="/assets/images/office/front-desk.jpg" alt="Two smiling ANew team members at the front desk" class="aspect-[4/3] w-full rounded-4xl object-cover object-[50%_40%]" fetchpriority="high">
            </figure>
        </div>
    </section>

    <?php render_tldr_box(
        'How to Contact & Visit ANew Wichita in East Wichita',
        'ANew Wichita is located at 8080 E Central Ave, Suite 190, Wichita, KS 67206 (near Central Ave & Rock Rd). Call (316) 260-3777, fax referrals to (316) 260-9382, email info@anewwichita.com, or book online anytime via SimplePractice.',
        [
            ['Address', '8080 E Central Ave, Suite 190, Wichita, KS 67206'],
            ['Phone / Fax', 'Call ' . $site['phone'] . ' · Fax ' . $site['fax']],
            ['Email', $site['email']],
            ['Online Scheduling', 'HIPAA-secure SimplePractice online form'],
        ],
        'TL;DR · Contact & Directions'
    ); ?>

    <!-- ============ HOW CAN WE HELP ============ -->
    <section class="mx-auto max-w-site px-5 py-14 sm:px-8 lg:py-20" aria-labelledby="help-title">
        <div class="grid gap-10 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-4">
                <p class="eyebrow reveal text-ivy">How can we help?</p>
                <h2 id="help-title" class="reveal mt-5 font-serif text-4xl font-light leading-[1.1] tracking-tight sm:text-5xl">The fastest way to <em class="italic text-clay">Find the right person to help you.</em></h2>
            </div>
            <ul class="grid gap-x-12 sm:grid-cols-2 lg:col-span-8">
                <?php foreach ($routes as $i => [$title, $text, $actions]): ?>
                    <li class="reveal border-t border-cream-200 py-7" style="--d: <?= ($i % 2) * 60 ?>ms">
                        <h3 class="font-serif text-2xl"><?= e($title) ?></h3>
                        <p class="mt-2 text-[15.5px] leading-relaxed text-ink-soft"><?= e($text) ?></p>
                        <div class="mt-4 flex flex-wrap gap-x-5 gap-y-2 text-sm font-semibold">
                            <?php foreach ($actions as [$label, $href, $external]): ?>
                                <a href="<?= e($href) ?>" <?= $external ? 'target="_blank" rel="noopener"' : '' ?> class="group inline-flex items-center gap-1.5 text-ink underline-offset-4 hover:underline"><?= e($label) ?> <span aria-hidden="true" class="transition group-hover:translate-x-1">→</span></a>
                            <?php endforeach; ?>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </section>

    <!-- ============ MAP ============ -->
    <section class="px-3 sm:px-4" aria-labelledby="map-title">
        <div class="grid overflow-hidden rounded-4xl bg-cream-100 lg:grid-cols-12">
            <div class="flex flex-col justify-between gap-10 p-8 sm:p-12 lg:col-span-5">
                <div>
                    <p class="eyebrow reveal text-ivy">Find us</p>
                    <h2 id="map-title" class="reveal mt-5 font-serif text-4xl font-light leading-[1.1] tracking-tight sm:text-5xl">On East Central, <em class="italic text-clay">in east Wichita.</em></h2>
                    <address class="reveal mt-6 text-[17px] not-italic leading-relaxed text-ink-soft">
                        ANew Wichita<br><?= e($site['street']) ?><br><?= e($site['city']) ?>, <?= e($site['region']) ?> <?= e($site['postal']) ?>
                    </address>
                    <!-- TODO: add office hours and parking/entrance notes once confirmed with the office. -->
                </div>
                <div class="reveal flex flex-col gap-3 sm:flex-row lg:flex-col xl:flex-row">
                    <a href="<?= e($site['maps_url']) ?>" target="_blank" rel="noopener" class="btn-primary">Get directions</a>
                </div>
            </div>
            <div class="relative min-h-[360px] lg:col-span-7">
                <?= consent_embed('map', $map_embed, 'Map showing ANew Wichita at ' . $address_full, 'h-full min-h-[360px] w-full border-0', 'loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen', $site['maps_url']) ?>
            </div>
        </div>
    </section>

    <!-- ============ FRONT DESK TEAM ============ -->
    <section class="mx-auto max-w-site px-5 py-14 sm:px-8 lg:py-20" aria-labelledby="desk-title">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
            <div class="max-w-2xl">
                <p class="eyebrow reveal text-ivy">The voices you’ll hear</p>
                <h2 id="desk-title" class="reveal mt-5 font-serif text-4xl font-light leading-[1.1] tracking-tight sm:text-5xl">Meet our front office team.</h2>
            </div>
            <p class="reveal max-w-md text-[17px] leading-relaxed text-ink-soft">When you call or walk in, these are the people who’ll greet you, help you get settled, and make sure you’re taken care of.</p>
        </div>
        <ul class="mt-10 grid grid-cols-2 gap-x-4 gap-y-8 lg:grid-cols-4">
            <?php foreach ($front_desk as $i => $slug): $p = $team[$slug]; ?>
                <li class="reveal" style="--d: <?= $i * 60 ?>ms">
                    <button type="button" class="group block w-full text-left" data-person="<?= e($slug) ?>" aria-haspopup="dialog">
                        <span class="block overflow-hidden rounded-3xl bg-cream-200">
                            <img src="/assets/images/team/<?= e($p['photo']) ?>" alt="" class="aspect-[4/5] w-full object-cover transition duration-700 group-hover:scale-[1.04]" style="object-position: <?= e($p['pos']) ?>" loading="lazy">
                        </span>
                        <span class="mt-4 block font-serif text-xl leading-tight"><?= e($p['name']) ?></span>
                        <span class="mt-1 block text-sm text-ink-soft"><?= e($p['role'] . ($p['creds'] ? ', ' . strtok($p['creds'], ',') : '')) ?></span>
                    </button>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>

    <?php
    $contact_faqs = [
        ['How quickly can I get scheduled at ANew Wichita?', 'Submit a request through our HIPAA-secure SimplePractice scheduling form or call ' . $site['phone'] . '. Our East Wichita front-desk team responds promptly to verify your insurance and match you with an available therapist or medication provider.'],
        ['How do doctors and therapists send a referral to ANew?', 'Medical providers and therapists can fax patient referrals (including ADHD assessment referrals) to ' . $site['fax'] . ' or call ' . $site['phone'] . ' with questions.'],
        ['Do I need to visit the Wichita office in person for every appointment?', 'No. While our clinic at 8080 E Central Ave, Suite 190 welcomes in-person visits, many therapists and medication providers also offer HIPAA-secure telehealth across Kansas.'],
    ];
    render_faq_section('Contact & Scheduling FAQs', 'reaching our Wichita office', $contact_faqs, $site, 'faq', 'bg-white');
    ?>

    <section class="mx-auto max-w-site px-5 py-14 sm:px-8 lg:py-20" aria-labelledby="contact-cta-title">
        <div class="rounded-4xl bg-prairie-deep p-8 text-cream-100 sm:p-12 lg:flex lg:items-center lg:justify-between lg:gap-12">
            <div class="max-w-2xl">
                <p class="eyebrow text-wheat">Start Care in Wichita &amp; Kansas</p>
                <h2 id="contact-cta-title" class="mt-4 font-serif text-4xl font-light leading-tight text-white sm:text-5xl">Ready to schedule your <em class="italic text-wheat">first visit?</em></h2>
                <p class="mt-4 text-[17px] leading-relaxed text-cream-100/85">Open our HIPAA-secure SimplePractice online form, log in to the Client Portal, or call our East Wichita front desk directly.</p>
            </div>
            <div class="mt-8 flex flex-col gap-3 sm:flex-row lg:mt-0 lg:shrink-0">
                <a href="<?= e($site['schedule_url']) ?>" target="_blank" rel="noopener" class="btn-light">Schedule an Appointment</a>
                <a href="<?= e($site['phone_href']) ?>" class="btn-glass">Call <?= e($site['phone']) ?></a>
                <a href="<?= e($site['portal_client']) ?>" target="_blank" rel="noopener" class="btn-glass">Client Portal</a>
            </div>
        </div>
    </section>

</main>

<?php include __DIR__ . '/../includes/partials/person-dialog.php'; ?>

<?php
render_schema_graph([
    [
        '@type'       => 'ContactPage',
        'name'        => 'Contact ANew Wichita',
        'url'         => $site['url'] . $canonical_path,
        'description' => $page_description,
        'mainEntity'  => ['@id' => $site['url'] . '/#clinic'],
    ],
    faq_schema_node($contact_faqs),
    breadcrumb_schema_node([['Home', '/'], ['Contact', $canonical_path]], $site['url']),
]);
?>

<?php include __DIR__ . '/../includes/footer.php'; ?>
