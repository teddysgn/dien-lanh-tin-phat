<?php

namespace App\Blocks\Header;

use System\Core\BaseBlock;

class HeaderBlock extends BaseBlock
{
    protected $termModel;
    
    public function __construct()
    {
        $this->setLabel('Header Block'); //Bat buoc: Khai bao ten cua Block
        $this->setName('Header'); //Bat buoc: Khai bao ten Folder Block
        //Bat buoc: Khai bao cac Props mac dinh cua Block
        $this->setProps([
            'layout' => 'default',
        ]);
    }
    // đây là function xử lý data bắt buộc phải có
    public function handleData()
    {
        
        return $this->getProps();
    }
}