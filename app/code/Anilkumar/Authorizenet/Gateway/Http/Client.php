<?php
/**
 * Anilkumar Authorize.Net Payment Gateway Extension
 *
 * @category    Anilkumar
 * @package     Anilkumar_Authorizenet
 * @author      Anil Kumar
 */

namespace Anilkumar\Authorizenet\Gateway\Http;

use Magento\Payment\Gateway\Http\ClientException;
use Magento\Payment\Gateway\Http\ClientInterface;
use Magento\Payment\Gateway\Http\TransferInterface;
use Magento\Framework\HTTP\Client\Curl;
use Psr\Log\LoggerInterface;

class Client implements ClientInterface
{
    /**
     * @var Curl
     */
    private $curl;

    /**
     * @var LoggerInterface
     */
    private $logger;

    /**
     * @param Curl $curl
     * @param LoggerInterface $logger
     */
    public function __construct(
        Curl $curl,
        LoggerInterface $logger
    ) {
        $this->curl = $curl;
        $this->logger = $logger;
    }

    /**
     * Places request to gateway and parses response
     *
     * @param TransferInterface $transferObject
     * @return array
     * @throws ClientException
     */
    public function placeRequest(TransferInterface $transferObject): array
    {
        $requestBody = $transferObject->getBody();
        $uri = $transferObject->getUri();
        $headers = $transferObject->getHeaders();

        $logContext = ['gateway' => 'Authorize.Net'];

        try {
            $this->curl->setHeaders($headers);
            $this->curl->setTimeout(30);

            $jsonString = json_encode($requestBody);

            $this->curl->post($uri, $jsonString);

            $rawResponse = $this->curl->getBody();

            // Authorize.Net JSON endpoint sometimes returns UTF-8 BOM characters
            $cleanResponse = preg_replace('/^[\x00-\x1F\x80-\xFF]+/', '', $rawResponse);
            $cleanResponse = trim((string)$cleanResponse);

            $response = json_decode($cleanResponse, true);

            if (!is_array($response)) {
                throw new ClientException(__('Invalid response received from Authorize.Net payment gateway.'));
            }

            return $response;
        } catch (\Exception $e) {
            $this->logger->critical($e->getMessage(), $logContext);
            throw new ClientException(__($e->getMessage()));
        }
    }
}
