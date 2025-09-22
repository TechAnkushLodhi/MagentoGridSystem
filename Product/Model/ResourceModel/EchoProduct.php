<?php
namespace Echo\Product\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

class EchoProduct extends AbstractDb
{
    protected function _construct()
    {
        $this->_init('echo_product', 'id');
    }
}
