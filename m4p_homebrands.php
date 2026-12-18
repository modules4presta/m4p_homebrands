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

require_once __DIR__ . '/classes/M4pHomebrandsSeed.php';

class M4p_Homebrands extends Module
{
    private const CONFIG_HIDDEN = 'M4P_HOMEBRANDS_HIDDEN';
    private const CONFIG_SPEED = 'M4P_HOMEBRANDS_SPEED';
    private const TEXT_KEYS = ['M4P_HOMEBRANDS_TITLE', 'M4P_HOMEBRANDS_LINK_TEXT'];
    /** Strip speed in pixels per second; 0 stands still and scrolls by hand. */
    private const SPEEDS = ['still' => 0, 'slow' => 24, 'normal' => 36, 'fast' => 56];
    private const DEFAULT_SPEED = 'normal';
    private const LIST_MARKER = 'M4P_HOMEBRANDS_LIST';
    private const SHOW_FIELD = 'M4P_HOMEBRANDS_SHOW';
    private const PAGE_ID = 'm4p-homebrands';
    private const SUBMIT = 'submitM4pHomebrands';
    private const CORE_MODULE = 'm4p_core';

    public function __construct()
    {
        $this->name = 'm4p_homebrands';
        $this->tab = 'front_office_features';
        $this->version = '2.1.0';
        $this->author = 'Modules4Presta';
        $this->need_instance = 0;
        $this->bootstrap = true;

        parent::__construct();

        $this->displayName = $this->trans('Home producers', [], 'Modules.M4phomebrands.Admin');
        $this->description = $this->trans('A scrolling strip of active producer logos with a link to the producer list.', [], 'Modules.M4phomebrands.Admin');
        $this->ps_versions_compliancy = ['min' => '8.0.0', 'max' => _PS_VERSION_];
    }

    public function isUsingNewTranslationSystem(): bool
    {
        return true;
    }

    public function install(): bool
    {
        return parent::install()
            && $this->registerHook(['displayHome', 'actionFrontControllerSetMedia'])
            && Configuration::updateValue(self::CONFIG_SPEED, self::DEFAULT_SPEED)
            && M4pHomebrandsSeed::run();
    }

    public function uninstall(): bool
    {
        foreach (array_merge([self::CONFIG_HIDDEN, self::CONFIG_SPEED], self::TEXT_KEYS) as $key) {
            Configuration::deleteByName($key);
        }

        return parent::uninstall();
    }

    public function getContent(): string
    {
        $alerts = [];
        if (Tools::isSubmit(self::SUBMIT)) {
            $this->saveSettings();
            Tools::redirectAdmin($this->adminUrl(['saved' => 1]));
        }
        if (Tools::getValue('saved')) {
            $alerts[] = ['type' => 'success', 'text' => $this->trans('Settings saved.', [], 'Modules.M4phomebrands.Admin')];
        }

        $controller = $this->context->controller;
        $controller->addCSS($this->_path . 'views/css/m4p-admin.css?v=' . filemtime(__DIR__ . '/views/css/m4p-admin.css'), 'all');
        $controller->addJS($this->_path . 'views/js/m4p-admin.js?v=' . filemtime(__DIR__ . '/views/js/m4p-admin.js'));
        $this->context->smarty->assign('m4p_page', $this->adminPage($alerts));

        return $this->context->smarty->fetch(__DIR__ . '/views/templates/admin/m4p-admin/page.tpl');
    }

    private function adminUrl(array $params = []): string
    {
        return $this->context->link->getAdminLink('AdminModules', true, [], array_merge(['configure' => $this->name], $params));
    }

    private function saveSettings(): void
    {
        foreach (self::TEXT_KEYS as $key) {
            $values = [];
            foreach (Language::getIDs(false) as $idLang) {
                $values[(int) $idLang] = trim((string) Tools::getValue($key . '_' . $idLang));
            }
            Configuration::updateValue($key, $values);
        }
        $speed = (string) Tools::getValue(self::CONFIG_SPEED);
        Configuration::updateValue(self::CONFIG_SPEED, isset(self::SPEEDS[$speed]) ? $speed : self::DEFAULT_SPEED);
        // Without the marker after the list (a cut-off post) the choice of producers stays as it was.
        if (Tools::getIsset(self::LIST_MARKER)) {
            $shown = array_map('intval', array_keys(array_filter((array) Tools::getValue(self::SHOW_FIELD, []))));
            $all = array_column($this->producers(), 'id');
            Configuration::updateValue(self::CONFIG_HIDDEN, implode(',', array_diff($all, $shown)));
        }
    }

    /** @return int[] */
    private function hiddenIds(): array
    {
        return array_map('intval', array_filter(explode(',', (string) Configuration::get(self::CONFIG_HIDDEN))));
    }

    /**
     * Active producers in alphabetical order.
     *
     * @return array<int, array{id: int, name: string, link_rewrite: string, logo: string}>
     */
    private function producers(): array
    {
        return array_map(static function (array $row): array {
            $id = (int) $row['id_manufacturer'];

            return [
                'id' => $id,
                'name' => (string) $row['name'],
                'link_rewrite' => (string) ($row['link_rewrite'] ?? ''),
                'logo' => is_file(_PS_MANU_IMG_DIR_ . $id . '.jpg') ? _THEME_MANU_DIR_ . $id . '.jpg' : '',
            ];
        }, Manufacturer::getManufacturers(false, (int) $this->context->language->id, true));
    }

    /** @return array<int, array{id: int, name: string, link_rewrite: string, logo: string}> */
    private function shownProducers(): array
    {
        $hidden = $this->hiddenIds();

        return array_values(array_filter($this->producers(), static function (array $producer) use ($hidden): bool {
            return !in_array($producer['id'], $hidden, true);
        }));
    }

    private function speed(): string
    {
        $speed = (string) Configuration::get(self::CONFIG_SPEED);

        return isset(self::SPEEDS[$speed]) ? $speed : self::DEFAULT_SPEED;
    }

    /** @return array<int, string> */
    private function langValues(string $key): array
    {
        $values = [];
        foreach (Language::getIDs(false) as $idLang) {
            $values[(int) $idLang] = $this->text($key, (int) $idLang);
        }

        return $values;
    }

    /** The saved text; the starting one until the 2.1.0 upgrade has saved the texts. */
    private function text(string $key, int $idLang): string
    {
        if (!Configuration::hasKey($key, $idLang)) {
            return M4pHomebrandsSeed::text($key, (string) Language::getIsoById($idLang));
        }

        return trim((string) Configuration::get($key, $idLang));
    }

    private function adminPage(array $alerts): array
    {
        $languages = [];
        foreach (Language::getLanguages(false) as $language) {
            $languages[] = ['id' => (int) $language['id_lang'], 'iso' => (string) $language['iso_code'], 'name' => (string) $language['name']];
        }
        $enabled = Module::isEnabled($this->name);
        $repository = 'https://github.com/modules4presta/' . $this->name;

        return [
            'id' => self::PAGE_ID,
            'action' => $this->adminUrl(),
            'submit_name' => self::SUBMIT,
            'lang_id' => (int) $this->context->language->id,
            'languages' => $languages,
            'header' => [
                'logo' => $this->_path . 'views/img/brand/m4p-free.svg',
                'mark' => 'BR',
                'name' => $this->displayName,
                'purpose' => $this->trans('A strip of producer logos on the home page with a link to all producers.', [], 'Modules.M4phomebrands.Admin'),
                'version' => $this->version,
                'enabled' => $enabled,
                'status' => $enabled ? $this->trans('Enabled', [], 'Modules.M4phomebrands.Admin') : $this->trans('Disabled', [], 'Modules.M4phomebrands.Admin'),
                'update' => $this->updateState(),
                'links' => [
                    ['label' => $this->trans('Documentation', [], 'Modules.M4phomebrands.Admin'), 'url' => $repository . '#readme'],
                    ['label' => $this->trans('Changes', [], 'Modules.M4phomebrands.Admin'), 'url' => $repository . '/blob/main/CHANGELOG.md'],
                    ['label' => $this->trans('Help', [], 'Modules.M4phomebrands.Admin'), 'url' => $repository . '/issues'],
                ],
            ],
            'tiles' => $this->stateTiles(),
            'alerts' => $alerts,
            'tabs' => [
                ['id' => 'producers', 'label' => $this->trans('Producers', [], 'Modules.M4phomebrands.Admin'), 'cards' => $this->producerCards()],
                ['id' => 'heading', 'label' => $this->trans('Heading', [], 'Modules.M4phomebrands.Admin'), 'cards' => [[
                    'title' => $this->trans('Section heading', [], 'Modules.M4phomebrands.Admin'),
                    'fields' => [
                        [
                            'type' => 'ml_text', 'name' => 'M4P_HOMEBRANDS_TITLE', 'value' => $this->langValues('M4P_HOMEBRANDS_TITLE'),
                            'label' => $this->trans('Title', [], 'Modules.M4phomebrands.Admin'),
                            'help' => $this->trans('Empty: the section has no title.', [], 'Modules.M4phomebrands.Admin'),
                        ],
                        [
                            'type' => 'ml_text', 'name' => 'M4P_HOMEBRANDS_LINK_TEXT', 'value' => $this->langValues('M4P_HOMEBRANDS_LINK_TEXT'),
                            'label' => $this->trans('Text of the link to all producers', [], 'Modules.M4phomebrands.Admin'),
                            'help' => $this->trans('The link leads to the producer list of the shop. Empty: no link.', [], 'Modules.M4phomebrands.Admin'),
                        ],
                    ],
                ]]],
            ],
            'i18n' => [
                'state' => $this->trans('Module state', [], 'Modules.M4phomebrands.Admin'),
                'tasks' => $this->trans('Settings', [], 'Modules.M4phomebrands.Admin'),
                'changed' => $this->trans('Changed fields: %count%', [], 'Modules.M4phomebrands.Admin'),
                'saving' => $this->trans('Saving…', [], 'Modules.M4phomebrands.Admin'),
                'discard' => $this->trans('Discard changes', [], 'Modules.M4phomebrands.Admin'),
                'save' => $this->trans('Save changes', [], 'Modules.M4phomebrands.Admin'),
                'select_all' => $this->trans('Select all', [], 'Modules.M4phomebrands.Admin'),
                'selected' => $this->trans('Selected %checked% of %total%', [], 'Modules.M4phomebrands.Admin'),
                'field_language' => $this->trans('Field language', [], 'Modules.M4phomebrands.Admin'),
                'filled' => $this->trans('Filled in', [], 'Modules.M4phomebrands.Admin'),
                'empty' => $this->trans('Empty', [], 'Modules.M4phomebrands.Admin'),
                'empty_languages' => $this->trans('Empty languages: %count%', [], 'Modules.M4phomebrands.Admin'),
                'on' => $this->trans('Yes', [], 'Modules.M4phomebrands.Admin'),
                'off' => $this->trans('No', [], 'Modules.M4phomebrands.Admin'),
            ],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private function producerCards(): array
    {
        $hidden = $this->hiddenIds();
        $noLogo = $this->trans('no logo', [], 'Modules.M4phomebrands.Admin');
        $items = array_map(static function (array $producer) use ($hidden, $noLogo): array {
            return [
                'name' => self::SHOW_FIELD . '[' . $producer['id'] . ']',
                'label' => $producer['logo'] === '' ? $producer['name'] . ' – ' . $noLogo : $producer['name'],
                'checked' => !in_array($producer['id'], $hidden, true),
            ];
        }, $this->producers());
        $list = $items === []
            ? [[
                'type' => 'html',
                'html' => '<p class="m4p-help">' . htmlspecialchars($this->trans('The shop has no active producers. Add them in Catalog > Brands & Suppliers.', [], 'Modules.M4phomebrands.Admin'), ENT_QUOTES, 'UTF-8') . '</p>',
            ]]
            : [
                [
                    'type' => 'checklist', 'label' => $this->trans('Shown producers', [], 'Modules.M4phomebrands.Admin'), 'items' => $items, 'marker' => self::LIST_MARKER,
                    'help' => $this->trans('Shown alphabetically. A new producer shows in the strip until it is unticked here. A producer without a logo shows its name; the logo is added in Catalog > Brands & Suppliers.', [], 'Modules.M4phomebrands.Admin'),
                ],
            ];

        return [
            [
                'title' => $this->trans('Producers in the strip', [], 'Modules.M4phomebrands.Admin'),
                'fields' => $list,
            ],
            [
                'title' => $this->trans('Strip motion', [], 'Modules.M4phomebrands.Admin'),
                'fields' => [[
                    'type' => 'select', 'name' => self::CONFIG_SPEED, 'value' => $this->speed(),
                    'label' => $this->trans('Speed', [], 'Modules.M4phomebrands.Admin'),
                    'help' => $this->trans('Hovering or focusing a logo stops the strip. A visitor who has reduced motion set in the system sees a still strip.', [], 'Modules.M4phomebrands.Admin'),
                    'options' => [
                        ['value' => 'slow', 'label' => $this->trans('Slow', [], 'Modules.M4phomebrands.Admin')],
                        ['value' => 'normal', 'label' => $this->trans('Normal', [], 'Modules.M4phomebrands.Admin')],
                        ['value' => 'fast', 'label' => $this->trans('Fast', [], 'Modules.M4phomebrands.Admin')],
                        ['value' => 'still', 'label' => $this->trans('Still, scrolled by hand', [], 'Modules.M4phomebrands.Admin')],
                    ],
                ]],
            ],
        ];
    }

    /**
     * Update line of the header from m4p_core's update check; null hides it when m4p_core is not there.
     *
     * @return array{type: string, label: string, url: string}|null
     */
    private function updateState(): ?array
    {
        if (!Module::isEnabled(self::CORE_MODULE)) {
            return null;
        }
        Module::getInstanceByName(self::CORE_MODULE);
        if (!class_exists('M4pCoreUpdates')) {
            return null;
        }
        foreach (M4pCoreUpdates::components() as $row) {
            if ($row['theme'] || $row['name'] !== $this->name) {
                continue;
            }
            if ($row['state'] === M4pCoreUpdates::STATE_UPDATE) {
                return ['type' => 'info', 'label' => $this->trans('Version %version% available', ['%version%' => $row['available']], 'Modules.M4phomebrands.Admin'), 'url' => (string) $row['url']];
            }
            if ($row['state'] === M4pCoreUpdates::STATE_CURRENT) {
                return ['type' => 'success', 'label' => $this->trans('Up to date', [], 'Modules.M4phomebrands.Admin'), 'url' => ''];
            }
        }

        return ['type' => 'neutral', 'label' => $this->trans('Updates: not checked', [], 'Modules.M4phomebrands.Admin'), 'url' => ''];
    }

    /** @return array<int, array<string, mixed>> */
    private function stateTiles(): array
    {
        $all = $this->producers();
        $shown = $this->shownProducers();
        $count = count($shown);
        $withoutLogo = count(array_filter($shown, static function (array $producer): bool {
            return $producer['logo'] === '';
        }));
        $info = $this->trans('Information', [], 'Modules.M4phomebrands.Admin');
        $brandsUrl = $this->context->link->getAdminLink('AdminManufacturers');

        return [
            [
                'label' => $this->trans('Home page', [], 'Modules.M4phomebrands.Admin'),
                'value' => $count ? $this->trans('Section shown', [], 'Modules.M4phomebrands.Admin') : $this->trans('Section hidden', [], 'Modules.M4phomebrands.Admin'),
                'note' => $count ? '' : ($all === [] ? $this->trans('Add producers in the catalogue', [], 'Modules.M4phomebrands.Admin') : $this->trans('Tick at least one producer', [], 'Modules.M4phomebrands.Admin')),
                'url' => $all === [] ? $brandsUrl : '',
                'state' => $count ? 'ok' : 'warning',
                'state_label' => $count ? $this->trans('Fine', [], 'Modules.M4phomebrands.Admin') : $this->trans('The section is not shown', [], 'Modules.M4phomebrands.Admin'),
            ],
            [
                'label' => $this->trans('Producers in the strip', [], 'Modules.M4phomebrands.Admin'), 'value' => $count,
                'suffix' => $this->trans('of %total%', ['%total%' => count($all)], 'Modules.M4phomebrands.Admin'),
                'state' => $count ? 'ok' : 'empty', 'state_label' => $info,
            ],
            [
                'label' => $this->trans('Logos', [], 'Modules.M4phomebrands.Admin'),
                'value' => $count - $withoutLogo,
                'suffix' => $this->trans('of %total%', ['%total%' => $count], 'Modules.M4phomebrands.Admin'),
                'note' => $withoutLogo ? $this->trans('Add the logo to the producer', [], 'Modules.M4phomebrands.Admin') : '',
                'url' => $withoutLogo ? $brandsUrl : '',
                'state' => $withoutLogo ? 'warning' : ($count ? 'ok' : 'empty'),
                'state_label' => $withoutLogo ? $this->trans('A producer without a logo shows its name', [], 'Modules.M4phomebrands.Admin') : $info,
            ],
        ];
    }

    public function hookActionFrontControllerSetMedia(): void
    {
        if (($this->context->controller->php_self ?? '') !== 'index') {
            return;
        }
        $base = 'modules/' . $this->name . '/views/';
        $this->context->controller->registerStylesheet('m4p-homebrands', $base . 'css/front.css', [
            'media' => 'all', 'priority' => 150, 'version' => (string) filemtime(__DIR__ . '/views/css/front.css'),
        ]);
        // In the head with defer: the theme may delay bottom scripts until the first interaction.
        $this->context->controller->registerJavascript('m4p-homebrands', $base . 'js/front.js', [
            'position' => 'head', 'priority' => 150, 'attributes' => 'defer', 'version' => (string) filemtime(__DIR__ . '/views/js/front.js'),
        ]);
    }

    public function hookDisplayHome(): string
    {
        $producers = $this->shownProducers();
        if ($producers === []) {
            return '';
        }

        $link = $this->context->link;
        $idLang = (int) $this->context->language->id;
        $this->context->smarty->assign([
            'm4p_brands' => array_map(static function (array $producer) use ($link): array {
                return [
                    'name' => $producer['name'],
                    'link' => $link->getManufacturerLink($producer['id'], $producer['link_rewrite'] ?: null),
                    'logo' => $producer['logo'],
                ];
            }, $producers),
            'm4p_brands_title' => $this->text('M4P_HOMEBRANDS_TITLE', $idLang),
            'm4p_brands_link_text' => $this->text('M4P_HOMEBRANDS_LINK_TEXT', $idLang),
            'm4p_brands_all' => $link->getPageLink('manufacturer'),
            'm4p_brands_speed' => self::SPEEDS[$this->speed()],
        ]);

        return $this->display(__FILE__, 'views/templates/hook/brands.tpl');
    }
}
