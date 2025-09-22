<?php
namespace Echo\Product\Model;

use Echo\Product\Api\Data\CustomformInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\DataObject\IdentityInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Model\AbstractModel;

class EchoProduct extends AbstractModel  implements CustomformInterface, IdentityInterface
{  

    const STATUS_ENABLED = 1;
    const STATUS_DISABLED = 0;
    const CACHE_TAG = 'echo_product';

     //Unique identifier for use within caching
	protected $_cacheTag = self::CACHE_TAG;

    protected function _construct()
    {
        $this->_init(\Echo\Product\Model\ResourceModel\EchoProduct::class);
    }
     public function getIdentities()
    {
        return [self::CACHE_TAG . '_' . $this->getId()];
    }

    public function getDefaultValues()
    {
        $values = [];
        return $values;
    }
    public function getAvailableStatuses()
    {
        return [self::STATUS_ENABLED => __('Enabled'), self::STATUS_DISABLED => __('Disabled')];
    }



      public function getId()
	{
		return parent::getData(self::ID);
	}

        public function getProductId()
	{
		return parent::getData(self::PRODUCT_ID);
	}

	public function getName()
	{
		return parent::getData(self::NAME);
	}

    public function getNote()
	{
		return parent::getData(self::NOTE);
	}


	public function getStatus()
	{
		return parent::getData(self::STATUS);
	}

	

    public function setId($id)
    {
        return $this->setData(self::ID, $id);
    }
  
	public function setName()
	{
		return $this->setData(self::NAME, $name);
	}
    public function setNote()
    {
        return $this->setData(self::NOTE, $note);
    }   
    public function setProductId($productId)
    {
        return $this->setData(self::PRODUCT_ID, $productId);
    }

    public function setStatus($status)
    {
        return $this->setData(self::STATUS, $status);
    }
	
}

