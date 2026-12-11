## Changelog

- 1.0.0 Initial Release
- 1.1.0 Marketplace Tag
- 1.2.0 Fixed screenshot filenames
- 1.3.0 Fixed error upon login
- 1.3.3 Reorganized docs and implemented new marketplace webhook
- 4.3.3 Matomo 4 compatibility (just modified plugin.json)
- 5.4.0 Added Translation filter to remove Login_LostYourPassword that is presented in Matomo version >=5.4.0
- 6.0.0 Matomo 6 compatibility (requires Matomo >=6.0.0-b1,<7.0.0-b1). Uses `Piwik\DI` instead of the deprecated `DI` functions, hides the now empty "Lost your password?" link via stylesheet so it is no longer focusable, links in the login message open with `rel="noopener noreferrer"`
