<?php
namespace App\Blocks\Head;

use System\Core\BaseBlock;

class HeadBlock extends BaseBlock {
    public function __construct() {
        $this->setLabel('Head Block');
        $this->setName('Head');
        $this->setProps([
            'layout'      => 'default',  // Tên file layout: default.php
            'title'       => 'My Website Title',
        ]);
    }
    
    public function handleData() {
        // Có thể xử lý thêm dữ liệu hoặc truy vấn từ CSDL nếu cần
        return $this->getProps();
    }
}
