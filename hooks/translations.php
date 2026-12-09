<?php
declare(strict_types=1);

use Loopress\Hooks\Attribute\Action;

/**
 * Ties each French page (the default language) to its English translation in Polylang.
 * Pages come from `pages/`, Polylang keeps a page's language and its translations as terms that
 * no Loopress resource writes, so this hook sets them on the first request after a push, then
 * does nothing until a page of the list is missing a language again.
 */
final class StudioTranslations
{
    /** French slug => English slug. */
    public const PAGES = [
        'home' => 'home-en',
        'projets' => 'projects',
        'atelier' => 'studio',
        'contact' => 'enquiries',
    ];

    #[Action('wp_loaded')]
    public function linkTranslations(): void
    {
        if (!function_exists('pll_set_post_language') || !function_exists('pll_languages_list')) {
            return;
        }
        if (array_diff(['fr', 'en'], pll_languages_list())) {
            return; // Languages not created yet: content/seed.py does it.
        }

        $ids = [];
        foreach (get_posts([
            'post_type' => 'page',
            'post_status' => 'any',
            'post_name__in' => [...array_keys(self::PAGES), ...array_values(self::PAGES)],
            'posts_per_page' => -1,
            'lang' => '', // Every language, Polylang filters queries on the current one otherwise.
        ]) as $page) {
            $ids[$page->post_name] = $page->ID;
        }

        foreach (self::PAGES as $fr => $en) {
            if (!isset($ids[$fr], $ids[$en])) {
                continue;
            }
            if (pll_get_post_language($ids[$fr]) === 'fr' && pll_get_post_language($ids[$en]) === 'en') {
                continue;
            }
            pll_set_post_language($ids[$fr], 'fr');
            pll_set_post_language($ids[$en], 'en');
            pll_save_post_translations(['fr' => $ids[$fr], 'en' => $ids[$en]]);
        }
    }
}
