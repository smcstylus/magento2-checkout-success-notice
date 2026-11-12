<?php
/**
 * SMCstylus_CheckoutSuccessNotice – About page block.
 *
 * What the module shows, for which payment methods, and how to set it up.
 * Everything else comes from SMCstylus_MainCore.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-checkout-success-notice
 */

declare(strict_types=1);

namespace SMCstylus\CheckoutSuccessNotice\Block\Adminhtml\About;

use SMCstylus\MainCore\Block\Adminhtml\AbstractAbout;

class Index extends AbstractAbout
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
     * Payment Methods, where each method's Instructions field is.
     *
     * @return string|null
     */
    public function getConfigUrl(): ?string
    {
        return $this->getUrl('adminhtml/system_config/edit', ['section' => 'payment']);
    }

    /**
     * @inheritdoc
     */
    public function getHelpUrl(): ?string
    {
        return $this->getUrl('smccheckoutsuccessnotice/help/index');
    }

    /**
     * @inheritdoc
     */
    public function getCapabilityGroups(): array
    {
        return [
            [
                'label' => (string)__('What it does'),
                'items' => [
                    ['icon' => 'ri-bank-card-line', 'title' => (string)__('Instructions after the order'), 'text' => (string)__('The page shown right after the order gets the payment method title and its instructions, as the order email and the customer account already show them.')],
                    ['icon' => 'ri-translate-2', 'title' => (string)__('Text you already have'), 'text' => (string)__('The text is the Instructions field of the payment method, per store view. One place to edit it for the page, the email and the account.')],
                    ['icon' => 'ri-eye-off-line', 'title' => (string)__('Only where needed'), 'text' => (string)__('Card, PayPal and other methods without instructions show nothing extra.')],
                ],
            ],
        ];
    }

    /**
     * @inheritdoc
     */
    public function getSetupSteps(): array
    {
        return [
            [
                'title' => (string)__('Install'),
                'text' => (string)__('Run setup:upgrade, then setup:di:compile in production mode. Nothing to configure in the module.'),
            ],
            [
                'title' => (string)__('Write the instructions'),
                'text' => (string)__('Configure (Stores > Configuration > Sales > Payment Methods), then at the end of the page open Other Payment Methods > Bank Transfer Payment (or Cash On Delivery Payment) > Instructions. Switch the scope, top left, to the store view of each language and clear Use Website.'),
            ],
            [
                'title' => (string)__('Check'),
                'text' => (string)__('Place an order with that payment method: the success page shows the method title and the instructions under the order number.'),
            ],
        ];
    }
}
