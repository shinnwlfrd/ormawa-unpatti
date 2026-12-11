<?php

namespace App\Support;

class FacultyColor
{
    /**
     * @var array<int, int> Target lightness (%) per Tailwind brand shade.
     */
    private const SHADE_LIGHTNESS = [
        50 => 95,
        100 => 89,
        200 => 76,
        300 => 63,
        400 => 54,
        500 => 46,
        600 => 39,
        700 => 32,
        800 => 25,
        900 => 19,
    ];

    /**
     * Resolve the official faculty flag color for a faculty name.
     *
     * @return array{name: string, color: string}|null
     */
    public static function forName(?string $facultyName): ?array
    {
        if ($facultyName === null || trim($facultyName) === '') {
            return null;
        }

        $normalizedName = mb_strtolower($facultyName);

        foreach (config('faculty_colors.faculties', []) as $faculty) {
            foreach ($faculty['keywords'] as $keyword) {
                if (str_contains($normalizedName, $keyword)) {
                    return [
                        'name' => $faculty['name'],
                        'color' => $faculty['color'],
                    ];
                }
            }
        }

        return null;
    }

    /**
     * Build the Tailwind brand shade scale for a faculty name.
     *
     * Shades keep the hue and saturation of the official color and only
     * vary lightness, so the 600 to 900 range stays dark enough for white
     * text and the 50 to 300 range stays light enough for tinted surfaces.
     *
     * @return array<int, string>|null Map of shade number to hex color.
     */
    public static function shadesForName(?string $facultyName): ?array
    {
        $faculty = self::forName($facultyName);

        if ($faculty === null) {
            return null;
        }

        return self::shadesForColor($faculty['color']);
    }

    /**
     * Build the Tailwind brand shade scale for a hex color.
     *
     * @return array<int, string>
     */
    public static function shadesForColor(string $hexColor): array
    {
        [$hue, $saturation] = self::hexToHsl($hexColor);

        $shades = [];
        foreach (self::SHADE_LIGHTNESS as $shade => $lightness) {
            $shades[$shade] = self::hslToHex($hue, $saturation, $lightness / 100);
        }

        return $shades;
    }

    /**
     * CSS custom properties overriding the brand tokens for this faculty.
     */
    public static function cssVariablesForName(?string $facultyName): string
    {
        $shades = self::shadesForName($facultyName);

        if ($shades === null) {
            return '';
        }

        $variables = [];
        foreach ($shades as $shade => $hex) {
            $variables[] = "--color-brand-{$shade}: {$hex};";
        }

        return implode(' ', $variables);
    }

    /**
     * @return array{0: float, 1: float} Hue (0-360) and saturation (0-1).
     */
    private static function hexToHsl(string $hexColor): array
    {
        $hexColor = ltrim($hexColor, '#');

        $r = hexdec(substr($hexColor, 0, 2)) / 255.0;
        $g = hexdec(substr($hexColor, 2, 2)) / 255.0;
        $b = hexdec(substr($hexColor, 4, 2)) / 255.0;

        $max = max($r, $g, $b);
        $min = min($r, $g, $b);
        $lightness = ($max + $min) / 2;
        $delta = $max - $min;

        if ($delta === 0.0) {
            return [0.0, 0.0];
        }

        $denominator = 1 - abs(2 * $lightness - 1);
        if ($denominator === 0.0) {
            return [0.0, 0.0];
        }

        $saturation = $delta / $denominator;

        if ($max === $r) {
            $hue = 60 * fmod(($g - $b) / $delta, 6);
        } elseif ($max === $g) {
            $hue = 60 * ((($b - $r) / $delta) + 2);
        } else {
            $hue = 60 * ((($r - $g) / $delta) + 4);
        }

        if ($hue < 0) {
            $hue += 360;
        }

        return [$hue, $saturation];
    }

    private static function hslToHex(float $hue, float $saturation, float $lightness): string
    {
        $chroma = (1 - abs(2 * $lightness - 1)) * $saturation;
        $x = $chroma * (1 - abs(fmod($hue / 60, 2) - 1));
        $m = $lightness - $chroma / 2;

        $rgb = match (true) {
            $hue < 60 => [$chroma, $x, 0.0],
            $hue < 120 => [$x, $chroma, 0.0],
            $hue < 180 => [0.0, $chroma, $x],
            $hue < 240 => [0.0, $x, $chroma],
            $hue < 300 => [$x, 0.0, $chroma],
            default => [$chroma, 0.0, $x],
        };

        $hex = sprintf(
            '#%02x%02x%02x',
            (int) round(($rgb[0] + $m) * 255),
            (int) round(($rgb[1] + $m) * 255),
            (int) round(($rgb[2] + $m) * 255)
        );

        return $hex;
    }
}
