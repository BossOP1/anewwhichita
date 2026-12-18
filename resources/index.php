<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/blog-posts.php';

$page_title       = 'Resources | Insurance, FAQ & Blog | ANew Wichita';
$page_description = 'Helpful resources from ANew Wichita (Wichita, Kansas): insurance and payment information, answers to common questions, and articles from our team.';
$canonical_path   = '/resources/';
$current_page     = 'resources';

$latest = array_slice($blog_posts, 0, 3, true);

include __DIR__ . '/../includes/header.php';
?>

<main id="main">

    <!-- ============ PAGE HERO ============ -->
    <section class="mx-auto max-w-site px-5 pb-10 pt-10 sm:px-8 lg:pb-14 lg:pt-14" aria-labelledby="page-title">
        <nav aria-label="Breadcrumb" class="reveal text-sm text-ink-mute">
            <a href="/" class="hover:text-ink">Home</a> <span aria-hidden="true">/</span> <span class="text-ink">Resources</span>
        </nav>
        <div class="mt-8 grid gap-8 lg:grid-cols-12 lg:items-end">
            <div class="lg:col-span-7">
                <p class="eyebrow reveal text-ivy">Resources</p>
                <h1 id="page-title" class="reveal mt-5 font-serif text-[2.6rem] font-light leading-[1.05] tracking-tight sm:text-6xl lg:text-[4.2rem]">
                    Helpful things, <em class="italic text-clay">all in one place.</em>
                </h1>
            </div>
            <p class="reveal text-lg leading-relaxed text-ink-soft lg:col-span-5">Whether you’re checking your coverage, wondering what to expect, or looking for something to read, start here.</p>
        </div>
    </section>

    <?php render_tldr_box(
        'ANew Patient Resources, Insurance & Wichita Care Guides',
        'Access ANew Wichita’s insurance & KanCare guide, frequently asked questions, clinical blog articles, Wichita & South Central Kansas service area pages, Good Faith Estimate, HIPAA privacy practices, and direct SimplePractice Client Portal.',
        [
            ['Client Portal', 'anewwichita.clientsecure.me'],
            ['Crisis Support (24/7)', '988 Lifeline · COMCARE (316) 660-7500'],
            ['Insurance Verification', 'Call ' . $site['phone'] . ' or view plans'],
            ['Service Areas', 'East Wichita & statewide Kansas telehealth'],
        ],
        'TL;DR · Patient Resources'
    ); ?>

    <!-- ============ HUB CARDS ============ -->
    <section class="mx-auto max-w-site px-5 pb-14 sm:px-8 lg:pb-20" aria-label="Resource sections">
        <div class="grid gap-5 md:grid-cols-3">
            <?php $i = 0; foreach ([
                ['/insurance/', 'Insurance & payment', 'See the plans we accept, including KanCare and TRICARE, and the ways you can pay.', 'bg-sky-soft', 'text-sky-deep'],
                ['/faq/', 'Frequently asked questions', 'Answers about getting started, telehealth, therapy, medication, ADHD assessment and TMS.', 'bg-leaf-soft', 'text-leaf-deep'],
                ['/blog/', 'Blog', 'Practical, down-to-earth articles from our team on mental health and wellbeing.', 'bg-clay-soft', 'text-clay-deep'],
            ] as [$url, $title, $text, $bg, $ink]): ?>
                <a href="<?= e($url) ?>" class="reveal group flex flex-col rounded-4xl <?= $bg ?> p-7 sm:p-9" style="--d: <?= ($i++) * 60 ?>ms">
                    <p class="eyebrow <?= $ink ?>">0<?= $i ?></p>
                    <h2 class="mt-6 font-serif text-3xl font-light leading-tight tracking-tight"><?= e($title) ?></h2>
                    <p class="mt-3 text-[15.5px] leading-relaxed text-ink-soft"><?= e($text) ?></p>
                    <span class="mt-auto inline-flex items-center gap-1.5 pt-8 text-sm font-semibold text-ink">Explore <span aria-hidden="true" class="transition group-hover:translate-x-1">→</span></span>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <?php if ($latest): ?>
        <!-- ============ LATEST POSTS ============ -->
        <section class="mx-auto max-w-site px-5 pb-14 sm:px-8 lg:pb-20" aria-labelledby="latest-title">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <h2 id="latest-title" class="font-serif text-3xl font-light tracking-tight sm:text-4xl">From the blog</h2>
                <a href="/blog/" class="text-sm font-semibold text-ink hover:underline">All articles →</a>
            </div>
            <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <?php foreach ($latest as $pslug => $p): $pdate = new DateTimeImmutable($p['date']); ?>
                    <a href="/blog/<?= e($pslug) ?>/" class="reveal group flex flex-col rounded-3xl bg-cream-100 p-3">
                        <div class="overflow-hidden rounded-2xl">
                            <img src="<?= e($p['image']) ?>" alt="<?= e($p['title']) ?>" class="aspect-[16/10] w-full object-cover transition duration-700 group-hover:scale-[1.04]" loading="lazy">
                        </div>
                        <div class="flex flex-1 flex-col p-4">
                            <p class="eyebrow text-ivy"><?= e($p['category']) ?></p>
                            <h3 class="mt-3 font-serif text-2xl leading-snug"><?= e($p['title']) ?></h3>
                            <p class="mt-auto pt-5 text-sm text-ink-mute"><time datetime="<?= e($p['date']) ?>"><?= e($pdate->format('M j, Y')) ?></time> · <?= (int) $p['read_minutes'] ?> min read</p>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <!-- ============ QUICK LINKS + CRISIS ============ -->
    <section class="mx-auto max-w-site px-5 pb-14 sm:px-8 lg:pb-20" aria-label="More resources">
        <div class="grid gap-5 lg:grid-cols-12">
            <div class="reveal rounded-4xl bg-cream-100 p-7 sm:p-10 lg:col-span-7">
                <h2 class="font-serif text-3xl font-light tracking-tight">Patient resources</h2>
                <ul class="mt-6 grid gap-x-8 gap-y-3 text-[15.5px] sm:grid-cols-2">
                    <li><a href="<?= e($site['portal_client']) ?>" target="_blank" rel="noopener" class="font-semibold text-ink hover:underline">Client portal →</a></li>
                    <li><a href="<?= e($site['schedule_url']) ?>" target="_blank" rel="noopener" class="font-semibold text-ink hover:underline">Schedule an appointment →</a></li>
                    <li><a href="/conditions/" class="font-semibold text-ink hover:underline">Conditions we treat →</a></li>
                    <li><a href="/meet-our-team/" class="font-semibold text-ink hover:underline">Meet our team →</a></li>
                    <li><a href="/good-faith-estimate/" class="font-semibold text-ink hover:underline">Good Faith Estimate →</a></li>
                    <li><a href="/notice-of-privacy-practices/" class="font-semibold text-ink hover:underline">Notice of Privacy Practices →</a></li>
                </ul>
            </div>
            <div class="reveal rounded-4xl bg-prairie-deep p-7 text-cream-100 sm:p-10 lg:col-span-5">
                <p class="eyebrow text-wheat">If you need help now</p>
                <h2 class="mt-4 font-serif text-3xl font-light leading-tight text-white">You don’t have to wait.</h2>
                <p class="mt-4 text-[15.5px] leading-relaxed text-cream-100/85">If you or someone you love is thinking about suicide or is in crisis, call or text <a href="tel:988" class="font-semibold text-white underline underline-offset-4">988</a> for the Suicide &amp; Crisis Lifeline, available 24/7. In an emergency, call <a href="tel:911" class="font-semibold text-white underline underline-offset-4">911</a>.</p>
            </div>
        </div>
    </section>

    <?php
    $resources_faqs = [
        ['How do current ANew clients log in to the client portal?', 'Existing clients can message their provider, view upcoming appointments, and sign forms through the SimplePractice Client Portal at anewwichita.clientsecure.me.'],
        ['Who can I call in Sedgwick County during a mental health crisis?', 'If you or someone you know is in immediate crisis, call or text 988 for the Suicide & Crisis Lifeline, call Sedgwick County COMCARE Crisis Services 24/7 at (316) 660-7500, or call 911.'],
        ['Where can I verify insurance or self-pay Good Faith Estimates?', 'Visit our Insurance & Payment page or Good Faith Estimate notice, or call our Wichita front desk at ' . $site['phone'] . '.'],
    ];
    render_faq_section('Patient Resources FAQs', 'ANew portals, crisis lines, and policies', $resources_faqs, $site, 'faq', 'bg-white');
    ?>

    <?php include __DIR__ . '/../includes/partials/visit-cta.php'; ?>

</main>

<?php
render_schema_graph([
    [
        '@type'       => 'CollectionPage',
        'name'        => 'Patient Resources | ANew Wichita',
        'url'         => $site['url'] . $canonical_path,
        'description' => $page_description,
    ],
    faq_schema_node($resources_faqs),
    breadcrumb_schema_node([['Home', '/'], ['Resources', $canonical_path]], $site['url']),
]);
?>

<?php include __DIR__ . '/../includes/footer.php'; ?>
