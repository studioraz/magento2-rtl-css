# Changelog

## [2.0.0](https://github.com/studioraz/magento2-rtl-css/compare/1.7.0...2.0.0) (2026-12-28)


### ⚠ BREAKING CHANGES

* `RtlCssHandler` and `LocaleWritingDirectionService::RTL_LANGUAGES` are removed, `.rtlcss.json` is no longer read, and `studioraz/magento2-rtl-core` is required. Redeploy static content after upgrading.

### Features

* use the shared RTL engine ([#17](https://github.com/studioraz/magento2-rtl-css/issues/17)) ([662c0d3](https://github.com/studioraz/magento2-rtl-css/commit/662c0d35e7e586a2b72e176448ac2d9bc7f693c8))
