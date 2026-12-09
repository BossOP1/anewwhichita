<?php
/** Renders a keyword-focused specialty page. Caller sets $slug first. */

require __DIR__ . '/config.php';
require __DIR__ . '/specialties-content.php';

$spec             = $specialties[$slug];
$page_title       = $spec['page_title'];
$page_description = $spec['page_description'];
$canonical_path   = '/' . $slug . '/';
$current_page     = 'services';
$og_image         = $spec['image'];
$inquiry_default_service = $spec['inquiry_default'] ?? '';

include __DIR__ . '/header.php';
include __DIR__ . '/partials/specialty-page.php';
include __DIR__ . '/footer.php';
