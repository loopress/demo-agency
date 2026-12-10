<?php
declare(strict_types=1);

use Loopress\Hooks\Attribute\Filter;

/**
 * Meta descriptions of the pages, for Yoast SEO. Yoast keeps them in post meta, edited per page
 * in wp-admin; `pages/` files have no field for them, so they live here, next to the slugs.
 * Title templates and the separator are site settings: options/wpseo_titles.json.
 */
final class StudioSeo
{
    private const DESCRIPTIONS = [
        'home' => 'Atelier Vasseur Lind, architectes à Nantes : rénovation de maisons, granges et petits équipements publics en bois, pierre et chaux.',
        'projets' => 'Cinq projets livrés entre Loire et océan, de l’observatoire de 18 m² à la grange de 210 m².',
        'atelier' => 'Claire Vasseur et Johan Lind, deux architectes installés sur l’île de Nantes depuis 2016.',
        'contact' => 'Écrire à l’atelier Vasseur Lind, 5 rue Lanoue Bras-de-Fer à Nantes. Réponse sous une semaine.',
        'home-en' => 'Atelier Vasseur Lind, architects in Nantes, France: houses, barns and small public buildings in timber, stone and lime.',
        'projects' => 'Five completed projects between the Loire and the Atlantic, from an 18 m² bird hide to a 210 m² barn.',
        'studio' => 'Claire Vasseur and Johan Lind, two architects working on the Île de Nantes since 2016.',
        'enquiries' => 'Write to Atelier Vasseur Lind, 5 rue Lanoue Bras-de-Fer, Nantes. We answer within a week.',
    ];

    #[Filter('wpseo_metadesc')]
    public function description(mixed $description): mixed
    {
        $page = is_page() ? get_queried_object() : null;
        if (!$page instanceof WP_Post || ($description !== '' && $description !== false)) {
            return $description;
        }

        return self::DESCRIPTIONS[$page->post_name] ?? $description;
    }
}
