<?php

/* Herzog Dupont for YOOtheme Pro Copyright (C) 2016-2026 YOOtheme GmbH, 2019-2026 Thomas Weidlich GNU GPL v3 */

// No direct access to this file
defined('ABSPATH') or die();

if ($props['image_back']) {
    $src = $props['image_back'];
    $focal = $props['image_back_focal_point'];
    $media_back = include "{$__dir}/template-image_back.php";
} elseif ($props['icon_back']) {
    $media_back = include "{$__dir}/template-icon_back.php";
} else {
    return;
}

// Media
$media_back->attr([

    'class' => [
        'el-image-back',
    ],

]);

$transition_back = '';
$decoration_back = '';
if ($props['image_back']) {

    $media_back->attr([

        'class' => [
            'uk-transition-{image_back_transition} uk-transition-opaque {@link_back}' => $props['image_back_link'] || $props['panel_back_link'],
            'uk-inverse-{image_back_text_color}',
        ],

    ]);

    // Transition
    if ($props['image_back_transition']) {

        $transition_back = $this->el('div', [
            'class' => [
                'uk-inline-clip',
                // Fill the cover container, otherwise the image only covers its own size
                'uk-position-cover' => $media_back->attrs['uk-cover'],
            ],
        ]);

    }

    ($transition_back ?: $media_back)->attr('class', [
        'uk-border-{image_back_border}' => !$props['panel_back_style'] || ($props['panel_back_style'] && (!$props['panel_back_image_no_padding'] || $props['image_back_align'] == 'between')),
        'uk-box-shadow-{image_back_box_shadow} {@!panel_back_style}',
        'uk-box-shadow-hover-{image_back_hover_box_shadow} {@!panel_back_style} {@link_back}' => $props['image_back_link'] || $props['panel_back_link'],
    ]);

    // Decoration
    if ($props['image_back_box_decoration']) {

        $decoration_back = $this->el('div', [

            'class' => [
                'uk-box-shadow-bottom {@image_back_box_decoration: shadow}',
                'tm-mask-default {@image_back_box_decoration: mask}',
                'tm-box-decoration-{image_back_box_decoration: default|primary|secondary}',
                'tm-box-decoration-inverse {@image_back_box_decoration_inverse} {@image_back_box_decoration: default|primary|secondary}',

                'uk-inline',
            ],

        ]);

    }

}

($decoration_back ?: $transition_back ?: $media_back)->attr('class', [
    'uk-transition-toggle {@image_back_link} {@image_back_transition}',
    'uk-margin[-{image_back_margin}]-top {@!image_back_margin: remove}' => $props['image_back_align'] == 'between' || ($props['image_back_align'] == 'bottom' && !($props['panel_back_style'] && $props['panel_back_image_no_padding'])),
]);

?>

<?php if ($decoration_back) : ?>
<?php echo $decoration_back($props) ?>
<?php endif ?>

    <?php if ($transition_back) : ?>
    <?php echo $transition_back($props) ?>
    <?php endif ?>

        <?php echo $media_back($props, '') ?>

    <?php if ($transition_back) : ?>
    <?php echo $transition_back->end() ?>
    <?php endif ?>

    <?php if ($media_back->attrs['uk-cover'] ?? false) : ?>
    <?php echo $media_back($props, ['class' => ['uk-invisible'], 'uk-cover' => false]) ?>
    <?php endif ?>

<?php if ($decoration_back) : ?>
<?php echo $decoration_back->end() ?>
<?php endif ?>
