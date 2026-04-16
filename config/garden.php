<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Production Warehouse ID
    |--------------------------------------------------------------------------
    | ID của kho sản xuất dùng để nhập hàng khai thác từ vườn cây.
    | Thay đổi giá trị này thay vì phải sửa code trong controller.
    */
    'production_warehouse_id' => env('PRODUCTION_WAREHOUSE_ID', 2),
];
