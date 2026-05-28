<?php

return [

    /*
    |--------------------------------------------------------------------------
    | VietQR — chuyển khoản ngân hàng (img.vietqr.io)
    |--------------------------------------------------------------------------
    |
    | BANK_ID: mã BIN ngân hàng (vd. 970422 = MB, 970436 = Vietcombank)
    | TEMPLATE: compact | compact2 | qr_only | print
    |
    | @see https://img.vietqr.io/image/<BANK_ID>-<ACCOUNT_NO>-<TEMPLATE>.png
    */

    'bank_id' => env('VIETQR_BANK_ID', '970422'),

    'account_no' => env('VIETQR_ACCOUNT_NO', ''),

    'account_name' => env('VIETQR_ACCOUNT_NAME', ''),

    'template' => env('VIETQR_TEMPLATE', 'compact2'),

];
