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

/**
 * The starting heading and link text: Polish for a Polish language, English for every other one.
 * A language that already has a text keeps it.
 */
class M4pHomebrandsSeed
{
    private const TEXTS = [
        'pl' => ['M4P_HOMEBRANDS_TITLE' => 'Producenci', 'M4P_HOMEBRANDS_LINK_TEXT' => 'Wszyscy producenci'],
        'en' => ['M4P_HOMEBRANDS_TITLE' => 'Producers', 'M4P_HOMEBRANDS_LINK_TEXT' => 'All producers'],
    ];

    /** The starting text of a key for a language ISO code. */
    public static function text(string $key, string $iso): string
    {
        return self::TEXTS[$iso === 'pl' ? 'pl' : 'en'][$key] ?? '';
    }

    /** @return bool false when a setting could not be saved */
    public static function run(): bool
    {
        $languages = Language::getLanguages(false);
        foreach (array_keys(self::TEXTS['en']) as $key) {
            $values = [];
            foreach ($languages as $language) {
                $idLang = (int) $language['id_lang'];
                $current = (string) Configuration::get($key, $idLang);
                $values[$idLang] = $current !== '' ? $current : self::text($key, (string) $language['iso_code']);
            }
            if (!Configuration::updateValue($key, $values)) {
                return false;
            }
        }

        return true;
    }
}
