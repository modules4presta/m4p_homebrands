<?php

/**
 * m4p_homebrands
 *
 * @author    Modules4Presta <contact@modules4presta.io>
 * @copyright 2026 Nice Code sp. z o.o. (Modules4Presta)
 * @license   https://opensource.org/licenses/MIT MIT License
 */

declare(strict_types=1);

/**
 * Moves the settings of a 1.x installation to the current section layout and registers the stylesheet
 * hook; settings the section no longer uses are deleted.
 */
if (!defined('_PS_VERSION_')) {
    exit;
}

function upgrade_module_2_0_0($module): bool
{
    foreach (range(1, 3) as $i) {
        Configuration::deleteByName("M4P_HB_BRAND_{$i}_ID");
    }
    Configuration::updateValue('M4P_HOMEBRANDS_LIMIT', 24);
    $module->registerHook('actionFrontControllerSetMedia');

    return true;
}
