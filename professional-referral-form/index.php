<?php
require __DIR__ . '/../includes/config.php';

$page_title       = 'Professional Referral Form | Refer a Patient to ANew Mental Health | Wichita, KS';
$page_description = 'Providers can refer patients to ANew Mental Health in Wichita, Kansas for therapy, medication management and ADHD assessment. Submit a referral online or fax it to ' . $site['fax'] . '.';
$canonical_path   = '/professional-referral-form/';
$current_page     = 'contact';


include __DIR__ . '/../includes/header.php';
?>

<main id="main">

    <!-- ============ PAGE HERO ============ -->
    <section class="mx-auto max-w-site px-5 pb-12 pt-10 sm:px-8 lg:pb-16 lg:pt-14" aria-labelledby="page-title">
        <nav aria-label="Breadcrumb" class="reveal text-sm text-ink-mute">
            <a href="/" class="hover:text-ink">Home</a> <span aria-hidden="true">/</span>
            <a href="/contact-us/" class="hover:text-ink">Contact</a> <span aria-hidden="true">/</span>
            <span class="text-ink">Professional Referral</span>
        </nav>
        <div class="mt-8 grid gap-8 lg:grid-cols-12 lg:items-end lg:gap-16">
            <div class="lg:col-span-7">
                <p class="eyebrow reveal text-ivy">For providers</p>
                <h1 id="page-title" class="reveal mt-5 font-serif text-[2.6rem] font-light leading-[1.05] tracking-tight sm:text-6xl">Refer a patient <em class="italic text-clay">to ANew.</em></h1>
            </div>
            <p class="reveal text-lg leading-relaxed text-ink-soft lg:col-span-5">Fill out this form so we can assist your patient efficiently and as soon as possible. We appreciate you choosing ANew to help care for your patients.</p>
        </div>
    </section>

    <!-- ============ FORM ============ -->
    <section class="px-3 pb-14 sm:px-4 lg:pb-20" aria-label="Referral form">
        <div class="rounded-4xl bg-cream-100">
            <div class="mx-auto grid max-w-site gap-10 px-5 py-14 sm:px-8 lg:grid-cols-12 lg:gap-16 lg:py-20">

                <!-- How it works + other ways to refer -->
                <aside class="order-last lg:order-first lg:col-span-4">
                    <div class="lg:sticky lg:top-32">
                        <h2 class="reveal font-serif text-3xl font-light leading-tight tracking-tight">How referrals work</h2>
                        <ol class="reveal mt-6 space-y-5 text-[15.5px] leading-relaxed text-ink-soft">
                            <?php foreach ([
                                ['Send the referral', 'Complete the form, or fax it to us.'],
                                ['We review it', 'Our team matches your patient with the right provider.'],
                                ['We reach out', 'We contact the patient (or guardian) to get them scheduled.'],
                            ] as $i => [$title, $text]): ?>
                                <li class="flex gap-4">
                                    <span class="font-serif text-base text-ink-mute">0<?= $i + 1 ?></span>
                                    <span><strong class="block font-semibold text-ink"><?= e($title) ?></strong><?= e($text) ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ol>

                        <dl class="reveal mt-10 space-y-5 border-t border-cream-300 pt-8 text-[15px]">
                            <div>
                                <dt class="text-xs font-semibold uppercase tracking-[0.16em] text-ink-mute">Fax referrals</dt>
                                <dd class="mt-1.5 font-serif text-2xl"><?= e($site['fax']) ?></dd>
                            </div>
                            <div>
                                <dt class="text-xs font-semibold uppercase tracking-[0.16em] text-ink-mute">Questions</dt>
                                <dd class="mt-1.5"><a href="<?= e($site['phone_href']) ?>" class="font-semibold text-ink underline-offset-4 hover:underline"><?= e($site['phone']) ?></a></dd>
                            </div>
                        </dl>

                        <p class="reveal mt-8 rounded-2xl bg-white/70 p-5 text-sm leading-relaxed text-ink-soft"><strong class="font-semibold text-ink">Referring for an ADHD assessment?</strong> Please list the diagnostic criteria you’ve observed in the reason for referral.</p>
                    </div>
                </aside>

                <!-- The form -->
                <div class="lg:col-span-8">
                    <div class="reveal overflow-hidden rounded-3xl bg-white p-2 sm:p-6">
                        <iframe src="https://us.makeforms.co/dqqou9z/" title="Professional referral form" class="block h-[1900px] w-full border-0 sm:h-[1820px]" loading="lazy"></iframe>
                    </div>
                    <p class="mt-5 text-sm leading-relaxed text-ink-soft">Urgent? Please also call us at <a href="<?= e($site['phone_href']) ?>" class="font-semibold text-ink underline underline-offset-4"><?= e($site['phone']) ?></a> after submitting. You can also fax referrals to <strong class="font-semibold text-ink"><?= e($site['fax']) ?></strong>.</p>
                </div>
            </div>
        </div>
    </section>

</main>

<script type="application/ld+json">
<?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'WebPage',
    'name' => 'Professional Referral Form',
    'url' => $site['url'] . $canonical_path,
    'description' => $page_description,
    'breadcrumb' => [
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $site['url'] . '/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Contact', 'item' => $site['url'] . '/contact-us/'],
            ['@type' => 'ListItem', 'position' => 3, 'name' => 'Professional Referral Form', 'item' => $site['url'] . $canonical_path],
        ],
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?>
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
