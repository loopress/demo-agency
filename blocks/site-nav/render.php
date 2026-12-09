<?php
/**
 * Header and footer navigation. A template part is the same in every language, so the links
 * are built here: each French page (the default language) is swapped for its translation in
 * the language being viewed, and its title becomes the label. Without Polylang, French only.
 */
$polylang = function_exists('pll_current_language') && function_exists('pll_get_post');
$lang     = $polylang ? (pll_current_language() ?: 'fr') : 'fr';
$current  = get_queried_object_id();

$link = static function (string $path) use ($polylang, $lang): ?WP_Post {
    $page = get_page_by_path($path);
    if (!$page instanceof WP_Post) {
        return null;
    }
    $translated = $polylang ? pll_get_post($page->ID, $lang) : null;

    return $translated ? get_post($translated) : $page;
};

$home  = $polylang && function_exists('pll_home_url') ? pll_home_url($lang) : home_url('/');
$items = array_filter(array_map($link, ['projets', 'atelier', 'contact']));
$langs = $polylang && function_exists('pll_the_languages') ? pll_the_languages(['raw' => 1, 'hide_if_empty' => 0]) : [];

$footer = [
    'fr' => 'Architectes associés, inscrits à l\'Ordre des architectes des Pays de la Loire. Lundi au jeudi, 9 h à 18 h, le vendredi sur rendez-vous.',
    'en' => 'Partner architects, registered with the Ordre des architectes, Pays de la Loire. Monday to Thursday, 9 am to 6 pm, Fridays by appointment.',
];
$area = ($attributes['area'] ?? 'header') === 'footer' ? 'footer' : 'header';
?>
<div <?= get_block_wrapper_attributes(['class' => 'c-nav c-nav--' . $area]) ?>>
    <?php if ($area === 'header'): ?>
        <a class="c-nav__brand" href="<?= esc_url($home) ?>">Vasseur Lind <span><?= esc_html($lang === 'en' ? 'architects' : 'architectes') ?></span></a>
    <?php else: ?>
        <p class="c-nav__note"><?= esc_html($footer[$lang] ?? $footer['fr']) ?></p>
    <?php endif; ?>
    <nav class="c-nav__links" aria-label="<?= esc_attr($lang === 'en' ? 'Main' : 'Principale') ?>">
        <?php foreach ($items as $item): ?>
            <a href="<?= esc_url(get_permalink($item)) ?>"<?= $item->ID === $current ? ' aria-current="page"' : '' ?>><?= esc_html(get_the_title($item)) ?></a>
        <?php endforeach; ?>
    </nav>
    <?php if (count($langs) > 1): ?>
        <ul class="c-nav__langs">
            <?php foreach ($langs as $language): ?>
                <li><a href="<?= esc_url($language['url']) ?>" hreflang="<?= esc_attr($language['slug']) ?>" lang="<?= esc_attr($language['slug']) ?>"<?= $language['current_lang'] ? ' aria-current="true"' : '' ?>><?= esc_html(strtoupper($language['slug'])) ?></a></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>
