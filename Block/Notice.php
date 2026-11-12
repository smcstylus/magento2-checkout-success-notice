<?php
/**
 * SMCstylus_CheckoutSuccessNotice – Payment instructions on the success page.
 *
 * Magento shows the instructions of an offline payment method (bank transfer,
 * cash on delivery, any method with an "Instructions" field) in the order
 * email and in the customer account, but not on the page shown right after
 * the order. This block shows the same text there, read the way Magento reads
 * it: from the instructions kept on the order, else from the method settings
 * of the store view. Nothing is shown for methods without instructions.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-checkout-success-notice
 */

declare(strict_types=1);

namespace SMCstylus\CheckoutSuccessNotice\Block;

use Magento\Checkout\Model\Session;
use Magento\Framework\View\Element\Template;
use Magento\Framework\View\Element\Template\Context;
use Magento\Payment\Block\Info\Instructions;
use Magento\Payment\Helper\Data as PaymentHelper;

class Notice extends Template
{
    /** @var Session */
    private Session $checkoutSession;

    /** @var PaymentHelper */
    private PaymentHelper $paymentHelper;

    /** @var array{title: string, text: string}|false|null Null until read, false when there is nothing to show. */
    private $notice = null;

    /**
     * @param Context $context
     * @param Session $checkoutSession
     * @param PaymentHelper $paymentHelper
     * @param array $data
     */
    public function __construct(
        Context $context,
        Session $checkoutSession,
        PaymentHelper $paymentHelper,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->checkoutSession = $checkoutSession;
        $this->paymentHelper = $paymentHelper;
    }

    /**
     * The payment method title and its instructions for the order just placed;
     * null when the method has none.
     *
     * @return array{title: string, text: string}|null
     */
    public function getNotice(): ?array
    {
        if ($this->notice === null) {
            $this->notice = false;
            $payment = $this->checkoutSession->getLastRealOrder()->getPayment();
            if ($payment) {
                $info = $this->paymentHelper->getInfoBlock($payment, $this->getLayout());
                $text = $info instanceof Instructions ? trim((string)$info->getInstructions()) : '';
                if ($text !== '') {
                    $this->notice = ['title' => (string)$info->getMethod()->getTitle(), 'text' => $text];
                }
            }
        }

        return $this->notice ?: null;
    }
}
