<?php

/* Herzog Dupont for YOOtheme Pro Copyright (C) 2026 Thomas Weidlich GNU GPL v3 */

namespace YOOtheme;

// No direct access to this file
defined('ABSPATH') or die();

return [
    'name' => 'hd-reading-progress',
    'title' => 'HD Reading Progress',
    'group' => 'Herzog Dupont',
    'icon' => '${url:images/icon.svg}',
    'iconSmall' => '${url:images/iconSmall.svg}',
    'element' => true,
    'width' => 500,
    'defaults' => [
        'article_selector' => '#tm-main',
        'show_bar' => true,
        'show_reading_time' => true,
        'reading_time_mode' => 'auto',
        'reading_velocity' => 250,
        'reading_time_singular' => '%s minute read',
        'reading_time_plural' => '%s minutes read',
        'show_word_count' => false,
        'word_count_singular' => '%s word',
        'word_count_plural' => '%s words',
        'separator' => '·',
        'bar_position' => 'header',
        'bar_height' => 3,
        'text_style' => 'meta',
        'margin_top' => 'default',
        'margin_bottom' => 'default',
    ],
    'updates' => __DIR__ . '/updates.php',
    'templates' => [
        'render' => __DIR__ . '/templates/template.php',
        'content' => __DIR__ . '/templates/content.php',
    ],
    'transforms' => [
        'render' => function ($node) {
            /**
             * @var Metadata $metadata
             */
            $metadata = app(Metadata::class);

            $style = Path::get('./css/hd-reading-progress.css');
            $script = Path::get('./js/hd-reading-progress.js');

            $metadata->set('style:builder-hd-reading-progress', ['href' => $style, 'version' => (string) filemtime($style)]);
            $metadata->set('script:builder-hd-reading-progress', ['src' => $script, 'defer' => true, 'version' => (string) filemtime($script)]);

            // Force reload, otherwise the bar might be orphaned in the DOM
            if (app(Config::class)->get('app.isCustomizer')) {
                $node->attrs['data-preview'] = 'reload';
            }

            // Don't render element if nothing is shown
            return $node->props['show_bar'] ||
                $node->props['show_reading_time'] ||
                $node->props['show_word_count'];
        },
    ],
    'fields' => [
        'content' => [
            'label' => 'Content',
            'description' =>
                'Map the article content with dynamic content to count its words on the server. If empty, the words of the article selector are counted in the browser.',
            'type' => 'textarea',
            'attrs' => [
                'rows' => 3,
            ],
            'source' => true,
        ],
        'article_selector' => [
            'label' => 'Article Selector',
            'description' =>
                'Enter the CSS selector of the article. It defines the range of the progress bar. Use the ID or class of the section with the article text if the page also shows related articles or comments, for example <code>#my-article</code>.',
            'attrs' => [
                'placeholder' => '#tm-main',
            ],
            'source' => true,
        ],
        'show_bar' => [
            'label' => 'Bar',
            'type' => 'checkbox',
            'text' => 'Show the progress bar',
        ],
        'show_reading_time' => [
            'label' => 'Reading Time',
            'type' => 'checkbox',
            'text' => 'Show the reading time',
        ],
        'reading_time_icon' => [
            'label' => 'Reading Time Icon',
            'description' =>
                'Show an icon before the reading time. With the book, the reading time texts can be shorter, for example <code>%s minutes</code>.',
            'type' => 'select',
            'options' => [
                'None' => '',
                'Clock' => 'clock',
                'Book' => 'book',
            ],
            'show' => 'show_reading_time',
        ],
        'reading_time_mode' => [
            'label' => 'Reading Time Mode',
            'description' =>
                'Calculate the reading time from the word count and the reading velocity, or enter a custom reading time.',
            'type' => 'select',
            'options' => [
                'Auto' => 'auto',
                'Custom' => 'custom',
            ],
            'show' => 'show_reading_time',
        ],
        'reading_time' => [
            'label' => 'Reading Time',
            'description' => 'Enter the reading time in minutes.',
            'type' => 'number',
            'attrs' => [
                'min' => 1,
            ],
            'source' => true,
            'show' => "show_reading_time && reading_time_mode == 'custom'",
        ],
        'reading_velocity' => [
            'label' => 'Reading Velocity',
            'description' =>
                'Enter the reading velocity in words per minute. 250 words per minute fit a text without new concepts.',
            'type' => 'number',
            'attrs' => [
                'min' => 1,
                'placeholder' => '250',
            ],
            'show' => "show_reading_time && reading_time_mode == 'auto'",
        ],
        'reading_time_singular' => [
            'label' => 'Reading Time Text (Singular)',
            'description' =>
                'Enter the text for a reading time of one minute. <code>%s</code> is replaced by the reading time.',
            'source' => true,
            'show' => 'show_reading_time',
        ],
        'reading_time_plural' => [
            'label' => 'Reading Time Text (Plural)',
            'description' =>
                'Enter the text for a reading time of several minutes. <code>%s</code> is replaced by the reading time.',
            'source' => true,
            'show' => 'show_reading_time',
        ],
        'reading_time_icon_aria_label' => [
            'label' => 'Icon ARIA Label',
            'description' =>
                'Enter a descriptive text label to make the icon accessible if the reading time texts don\'t mention reading, for example <code>Reading time</code>.',
            'source' => true,
            'show' => 'show_reading_time && reading_time_icon',
        ],
        'show_word_count' => [
            'label' => 'Word Count',
            'type' => 'checkbox',
            'text' => 'Show the word count',
        ],
        'word_count_singular' => [
            'label' => 'Word Count Text (Singular)',
            'description' =>
                'Enter the text for a word count of one. <code>%s</code> is replaced by the word count.',
            'source' => true,
            'show' => 'show_word_count',
        ],
        'word_count_plural' => [
            'label' => 'Word Count Text (Plural)',
            'description' =>
                'Enter the text for a word count of several words. <code>%s</code> is replaced by the word count.',
            'source' => true,
            'show' => 'show_word_count',
        ],
        'separator' => [
            'label' => 'Separator',
            'description' => 'Enter the text between the reading time and the word count.',
            'source' => true,
            'show' => 'show_reading_time && show_word_count',
        ],
        'bar_position' => [
            'label' => 'Position',
            'description' =>
                'Show the bar below the header or at the bottom of the viewport. Below the header, the bar follows a sticky navbar.',
            'type' => 'select',
            'options' => [
                'Below Header' => 'header',
                'Bottom' => 'bottom',
            ],
            'enable' => 'show_bar',
        ],
        'bar_offset' => [
            'label' => 'Offset',
            'description' =>
                'Enter an offset in pixels. Below the header, it is added to the measured header height and also works alone if no header is found. At the bottom, it is the distance from the viewport edge.',
            'type' => 'number',
            'attrs' => [
                'placeholder' => '0',
            ],
            'enable' => 'show_bar',
        ],
        'bar_height' => [
            'label' => 'Height',
            'description' => 'Enter the height of the bar in pixels.',
            'type' => 'number',
            'attrs' => [
                'min' => 1,
                'placeholder' => '3',
            ],
            'enable' => 'show_bar',
        ],
        'bar_color' => [
            'label' => 'Color',
            'description' => 'Select the color of the bar. If empty, the primary color of the style is used.',
            'type' => 'color',
            'enable' => 'show_bar',
        ],
        'bar_track_color' => [
            'label' => 'Track Color',
            'description' => 'Select the color of the track behind the bar. If empty, the track is transparent.',
            'type' => 'color',
            'enable' => 'show_bar',
        ],
        'text_style' => [
            'label' => 'Text Style',
            'description' => 'Select a predefined text style, including color, size and font-family.',
            'type' => 'select',
            'options' => [
                'None' => '',
                'Meta' => 'meta',
                'Lead' => 'lead',
                'Small' => 'small',
                'Large' => 'large',
            ],
            'enable' => 'show_reading_time || show_word_count',
        ],
        'text_color' => [
            'label' => 'Text Color',
            'description' => 'Select the text color.',
            'type' => 'select',
            'options' => [
                'None' => '',
                'Muted' => 'muted',
                'Emphasis' => 'emphasis',
                'Primary' => 'primary',
                'Secondary' => 'secondary',
                'Success' => 'success',
                'Warning' => 'warning',
                'Danger' => 'danger',
            ],
            'enable' => 'show_reading_time || show_word_count',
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
                'Enter your own custom CSS. The following selectors will be prefixed automatically for this element: <code>.el-element</code>, <code>.el-icon</code>, <code>.el-reading-time</code>, <code>.el-word-count</code>',
            'type' => 'editor',
            'editor' => 'code',
            'mode' => 'css',
            'attrs' => [
                'debounce' => 500,
                'hints' => ['.el-element', '.el-icon', '.el-reading-time', '.el-word-count'],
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
                        'article_selector',
                        'show_bar',
                        'show_reading_time',
                        'reading_time_icon',
                        'reading_time_mode',
                        'reading_time',
                        'reading_velocity',
                        'reading_time_singular',
                        'reading_time_plural',
                        'reading_time_icon_aria_label',
                        'show_word_count',
                        'word_count_singular',
                        'word_count_plural',
                        'separator',
                    ],
                ],
                [
                    'title' => 'Settings',
                    'fields' => [
                        [
                            'label' => 'Bar',
                            'type' => 'group',
                            'divider' => true,
                            'fields' => [
                                'bar_position',
                                'bar_offset',
                                'bar_height',
                                'bar_color',
                                'bar_track_color',
                            ],
                        ],
                        [
                            'label' => 'Text',
                            'type' => 'group',
                            'divider' => true,
                            'fields' => [
                                'text_style',
                                'text_color',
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
