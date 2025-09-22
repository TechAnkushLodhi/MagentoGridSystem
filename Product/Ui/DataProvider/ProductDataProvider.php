<?php
namespace Echo\Product\Ui\DataProvider;

use Magento\Ui\DataProvider\AbstractDataProvider;
use Echo\Product\Model\ResourceModel\EchoProduct\CollectionFactory;

class ProductDataProvider extends AbstractDataProvider
{
    protected $collection;

    public function __construct(
        $name,
        $primaryFieldName,
        $requestFieldName,
        CollectionFactory $collectionFactory,
        array $meta = [],
        array $data = []
    )
    {
        $this->collection = $collectionFactory->create();
        parent::__construct($name, $primaryFieldName, $requestFieldName, $meta, $data);
    }

    public function getData()
    {
        return $this->collection->toArray();
    }
}
