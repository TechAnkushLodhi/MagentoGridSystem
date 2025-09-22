<?php
namespace Echo\Product\Api\Data;

interface CustomformInterface
{
	const ID = 'id';
    const PRODUCT_ID = 'product_id';
    const NAME = 'name';
    const NOTE = 'note';
    const STATUS = 'status';

	
	public function getId();
	public function getProductId();
	public function getName();
    public function getNote();
	public function getStatus();

	

	public function setId(?int $id);
    public function setProductId(?int $productId);
	public function setName();
    public function setNote();
	public function setStatus(?int $status);

	
}
?>