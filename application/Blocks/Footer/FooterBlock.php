<?php
namespace App\Blocks\Footer;

use System\Core\BaseBlock;

class FooterBlock extends BaseBlock {
   
    protected $termModel;
    public function __construct() {
        $this->setLabel('Footer Block');
        $this->setName('Footer');
        $this->setProps([
            'layout'      => 'default', 
        ]);
    }

    // đây là function xử lý data bắt buộc phải có
    public function handleData(){
        return $this->getProps();
    }
}
