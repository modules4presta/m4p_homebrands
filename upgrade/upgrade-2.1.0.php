<?php

/**
 * m4p_homebrands
 *
 * @author    Modules4Presta <contact@modules4presta.io>
 * @copyright 2026 Nice Code sp. z o.o. (Modules4Presta)
 * @license   https://opensource.org/licenses/MIT MIT License
 */

declare(strict_types=1);

if (!defined('_PS_VERSION_')) {
    exit;
}

require_once dirname(__DIR__) . '/classes/M4pHomebrandsSeed.php';

/**
 * The section title and the link text become settings per language, starting from the texts shown so far.
 * The producers beyond the former limit become unticked, so the strip shows the same producers as before.
 */
function upgrade_module_2_1_0($module): bool
{
    $limit = (int) Configuration::get('M4P_HOMEBRANDS_LIMIT');
    if ($limit > 0 && !Configuration::hasKey('M4P_HOMEBRANDS_HIDDEN')) {
        $rows = Manufacturer::getManufacturers(false, (int) Configuration::get('PS_LANG_DEFAULT'), true);
        $beyond = array_map(static function (array $row): int {
            return (int) $row['id_manufacturer'];
        }, array_slice($rows, $limit));
        Configuration::updateValue('M4P_HOMEBRANDS_HIDDEN', implode(',', $beyond));
    }
    Configuration::deleteByName('M4P_HOMEBRANDS_LIMIT');
    if (!Configuration::hasKey('M4P_HOMEBRANDS_SPEED')) {
        Configuration::updateValue('M4P_HOMEBRANDS_SPEED', 'normal');
    }

    return M4pHomebrandsSeed::run();
}
