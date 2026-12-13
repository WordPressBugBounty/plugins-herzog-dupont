<?php

/* Herzog Dupont for YOOtheme Pro Copyright (C) 2019-2026 Thomas Weidlich GNU GPL v3 */

namespace YOOtheme;

// No direct access to this file
defined('ABSPATH') or die();

return [
    'name' => 'hd-lottie',
    'title' => 'HD Lottie',
    'group' => 'Herzog Dupont',
    'icon' => '${url:images/icon.svg}',
    'iconSmall' => '${url:images/iconSmall.svg}',
    'element' => true,
    'width' => 500,
    'defaults' => [
        'margin_top' => 'default',
        'margin_bottom' => 'default',
        'renderer' => 'svg',
        'preserve-aspect-ratio-alignment-value' => 'xMidYMid',
        'preserve-aspect-ratio-reference' => 'meet',
        'trigger' => 'autoplay',
        'offset-top' => 0,
        'loop' => true,
        'speed' => 1,
    ],
    'placeholder' => [
        'props' => [
            'path' => Url::to(Path::get('./assets/demo.json')),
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

            $lottie = Path::get('./app/lottie.min.js');
            $script = Path::get('./js/hd-lottie.js');

            $metadata->set('script:builder-hd-lottie-player', ['src' => $lottie, 'defer' => true, 'version' => (string) filemtime($lottie)]);
            $metadata->set('script:builder-hd-lottie', ['src' => $script, 'defer' => true, 'version' => (string) filemtime($script)]);

            // Don't render element if content fields are empty
            return $node->props['path'] != '';
        },
    ],
    'fields' => [
        'path' => [
            'label' => 'Animation JSON',
            'description' => 'Select the source file for the Lottie animation or enter a URL. Only use files from trusted sources, also for URLs and dynamic content, since expressions in Lottie animations run as JavaScript in the visitor\'s browser.',
            'type' => 'link',
            'source' => true,
        ],
        'link' => [
            'label' => 'Link',
            'type' => 'link',
            'description' => 'Enter or pick a link, an image or a video file. Not available with the click trigger.',
            'attrs' => [
                'placeholder' => 'http://',
            ],
            'source' => true,
            'enable' => "trigger != 'click'",
        ],
        'trigger' => [
            'label' => 'Trigger',
            'description' => 'Choose the animation trigger.',
            'type' => 'select',
            'options' => [
                'Autoplay' => 'autoplay',
                'In View' => 'inview',
                'Click' => 'click',
                'Mouse Enter' => 'mouseenter',
                'Scroll' => 'scroll',
                'None' => 'none',
            ],
        ],
        'offset-top' => [
            'label' => 'In View Top Offset',
            'description' => 'Set the top offset for the in view trigger.',
            'type' => 'range',
            'attrs' => [
                'min' => 0,
                'max' => 300,
                'step' => 1,
            ],
            'show' => "trigger == 'inview'",
        ],
        'loop' => [
            'label' => 'Loop',
            'type' => 'checkbox',
            'text' => 'Loop animation',
            'enable' => "trigger != 'scroll'",
        ],
        'speed' => [
            'label' => 'Play Speed',
            'description' => 'Set the play speed for the animation.',
            'type' => 'range',
            'attrs' => [
                'min' => 0,
                'max' => 5,
                'step' => 0.1,
            ],
            'enable' => "trigger != 'scroll'",
        ],
        'on-mouseleave' => [
            'label' => 'On Mouse Leave',
            'description' => 'Choose whether or not the animation shall pause on mouse leave.',
            'type' => 'select',
            'options' => [
                'Continue' => '',
                'Pause' => 'pause',
            ],
            'show' => "trigger == 'mouseenter'",
        ],
        'animation-start' => [
            'label' => 'Animation Start',
            'description' => 'Set the start point of the animation in percent of the total animation frames.',
            'type' => 'range',
            'attrs' => [
                'min' => 0,
                'max' => 100,
                'step' => 1,
            ],
        ],
        'animation-end' => [
            'label' => 'Animation End',
            'description' => 'Set the end point of the animation in percent of the total animation frames.',
            'type' => 'range',
            'attrs' => [
                'min' => 0,
                'max' => 100,
                'step' => 1,
            ],
        ],
        'animation-name' => [
            'label' => 'Animation Name',
            'description' => 'Define an animation name to reference the animation in custom scripts.',
            'type' => 'text',
            'source' => true,
        ],
        'renderer' => [
            'label' => 'Renderer',
            'description' => 'Select the HTML element the lottie animation will be rendered with.',
            'type' => 'select',
            'options' => [
                'SVG' => 'svg',
                'Canvas' => 'canvas',
            ],
        ],
        'preserve-aspect-ratio-alignment-value' => [
            'label' => 'Preserve Aspect Ratio Alignment Value',
            'description' => 'Select alignment value of the <code>preserveAspectRatio</code> attribute.',
            'type' => 'select',
            'default' => 'xMidYMid',
            'options' => [
                'None' => 'none',
                'xMinYMin' => 'xMinYMin',
                'xMidYMin' => 'xMidYMin',
                'xMaxYMin' => 'xMaxYMin',
                'xMinYMid' => 'xMinYMid',
                'xMidYMid' => 'xMidYMid',
                'xMaxYMid' => 'xMaxYMid',
                'xMinYMax' => 'xMinYMax',
                'xMidYMax' => 'xMidYMax',
                'xMaxYMax' => 'xMaxYMax',
            ],
        ],
        'preserve-aspect-ratio-reference' => [
            'label' => 'Preserve Aspect Ratio Reference',
            'description' => 'Select reference of the <code>preserveAspectRatio</code> attribute.',
            'type' => 'select',
            'default' => 'meet',
            'options' => [
                'Meet' => 'meet',
                'Slice' => 'slice',
            ],
        ],
        'link_target' => [
            'label' => 'Link Target',
            'type' => 'select',
            'options' => [
                'Same Window' => '',
                'New Window' => 'blank',
                'Modal' => 'modal',
            ],
            'enable' => "link && trigger != 'click'",
        ],
        'lightbox_width' => [
            'attrs' => [
                'placeholder' => 'auto',
            ],
            'enable' => "link && trigger != 'click' && link_target == 'modal'",
        ],
        'lightbox_height' => [
            'attrs' => [
                'placeholder' => 'auto',
            ],
            'enable' => "link && trigger != 'click' && link_target == 'modal'",
        ],
        'lightbox_image_focal_point' => [
            'label' => 'Modal Image Focal Point',
            'description' => 'Set a focal point to adjust the image focus when cropping.',
            'type' => 'select',
            'options' => [
                'Top Left' => 'top-left',
                'Top Center' => 'top-center',
                'Top Right' => 'top-right',
                'Center Left' => 'center-left',
                'Center Center' => '',
                'Center Right' => 'center-right',
                'Bottom Left' => 'bottom-left',
                'Bottom Center' => 'bottom-center',
                'Bottom Right' => 'bottom-right',
            ],
            'source' => true,
            'enable' => "link && trigger != 'click' && link_target == 'modal'",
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
        'container_padding_remove' => '${builder.container_padding_remove}',
        'name' => '${builder.name}',
        'status' => '${builder.status}',
        'source' => '${builder.source}',
        'id' => '${builder.id}',
        'class' => '${builder.cls}',
        'attributes' => '${builder.attrs}',
        'css' => [
            'label' => 'CSS',
            'description' => 'Enter your own custom CSS. The following selectors will be prefixed automatically for this element: <code>.el-element</code>, <code>.el-lottie</code>, <code>.el-link</code>',
            'type' => 'editor',
            'editor' => 'code',
            'mode' => 'css',
            'attrs' => [
                'debounce' => 500,
                'hints' => [
                    '.el-element',
                    '.el-lottie',
                    '.el-link',
                ],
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
                        'path',
                        'link',
                    ],
                ],
                [
                    'title' => 'Settings',
                    'fields' => [
                        [
                            'label' => 'Lottie Animation',
                            'type' => 'group',
                            'divider' => true,
                            'fields' => [
                                'trigger',
                                'offset-top',
                                'loop',
                                'speed',
                                'on-mouseleave',
                                'animation-start',
                                'animation-end',
                                'animation-name',
                                'renderer',
                            ],
                        ],
                        [
                            'label' => 'Renderer Settings',
                            'type' => 'group',
                            'divider' => true,
                            'fields' => [
                                'preserve-aspect-ratio-alignment-value',
                                'preserve-aspect-ratio-reference',
                            ],
                        ],
                        [
                            'label' => 'Link',
                            'type' => 'group',
                            'divider' => true,
                            'fields' => [
                                'link_target',
                                [
                                    'label' => 'Modal Width/Height',
                                    'description' => 'Set the width and height for the modal content, i.e. image, video or iframe.',
                                    'type' => 'grid',
                                    'width' => '1-2',
                                    'fields' => ['lightbox_width', 'lightbox_height'],
                                ],
                                'lightbox_image_focal_point',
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
                                'container_padding_remove',
                            ],
                        ],
                    ],
                ],
                '${builder.advanced}',
            ],
        ],
    ],
];
