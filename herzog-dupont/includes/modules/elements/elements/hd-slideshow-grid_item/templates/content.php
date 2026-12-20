<?php

/* Herzog Dupont for YOOtheme Pro Copyright (C) 2016-2026 YOOtheme GmbH, 2021-2026 Thomas Weidlich GNU GPL v3 */

// No direct access to this file
defined('ABSPATH') or die();

?>

<?php foreach ([1, 2, 3] as $i) : ?>
<?php if ($props["image_$i"]) : ?>
<img src="<?php echo $props["image_$i"] ?>" alt="<?php echo $props["image_{$i}_alt"] ?>">
<?php endif ?>

<?php if ($props["video_$i"]) : ?>
<video src="<?php echo $props["video_$i"] ?>"></video>
<?php endif ?>
<?php endforeach ?>

<?php if ($props['title'] != '') : ?>
<<?php echo $element['title_element'] ?>><?php echo $props['title'] ?></<?php echo $element['title_element'] ?>>
<?php endif ?>

<?php if ($props['meta'] != '') : ?>
<p><?php echo $props['meta'] ?></p>
<?php endif ?>

<?php if ($props['content'] != '') : ?>
<div><?php echo $props['content'] ?></div>
<?php endif ?>

<?php if ($props['link']) : ?>
<p><a href="<?php echo $props['link'] ?>"><?php echo $props['link_text'] ?: $element['link_text'] ?></a></p>
<?php endif ?>
