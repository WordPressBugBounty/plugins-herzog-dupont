<?php

/* Herzog Dupont for YOOtheme Pro Copyright (C) 2026 Thomas Weidlich GNU GPL v3 */

// No direct access to this file
defined('ABSPATH') or die();

$show_bar = (bool) $props['show_bar'];
$show_reading_time = (bool) $props['show_reading_time'];
$show_word_count = (bool) $props['show_word_count'];

$article_selector = trim((string) $props['article_selector']);

if ($article_selector === '') {
    $article_selector = '#tm-main';
}

$reading_time_mode = $props['reading_time_mode'] === 'custom' ? 'custom' : 'auto';
$reading_velocity = max(1, (int) $props['reading_velocity'] ?: 250);

// The words are counted on the server if the content field is filled, usually by mapping
// the article content. Without content, the word count stays null and the script counts
// the words of the article selector.
$content = (string) $props['content'];
$word_count = null;

if ($content !== '') {

    // The content of these tags is not text the visitor reads.
    $content = preg_replace('/<(script|style|template|noscript)\b[^>]*>.*?<\/\1>/is', ' ', $content) ?? '';

    // The space keeps the words of neighbouring tags apart. Entities are decoded, so that
    // a non-breaking space is not counted as the word "nbsp".
    $content = html_entity_decode(strip_tags(str_replace('<', ' <', $content)), ENT_QUOTES | ENT_HTML5, 'UTF-8');

    // Letters and digits form a word. An apostrophe or a hyphen inside a word doesn't
    // split it.
    $word_count = (int) preg_match_all('/[\p{L}\p{N}]+(?:[\'’-][\p{L}\p{N}]+)*/u', $content);

}

// The reading time in minutes is rounded up and at least one minute.
$reading_time = null;

if ($reading_time_mode === 'custom') {
    $reading_time = max(1, (int) ceil((float) $props['reading_time']));
} elseif ($word_count !== null) {
    $reading_time = max(1, (int) ceil($word_count / $reading_velocity));
}

$reading_time_singular = $this->trans((string) $props['reading_time_singular']);
$reading_time_plural = $this->trans((string) $props['reading_time_plural']);
$reading_time_icon_aria_label = $this->trans(trim((string) $props['reading_time_icon_aria_label']));
$word_count_singular = $this->trans((string) $props['word_count_singular']);
$word_count_plural = $this->trans((string) $props['word_count_plural']);
$separator = (string) $props['separator'];

// Returns the singular or plural text with the number in place of %s.
$text = static function (int $number, string $singular, string $plural): string {
    return htmlspecialchars(str_replace('%s', (string) $number, $number === 1 ? $singular : $plural), ENT_QUOTES, 'UTF-8');
};

$bar_position = $props['bar_position'] === 'bottom' ? 'bottom' : 'header';
$bar_offset = (float) $props['bar_offset'];
$bar_height = max(1.0, (float) ($props['bar_height'] ?: 3));

// The colors are printed into a style attribute. Only characters that a CSS color needs
// are kept, so a value cannot end the declaration.
$bar_color = preg_replace('/[^#\w\s(),.%\/+-]/', '', (string) $props['bar_color']) ?? '';
$bar_track_color = preg_replace('/[^#\w\s(),.%\/+-]/', '', (string) $props['bar_track_color']) ?? '';

$bar_style = [
    "--hd-reading-progress-bar-height: {$bar_height}px;",
    "--hd-reading-progress-bar-offset: {$bar_offset}px;",
];

if ($bar_track_color !== '') {
    $bar_style[] = "--hd-reading-progress-bar-track-color: {$bar_track_color};";
}

$el = $this->el('div', [

    'class' => [
        'hd-reading-progress',
        'uk-text-{text_style}',
        'uk-text-{text_color}',
    ],

    'data-article-selector' => $article_selector,

]);

// UIkit has no book icon and its clock is too large for a line of text, so the template
// brings its own icons. They scale with the text and are drawn above the middle of their
// box, which makes them level with the digits.
$reading_time_icons = [
    'clock' => '<circle fill="none" stroke="#000" cx="9.5" cy="8.5" r="7" /><path fill="none" stroke="#000" d="M9.5,4V8.5L12.5,11.5" />',
    'book' => '<path fill="none" stroke="#000" d="M9.5,4L1.5,2V13L9.5,15L17.5,13V2ZM9.5,4V15" />',
];

$reading_time_icon = $reading_time_icons[(string) $props['reading_time_icon']] ?? '';

// Screen readers only announce the icon if it has a label.
$reading_time_icon_el = $this->el('span', [

    'class' => [
        'el-icon',
        'uk-icon',
        'uk-margin-xsmall-right',
    ],

    'role' => $reading_time_icon_aria_label !== '' ? 'img' : false,
    'aria-label' => $reading_time_icon_aria_label !== '' ? $reading_time_icon_aria_label : false,

]);

// Without a reading time from the server, the script calculates it from the word count
// of the article selector.
$reading_time_el = $this->el('span', [

    'class' => [
        'el-reading-time',
    ],

    'data-reading-velocity' => $reading_time === null ? (string) $reading_velocity : false,
    'data-reading-time-singular' => $reading_time === null ? $reading_time_singular : false,
    'data-reading-time-plural' => $reading_time === null ? $reading_time_plural : false,

]);

// The script formats the word count for the language of the page, so it gets the number
// and the texts even if the words are counted on the server.
$word_count_el = $this->el('span', [

    'class' => [
        'el-word-count',
    ],

    'data-word-count' => $word_count !== null ? (string) $word_count : false,
    'data-word-count-singular' => $word_count_singular,
    'data-word-count-plural' => $word_count_plural,

]);

// The bar is hidden until the script has moved it to the end of the page and shows it.
$bar = $this->el('div', [

    'class' => [
        'hd-reading-progress-bar',
        "hd-reading-progress-bar-{$bar_position}",
    ],

    'data-bar-position' => $bar_position,
    'data-bar-offset' => (string) $bar_offset,

    'style' => implode(' ', $bar_style),

    // The bar is decorative
    'aria-hidden' => 'true',

    'hidden' => true,

]);

$bar_value = $this->el('div', [

    'class' => [
        'hd-reading-progress-bar-value',
        // Without a color of its own, the bar has the primary color of the style
        'uk-background-primary' => $bar_color === '',
    ],

    'style' => $bar_color !== '' ? "background-color: {$bar_color};" : false,

]);

?>

<?php echo $el($props, $attrs) ?>

    <?php if ($show_reading_time && $reading_time_icon !== '') : ?>
    <?php echo $reading_time_icon_el($props) ?><svg width="1.25em" height="1.25em" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><?php echo $reading_time_icon ?></svg><?php echo $reading_time_icon_el->end() ?>
    <?php endif ?>

    <?php if ($show_reading_time) : ?>
    <?php echo $reading_time_el($props) ?><?php echo $reading_time !== null ? $text($reading_time, $reading_time_singular, $reading_time_plural) : '' ?><?php echo $reading_time_el->end() ?>
    <?php endif ?>

    <?php if ($show_reading_time && $show_word_count && $separator !== '') : ?>
    <span class="el-separator"><?php echo htmlspecialchars($separator, ENT_QUOTES, 'UTF-8') ?></span>
    <?php endif ?>

    <?php if ($show_word_count) : ?>
    <?php echo $word_count_el($props) ?><?php echo $word_count !== null ? $text($word_count, $word_count_singular, $word_count_plural) : '' ?><?php echo $word_count_el->end() ?>
    <?php endif ?>

    <?php if ($show_bar) : ?>
    <?php echo $bar($props) ?>
        <?php echo $bar_value($props) ?><?php echo $bar_value->end() ?>
    <?php echo $bar->end() ?>
    <?php endif ?>

<?php echo $el->end() ?>
