<?php
namespace Echo\Product\Controller\Adminhtml\Product;

use Magento\Backend\App\Action\Context;
use Echo\Product\Api\CustomformRepositoryInterface as CustomformRepository;
use Magento\Framework\Controller\Result\JsonFactory;
use Echo\Product\Api\Data\CustomformInterface;

class InlineEdit extends \Magento\Backend\App\Action
{
    protected $EchoProductRepository;

    /**
     * @var \Magento\Framework\Controller\Result\JsonFactory
     */
    protected $jsonFactory;

    public function __construct(
        Context $context,
        CustomformRepository $EchoProductRepository,
        JsonFactory $jsonFactory
    ) {
        parent::__construct($context);
        $this->EchoProductRepository = $EchoProductRepository;
        $this->jsonFactory = $jsonFactory;
    }
	
	

    /**
     * @return \Magento\Framework\Controller\ResultInterface
     */
    public function execute()
    {
        /** @var \Magento\Framework\Controller\Result\Json $resultJson */
        $resultJson = $this->jsonFactory->create();
        $error = false;
        $messages = [];

        $postItems = $this->getRequest()->getParam('items', []);
        if (!($this->getRequest()->getParam('isAjax') && count($postItems))) {
            return $resultJson->setData([
                'messages' => [__('Please correct the data sent.')],
                'error' => true,
            ]);
        }

        foreach (array_keys($postItems) as $Id) {
            $echoproducts = $this->EchoProductRepository->getById($Id);
            try {
                $EchoProductData = $postItems[$Id];
                $extendedEchoProductData = $echoproducts->getData();
                $this->setEchoProductData($echoproducts, $extendedEchoProductData, $EchoProductData);
                $this->EchoProductRepository->save($echoproducts);
            } catch (\Magento\Framework\Exception\LocalizedException $e) {
                $messages[] = $this->getErrorWithEchoProductId($echoproducts, $e->getMessage());
                $error = true;
            } catch (\RuntimeException $e) {
                $messages[] = $this->getErrorWithEchoProductId($echoproducts, $e->getMessage());
                $error = true;
            } catch (\Exception $e) {
                $messages[] = $this->getErrorWithEchoProductId(
                    $echoproducts,
                    __('Something went wrong while saving the Echo Products.')
                );
                $error = true;
            }
        }

        return $resultJson->setData([
            'messages' => $messages,
            'error' => $error
        ]);
    }

    protected function getErrorWithEchoProductId(CustomformInterface $EchoProduct, $errorText)
    {
        return '[ID: ' . $EchoProduct->getId() . '] ' . $errorText;
    }

    public function setEchoProductData(\Echo\Product\Model\EchoProduct $EchoProduct, array $extendedEchoProductData, array $EchoProductData)
    {
        $EchoProduct->setData(array_merge($EchoProduct->getData(), $extendedEchoProductData, $EchoProductData));
        return $this;
    }
}
?>