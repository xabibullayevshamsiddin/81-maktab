<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ForceDarkOptOutTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_and_assets_prevent_browser_auto_dark_override(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('<meta name="color-scheme" content="light dark" />', false)
            ->assertSee('<meta name="supported-color-schemes" content="light dark" />', false)
            ->assertSee('<meta name="darkreader-lock" />', false)
            ->assertSee("var scheme = isDark ? 'only dark' : 'only light';", false);

        $themeInit = (string) file_get_contents(public_path('temp/js/theme-init.js'));
        $this->assertStringContainsString('document.body.style.colorScheme = scheme;', $themeInit);
        $this->assertStringContainsString("const scheme = isDark ? 'only dark' : 'only light';", $themeInit);
        // Samsung Internet: ildiz va meta doim "light dark" qoladi, JS ularni almashtirmaydi.
        $publicLayout = (string) file_get_contents(public_path('temp/js/public-layout.js'));
        foreach ([$themeInit, $publicLayout] as $js) {
            $this->assertStringNotContainsString('documentElement.style.colorScheme', $js);
            $this->assertStringNotContainsString('meta[name="color-scheme"]', $js);
        }

        $styleCss = (string) file_get_contents(public_path('temp/css/style.css'));
        $this->assertStringContainsString('color-scheme: light dark !important;', $styleCss);
        $this->assertStringContainsString('color-scheme: only light !important;', $styleCss);
        $this->assertStringContainsString('color-scheme: only dark !important;', $styleCss);

        $adminCss = (string) file_get_contents(public_path('temp/css/extracted-admin.css'));
        $this->assertStringContainsString('color-scheme: light dark !important;', $adminCss);
        $this->assertStringContainsString('color-scheme: only light !important;', $adminCss);
        $this->assertStringContainsString('color-scheme: only dark !important;', $adminCss);

        $manifestPath = public_path('build/manifest.json');
        $this->assertFileExists($manifestPath);
        $manifest = json_decode((string) file_get_contents($manifestPath), true);
        $builtCssFile = $manifest['resources/css/app.css']['file'] ?? null;
        $this->assertNotNull($builtCssFile);
        $builtCss = (string) file_get_contents(public_path('build/' . $builtCssFile));
        $this->assertStringNotContainsString('prefers-color-scheme:dark', str_replace(' ', '', $builtCss));
    }
}
