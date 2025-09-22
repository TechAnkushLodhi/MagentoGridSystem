<?php
namespace Echo\Product\Controller\Adminhtml\Product;

use Magento\Backend\App\Action;
use Magento\Framework\View\Result\PageFactory;
use Echo\Product\Model\EchoProductFactory;
use Magento\Framework\Registry;

class Edit extends Action
{
    const ADMIN_RESOURCE = 'Echo_Product::product';

    protected $resultPageFactory;
    protected $echoProductFactory;
    protected $_registry;

    public function __construct(
        Action\Context $context,
        PageFactory $resultPageFactory,
        EchoProductFactory $echoProductFactory,
        Registry $registry

    ) {
        parent::__construct($context);
        $this->resultPageFactory = $resultPageFactory;
        $this->echoProductFactory = $echoProductFactory;
        $this->_registry = $registry;
    }

    public function execute()
    {
        $id = $this->getRequest()->getParam('id');
        $model = $this->echoProductFactory->create();

        if ($id) {
            $model->load($id);
            if (!$model->getId()) {
                $this->messageManager->addErrorMessage(__('This product no longer exists.'));
                return $this->_redirect('*/*/');
            }
        }

        $this->_registry->register('echo_product', $model);

        $resultPage = $this->resultPageFactory->create();
        $title = $id ? __('Edit Product %1', $model->getName()) : __('Add New Product');
        $resultPage->setActiveMenu('Echo_Product::product');
        $resultPage->getConfig()->getTitle()->prepend($title);
        return $resultPage;
    }
}

