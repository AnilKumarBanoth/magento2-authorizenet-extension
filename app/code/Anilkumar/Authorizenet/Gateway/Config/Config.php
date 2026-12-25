<?php
/**
 * Anilkumar Authorize.Net Payment Gateway Extension
 *
 * @category    Anilkumar
 * @package     Anilkumar_Authorizenet
 * @author      Anil Kumar
 */

namespace Anilkumar\Authorizenet\Gateway\Config;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Payment\Gateway\Config\Config as BaseConfig;
use Anilkumar\Authorizenet\Model\Adminhtml\Source\Environment;

class Config extends BaseConfig
{
    const CODE = 'anilkumar_authorizenet';

    const KEY_ACTIVE = 'active';
    const KEY_TITLE = 'title';
    const KEY_ENVIRONMENT = 'environment';
    const KEY_API_LOGIN_ID = 'api_login_id';
    const KEY_TRANSACTION_KEY = 'transaction_key';
    const KEY_PAYMENT_ACTION = 'payment_action';
    const KEY_DEBUG = 'debug';
    const KEY_CCTYPES = 'cctypes';

    const SANDBOX_GATEWAY_URL = 'https://apitest.authorize.net/xml/v1/request.api';
    const PRODUCTION_GATEWAY_URL = 'https://api.authorize.net/xml/v1/request.api';

    /**
     * @param ScopeConfigInterface $scopeConfig
     * @param string|null $methodCode
     * @param string $pathPattern
     */
    public function __construct(
        ScopeConfigInterface $scopeConfig,
        $methodCode = self::CODE,
        $pathPattern = self::DEFAULT_PATH_PATTERN
    ) {
        parent::__construct($scopeConfig, $methodCode, $pathPattern);
    }

    /**
     * @param int|null $storeId
     * @return bool
     */
    public function isActive(?int $storeId = null): bool
    {
        return (bool)$this->getValue(self::KEY_ACTIVE, $storeId);
    }

    /**
     * @param int|null $storeId
     * @return string
     */
    public function getTitle(?int $storeId = null): string
    {
        return (string)$this->getValue(self::KEY_TITLE, $storeId);
    }

    /**
     * @param int|null $storeId
     * @return string
     */
    public function getEnvironment(?int $storeId = null): string
    {
        return (string)$this->getValue(self::KEY_ENVIRONMENT, $storeId) ?: Environment::ENVIRONMENT_SANDBOX;
    }

    /**
     * @param int|null $storeId
     * @return bool
     */
    public function isSandbox(?int $storeId = null): bool
    {
        return $this->getEnvironment($storeId) === Environment::ENVIRONMENT_SANDBOX;
    }

    /**
     * @param int|null $storeId
     * @return string
     */
    public function getApiLoginId(?int $storeId = null): string
    {
        return (string)$this->getValue(self::KEY_API_LOGIN_ID, $storeId);
    }

    /**
     * @param int|null $storeId
     * @return string
     */
    public function getTransactionKey(?int $storeId = null): string
    {
        return (string)$this->getValue(self::KEY_TRANSACTION_KEY, $storeId);
    }

    /**
     * @param int|null $storeId
     * @return string
     */
    public function getPaymentAction(?int $storeId = null): string
    {
        return (string)$this->getValue(self::KEY_PAYMENT_ACTION, $storeId);
    }

    /**
     * @param int|null $storeId
     * @return bool
     */
    public function isDebugOn(?int $storeId = null): bool
    {
        return (bool)$this->getValue(self::KEY_DEBUG, $storeId);
    }

    /**
     * @param int|null $storeId
     * @return array
     */
    public function getCcTypes(?int $storeId = null): array
    {
        $types = $this->getValue(self::KEY_CCTYPES, $storeId);
        return $types ? explode(',', (string)$types) : [];
    }

    /**
     * @param int|null $storeId
     * @return string
     */
    public function getGatewayUrl(?int $storeId = null): string
    {
        return $this->isSandbox($storeId) ? self::SANDBOX_GATEWAY_URL : self::PRODUCTION_GATEWAY_URL;
    }
}
