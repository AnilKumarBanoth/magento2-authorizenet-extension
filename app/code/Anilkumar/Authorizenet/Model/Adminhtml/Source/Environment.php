<?php
/**
 * Anilkumar Authorize.Net Payment Gateway Extension
 *
 * @category    Anilkumar
 * @package     Anilkumar_Authorizenet
 * @author      Anil Kumar
 */

namespace Anilkumar\Authorizenet\Model\Adminhtml\Source;

use Magento\Framework\Data\OptionSourceInterface;

class Environment implements OptionSourceInterface
{
    const ENVIRONMENT_SANDBOX = 'sandbox';
    const ENVIRONMENT_PRODUCTION = 'production';

    /**
     * @return array
     */
    public function toOptionArray(): array
    {
        return [
            [
                'value' => self::ENVIRONMENT_SANDBOX,
                'label' => __('Sandbox (Testing)')
            ],
            [
                'value' => self::ENVIRONMENT_PRODUCTION,
                'label' => __('Production (Live)')
            ]
        ];
    }
}
