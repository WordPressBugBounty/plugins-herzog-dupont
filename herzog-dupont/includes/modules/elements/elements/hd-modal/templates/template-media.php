<?php

/* Herzog Dupont for YOOtheme Pro Copyright (C) 2026 Thomas Weidlich GNU GPL v3 */

// No direct access to this file
defined('ABSPATH') or die();

$src = (string) $props['modal_media'];

if ($this->isImage($src)) {

    $media = $this->el('image', [

        'src' => $src,
        'alt' => $props['modal_media_alt'],
        'width' => $props['modal_media_width'],
        'height' => $props['modal_media_height'],
        'loading' => 'lazy',
        'thumbnail' => true,

    ]);

} elseif ($this->isVideo($src)) {

    $media = $this->el('video', [

        'src' => $src,
        'width' => $props['modal_media_width'],
        'height' => $props['modal_media_height'],
        'controls' => true,
        'playsinline' => true,
        'preload' => 'none',

        // Stops the video when the modal closes
        'uk-video' => true,

    ]);

} else {

    $iframe = $this->iframeVideo($src, [], false);

    // A YouTube or Vimeo link becomes its player, any other link opens the linked page.
    $media = $this->el('iframe', [

        'src' => $iframe ?: $src,

        // An iframe has no proportions of its own.
        'width' => $props['modal_media_width'] ?: 1920,
        'height' => $props['modal_media_height'] ?: 1080,
        'allow' => 'autoplay',
        'allowfullscreen' => true,
        'loading' => 'lazy',
        'uk-responsive' => true,
        'uk-video' => (bool) $iframe,

    ]);

}

?>

<?php echo $media($props, '') ?>
