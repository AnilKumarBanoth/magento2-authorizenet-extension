<?php
/**
 * Anilkumar Authorize.Net Payment Gateway Extension
 *
 * @category    Anilkumar
 * @package     Anilkumar_Authorizenet
 * @author      Anil Kumar
 */

namespace Anilkumar\Authorizenet\Gateway\Validator;

use Magento\Payment\Gateway\Validator\AbstractValidator;
use Magento\Payment\Gateway\Validator\ResultInterface;

class ResponseValidator extends AbstractValidator
{
    const APPROVED_RESPONSE_CODE = '1';

    /**
     * Performs validation of gateway response
     *
     * @param array $validationSubject
     * @return ResultInterface
     */
    public function validate(array $validationSubject): ResultInterface
    {
        $response = $validationSubject['response'] ?? [];

        $isValid = false;
        $errorMessages = [];

        $resultCode = $response['messages']['resultCode'] ?? null;
        $txnResponse = $response['transactionResponse'] ?? [];
        $responseCode = $txnResponse['responseCode'] ?? null;

        if ($resultCode === 'Ok' && $responseCode === self::APPROVED_RESPONSE_CODE) {
            $isValid = true;
        } else {
            // Extract error messages from transaction response
            if (!empty($txnResponse['errors'])) {
                foreach ($txnResponse['errors'] as $error) {
                    $errorMessages[] = (string)($error['errorText'] ?? __('Payment transaction failed.'));
                }
            } elseif (!empty($response['messages']['message'])) {
                foreach ($response['messages']['message'] as $msg) {
                    $errorMessages[] = (string)($msg['text'] ?? __('Gateway communication error.'));
                }
            }

            if (empty($errorMessages)) {
                $errorMessages[] = __('The payment transaction was declined by the card issuing bank.');
            }
        }

        return $this->createResult($isValid, $errorMessages);
    }
}
