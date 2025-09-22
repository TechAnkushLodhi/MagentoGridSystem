<?php
namespace Echo\Product\Controller\Adminhtml\Product;

use Magento\Backend\App\Action;
use Echo\Product\Model\EchoProductFactory;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\App\Request\DataPersistorInterface;

class Save extends Action
{
    const ADMIN_RESOURCE = 'Echo_Product::product';

    protected $echoProductFactory;
   protected $dataPersistor;


    public function __construct(
        Action\Context $context,
        EchoProductFactory $echoProductFactory,
         DataPersistorInterface $dataPersistor
    )
    {
        parent::__construct($context);
        $this->echoProductFactory = $echoProductFactory;
        $this->dataPersistor = $dataPersistor;
    }

    public function execute()
    {
        $data = $this->getRequest()->getPostValue();
        if (isset($data['data'])) {
            $data = $data['data'];
        }

        if (empty($data['id'])) {
            unset($data['id']);
        }

        $id = isset($data['id']) ? $data['id'] : null;

        $model = $this->echoProductFactory->create();

        if ($id) {
            $model->load($id);
            if (!$model->getId()) {
                $this->messageManager->addErrorMessage(__('This product no longer exists.'));
                $this->dataPersistor->set('echo_product', ['data' => $data]);
                return $this->_redirect('*/*/');
            }
        }

        //  Duplicate product_id check
        if (!empty($data['product_id'])) {
            $collection = $this->echoProductFactory->create()->getCollection();
           
            $collection->addFieldToFilter('product_id', $data['product_id']);
            if ($id) {
                $collection->addFieldToFilter('id', ['neq' => $id]);
            }
            if ($collection->getSize() > 0) {
                $this->messageManager->addErrorMessage(__('This Product ID already exists.'));
                $this->dataPersistor->set('echo_product', ['data' => $data]);
                return $this->_redirect('*/*/edit', ['id' => $id]);
            }
        }

        $model->setData($data);
        if ($id) {
            $model->setId($id);
        }

        try {
            $model->save();
            $this->messageManager->addSuccessMessage(__('The product has been saved.'));
            if ($this->getRequest()->getParam('back')) {
                return $this->_redirect('*/*/edit', ['id' => $model->getId(), '_current' => true]);
            }
            return $this->_redirect('*/*/');
        } catch (LocalizedException $e) {
            $this->messageManager->addErrorMessage($e->getMessage());
            $this->dataPersistor->set('echo_product', ['data' => $data]);
        } catch (\Exception $e) {
            if (strpos($e->getMessage(), 'ECHO_PRODUCT_PRODUCT_ID_UNIQUE') !== false) {
                $this->messageManager->addErrorMessage(__('This Product ID already exists.'));
            } else {
                $this->messageManager->addExceptionMessage($e, __('Something went wrong while saving the product.'));
            }
            $this->dataPersistor->set('echo_product', ['data' => $data]);
        }

        return $this->_redirect('*/*/edit', ['id' => $id]);
    }

}
