<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/locations-content.php';

$page_title       = 'Wichita & South Central Kansas Service Areas | ANew Wichita';
$page_description = 'ANew Wichita serves East & West Wichita, College Hill, Andover, Derby, Maize, Goddard, Bel Aire, Kechi, Valley Center, Augusta, El Dorado, and statewide Kansas via telehealth.';
$canonical_path   = '/locations/';
$current_page     = 'contact';
$og_image         = '/assets/images/office/reception.jpg';

include __DIR__ . '/../includes/header.php';
?>

<main id="main">

    <section class="mx-auto max-w-site px-5 pb-12 pt-10 sm:px-8 lg:pb-16 lg:pt-14" aria-labelledby="page-title">
        <div class="grid items-center gap-12 lg:grid-cols-12">
            <div class="lg:col-span-7">
                <nav aria-label="Breadcrumb" class="reveal text-sm text-ink-mute">
                    <a href="/" class="hover:text-ink">Home</a> <span aria-hidden="true">/</span> <span class="text-ink">Locations &amp; Service Areas</span>
                </nav>
                <p class="eyebrow reveal mt-8 text-ivy">Wichita &amp; Kansas Service Areas</p>
                <h1 id="page-title" class="reveal mt-5 font-serif text-[2.6rem] font-light leading-[1.05] tracking-tight sm:text-6xl">
                    East Wichita roots, <em class="italic text-clay">statewide Kansas reach.</em>
                </h1>
                <p class="reveal mt-7 max-w-xl text-lg leading-relaxed text-ink-soft">
                    Visit our calm, home-like office at 8080 E Central Ave, Suite 190 in East Wichita—or connect from home across Sedgwick, Butler, and Harvey counties and anywhere in Kansas via telehealth.
                </p>
                <div class="reveal mt-9 flex flex-col gap-3 sm:flex-row">
                    <a href="<?= e($site['schedule_url']) ?>" target="_blank" rel="noopener" class="btn-primary">Schedule an Appointment</a>
                    <a href="<?= e($site['phone_href']) ?>" class="btn-ghost">Call <?= e($site['phone']) ?></a>
                </div>
            </div>
            <figure class="reveal lg:col-span-5" style="--d: 120ms">
                <img src="/assets/images/office/reception.jpg" alt="ANew Wichita reception area at 8080 E Central Ave in Wichita, KS" class="aspect-[4/3] w-full rounded-4xl object-cover" fetchpriority="high">
            </figure>
        </div>
    </section>

    <?php render_tldr_box(
        'Where ANew Wichita Serves Patients in Wichita & Kansas',
        'ANew Wichita operates from 8080 E Central Ave, Suite 190, Wichita, KS 67206 (near Central & Rock Rd) and provides HIPAA-secure telehealth statewide across Kansas. In-person and virtual care serve East Wichita, West Wichita, College Hill, Eastborough, Andover, Derby, Maize, Goddard, Bel Aire, Kechi, Park City, Valley Center, Newton, Augusta, Rose Hill, and El Dorado.',
        [
            ['Clinic Address', '8080 E Central Ave, Suite 190, Wichita, KS 67206'],
            ['In-Person Services', 'Talk Therapy, PMHNP Meds, ADHD T.O.V.A., EMDR, Play & TMS'],
            ['Telehealth Coverage', 'Available anywhere inside Kansas'],
            ['Insurance', 'Aetna, BCBS, United, TRICARE, KanCare & self-pay'],
        ],
        'TL;DR · Areas Served'
    ); ?>

    <section class="mx-auto max-w-site px-5 py-14 sm:px-8 lg:py-20" aria-labelledby="areas-grid-title">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="eyebrow reveal text-ivy">Hyperlocal guides</p>
                <h2 id="areas-grid-title" class="reveal mt-4 font-serif text-4xl font-light tracking-tight sm:text-5xl">Communities we serve.</h2>
            </div>
            <a href="/telehealth-therapy-kansas/" class="reveal text-sm font-semibold underline decoration-cream-300 underline-offset-4 hover:decoration-ink">Explore Kansas Telehealth →</a>
        </div>
        <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($locations as $lslug => $loc): ?>
                <a href="/<?= e($lslug) ?>/" class="reveal group flex flex-col rounded-4xl border border-cream-200 bg-white p-7 transition hover:border-ink">
                    <p class="eyebrow text-ivy"><?= e($loc['zip_codes']) ?></p>
                    <h3 class="mt-3 font-serif text-2xl transition group-hover:text-clay"><?= e($loc['area_name']) ?></h3>
                    <p class="mt-2.5 text-[15px] leading-relaxed text-ink-soft"><?= e($loc['intro']) ?></p>
                    <p class="mt-4 text-xs font-semibold text-ink-mute"><?= e($loc['commute_short']) ?></p>
                    <span class="mt-auto pt-5 text-sm font-semibold text-ink">View <?= e($loc['area_name']) ?> guide <span aria-hidden="true" class="inline-block transition group-hover:translate-x-1">→</span></span>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <?php
    $locations_faqs = [
        ['Where is ANew Wichita’s physical office located?', 'Our clinic is at 8080 E Central Ave, Suite 190, Wichita, KS 67206, near the intersection of East Central Avenue and Rock Road in East Wichita.'],
        ['Do you serve towns outside Wichita like Andover, Derby, Maize, or El Dorado?', 'Yes. Clients regularly commute 10–25 minutes from Andover, Derby, Bel Aire, Kechi, Maize, Goddard, Valley Center, Augusta, Rose Hill, and El Dorado—and can also connect via Kansas telehealth.'],
        ['Which services require coming to the East Wichita office?', 'Magstim TMS therapy sessions, T.O.V.A. computerized ADHD testing, and play therapy for young children are held in person at 8080 E Central Ave. Most individual, couples, family, and medication appointments can be done in person or via telehealth.'],
    ];
    render_faq_section('Location & Service Area FAQs', 'visiting ANew from Wichita or surrounding Kansas towns', $locations_faqs, $site, 'faq', 'bg-white');
    ?>

    <?php include __DIR__ . '/../includes/partials/visit-cta.php'; ?>

</main>

<?php
render_schema_graph([
    [
        '@type'       => 'CollectionPage',
        'name'        => 'Wichita & South Central Kansas Mental Health Service Areas',
        'url'         => $site['url'] . $canonical_path,
        'description' => $page_description,
        'about'       => ['@id' => $site['url'] . '/#clinic'],
    ],
    faq_schema_node($locations_faqs),
    breadcrumb_schema_node([['Home', '/'], ['Locations', $canonical_path]], $site['url']),
]);
?>

<?php include __DIR__ . '/../includes/footer.php'; ?>
