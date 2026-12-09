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
            </div>
        </header>

        <div class="px-3 sm:px-4">
            <img src="<?= e($post['image']) ?>" alt="" class="reveal mx-auto aspect-[16/9] w-full max-w-site rounded-4xl object-cover sm:aspect-[21/9]">
        </div>

        <!-- ============ POST BODY ============ -->
        <div class="mx-auto max-w-site px-5 py-14 sm:px-8 lg:py-20">
            <div class="blog-prose reveal mx-auto">
                <?= $post['body'] ?>
            </div>

            <?php if (!empty($post['related'])): ?>
                <aside class="reveal mx-auto mt-14 max-w-[46rem] rounded-3xl bg-cream-100 p-6 sm:p-8" aria-label="Related conditions">
                    <p class="eyebrow text-ivy">Learn more</p>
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

    <?php if ($more): ?>
        <!-- ============ MORE POSTS ============ -->
        <section class="mx-auto max-w-site px-5 pb-14 sm:px-8 lg:pb-20" aria-labelledby="more-title">
            <h2 id="more-title" class="font-serif text-3xl font-light tracking-tight">More from the blog</h2>
            <div class="mt-8 grid gap-6 sm:grid-cols-2">
                <?php foreach ($more as $mslug => $m): ?>
                    <a href="/blog/<?= e($mslug) ?>/" class="group block rounded-3xl bg-cream-100 p-3">
                        <img src="<?= e($m['image']) ?>" alt="" class="aspect-[16/9] w-full rounded-2xl object-cover" loading="lazy">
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

<script type="application/ld+json">
<?= json_encode([
    '@context'      => 'https://schema.org',
    '@type'         => 'BlogPosting',
    'headline'      => $post['title'],
    'description'   => $post['excerpt'],
    'image'         => $site['url'] . $post['image'],
    'datePublished' => $post['date'],
    'dateModified'  => $post['date'],
    'author'        => ['@type' => 'Organization', 'name' => $site['name']],
    'publisher'     => ['@type' => 'Organization', 'name' => $site['name'], 'logo' => ['@type' => 'ImageObject', 'url' => $site['url'] . '/assets/images/brand/logo-color.png']],
    'mainEntityOfPage' => $site['url'] . '/blog/' . $slug . '/',
    'breadcrumb'    => [
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $site['url'] . '/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Blog', 'item' => $site['url'] . '/blog/'],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $post['title'], 'item' => $site['url'] . '/blog/' . $slug . '/'],
        ],
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?>
</script>
