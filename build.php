<?php
/**
 * Build script for Netlify deployment
 * ------------------------------------------------------------------
 * Renders the PHP pages to static HTML in dist/, rewrites .php links to
 * .html, and copies the assets alongside. Run locally with:
 *
 *     php build.php
 *
 * Netlify runs it via the build command in netlify.toml and publishes dist/.
 */

// Run from the project root no matter where the script was called from.
chdir(__DIR__);

// The CLI has no request, but the page templates may read $_SERVER. Give
// them something sane so nothing warns mid-render.
$_SERVER['REQUEST_METHOD'] = 'GET';
$_SERVER['REQUEST_URI']    = $_SERVER['REQUEST_URI']    ?? '/';
$_SERVER['HTTP_HOST']      = $_SERVER['HTTP_HOST']      ?? 'anewwichita.com';
$_SERVER['SERVER_NAME']    = $_SERVER['SERVER_NAME']    ?? 'anewwichita.com';
$_SERVER['HTTPS']          = 'on';

// Pages to publish. Homepage only for now; add the rest as they're built,
// e.g. 'meet-our-team.php' => 'meet-our-team/index.html' for a pretty URL.
$pages = [
    'index.php'       => 'index.html',
    'about/index.php' => 'about/index.html',
    'talk-therapy/index.php' => 'talk-therapy/index.html',
    'mental-health-medication-management/index.php' => 'mental-health-medication-management/index.html',
    'adhd-assessment/index.php' => 'adhd-assessment/index.html',
    'emdr-therapy/index.php'    => 'emdr-therapy/index.html',
    'play-therapy/index.php'    => 'play-therapy/index.html',
    'services/tms-therapy/index.php' => 'services/tms-therapy/index.html',
    'insurance/index.php'       => 'insurance/index.html',
    'contact-us/index.php'      => 'contact-us/index.html',
    'professional-referral-form/index.php' => 'professional-referral-form/index.html',
    'meet-our-team/index.php'   => 'meet-our-team/index.html',
    'conditions/index.php'      => 'conditions/index.html',
    'mental-health-careers-wichita-ks/index.php' => 'mental-health-careers-wichita-ks/index.html',
    'privacy-policy/index.php'              => 'privacy-policy/index.html',
    'notice-of-privacy-practices/index.php' => 'notice-of-privacy-practices/index.html',
    'terms-of-use/index.php'                => 'terms-of-use/index.html',
    'good-faith-estimate/index.php'         => 'good-faith-estimate/index.html',
    'nondiscrimination/index.php'           => 'nondiscrimination/index.html',
    'accessibility/index.php'               => 'accessibility/index.html',
    'resources/index.php'                   => 'resources/index.html',
    'faq/index.php'                         => 'faq/index.html',
    'blog/index.php'                        => 'blog/index.html',
    'thank-you/index.php'                   => 'thank-you/index.html',
    '404.php'                               => '404.html',
];

// Every condition page: conditions/{slug}/index.php → conditions/{slug}/index.html
foreach (glob('conditions/*/index.php') as $conditionPage) {
    $pages[$conditionPage] = substr($conditionPage, 0, -3) . 'html';
}

// The referral page stays out of the build until it has a HIPAA-compliant form.
require 'includes/config.php';
if (empty($site['referral_page_live'])) {
    unset($pages['professional-referral-form/index.php']);
}

// Every blog post: blog/{slug}/index.php → blog/{slug}/index.html
foreach (glob('blog/*/index.php') as $blogPage) {
    $pages[$blogPage] = substr($blogPage, 0, -3) . 'html';
}

// Keyword-focused specialty pages + hyperlocal Wichita/Kansas location pages
$pages['locations/index.php'] = 'locations/index.html';
require 'includes/specialties-content.php';
foreach (array_keys($specialties) as $specSlug) {
    $pages[$specSlug . '/index.php'] = $specSlug . '/index.html';
}
require 'includes/locations-content.php';
foreach (array_keys($locations) as $locSlug) {
    $pages[$locSlug . '/index.php'] = $locSlug . '/index.html';
}

// Folders copied wholesale into dist/: images (brand, team, office,
// scenery), css/site.css and js/main.js.
$assetDirs = ['assets'];

// Anything under the asset folders that must never be served. Paths are
// relative to the project root.
$noPublish = [];

// Single files copied into dist/ when present.
$rootFiles = [
    'favicon.ico', 'favicon.png', 'apple-touch-icon.png', 'robots.txt', 'sitemap.xml',
    '_redirects', '_headers', '.htaccess',
];

/* ------------------------------------------------------------------ */

function removeDir(string $dir): void
{
    if (!is_dir($dir)) {
        return;
    }
    foreach (scandir($dir) as $file) {
        if ($file === '.' || $file === '..') {
            continue;
        }
        $path = "$dir/$file";
        is_dir($path) ? removeDir($path) : unlink($path);
    }
    rmdir($dir);
}

function copyDir(string $src, string $dst, array $skip = []): int
{
    if (!is_dir($src) || in_array($src, $skip, true)) {
        return 0;
    }
    if (!is_dir($dst)) {
        mkdir($dst, 0755, true);
    }
    $count = 0;
    foreach (scandir($src) as $file) {
        if ($file === '.' || $file === '..' || $file === '.DS_Store') {
            continue;
        }
        $srcPath = "$src/$file";
        $dstPath = "$dst/$file";
        if (is_dir($srcPath)) {
            $count += copyDir($srcPath, $dstPath, $skip);
        } elseif (in_array($srcPath, $skip, true)) {
            continue;
        } elseif (copy($srcPath, $dstPath)) {
            $count++;
        }
    }
    return $count;
}

/* ---- Start from a clean dist/ ------------------------------------- */

removeDir('dist');
mkdir('dist', 0755, true);

/* ---- Render the pages --------------------------------------------- */

$built = 0;
$skipped = [];

foreach ($pages as $srcFile => $outFile) {

    if (!file_exists($srcFile)) {
        $skipped[] = $srcFile;
        echo "Skipped: $srcFile (not created yet)\n";
        continue;
    }

    $destPath = 'dist/' . $outFile;
    $destDir  = dirname($destPath);

    if (!is_dir($destDir)) {
        mkdir($destDir, 0755, true);
    }

    // Each page starts from a clean slate: includes/header.php falls back to
    // defaults only when these are unset, so leftovers would carry over.
    unset($page_title, $page_description, $canonical_path, $current_page, $og_image, $og_type, $svc, $slug, $doc, $noindex, $post, $spec, $loc, $inquiry_default_service, $hide_footer_visit, $form_uid);

    $_SERVER['SCRIPT_NAME'] = '/' . $srcFile;

    // Render. Included at global scope on purpose: the pages expect the data
    // arrays from includes/config.php in the global scope.
    ob_start();
    try {
        include $srcFile;
    } catch (Throwable $e) {
        ob_end_clean();
        fwrite(STDERR, "ERROR: $srcFile failed to render: {$e->getMessage()}\n");
        exit(1);
    }
    $html = ob_get_clean();

    if (trim($html) === '') {
        fwrite(STDERR, "ERROR: $srcFile rendered nothing.\n");
        exit(1);
    }

    // Internal .php links become .html for the static host. Anything with a
    // scheme (tel:, mailto:, https://) has no .php in it, so it is untouched.
    $html = str_replace(
        ['.php"', ".php'", '.php#', '.php?'],
        ['.html"', ".html'", '.html#', '.html?'],
        $html
    );

    file_put_contents($destPath, $html);
    $built++;
    echo "Built:   $outFile (" . number_format(strlen($html) / 1024, 1) . " KB)\n";
}

/* ---- Copy the static files ---------------------------------------- */

foreach ($assetDirs as $dir) {
    $n = copyDir($dir, 'dist/' . $dir, $noPublish);
    echo "Copied:  $dir/ ($n files)\n";
}

foreach ($noPublish as $path) {
    if (file_exists($path)) {
        echo "Held back: $path (not for the public site)\n";
    }
}

foreach ($rootFiles as $file) {
    if (file_exists($file) && copy($file, 'dist/' . $file)) {
        echo "Copied:  $file\n";
    }
}

/* ---- sitemap.xml + robots.txt + llms.txt ----------------------------- */

$noIndex = ['404.html', 'thank-you/index.html'];
$urls = [];
foreach ($pages as $src => $out) {
    if (in_array($out, $noIndex, true) || !file_exists('dist/' . $out)) {
        continue;
    }
    $path = '/' . preg_replace('#(^|/)index\.html$#', '$1', $out);
    $priority = match (true) {
        $path === '/' => '1.0',
        in_array($path, ['/talk-therapy/', '/mental-health-medication-management/', '/adhd-assessment/', '/emdr-therapy/', '/play-therapy/', '/services/tms-therapy/', '/locations/', '/insurance/', '/contact-us/'], true) => '0.9',
        str_starts_with($path, '/privacy-policy/') || str_starts_with($path, '/terms-of-use/') || str_starts_with($path, '/nondiscrimination/') || str_starts_with($path, '/accessibility/') || str_starts_with($path, '/notice-of-privacy-practices/') || str_starts_with($path, '/good-faith-estimate/') => '0.5',
        default => '0.8',
    };
    $urls[] = '  <url><loc>' . htmlspecialchars($site['url'] . $path) . '</loc><lastmod>' . date('Y-m-d') . '</lastmod><changefreq>weekly</changefreq><priority>' . $priority . '</priority></url>';
}
file_put_contents('dist/sitemap.xml', "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n" . implode("\n", $urls) . "\n</urlset>\n");
if (!file_exists('dist/robots.txt')) {
    $robots = implode("\n", [
        'User-agent: *',
        'Allow: /',
        'Disallow: /thank-you/',
        '',
        'User-agent: GPTBot',
        'Allow: /',
        '',
        'User-agent: OAI-SearchBot',
        'Allow: /',
        '',
        'User-agent: ChatGPT-User',
        'Allow: /',
        '',
        'User-agent: Google-Extended',
        'Allow: /',
        '',
        'User-agent: PerplexityBot',
        'Allow: /',
        '',
        'User-agent: ClaudeBot',
        'Allow: /',
        '',
        'User-agent: Applebot-Extended',
        'Allow: /',
        '',
        "Sitemap: {$site['url']}/sitemap.xml",
        "LLMs-txt: {$site['url']}/llms.txt",
        '',
    ]);
    file_put_contents('dist/robots.txt', $robots);
}

// GEO / AI Answer Engine discovery file
require_once 'includes/blog-posts.php';
$llmsLines = [
    "# {$site['name']} (Wichita, Kansas)",
    "",
    "> Full-service outpatient mental health clinic in East Wichita, KS offering individual, couples, and family talk therapy, psychiatric medication management (PMHNP-BC), T.O.V.A. ADHD assessment, EMDR trauma therapy, child play therapy, and FDA-cleared Magstim Horizon 3.0 TMS therapy for children, teens, and adults — in person and via statewide Kansas telehealth.",
    "",
    "## Clinic Facts",
    "- **Address**: {$site['street']}, {$site['city']}, {$site['region']} {$site['postal']}",
    "- **Phone**: {$site['phone']}",
    "- **Fax**: {$site['fax']}",
    "- **Email**: {$site['email']}",
    "- **Online Scheduling (HIPAA-Secure SimplePractice)**: {$site['schedule_url']}",
    "- **Accepted Insurance**: Aetna, Ambetter, Blue Cross Blue Shield, Cigna, TRICARE / TriWest Healthcare Alliance, UMR, UnitedHealthcare, and KanCare (Healthy Blue, Sunflower Health Plan, UnitedHealthcare Community Plan).",
    "- **Self-Pay & Financing**: Cash, major credit cards, HSA, FSA, CareCredit, and $30/session supervised counselor interns.",
    "",
    "## Core Services",
];
foreach ($services as $svcItem) {
    $llmsLines[] = "- [{$svcItem['name']}]({$site['url']}{$svcItem['url']}): {$svcItem['blurb']}";
}
$llmsLines[] = "";
$llmsLines[] = "## Specialty Care Pages";
foreach ($specialties as $spSlug => $sp) {
    $llmsLines[] = "- [{$sp['short_name']}]({$site['url']}/{$spSlug}/): {$sp['page_description']}";
}
$llmsLines[] = "";
$llmsLines[] = "## Wichita & South Central Kansas Locations";
$llmsLines[] = "- [All Wichita & Kansas Service Areas]({$site['url']}/locations/): East Wichita office & statewide Kansas telehealth.";
foreach ($locations as $locSlug => $locItem) {
    $llmsLines[] = "- [{$locItem['area_name']}]({$site['url']}/{$locSlug}/): {$locItem['page_description']}";
}
$llmsLines[] = "";
$llmsLines[] = "## Conditions Treated";
foreach ($conditions as $cSlug => $cItem) {
    $llmsLines[] = "- [{$cItem['name']}]({$site['url']}/conditions/{$cSlug}/): {$cItem['blurb']}";
}
$llmsLines[] = "";
$llmsLines[] = "## Recent Blog Articles";
foreach ($blog_posts as $bSlug => $bItem) {
    $llmsLines[] = "- [{$bItem['title']}]({$site['url']}/blog/{$bSlug}/): {$bItem['excerpt']}";
}
$llmsLines[] = "";
$llmsLines[] = "## Key Practice Pages";
$llmsLines[] = "- [About ANew Wichita]({$site['url']}/about/): Family-run Wichita clinic founded in 2022 by Wes Smothermon, LCMFT, and Cari Smothermon, RN, BSN.";
$llmsLines[] = "- [Meet Our Team]({$site['url']}/meet-our-team/): Directory of 19 therapists, psychiatric nurse practitioners, counselor interns, and support staff.";
$llmsLines[] = "- [Insurance & Payment]({$site['url']}/insurance/): Accepted insurance plans, KanCare, TRICARE, CareCredit, HSA/FSA.";
$llmsLines[] = "- [FAQ]({$site['url']}/faq/): Answers on starting therapy, insurance, ADHD referrals, and TMS.";
$llmsLines[] = "- [Contact Us]({$site['url']}/contact-us/): Directions, phone, fax, and appointment scheduling.";
file_put_contents('dist/llms.txt', implode("\n", $llmsLines) . "\n");
echo "Wrote:   sitemap.xml (" . count($urls) . " URLs), robots.txt, llms.txt\n";

/* ---- Sanity checks -------------------------------------------------- */

// Every local file the build references (images, css, js) must exist in
// dist/ — catches a renamed photo before it 404s in production.
// Links to pages (paths ending in "/" like /talk-therapy/) are tracked
// separately: those pages simply haven't been built yet.
$missing = [];
$unbuiltPages = [];
$builtPages = new RegexIterator(new RecursiveIteratorIterator(new RecursiveDirectoryIterator('dist', FilesystemIterator::SKIP_DOTS)), '/\.html$/');
foreach ($builtPages as $page) {
    $page = $page->getPathname();
    $html = file_get_contents($page);
    preg_match_all('/(?:src|href|poster)="(?!https?:|\/\/|tel:|sms:|mailto:|#|data:)([^"]+)"/i', $html, $m);
    foreach (array_unique($m[1]) as $ref) {
        $path = rawurldecode(ltrim(strtok($ref, '?#'), '/'));
        if ($path === '' || str_ends_with($path, '/')) {
            if (!file_exists('dist/' . $path . 'index.html')) {
                $unbuiltPages['/' . $path] = true;
            }
        } elseif (!file_exists('dist/' . $path)) {
            $missing[] = basename($page) . ' -> ' . $ref;
        }
    }
}

/* ---- Report -------------------------------------------------------- */

echo "\nBuild complete: $built page" . ($built === 1 ? '' : 's') . " in dist/.\n";

if ($skipped) {
    echo "Not built yet: " . implode(', ', $skipped) . "\n";
}

if ($unbuiltPages) {
    ksort($unbuiltPages);
    echo "\nNOTE: " . count($unbuiltPages) . " linked page(s) are not part of this build yet and will 404 on Netlify:\n";
    foreach (array_keys($unbuiltPages) as $url) {
        echo "  $url\n";
    }
}

if ($missing) {
    echo "\nERROR: " . count($missing) . " file reference(s) missing from dist/:\n";
    foreach (array_slice($missing, 0, 20) as $ref) {
        echo "  $ref\n";
    }
    if (count($missing) > 20) {
        echo "  ... and " . (count($missing) - 20) . " more\n";
    }
    // A missing image/css/js is a real bug — fail the deploy.
    exit(1);
}
