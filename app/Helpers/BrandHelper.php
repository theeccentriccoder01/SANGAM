<?php

namespace App\Helpers;

class BrandHelper
{
    /**
     * Get primary brand color
     */
    public static function primaryColor(): string
    {
        return config('app_settings.brand.primary_color', '#E93434');
    }

    /**
     * Get secondary brand color
     */
    public static function secondaryColor(): string
    {
        return config('app_settings.brand.secondary_color', '#d62c2c');
    }

    /**
     * Get accent color
     */
    public static function accentColor(): string
    {
        return config('app_settings.brand.accent_color', '#667eea');
    }

    /**
     * Get gradient colors as array
     */
    public static function gradientColors(): array
    {
        return [
            'start' => config('app_settings.brand.gradient_start', '#667eea'),
            'end' => config('app_settings.brand.gradient_end', '#764ba2'),
        ];
    }

    /**
     * Get CSS gradient string
     */
    public static function cssGradient(int $angle = 135): string
    {
        $colors = self::gradientColors();

        return "linear-gradient({$angle}deg, {$colors['start']}, {$colors['end']})";
    }

    /**
     * Get all brand colors as CSS variables
     */
    public static function cssVariables(): string
    {
        $primary = self::primaryColor();
        $secondary = self::secondaryColor();
        $accent = self::accentColor();
        $gradientStart = config('app_settings.brand.gradient_start', '#667eea');
        $gradientEnd = config('app_settings.brand.gradient_end', '#764ba2');

        return "
            :root {
                --brand-primary: {$primary};
                --brand-secondary: {$secondary};
                --brand-accent: {$accent};
                --brand-gradient-start: {$gradientStart};
                --brand-gradient-end: {$gradientEnd};
                --brand-gradient: linear-gradient(135deg, {$gradientStart}, {$gradientEnd});
            }
        ";
    }

    /**
     * Get brand colors without # for use in URLs, etc.
     */
    public static function primaryColorHex(): string
    {
        return ltrim(self::primaryColor(), '#');
    }

    /**
     * Check if color is light or dark (for contrast)
     */
    public static function isLightColor(string $color): bool
    {
        $color = ltrim($color, '#');
        $r = hexdec(substr($color, 0, 2));
        $g = hexdec(substr($color, 2, 2));
        $b = hexdec(substr($color, 4, 2));

        $brightness = (($r * 299) + ($g * 587) + ($b * 114)) / 1000;

        return $brightness > 155;
    }

    /**
     * Get contrasting text color (black or white) for background
     */
    public static function contrastColor(string $backgroundColor): string
    {
        return self::isLightColor($backgroundColor) ? '#000000' : '#ffffff';
    }
}
