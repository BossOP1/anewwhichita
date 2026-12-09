<?php
/**
 * Shared layout for hyperlocal Wichita & South Central Kansas pages.
 * Caller sets $slug via includes/location-bootstrap.php.
 *
 * @var array $loc @var string $slug @var array $site @var array $services
 * @var array $conditions @var array $team @var array $locations
 */
$featured_clinicians = array_filter(
    $team,
    fn ($p, $pslug) => in_array($pslug, $loc['providers'], true),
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
                    <a href="/locations/" class="hover:text-ink">Locations</a> <span aria-hidden="true">/</span>
                    <span class="text-ink"><?= e($loc['area_name']) ?></span>
                </nav>
                <p class="eyebrow reveal mt-8 text-ivy"><?= e($loc['eyebrow']) ?></p>
                <h1 id="page-title" class="reveal mt-5 font-serif text-[2.5rem] font-light leading-[1.06] tracking-tight sm:text-5xl lg:text-[3.75rem]"><?= $loc['h1'] ?></h1>
                <p class="reveal mt-6 max-w-xl text-lg leading-relaxed text-ink-soft"><?= e($loc['intro']) ?></p>
                <div class="reveal mt-8 flex flex-col gap-3 sm:flex-row">
                    <a href="<?= e($site['schedule_url']) ?>" target="_blank" rel="noopener" class="btn-primary">Schedule an Appointment</a>
                    <a href="<?= e($site['phone_href']) ?>" class="btn-ghost">Call <?= e($site['phone']) ?></a>
                </div>
            </div>
            <figure class="reveal lg:col-span-6" style="--d: 120ms">
                <img src="<?= e($loc['image']) ?>" alt="<?= e($loc['image_alt']) ?>" class="aspect-[4/3] w-full rounded-4xl object-cover" fetchpriority="high">
            </figure>
        </div>
    </section>

    <?php render_tldr_box(
        $loc['tldr_title'],
        $loc['tldr_summary'],
        [
            ['Area Served', $loc['area_name'] . ' (' . $loc['zip_codes'] . ')'],
            ['Office Location', '8080 E Central Ave, Suite 190, Wichita, KS 67206'],
            ['Commute & Telehealth', $loc['commute_short']],
            ['Insurance Accepted', 'Aetna, BCBS, United, TRICARE, KanCare & self-pay'],
        ],
        'TL;DR · Local Mental Health Care'
    ); ?>

    <!-- ============ LOCAL CONTEXT & DIRECTIONS ============ -->
    <section class="px-3 py-3 sm:px-4" aria-labelledby="local-title">
        <div class="rounded-4xl bg-cream-100">
            <div class="mx-auto grid max-w-site gap-10 px-5 py-14 sm:px-8 lg:grid-cols-12 lg:gap-16 lg:py-20">
                <div class="lg:col-span-5">
                    <p class="eyebrow reveal text-ivy">Serving <?= e($loc['area_name']) ?></p>
                    <h2 id="local-title" class="reveal mt-5 font-serif text-4xl font-light leading-[1.1] tracking-tight sm:text-[2.75rem]"><?= e($loc['local_title']) ?></h2>
                    <div class="reveal mt-6 rounded-3xl border border-cream-300 bg-white p-6 text-sm leading-relaxed text-ink-soft">
                        <p class="font-semibold text-ink">Getting to ANew from <?= e($loc['area_name']) ?></p>
                        <p class="mt-2"><?= e($loc['directions']) ?></p>
                        <a href="<?= e($site['maps_url']) ?>" target="_blank" rel="noopener" class="mt-4 inline-flex items-center gap-1.5 font-semibold text-ink underline underline-offset-4 hover:text-clay">Open Google Maps directions →</a>
                    </div>
                </div>
                <div class="lg:col-span-7">
                    <div class="reveal space-y-5 text-[17px] leading-relaxed text-ink-soft">
                        <?php foreach ($loc['paras'] as $para): ?>
                            <p><?= e($para) ?></p>
                        <?php endforeach; ?>
                    </div>
                    <h3 class="reveal mt-8 text-xs font-semibold uppercase tracking-[0.16em] text-ink-mute">Local highlights &amp; care access</h3>
                    <ul class="reveal mt-4 grid gap-x-8 gap-y-2.5 text-[15.5px] text-ink-soft sm:grid-cols-2">
                        <?php foreach ($loc['highlights'] as $pt): ?>
                            <li class="flex items-start gap-2.5">
                                <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-leaf" aria-hidden="true"></span>
                                <span><?= e($pt) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ SERVICES AVAILABLE ============ -->
    <section class="mx-auto max-w-site px-5 py-14 sm:px-8 lg:py-20" aria-labelledby="loc-services-title">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="eyebrow reveal text-ivy">Care near <?= e($loc['area_name']) ?></p>
                <h2 id="loc-services-title" class="reveal mt-4 font-serif text-4xl font-light leading-[1.1] tracking-tight sm:text-5xl">Services available in person &amp; online.</h2>
            </div>
            <a href="/#next-step" class="reveal text-sm font-semibold underline decoration-cream-300 underline-offset-4 hover:decoration-ink">Find your next step →</a>
        </div>
        <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($services as $skey => $svc): ?>
                <a href="<?= e($svc['url']) ?>" class="reveal group flex flex-col rounded-3xl border border-cream-200 bg-white p-6 transition hover:border-ink">
                    <span class="flex items-center justify-between gap-2">
                        <span class="font-serif text-2xl transition group-hover:text-clay"><?= e($svc['name']) ?></span>
                        <?php if (!empty($svc['new'])): ?><span class="rounded-full bg-leaf-soft px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-leaf-deep">New</span><?php endif; ?>
                    </span>
                    <span class="mt-2.5 text-[15px] leading-relaxed text-ink-soft"><?= e($svc['blurb']) ?></span>
                    <span class="mt-5 text-sm font-semibold text-ink">Learn more <span aria-hidden="true" class="inline-block transition group-hover:translate-x-1">→</span></span>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- ============ FEATURED CLINICIANS ============ -->
    <section class="px-3 sm:px-4" aria-labelledby="loc-team-title">
        <div class="rounded-4xl bg-prairie-deep text-cream-100">
            <div class="mx-auto max-w-site px-5 py-14 sm:px-8 lg:py-20">
                <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                    <div>
                        <p class="eyebrow reveal text-wheat">Wichita &amp; Kansas Team</p>
                        <h2 id="loc-team-title" class="reveal mt-4 font-serif text-4xl font-light leading-[1.1] tracking-tight text-white sm:text-5xl">Clinicians serving <?= e($loc['area_name']) ?>.</h2>
                    </div>
                    <a href="/meet-our-team/" class="reveal text-sm font-semibold text-wheat underline underline-offset-4 hover:text-white">Meet all 19 team members →</a>
                </div>
                <ul class="mt-10 grid grid-cols-2 gap-x-4 gap-y-8 sm:grid-cols-3 lg:grid-cols-5">
                    <?php foreach ($featured_clinicians as $pslug => $p): ?>
                        <li class="reveal">
                            <button type="button" class="group block w-full text-left" data-person="<?= e($pslug) ?>" aria-haspopup="dialog">
                                <span class="block overflow-hidden rounded-3xl bg-white/10">
                                    <img src="/assets/images/team/<?= e($p['photo']) ?>" alt="<?= e($p['name']) ?>" class="aspect-[4/5] w-full object-cover transition duration-700 group-hover:scale-[1.04]" style="object-position: <?= e($p['pos']) ?>" loading="lazy">
                                </span>
                                <span class="mt-3 block font-serif text-lg leading-tight text-white"><?= e($p['name']) ?><?php if ($p['creds']): ?><span class="text-cream-100/60">, <?= e($p['creds']) ?></span><?php endif; ?></span>
                                <span class="mt-1 block text-[13px] text-cream-100/75"><?= e($p['format'] ?: $p['role']) ?></span>
                            </button>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </section>

    <!-- ============ NEARBY COMMUNITIES ============ -->
    <section class="mx-auto max-w-site px-5 py-14 sm:px-8" aria-label="Nearby Kansas communities served">
        <div class="rounded-4xl bg-cream-100 p-7 sm:p-10">
            <p class="eyebrow text-ivy">Nearby Communities &amp; Neighborhoods</p>
            <div class="mt-4 flex flex-wrap gap-2">
                <?php foreach ($locations as $lslug => $other): if ($lslug === $slug) continue; ?>
                    <a href="/<?= e($lslug) ?>/" class="rounded-full border border-cream-300 bg-white px-4 py-2 text-sm font-medium text-ink hover:border-ink"><?= e($other['area_name']) ?></a>
                <?php endforeach; ?>
                <a href="/telehealth-therapy-kansas/" class="rounded-full border border-cream-300 bg-white px-4 py-2 text-sm font-medium text-ink hover:border-ink">Statewide Kansas Telehealth</a>
            </div>
        </div>
    </section>

    <?php render_faq_section($loc['area_name'] . ' Mental Health FAQs', 'care near ' . $loc['area_name'], $loc['faqs'], $site, 'faq', 'bg-white'); ?>

    <?php include __DIR__ . '/visit-cta.php'; ?>

</main>

<?php include __DIR__ . '/person-dialog.php'; ?>

<?php
render_schema_graph([
    [
        '@type'       => 'MedicalWebPage',
        'name'        => $loc['page_title'],
        'url'         => $site['url'] . $canonical_path,
        'description' => $page_description,
        'provider'    => ['@id' => $site['url'] . '/#clinic'],
        'about'       => ['@type' => 'AdministrativeArea', 'name' => $loc['area_name'] . ', Kansas'],
    ],
    faq_schema_node($loc['faqs']),
    breadcrumb_schema_node([
        ['Home', '/'],
        ['Locations', '/locations/'],
        [$loc['area_name'], $canonical_path],
    ], $site['url']),
]);
?>
