<?php

/* Herzog Dupont for YOOtheme Pro Copyright (C) 2026 Thomas Weidlich GNU GPL v3 */

// No direct access to this file
defined('ABSPATH') or die();

// The same HTML elements as in the render template
$modal_header_title_element = in_array($props['modal_header_title_element'], ['h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'div'], true) ? $props['modal_header_title_element'] : 'h2';

if ($props['modal_type'] === 'media') : ?>

    <?php if ($props['modal_media']) : ?>
    <p><a href="<?php echo $props['modal_media'] ?>"><?php echo $props['modal_media_alt'] ?: $props['modal_media'] ?></a></p>
    <?php endif ?>

<?php elseif ($props['modal_header_title'] != '' || ($props['modal_type'] !== 'selector' && $props['content'] != '')) : ?>
<div>

    <?php if ($props['modal_header_title'] != '') : ?>
    <<?php echo $modal_header_title_element ?>><?php echo $props['modal_header_title'] ?></<?php echo $modal_header_title_element ?>>
    <?php endif ?>

    <?php if ($props['modal_type'] !== 'selector' && $props['content'] != '') : ?>
    <div><?php echo $props['content'] ?></div>
    <?php endif ?>

</div>
<?php endif ?>
