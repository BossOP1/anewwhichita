<?php
/** Renders a blog post. The caller sets $slug first. */

require __DIR__ . '/config.php';
require __DIR__ . '/blog-posts.php';

$post             = $blog_posts[$slug];
$page_title       = $post['seo_title'] ?? $post['title'] . ' | ANew Wichita';
$page_description = $post['seo_description'] ?? $post['excerpt'];
$canonical_path   = '/blog/' . $slug . '/';
$current_page     = 'resources';
$og_image         = $post['image'];

include __DIR__ . '/header.php';
include __DIR__ . '/partials/blog-post.php';
include __DIR__ . '/footer.php';
