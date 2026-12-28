<?php

declare(strict_types=1);

/**
 * Copyright © 2025 Studio Raz. All rights reserved.
 * See LICENSE for license details.
 */

namespace SR\RTLCss\Model\Css\Processor;

use Magento\Framework\View\Asset\ContextInterface;
use Magento\Framework\View\Asset\PreProcessor\Chain;
use Magento\Framework\View\Asset\PreProcessorInterface;
use SR\RtlCore\Api\CssFlipperInterface;
use SR\RTLCss\Service\LocaleWritingDirectionService;

class RtlCssPreprocessor implements PreProcessorInterface
{
    /**
     * @param CssFlipperInterface $cssFlipper
     * @param LocaleWritingDirectionService $localeWritingDirectionService
     */
    public function __construct(
        private CssFlipperInterface $cssFlipper,
        private LocaleWritingDirectionService $localeWritingDirectionService,
    ) {}

    /**
     * @param Chain $chain
     *
     * @return void
     */
    public function process(Chain $chain): void
    {
        /**
         * context
         * 'baseUrl' => 'https://ddev-magento2.ddev.site/static/version1697963378/',
         * 'baseDir' => 'static',
         * 'path' => 'frontend/Magento/luma/en_US',
         * 'area' => 'frontend',
         * 'theme' => 'Magento/luma',
         * 'locale' => 'en_US',
         *
         */

        /**
         * asset
         *  filePath => css/styles-m.css
         *  module => ""
         *  contentType => "css"
         *  context =>
         *  source =>
         *  resolvedFile =>
         *  minification =>
         *  sourceContentType =>
         */

        // $chain->getTargetAssetPath() => frontend/Magento/luma/en_US/css/styles-m.css
        // $chain->getAsset()->getFilePath() => css/styles-m.css
        // $chain->getAsset()->getContext()->getLocale() => en_US
        // $chain->getAsset()->getContext()->getAreaCode() => frontend

        /** @var  ContextInterface $context */
        $asset = $chain->getAsset();
        $context = $asset->getContext();

        if ($this->shouldProcessFile($context, $asset->getFilePath())) {
            $chain->setContent($this->cssFlipper->flip((string) $chain->getContent()));
        }
    }

    /**
     * Determines if the current asset should be processed for RTL.
     *
     * @param ContextInterface $context
     * @param string $cssFilePath
     * @return bool
     */
    public function shouldProcessFile(ContextInterface $context, string $cssFilePath): bool
    {
        return (
            $context->getAreaCode() === 'frontend'
            && $this->localeWritingDirectionService->isRtlLanguage($context->getLocale())
            && $this->localeWritingDirectionService->shouldProcessFile($cssFilePath)
        );
    }
}
