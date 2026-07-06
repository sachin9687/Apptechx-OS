<?php

declare(strict_types=1);

namespace App\Engine;

/**
 * PropertyPanel
 *
 * Compiles a schema-driven form configuration for universal component properties
 * supporting separate Desktop, Tablet, and Mobile parameters.
 */
class PropertyPanel
{
    /**
     * Universal settings schema definition.
     */
    private array $schema = [
        'Typography (Responsive Font Size)' => [
            'font_size_desktop' => [
                'type' => 'select', 
                'label' => 'Desktop Size', 
                'options' => [
                    'text-xs' => 'Extra Small',
                    'text-sm' => 'Small',
                    'text-base' => 'Normal',
                    'text-lg' => 'Large',
                    'text-xl' => 'Extra Large',
                    'text-3xl' => 'Heading Large',
                    'text-5xl' => 'Hero Heading'
                ],
                'default' => 'text-5xl'
            ],
            'font_size_tablet' => [
                'type' => 'select', 
                'label' => 'Tablet Size', 
                'options' => [
                    'text-xs' => 'Extra Small',
                    'text-sm' => 'Small',
                    'text-base' => 'Normal',
                    'text-lg' => 'Large',
                    'text-xl' => 'Extra Large',
                    'text-3xl' => 'Heading Large',
                    'text-5xl' => 'Hero Heading'
                ],
                'default' => 'text-3xl'
            ],
            'font_size_mobile' => [
                'type' => 'select', 
                'label' => 'Mobile Size', 
                'options' => [
                    'text-xs' => 'Extra Small',
                    'text-sm' => 'Small',
                    'text-base' => 'Normal',
                    'text-lg' => 'Large',
                    'text-xl' => 'Extra Large',
                    'text-3xl' => 'Heading Large',
                    'text-5xl' => 'Hero Heading'
                ],
                'default' => 'text-xl'
            ],
            'font_weight' => [
                'type' => 'select',
                'label' => 'Font Weight',
                'options' => [
                    'font-light' => 'Light',
                    'font-normal' => 'Regular',
                    'font-semibold' => 'Semi Bold',
                    'font-bold' => 'Bold',
                    'font-extrabold' => 'Extra Bold'
                ],
                'default' => 'font-normal'
            ],
            'text_color' => ['type' => 'color', 'label' => 'Text Color', 'default' => '#ffffff']
        ],
        'Responsive Spacing (Paddings & Margins)' => [
            'padding_top_desktop' => ['type' => 'number', 'label' => 'Desktop Padding Top (px)', 'default' => 80],
            'padding_top_tablet' => ['type' => 'number', 'label' => 'Tablet Padding Top (px)', 'default' => 60],
            'padding_top_mobile' => ['type' => 'number', 'label' => 'Mobile Padding Top (px)', 'default' => 40],
            'padding_bottom_desktop' => ['type' => 'number', 'label' => 'Desktop Padding Bottom (px)', 'default' => 80],
            'padding_bottom_tablet' => ['type' => 'number', 'label' => 'Tablet Padding Bottom (px)', 'default' => 60],
            'padding_bottom_mobile' => ['type' => 'number', 'label' => 'Mobile Padding Bottom (px)', 'default' => 40],
            'margin_top_desktop' => ['type' => 'number', 'label' => 'Desktop Margin Top (px)', 'default' => 0],
            'margin_top_tablet' => ['type' => 'number', 'label' => 'Tablet Margin Top (px)', 'default' => 0],
            'margin_top_mobile' => ['type' => 'number', 'label' => 'Mobile Margin Top (px)', 'default' => 0],
            'margin_bottom_desktop' => ['type' => 'number', 'label' => 'Desktop Margin Bottom (px)', 'default' => 0],
            'margin_bottom_tablet' => ['type' => 'number', 'label' => 'Tablet Margin Bottom (px)', 'default' => 0],
            'margin_bottom_mobile' => ['type' => 'number', 'label' => 'Mobile Margin Bottom (px)', 'default' => 0]
        ],
        'Background' => [
            'bg_color' => ['type' => 'color', 'label' => 'Background Color', 'default' => '#0f172a'],
            'bg_image_url' => ['type' => 'text', 'label' => 'Background Image URL', 'default' => '']
        ],
        'Border & Radius' => [
            'border_width' => ['type' => 'number', 'label' => 'Border Width (px)', 'default' => 0],
            'border_color' => ['type' => 'color', 'label' => 'Border Color', 'default' => '#1e293b'],
            'border_radius' => [
                'type' => 'select',
                'label' => 'Border Radius',
                'options' => [
                    'rounded-none' => 'None',
                    'rounded-sm' => 'Small',
                    'rounded' => 'Medium',
                    'rounded-lg' => 'Large',
                    'rounded-full' => 'Full'
                ],
                'default' => 'rounded-none'
            ]
        ],
        'Shadow' => [
            'box_shadow' => [
                'type' => 'select',
                'label' => 'Box Shadow',
                'options' => [
                    'shadow-none' => 'None',
                    'shadow-sm' => 'Small Shadow',
                    'shadow' => 'Medium Shadow',
                    'shadow-md' => 'Large Shadow',
                    'shadow-lg' => 'Extra Large',
                    'shadow-2xl' => 'Premium Depth'
                ],
                'default' => 'shadow-none'
            ]
        ],
        'Animation' => [
            'transition_animation' => [
                'type' => 'select',
                'label' => 'Transition Entrance',
                'options' => [
                    'none' => 'None / Immediate',
                    'transition-all duration-300 hover:scale-105' => 'Scale Hover Bump',
                    'animate-pulse' => 'Pulse Glow Loop',
                    'animate-bounce' => 'Bounce Loop'
                ],
                'default' => 'none'
            ]
        ],
        'Device Visibilities' => [
            'visibility_desktop' => ['type' => 'checkbox', 'label' => 'Show on Desktop Screens', 'default' => true],
            'visibility_tablet' => ['type' => 'checkbox', 'label' => 'Show on Tablet Screens', 'default' => true],
            'visibility_mobile' => ['type' => 'checkbox', 'label' => 'Show on Mobile Screens', 'default' => true]
        ]
    ];

    /**
     * Compile dynamic property editor panel inputs in HTML.
     */
    public function render(string $componentType, array $settings): string
    {
        $html = '<div class="space-y-3 font-mono text-[11px]">';
        $html .= '<input type="hidden" name="component_type" value="' . htmlspecialchars($componentType) . '">';

        foreach ($this->schema as $group => $fields) {
            $html .= '<details class="border border-slate-800 rounded bg-slate-950/40 p-2 group transition-all duration-150">';
            $html .= '<summary class="font-bold text-slate-350 cursor-pointer flex items-center justify-between py-1 select-none">';
            $html .= '<span>' . htmlspecialchars($group) . '</span>';
            $html .= '<svg class="w-3 h-3 transform group-open:rotate-180 transition-transform text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>';
            $html .= '</summary>';
            $html .= '<div class="space-y-3.5 mt-3 pt-2.5 border-t border-slate-900/60">';

            foreach ($fields as $key => $meta) {
                // Map current setting value, falling back to schema default
                $val = $settings[$key] ?? $meta['default'];

                $html .= '<div class="space-y-1">';
                $html .= '<label class="block text-slate-500 font-semibold">' . htmlspecialchars($meta['label']) . '</label>';

                if ($meta['type'] === 'select') {
                    $html .= '<select name="' . htmlspecialchars($key) . '" class="w-full px-2 py-1.5 bg-slate-900 border border-slate-850 rounded text-slate-200 outline-none focus:border-brand-500 font-mono text-[10px]">';
                    foreach ($meta['options'] as $optVal => $optLabel) {
                        $selected = ($val === $optVal || (string)$val === (string)$optVal) ? 'selected' : '';
                        $html .= '<option value="' . htmlspecialchars((string)$optVal) . '" ' . $selected . '>' . htmlspecialchars($optLabel) . '</option>';
                    }
                    $html .= '</select>';
                } elseif ($meta['type'] === 'checkbox') {
                    $checked = (bool)$val ? 'checked' : '';
                    $html .= '<label class="flex items-center gap-2 cursor-pointer mt-1 select-none">';
                    $html .= '<input type="checkbox" name="' . htmlspecialchars($key) . '" value="1" ' . $checked . ' class="rounded bg-slate-900 border-slate-850 text-brand-500 focus:ring-0 w-3 h-3">';
                    $html .= '<span class="text-[10px] text-slate-400">' . htmlspecialchars($meta['label']) . '</span>';
                    $html .= '</label>';
                } else {
                    $inputType = htmlspecialchars($meta['type']);
                    $html .= '<input type="' . $inputType . '" name="' . htmlspecialchars($key) . '" value="' . htmlspecialchars((string)$val) . '" class="w-full px-2 py-1.5 bg-slate-900 border border-slate-850 rounded text-slate-100 outline-none focus:border-brand-500 font-mono text-[10px]">';
                }

                $html .= '</div>';
            }

            $html .= '</div>';
            $html .= '</details>';
        }

        $html .= '</div>';
        return $html;
    }
}
