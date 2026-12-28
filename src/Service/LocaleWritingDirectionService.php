<?php

/**
 * Copyright © 2025 Studio Raz. All rights reserved.
 * See LICENSE for license details.
 */

declare(strict_types=1);

namespace SR\RTLCss\Service;

use SR\RtlCore\Service\LocaleDirection;

class LocaleWritingDirectionService
{
    public const HTML_ATTRIBUTE_DIR = 'dir';
    public const HTML_ATTRIBUTE_DIR_VALUE_RTL = 'rtl';
    public const HTML_ATTRIBUTE_DIR_VALUE_LTR = 'ltr';

    public const CSS_FILE_PATHS = [
        'css/styles-m.css',
        'css/styles-m.min.css',
        'css/styles-l.css',
        'css/styles-l.min.css',
        'css/email.css',
        'css/email-inline.css',
    ];

    public function __construct(
        private readonly LocaleDirection $localeDirection,
    ) {}

    public function getStoreViewContentDirection(): string
    {
        return $this->isStoreViewContentDirectionRtl()
            ? self::HTML_ATTRIBUTE_DIR_VALUE_RTL
            : self::HTML_ATTRIBUTE_DIR_VALUE_LTR;
    }

    public function isStoreViewContentDirectionRtl(): bool
    {
        return $this->localeDirection->isRtl();
    }

    public function isRtlLanguage(string $languageCode): bool
    {
        return $this->localeDirection->isRtl($languageCode);
    }

    public function shouldProcessFile(string $filePath): bool
    {
        return in_array($filePath, self::CSS_FILE_PATHS, true);
    }
}
