<?php
namespace Echo\Product\Controller\Adminhtml\Product;

use Magento\Backend\App\Action;
use Echo\Product\Model\EchoProductFactory;
use Magento\Framework\Exception\LocalizedException;

class Delete extends Action
{
    const ADMIN_RESOURCE = 'Echo_Product::product';

    protected $echoProductFactory;

    public function __construct(
        Action\Context $context,
        EchoProductFactory $echoProductFactory
    )
    {
        parent::__construct($context);
        $this->echoProductFactory = $echoProductFactory;
    }

    public function execute()
    {
        $id = $this->getRequest()->getParam('id');
        if ($id) {
            $model = $this->echoProductFactory->create();
            $model->load($id);
            try {
                $model->delete();
                $this->messageManager->addSuccessMessage(__('The product has been deleted.'));
                return $this->_redirect('*/*/');
            } catch (LocalizedException $e) {
                $this->messageManager->addErrorMessage($e->getMessage());
            } catch (\Exception $e) {
                $this->messageManager->addExceptionMessage($e, __('Something went wrong while deleting the product.'));
            }
            return $this->_redirect('*/*/edit', ['id' => $id]);
        }
        $this->messageManager->addErrorMessage(__('We can\'t find a product to delete.'));
        return $this->_redirect('*/*/');
    }
}
