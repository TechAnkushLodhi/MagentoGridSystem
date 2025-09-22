<?php
namespace Echo\Product\Model\ResourceModel\EchoProduct;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;
use Echo\Product\Model\EchoProduct as Model;
use Echo\Product\Model\ResourceModel\EchoProduct as ResourceModel;

class Collection extends AbstractCollection
{

     protected $_idFieldName = 'id';
	
	protected $_eventPrefix = 'echo_form_collection';

    protected $_eventObject = 'echo_collection';

    protected function _construct()
    {
        $this->_init(Model::class, ResourceModel::class);
    }
}
