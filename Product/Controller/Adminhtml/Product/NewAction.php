<?php
namespace Echo\Product\Controller\Adminhtml\Product;

class NewAction extends \Echo\Product\Controller\Adminhtml\Product\Edit
{
    public function execute()
    {
        $this->_forward('edit');
    }
}
