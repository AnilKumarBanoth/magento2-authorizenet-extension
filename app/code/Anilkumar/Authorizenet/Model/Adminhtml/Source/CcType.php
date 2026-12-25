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

class CcType implements OptionSourceInterface
{
    /**
     * @return array
     */
    public function toOptionArray(): array
    {
        return [
            ['value' => 'VI', 'label' => __('Visa')],
            ['value' => 'MC', 'label' => __('MasterCard')],
            ['value' => 'AE', 'label' => __('American Express')],
            ['value' => 'DI', 'label' => __('Discover')],
            ['value' => 'JCB', 'label' => __('JCB')],
            ['value' => 'DN', 'label' => __('Diners Club')]
        ];
    }
}
