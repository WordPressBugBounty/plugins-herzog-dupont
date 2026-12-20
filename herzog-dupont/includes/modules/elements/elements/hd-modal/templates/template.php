<?php

/* Herzog Dupont for YOOtheme Pro Copyright (C) 2026 Thomas Weidlich GNU GPL v3 */

// No direct access to this file
defined('ABSPATH') or die();

$modal_type = in_array($props['modal_type'], ['media', 'selector'], true) ? $props['modal_type'] : 'content';
$modal_width = in_array($props['modal_width'], ['container', 'full'], true) ? $props['modal_width'] : '';
$modal_trigger = in_array($props['modal_trigger'], ['pageload', 'inview', 'exit_intent', 'custom'], true) ? $props['modal_trigger'] : 'button';

// The ID links the button and other links to the modal. Without an ID of its own, the
// modal gets one from its position on the page.
$modal_id = preg_replace('/[^\w:.-]/', '', (string) $props['modal_id']);

if ($modal_id === '') {
    $modal_id = "hd-modal-{$layout_prefix}{$this->uid()}";
}

// The selector is printed into a style block. Characters that could end the rule or the
// block are removed.
$modal_selector = $modal_type === 'selector' ? trim(preg_replace('/[<{}]/', '', (string) $props['modal_selector'])) : '';

// The customizer always shows the button, so that every modal can be opened in the
// preview, and never opens a modal by itself.
$customizer = (bool) $props['customizer'];
$show_button = $modal_trigger === 'button' || $customizer;
$automatic = !$customizer && in_array($modal_trigger, ['pageload', 'inview', 'exit_intent'], true);
$modal_show_once = $automatic && $props['modal_show_once'];

$modal_trigger_delay = $automatic && $modal_trigger === 'pageload' ? max(0.0, (float) $props['modal_trigger_delay']) : 0.0;

$modal_cookie_name = preg_replace('/[^\w-]/', '', (string) $props['modal_cookie_name']);

if ($modal_cookie_name === '') {
    $modal_cookie_name = preg_replace('/[^\w-]/', '', $modal_id);
}

$modal_cookie_expires = max(0.0, (float) $props['modal_cookie_expires']);

$has_title = $modal_type !== 'media' && (string) $props['modal_header_title'] !== '';
$has_header = $has_title && $props['modal_header'];
$has_buttons = $modal_type !== 'media' && ($props['modal_show_cancel_button'] || $props['modal_action_link']);

// UIkit separates its options with semicolons, so they are removed from the selector.
$modal_component_container_selector = trim(str_replace(';', '', (string) $props['modal_component_container_selector']));

// Component options that differ from the UIkit defaults. In the customizer the modal
// stays where it is, because the preview only updates elements inside the layout.
$options = array_filter([
    $props['modal_esc_close'] ? '' : 'esc-close: false',
    $props['modal_bg_close'] ? '' : 'bg-close: false',
    $props['modal_stack'] ? 'stack: true' : '',
    $props['modal_component_container'] && !$customizer
        ? ($modal_component_container_selector !== '' ? "container: {$modal_component_container_selector}" : '')
        : 'container: false',
]);

$el = $this->el('div', [

    'class' => [
        'hd-modal',
        // Without a button the element has no height and should not take up space.
        'uk-margin-remove-vertical' => !$show_button,
    ],

]);

// Button
$button = $this->el('a', [

    'class' => [
        'el-link',
        'uk-{modal_button_style: link-\w+}',
        'uk-button uk-button-{!modal_button_style: |link-\w+} [uk-button-{modal_button_size}]',
        'uk-width-1-1 {@modal_button_fullwidth}',
    ],

    'href' => "#{$modal_id}",
    'uk-toggle' => true,

]);

// Modal
$modal = $this->el('div', [

    'id' => $modal_id,

    'class' => [
        'uk-modal',
        'uk-modal-container' => $modal_width === 'container',
        'uk-modal-full' => $modal_width === 'full',
    ],

    'uk-modal' => $options ? implode('; ', $options) : true,

    'data-hd-modal' => true,
    'data-customizer' => $customizer,
    'data-selector' => $modal_selector,
    'data-trigger' => $automatic ? $modal_trigger : false,
    'data-trigger-delay' => $modal_trigger_delay > 0 ? (string) $modal_trigger_delay : false,
    'data-trigger-selector' => $modal_trigger === 'custom' ? trim((string) $props['modal_trigger_selector']) : false,
    'data-show-once' => (bool) $modal_show_once,
    'data-cookie-name' => $modal_show_once ? $modal_cookie_name : false,
    'data-cookie-expires' => $modal_show_once && $modal_cookie_expires > 0 ? (string) $modal_cookie_expires : false,

]);

$dialog = $this->el('div', [

    'class' => [
        'uk-modal-dialog',
        'uk-margin-auto-vertical' => $props['modal_center'] && $modal_width !== 'full',
        'uk-height-viewport' => $modal_width === 'full',
        'uk-width-auto' => $modal_type === 'media' && $modal_width === '',
    ],

]);

$close = $this->el('button', [

    'class' => [
        'uk-modal-close-full' => $modal_width === 'full',
        'uk-modal-close-outside' => $modal_width !== 'full' && $props['modal_close_outside'],
        'uk-modal-close-default' => $modal_width !== 'full' && !$props['modal_close_outside'],
        'uk-close-large {@modal_close_large}',
    ],

    'type' => 'button',
    'uk-close' => true,

]);

// Header
$header = $this->el('div', [

    'class' => [
        'uk-modal-header',
    ],

]);

$title = $this->el(in_array($props['modal_header_title_element'], ['h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'div'], true) ? $props['modal_header_title_element'] : 'h2', [

    'class' => [
        'uk-modal-title',
    ],

]);

// Body
$body = $this->el('div', [

    'class' => [
        'uk-modal-body',
        'uk-padding-remove {@modal_padding_remove}',
    ],

    'uk-overflow-auto' => (bool) $props['modal_overflow'],

]);

// Footer
$footer = $this->el('div', [

    'class' => [
        'uk-text-right',
        'uk-modal-footer {@modal_footer}',
        'uk-margin {@!modal_footer}',
    ],

]);

$cancel = $this->el('button', [

    'class' => [
        'uk-button uk-button-default uk-modal-close',
    ],

    'type' => 'button',

]);

$action = $this->el('a', [

    'class' => [
        'uk-button uk-button-primary',
    ],

    'href' => $props['modal_action_link'],
    'target' => $props['modal_action_link_target'] ? '_blank' : false,
    'rel' => $props['modal_action_link_target'] ? 'noopener' : false,
    'uk-toggle' => $props['modal_action_link_group'] && str_starts_with((string) $props['modal_action_link'], '#'),

]);

$buttons = $has_buttons ? $footer($props) : '';

if ($has_buttons && $props['modal_show_cancel_button']) {
    $buttons .= $cancel($props, (string) $props['modal_cancel_text'] !== '' ? $props['modal_cancel_text'] : 'Cancel');
}

if ($has_buttons && $props['modal_action_link']) {
    $buttons .= ' ' . $action($props, (string) $props['modal_action_link_text'] !== '' ? $props['modal_action_link_text'] : $props['modal_action_link']);
}

if ($has_buttons) {
    $buttons .= $footer->end();
}

?>

<?php echo $el($props, $attrs) ?>

    <?php if ($show_button) : ?>
    <?php echo $button($props, (string) $props['modal_button_label'] !== '' ? $props['modal_button_label'] : 'Open') ?>
    <?php endif ?>

    <?php if ($modal_selector !== '' && !$customizer) : ?>
    <?php // YOOtheme Pro adds the nonce of a Content Security Policy to it in Joomla ?>
    <?php echo $this->el('style')([], ":is({$modal_selector}):not(.uk-modal *) { display: none !important; }") ?>
    <?php endif ?>

    <?php echo $modal($props) ?>
        <?php echo $dialog($props) ?>

            <?php if ($props['modal_show_default_close']) : ?>
            <?php echo $close($props, '') ?>
            <?php endif ?>

            <?php if ($modal_type === 'media') : ?>
            <?php echo $this->render("{$__dir}/template-media", compact('props')) ?>
            <?php else : ?>

                <?php if ($has_header) : ?>
                <?php echo $header($props) ?>
                    <?php echo $title($props, $props['modal_header_title']) ?>
                <?php echo $header->end() ?>
                <?php endif ?>

                <?php echo $body($props) ?>

                    <?php if ($has_title && !$has_header) : ?>
                    <?php echo $title($props, $props['modal_header_title']) ?>
                    <?php endif ?>

                    <?php if ($modal_type === 'selector') : ?>
                    <div class="hd-modal-selector"></div>
                    <?php else : ?>
                    <?php echo $props['content'] ?>
                    <?php endif ?>

                    <?php if (!$props['modal_footer']) : ?>
                    <?php echo $buttons ?>
                    <?php endif ?>

                <?php echo $body->end() ?>

                <?php if ($props['modal_footer']) : ?>
                <?php echo $buttons ?>
                <?php endif ?>

            <?php endif ?>

        <?php echo $dialog->end() ?>
    <?php echo $modal->end() ?>

<?php echo $el->end() ?>
