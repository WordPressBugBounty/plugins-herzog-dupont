<?php

/* Herzog Dupont for YOOtheme Pro Copyright (C) 2016-2026 YOOtheme GmbH, 2019-2026 Thomas Weidlich GNU GPL v3 */

// No direct access to this file
defined('ABSPATH') or die();

if ($props['image']) {
    $src = $props['image'];
    $focal = $props['image_focal_point'];
    $media = include "{$__dir}/template-image.php";
} elseif ($props['icon']) {
    $media = include "{$__dir}/template-icon.php";
} else {
    return;
}

// Media
$media->attr([

    'class' => [
        'el-image',
    ],

]);

$decoration = '';
if ($props['image']) {

    $media->attr([

        'class' => [
            'uk-inverse-{image_text_color}',
            'uk-border-{image_border}' => !$props['panel_style'] || ($props['panel_style'] && (!$props['panel_image_no_padding'] || $props['image_align'] == 'between')),
            'uk-box-shadow-{image_box_shadow} {@!panel_style}',
        ],

    ]);

    // Decoration
    if ($props['image_box_decoration']) {

        $decoration = $this->el('div', [

            'class' => [
                'uk-box-shadow-bottom {@image_box_decoration: shadow}',
                'tm-mask-default {@image_box_decoration: mask}',
                'tm-box-decoration-{image_box_decoration: default|primary|secondary}',
                'tm-box-decoration-inverse {@image_box_decoration_inverse} {@image_box_decoration: default|primary|secondary}',

                'uk-inline',
            ],

        ]);

    }

}

($decoration ?: $media)->attr('class', [
    'uk-margin[-{image_margin}]-top {@!image_margin: remove}' => $props['image_align'] == 'between' || ($props['image_align'] == 'bottom' && !($props['panel_style'] && $props['panel_image_no_padding'])),
]);

?>

<?php if ($decoration) : ?>
<?php echo $decoration($props) ?>
<?php endif ?>

    <?php echo $media($props, '') ?>

    <?php if ($media->attrs['uk-cover'] ?? false) : ?>
    <?php echo $media($props, ['class' => ['uk-invisible'], 'uk-cover' => false]) ?>
    <?php endif ?>

<?php if ($decoration) : ?>
<?php echo $decoration->end() ?>
<?php endif ?>
