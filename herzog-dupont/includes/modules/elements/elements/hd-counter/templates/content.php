<?php

/* Herzog Dupont for YOOtheme Pro Copyright (C) 2019-2026 Thomas Weidlich GNU GPL v3 */

// No direct access to this file
defined('ABSPATH') or die();

// The counter can count to 0, so only an empty number field means that there is no number.
if ((string) $props['number'] !== '') : ?>
<div>
    <?php echo (string) $props['prefix'] !== '' ? $props['prefix'] . ($props['prefix_space_remove'] ? '' : ' ') : '' ?><?php echo $props['number'] ?><?php echo $props['unit'] ? ($props['unit_space_remove'] ? '' : ' ') . $props['unit'] : '' ?><?php echo $props['text'] ? ' ' . $props['text'] : '' ?>
</div>
<?php endif ?>
