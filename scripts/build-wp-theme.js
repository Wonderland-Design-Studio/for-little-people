const fs = require('fs');
const path = require('path');
const zlib = require('zlib');

const rootDir = path.resolve(__dirname, '..');
const themeDir = path.join(rootDir, 'wp-theme', 'for-little-people');
const html = fs.readFileSync(path.join(rootDir, 'index.html'), 'utf8').replace(/\r\n/g, '\n');
const ecomCss = fs.readFileSync(path.join(rootDir, 'flp-assets', 'ecommerce.css'), 'utf8').replace(/\r\n/g, '\n');

fs.mkdirSync(path.join(themeDir, 'assets', 'js'), { recursive: true });
fs.mkdirSync(path.join(themeDir, 'assets', 'css'), { recursive: true });
fs.mkdirSync(path.join(themeDir, 'flp-assets', 'news'), { recursive: true });

// 1. Extract inline CSS from index.html + ecommerce.css -> style.css
const styleMatches = [...html.matchAll(/<style[^>]*>([\s\S]*?)<\/style>/gi)];
const combinedCss = styleMatches.map(m => m[1].trim()).join('\n\n') + '\n\n/* E-Commerce Component Styles */\n' + ecomCss;

const wpStyleHeader = `/*
Theme Name: For Little People
Theme URI: https://forlittlepeople.co.za/
Author: For Little People / Thabisile Sambo
Description: Custom WordPress & WooCommerce theme for For Little People children's books and animations with official PayFast gateway support.
Version: 1.0.0
Requires at least: 6.0
Tested up to: 6.7
Requires PHP: 7.4
Text Domain: for-little-people
Tags: e-commerce, custom-colors, responsive-layout, woocommerce
*/

`;

fs.writeFileSync(path.join(themeDir, 'style.css'), wpStyleHeader + combinedCss, 'utf8');
console.log('Wrote style.css');

// Helper to rewrite flp-assets/ URLs to PHP theme URI
function rewriteAssetsToPhp(markup) {
    return markup
        .replace(/src="flp-assets\/([^"]+)"/g, `src="<?php echo esc_url($theme_uri . '/flp-assets/$1'); ?>"`)
        .replace(/href="flp-assets\/([^"]+)"/g, `href="<?php echo esc_url($theme_uri . '/flp-assets/$1'); ?>"`);
}

// Helper to slice between markers cleanly
function sliceBetween(src, startStr, endStr) {
    const s = src.indexOf(startStr);
    const e = src.indexOf(endStr, s);
    if (s === -1 || e === -1) {
        throw new Error(`Could not find markers: ${startStr} ... ${endStr}`);
    }
    return src.slice(s, e);
}

// 2. Build header.php
let navAndMobile = sliceBetween(html, '    <nav>', '    <header id="hero"');
navAndMobile = rewriteAssetsToPhp(navAndMobile);

// Prefix homepage anchor links with home_url('/') so they work from /cart/, /checkout/, /shop/
navAndMobile = navAndMobile.replace(/href="#(hero|our-story|our-books|our-news|contact)"/g, `href="<?php echo esc_url(home_url('/#$1')); ?>"`);

// Wire Cart button & badge to WooCommerce Cart URL and live cart count
navAndMobile = navAndMobile.replace(
    /<button onclick="toggleCartDrawer\(\)" class="cart-nav-btn" aria-label="Open Shopping Cart" title="View Cart">([\s\S]*?)<span class="cart-badge" id="cartCountBadge">0<\/span>\s*<\/button>/,
    `<a href="<?php echo esc_url($cart_url); ?>" class="cart-nav-btn" aria-label="Open Shopping Cart" title="View Cart" style="text-decoration:none;">$1<span class="cart-badge" id="cartCountBadge"><?php echo esc_html($cart_count); ?></span>\n                </a>`
);

navAndMobile = navAndMobile.replace(
    /<a href="javascript:void\(0\)" class="mobile-nav-link" onclick="openCartFromMobile\(\)">([\s\S]*?)<span id="mobileCartCount">0<\/span>([\s\S]*?)<\/a>/,
    `<a href="<?php echo esc_url($cart_url); ?>" class="mobile-nav-link" onclick="closeMobileNav()">$1<span id="mobileCartCount"><?php echo esc_html($cart_count); ?></span>$2</a>`
);

const headerPhp = `<?php
/**
 * For Little People â€” Header Template
 */
if (!defined('ABSPATH')) {
    exit;
}
$theme_uri  = get_template_directory_uri();
$cart_url   = function_exists('wc_get_cart_url') ? wc_get_cart_url() : home_url('/cart/');
$cart_count = function_exists('flp_get_cart_count') ? flp_get_cart_count() : 0;
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, viewport-fit=cover">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://www.youtube-nocookie.com" crossorigin>
    <link rel="preconnect" href="https://i.ytimg.com" crossorigin>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-PZ4CPRC8" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<div id="flp-app-wrapper">
${navAndMobile}`;

fs.writeFileSync(path.join(themeDir, 'header.php'), headerPhp, 'utf8');
console.log('Wrote header.php');

// 3. Build front-page.php (Hero through Contact Section)
let frontBody = sliceBetween(html, '    <header id="hero"', '    <footer style=');
frontBody = rewriteAssetsToPhp(frontBody);

const frontPagePhp = `<?php
/**
 * For Little People â€” Front Page Template
 */
if (!defined('ABSPATH')) {
    exit;
}
$theme_uri = get_template_directory_uri();
get_header();
?>
${frontBody}
<?php
get_footer();
`;

fs.writeFileSync(path.join(themeDir, 'front-page.php'), frontPagePhp, 'utf8');
console.log('Wrote front-page.php');

// 4. Build footer.php (Footer + Story/Book/Newsletter Modals + Floating Cart Button)
let footerAndModals = sliceBetween(html, '    <footer style=', '    <script>');
footerAndModals = rewriteAssetsToPhp(footerAndModals);

const footerPhp = `<?php
/**
 * For Little People â€” Footer & Global Modals Template
 */
if (!defined('ABSPATH')) {
    exit;
}
$theme_uri  = get_template_directory_uri();
$cart_url   = function_exists('wc_get_cart_url') ? wc_get_cart_url() : home_url('/cart/');
$cart_count = function_exists('flp_get_cart_count') ? flp_get_cart_count() : 0;
?>
${footerAndModals}
    <!-- Floating Mobile Quick-Cart Button (Links to WooCommerce Cart) -->
    <a id="floatingCartBtn" class="floating-cart-btn" href="<?php echo esc_url($cart_url); ?>" aria-label="View Shopping Cart" style="text-decoration:none;">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="9" cy="21" r="1"></circle>
            <circle cx="20" cy="21" r="1"></circle>
            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
        </svg>
        <span>Cart</span>
        <span class="floating-cart-count" id="floatingCartCount"><?php echo esc_html($cart_count); ?></span>
    </a>
</div><!-- #flp-app-wrapper -->
<?php wp_footer(); ?>
</body>
</html>
`;

fs.writeFileSync(path.join(themeDir, 'footer.php'), footerPhp, 'utf8');
console.log('Wrote footer.php');

// 5. Extract UI script + add WooCommerce Cart & PayFast Checkout Bridge -> assets/js/theme-ui.js
let uiScript = sliceBetween(html, '    <script>\n        function toggleModal()', '    </script>\n\n    <!-- Floating Mobile Quick-Cart Button -->');
uiScript = uiScript.replace(/^    <script>\n/, '').trim();

const wcBridgeJs = `

// ==========================================================================
// WOOCOMMERCE CART & OFFICIAL PAYFAST CHECKOUT BRIDGE
// ==========================================================================
(function() {
    function showWcToast(message) {
        var cfg = window.FLP_WC || {};
        var toast = document.getElementById('flpWcToast');
        if (!toast) {
            toast = document.createElement('div');
            toast.id = 'flpWcToast';
            toast.className = 'flp-wc-toast';
            document.body.appendChild(toast);
        }
        toast.innerHTML = '<span>' + message + '</span><a href="' + (cfg.cartUrl || '/cart/') + '">View Cart &rarr;</a>';
        toast.classList.add('show');
        clearTimeout(window._flpToastTimer);
        window._flpToastTimer = setTimeout(function() {
            toast.classList.remove('show');
        }, 4200);
    }

    function updateCartBadges(count) {
        ['cartCountBadge', 'mobileCartCount', 'floatingCartCount'].forEach(function(id) {
            var el = document.getElementById(id);
            if (el) el.textContent = String(count);
        });
    }

    window.toggleCartDrawer = function() {
        var cfg = window.FLP_WC || {};
        window.location.href = cfg.cartUrl || '/cart/';
    };

    window.openCartFromMobile = function() {
        if (typeof window.closeMobileNav === 'function') window.closeMobileNav();
        var cfg = window.FLP_WC || {};
        window.location.href = cfg.cartUrl || '/cart/';
    };

    window.buyNow = function(bookSlug) {
        var cfg = window.FLP_WC || {};
        var map = cfg.products || {};
        var item = map[bookSlug];
        if (item && item.buy_url) {
            window.location.href = item.buy_url;
            return;
        }
        window.location.href = cfg.shopUrl || '/shop/';
    };

    window.addToCart = function(bookSlug, qty) {
        var cfg = window.FLP_WC || {};
        var map = cfg.products || {};
        var item = map[bookSlug];
        var quantity = qty || 1;

        if (!item || !item.product_id) {
            window.location.href = (item && item.add_url) || cfg.shopUrl || '/shop/';
            return;
        }

        if (cfg.wcAjaxUrl) {
            var endpoint = cfg.wcAjaxUrl.replace('%%endpoint%%', 'add_to_cart');
            var formData = new FormData();
            formData.append('product_id', String(item.product_id));
            formData.append('quantity', String(quantity));

            fetch(endpoint, {
                method: 'POST',
                body: formData,
                credentials: 'same-origin'
            })
            .then(function(res) { return res.json(); })
            .then(function(data) {
                if (data && data.error && data.product_url) {
                    window.location.href = data.product_url;
                    return;
                }
                if (data && data.fragments) {
                    Object.keys(data.fragments).forEach(function(selector) {
                        var el = document.querySelector(selector);
                        if (el) {
                            el.outerHTML = data.fragments[selector];
                        }
                    });
                } else {
                    var badge = document.getElementById('cartCountBadge');
                    var current = badge ? parseInt(badge.textContent, 10) || 0 : 0;
                    updateCartBadges(current + quantity);
                }
                showWcToast('Added to your WooCommerce cart!');
            })
            .catch(function() {
                window.location.href = item.add_url;
            });
        } else {
            window.location.href = item.add_url;
        }
    };
})();
`;

fs.writeFileSync(path.join(themeDir, 'assets', 'js', 'theme-ui.js'), uiScript + wcBridgeJs, 'utf8');
console.log('Wrote assets/js/theme-ui.js');

// 6. Copy required visual assets into theme's flp-assets/ + screenshot.png
const skipAssets = new Set([
    'desktop.ini',
    'Thumbs.db',
    '.DS_Store',
    'DemoMockBook_cover.png',
    'Animated_Christmas_Background.mp4',
    'Animated_Christmas_Emarald_Background.mp4',
    'christmas-background.jpg',
    'christmas-emerald-poster.jpg',
    'news_1.jpg',
    'news_3.jpg',
    'ecommerce.js',
    'ecommerce.css'
]);

function copyAssets(srcDir, destDir) {
    fs.mkdirSync(destDir, { recursive: true });
    for (const entry of fs.readdirSync(srcDir, { withFileTypes: true })) {
        if (skipAssets.has(entry.name)) continue;
        const src = path.join(srcDir, entry.name);
        const dest = path.join(destDir, entry.name);
        if (entry.isDirectory()) {
            copyAssets(src, dest);
        } else if (entry.isFile()) {
            fs.copyFileSync(src, dest);
        }
    }
}
copyAssets(path.join(rootDir, 'flp-assets'), path.join(themeDir, 'flp-assets'));
// Theme preview thumbnail for Appearance -> Themes
fs.copyFileSync(path.join(rootDir, 'flp-assets', 'ThePerfectChristmas_cover.png'), path.join(themeDir, 'screenshot.png'));
console.log('Copied theme visual assets and screenshot.png');

// 7. Generate standard WooCommerce Product Import CSV in workspace root
const csvRows = [
    ['Type', 'SKU', 'Name', 'Published', 'Is featured?', 'Visibility in catalog', 'Short description', 'Description', 'Tax status', 'In stock?', 'Regular price', 'Sale price', 'Categories', 'Images'],
    ['simple', 'FLP-CHRISTMAS', 'The Perfect Christmas', '1', '1', 'visible', 'A heartwarming South African story of friendship, family, and festive traditions by Thabisile Sambo. (VAT Included)', 'Christmas is just around the corner, and the excitement is in the air! Join Layla, Mulalo and Jabu as they meet at the park for a fun-filled playdate, sharing their favourite Christmas memories, family traditions and special hopes for the festive season.', 'taxable', '1', '280.00', '', 'Storybooks', 'https://forlittlepeople.co.za/wp-content/themes/for-little-people/flp-assets/ThePerfectChristmas_cover.png'],
    ['simple', 'FLP-BEAUTIFUL', 'I am Beautiful and So Are You!', '1', '1', 'visible', 'A joyful celebration of self-love and uniqueness starring Layla, written by Thabisile Sambo. (VAT Included)', 'Meet Layla - a bright, bold little girl who knows exactly who she is. Because to Layla, different does not mean better or worse - it simply means unique.', 'taxable', '1', '260.00', '', 'Storybooks', 'https://forlittlepeople.co.za/wp-content/themes/for-little-people/flp-assets/Iambeautiful_cover.png'],
    ['simple', 'FLP-DRESSES', 'The Story of a Hundred Dresses', '1', '0', 'visible', 'Interactive South African cultural heritage and counting adventure for young readers. (VAT Included)', 'This vibrant, interactive book follows Layla as she plays with her animal friends, blending early learning with cultural discovery across five traditional tribes.', 'taxable', '1', '260.00', '', 'Storybooks', 'https://forlittlepeople.co.za/wp-content/themes/for-little-people/flp-assets/HundredDresses_cover.png'],
    ['simple', 'FLP-BUMBLE', 'The Story of Bumble the Bee', '1', '0', 'visible', 'A gentle tale about self-confidence, friendship, and finding joy within. (VAT Included)', 'This is the tale of Bumble, a little bee who buzzes from friend to friend searching for fun and laughter, learning that being alone does not mean being lonely.', 'taxable', '1', '260.00', '', 'Storybooks', 'https://forlittlepeople.co.za/wp-content/themes/for-little-people/flp-assets/BumbleBee_cover.png'],
    ['simple', 'FLP-BUNDLE', "Complete 4-Book Collector's Bundle", '1', '1', 'visible', "All 4 beloved For Little People storybooks in one collector's bundle - Save R120! (VAT Included)", 'Includes The Perfect Christmas, I am Beautiful and So Are You!, The Story of a Hundred Dresses, and The Story of Bumble the Bee.', 'taxable', '1', '1060.00', '940.00', 'Bundles', 'https://forlittlepeople.co.za/wp-content/themes/for-little-people/flp-assets/ThePerfectChristmas_cover.png']
];

const csvContent = csvRows.map(row => row.map(v => `"${String(v).replace(/"/g, '""')}"`).join(',')).join('\n') + '\n';
fs.writeFileSync(path.join(rootDir, 'woocommerce-products-import.csv'), csvContent, 'utf8');
console.log('Wrote woocommerce-products-import.csv');

// 8. Build POSIX-compliant WordPress Theme ZIP (top-level folder: for-little-people/)
const crcTable = new Uint32Array(256);
for (let n = 0; n < 256; n++) {
    let c = n;
    for (let k = 0; k < 8; k++) {
        c = (c & 1) ? (0xEDB88320 ^ (c >>> 1)) : (c >>> 1);
    }
    crcTable[n] = c >>> 0;
}
function crc32(buf) {
    let crc = 0xFFFFFFFF;
    for (let i = 0; i < buf.length; i++) {
        crc = crcTable[(crc ^ buf[i]) & 0xFF] ^ (crc >>> 8);
    }
    return (crc ^ 0xFFFFFFFF) >>> 0;
}

function createPosixZip(parentDir, folderName, outZipPath) {
    const entries = [];
    const rootFolder = path.join(parentDir, folderName);

    entries.push({ isDir: true, posixPath: `${folderName}/`, fullPath: rootFolder });

    function walk(currentDir, relPrefix) {
        for (const item of fs.readdirSync(currentDir, { withFileTypes: true })) {
            if (item.name === 'desktop.ini' || item.name === 'Thumbs.db' || item.name === '.DS_Store') continue;
            const fullPath = path.join(currentDir, item.name);
            const posixRel = `${relPrefix}/${item.name}`;
            if (item.isDirectory()) {
                entries.push({ isDir: true, posixPath: `${posixRel}/`, fullPath });
                walk(fullPath, posixRel);
            } else if (item.isFile()) {
                entries.push({ isDir: false, posixPath: posixRel, fullPath });
            }
        }
    }

    walk(rootFolder, folderName);

    const localParts = [];
    const centralParts = [];
    let offset = 0;

    const ts = new Date();
    const dosTime = (ts.getHours() << 11) | (ts.getMinutes() << 5) | Math.floor(ts.getSeconds() / 2);
    const dosDate = ((Math.max(1980, ts.getFullYear()) - 1980) << 9) | ((ts.getMonth() + 1) << 5) | ts.getDate();

    for (const entry of entries) {
        const nameBuf = Buffer.from(entry.posixPath, 'utf8');
        let rawData = Buffer.alloc(0);
        let compData = Buffer.alloc(0);
        let method = 0;
        let crc = 0;

        if (!entry.isDir) {
            rawData = fs.readFileSync(entry.fullPath);
            crc = crc32(rawData);
            const deflated = zlib.deflateRawSync(rawData, { level: 6 });
            if (deflated.length < rawData.length) {
                compData = deflated;
                method = 8;
            } else {
                compData = rawData;
                method = 0;
            }
        }

        const lfh = Buffer.alloc(30 + nameBuf.length);
        lfh.writeUInt32LE(0x04034b50, 0);
        lfh.writeUInt16LE(20, 4);
        lfh.writeUInt16LE(0x0800, 6);
        lfh.writeUInt16LE(method, 8);
        lfh.writeUInt16LE(dosTime, 10);
        lfh.writeUInt16LE(dosDate, 12);
        lfh.writeUInt32LE(crc, 14);
        lfh.writeUInt32LE(compData.length, 18);
        lfh.writeUInt32LE(rawData.length, 22);
        lfh.writeUInt16LE(nameBuf.length, 26);
        lfh.writeUInt16LE(0, 28);
        nameBuf.copy(lfh, 30);

        const cdh = Buffer.alloc(46 + nameBuf.length);
        cdh.writeUInt32LE(0x02014b50, 0);
        cdh.writeUInt16LE(0x0314, 4);
        cdh.writeUInt16LE(20, 6);
        cdh.writeUInt16LE(0x0800, 8);
        cdh.writeUInt16LE(method, 10);
        cdh.writeUInt16LE(dosTime, 12);
        cdh.writeUInt16LE(dosDate, 14);
        cdh.writeUInt32LE(crc, 16);
        cdh.writeUInt32LE(compData.length, 20);
        cdh.writeUInt32LE(rawData.length, 24);
        cdh.writeUInt16LE(nameBuf.length, 28);
        cdh.writeUInt16LE(0, 30);
        cdh.writeUInt16LE(0, 32);
        cdh.writeUInt16LE(0, 34);
        cdh.writeUInt16LE(0, 36);
        const unixMode = entry.isDir ? ((0o040755 << 16) | 0x10) : (0o100644 << 16);
        cdh.writeUInt32LE(unixMode >>> 0, 38);
        cdh.writeUInt32LE(offset, 42);
        nameBuf.copy(cdh, 46);

        localParts.push(lfh, compData);
        centralParts.push(cdh);
        offset += lfh.length + compData.length;
    }

    const centralBuf = Buffer.concat(centralParts);
    const eocd = Buffer.alloc(22);
    eocd.writeUInt32LE(0x06054b50, 0);
    eocd.writeUInt16LE(0, 4);
    eocd.writeUInt16LE(0, 6);
    eocd.writeUInt16LE(entries.length, 8);
    eocd.writeUInt16LE(entries.length, 10);
    eocd.writeUInt32LE(centralBuf.length, 12);
    eocd.writeUInt32LE(offset, 16);
    eocd.writeUInt16LE(0, 20);

    const finalZip = Buffer.concat([...localParts, centralBuf, eocd]);
    fs.writeFileSync(outZipPath, finalZip);
    console.log(`Created WordPress Theme ZIP: ${outZipPath} (${entries.length} entries, ${(finalZip.length / 1024 / 1024).toFixed(2)} MB)`);
}

createPosixZip(path.join(rootDir, 'wp-theme'), 'for-little-people', path.join(rootDir, 'for-little-people-theme.zip'));
