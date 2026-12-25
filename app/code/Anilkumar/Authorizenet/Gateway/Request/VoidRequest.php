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

class VoidRequest implements BuilderInterface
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

        $lastTxnId = $payment->getLastTransId();

        return [
            'createTransactionRequest' => [
                'merchantAuthentication' => [
                    'name' => $this->config->getApiLoginId(),
                    'transactionKey' => $this->config->getTransactionKey()
                ],
                'refId' => (string)$order->getOrderIncrementId(),
                'transactionRequest' => [
                    'transactionType' => 'voidTransaction',
                    'refTransId' => (string)$lastTxnId
                ]
            ]
        ];
    }
}
