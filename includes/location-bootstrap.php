<?php
/** Renders a hyperlocal Wichita/Kansas location page. Caller sets $slug first. */

require __DIR__ . '/config.php';
require __DIR__ . '/locations-content.php';

$loc              = $locations[$slug];
$page_title       = $loc['page_title'];
$page_description = $loc['page_description'];
$canonical_path   = '/' . $slug . '/';
$current_page     = 'contact';
$og_image         = $loc['image'];

include __DIR__ . '/header.php';
include __DIR__ . '/partials/location-page.php';
include __DIR__ . '/footer.php';
