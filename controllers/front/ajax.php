<?php

class MoopopAjaxModuleFrontController extends ModuleFrontController
{
    public $ssl = true;

    private function respond(array $payload, int $statusCode = 200)
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        die(json_encode($payload));
    }

    public function postProcess()
    {
        try {
            if (!Tools::isSubmit('token') || Tools::getValue('token') !== Tools::getToken(false)) {
                $this->respond([
                    'success' => false,
                    'message' => $this->module->l('Invalid token.', 'ajax'),
                ], 403);
            }

            $name = trim((string) Tools::getValue('name'));
            $email = trim((string) Tools::getValue('email'));
            $phone = trim((string) Tools::getValue('phone'));
            $message = trim((string) Tools::getValue('message'));
            $gdpr = (bool) Tools::getValue('gdpr');

            // Honeypot field should stay empty
            $website = trim((string) Tools::getValue('website'));
            if ($website !== '') {
                $this->respond([
                    'success' => true,
                ]);
            }

            if ($email === '' || !Validate::isEmail($email)) {
                $this->respond([
                    'success' => false,
                    'message' => $this->module->l('Please enter a valid email.', 'ajax'),
                ], 400);
            }

            if ($message === '') {
                $this->respond([
                    'success' => false,
                    'message' => $this->module->l('Message is required.', 'ajax'),
                ], 400);
            }

            if (!$gdpr) {
                $this->respond([
                    'success' => false,
                    'message' => $this->module->l('Consent is required.', 'ajax'),
                ], 400);
            }

            $sourceLabel = trim((string) Tools::getValue('source_label'));
            $sourceUrl = trim((string) Tools::getValue('source_url'));

            $idLang = (int) $this->context->language->id;
            $idShop = (int) $this->context->shop->id;

            $to = (string) Configuration::get('PS_SHOP_EMAIL', null, null, $idShop);
            $toName = (string) Configuration::get('PS_SHOP_NAME', null, null, $idShop);

            $templateVars = [
                '{name}' => $name,
                '{email}' => $email,
                '{phone}' => $phone,
                '{message}' => Tools::safeOutput($message),
                '{message_html}' => nl2br(Tools::safeOutput($message)),
                '{source_label}' => $sourceLabel,
                '{source_url}' => $sourceUrl,
                '{shop_name}' => $toName,
            ];

            $subject = $this->module->l('New contact request', 'ajax');

            $sent = Mail::Send(
                $idLang,
                'moopop_contact',
                $subject,
                $templateVars,
                $to,
                $toName,
                null,
                null,
                null,
                null,
                _PS_MODULE_DIR_ . $this->module->name . '/mails/',
                false,
                $idShop,
                null,
                $email,
                $name
            );

            if (!$sent) {
                $this->respond([
                    'success' => false,
                    'message' => $this->module->l('Failed to send email.', 'ajax'),
                ], 500);
            }

            $this->respond([
                'success' => true,
                'message' => $this->module->l('Message sent.', 'ajax'),
            ]);
        } catch (Throwable $e) {
            $this->respond([
                'success' => false,
                'message' => $this->module->l('Unexpected error.', 'ajax'),
            ], 500);
        }
    }
}
