<?php

/* Herzog Dupont for YOOtheme Pro Copyright (C) 2016-2026 YOOtheme GmbH, 2019-2026 Thomas Weidlich GNU GPL v3 */

// No direct access to this file
defined('ABSPATH') or die();

// Override default settings
$element['panel_style'] = $props['panel_style'] ?: $element['panel_style'];
$element['timeline_icon_width'] = (int) $props['timeline_icon_width'] ?: (int) $element['timeline_icon_width'];

// Resets
if ($props['icon'] && !$props['image']) { $element['panel_image_no_padding'] = ''; }
if ($element['panel_style'] || !$props['image']) {
    $element['image_box_decoration'] = '';
    $element['image_transition_border'] = '';
}

// Override default settings
$element['image_text_color'] = $props['image_text_color'] ?: $element['image_text_color'];

// The meta text can move onto the line. An item with nothing else then shows only its marker and no empty panel.
if (
    $element['meta_align'] === 'timeline' &&
    $props['title'] == '' &&
    $props['content'] == '' &&
    !$props['image'] &&
    !$props['icon'] &&
    !($props['link'] && ($props['link_text'] || $element['link_text']))
) {
    echo $this->render("{$__dir}/template-timeline_icon", compact('props', 'element'));
    return;
}

// Image
$props['image'] = $this->render("{$__dir}/template-media", compact('props', 'element'));

// New logic shortcuts
$element['has_link'] = $props['link'] && $element['panel_link'];
$element['has_panel_image_no_padding'] = $props['image'] && (!$element['panel_style'] || $element['panel_image_no_padding']) && $element['image_align'] != 'between';
$element['has_no_padding'] = !$element['panel_style'] && (!$props['image'] || ($props['image'] && $element['image_align'] == 'between'));

// Timeline icon
$props['timeline_icon'] = $this->render("{$__dir}/template-timeline_icon", compact('props', 'element'));

// Panel/Card/Tile
$el = $this->el($props['item_element'] ?: 'div', [

    'class' => [
        'el-item',
        'uk-margin-auto uk-width-{item_maxwidth}',

        // Match link container height
        'uk-grid-item-match {@has_link}',
    ],

]);

// Link Container
$link_container = $element['has_link'] ? $this->el('a') : null;

($element['has_link'] ? $link_container : $el)->attr([

    'class' => [
        'uk-panel [uk-{panel_style: tile-.*}] {@panel_style: |tile-.*}',
        'uk-card uk-{panel_style: card-.*} [uk-card-{!panel_padding: |default}]',
        'uk-tile-hover {@panel_style: tile-.*} {@panel_link}' => $props['link'],
        'uk-card-hover {@!panel_style: |card-hover|tile-.*} {@panel_link}' => $props['link'],
        'uk-padding[-{!panel_padding: default}] {@panel_style: |tile-.*} {@panel_padding} {@!has_panel_image_no_padding} {@!has_no_padding}',
        'uk-card-body {@panel_style: card-.*} {@panel_padding} {@!has_panel_image_no_padding} {@!has_no_padding}',
        'uk-margin-remove-first-child' => !in_array($element['image_align'], ['left', 'right']) || !($element['panel_padding'] && $element['has_panel_image_no_padding']),
        'uk-flex uk-flex-column {@panel_style} {@has_panel_image_no_padding} {@image_align: left|right}', // Let images cover the card/tile height if they have different heights
        'uk-transition-toggle {@panel_link}' => $props['image'] && ($element['image_transition'] || $element['image_transition_border']),
    ],

]);

// Image align
$grid = $this->el('div', [

    'class' => [
        'uk-child-width-expand',
        $element['panel_style'] && $element['has_panel_image_no_padding']
            ? 'uk-flex-1 uk-grid-collapse uk-grid-match'
            : ($element['image_grid_column_gap'] == $element['image_grid_row_gap']
                ? 'uk-grid-{image_grid_column_gap}'
                : '[uk-grid-column-{image_grid_column_gap}] [uk-grid-row-{image_grid_row_gap}]'),
        'uk-flex-middle {@image_vertical_align}' => !($element['panel_style'] && $element['panel_image_no_padding']),
    ],

    'uk-grid' => true,
]);

$cell_image = $this->el('div', [

    'class' => [
        'uk-width-{image_grid_width}[@{image_grid_breakpoint}]',
        'uk-flex-last[@{image_grid_breakpoint}] {@image_align: right}',
    ],

]);

// Content
$content = $this->el('div', [

    'class' => [
        'uk-padding[-{!panel_padding: default}] {@panel_style: |tile-.*} {@panel_padding} {@has_panel_image_no_padding}',
        'uk-card-body {@panel_style: card-.*} {@panel_padding} {@has_panel_image_no_padding}',
        'uk-margin-remove-first-child {@panel_padding} {@has_panel_image_no_padding}',
        // 1 Column Content Width
        'uk-container uk-container-{panel_content_width}' => $props['image'] && $element['image_align'] == 'top' && !$element['panel_style'] && !$element['panel_padding'] && !$element['item_maxwidth'] && (!$element['align_default'] || $element['align_default'] == 'left' || $element['align_default'] == 'right') && (!$element['align_small'] || $element['align_small'] == 'left' || $element['align_small'] == 'right') && (!$element['align_medium'] || $element['align_medium'] == 'left' || $element['align_medium'] == 'right') && (!$element['align_large'] || $element['align_large'] == 'left' || $element['align_large'] == 'right') && (!$element['align_xlarge'] || $element['align_xlarge'] == 'left' || $element['align_xlarge'] == 'right'),
    ],

]);

$cell_content = $this->el('div', [

    'class' => [
        'uk-margin-remove-first-child' => !($element['panel_padding'] && $element['has_panel_image_no_padding']),
        'uk-flex uk-flex-middle {@image_vertical_align}' => $element['panel_style'] && $element['panel_image_no_padding'],
    ],

]);

// Item container. Its own side of the line wins over the alternation, its own text alignment over the element's and the alignment towards the line.
$container = $this->el('div', [

    'class' => [
        'hd-timeline-item-container',
        'hd-timeline-item-align-{align}',
        'uk-text-{text_align} {@text_align: justify}',
        'uk-text-{text_align}[@{text_align_breakpoint} [uk-text-{text_align_fallback}]] {@text_align: left|center|right}',
    ],

]);

// Link
$link = include "{$__dir}/template-link.php";

// Card media
if ($element['panel_style'] && $element['has_panel_image_no_padding']) {
    $props['image'] = $this->el('div', [

        'class' => [
            'uk-card-media-{image_align} {@panel_style: card-.*}',
            'uk-cover-container{@image_align: left|right}',
        ],

        'uk-toggle' => [
            'cls: uk-card-media-{image_align} uk-card-media-top; mode: media; media: @{image_grid_breakpoint} {@image_align: left|right} {@panel_style: card-.*}',
        ],

    ], $props['image'])->render($element);
}

?>

<?php echo $props['timeline_icon'] ?>

<?php echo $container($props) ?>

<?php echo $el($element, $attrs) ?>

    <?php if ($link_container) : ?>
    <?php echo $link_container($element) ?>
    <?php endif ?>

    <?php if ($props['image'] && in_array($element['image_align'], ['left', 'right'])) : ?>

        <?php echo $grid($element) ?>
            <?php echo $cell_image($element, $props['image']) ?>
            <?php echo $cell_content($element) ?>

                <?php if ($this->expr($content->attrs['class'], $element)) : ?>
                    <?php echo $content($element, $this->render("{$__dir}/template-content", compact('props', 'link'))) ?>
                <?php else : ?>
                    <?php echo $this->render("{$__dir}/template-content", compact('props', 'link')) ?>
                <?php endif ?>

            <?php echo $cell_content->end() ?>
        </div>

    <?php else : ?>

        <?php if ($element['image_align'] == 'top') : ?>
        <?php echo $props['image'] ?>
        <?php endif ?>

        <?php if ($this->expr($content->attrs['class'], $element)) : ?>
            <?php echo $content($element, $this->render("{$__dir}/template-content", compact('props', 'link'))) ?>
        <?php else : ?>
            <?php echo $this->render("{$__dir}/template-content", compact('props', 'link')) ?>
        <?php endif ?>

        <?php if ($element['image_align'] == 'bottom') : ?>
        <?php echo $props['image'] ?>
        <?php endif ?>

    <?php endif ?>

    <?php if ($link_container) : ?>
    <?php echo $link_container->end() ?>
    <?php endif ?>

<?php echo $el->end() ?>

<?php echo $container->end() ?>
