<?php

/* Herzog Dupont for YOOtheme Pro Copyright (C) 2018-2026 Thomas Weidlich GNU GPL v3 */

namespace YOOtheme;

// No direct access to this file
defined('ABSPATH') or die();

return [
    'name' => 'hd-progress',
    'title' => 'HD Progress',
    'group' => 'Herzog Dupont',
    'icon' => '${url:images/icon.svg}',
    'iconSmall' => '${url:images/iconSmall.svg}',
    'element' => true,
    'width' => 500,
    'defaults' => [
        'content' => 'Lorem ipsum dolor sit amet',
        'start' => 0,
        'max' => 100,
        'stop' => 70,
        'animation_step' => 1,
        'animation_speed' => 10,
        'margin_top' => 'default',
        'margin_bottom' => 'default',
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

            $script = Path::get('./js/hd-progress.js');

            $metadata->set('script:builder-hd-progress', ['src' => $script, 'defer' => true, 'version' => (string) filemtime($script)]);

            // Don't render element if content fields are empty. A number field set to 0 is not
            // empty, only the max value has to be greater than 0 for a valid progress bar.
            return $node->props['content'] != '' ||
                (is_numeric($node->props['max']) && $node->props['max'] > 0 &&
                    (string) $node->props['stop'] !== '' &&
                    (string) $node->props['animation_step'] !== '' &&
                    (string) $node->props['animation_speed'] !== '');
        },
    ],
    'fields' => [
        'content' => [
            'label' => 'Content',
            'description' => 'Define the content that will be displayed above the progress bar.',
            'type' => 'editor',
            'source' => true,
            'attrs' => [
                'rows' => 10,
                'placeholder' => 'Enter text...',
            ],
        ],
        'start' => [
            'label' => 'Start Value',
            'description' => 'Set the initial value of the progress bar.',
            'type' => 'number',
            'source' => true,
        ],
        'stop' => [
            'label' => 'Stop Value',
            'description' => 'Set the value at which the animation should stop.',
            'type' => 'number',
            'source' => true,
        ],
        'max' => [
            'label' => 'Max Value',
            'description' => 'Set the maximum value of the progress bar.',
            'type' => 'number',
            'source' => true,
        ],
        'animation_step' => [
            'label' => 'Animation Step Size',
            'description' => 'Set the size of an animation step.',
            'type' => 'number',
            'source' => true,
        ],
        'animation_speed' => [
            'label' => 'Animation Speed',
            'description' => 'Set the animation speed in ms.',
            'type' => 'number',
            'source' => true,
        ],
        'progress_value_color' => [
            'label' => 'Progress Value Color',
            'description' => 'Set the value for the progress bar.',
            'type' => 'color',
        ],
        'progress_background_color' => [
            'label' => 'Progress Background Color',
            'description' => 'Set the background color for the progress bar.',
            'type' => 'color',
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
        'text_align' => '${builder.text_align_justify}',
        'text_align_breakpoint' => '${builder.text_align_breakpoint}',
        'text_align_fallback' => '${builder.text_align_justify_fallback}',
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
            'description' => 'Enter your own custom CSS. The following selectors will be prefixed automatically for this element: <code>.el-element</code>',
            'type' => 'editor',
            'editor' => 'code',
            'mode' => 'css',
            'attrs' => [
                'debounce' => 500,
                'hints' => ['.el-element'],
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
                        'content',
                        'start',
                        'stop',
                        'max',
                    ],
                ],
                [
                    'title' => 'Settings',
                    'fields' => [
                        'animation_step',
                        'animation_speed',
                        'progress_value_color',
                        'progress_background_color',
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
