<?php
namespace Echo\Product\Api;



interface CustomformRepositoryInterface
{
	public function save(\Echo\Product\Api\Data\CustomformInterface $formdata);

    public function getById($Id);

    public function delete(\Echo\Product\Api\Data\CustomformInterface $formdata);

    public function deleteById($Id);

    
}
?>