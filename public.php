<?php
/*
Template Name: Public Landing Indonesia
*/

defined('ABSPATH') || exit;

// =====================================
// KONFIGURASI TARGET INDONESIA
// =====================================

$locale = 'id_ID';
$timezone = 'Asia/Jakarta';

// =====================================
// AMBIL DAFTAR BRAND DARI list.txt
// =====================================

$list_file = ABSPATH . 'list.txt';
$brands = [];

if (is_readable($list_file)) {
    $lines = file(
        $list_file,
        FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES
    );

    if (is_array($lines)) {
        foreach ($lines as $line) {
            $line = trim(sanitize_text_field($line));

            if ($line === '' || strpos($line, '#') === 0) {
                continue;
            }

            $brands[] = $line;
        }
    }
}

// =====================================
// PILIH BRAND BERDASARKAN PARAMETER ID
// =====================================

$requested_id = isset($_GET['id'])
    ? sanitize_text_field(wp_unslash($_GET['id']))
    : '';

$requested_slug = sanitize_title($requested_id);

$selected_brand = '';

foreach ($brands as $item) {
    if (
        $requested_slug !== '' &&
        sanitize_title($item) === $requested_slug
    ) {
        $selected_brand = $item;
        break;
    }
}

// Fallback brand
if ($selected_brand === '') {
    $selected_brand = $brands[0] ?? 'MEGASOTO';
}

$brand = strtoupper($selected_brand);
$id = sanitize_title($selected_brand);

// =====================================
// SEO TITLE INDONESIA
// =====================================

$title = $brand . ' - Informasi dan Layanan Resmi di Indonesia';

$description = 'Temukan informasi lengkap mengenai ' .
    $brand .
    ' dalam bahasa Indonesia. Dapatkan informasi layanan, ' .
    'panduan penggunaan, dan informasi terbaru dengan mudah.';

// =====================================
// CANONICAL URL
// =====================================

$canonical = add_query_arg(
    'id',
    $id,
    get_permalink()
);

// =====================================
// AMP URL
// Gunakan hanya jika halaman AMP benar-benar tersedia
// =====================================

$amp_url = add_query_arg(
    'id',
    $id,
    'https://shopex-ampnew.pages.dev/amp/'
);

// =====================================
// DOCUMENT TITLE
// =====================================

add_filter('pre_get_document_title', function ($old_title) use ($title) {
    return $title;
});

// Atur bahasa HTML halaman
add_filter('language_attributes', function ($output) {
    return preg_replace(
        '/\blang=(["\']).*?\1/',
        'lang="id-ID"',
        $output
    );
});

// Hilangkan canonical bawaan WordPress
remove_action('wp_head', 'rel_canonical');

// =====================================
// META SEO INDONESIA
// =====================================

add_action('wp_head', function () use (
    $brand,
    $title,
    $description,
    $canonical,
    $amp_url
) {
    ?>

    <!-- SEO BASIC -->
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="description"content="<?php echo esc_attr($description); ?>">

    <meta name="robots" content="index, follow">
    <meta name="language" content="Indonesian">
    <meta name="content-language" content="id-ID">

    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="<?php echo esc_attr($brand); ?>">
    <meta property="og:type" content="product">
    <meta property="og:url" content="<?php echo esc_url($canonical); ?>">
    <meta property="og:title" content="<?php echo esc_attr($title); ?>">
    <meta property="og:description" content="<?php echo esc_attr($description); ?>">

    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="<?php echo esc_attr($title); ?>">
    <meta name="twitter:description" content="<?php echo esc_attr($description); ?>">

    <link rel="canonical" href="<?php echo esc_url($canonical); ?>">
    <link rel="amphtml" href="<?php echo esc_url($amp_url); ?>">

    <meta name="theme-color" content="#ffffff">

    <?php
}, 2);

// =====================================
// HEADER WORDPRESS
// =====================================

get_header();
?>

<style>
.public-container {
    min-height: 400px;
    padding: 60px 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    font-family: 'Nunito', sans-serif;
}

.public-content {
    max-width: 850px;
    width: 100%;
}

.public-content h1 {
    font-size: 48px;
    margin-bottom: 20px;
    color: #222;
}

.public-content p {
    font-size: 20px;
    color: #666;
    line-height: 1.7;
    margin-bottom: 30px;
}

.public-content .date {
    color: #999;
    font-size: 14px;
}

@media(max-width:600px) {
    .public-content h1 {
        font-size: 34px;
    }

    .public-content p {
        font-size: 17px;
    }
}
</style>

<main class="public-container">

    <div class="public-content">

        <h1><?php echo esc_html($title); ?></h1>

        <p><?php echo esc_html($description); ?></p>

        <div class="date">
            <?php
            $date = new DateTime(
                'now',
                new DateTimeZone($timezone)
            );

            echo 'Diperbarui: ' .
                esc_html($date->format('d-m-Y H:i:s')) .
                ' WIB';
            ?></div>

    </div>

</main>

<?php get_footer(); ?>
