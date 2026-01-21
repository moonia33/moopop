<?php

if (!defined('_PS_VERSION_')) {
    exit;
}

class Moopop extends Module
{
    public function __construct()
    {
        $this->name = 'moopop';
        $this->tab = 'front_office_features';
        $this->version = '1.0.0';
        $this->author = 'moonia';
        $this->need_instance = 0;

        $this->bootstrap = true;

        parent::__construct();

        $this->displayName = $this->l('mooPop');
        $this->description = $this->l('Popup contact form button and modal.');

        $this->ps_versions_compliancy = ['min' => '8.1.0', 'max' => _PS_VERSION_];
    }

    public function install()
    {
        if (!parent::install()) {
            return false;
        }

        if (!Hook::getIdByName('displayMooPopButton')) {
            $hook = new Hook();
            $hook->name = 'displayMooPopButton';
            $hook->title = 'displayMooPopButton';
            $hook->position = true;
            $hook->add();
        }

        if (!Hook::getIdByName('displayMooPopModal')) {
            $hook = new Hook();
            $hook->name = 'displayMooPopModal';
            $hook->title = 'displayMooPopModal';
            $hook->position = true;
            $hook->add();
        }

        return $this->registerHook('displayHeader')
            && $this->registerHook('displayMooPopButton')
            && $this->registerHook('displayMooPopModal');
    }

    public function uninstall()
    {
        return parent::uninstall();
    }

    public function hookDisplayHeader($params)
    {
        $this->context->controller->registerJavascript(
            'module-' . $this->name,
            'modules/' . $this->name . '/views/js/moopop.js',
            ['position' => 'bottom', 'priority' => 150]
        );

        $this->context->controller->registerStylesheet(
            'module-' . $this->name,
            'modules/' . $this->name . '/views/css/moopop.css',
            ['media' => 'all', 'priority' => 150]
        );

        Media::addJsDef([
            'moopop' => [
                'ajaxUrl' => $this->context->link->getModuleLink($this->name, 'ajax'),
                'token' => Tools::getToken(false),
            ],
        ]);
    }

    public function hookDisplayMooPopButton($params)
    {
        $label = isset($params['label']) ? (string) $params['label'] : $this->l('Contact');
        $sourceLabel = isset($params['source_label']) ? (string) $params['source_label'] : '';
        $sourceUrl = isset($params['source_url']) ? (string) $params['source_url'] : '';

        $this->context->smarty->assign([
            'moopop_label' => $label,
            'moopop_source_label' => $sourceLabel,
            'moopop_source_url' => $sourceUrl,
        ]);

        return $this->display(__FILE__, 'views/templates/hook/button.tpl');
    }

    public function hookDisplayMooPopModal($params)
    {
        $this->context->smarty->assign([
            'moopop_token' => Tools::getToken(false),
        ]);

        return $this->display(__FILE__, 'views/templates/hook/modal.tpl');
    }
}
