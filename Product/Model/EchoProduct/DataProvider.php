<?php

namespace Echo\Product\Model\EchoProduct;

use Echo\Product\Model\ResourceModel\EchoProduct\CollectionFactory;
use Magento\Framework\App\Request\DataPersistorInterface;
use Magento\Ui\DataProvider\AbstractDataProvider;

class DataProvider extends AbstractDataProvider
{
    protected $collection;
    protected $dataPersistor;
    protected $loadedData;

    public function __construct(
        $name,
        $primaryFieldName,
        $requestFieldName,
        CollectionFactory $collectionFactory,
        DataPersistorInterface $dataPersistor,
        array $meta = [],
        array $data = []
    ) {
        $this->collection = $collectionFactory->create();
        $this->dataPersistor = $dataPersistor;
        parent::__construct($name, $primaryFieldName, $requestFieldName, $meta, $data);
    }

    /**
     * Get data for UI form
     *
     * @return array
     */
    public function getData()
    {
        if (isset($this->loadedData)) {
            return $this->loadedData;
        }

        foreach ($this->collection->getItems() as $item) {
            $this->loadedData[$item->getId()]['data'] = $item->getData();
        }

        $data = $this->dataPersistor->get('echo_product');
        if (!empty($data)) {
            $newItem = $this->collection->getNewEmptyItem();
           $newItem->setData($data['data']);
            $id = $newItem->getId() ?: 'new';
            $this->loadedData[$id]['data'] = $data['data'];
            $this->dataPersistor->clear('echo_product');
        }
        return $this->loadedData;
    }
}
