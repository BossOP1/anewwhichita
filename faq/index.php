<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/faqs.php';

$page_title       = 'Frequently Asked Questions | ANew Wichita';
$page_description = 'Answers to common questions about getting started at ANew Wichita (Wichita, Kansas): insurance and KanCare, telehealth, therapy, medication management, ADHD assessment and TMS.';
$canonical_path   = '/faq/';
$current_page     = 'resources';

include __DIR__ . '/../includes/header.php';
?>

<main id="main">

    <!-- ============ PAGE HERO ============ -->
    <section class="mx-auto max-w-site px-5 pb-10 pt-10 sm:px-8 lg:pb-14 lg:pt-14" aria-labelledby="page-title">
        <nav aria-label="Breadcrumb" class="reveal text-sm text-ink-mute">
            <a href="/" class="hover:text-ink">Home</a> <span aria-hidden="true">/</span>
            <a href="/resources/" class="hover:text-ink">Resources</a> <span aria-hidden="true">/</span>
            <span class="text-ink">FAQ</span>
        </nav>
        <div class="mt-8 grid gap-8 lg:grid-cols-12 lg:items-end">
            <div class="lg:col-span-7">
                <p class="eyebrow reveal text-ivy">Frequently asked questions</p>
                <h1 id="page-title" class="reveal mt-5 font-serif text-[2.6rem] font-light leading-[1.05] tracking-tight sm:text-6xl lg:text-[4.2rem]">
                    Good questions <em class="italic text-clay">deserve clear answers.</em>
                </h1>
            </div>
            <p class="reveal text-lg leading-relaxed text-ink-soft lg:col-span-5">Here’s what people ask us most. Don’t see your question? Call us at <a href="<?= e($site['phone_href']) ?>" class="font-semibold text-ink underline underline-offset-4"><?= e($site['phone']) ?></a>. We’re happy to help.</p>
        </div>
    </section>

    <?php render_tldr_box(
        'Quick Answers About Mental Health Care at ANew Wichita',
        'ANew Wichita accepts Aetna, Ambetter, Blue Cross Blue Shield, Cigna, TRICARE/TriWest, UMR, UnitedHealthcare, and KanCare plans, offers both East Wichita in-person visits and Kansas telehealth, serves children, teens, and adults, and provides therapy, medication management, T.O.V.A. ADHD testing, EMDR, play therapy, and Magstim TMS therapy.',
        [
            ['Clinic Address', '8080 E Central Ave, Suite 190, Wichita, KS 67206'],
            ['Phone / Scheduling', $site['phone'] . ' · SimplePractice'],
            ['Self-Pay & Financing', 'Cash, Card, CareCredit, HSA, FSA & $30 intern rate'],
            ['Referrals Needed?', 'Required for ADHD assessments; not required for therapy'],
        ],
        'TL;DR · Frequently Asked Questions'
    ); ?>

    <!-- ============ FAQ ============ -->
    <section class="border-t border-cream-200 bg-white" aria-label="Questions by topic">
        <div class="mx-auto grid max-w-site gap-10 px-5 py-14 sm:px-8 lg:grid-cols-12 lg:py-20">

            <!-- Topic list -->
            <nav class="lg:col-span-3" aria-label="FAQ topics">
                <ul class="flex flex-wrap gap-2 lg:sticky lg:top-32 lg:flex-col lg:gap-1">
                    <?php foreach ($faq_groups as $g): ?>
                        <li><a href="#<?= e($g['id']) ?>" class="inline-flex rounded-full border border-cream-300 px-4 py-2 text-sm font-medium text-ink-soft hover:border-ink hover:text-ink lg:border-0 lg:px-3 lg:text-[15px]"><?= e($g['title']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </nav>

            <div class="space-y-16 lg:col-span-9">
                <?php foreach ($faq_groups as $gi => $g): ?>
                    <div id="<?= e($g['id']) ?>" class="scroll-mt-28">
                        <div class="flex flex-wrap items-end justify-between gap-4">
                            <h2 class="reveal font-serif text-3xl font-light tracking-tight sm:text-4xl"><?= e($g['title']) ?></h2>
                            <?php if ($g['link']): ?>
                                <a href="<?= e($g['link'][1]) ?>" class="reveal text-sm font-semibold text-ink hover:underline"><?= e($g['link'][0]) ?> →</a>
                            <?php endif; ?>
                        </div>
                        <div class="mt-6 divide-y divide-cream-200 border-y border-cream-200">
                            <?php foreach ($g['items'] as $i => [$q, $a]): ?>
                                <details class="faq group reveal" <?= $gi === 0 && $i === 0 ? 'open' : '' ?>>
                                    <summary class="flex cursor-pointer list-none items-start justify-between gap-6 py-6 font-serif text-xl leading-snug sm:text-2xl">
                                        <?= e($q) ?>
                                        <span class="mt-1 inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-cream-300 text-base transition group-open:rotate-45" aria-hidden="true">+</span>
                                    </summary>
                                    <p class="max-w-2xl pb-6 text-[16px] leading-relaxed text-ink-soft"><?= e($a) ?></p>
                                </details>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/../includes/partials/visit-cta.php'; ?>

</main>

<?php
$all_faq_items = array_merge(...array_map(fn ($g) => $g['items'], $faq_groups));
render_schema_graph([
    faq_schema_node($all_faq_items),
    breadcrumb_schema_node([['Home', '/'], ['Resources', '/resources/'], ['FAQ', $canonical_path]], $site['url']),
]);
?>

<?php include __DIR__ . '/../includes/footer.php'; ?>
