<?php
/**
 * Anilkumar Authorize.Net Payment Gateway Extension
 *
 * @category    Anilkumar
 * @package     Anilkumar_Authorizenet
 * @author      Anil Kumar
 */

namespace Anilkumar\Authorizenet\Gateway\Response;

use Magento\Payment\Gateway\Data\PaymentDataObjectInterface;
use Magento\Payment\Gateway\Response\HandlerInterface;
use Magento\Sales\Model\Order\Payment;

class ResponseHandler implements HandlerInterface
{
    /**
     * Handles response
     *
     * @param array $handlingSubject
     * @param array $response
     * @return void
     */
    public function handle(array $handlingSubject, array $response): void
    {
        if (!isset($handlingSubject['payment']) || !$handlingSubject['payment'] instanceof PaymentDataObjectInterface) {
            throw new \InvalidArgumentException('Payment data object should be provided');
        }

        /** @var PaymentDataObjectInterface $paymentDO */
        $paymentDO = $handlingSubject['payment'];
        /** @var Payment $payment */
        $payment = $paymentDO->getPayment();

        $txnResponse = $response['transactionResponse'] ?? [];
        $transId = $txnResponse['transId'] ?? ($response['transId'] ?? null);

        if ($transId) {
            $payment->setTransactionId($transId);
            $payment->setLastTransId($transId);

            if (isset($txnResponse['authCode'])) {
                $payment->setAdditionalInformation('auth_code', $txnResponse['authCode']);
            }
            if (isset($txnResponse['accountNumber'])) {
                $payment->setAdditionalInformation('last4', substr($txnResponse['accountNumber'], -4));
            }
            if (isset($txnResponse['accountType'])) {
                $payment->setAdditionalInformation('cc_type', $txnResponse['accountType']);
            }
            if (isset($txnResponse['avsResultCode'])) {
                $payment->setAdditionalInformation('avs_result', $txnResponse['avsResultCode']);
            }
            if (isset($txnResponse['cvvResultCode'])) {
                $payment->setAdditionalInformation('cvv_result', $txnResponse['cvvResultCode']);
            }

            // Set transaction closed status based on operation
            $payment->setIsTransactionClosed(false);
            $payment->setShouldCloseParentTransaction(false);
        }
    }
}
