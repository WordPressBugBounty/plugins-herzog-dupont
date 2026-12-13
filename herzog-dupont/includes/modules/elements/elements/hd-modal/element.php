<?php

/* Herzog Dupont for YOOtheme Pro Copyright (C) 2026 Thomas Weidlich GNU GPL v3 */

namespace YOOtheme;

// No direct access to this file
defined('ABSPATH') or die();

return [
    'name' => 'hd-modal',
    'title' => 'HD Modal',
    'group' => 'Herzog Dupont',
    'icon' => '${url:images/icon.svg}',
    'iconSmall' => '${url:images/iconSmall.svg}',
    'element' => true,
    'width' => 500,
    'defaults' => [
        'modal_type' => 'content',
        // Generated once per request, so every modal added in the same builder session starts
        // with this ID. It is saved with the element and no longer changes afterwards.
        'modal_id' => 'modal-' . bin2hex(random_bytes(4)),
        'modal_center' => true,
        'modal_esc_close' => true,
        'modal_bg_close' => true,
        'modal_component_container' => true,
        'modal_show_default_close' => true,
        'modal_header' => true,
        'modal_header_title_element' => 'h2',
        'modal_footer' => true,
        'modal_show_cancel_button' => true,
        'modal_cancel_text' => 'Cancel',
        'modal_trigger' => 'button',
        'modal_button_label' => 'Open',
        'modal_button_style' => 'default',
        'margin_top' => 'default',
        'margin_bottom' => 'default',
    ],
    'placeholder' => [
        'props' => [
            'modal_header_title' => 'Headline',
            'content' =>
                'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.',
            'modal_media' => '',
            'modal_selector' => '',
        ],
    ],
    'updates' => __DIR__ . '/updates.php',
    'templates' => [
        'render' => __DIR__ . '/templates/template.php',
        'content' => __DIR__ . '/templates/content.php',
    ],
    'transforms' => [
        'render' => function ($node, array $params) {
            // The prefix of the layout keeps the ids apart if layouts are cached separately. Only
            // characters that are safe in an id and in a style block are kept.
            $node->layout_prefix = empty($params['prefix']) ? '' : preg_replace('/[^\w-]/', '', "{$params['prefix']}-");

            /**
             * @var Metadata $metadata
             */
            $metadata = app(Metadata::class);

            // The script is shared by all modal elements.
            $script = Path::get('../../assets/js/hd-modal.js');

            $metadata->set('script:builder-hd-modal', ['src' => $script, 'defer' => true, 'version' => (string) filemtime($script)]);

            $node->props['customizer'] = (bool) app(Config::class)->get('app.isCustomizer');

            // Force reload, otherwise the modal might be orphaned in the DOM
            if ($node->props['customizer']) {
                $node->attrs['data-preview'] = 'reload';
            }

            // Don't render element if content fields are empty
            if ($node->props['modal_type'] === 'media') {
                return (string) $node->props['modal_media'] !== '';
            }

            if ($node->props['modal_type'] === 'selector') {
                return (string) $node->props['modal_selector'] !== '';
            }

            return (string) $node->props['content'] !== '' ||
                (string) $node->props['modal_header_title'] !== '';
        },
    ],
    'fields' => [
        'modal_type' => [
            'label' => 'Type',
            'description' =>
                'Show the content field, an image, video or linked page, or move existing elements of the page into the modal.',
            'type' => 'select',
            'options' => [
                'Content' => 'content',
                'Media' => 'media',
                'Selector' => 'selector',
            ],
        ],
        'content' => [
            'label' => 'Content',
            'type' => 'editor',
            'source' => true,
            'show' => "modal_type == 'content'",
        ],
        'modal_media' => [
            'label' => 'Media',
            'description' =>
                'Enter or pick an image, a video file, a YouTube or Vimeo link, or a link to a page.',
            'type' => 'link',
            'attrs' => [
                'placeholder' => 'http://',
            ],
            'source' => true,
            'show' => "modal_type == 'media'",
        ],
        'modal_media_alt' => [
            'label' => 'Image Alt',
            'source' => true,
            'show' => "modal_type == 'media'",
        ],
        'modal_media_width' => [
            'attrs' => [
                'placeholder' => 'auto',
            ],
            'enable' => "modal_type == 'media'",
        ],
        'modal_media_height' => [
            'attrs' => [
                'placeholder' => 'auto',
            ],
            'enable' => "modal_type == 'media'",
        ],
        'modal_selector' => [
            'label' => 'Selector',
            'description' =>
                'Enter a CSS selector, for example the ID of a section such as <code>#my-section</code>. The matching elements are moved into the modal and hidden on the page. Do not match the section, row or column that holds this element, or it is hidden together with the button.',
            'source' => true,
            'show' => "modal_type == 'selector'",
        ],
        'modal_header_title' => [
            'label' => 'Title',
            'source' => true,
            'enable' => "modal_type != 'media'",
        ],
        'modal_button_label' => [
            'label' => 'Button Label',
            'source' => true,
            'enable' => "modal_trigger == 'button'",
        ],
        'modal_cancel_text' => [
            'label' => 'Cancel Button Text',
            'description' =>
                'Leave empty to use "Cancel". To hide the button, turn off <em>Show cancel button</em> in the settings.',
            'source' => true,
            'enable' => "modal_type != 'media' && modal_show_cancel_button",
        ],
        'modal_action_link' => [
            'label' => 'Link',
            'description' =>
                'Show a primary button next to the cancel button. Enter the ID of another modal such as <code>#my-modal</code> to link modals.',
            'type' => 'link',
            'attrs' => [
                'placeholder' => 'http://',
            ],
            'source' => true,
            'enable' => "modal_type != 'media'",
        ],
        'modal_action_link_text' => [
            'label' => 'Link Text',
            'source' => true,
            'enable' => "modal_type != 'media' && modal_action_link",
        ],
        'modal_id' => [
            'label' => 'ID',
            'description' =>
                'A unique ID is generated when the element is added. Any link to this ID, for example #my-modal, opens the modal, also a link from another page. Modals on the same page need different IDs.',
            'source' => true,
            'divider' => true,
        ],
        'modal_width' => [
            'label' => 'Width',
            'description' => 'Expand the modal to the container width or to the whole page.',
            'type' => 'select',
            'options' => [
                'Default' => '',
                'Container' => 'container',
                'Full' => 'full',
            ],
        ],
        'modal_center' => [
            'type' => 'checkbox',
            'text' => 'Center the modal vertically',
            'enable' => "modal_width != 'full'",
        ],
        'modal_overflow' => [
            'type' => 'checkbox',
            'text' => 'Scroll the content inside the modal',
            'enable' => "modal_type != 'media'",
        ],
        'modal_padding_remove' => [
            'type' => 'checkbox',
            'text' => 'Remove padding from the content',
            'enable' => "modal_type != 'media'",
        ],
        'modal_esc_close' => [
            'type' => 'checkbox',
            'text' => 'Close on Esc key',
        ],
        'modal_bg_close' => [
            'type' => 'checkbox',
            'text' => 'Close on background click',
        ],
        'modal_stack' => [
            'label' => 'Stack',
            'type' => 'checkbox',
            'text' => 'Stack modals instead of hiding the previous one',
            'description' =>
                'Set this on the modal that opens on top. When it opens while another modal is open, the other one stays open underneath.',
        ],
        'modal_component_container' => [
            'label' => 'Append',
            'type' => 'checkbox',
            'text' => 'Append the modal to the end of the page',
            'description' =>
                'Keep this on so the page layout does not affect the modal. When it is off, the modal stays inside the element: the class, attributes and CSS of the element reach it, but so do blend modes, parallax, animations and the text color of the section. In the builder preview, the modal always stays inside the element, so it can look different there: the CSS of the element, blend modes, parallax, animations and the text color of the section affect it even when this is on.',
        ],
        'modal_component_container_selector' => [
            'label' => 'Container',
            'description' =>
                'Enter a CSS selector to append the modal to another element instead of the end of the page. If nothing matches, the modal stays inside the element. The builder preview ignores this and keeps the modal inside the element.',
            'enable' => 'modal_component_container',
        ],
        'modal_show_default_close' => [
            'type' => 'checkbox',
            'text' => 'Show close button',
        ],
        'modal_close_outside' => [
            'type' => 'checkbox',
            'text' => 'Place close button outside',
            'enable' => "modal_show_default_close && modal_width != 'full'",
        ],
        'modal_close_large' => [
            'type' => 'checkbox',
            'text' => 'Enlarge close button',
            'enable' => 'modal_show_default_close',
        ],
        'modal_header' => [
            'type' => 'checkbox',
            'text' => 'Show the title in a modal header',
            'enable' => "modal_type != 'media' && modal_header_title",
        ],
        'modal_header_title_element' => [
            'label' => 'HTML Element',
            'description' => 'Set the level for the title to match your page hierarchy.',
            'type' => 'select',
            'options' => [
                'h1' => 'h1',
                'h2' => 'h2',
                'h3' => 'h3',
                'h4' => 'h4',
                'h5' => 'h5',
                'h6' => 'h6',
                'div' => 'div',
            ],
            'enable' => "modal_type != 'media' && modal_header_title",
        ],
        'modal_footer' => [
            'type' => 'checkbox',
            'text' => 'Show the buttons in a modal footer',
            'enable' => "modal_type != 'media' && (modal_show_cancel_button || modal_action_link)",
        ],
        'modal_show_cancel_button' => [
            'type' => 'checkbox',
            'text' => 'Show cancel button',
            'enable' => "modal_type != 'media'",
        ],
        'modal_action_link_target' => [
            'type' => 'checkbox',
            'text' => 'Open the link in a new window',
            'enable' => "modal_type != 'media' && modal_action_link",
        ],
        'modal_action_link_group' => [
            'type' => 'checkbox',
            'text' => 'Link opens another modal',
            'enable' => "modal_type != 'media' && modal_action_link",
        ],
        'modal_trigger' => [
            'label' => 'Trigger',
            'description' =>
                'Select how the modal opens. Links to the ID of the modal open it with every trigger. Page load, scrolled into view and exit intent do not open it while the element is hidden by a visibility setting. Exit intent needs a mouse and does not work on touch devices.',
            'type' => 'select',
            'options' => [
                'Button' => 'button',
                'Page Load' => 'pageload',
                'Scrolled into View' => 'inview',
                'Exit Intent' => 'exit_intent',
                'Custom' => 'custom',
            ],
        ],
        'modal_trigger_delay' => [
            'label' => 'Delay',
            'description' => 'Set the delay in seconds before the modal opens.',
            'type' => 'number',
            'attrs' => [
                'min' => 0,
                'step' => 0.5,
                'placeholder' => '0',
            ],
            'enable' => "modal_trigger == 'pageload'",
        ],
        'modal_trigger_selector' => [
            'label' => 'Trigger Selector',
            'description' =>
                'Enter a CSS selector, for example .open-modal. A click on a matching element opens the modal.',
            'source' => true,
            'enable' => "modal_trigger == 'custom'",
        ],
        'modal_show_once' => [
            'type' => 'checkbox',
            'text' => 'Show only once',
            'enable' => "modal_trigger == 'pageload' || modal_trigger == 'inview' || modal_trigger == 'exit_intent'",
        ],
        'modal_cookie_name' => [
            'label' => 'Cookie Name',
            'description' =>
                'The cookie remembers that the modal was shown. Leave empty to derive the name from the ID of the modal. Enter the same name in several modals to show only one of them.',
            'enable' => "(modal_trigger == 'pageload' || modal_trigger == 'inview' || modal_trigger == 'exit_intent') && modal_show_once",
        ],
        'modal_cookie_expires' => [
            'label' => 'Cookie Lifetime',
            'description' =>
                'Set the number of days after which the modal is shown again. Leave empty to show it again in the next browser session.',
            'type' => 'number',
            'attrs' => [
                'min' => 0,
                'placeholder' => 'session',
            ],
            'enable' => "(modal_trigger == 'pageload' || modal_trigger == 'inview' || modal_trigger == 'exit_intent') && modal_show_once",
        ],
        'modal_button_style' => [
            'label' => 'Style',
            'description' => 'Set the button style.',
            'type' => 'select',
            'options' => [
                'Default' => 'default',
                'Primary' => 'primary',
                'Secondary' => 'secondary',
                'Danger' => 'danger',
                'Text' => 'text',
                'Link' => 'link',
                'Link Muted' => 'link-muted',
                'Link Text' => 'link-text',
            ],
            'enable' => "modal_trigger == 'button'",
        ],
        'modal_button_size' => [
            'label' => 'Size',
            'description' => 'Set the button size.',
            'type' => 'select',
            'options' => [
                'Small' => 'small',
                'Default' => '',
                'Large' => 'large',
            ],
            'enable' => "modal_trigger == 'button'",
        ],
        'modal_button_fullwidth' => [
            'type' => 'checkbox',
            'text' => 'Full width button',
            'enable' => "modal_trigger == 'button'",
        ],
        'position' => '${builder.position}',
        'position_left' => '${builder.position_left}',
        'position_right' => '${builder.position_right}',
        'position_top' => '${builder.position_top}',
        'position_bottom' => '${builder.position_bottom}',
        'position_z_index' => '${builder.position_z_index}',
        'blend' => '${builder.blend}',
        'margin_top' => '${builder.margin_top}',
        'margin_bottom' => '${builder.margin_bottom}',
        'maxwidth' => '${builder.maxwidth}',
        'maxwidth_breakpoint' => '${builder.maxwidth_breakpoint}',
        'block_align' => '${builder.block_align}',
        'block_align_breakpoint' => '${builder.block_align_breakpoint}',
        'block_align_fallback' => '${builder.block_align_fallback}',
        'text_align' => '${builder.text_align}',
        'text_align_breakpoint' => '${builder.text_align_breakpoint}',
        'text_align_fallback' => '${builder.text_align_fallback}',
        'animation' => '${builder.animation}',
        '_parallax_button' => '${builder._parallax_button}',
        'visibility' => '${builder.visibility}',
        'name' => '${builder.name}',
        'status' => '${builder.status}',
        'source' => '${builder.source}',
        'id' => '${builder.id}',
        'class' => '${builder.cls}',
        'attributes' => '${builder.attrs}',
        'css' => [
            'label' => 'CSS',
            'description' =>
                'Enter your own custom CSS. The following selectors will be prefixed automatically for this element: <code>.el-element</code>, <code>.el-link</code>. To style the modal, use its ID in the custom CSS of the theme, for example <code>#my-modal .uk-modal-dialog</code>.',
            'type' => 'editor',
            'editor' => 'code',
            'mode' => 'css',
            'attrs' => [
                'debounce' => 500,
                'hints' => ['.el-element', '.el-link'],
            ],
            'source' => true,
        ],
        'transform' => '${builder.transform}',
    ],
    'fieldset' => [
        'default' => [
            'type' => 'tabs',
            'fields' => [
                [
                    'title' => 'Content',
                    'fields' => [
                        'modal_type',
                        'content',
                        'modal_media',
                        'modal_media_alt',
                        'modal_selector',
                        'modal_header_title',
                        'modal_button_label',
                        'modal_cancel_text',
                        'modal_action_link',
                        'modal_action_link_text',
                    ],
                ],
                [
                    'title' => 'Settings',
                    'fields' => [
                        [
                            'label' => 'Modal',
                            'type' => 'group',
                            'fields' => [
                                'modal_width',
                                'modal_center',
                                'modal_overflow',
                                'modal_padding_remove',
                                'modal_esc_close',
                                'modal_bg_close',
                            ],
                        ],
                        // Outside the group, the builder shows the descriptions below the fields instead of as a tooltip.
                        'modal_stack',
                        'modal_component_container',
                        'modal_component_container_selector',
                        'modal_id',
                        [
                            'label' => 'Close Button',
                            'type' => 'group',
                            'divider' => true,
                            'fields' => [
                                'modal_show_default_close',
                                'modal_close_outside',
                                'modal_close_large',
                            ],
                        ],
                        [
                            'label' => 'Media',
                            'type' => 'group',
                            'divider' => true,
                            'fields' => [
                                [
                                    'label' => 'Width/Height',
                                    'description' =>
                                        'Setting just one value preserves the original proportions. The image will be resized and cropped automatically. A video or page needs both values to keep its proportions.',
                                    'type' => 'grid',
                                    'width' => '1-2',
                                    'fields' => ['modal_media_width', 'modal_media_height'],
                                ],
                            ],
                        ],
                        [
                            'label' => 'Header',
                            'type' => 'group',
                            'divider' => true,
                            'fields' => [
                                'modal_header',
                                'modal_header_title_element',
                            ],
                        ],
                        [
                            'label' => 'Footer',
                            'type' => 'group',
                            'divider' => true,
                            'fields' => [
                                'modal_footer',
                                'modal_show_cancel_button',
                                'modal_action_link_target',
                                'modal_action_link_group',
                            ],
                        ],
                        'modal_trigger',
                        [
                            'type' => 'group',
                            'divider' => true,
                            'fields' => [
                                'modal_trigger_delay',
                                'modal_trigger_selector',
                                'modal_show_once',
                                'modal_cookie_name',
                                'modal_cookie_expires',
                            ],
                        ],
                        [
                            'label' => 'Button',
                            'type' => 'group',
                            'divider' => true,
                            'fields' => [
                                'modal_button_style',
                                'modal_button_size',
                                'modal_button_fullwidth',
                            ],
                        ],
                        [
                            'label' => 'General',
                            'type' => 'group',
                            'fields' => [
                                'position',
                                'position_left',
                                'position_right',
                                'position_top',
                                'position_bottom',
                                'position_z_index',
                                'blend',
                                'margin_top',
                                'margin_bottom',
                                'maxwidth',
                                'maxwidth_breakpoint',
                                'block_align',
                                'block_align_breakpoint',
                                'block_align_fallback',
                                'text_align',
                                'text_align_breakpoint',
                                'text_align_fallback',
                                'animation',
                                '_parallax_button',
                                'visibility',
                            ],
                        ],
                    ],
                ],
                '${builder.advanced}',
            ],
        ],
    ],
];
