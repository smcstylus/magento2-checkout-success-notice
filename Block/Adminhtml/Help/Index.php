<?php
/**
 * SMCstylus_CheckoutSuccessNotice – Help page block.
 *
 * The manual. Content only: the shared template in SMCstylus_MainCore
 * turns these sections into the page.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-checkout-success-notice
 */

declare(strict_types=1);

namespace SMCstylus\CheckoutSuccessNotice\Block\Adminhtml\Help;

use SMCstylus\MainCore\Block\Adminhtml\AbstractHelp;

class Index extends AbstractHelp
{
    /**
     * @inheritdoc
     */
    public function getModuleSystemName(): string
    {
        return 'SMCstylus_CheckoutSuccessNotice';
    }

    /**
     * @inheritdoc
     */
    public function getIconClass(): string
    {
        return 'ri-bank-card-line';
    }

    /**
     * @inheritdoc
     */
    public function getConfigUrl(): ?string
    {
        return $this->getUrl('adminhtml/system_config/edit', ['section' => 'payment']);
    }

    /**
     * @inheritdoc
     */
    public function getAboutUrl(): ?string
    {
        return $this->getUrl('smccheckoutsuccessnotice/about/index');
    }

    /**
     * @inheritdoc
     */
    public function getDocSections(): array
    {
        return [
            [
                'id' => 'what',
                'title' => (string)__('What it shows'),
                'blocks' => [
                    ['type' => 'p', 'text' => (string)__('Offline payment methods such as Bank Transfer Payment and Cash On Delivery have an Instructions field: the account to pay into, the reference to write, when the order ships. Magento prints it in the order confirmation email and on the order page of the customer account, but not on the page the customer sees right after placing the order, where it is needed most.')],
                    ['type' => 'p', 'text' => (string)__('The module adds it there, under the order number: the payment method title in bold and the instructions below, in the theme\'s info message style.')],
                ],
            ],
            [
                'id' => 'text',
                'title' => (string)__('Where the text comes from'),
                'blocks' => [
                    ['type' => 'p', 'text' => (string)__('The text is read the way Magento reads it for the email: the instructions kept on the order when it was placed, else the Instructions field of the method for that store view. Edit it with the Configure button above (Stores > Configuration > Sales > Payment Methods): at the end of the page, after the PayPal and Braintree blocks, open Other Payment Methods, then the method (Bank Transfer Payment, Cash On Delivery Payment), and fill in Instructions. Switch the scope, top left, to the store view of each language and clear Use Website, so each language gets its own text.')],
                    ['type' => 'ul', 'items' => [
                        (string)__('A method without instructions (card, PayPal, Braintree...) shows nothing extra.'),
                        (string)__('Line breaks in the field are kept; HTML is shown as text, as in the email.'),
                        (string)__('Changing the field later does not change orders already placed: they keep the text they were placed with.'),
                    ]],
                ],
            ],
            [
                'id' => 'install',
                'title' => (string)__('Install and check'),
                'blocks' => [
                    ['type' => 'code', 'text' => "php bin/magento module:enable SMCstylus_CheckoutSuccessNotice\nphp bin/magento setup:upgrade\nphp bin/magento setup:di:compile   # production mode\nphp bin/magento cache:flush"],
                    ['type' => 'p', 'text' => (string)__('Then place an order with a method that has instructions. The success page shows them under the order number.')],
                ],
            ],
            [
                'id' => 'trouble',
                'title' => (string)__('Troubleshooting'),
                'blocks' => [
                    ['type' => 'table', 'head' => [(string)__('Symptom'), (string)__('Cause and fix')], 'rows' => [
                        [(string)__('Nothing shows after a bank transfer order'), (string)__('The Instructions field is empty for that store view. Fill it in under Other Payment Methods, with the scope switched to that store view.')],
                        [(string)__('The text shows twice'), (string)__('Another module or the theme prints the instructions too. Turn that one off.')],
                    ]],
                ],
            ],
        ];
    }
}
