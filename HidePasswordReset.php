<?php

/**
 * Matomo - free/libre analytics platform
 *
 * @link https://matomo.org
 * @license https://www.gnu.org/licenses/gpl-3.0.html GPL v3 or later
 */

namespace Piwik\Plugins\HidePasswordReset;

use Piwik\Common;

class HidePasswordReset extends \Piwik\Plugin
{
    public function registerEvents()
    {
        return array(
            'Template.loginNav'               => 'commentOutElement',
            'AssetManager.getStylesheetFiles' => 'getStylesheetFiles',
        );
    }

    public function getStylesheetFiles(&$stylesheetFiles)
    {
        $stylesheetFiles[] = 'plugins/HidePasswordReset/stylesheets/hidePasswordReset.less';
    }

    /**
     * Before Matomo 5.4.0 the "Lost your password?" link was rendered between the
     * "top" and "bottom" loginNav events, so it is wrapped in an HTML comment.
     * Since 5.4.0 the link sits elsewhere and is hidden via the translation filter
     * and the stylesheet; the bottom event still renders the replacement message.
     */
    public function commentOutElement(&$outString, $area)
    {
        if ($area === 'top') {
            $outString = '<!--';
            return;
        }

        if ($area !== 'bottom') {
            return;
        }

        $outString = '-->';

        $settings = new SystemSettings();
        $string = Common::sanitizeInputValues((string) $settings->message->getValue());

        if (strlen($string) < 4) {
            $outString .= $string;
            return;
        }

        foreach (explode(' ', $string) as $part) {
            if (substr($part, 0, 8) === 'https://') {
                $outString .= '<a href="' . $part . '" target="_blank" rel="noopener noreferrer">' . $part . '</a> ';
            } else {
                $outString .= $part . ' ';
            }
        }
    }
}
