<?php
/**
 * Anilkumar Authorize.Net Payment Gateway Extension
 *
 * @category    Anilkumar
 * @package     Anilkumar_Authorizenet
 * @author      Anil Kumar
 */

namespace Anilkumar\Authorizenet\Gateway\Command;

use Magento\Payment\Gateway\CommandInterface;
use Magento\Payment\Gateway\Command\CommandException;
use Magento\Payment\Gateway\Http\TransferBuilder;
use Anilkumar\Authorizenet\Gateway\Request\VoidRequest;
use Anilkumar\Authorizenet\Gateway\Http\Client;
use Anilkumar\Authorizenet\Gateway\Validator\ResponseValidator;
use Anilkumar\Authorizenet\Gateway\Response\ResponseHandler;
use Anilkumar\Authorizenet\Gateway\Config\Config;
use Psr\Log\LoggerInterface;

class VoidCommand implements CommandInterface
{
    /**
     * @var VoidRequest
     */
    private $requestBuilder;

    /**
     * @var TransferBuilder
     */
    private $transferBuilder;

    /**
     * @var Client
     */
    private $client;

    /**
     * @var ResponseValidator
     */
    private $validator;

    /**
     * @var ResponseHandler
     */
    private $handler;

    /**
     * @var Config
     */
    private $config;

    /**
     * @var LoggerInterface
     */
    private $logger;

    /**
     * @param VoidRequest $requestBuilder
     * @param TransferBuilder $transferBuilder
     * @param Client $client
     * @param ResponseValidator $validator
     * @param ResponseHandler $handler
     * @param Config $config
     * @param LoggerInterface $logger
     */
    public function __construct(
        VoidRequest $requestBuilder,
        TransferBuilder $transferBuilder,
        Client $client,
        ResponseValidator $validator,
        ResponseHandler $handler,
        Config $config,
        LoggerInterface $logger
    ) {
        $this->requestBuilder = $requestBuilder;
        $this->transferBuilder = $transferBuilder;
        $this->client = $client;
        $this->validator = $validator;
        $this->handler = $handler;
        $this->config = $config;
        $this->logger = $logger;
    }

    /**
     * Executes void command
     *
     * @param array $commandSubject
     * @return void
     * @throws CommandException
     */
    public function execute(array $commandSubject): void
    {
        $requestData = $this->requestBuilder->build($commandSubject);

        $transfer = $this->transferBuilder
            ->setUri($this->config->getGatewayUrl())
            ->setMethod('POST')
            ->setHeaders(['Content-Type' => 'application/json', 'Accept' => 'application/json'])
            ->setBody($requestData)
            ->build();

        if ($this->config->isDebugOn()) {
            $this->logger->debug('Authorize.Net Void Request', ['request' => $requestData]);
        }

        $response = $this->client->placeRequest($transfer);

        if ($this->config->isDebugOn()) {
            $this->logger->debug('Authorize.Net Void Response', ['response' => $response]);
        }

        $result = $this->validator->validate(['response' => $response]);
        if (!$result->isValid()) {
            $fails = $result->getFailsDescription();
            $errorMsg = reset($fails);
            throw new CommandException(__($errorMsg ?: 'Payment void failed.'));
        }

        $this->handler->handle($commandSubject, $response);
    }
}
