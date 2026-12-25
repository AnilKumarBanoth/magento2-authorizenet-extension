<?php
/**
 * Anilkumar Authorize.Net Payment Gateway Extension
 *
 * @category    Anilkumar
 * @package     Anilkumar_Authorizenet
 * @author      Anil Kumar
 */

namespace Anilkumar\Authorizenet\Model\Ui;

use Magento\Checkout\Model\ConfigProviderInterface;
use Anilkumar\Authorizenet\Gateway\Config\Config;
use Magento\Payment\Model\CcConfig;

class ConfigProvider implements ConfigProviderInterface
{
    const CODE = Config::CODE;

    /**
     * @var Config
     */
    private $config;

    /**
     * @var CcConfig
     */
    private $ccConfig;

    /**
     * @param Config $config
     * @param CcConfig $ccConfig
     */
    public function __construct(
        Config $config,
        CcConfig $ccConfig
    ) {
        $this->config = $config;
        $this->ccConfig = $ccConfig;
    }

    /**
     * @return array
     */
    public function getConfig(): array
    {
        return [
            'payment' => [
                self::CODE => [
                    'isActive' => $this->config->isActive(),
                    'title' => $this->config->getTitle(),
                    'environment' => $this->config->getEnvironment(),
                    'isSandbox' => $this->config->isSandbox(),
                    'availableCardTypes' => $this->config->getCcTypes(),
                    'ccVaultCode' => self::CODE . '_vault',
                    'hasVerification' => true,
                    'months' => $this->ccConfig->getCcMonths(),
                    'years' => $this->ccConfig->getCcYears(),
                    'icons' => $this->ccConfig->getCcAvailableTypes()
                ]
            ]
        ];
    }
}
