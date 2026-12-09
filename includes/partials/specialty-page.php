<?php
/**
 * Shared layout for keyword-focused specialty pages.
 * Caller sets $slug via includes/specialty-bootstrap.php.
 *
 * @var array $spec @var string $slug @var array $site @var array $team
 * @var array $services @var array $conditions @var array $specialties
 */
$providers = array_filter(
    $team,
    fn ($p, $pslug) => in_array($pslug, $spec['providers'], true),
    ARRAY_FILTER_USE_BOTH
);
?>
<main id="main">

    <!-- ============ PAGE HERO ============ -->
    <section class="mx-auto max-w-site px-5 pb-12 pt-10 sm:px-8 lg:pb-16 lg:pt-14" aria-labelledby="page-title">
        <div class="grid items-center gap-12 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-6">
                <nav aria-label="Breadcrumb" class="reveal text-sm text-ink-mute">
                    <a href="/" class="hover:text-ink">Home</a> <span aria-hidden="true">/</span>
                    <a href="/#services" class="hover:text-ink">Services</a> <span aria-hidden="true">/</span>
                    <span class="text-ink"><?= e($spec['short_name']) ?></span>
                </nav>
                <p class="eyebrow reveal mt-8 text-ivy"><?= e($spec['eyebrow']) ?></p>
                <h1 id="page-title" class="reveal mt-5 font-serif text-[2.5rem] font-light leading-[1.06] tracking-tight sm:text-5xl lg:text-[3.75rem]"><?= $spec['h1'] ?></h1>
                <p class="reveal mt-6 max-w-xl text-lg leading-relaxed text-ink-soft"><?= e($spec['intro']) ?></p>
                <div class="reveal mt-8 flex flex-col gap-3 sm:flex-row">
                    <a href="<?= e($site['schedule_url']) ?>" target="_blank" rel="noopener" class="btn-primary">Schedule an Appointment</a>
                    <a href="<?= e($site['phone_href']) ?>" class="btn-ghost">Call <?= e($site['phone']) ?></a>
                </div>
            </div>
            <figure class="reveal lg:col-span-6" style="--d: 120ms">
                <img src="<?= e($spec['image']) ?>" alt="<?= e($spec['image_alt']) ?>" class="aspect-[4/3] w-full rounded-4xl object-cover" style="object-position: <?= e($spec['image_pos'] ?? '50% 45%') ?>" fetchpriority="high">
            </figure>
        </div>
    </section>

    <?php render_tldr_box(
        $spec['tldr_title'],
        $spec['tldr_summary'],
        $spec['tldr_facts'],
        'TL;DR · Wichita Quick Answer'
    ); ?>

    <!-- ============ CLINICAL OVERVIEW ============ -->
    <section class="px-3 py-3 sm:px-4" aria-labelledby="overview-title">
        <div class="rounded-4xl bg-cream-100">
            <div class="mx-auto grid max-w-site gap-10 px-5 py-14 sm:px-8 lg:grid-cols-12 lg:gap-16 lg:py-20">
                <div class="lg:col-span-4">
                    <div class="lg:sticky lg:top-32">
                        <p class="eyebrow reveal text-ivy"><?= e($spec['overview_eyebrow']) ?></p>
                        <h2 id="overview-title" class="reveal mt-5 font-serif text-4xl font-light leading-[1.1] tracking-tight sm:text-[2.75rem]"><?= e($spec['overview_title']) ?></h2>
                    </div>
                </div>
                <div class="lg:col-span-8">
                    <div class="reveal space-y-5 text-[17px] leading-relaxed text-ink-soft">
                        <?php foreach ($spec['overview_paras'] as $para): ?>
                            <p><?= e($para) ?></p>
                        <?php endforeach; ?>
                    </div>
                    <?php if (!empty($spec['highlights'])): ?>
                        <ul class="reveal mt-8 grid gap-x-8 gap-y-3 border-t border-cream-300 pt-7 text-[15.5px] text-ink-soft sm:grid-cols-2">
                            <?php foreach ($spec['highlights'] as $pt): ?>
                                <li class="flex items-start gap-2.5">
                                    <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-leaf" aria-hidden="true"></span>
                                    <span><?= e($pt) ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ HOW IT WORKS ============ -->
    <section class="px-3 py-3 sm:px-4" aria-labelledby="steps-title">
        <div class="rounded-4xl bg-prairie-deep text-cream-100">
            <div class="mx-auto grid max-w-site gap-10 px-5 py-14 sm:px-8 lg:grid-cols-12 lg:gap-16 lg:py-20">
                <div class="lg:col-span-4">
                    <p class="eyebrow reveal text-wheat">Getting started in Wichita</p>
                    <h2 id="steps-title" class="reveal mt-5 font-serif text-4xl font-light leading-[1.1] tracking-tight text-white sm:text-[2.75rem]"><?= e($spec['steps_title']) ?></h2>
                    <p class="reveal mt-5 text-[16.5px] leading-relaxed text-cream-100/80"><?= e($spec['steps_intro']) ?></p>
                </div>
                <ol class="grid gap-x-10 gap-y-8 md:grid-cols-2 lg:col-span-8">
                    <?php foreach ($spec['steps'] as $i => [$stitle, $stext]): ?>
                        <li class="reveal border-t border-white/15 pt-5" style="--d: <?= $i * 70 ?>ms">
                            <span class="font-serif text-base text-wheat">0<?= $i + 1 ?></span>
                            <h3 class="mt-2 font-serif text-2xl text-white"><?= e($stitle) ?></h3>
                            <p class="mt-2 text-[15px] leading-relaxed text-cream-100/80"><?= e($stext) ?></p>
                        </li>
                    <?php endforeach; ?>
                </ol>
            </div>
        </div>
    </section>

    <?php if ($providers): ?>
        <!-- ============ MATCHED CLINICIANS ============ -->
        <section class="mx-auto max-w-site px-5 py-14 sm:px-8 lg:py-20" aria-labelledby="team-title">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <div class="max-w-2xl">
                    <p class="eyebrow reveal text-ivy">ANew Clinicians</p>
                    <h2 id="team-title" class="reveal mt-5 font-serif text-4xl font-light leading-[1.1] tracking-tight sm:text-5xl">Meet our <?= e(mb_strtolower($spec['short_name'])) ?> team.</h2>
                </div>
                <p class="reveal max-w-md text-[17px] leading-relaxed text-ink-soft">Tap any provider to view their bio, credentials, telehealth availability, and accepted insurance plans.</p>
            </div>
            <ul class="mt-10 flex flex-wrap justify-center gap-x-4 gap-y-8">
                <?php $i = 0; foreach ($providers as $pslug => $p): ?>
                    <li class="reveal w-[calc((100%-1rem)/2)] sm:w-[calc((100%-2rem)/3)] lg:w-[calc((100%-4rem)/5)]" style="--d: <?= ($i++ % 5) * 50 ?>ms">
                        <button type="button" class="group block w-full text-left" data-person="<?= e($pslug) ?>" aria-haspopup="dialog">
                            <span class="block overflow-hidden rounded-3xl bg-cream-200">
                                <img src="/assets/images/team/<?= e($p['photo']) ?>" alt="<?= e($p['name']) ?>" class="aspect-[4/5] w-full object-cover transition duration-700 group-hover:scale-[1.04]" style="object-position: <?= e($p['pos']) ?>" loading="lazy">
                            </span>
                            <span class="mt-3 block font-serif text-lg leading-tight"><?= e($p['name']) ?><?php if ($p['creds']): ?><span class="text-ink-mute">, <?= e($p['creds']) ?></span><?php endif; ?></span>
                            <span class="mt-1 block text-[13px] text-ink-soft"><?= e($p['role']) ?></span>
                        </button>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
    <?php endif; ?>

    <!-- ============ RELATED SERVICES & CONDITIONS ============ -->
    <section class="mx-auto max-w-site px-5 pb-14 sm:px-8 lg:pb-16" aria-label="Related care options">
        <div class="grid gap-6 rounded-4xl bg-cream-100 p-7 sm:p-10 lg:grid-cols-2">
            <div>
                <p class="eyebrow text-ivy">Connected Services</p>
                <div class="mt-4 flex flex-wrap gap-2">
                    <?php foreach ($spec['related_services'] as $skey): if (empty($services[$skey])) continue; $s = $services[$skey]; ?>
                        <a href="<?= e($s['url']) ?>" class="rounded-full border border-cream-300 bg-white px-4 py-2 text-sm font-semibold text-ink hover:border-ink"><?= e($s['name']) ?> →</a>
                    <?php endforeach; ?>
                    <a href="/insurance/" class="rounded-full border border-cream-300 bg-white px-4 py-2 text-sm font-semibold text-ink hover:border-ink">Insurance &amp; Payment →</a>
                </div>
            </div>
            <div>
                <p class="eyebrow text-ivy">Related Conditions &amp; Locations</p>
                <div class="mt-4 flex flex-wrap gap-2">
                    <?php foreach ($spec['related_conditions'] as $cslug): if (empty($conditions[$cslug])) continue; ?>
                        <a href="/conditions/<?= e($cslug) ?>/" class="rounded-full border border-cream-300 bg-white px-4 py-2 text-sm font-semibold text-ink hover:border-ink"><?= e($conditions[$cslug]['name']) ?> →</a>
                    <?php endforeach; ?>
                    <a href="/locations/" class="rounded-full border border-cream-300 bg-white px-4 py-2 text-sm font-semibold text-ink hover:border-ink">Wichita &amp; KS Areas →</a>
                </div>
            </div>
        </div>
    </section>

    <?php render_faq_section($spec['short_name'] . ' FAQs', $spec['faq_topic'], $spec['faqs'], $site, 'faq', 'bg-white'); ?>

    <?php include __DIR__ . '/visit-cta.php'; ?>

</main>

<?php include __DIR__ . '/person-dialog.php'; ?>

<?php
render_schema_graph([
    [
        '@type'       => 'MedicalWebPage',
        'name'        => $spec['page_title'],
        'url'         => $site['url'] . $canonical_path,
        'description' => $page_description,
        'about'       => ['@type' => 'MedicalTherapy', 'name' => $spec['schema_service']],
        'provider'    => ['@id' => $site['url'] . '/#clinic'],
    ],
    faq_schema_node($spec['faqs']),
    breadcrumb_schema_node([
        ['Home', '/'],
        ['Services', '/#services'],
        [$spec['short_name'], $canonical_path],
    ], $site['url']),
]);
?>
