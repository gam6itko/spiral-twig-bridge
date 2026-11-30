<?php

declare(strict_types=1);

namespace Spiral\Twig\Tests;

use Spiral\Translator\TranslatorInterface;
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

    public function testMissingTranslationFallsBackToSource(): void
    {
        $this->assertSame(
            'Hello World|Bye World|en',
            $this->render(
                "{{ trans('Hello {name}', {name: n}) }}|{{ 'Bye {name}'|trans({name: n}) }}|{{ locale() }}",
                ['n' => 'World'],
            ),
        );
    }

    public function testTranslatesWithActiveLocale(): void
    {
        $this->getContainer()->get(TranslatorInterface::class)->setLocale('ru');

        $this->assertSame(
            'Привет, Мир|Привет, Мир|ru',
            $this->render(
                "{{ trans('Hello {name}', {name: n}) }}|{{ 'Hello {name}'|trans({name: n}) }}|{{ locale() }}",
                ['n' => 'Мир'],
            ),
        );
    }

    public function testDomainAndLocaleArguments(): void
    {
        $this->assertSame(
            'Здравствуйте, Мир|Привет, Мир',
            $this->render(
                "{{ 'Hello {name}'|trans({name: n}, 'custom', 'ru') }}|{{ trans('Hello {name}', {name: n}, null, 'ru') }}",
                ['n' => 'Мир'],
            ),
        );
    }

    public function testNullAndStringableIds(): void
    {
        $stringable = new class () implements \Stringable {
            public function __toString(): string
            {
                return 'Hello {name}';
            }
        };

        $this->assertSame(
            '|Hello World',
            $this->render("{{ nothing|trans }}|{{ obj|trans({name: 'World'}) }}", [
                'nothing' => null,
                'obj' => $stringable,
            ]),
        );
    }

    private function render(string $template, array $data = []): string
    {
        return $this->getTwig()
            ->getEnvironment(new ViewContext())
            ->createTemplate($template)
            ->render($data);
    }
}
