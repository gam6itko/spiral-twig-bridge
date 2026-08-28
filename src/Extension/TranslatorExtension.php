<?php

declare(strict_types=1);

namespace Spiral\Twig\Extension;

use Spiral\Translator\TranslatorInterface;
use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;
use Twig\TwigFunction;

/**
 * Exposes the Spiral translator to Twig templates as a `trans` function/filter and a
 * `locale` function.
 *
 * Placeholders are interpolated with `{name}` braces, matching Spiral's translator, and an
 * optional domain may be passed to route the message into a specific bundle. A missing
 * translation falls back to the source string, so the English source doubles as the key.
 */
final class TranslatorExtension extends AbstractExtension
{
    public function __construct(
        private readonly TranslatorInterface $translator
    ) {
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('trans', $this->trans(...)),
            new TwigFunction('locale', $this->locale(...)),
        ];
    }

    public function getFilters(): array
    {
        return [
            new TwigFilter('trans', $this->trans(...)),
        ];
    }

    /**
     * @param array<string, mixed> $parameters `{name}` placeholders to interpolate
     */
    public function trans(string $id, array $parameters = [], ?string $domain = null): string
    {
        return $this->translator->trans($id, $parameters, $domain);
    }

    /**
     * Currently active locale (e.g. for a language switcher's active state).
     */
    public function locale(): string
    {
        return $this->translator->getLocale();
    }
}
