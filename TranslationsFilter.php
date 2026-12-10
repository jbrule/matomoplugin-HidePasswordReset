<?php

/**
 * Matomo - free/libre analytics platform
 *
 * @link https://matomo.org
 * @license https://www.gnu.org/licenses/gpl-3.0.html GPL v3 or later
 */

namespace Piwik\Plugins\HidePasswordReset;

use Piwik\Translation\Loader\JsonFileLoader;

/**
 * Blanks the Login_LostYourPassword translation so the "Lost your password?" link
 * (shown next to "Remember me" since Matomo 5.4.0) has no visible text.
 */
class TranslationsFilter extends JsonFileLoader
{
    public function load($language, array $directories)
    {
        $translations = parent::load($language, $directories);

        if (isset($translations['Login']) && is_array($translations['Login'])) {
            $translations['Login']['LostYourPassword'] = '';
        }

        return $translations;
    }
}
