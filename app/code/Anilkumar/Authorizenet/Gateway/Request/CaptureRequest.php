<?php
/**
 * Anilkumar Authorize.Net Payment Gateway Extension
 *
 * @category    Anilkumar
 * @package     Anilkumar_Authorizenet
 * @author      Anil Kumar
 */

namespace Anilkumar\Authorizenet\Gateway\Request;

use Magento\Payment\Gateway\Data\PaymentDataObjectInterface;
use Magento\Payment\Gateway\Request\BuilderInterface;
use Anilkumar\Authorizenet\Gateway\Config\Config;

class CaptureRequest implements BuilderInterface
{
    /**
     * @var Config
     */
    private $config;

    /**
     * @param Config $config
     */
    public function __construct(
        Config $config
    ) {
        $this->config = $config;
    }

    /**
     * Builds ENV request
     *
     * @param array $buildSubject
     * @return array
     */
    public function build(array $buildSubject): array
    {
        if (!isset($buildSubject['payment']) || !$buildSubject['payment'] instanceof PaymentDataObjectInterface) {
            throw new \InvalidArgumentException('Payment data object should be provided');
        }

        /** @var PaymentDataObjectInterface $paymentDO */
        $paymentDO = $buildSubject['payment'];
        $order = $paymentDO->getOrder();
        $payment = $paymentDO->getPayment();

        $amount = sprintf('%.2f', $buildSubject['amount'] ?? $order->getGrandTotalAmount());
        $lastTxnId = $payment->getLastTransId();

        $merchantAuth = [
            'name' => $this->config->getApiLoginId(),
            'transactionKey' => $this->config->getTransactionKey()
        ];

        // If there is an existing authorization transaction ID, execute priorAuthCaptureTransaction
        if (!empty($lastTxnId)) {
            return [
                'createTransactionRequest' => [
                    'merchantAuthentication' => $merchantAuth,
                    'refId' => (string)$order->getOrderIncrementId(),
                    'transactionRequest' => [
                        'transactionType' => 'priorAuthCaptureTransaction',
                        'amount' => (string)$amount,
                        'refTransId' => (string)$lastTxnId
                    ]
                ]
            ];
        }

        // Otherwise execute direct authCaptureTransaction (Authorize & Capture on checkout)
        $billingAddress = $order->getBillingAddress();
        $ccNumber = $payment->getAdditionalInformation('cc_number') ?: $payment->getCcNumber();
        $ccExpMonth = sprintf('%02d', (int)($payment->getAdditionalInformation('cc_exp_month') ?: $payment->getCcExpMonth()));
        $ccExpYear = $payment->getAdditionalInformation('cc_exp_year') ?: $payment->getCcExpYear();
        $ccCid = $payment->getAdditionalInformation('cc_cid') ?: $payment->getCcCid();

        $expirationDate = strlen((string)$ccExpYear) === 4
            ? $ccExpYear . '-' . $ccExpMonth
            : '20' . $ccExpYear . '-' . $ccExpMonth;

        return [
            'createTransactionRequest' => [
                'merchantAuthentication' => $merchantAuth,
                'refId' => (string)$order->getOrderIncrementId(),
                'transactionRequest' => [
                    'transactionType' => 'authCaptureTransaction',
                    'amount' => (string)$amount,
                    'payment' => [
                        'creditCard' => [
                            'cardNumber' => preg_replace('/\D/', '', (string)$ccNumber),
                            'expirationDate' => $expirationDate,
                            'cardCode' => (string)$ccCid
                        ]
                    ],
                    'order' => [
                        'invoiceNumber' => (string)$order->getOrderIncrementId(),
                        'description' => 'Magento 2 Order #' . $order->getOrderIncrementId()
                    ],
                    'customer' => [
                        'email' => (string)$billingAddress->getEmail()
                    ],
                    'billTo' => [
                        'firstName' => (string)$billingAddress->getFirstname(),
                        'lastName' => (string)$billingAddress->getLastname(),
                        'company' => (string)$billingAddress->getCompany(),
                        'address' => (string)$billingAddress->getStreetLine1(),
                        'city' => (string)$billingAddress->getCity(),
                        'state' => (string)$billingAddress->getRegionCode(),
                        'zip' => (string)$billingAddress->getPostcode(),
                        'country' => (string)$billingAddress->getCountryId()
                    ],
                    'customerIP' => (string)$order->getRemoteIp()
                ]
            ]
        ];
    }
}
