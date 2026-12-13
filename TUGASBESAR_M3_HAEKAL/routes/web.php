
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VoucherController;

Route::get('/', function () {
    return redirect()->route('vouchers.index');
});

Route::resource('vouchers', VoucherController::class);

Route::get('/api/vouchers', function () {
    return \App\Models\Voucher::all();
});
