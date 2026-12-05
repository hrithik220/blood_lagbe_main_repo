<?php

namespace Tests\Feature;

use App\View\Components\Icons;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The icon component renders an inline SVG for every icon the templates use.
 */
class IconRenderingTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_icon_map_is_generated_and_loadable(): void
    {
        $path = base_path('storage/app/icons/icons.generated.php');

        $this->assertFileExists($path, 'Run "npm run build" to generate the icon map.');

        $icons = require $path;

        $this->assertIsArray($icons);
        $this->assertNotEmpty($icons);
    }

    public function test_the_icon_map_is_not_placed_among_the_compiled_blade_views(): void
    {
        // The compiled view directory is processed by the Blade compiler. A
        // plain PHP array placed there would be mangled and break every page.
        $this->assertFileDoesNotExist(base_path('storage/framework/views/icons.generated.php'));
    }

    public function test_the_icon_component_renders_an_inline_svg(): void
    {
        $rendered = (string) Icons::svg('heart-pulse');

        $this->assertStringContainsString('<svg', $rendered);
        $this->assertStringContainsString('</svg>', $rendered);
        $this->assertStringNotContainsString('{{CLASSES}}', $rendered);
    }

    public function test_an_unknown_icon_falls_back_to_a_placeholder_instead_of_breaking(): void
    {
        $rendered = (string) Icons::svg('this-icon-does-not-exist');

        $this->assertStringContainsString('<svg', $rendered);
        $this->assertFalse(Icons::exists('this-icon-does-not-exist'));
    }

    public function test_the_landing_page_renders_icons_without_a_placeholder(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertDontSee('{{CLASSES}}', false);
        $this->assertStringContainsString('<svg', $response->getContent());
    }
}
