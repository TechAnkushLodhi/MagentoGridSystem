<?php

namespace Echo\Product\Model;


use Echo\Product\Api\Data;
use Echo\Product\Api\CustomformRepositoryInterface;
use Magento\Framework\Api\DataObjectHelper;
use Magento\Framework\Exception\CouldNotDeleteException;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Reflection\DataObjectProcessor;
use Echo\Product\Model\ResourceModel\EchoProduct as ResourceCustomFormData;
use Echo\Product\Model\EchoProductFactory;
use Magento\Store\Model\StoreManagerInterface;





class CustomFormDataRepository implements CustomformRepositoryInterface
{
    protected $resource;

    protected $EchoProductFactory;

    protected $dataObjectHelper;

    protected $dataObjectProcessor;

    private $storeManager;

  
    
    public function __construct(
        ResourceCustomFormData $resource,
        EchoProductFactory $EchoProductFactory,
        DataObjectHelper $dataObjectHelper,
		DataObjectProcessor $dataObjectProcessor,
        StoreManagerInterface $storeManager,
        
        
    ) {
        $this->resource = $resource;
        $this->dataObjectHelper = $dataObjectHelper;
        $this->EchoProductFactory = $EchoProductFactory;     
		$this->dataObjectProcessor = $dataObjectProcessor;
        $this->storeManager = $storeManager;
       
        
    }

    public function save(\Echo\Product\Api\Data\CustomformInterface $formdata)
    {
        if ($formdata->getStoreId() === null) {
            $storeId = $this->storeManager->getStore()->getId();
            $formdata->setStoreId($storeId);
        }
        try {
            $this->resource->save($formdata);
        } catch (\Exception $exception) {
            throw new CouldNotSaveException(
                __('Could not save the news: %1', $exception->getMessage()),
                $exception
            );
        }
        return $formdata;
    }

    public function getById($Id)
    {
		$formdata = $this->EchoProductFactory->create();
        $formdata->load($Id);
        if (!$formdata->getId()) {
            throw new NoSuchEntityException(__('News with id "%1" does not exist.', $Id));
        }
        return $formdata;
    }
	
    public function delete(\Echo\Product\Api\Data\CustomformInterface $formdata)
    {
        try {
            $this->resource->delete($formdata);
        } catch (\Exception $exception) {
            throw new CouldNotDeleteException(__(
                'Could not delete the news: %1',
                $exception->getMessage()
            ));
        }
        return true;
    }

    public function deleteById($Id)
    {
        return $this->delete($this->getById($Id));
    }

    
    
   
}
?>