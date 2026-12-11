<?php

namespace Tests\Unit\Support;

use App\Support\FacultyColor;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class FacultyColorTest extends TestCase
{
    #[Test]
    public function test_official_flag_colors_are_resolved_by_faculty_name(): void
    {
        $this->assertSame('#FF0000', FacultyColor::forName('Fakultas Hukum')['color']);
        $this->assertSame('#BF00FE', FacultyColor::forName('Fakultas Keguruan dan Ilmu Pendidikan')['color']);
        $this->assertSame('#32CD32', FacultyColor::forName('Fakultas Ekonomi dan Bisnis')['color']);
        $this->assertSame('#008000', FacultyColor::forName('Fakultas Pertanian')['color']);
        $this->assertSame('#01008E', FacultyColor::forName('Fakultas Teknik')['color']);
        $this->assertSame('#0000CE', FacultyColor::forName('Fakultas Perikanan dan Ilmu Kelautan')['color']);
        $this->assertSame('#FF8B00', FacultyColor::forName('Fakultas Sains dan Teknologi')['color']);
        $this->assertSame('#FF8B00', FacultyColor::forName('Fakultas MIPA')['color']);
        $this->assertSame('#FFC400', FacultyColor::forName('Fakultas Ilmu Sosial dan Ilmu Politik')['color']);
        $this->assertSame('#FFFFFF', FacultyColor::forName('Fakultas Kedokteran')['color']);
        $this->assertSame('#00BFFF', FacultyColor::forName('Pascasarjana')['color']);
    }

    #[Test]
    public function test_shade_scale_darkens_the_base_color_for_text_use(): void
    {
        $shades = FacultyColor::shadesForName('Fakultas Hukum');

        $this->assertNotNull($shades);
        $this->assertArrayHasKey(50, $shades);
        $this->assertArrayHasKey(700, $shades);
        $this->assertArrayHasKey(900, $shades);
        $this->assertNotSame('#FF0000', $shades[700]);

        $red700 = hexdec(substr($shades[700], 1, 2));
        $green700 = hexdec(substr($shades[700], 3, 2));
        $blue700 = hexdec(substr($shades[700], 5, 2));
        $this->assertGreaterThan($green700, $red700);
        $this->assertGreaterThan($blue700, $red700);
    }

    #[Test]
    public function test_white_faculty_color_produces_grey_shades(): void
    {
        $shades = FacultyColor::shadesForName('Fakultas Kedokteran');

        $this->assertNotNull($shades);
        $hex = $shades[700];
        $this->assertSame(substr($hex, 1, 2), substr($hex, 3, 2));
        $this->assertSame(substr($hex, 3, 2), substr($hex, 5, 2));
    }

    #[Test]
    public function test_unknown_or_empty_faculty_resolves_to_null(): void
    {
        $this->assertNull(FacultyColor::forName('Fakultas Tidak Dikenal'));
        $this->assertNull(FacultyColor::forName(null));
        $this->assertNull(FacultyColor::forName(''));
        $this->assertSame('', FacultyColor::cssVariablesForName(null));
    }

    #[Test]
    public function test_css_variables_contain_the_brand_scale(): void
    {
        $css = FacultyColor::cssVariablesForName('Fakultas Teknik');

        $this->assertStringContainsString('--color-brand-700:', $css);
        $this->assertStringContainsString('--color-brand-100:', $css);
    }
}
