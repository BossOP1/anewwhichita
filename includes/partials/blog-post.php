<?php
/** @var array $site @var array $post @var string $slug @var array $conditions @var array $blog_posts */
$post_date = new DateTimeImmutable($post['date']);
$more      = array_slice(array_filter($blog_posts, fn ($k) => $k !== $slug, ARRAY_FILTER_USE_KEY), 0, 2, true);
?>
<main id="main">

    <!-- ============ POST HERO ============ -->
    <article aria-labelledby="page-title">
        <header class="mx-auto max-w-site px-5 pb-10 pt-10 sm:px-8 lg:pb-14 lg:pt-14">
            <nav aria-label="Breadcrumb" class="reveal text-sm text-ink-mute">
                <a href="/" class="hover:text-ink">Home</a> <span aria-hidden="true">/</span>
                <a href="/resources/" class="hover:text-ink">Resources</a> <span aria-hidden="true">/</span>
                <a href="/blog/" class="hover:text-ink">Blog</a> <span aria-hidden="true">/</span>
                <span class="text-ink"><?= e($post['title']) ?></span>
            </nav>
            <div class="mx-auto mt-10 max-w-3xl text-center">
                <p class="eyebrow reveal text-ivy"><?= e($post['category']) ?></p>
                <h1 id="page-title" class="reveal mt-5 font-serif text-[2.4rem] font-light leading-[1.08] tracking-tight sm:text-[3.4rem]"><?= e($post['title']) ?></h1>
                <p class="reveal mt-6 text-sm text-ink-mute">
                    <span><?= e($post['author']) ?></span>
                    <span aria-hidden="true" class="mx-2">·</span>
                    <time datetime="<?= e($post['date']) ?>"><?= e($post_date->format('F j, Y')) ?></time>
                    <span aria-hidden="true" class="mx-2">·</span>
                    <span><?= (int) $post['read_minutes'] ?> min read</span>
                </p>
                <div class="reveal mt-8 flex flex-col justify-center gap-3 sm:flex-row">
                    <a href="<?= e($site['schedule_url']) ?>" target="_blank" rel="noopener" class="btn-primary">Schedule an Appointment</a>
                    <a href="<?= e($site['phone_href']) ?>" class="btn-ghost">Call <?= e($site['phone']) ?></a>
                </div>
            </div>
        </header>

        <div class="px-3 sm:px-4">
            <img src="<?= e($post['image']) ?>" alt="<?= e($post['image_alt'] ?? $post['title']) ?>" class="reveal mx-auto aspect-[16/9] w-full max-w-site rounded-4xl object-cover sm:aspect-[21/9]">
        </div>

        <!-- ============ POST BODY ============ -->
        <div class="mx-auto max-w-site px-5 py-14 sm:px-8 lg:py-20">

            <?php if (!empty($post['tldr_summary'])): ?>
                <aside class="reveal mx-auto mb-12 max-w-[46rem] rounded-4xl border border-cream-300 bg-cream-100 p-6 sm:p-8" aria-label="TL;DR summary">
                    <p class="eyebrow inline-flex items-center gap-2 text-ivy">
                        <span class="h-2 w-2 rounded-full bg-leaf" aria-hidden="true"></span>
                        TL;DR · Key Takeaways
                    </p>
                    <h2 class="mt-3 font-serif text-2xl font-light leading-snug text-ink sm:text-3xl"><?= e($post['tldr_title'] ?? 'Quick Answer') ?></h2>
                    <p class="mt-3 text-[16.5px] leading-relaxed text-ink-soft"><?= e($post['tldr_summary']) ?></p>
                    <?php if (!empty($post['tldr_points'])): ?>
                        <ul class="mt-5 space-y-2 border-t border-cream-300 pt-4 text-[15px] text-ink-soft">
                            <?php foreach ($post['tldr_points'] as $pt): ?>
                                <li class="flex items-start gap-2.5">
                                    <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-leaf" aria-hidden="true"></span>
                                    <span><?= e($pt) ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </aside>
            <?php endif; ?>

            <div class="blog-prose reveal mx-auto">
                <?= $post['body'] ?>
            </div>

            <!-- In-article CTA Card -->
            <aside class="reveal mx-auto mt-14 max-w-[46rem] rounded-4xl bg-prairie-deep p-7 text-cream-100 sm:p-9" aria-label="Schedule mental health care in Wichita">
                <p class="eyebrow text-wheat">Care in East Wichita &amp; Kansas Telehealth</p>
                <h2 class="mt-3 font-serif text-3xl font-light leading-tight text-white">Ready to talk through your next step?</h2>
                <p class="mt-3 text-[16px] leading-relaxed text-cream-100/85">ANew Wichita serves children, teens, couples, and adults from our office at <?= e($site['street']) ?>, Wichita, KS <?= e($site['postal']) ?> and across Kansas via telehealth. Most major insurance, TRICARE, and KanCare plans are accepted.</p>
                <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                    <a href="<?= e($site['schedule_url']) ?>" target="_blank" rel="noopener" class="btn-light">Schedule an Appointment</a>
                    <a href="<?= e($site['phone_href']) ?>" class="btn-glass">Call <?= e($site['phone']) ?></a>
                </div>
            </aside>

            <?php if (!empty($post['related'])): ?>
                <aside class="reveal mx-auto mt-8 max-w-[46rem] rounded-3xl bg-cream-100 p-6 sm:p-8" aria-label="Related conditions">
                    <p class="eyebrow text-ivy">Explore related care at ANew</p>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <?php foreach ($post['related'] as $cslug): if (empty($conditions[$cslug])) continue; ?>
                            <a href="/conditions/<?= e($cslug) ?>/" class="rounded-full border border-cream-300 bg-white px-4 py-2 text-sm font-semibold text-ink hover:border-ink"><?= e($conditions[$cslug]['name']) ?> →</a>
                        <?php endforeach; ?>
                    </div>
                </aside>
            <?php endif; ?>

            <p class="mx-auto mt-10 max-w-[46rem] text-xs leading-relaxed text-ink-mute">This article is for general education and isn’t medical advice. Please talk with a licensed professional about your own situation.</p>
        </div>
    </article>

    <?php if (!empty($post['faqs'])): ?>
        <?php render_faq_section('Article FAQs', $post['category'], $post['faqs'], $site, 'faq', 'bg-white'); ?>
    <?php endif; ?>

    <?php if ($more): ?>
        <!-- ============ MORE POSTS ============ -->
        <section class="mx-auto max-w-site px-5 py-14 sm:px-8 lg:py-20" aria-labelledby="more-title">
            <h2 id="more-title" class="font-serif text-3xl font-light tracking-tight">More from the blog</h2>
            <div class="mt-8 grid gap-6 sm:grid-cols-2">
                <?php foreach ($more as $mslug => $m): ?>
                    <a href="/blog/<?= e($mslug) ?>/" class="group block rounded-3xl bg-cream-100 p-3">
                        <img src="<?= e($m['image']) ?>" alt="<?= e($m['title']) ?>" class="aspect-[16/9] w-full rounded-2xl object-cover" loading="lazy">
                        <div class="p-4">
                            <p class="eyebrow text-ivy"><?= e($m['category']) ?></p>
                            <h3 class="mt-3 font-serif text-2xl leading-snug group-hover:underline"><?= e($m['title']) ?></h3>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php include __DIR__ . '/visit-cta.php'; ?>

</main>

<?php
$blog_graph = [
    [
        '@type'            => 'BlogPosting',
        'headline'         => $post['title'],
        'description'      => $post['excerpt'],
        'image'            => $site['url'] . $post['image'],
        'datePublished'    => $post['date'],
        'dateModified'     => $post['date'],
        'articleSection'   => $post['category'],
        'author'           => ['@type' => 'Organization', 'name' => $post['author'], 'url' => $site['url'] . '/meet-our-team/'],
        'publisher'        => ['@id' => $site['url'] . '/#clinic'],
        'mainEntityOfPage' => $site['url'] . '/blog/' . $slug . '/',
    ],
    breadcrumb_schema_node([
        ['Home', '/'],
        ['Resources', '/resources/'],
        ['Blog', '/blog/'],
        [$post['title'], '/blog/' . $slug . '/'],
    ], $site['url']),
];
if (!empty($post['faqs'])) {
    $blog_graph[] = faq_schema_node($post['faqs']);
}
render_schema_graph($blog_graph);
?>
