<?php

declare(strict_types=1);

namespace Spiral\Twig\Tests;

use Spiral\Views\ViewContext;

class TranslatorExtensionTest extends BaseTest
{
    public function defineBootloaders(): array
    {
        return [
            \Spiral\Boot\Bootloader\ConfigurationBootloader::class,
            \Spiral\Bootloader\I18nBootloader::class,
            \Spiral\Twig\Bootloader\TwigBootloader::class,
        ];
    }

    public function testTranslatorFunctionsAreExposed(): void
    {
        // No dictionaries are registered, so a missing translation falls back to the source
        // string while `{name}` placeholders are still interpolated by the translator.
        $this->assertSame(
            'Hello World|Bye World|en',
            $this->getTwig()
                ->get('extensions:trans', new ViewContext())
                ->render(['test_name' => 'World'])
        );
    }
}
