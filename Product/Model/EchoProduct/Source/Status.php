<?php

namespace Echo\Product\Model\EchoProduct\Source;

use Magento\Framework\Data\OptionSourceInterface;

class Status implements OptionSourceInterface
{
    protected $EchoProduct;

    public function __construct(\Echo\Product\Model\EchoProduct $EchoProduct)
    {
        $this->EchoProduct = $EchoProduct;
    }

    public function toOptionArray()
    {
        $availableOptions = $this->EchoProduct->getAvailableStatuses();
        $options = [];
        foreach ($availableOptions as $key => $value) {
            $options[] = [
                'label' => $value,
                'value' => $key,
            ];
        }
        return $options;
    }
}
?>