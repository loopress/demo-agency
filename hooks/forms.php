<?php
declare(strict_types=1);

use Loopress\Hooks\Attribute\Action;

/**
 * [studio_form title="..."]: a WPForms form (forms/), found by its title. `lps form push`
 * creates the form under a new id on a fresh site, so pages cannot name the id itself.
 */
final class StudioForms
{
    #[Action('init')]
    public function registerShortcode(): void
    {
        add_shortcode('studio_form', [$this, 'render']);
    }

    public function render(array|string $atts = []): string
    {
        $title = (string) shortcode_atts(['title' => ''], $atts)['title'];
        $forms = $title === '' ? [] : get_posts([
            'post_type' => 'wpforms',
            'title' => $title,
            'posts_per_page' => 1,
            'fields' => 'ids',
            'lang' => '',
        ]);

        return $forms ? do_shortcode(sprintf('[wpforms id="%d"]', $forms[0])) : '';
    }
}
