<?php

namespace App;

/**
 * Side column widgets as titled cards: an icon beside every title, and lists
 * of links that fold.
 *
 * A block widget made of one heading and one list (Media, Straipsniai,
 * Nuorodos…) becomes a <details>: it folds without JavaScript and works from
 * the keyboard. The first OPEN of them in a column start open. Any other
 * widget keeps its markup; image widgets and a widget that starts with a
 * large link (the calendar) get the same title row. Editors change nothing:
 * the icon follows the title's words (ICONS), filter
 * `adventistai_side_section_icon`. Two or more titled image widgets in a row
 * that link to other sites share one section, a row with a small picture
 * each; its title: filter `adventistai_side_sites_title`.
 *
 * Styles: assets/css/side-sections.css, embedded by App\SidebarPosition on
 * pages that show the side column.
 */
class SideSections
{
    public const CSS = '/assets/css/side-sections.css';

    /** Sections that start open, counted from the top of the column. */
    public const OPEN = 3;

    /** Part of a lowercase title => icon; the first match wins. */
    public const ICONS = [
        'kalendor' => 'calendar',
        'parama' => 'gift',
        'media' => 'play',
        'straipsn' => 'article',
        'nuorod' => 'link',
        'mokykl' => 'open-book',
        'knyg' => 'book',
        'šeim' => 'home',
        'vilt' => 'leaf',
        'sveik' => 'heart',
        'bažnyč' => 'church',
        'draug' => 'people',
        'kurt' => 'ear',
        'paiešk' => 'search',
        'svetain' => 'globe',
    ];

    /** Drawn for this theme on a 24 x 24 grid, 1.75 wide strokes. */
    private const PATHS = [
        'calendar' => '<rect x="4" y="5" width="16" height="15" rx="2"/><path d="M4 10h16M8 3v4M16 3v4"/>',
        'gift' => '<rect x="4" y="11" width="16" height="9" rx="1"/><path d="M3 7h18v4H3zM12 7v13M12 7C9 7 7 6 7 4.500S10 3 12 7c2-4 5-4 5-2.500S15 7 12 7"/>',
        'play' => '<circle cx="12" cy="12" r="9"/><path d="M10 8.500v7l5.500-3.500z"/>',
        'article' => '<path d="M6 3h8l4 4v14H6zM14 3v4h4M9 12h6M9 16h6"/>',
        'link' => '<path d="M10 14a4 4 0 0 0 5.700 0l3-3A4 4 0 0 0 13 5.300l-1 1M14 10a4 4 0 0 0-5.700 0l-3 3a4 4 0 0 0 5.700 5.700l1-1"/>',
        'open-book' => '<path d="M12 6c-2-1.500-5-2-9-2v14c4 0 7 .5 9 2 2-1.500 5-2 9-2V4c-4 0-7 .5-9 2zM12 6v14"/>',
        'book' => '<path d="M5 19V5a2 2 0 0 1 2-2h12v18H7a2 2 0 0 1 0-4h12"/>',
        'home' => '<path d="M4 11l8-7 8 7M6 9.500V20h12V9.500M10 20v-6h4v6"/>',
        'leaf' => '<path d="M5 19C4 10 10 5 20 4c0 10-5 15-13 13M5 21c1-5 4-8 8-10"/>',
        'heart' => '<path d="M12 20C5 15 3 12 3 8.500A4.500 4.500 0 0 1 12 7a4.500 4.500 0 0 1 9 1.500C21 12 19 15 12 20z"/>',
        'church' => '<path d="M12 2v6M10 4h4M12 8l6 5v8H6v-8zM10 21v-4a2 2 0 0 1 4 0v4"/>',
        'people' => '<circle cx="9" cy="8" r="3.500"/><path d="M3 20c0-4 2.500-6 6-6s6 2 6 6M16 5a3.500 3.500 0 0 1 0 6.500M17.500 14.500c2.300.7 3.500 2.500 3.500 5.500"/>',
        'ear' => '<path d="M7 9a5 5 0 0 1 10 0c0 4-4 4.500-4 8a3 3 0 0 1-5.500 1.500M10 9.500a2 2 0 0 1 4 0c0 1.500-1.500 1.500-1.500 3"/>',
        'search' => '<circle cx="10.500" cy="10.500" r="6.500"/><path d="M15.500 15.500L21 21"/>',
        'globe' => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c3 3 3.500 6 3.500 9s-.5 6-3.500 9c-3-3-3.500-6-3.500-9S9 6 12 3z"/>',
        'list' => '<path d="M9 6h11M9 12h11M9 18h11M4.500 6h.01M4.500 12h.01M4.500 18h.01"/>',
    ];

    /** The side column being printed, or ''. */
    private static string $area = '';

    /** Sections printed so far in it. */
    private static int $count = 0;

    /** @var array<string, int> Widgets of this column that share a section => which run of them. */
    private static array $sites = [];

    /** The run whose section is open, or 0. */
    private static int $run = 0;

    public static function register(): void
    {
        add_action('dynamic_sidebar_before', [self::class, 'enter'], 10, 1);
        add_action('dynamic_sidebar_after', [self::class, 'leave'], 10, 0);
        // WordPress asks for a widget's wrapper, then announces the widget.
        add_filter('dynamic_sidebar_params', [self::class, 'wrapper'], 10, 1);
        add_action('dynamic_sidebar', [self::class, 'widget'], 10, 1);
        // After WordPress renders the widget's blocks and shortcodes.
        add_filter('widget_block_content', [self::class, 'content'], 30, 1);
        add_filter('widget_title', [self::class, 'title'], 30, 3);
    }

    /** @param int|string $index The sidebar id dynamic_sidebar() was called with. */
    public static function enter($index = ''): void
    {
        self::$area = in_array($index, SidebarImages::SIDE_AREAS, true) && ! is_admin() ? (string) $index : '';
        self::$count = 0;
        self::$run = 0;
        self::$sites = '' === self::$area ? [] : self::runs(
            (array) (wp_get_sidebars_widgets()[self::$area] ?? []),
            (array) get_option('widget_media_image', []),
            (string) wp_parse_url(home_url(), PHP_URL_HOST)
        );
    }

    public static function leave(): void
    {
        self::closeSites();
        self::$area = '';
        self::$sites = [];
    }

    /**
     * Image widgets that stand next to each other, have a title and link to
     * another site: widget id => run number.
     *
     * @param array<int, string> $ids The column's widget ids, in order.
     * @param array<int, mixed> $images The image widgets' settings, by number.
     * @param string $home This site's host.
     * @return array<string, int>
     */
    public static function runs(array $ids, array $images, string $home): array
    {
        $runs = [];
        $number = 0;
        $current = [];
        foreach ([...array_values($ids), ''] as $id) {
            $image = str_starts_with((string) $id, 'media_image-') ? ($images[(int) substr($id, 12)] ?? []) : [];
            $host = (string) wp_parse_url((string) ($image['link_url'] ?? ''), PHP_URL_HOST);
            if ('' !== trim((string) ($image['title'] ?? '')) && '' !== $host && $host !== $home) {
                $current[] = $id;
                continue;
            }
            if (count($current) > 1) {
                $runs += array_fill_keys($current, ++$number);
            }
            $current = [];
        }
        return $runs;
    }

    /**
     * A shared section's widgets are rows in it, not cards of their own.
     *
     * @param mixed $params
     * @return mixed
     */
    public static function wrapper($params)
    {
        if ('' !== self::$area && isset(self::$sites[$params[0]['widget_id'] ?? ''])) {
            $params[0]['before_widget'] = '<div class="alps-side__site">';
            $params[0]['after_widget'] = '</div>';
            $params[0]['before_title'] = '<span class="alps-side__site-name">';
            $params[0]['after_title'] = '</span>';
        }
        return $params;
    }

    /**
     * Opens and closes the shared section around its widgets. Printed here,
     * not in the wrappers, so a widget that prints nothing cannot leave it open.
     *
     * @param mixed $widget
     */
    public static function widget($widget): void
    {
        $run = '' === self::$area ? 0 : (self::$sites[$widget['id'] ?? ''] ?? 0);
        if ($run === self::$run) {
            return;
        }
        self::closeSites();
        if ($run) {
            self::$run = $run;
            $title = (string) apply_filters('adventistai_side_sites_title', 'Mūsų svetainės', self::$area);
            $html = '<section class="c-widget c-widget_sites u-background-color--gray--light can-be--dark-dark">'
                . '<details class="alps-side" open><summary class="alps-side__head">' . self::icon($title)
                . '<h2 class="alps-side__title">' . esc_html($title) . '</h2></summary><div class="alps-side__sites">';
            echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- icon() returns one of the SVGs in PATHS; the title is escaped.
        }
    }

    private static function closeSites(): void
    {
        if (self::$run) {
            echo '</div></details></section>';
            self::$run = 0;
        }
    }

    /**
     * @param mixed $html A block widget's rendered content.
     * @return mixed
     */
    public static function content($html)
    {
        if ('' === self::$area || ! is_string($html)) {
            return $html;
        }

        // One heading, then one list, with or without a plain group around them:
        // a group or heading with an id, a style or a class of its own stays as it is.
        if (
            preg_match('~^\s*(?:<div(?:\s+class="(?:(?:wp-block-group(?:-is-layout-[\w-]+|__inner-container)?|wp-widget-group__inner-blocks|wp-container-[\w-]+|is-layout-[\w-]+)(?=[\s"])\s*)*")?>\s*)?<h[2-4](?![^>]*\sid=)[^>]*>(.*?)</h[2-4]>\s*(<ul\b.*</ul>)\s*(?:</div>\s*)?$~is', $html, $m)
            && ! preg_match('~<h[1-6]\b|</ul>\s*<(?!/)~i', $m[2])
        ) {
            $title = self::plain($m[1]);
            // A linked heading keeps its link: the title of a folding section is its button.
            if ('' === $title || false !== stripos($m[1], '<a')) {
                return $html;
            }
            $open = ++self::$count <= self::OPEN ? ' open' : '';
            return '<details class="alps-side"' . $open . '><summary class="alps-side__head">' . self::icon($title)
                . '<h2 class="alps-side__title">' . esc_html($title) . '</h2></summary>' . $m[2] . '</details>';
        }

        // A link to the widget's page above its content (the calendar), used as
        // its title; not a link that starts a line of text.
        if (preg_match('~^\s*(<a\b[^>]*\shref=[^>]*>)([^<]+)</a>(?=\s*<(?:div|section|ul|figure)\b)~i', $html, $m)) {
            $title = self::plain($m[2]);
            return '<div class="alps-side__head">' . self::icon($title) . '<h2 class="alps-side__title">'
                . preg_replace('~\sstyle=("[^"]*"|\'[^\']*\')~i', '', $m[1]) . esc_html($title) . '</a></h2></div>' . substr($html, strlen($m[0]));
        }

        return $html;
    }

    /**
     * Image widgets print their title as it is given, so the icon goes in it.
     * The search has no title; it gets one for the strip of icons, hidden in
     * the full column (side-sections.css).
     *
     * @param mixed $title
     * @param mixed $instance
     * @param mixed $idBase
     * @return mixed
     */
    public static function title($title, $instance = [], $idBase = '')
    {
        if ('' === self::$area || ! is_string($title)) {
            return $title;
        }
        if ('search' === $idBase && '' === trim($title)) {
            $title = 'Paieška';
        } elseif ('media_image' !== $idBase || '' === trim($title) || self::$run) {
            return $title;
        }
        return self::icon(self::plain($title)) . $title;
    }

    /** The icon for a title, as inline SVG hidden from screen readers. */
    public static function icon(string $title): string
    {
        $name = 'list';
        $lower = mb_strtolower($title, 'UTF-8');
        foreach (self::ICONS as $part => $icon) {
            if (false !== mb_strpos($lower, $part, 0, 'UTF-8')) {
                $name = $icon;
                break;
            }
        }
        $name = (string) apply_filters('adventistai_side_section_icon', $name, $title);
        return '<svg class="alps-side__icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">'
            . (self::PATHS[$name] ?? self::PATHS['list']) . '</svg>';
    }

    private static function plain(string $html): string
    {
        $text = html_entity_decode(wp_strip_all_tags(str_ireplace(['<br>', '<br/>', '<br />'], ' ', $html)), ENT_QUOTES, 'UTF-8');
        return trim((string) preg_replace('/\s+/u', ' ', $text));
    }
}
