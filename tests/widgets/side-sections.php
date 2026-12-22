<?php
/**
 * App\SideSections: side column widgets become titled, folding cards.
 * Run: php tests/widgets/side-sections.php
 */
function add_action() {}
function add_filter() {}
function is_admin() { return false; }
function apply_filters($hook, $value) { return $value; }
function esc_html($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8', false); }
function wp_strip_all_tags($s) { return trim(strip_tags($s)); }
function wp_parse_url($url, $part) { return parse_url($url, $part); }
function home_url() { return 'https://adventistai.lt'; }
function get_option($name, $default) {
    $site = fn($title, $url) => ['title' => $title, 'link_url' => $url];
    return 'widget_media_image' !== $name ? $default : [
        5 => $site('Tavo Šeima', 'https://tavoseimai.lt/'), 10 => $site('Mokykla', 'http://dievozodis.lt/'), 4 => $site('Vilties Šaltinis', 'https://malonetau.lt/x/'),
        7 => $site('Parama', 'https://adventistai.lt/parama/'), 8 => $site('', 'https://sveikas.info/'), 9 => $site('Be nuorodos', ''), '_multiwidget' => 1,
    ];
}
function wp_get_sidebars_widgets() { return ['sidebar-page' => ['search-4', 'media_image-7', 'block-14', 'media_image-5', 'media_image-10', 'media_image-4', 'block-41'], 'footer-region' => ['media_image-1', 'media_image-2']]; }
require __DIR__ . '/../../app/SidebarImages.php';
require __DIR__ . '/../../app/SideSections.php';

use App\SideSections;

$failed = 0;
$check = function (bool $ok, string $label) use (&$failed): void {
    echo ($ok ? 'PASS ' : 'FAIL ') . $label . "\n";
    $failed += $ok ? 0 : 1;
};
$list = '<ul class="wp-block-list"><li><a href="/a" target="_blank" rel="noopener">A</a></li></ul>';
$widget = fn($title) => "\n<div class=\"wp-block-group\">\n<h2 class=\"wp-block-heading\">$title<br><br></h2>\n$list\n</div>\n";

$check(SideSections::content($widget('Media')) === $widget('Media'), 'outside a sidebar nothing changes');
SideSections::enter('footer-region');
$check(SideSections::content($widget('Media')) === $widget('Media'), 'the footer keeps its widgets');
SideSections::enter('sidebar-page');
$out = array_map(fn($t) => SideSections::content($widget($t)), ['Media', 'Straipsniai', 'Nuorodos', 'Knygos']);
$check(str_starts_with($out[0], '<details class="alps-side" open><summary') && str_contains($out[0], '>Media</h2></summary>' . $list . '</details>'), 'heading and list fold; links and the title stay');
$check(array_map(fn($h) => str_contains($h, ' open>'), $out) === [true, true, true, false], 'the first three start open');
SideSections::enter('sidebar-posts');
$check(str_contains(SideSections::content($widget('Knygos')), ' open>'), 'each column counts anew');
$nested = "<h2>A</h2><ul><li>x<ul><li>y</li></ul></li></ul>";
$check(str_contains(SideSections::content($nested), '<ul><li>y</li></ul></li></ul></details>'), 'nested lists are kept');
foreach (['two sections' => "<h2>A</h2>$list<h2>B</h2>$list", 'text after the list' => "<h2>A</h2>$list<p>t</p>", 'an empty title' => "<h2><br></h2>$list", 'plain text' => '<p>t</p>'] as $label => $html) {
    $check(SideSections::content($html) === $html, "$label: unchanged");
}
$cal = SideSections::content('<a href="https://adventistai.lt/kalendorius/" style="font-size:24px">Kalendorius</a> <div id="mec">x</div>');
$check(str_contains($cal, '<h2 class="alps-side__title"><a href="https://adventistai.lt/kalendorius/">Kalendorius</a></h2></div> <div id="mec">x</div>'), 'a leading link becomes the title');
foreach (['id="resources" class="wp-block-group"', 'class="wp-block-group my-links"', 'class="wp-block-group is-style-shadow"', 'class="wp-block-group is-layout-flow is-style-shadow"', 'class="wp-block-group" style="color:red"'] as $attributes) {
    $own = "<div $attributes><h2>A</h2>$list</div>";
    $check(SideSections::content($own) === $own, "a group with $attributes: unchanged");
}
$check(SideSections::content('<h2 id="a">A</h2>' . $list) === '<h2 id="a">A</h2>' . $list, 'a heading with an anchor: unchanged');
$check(str_contains(SideSections::content('<div class="wp-block-group is-layout-flow wp-block-group-is-layout-flow"><h2>A</h2>' . $list . '</div>'), '<details'), 'the classes WordPress adds to a group do not stop it');
$check(str_contains(SideSections::content('<div class="wp-widget-group__inner-blocks"><h2 class="widget-title">A</h2>' . $list . '</div>'), '<details'), 'nor does the wrapper of a widget group');
$linked = '<h2><a href="/knygos/">Knygos</a></h2>' . $list;
$check(SideSections::content($linked) === $linked, 'a linked heading keeps its link');
$text = '<a href="/a">Skaitykite</a> apie tai <div>x</div>';
$check(SideSections::content($text) === $text, 'a link that starts a sentence is not a title');
$check(str_contains(SideSections::content('<a target="_blank" href="/a" style="x">K</a><div>x</div>'), '<a target="_blank" href="/a">K</a></h2>'), 'the title link keeps its target');
$check(!str_contains(SideSections::content('<h2>&lt;script&gt;x</h2>' . $list), '<script'), 'titles are escaped');
$check(str_ends_with(SideSections::title('Parama', [], 'media_image'), '</svg>Parama') && SideSections::title('Parama', [], 'text') === 'Parama' && SideSections::title('', [], 'media_image') === '', 'only titled image widgets get an icon');
$check(str_ends_with(SideSections::title('', [], 'search'), '</svg>Paieška'), 'the search gets a name for the strip of icons');

// Image widgets next to each other share one section, as dynamic_sidebar() runs them.
$print = function (string $area, array $silent = []): string {
    ob_start();
    SideSections::enter($area);
    foreach (wp_get_sidebars_widgets()[$area] as $id) {
        $args = SideSections::wrapper([['widget_id' => $id, 'before_widget' => '<section>', 'after_widget' => '</section>', 'before_title' => '<b>', 'after_title' => '</b>']])[0];
        SideSections::widget(['id' => $id]);
        if (!in_array($id, $silent, true)) {
            $base = substr($id, 0, strrpos($id, '-'));
            echo $args['before_widget'], $args['before_title'], SideSections::title('T', [], $base), $args['after_title'], $id, $args['after_widget'];
        }
    }
    SideSections::leave();
    return (string) ob_get_clean();
};
$page = $print('sidebar-page');
$check(1 === substr_count($page, 'c-widget_sites') && 1 === preg_match('~<div class="alps-side__sites">(<div class="alps-side__site"><span class="alps-side__site-name">T</span>media_image-(5|10|4)</div>){3}</div></details></section><section><b>T</b>block-41~', $page), 'three image widgets in a row: one section, no icons of their own');
$check(1 === preg_match('~<section><b><svg.*?</svg>T</b>media_image-7</section>~', $page), 'an image widget on its own keeps its card and icon');
$quiet = $print('sidebar-page', ['media_image-5', 'media_image-4']);
$check(substr_count($quiet, '<div') === substr_count($quiet, '</div>') && substr_count($quiet, '<section') === substr_count($quiet, '</section>'), 'widgets that print nothing leave the section closed properly');
$check(!str_contains($print('footer-region'), 'alps-side'), 'the footer\'s image widgets stay as they are');
$runs = fn(array $ids) => SideSections::runs($ids, get_option('widget_media_image', []), 'adventistai.lt');
$check(['media_image-5' => 1, 'media_image-4' => 1] === $runs(['media_image-5', 'media_image-4']), 'a run at the end of the column counts');
$check([] === $runs(['media_image-5', 'media_image-7', 'media_image-4', 'media_image-8', 'media_image-9', 'media_image-99']), 'our own page, no title, no link, no settings: cards of their own');
SideSections::enter('sidebar-page');
$check(SideSections::icon('ŠEIMA') === SideSections::icon('Tavo Šeima') && SideSections::icon('Kita') !== SideSections::icon('Knygos'), 'icons follow the title, any case; others get the list icon');
SideSections::leave();
$check(SideSections::title('Parama', [], 'media_image') === 'Parama', 'after the sidebar nothing changes');
echo $failed ? "$failed failed\n" : "All checks passed\n";
exit($failed ? 1 : 0);
