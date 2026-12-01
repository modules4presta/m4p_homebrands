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

class M4p_Homebrands extends Module
{
    private const CONFIG_LIMIT = 'M4P_HOMEBRANDS_LIMIT';
    private const DEFAULT_LIMIT = 24;

    public function __construct()
    {
        $this->name = 'm4p_homebrands';
        $this->tab = 'front_office_features';
        $this->version = '2.0.0';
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
            && Configuration::updateValue(self::CONFIG_LIMIT, self::DEFAULT_LIMIT);
    }

    public function uninstall(): bool
    {
        return Configuration::deleteByName(self::CONFIG_LIMIT) && parent::uninstall();
    }

    public function getContent(): string
    {
        $output = '';
        if (Tools::isSubmit('submitM4pHomebrands')) {
            $limit = (int) Tools::getValue(self::CONFIG_LIMIT);
            if ($limit < 1) {
                $output .= $this->displayError($this->trans('Enter a number greater than zero.', [], 'Modules.M4phomebrands.Admin'));
            } else {
                Configuration::updateValue(self::CONFIG_LIMIT, $limit);
                $output .= $this->displayConfirmation($this->trans('Settings saved.', [], 'Modules.M4phomebrands.Admin'));
            }
        }

        $helper = new HelperForm();
        $helper->module = $this;
        $helper->default_form_language = (int) $this->context->language->id;
        $helper->submit_action = 'submitM4pHomebrands';
        $helper->currentIndex = $this->context->link->getAdminLink('AdminModules', false)
            . '&configure=' . $this->name . '&tab_module=' . $this->tab . '&module_name=' . $this->name;
        $helper->token = Tools::getAdminTokenLite('AdminModules');
        $helper->tpl_vars['fields_value'][self::CONFIG_LIMIT] = (int) Configuration::get(self::CONFIG_LIMIT) ?: self::DEFAULT_LIMIT;

        return $output . $helper->generateForm([[
            'form' => [
                'legend' => ['title' => $this->trans('Settings', [], 'Modules.M4phomebrands.Admin'), 'icon' => 'icon-cogs'],
                'input' => [[
                    'type' => 'text', 'name' => self::CONFIG_LIMIT, 'class' => 'fixed-width-sm',
                    'label' => $this->trans('Most producers in the strip', [], 'Modules.M4phomebrands.Admin'),
                    'desc' => $this->trans('The strip shows active producers alphabetically. Logos are set in Catalog → Brands & Suppliers; without a logo the name shows.', [], 'Modules.M4phomebrands.Admin'),
                ]],
                'submit' => ['title' => $this->trans('Save', [], 'Modules.M4phomebrands.Admin')],
            ],
        ]]);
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
        $limit = (int) Configuration::get(self::CONFIG_LIMIT) ?: self::DEFAULT_LIMIT;
        $rows = array_slice(Manufacturer::getManufacturers(false, (int) $this->context->language->id, true), 0, $limit);
        if ($rows === []) {
            return '';
        }

        $link = $this->context->link;
        $brands = array_map(fn (array $row): array => [
            'name' => $row['name'],
            'link' => $link->getManufacturerLink((int) $row['id_manufacturer'], $row['link_rewrite'] ?? null),
            'logo' => is_file(_PS_MANU_IMG_DIR_ . (int) $row['id_manufacturer'] . '.jpg')
                ? _THEME_MANU_DIR_ . (int) $row['id_manufacturer'] . '.jpg'
                : '',
        ], $rows);

        $this->context->smarty->assign([
            'm4p_brands' => $brands,
            'm4p_brands_all' => $link->getPageLink('manufacturer'),
        ]);

        return $this->display(__FILE__, 'views/templates/hook/brands.tpl');
    }
}
