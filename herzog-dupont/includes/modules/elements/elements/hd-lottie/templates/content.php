<?php

/* Herzog Dupont for YOOtheme Pro Copyright (C) 2019-2026 Thomas Weidlich GNU GPL v3 */

// No direct access to this file
defined('ABSPATH') or die();

// The animation needs scripts, so the plain content only keeps the link.
if ($props['link']) : ?>
<p><a href="<?php echo htmlspecialchars((string) $props['link'], ENT_QUOTES) ?>"><?php echo $this->trans('Read more') ?></a></p>
<?php endif ?>
