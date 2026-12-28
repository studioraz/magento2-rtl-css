<?php

/**
 * Copyright © 2026 Studio Raz. All rights reserved.
 * See LICENSE for license details.
 */

declare(strict_types=1);

namespace SR\RTLCss\Test\Unit\Model\Css\Processor;

use Magento\Framework\Locale\ResolverInterface;
use Magento\Framework\View\Asset\File;
use Magento\Framework\View\Asset\File\FallbackContext;
use Magento\Framework\View\Asset\PreProcessor\Chain;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use SR\RtlCore\Api\CssFlipperInterface;
use SR\RtlCore\Service\LocaleDirection;
use SR\RTLCss\Model\Css\Processor\RtlCssPreprocessor;
use SR\RTLCss\Service\LocaleWritingDirectionService;

class RtlCssPreprocessorTest extends TestCase
{
    #[DataProvider('assets')]
    public function testFlipsOnlyRtlStorefrontFiles(string $area, string $locale, string $file, string $expected): void
    {
        $context = $this->createMock(FallbackContext::class);
        $context->method('getAreaCode')->willReturn($area);
        $context->method('getLocale')->willReturn($locale);
        $asset = $this->createMock(File::class);
        $asset->method('getContext')->willReturn($context);
        $asset->method('getContentType')->willReturn('css');
        $asset->method('getFilePath')->willReturn($file);
        $flipper = $this->createMock(CssFlipperInterface::class);
        $flipper->method('flip')->with('source')->willReturn('flipped');
        $direction = new LocaleWritingDirectionService(
            new LocaleDirection($this->createMock(ResolverInterface::class)),
        );
        $chain = new Chain($asset, 'source', 'css', $file);

        (new RtlCssPreprocessor($flipper, $direction))->process($chain);

        self::assertSame($expected, $chain->getContent());
    }

    public static function assets(): array
    {
        return [
            'Hebrew storefront' => ['frontend', 'he_IL', 'css/styles-m.css', 'flipped'],
            'Hebrew minified' => ['frontend', 'he_IL', 'css/styles-l.min.css', 'flipped'],
            'Hebrew email' => ['frontend', 'he_IL', 'css/email-inline.css', 'flipped'],
            'Arabic outside the old list' => ['frontend', 'ar_AE', 'css/styles-m.css', 'flipped'],
            'English storefront' => ['frontend', 'en_US', 'css/styles-m.css', 'source'],
            'Hebrew admin' => ['adminhtml', 'he_IL', 'css/styles-m.css', 'source'],
            'other stylesheet' => ['frontend', 'he_IL', 'css/styles.css', 'source'],
        ];
    }
}
