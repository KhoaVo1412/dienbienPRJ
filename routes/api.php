<?php

use App\Http\Controllers\Api\LoginApi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ApiGD\AuthController;
use App\Http\Controllers\Api\ApiGD\CropControllerApi;
use App\Http\Controllers\Api\ApiGD\DiseaseControllerApi;
use App\Http\Controllers\Api\ApiGD\KeyApi;
use App\Http\Controllers\Api\ApiGD\NfcControllerApi;
use App\Http\Controllers\Api\ApiGD\OutputApi;
use App\Http\Controllers\Api\ApiGD\PlotControllerApi;
use App\Http\Controllers\Api\ApiGD\SeedGardenControllerApi;
use App\Http\Controllers\Api\ApiGD\TypeOfPusApi;
use App\Http\Controllers\Api\ApiGD\WorkControllerApi;
use App\Http\Controllers\Api\ApiGD\WorkerControllerApi;
use App\Http\Controllers\Api\ApiGD\WarehouseControllerApi;
use App\Http\Controllers\MaterialController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

// Route::post('/login', [LoginApi::class, 'loginApi']);
// Route::post('/logout', [LoginApi::class, 'logoutApi']);
// Route::post('/change-pass', [LoginApi::class, 'changePasswordApi']);
// Route::post('/register', [LoginApi::class, 'register']);
// Route::post('/forgot-password', [LoginApi::class, 'forgotPasswordApi']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);


Route::get('/user', function (Request $request) {
    $users = User::all();
    return $request->all();
})->middleware('auth:sanctum');



Route::post('/insert-material', [MaterialController::class, 'insert'])->middleware('auth:sanctum');


Route::middleware('apitoken')->group(function () {
    Route::get('all-key', [KeyApi::class, 'index']);
    Route::get('webmap', [KeyApi::class, 'webmap']);
    Route::get('appmap', [KeyApi::class, 'appmap']);
    Route::get('all-plots', [PlotControllerApi::class, 'index']);
    Route::get('detail-plots/{id}', [PlotControllerApi::class, 'detail']);

    Route::get('all-seedgardens', [SeedGardenControllerApi::class, 'index']);
    Route::get('detail-seedgardens/{id}', [SeedGardenControllerApi::class, 'detail']);

    Route::get('all-plants', [CropControllerApi::class, 'index']);
    // Route::post('save-plants', [CropControllerApi::class, 'store']);
    Route::put('/plants/{id}/rfid', [CropControllerApi::class, 'store']);
    Route::get('detail-plants/{id}', [CropControllerApi::class, 'detail']);

    Route::get('all-dutys', [WorkerControllerApi::class, 'dutys']);
    Route::get('all-teams', [WorkerControllerApi::class, 'teams']);
    Route::get('all-workers', [WorkerControllerApi::class, 'workers']);
    Route::get('detail-workers/{id}', [WorkerControllerApi::class, 'detail']);

    Route::get('all-works', [WorkControllerApi::class, 'typeWorks']);
    Route::get('all-gentasks', [WorkControllerApi::class, 'gentasks']);
    Route::get('detail-gentasks/{id}', [WorkControllerApi::class, 'detailG']);

    Route::get('all-workps', [WorkControllerApi::class, 'workps']);
    Route::get('detail-workps/{id}', [WorkControllerApi::class, 'detailW']);
    Route::post('workps/store', [WorkControllerApi::class, 'storeWkps']);
    Route::put('workps/update/{id}', [WorkControllerApi::class, 'updateWkps']);
    Route::delete('workps/delete/{id}', [WorkControllerApi::class, 'destroyWkps']);
    Route::post('approve-workps/{id}', [WorkControllerApi::class, 'toggleStatusWkps']);

    Route::get('all-evaluate', [WorkControllerApi::class, 'evaluate']);
    Route::post('/works/gentask', [WorkControllerApi::class, 'store']);
    Route::put('/works/gentask/{id}', [WorkControllerApi::class, 'update']);
    Route::delete('/works/gentask/{id}', [WorkControllerApi::class, 'destroy']);
    // Route::post('/works/gentask/status', [WorkControllerApi::class, 'toggleStatus']);
    Route::post('approve-gentasks/{id}', [WorkControllerApi::class, 'approveG']);

    Route::get('all-diseaseT', [DiseaseControllerApi::class, 'diseaseT']);

    //Phiếu cây bệnh
    Route::get('all-diseaseplants', [DiseaseControllerApi::class, 'diseasePlants']);
    Route::post('store-diseaseplants', [DiseaseControllerApi::class, 'storeDiseasePlants']);
    Route::get('detail-diseaseplants/{id}', [DiseaseControllerApi::class, 'detailD']);

    //Phiếu điều trị
    Route::get('all-treatmentslips', [DiseaseControllerApi::class, 'treatmentslips']);
    Route::post('store-treatmentslips', [DiseaseControllerApi::class, 'storeTreatmentslips']);
    Route::put('update-treatmentslips/{id}', [DiseaseControllerApi::class, 'updateTreatmentslips']);
    Route::delete('delete-treatmentslips/{id}', [DiseaseControllerApi::class, 'deleteTreatmentslips']);
    Route::get('detail-treatmentslips/{id}', [DiseaseControllerApi::class, 'detailT']);

    //Phiếu đề xuất vật tư cây bệnh
    Route::get('all-materialproposals', [DiseaseControllerApi::class, 'materialproposals']);
    Route::post('store-materialproposals', [DiseaseControllerApi::class, 'storeMaterialproposals']);
    Route::put('update-materialproposals/{id}', [DiseaseControllerApi::class, 'updateMaterialproposals']);
    Route::delete('delete-materialproposals/{id}', [DiseaseControllerApi::class, 'deleteMaterialproposals']);
    Route::post('approve-materialproposals/{id}', [DiseaseControllerApi::class, 'approveMaterialproposals']);
    Route::get('detail-materialproposals/{id}', [DiseaseControllerApi::class, 'detailM']);

    //Cây bị chặt
    Route::get('all-fallentplants', [DiseaseControllerApi::class, 'fallentplants']);
    Route::post('store-fallentplants', [DiseaseControllerApi::class, 'storeFallentplants']);
    Route::get('detail-fallentplants/{id}', [DiseaseControllerApi::class, 'fallentplantsD']);

    //Kho
    Route::get('all-warehouses', [WarehouseControllerApi::class, 'warehouses']);
    Route::get('all-categories', [WarehouseControllerApi::class, 'categories']);
    Route::get('all-units', [WarehouseControllerApi::class, 'units']);
    Route::get('all-products', [WarehouseControllerApi::class, 'products']);

    Route::get('all-pwarehouses', [WarehouseControllerApi::class, 'pwarehouses']);
    Route::post('store-pwarehouses', [WarehouseControllerApi::class, 'storePwarehouse']);
    Route::put('update-pwarehouses/{id}', [WarehouseControllerApi::class, 'updatePwarehouse']);
    Route::delete('delete-pwarehouses/{id}', [WarehouseControllerApi::class, 'deletePwarehouse']);
    Route::post('approve-pwarehouses/{id}', [WarehouseControllerApi::class, 'approvePwarehouse']);
    Route::get('detail-detailPw/{id}', [WarehouseControllerApi::class, 'detailPw']);

    //Phiếu phân rã
    Route::get('all-decomposes', [WarehouseControllerApi::class, 'decomposes']);
    Route::post('store-decomposes', [WarehouseControllerApi::class, 'storeDecompose']);
    Route::put('update-decomposes/{id}', [WarehouseControllerApi::class, 'updateDecompose']);
    Route::delete('delete-decomposes/{id}', [WarehouseControllerApi::class, 'deleteDecompose']);
    Route::post('approve-decomposes/{id}', [WarehouseControllerApi::class, 'approveDecompose']);
    Route::get('detail-decomposes/{id}', [WarehouseControllerApi::class, 'detailD']);

    //Phiếu xuất
    Route::get('all-outputs', [WarehouseControllerApi::class, 'outputs']);
    Route::get('detail-outputs/{id}', [WarehouseControllerApi::class, 'detailO']);
    Route::get('all-inventorystocks', [WarehouseControllerApi::class, 'inventorystocks']);

    Route::get('/outputs', [OutputApi::class, 'index']);
    Route::get('/outputs/meta', [OutputApi::class, 'meta']);
    Route::post('/outputs', [OutputApi::class, 'store']);
    Route::get('/outputs/{id}', [OutputApi::class, 'show']);
    Route::put('/outputs/{id}', [OutputApi::class, 'update']);
    Route::delete('/outputs/{id}', [OutputApi::class, 'destroy']);

    Route::post('/nfc/scan', [NfcControllerApi::class, 'scan']);
    Route::post('/nfc/assign', [NfcControllerApi::class, 'assign']);
    Route::post('/nfc/resolve-by-location', [NfcControllerApi::class, 'resolveByLocation']);

    Route::post('/nfc/resolve-by-neighbors', [NfcControllerApi::class, 'resolveByNeighbors']);
});
