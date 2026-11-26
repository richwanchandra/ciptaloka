<?php

namespace App\Support;

/**
 * Class ThemeData
 * 
 * Central Design Token & Theme Definition extracted from the Ciptaloka Figma Panorama.
 * Provides colors, typography, spacing, elevations, and responsive breakpoints
 * for use in Blade templates, controllers, and JSON/CSS export.
 */
class ThemeData
{
    /**
     * Color Palette
     */
    public const COLORS = [
        'brand' => [
            'primary'        => '#F26B45', // Signature Ciptaloka Coral/Orange
            'primary_hover'  => '#E0552F',
            'primary_active' => '#C94520',
            'primary_light'  => '#FFDBD1',
            'primary_subtle' => '#FFF3F0',
            'dark'           => '#A93715',
            'deep'           => '#3B0900',
        ],
        'neutral' => [
            'heading'        => '#191C1D',
            'body'           => '#58413B',
            'muted'          => '#8C716A',
            'canvas'         => '#F8F9FA',
            'surface'        => '#FFFFFF',
            'surface_subtle' => '#F3F4F5',
            'border'         => '#E7E8E9',
            'divider'        => '#EDEEEF',
        ],
        'accent' => [
            'teal'           => '#006972', // Quality assurance & 300 DPI QC badge
            'teal_light'     => '#E0F2F1',
            'green'          => '#047857', // Loyalty Points & Discounts
            'green_deep'     => '#065F46',
            'green_subtle'   => '#ECFDF5',
            'amber'          => '#B45309', // Warning & Pending Badges
            'amber_light'    => '#FEF3C7',
            'blue'           => '#0E629F', // Secure SSL / Bank VA Highlights
            'blue_light'     => '#D1E4FF',
            'red'            => '#BA1A1A', // Errors & Failed States
            'red_light'      => '#FEE2E2',
        ],
    ];

    /**
     * Typography Scale
     */
    public const TYPOGRAPHY = [
        'font_family' => "'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif",
        'weights' => [
            'regular'  => 400,
            'medium'   => 500,
            'semibold' => 600,
            'bold'     => 700,
            'black'    => 900,
        ],
        'sizes' => [
            'display' => ['size' => '24px', 'line_height' => '32px', 'weight' => 700, 'tracking' => '-0.02em'],
            'title'   => ['size' => '18px', 'line_height' => '24px', 'weight' => 700, 'tracking' => '-0.01em'],
            'heading' => ['size' => '16px', 'line_height' => '22px', 'weight' => 600, 'tracking' => '0'],
            'body'    => ['size' => '14px', 'line_height' => '20px', 'weight' => 400, 'tracking' => '0'],
            'body_sm' => ['size' => '13px', 'line_height' => '18px', 'weight' => 400, 'tracking' => '0'],
            'caption' => ['size' => '11px', 'line_height' => '14px', 'weight' => 500, 'tracking' => '0.01em'],
            'micro'   => ['size' => '10px', 'line_height' => '12px', 'weight' => 600, 'tracking' => '0.02em'],
        ],
    ];

    /**
     * Spacing System
     */
    public const SPACING = [
        'xs'  => '4px',
        'sm'  => '8px',
        'md'  => '12px',
        'lg'  => '16px',
        'xl'  => '20px',
        '2xl' => '24px',
        '3xl' => '32px',
    ];

    /**
     * Elevation Shadows
     */
    public const SHADOWS = [
        'card'       => '0px 1px 3px 0px rgba(0, 0, 0, 0.05)',
        'card_hover' => '0px 4px 12px -2px rgba(0, 0, 0, 0.08)',
        'dock'       => '0px -4px 20px 0px rgba(0, 0, 0, 0.08)',
        'float'      => '0px 10px 25px -5px rgba(242, 107, 69, 0.3)',
    ];

    /**
     * Responsive Breakpoints
     */
    public const BREAKPOINTS = [
        'mobile_max'  => '480px',
        'tablet_min'  => '768px',
        'tablet_max'  => '1024px',
        'desktop_min' => '1200px',
    ];

    /**
     * Get a specific color token.
     */
    public static function color(string $key, ?string $fallback = null): ?string
    {
        $keys = explode('.', $key);
        $curr = self::COLORS;
        foreach ($keys as $k) {
            if (!isset($curr[$k])) {
                return $fallback;
            }
            $curr = $curr[$k];
        }
        return is_string($curr) ? $curr : $fallback;
    }

    /**
     * Export all tokens as CSS custom properties string.
     */
    public static function toCssVariables(): string
    {
        $css = ":root {\n";
        foreach (self::COLORS['brand'] as $k => $v) {
            $css .= "  --cipta-brand-{$k}: {$v};\n";
        }
        foreach (self::COLORS['neutral'] as $k => $v) {
            $css .= "  --cipta-neutral-{$k}: {$v};\n";
        }
        foreach (self::COLORS['accent'] as $k => $v) {
            $css .= "  --cipta-accent-{$k}: {$v};\n";
        }
        foreach (self::SPACING as $k => $v) {
            $css .= "  --cipta-space-{$k}: {$v};\n";
        }
        $css .= "}\n";
        return $css;
    }

    /**
     * Export tokens as JSON.
     */
    public static function toJson(): string
    {
        return json_encode([
            'colors'      => self::COLORS,
            'typography'  => self::TYPOGRAPHY,
            'spacing'     => self::SPACING,
            'shadows'     => self::SHADOWS,
            'breakpoints' => self::BREAKPOINTS,
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    }
}
