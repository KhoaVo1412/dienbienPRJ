<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\BaleController;
use App\Http\Controllers\Admin\BatchController;
use App\Http\Controllers\Admin\CompanyController;
use App\Http\Controllers\Admin\ContractController;
use App\Http\Controllers\Admin\ContractTypeController;
use App\Http\Controllers\Admin\CuringAreaController;
use App\Http\Controllers\Admin\CuringHouseController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\FarmController;
use App\Http\Controllers\Admin\HeatController;
use App\Http\Controllers\Admin\MachineController;
use App\Http\Controllers\Admin\RubberController;
use App\Http\Controllers\Admin\TruckController;
use App\Http\Controllers\Admin\RollingController;
use App\Http\Controllers\Admin\ShipmentController;
use App\Http\Controllers\Admin\WarehouseController;
use App\Http\Controllers\ApiController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MaterialController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserControllerGD;
use App\Http\Controllers\ResetTimeController;
use App\Models\Shipment;
use App\Models\User;
use App\Http\Controllers\Admin\ContractCRCK2Controller;
use App\Http\Controllers\Admin\ShipmentCRCK2Controller;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PlotControllers;
use App\Http\Controllers\Admin\ShipmentTNSRController;
use App\Http\Controllers\Admin\ContractTNSRController;
use App\Http\Controllers\Admin\SubContractController;
use App\Http\Controllers\Admin\ExportExcelController;
use App\Http\Controllers\Admin\CertificatesController;
use App\Http\Controllers\Admin\InventoryHistoryController;
use App\Http\Controllers\Admin\OverviewController;
use App\Http\Controllers\Admin\PlotController;
use App\Http\Controllers\AdminGarden\AdminController as AdminGardenAdminController;
use App\Http\Controllers\AdminGarden\CheckActionController;
use App\Http\Controllers\AdminGarden\CheckLoginController;
use App\Http\Controllers\AdminGarden\CommentController;
use App\Http\Controllers\AdminGarden\CropController;
use App\Http\Controllers\AdminGarden\DecomposeController;
use App\Http\Controllers\AdminGarden\DiesaseTController;
use App\Http\Controllers\AdminGarden\DiseaseplanController;
use App\Http\Controllers\AdminGarden\DutyController;
use App\Http\Controllers\AdminGarden\InventoryHistoryController as AdminGardenInventoryHistoryController;
use App\Http\Controllers\AdminGarden\ListMaterialController;
use App\Http\Controllers\AdminGarden\MaterialProposalController;
use App\Http\Controllers\AdminGarden\OutputController;
use App\Http\Controllers\AdminGarden\PermissionController;
use App\Http\Controllers\AdminGarden\PlotController as AdminGardenPlotController;
use App\Http\Controllers\AdminGarden\PWareHouseController;
use App\Http\Controllers\AdminGarden\ReportController;
use App\Http\Controllers\AdminGarden\RoleController;
use App\Http\Controllers\AdminGarden\SeedGardenController;
use App\Http\Controllers\AdminGarden\SettingController;
use App\Http\Controllers\AdminGarden\TeamController;
use App\Http\Controllers\AdminGarden\TreatmentSlipController;
use App\Http\Controllers\AdminGarden\TreesFelledController;
use App\Http\Controllers\AdminGarden\WarehousesController;
use App\Http\Controllers\AdminGarden\WorkController;
use App\Http\Controllers\AdminGarden\WorkerController;
use App\Http\Controllers\AdminGarden\WorkerEvaluationController;
use App\Http\Controllers\AdminGarden\WorkProposalsController;
use App\Http\Controllers\BatchesEpController;
use App\Http\Controllers\Import\PlotImportController;
use App\Http\Controllers\InventoryStockController;
use App\Http\Controllers\LabelController;
use App\Models\GenTask;
use App\Models\Plant;
use App\Models\Worker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

Route::post('/select-redirect', [LoginController::class, 'selectRedirect'])->name('select.redirect');
Route::get('/plotsGD/{plot}/export-report', [AdminGardenPlotController::class, 'exportReport'])->name('plots.export');
Route::get('/plotsGD/{plot}/stats', [AdminGardenPlotController::class, 'statsByPlot']);

Route::get('/clear-cache', function () {
    Artisan::call('cache:clear');
    Artisan::call('config:clear');
    Artisan::call('route:clear');
    Artisan::call('view:clear');
    // Artisan::call('permission:cache-reset');

    return "Cache cleared successfully!";
});

Route::middleware(['login'])->group(function () {

    Route::get('/', [HomeController::class, 'index']);
    Route::get('/home-factory', [HomeController::class, 'indexfactory'])->name('home.factory');

    Route::resources([
        'farms' => FarmController::class,
        'companies' => CompanyController::class,
        'trucks' => TruckController::class,
        'curing_areas' => CuringAreaController::class,
        'curing_houses' => CuringHouseController::class,
        'rubber' => RubberController::class,
        'rolling' => RollingController::class,
        'machining' => MachineController::class,
        'heat' => HeatController::class,
        'producing' => BaleController::class,
        'batch' => BatchController::class,
        'warehouse' => WarehouseController::class,
        'customers' => CustomerController::class,
        'contract' => ContractController::class,
        'contractCRCK2' => ContractCRCK2Controller::class,
        'contractTNSR' => ContractTNSRController::class,
        'contract-type' => ContractTypeController::class,
        'users' => UserController::class,
        'shipments' =>  ShipmentController::class,
        'shipmentsCRCK2' =>  ShipmentCRCK2Controller::class,
        'shipmentsTNSR' =>  ShipmentTNSRController::class,
        'plots' =>  PlotControllers::class,
        'sub-con' =>  SubContractController::class,
        'certificates' =>  CertificatesController::class,

    ]);





    Route::get('/drums/data', [BaleController::class, 'drumsData'])->name('drums.data');
    //tong quan
    Route::get('/overview', [OverviewController::class, 'showProcessingInfo1'])->name('showProcessingInfo1');
    Route::get('/overview-info/data', [OverviewController::class, 'data'])->name('processing.data');

    Route::get('/drums/{drum}/ralo/edit', [OverviewController::class, 'raloEdit'])->name('drums.ralo.edit');
    Route::patch('/drums/{drum}/ralo',      [OverviewController::class, 'raloUpdate'])->name('drums.ralo.update');

    Route::get('/drums/{drum}/hat/edit', [OverviewController::class, 'hatEdit'])->name('drums.hat.edit');
    Route::patch('/drums/{drum}/hat', [OverviewController::class, 'hatUpdate'])->name('drums.hat.update');

    Route::get('/drums/{drum}/nhiet/edit', [OverviewController::class, 'nhietEdit'])->name('drums.nhiet.edit');
    Route::patch('/drums/{drum}/nhiet', [OverviewController::class, 'nhietSave'])->name('drums.nhiet.save');
    Route::post('/drums/{drum}/nhiet/done', [OverviewController::class, 'nhietFinalize'])->name('drums.nhiet.finalize');

    Route::get('/rollings/{rolling}/edit', [OverviewController::class, 'edit'])->name('rollings.edit');
    Route::patch('/rollings/{rolling}',      [OverviewController::class, 'update'])->name('rollings.update');
    //end tong quan

    Route::get('/list', [BatchController::class, 'list'])->name('list');
    Route::get('/list2', [BatchController::class, 'list'])->name('list2');
    Route::get('/list3', [BatchController::class, 'list'])->name('list3');

    Route::get('/BHCK/warehouses', [WarehouseController::class, 'index'])->name('warehouseBHCK');

    Route::get('/TNSR/warehouses', [WarehouseController::class, 'indexTNSR'])->name('warehouseTN');

    Route::get('/CRCK2/warehouses', [WarehouseController::class, 'indexCRCK'])->name('warehouseCRCK2');

    Route::delete('/shipment/{id}/destroy', [ContractController::class, 'shipment_destroy']);

    Route::post('/giao-ca', [HeatController::class, 'giaoCa'])->name('giao-ca');
    Route::post('/nhan-ca', [HeatController::class, 'nhanCa'])->name('nhan.ca');

    Route::put('/update-bale', [BaleController::class, 'updateB'])->name('update.bale');

    Route::post('/shipment/{id}/update', [ShipmentController::class, 'updateField']);

    Route::post('/adjust-dry-time', [HeatController::class, 'adjustDryTime'])->name('adjust-dry-time');


    Route::post('/import', [PlotControllers::class, 'import'])->name('import');
    Route::post('/plots/import', [PlotControllers::class, 'importByIdOrName'])->name('plots.import');

    Route::get('/download-warehouses', [WarehouseController::class, 'exportWarehouses'])->name('warehouses.export');

    Route::get('/get-drum-details/{id}', [MachineController::class, 'getDrumDetails']);
    Route::post('/update-drum-details', [MachineController::class, 'updateDrumDetails']);


    Route::post('/update-drc', [RubberController::class, 'getDRCAndWeight'])->name('update.drc');

    Route::put('/update-bale', [BaleController::class, 'updateBales'])->name('update.bale');
    Route::delete('/reset-heat', [HeatController::class, 'heatReset'])->name('reset.drum');

    Route::get('/fill-excel', [ExportExcelController::class, 'fillExcel']);


    Route::get('/find', [BatchController::class, 'viewFindBatch']);

    Route::get('/find-batch', [BatchController::class, 'findBatch']);

    Route::get('/proxy/test', [BatchController::class, 'proxyApiTest']);

    Route::get('/get-nguyenlieu-data', [RubberController::class, 'getNguyenLieuData']);
    Route::get('/get-canvat-data', [RollingController::class, 'getDataCanvat']);
    Route::get('/get-giaconghat-data', [MachineController::class, 'getDataGiaconghat']);

    Route::get('/get-giacongnhiet-data', [HeatController::class, 'getDataNhiet']);
    Route::get('/get-giacongnhiet2-data', [HeatController::class, 'getDataNhiet2']);

    Route::get('/get-kho-data', [WarehouseController::class, 'getKhoData']);

    Route::get('/get-data-donggoi', [BatchController::class, 'getDataDongGoi']);
    Route::get('/get-data-donggoi2', [BatchController::class, 'getDataDongGoi2']);

    Route::get('/get-batch-list-data', [BatchController::class, 'getList']);



    Route::get('/update-lots', [BatchController::class, 'updateLots']);

    Route::get('/update-lots/step', [BatchController::class, 'updateLotsStep']);
    Route::get('/finalize-lots', [BatchController::class, 'finalizeChecked']);

    Route::post('/query-plots', [PlotControllers::class, 'queryPlots']);
    Route::post('/remove-plots', [PlotControllers::class, 'removePlots'])->name('remove.plot');

    Route::get('/get-contracts', [ContractController::class, 'getContracts']);

    Route::get('/get-list-customer', [CustomerController::class, 'getCustomers'])->name('customers.list');

    Route::get('/export-labels', [LabelController::class, 'export']);

    Route::post('/export-batches', [ShipmentController::class, 'exportBatches']);

    Route::get('/get-contract-info/{id}', [ContractController::class, 'getContractInfo'])->name('get.contract');

    Route::post('/shipments-tnsr', [ShipmentTNSRController::class, 'shipTnsr'])->name('shipments.tnsr');

    Route::post('/manually-check', [WarehouseController::class, 'manuallyCheck'])->name('warehouses.export.manually');

    Route::get('/c-pass', [UserController::class, 'change_pass_view']);
    Route::put('/c-pass', [UserController::class, 'change_pass'])->name('password.update');

    Route::get('/find-batch-web', [BatchController::class, 'findBatchWeb']);

    Route::get('/bu-export', [ExportExcelController::class, 'exportBU']);

    Route::get('/dds-export', [ContractController::class, 'exportDDS']);


    Route::post('/user/toggle-lock', [UserController::class, 'toggleLock']);

    Route::post('/update-cell', [RollingController::class, 'updateCell'])->name('update.cell');
    Route::post('/update-number', [RollingController::class, 'updateNumberHouse']);

    Route::get('/heat-update-manually-download', [HeatController::class, 'heatManuallyDownload']);

    Route::post('/update-heat', [HeatController::class, 'importAndUpdate']);

    Route::put('/outside-confirm', [RubberController::class, 'ousideConfirm']);

    Route::post('/date', [WarehouseController::class, 'date']);

    Route::post('/update-drum-file', [MachineController::class, 'importAndUpdate']);
    Route::get('/drum-update-manually-download', [MachineController::class, 'drumManuallyDownload']);

    Route::post('/back-to-heat', [BatchController::class, 'back_to_heat']);
    //==============================QLVC==================================
    Route::get('/home-Gd', [AdminGardenAdminController::class, 'index'])->name('admin.dashboardVc');
    // JSON cho từng bảng
    Route::get('/dashboard/summary/purchase', [AdminGardenAdminController::class, 'purchaseSummary'])
        ->name('dashboard.purchaseSummary');
    Route::get('/dashboard/summary/harvest', [AdminGardenAdminController::class, 'harvestSummary'])
        ->name('dashboard.harvestSummary');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::get('/account', [UserController::class, 'index'])->name('account');
    Route::post('/account', [UserController::class, 'store']);
    Route::put('/account/update', [UserController::class, 'update'])->name('account.update');


    Route::get('/farms', [FarmController::class, 'index'])->name('farms.index');
    Route::post('/save-farms', [FarmController::class, 'save'])->name('farms.save');
    Route::get('/edit-farms/{id}', [FarmController::class, 'edit'])->name('farms.edit');
    Route::post('/farms/update/{id}', [FarmController::class, 'update'])->name('farms.update');
    Route::get('farms/delete/{id}', [FarmController::class, 'destroy'])->name('farms.delete');
    Route::post('/farms/edit-multiple', [FarmController::class, 'editMultiple'])->name('farms.editMultiple');
    Route::post('/farms/delete-multiple', [FarmController::class, 'deleteMultiple'])->name('farms.deleteMultiple');
    Route::post('/toggle-farm-status', [FarmController::class, 'toggleStatus'])->name('farm.status');

    Route::get('/teams', [TeamController::class, 'index'])->name('teams.index');
    Route::post('/save-teams', [TeamController::class, 'save'])->name('teams.save');
    Route::get('/edit-teams/{id}', [TeamController::class, 'edit'])->name('teams.edit');
    Route::post('/teams/update/{id}', [TeamController::class, 'update'])->name('teams.update');
    Route::get('teams/delete/{id}', [TeamController::class, 'destroy'])->name('teams.delete');
    Route::post('/teams/edit-multiple', [TeamController::class, 'editMultiple'])->name('teams.editMultiple');
    Route::post('/teams/delete-multiple', [TeamController::class, 'deleteMultiple'])->name('teams.deleteMultiple');
    Route::post('/toggle-teams-status', [TeamController::class, 'toggleStatus'])->name('teams.status');

    Route::get('/diseaseT', [DiesaseTController::class, 'index'])->name('diseaseT.index');
    Route::post('/save-diseaseT', [DiesaseTController::class, 'save'])->name('diseaseT.save');
    Route::get('/edit-diseaseT/{id}', [DiesaseTController::class, 'edit'])->name('diseaseT.edit');
    Route::post('/diseaseT/update/{id}', [DiesaseTController::class, 'update'])->name('diseaseT.update');
    Route::get('diseaseT/delete/{id}', [DiesaseTController::class, 'destroy'])->name('diseaseT.delete');
    Route::post('/diseaseT/edit-multiple', [DiesaseTController::class, 'editMultiple'])->name('diseaseT.editMultiple');
    Route::post('/diseaseT/delete-multiple', [DiesaseTController::class, 'deleteMultiple'])->name('diseaseT.deleteMultiple');
    Route::post('/toggle-diseaseT-status', [DiesaseTController::class, 'toggleStatus'])->name('diseaseT.status');

    Route::get('/aworks', [WorkController::class, 'index1'])->name('aworks.index');
    Route::post('/save-aworks', [WorkController::class, 'save1'])->name('aworks.save');
    Route::get('/edit-aworks/{id}', [WorkController::class, 'edit1'])->name('aworks.edit');
    Route::post('/aworks/update/{id}', [WorkController::class, 'update1'])->name('aworks.update');
    Route::get('aworks/delete/{id}', [WorkController::class, 'destroy1'])->name('aworks.delete');
    Route::post('/aworks/edit-multiple', [WorkController::class, 'editMultiple1'])->name('aworks.editMultiple');
    Route::post('/aworks/delete-multiple', [WorkController::class, 'deleteMultiple1'])->name('aworks.deleteMultiple');
    Route::post('/toggle-aworks-status', [WorkController::class, 'toggleStatus1'])->name('aworks.status');
    Route::get('/workers/{worker}/task-stats', [WorkController::class, 'taskStats'])->name('workers.task_stats');

    Route::get('/duty', [DutyController::class, 'index'])->name('duty.index');
    Route::post('/save-duty', [DutyController::class, 'save'])->name('duty.save');
    Route::get('/edit-duty/{id}', [DutyController::class, 'edit'])->name('duty.edit');
    Route::post('/duty/update/{id}', [DutyController::class, 'update'])->name('duty.update');
    Route::get('duty/delete/{id}', [DutyController::class, 'destroy'])->name('duty.delete');
    Route::post('/duty/edit-multiple', [DutyController::class, 'editMultiple'])->name('duty.editMultiple');
    Route::post('/duty/delete-multiple', [DutyController::class, 'deleteMultiple'])->name('duty.deleteMultiple');
    Route::post('/toggle-duty-status', [DutyController::class, 'toggleStatus'])->name('duty.status');

    Route::get('/plotsGD', [AdminGardenPlotController::class, 'index'])->name('plotsGD.index');
    Route::get('/add-plotsGD', [AdminGardenPlotController::class, 'add'])->name('plotsGD.add');
    Route::post('/save-plotsGD', [AdminGardenPlotController::class, 'save'])->name('plotsGD.save');
    Route::get('/edit-plotsGD/{id}', [AdminGardenPlotController::class, 'edit'])->name('plotsGD.edit');
    Route::post('/plotsGD/update/{id}', [AdminGardenPlotController::class, 'update'])->name('plotsGD.update');
    Route::get('plotsGD/delete/{id}', [AdminGardenPlotController::class, 'destroy'])->name('plotsGD.delete');
    Route::post('/plotsGD/edit-multiple', [AdminGardenPlotController::class, 'editMultiple'])->name('plotsGD.editMultiple');
    Route::post('/plotsGD/delete-multiple', [AdminGardenPlotController::class, 'deleteMultiple'])->name('plotsGD.deleteMultiple');
    Route::post('/toggle-plot-status', [AdminGardenPlotController::class, 'toggleStatus'])->name('plotsGD.status');
    Route::get('/map-overview', [AdminGardenPlotController::class, 'overview'])->name('map.overview');
    Route::get('/plants/find', [AdminGardenPlotController::class, 'findByCode']);

    Route::get('/stocks', [InventoryStockController::class, 'index'])->name('stocks.index');
    Route::get('/stocks-history', [InventoryStockController::class, 'indexhts'])->name('stocks.indexhts');
    Route::get('/add-stocks', [InventoryStockController::class, 'add'])->name('stocks.add');
    Route::post('/save-stocks', [InventoryStockController::class, 'save'])->name('stocks.save');
    Route::get('/edit-stocks/{id}', [InventoryStockController::class, 'edit'])->name('stocks.edit');
    Route::post('/stocks/update/{id}', [InventoryStockController::class, 'update'])->name('stocks.update');
    Route::get('stocks/delete/{id}', [InventoryStockController::class, 'destroy'])->name('stocks.delete');
    Route::post('/stocks/edit-multiple', [InventoryStockController::class, 'editMultiple'])->name('stocks.editMultiple');
    Route::post('/stocks/delete-multiple', [InventoryStockController::class, 'deleteMultiple'])->name('stocks.deleteMultiple');
    Route::post('/toggle-stocks-status', [InventoryStockController::class, 'toggleStatus'])->name('stocks.status');
    Route::post('/toggle-stocks-actives', [InventoryStockController::class, 'toggleActives'])->name('stocks.actives');
    Route::get('/reports/inventory/history', [AdminGardenInventoryHistoryController::class, 'index'])
        ->name('inv.history');
    Route::get('/reports/inventory/history/data', [AdminGardenInventoryHistoryController::class, 'data'])
        ->name('inv.history.data');
    Route::get('/inventory/export-excel', [AdminGardenInventoryHistoryController::class, 'exportExcel'])
        ->name('inventory.export');

    Route::get('/crops', [CropController::class, 'index'])->name('crops.index');
    Route::post('/save-crops', [CropController::class, 'save'])->name('crops.save');
    Route::get('/edit-crops/{id}', [CropController::class, 'edit'])->name('crops.edit');
    Route::post('/crops/update/{id}', [CropController::class, 'update'])->name('crops.update');
    Route::get('crops/delete/{id}', [CropController::class, 'destroy'])->name('crops.delete');
    Route::post('/crops/edit-multiple', [CropController::class, 'editMultiple'])->name('crops.editMultiple');
    Route::post('/crops/delete-multiple', [CropController::class, 'deleteMultiple'])->name('crops.deleteMultiple');
    Route::post('/toggle-crop-status', [CropController::class, 'toggleStatus'])->name('crops.status');
    Route::get('/plots/{plot}/plants', [CropController::class, 'byPlot'])->name('plots.plants');
    Route::post('/plots/{plot}/generate-plants', [CropController::class, 'generate'])->name('plots.generatePlants');
    Route::delete('/plots/{plot}/plants', [CropController::class, 'destroyByPlot'])->name('plots.plants.destroy');
    Route::get('/plants/meta', [CropController::class, 'meta']);
    Route::get('/plants/search', [CropController::class, 'search']);

    Route::get('/works', [WorkController::class, 'index'])->name('works.index');
    Route::get('/add-works', [WorkController::class, 'add'])->name('works.add');
    Route::post('/save-works', [WorkController::class, 'save'])->name('works.save');
    Route::get('/edit-works/{id}', [WorkController::class, 'edit'])->name('works.edit');
    Route::post('/works/update/{id}', [WorkController::class, 'update'])->name('works.update');
    Route::get('works/delete/{id}', [WorkController::class, 'destroy'])->name('works.delete');
    Route::post('/works/edit-multiple', [WorkController::class, 'editMultiple'])->name('works.editMultiple');
    Route::post('/works/delete-multiple', [WorkController::class, 'deleteMultiple'])->name('works.deleteMultiple');
    Route::post('/toggle-works-status', [WorkController::class, 'toggleStatus'])->name('works.status');

    Route::get('/plots/{plotID}/plants', [WorkController::class, 'getPlantsByPlot']);
    Route::get('/get-plants-for-plot/{plotID}', function ($plotID) {
        $plants = Plant::where('plotID', $plotID)->get();
        return response()->json($plants);
    });

    Route::get('/e-get-plants-for-plot/{plotID}', function ($plotID) {
        $plants = Plant::with('variety')->where('plotID', $plotID)->get();
        return response()->json($plants);
    });

    Route::get('/api/products-by-category/{categoryID}', function ($categoryID) {
        // $products = App\Models\Product::where('categoryID', $categoryID)->get(['id', 'name']);
        $products = App\Models\Product::where('categoryID', $categoryID)->get();
        return response()->json($products);
    });
    Route::post('/pickings/{id}/toggle-active', [PWareHouseController::class, 'toggleActive'])
        ->name('pickings.toggleActive');

    Route::get('/product/{id}/unit', [PWareHouseController::class, 'getUnit']);

    Route::get('/workevs', [WorkerEvaluationController::class, 'index'])->name('workevs.index');
    Route::post('/save-workevs', [WorkerEvaluationController::class, 'save'])->name('workevs.save');
    Route::get('/edit-workevs/{id}', [WorkerEvaluationController::class, 'edit'])->name('workevs.edit');
    Route::post('/workevs/update/{id}', [WorkerEvaluationController::class, 'update'])->name('workevs.update');
    Route::get('workevs/delete/{id}', [WorkerEvaluationController::class, 'destroy'])->name('workevs.delete');
    Route::post('/workevs/edit-multiple', [WorkerEvaluationController::class, 'editMultiple'])->name('workevs.editMultiple');
    Route::post('/workevs/delete-multiple', [WorkerEvaluationController::class, 'deleteMultiple'])->name('workevs.deleteMultiple');
    Route::post('/toggle-workevs-status', [WorkerEvaluationController::class, 'toggleStatus'])->name('workevs.status');

    Route::get('/decomposes', [DecomposeController::class, 'index'])->name('decomposes.index');
    Route::get('/add-decomposes', [DecomposeController::class, 'add'])->name('decomposes.add');
    Route::post('/save-decomposes', [DecomposeController::class, 'save'])->name('decomposes.save');
    Route::get('/edit-decomposes/{id}', [DecomposeController::class, 'edit'])->name('decomposes.edit');
    Route::post('/decomposes/update/{id}', [DecomposeController::class, 'update'])->name('decomposes.update');
    Route::get('decomposes/delete/{id}', [DecomposeController::class, 'destroy'])->name('decomposes.delete');
    Route::post('/decomposes/edit-multiple', [DecomposeController::class, 'editMultiple'])->name('decomposes.editMultiple');
    Route::post('/decomposes/delete-multiple', [DecomposeController::class, 'deleteMultiple'])->name('decomposes.deleteMultiple');
    Route::post('/toggle-decomposes-status', [DecomposeController::class, 'toggleStatus'])->name('decomposes.status');
    Route::get('/api/stock-items', [DecomposeController::class, 'stockItems']);

    Route::get('/pwarehouses', [PWareHouseController::class, 'index'])->name('pwarehouses.index');
    Route::get('/add-pwarehouses', [PWareHouseController::class, 'add'])->name('pwarehouses.add');
    Route::post('/save-pwarehouses', [PWareHouseController::class, 'save'])->name('pwarehouses.save');
    Route::get('/edit-pwarehouses/{id}', [PWareHouseController::class, 'edit'])->name('pwarehouses.edit');
    Route::post('/pwarehouses/update/{id}', [PWareHouseController::class, 'update'])->name('pwarehouses.update');
    Route::get('pwarehouses/delete/{id}', [PWareHouseController::class, 'destroy'])->name('pwarehouses.delete');
    Route::post('/pwarehouses/edit-multiple', [PWareHouseController::class, 'editMultiple'])->name('pwarehouses.editMultiple');
    Route::post('/pwarehouses/delete-multiple', [PWareHouseController::class, 'deleteMultiple'])->name('pwarehouses.deleteMultiple');
    Route::post('/toggle-pwarehouses-status', [PWareHouseController::class, 'toggleStatus'])->name('pwarehouses.status');

    Route::get('/comments', [CommentController::class, 'index'])->name('comments.index');
    Route::post('/save-comments', [CommentController::class, 'save'])->name('comments.save');
    Route::get('/edit-comments/{id}', [CommentController::class, 'edit'])->name('comments.edit');
    Route::post('/comments/update/{id}', [CommentController::class, 'update'])->name('comments.update');
    Route::get('comments/delete/{id}', [CommentController::class, 'destroy'])->name('comments.delete');
    Route::post('/comments/edit-multiple', [CommentController::class, 'editMultiple'])->name('comments.editMultiple');
    Route::post('/comments/delete-multiple', [CommentController::class, 'deleteMultiple'])->name('comments.deleteMultiple');
    Route::post('/toggle-comments-status', [CommentController::class, 'toggleStatus'])->name('comments.status');

    Route::get('/outputs', [OutputController::class, 'index'])->name('outputs.index');
    Route::get('/add-outputs', [OutputController::class, 'add'])->name('outputs.add');
    Route::post('/save-outputs', [OutputController::class, 'save'])->name('outputs.save');
    Route::get('/edit-outputs/{id}', [OutputController::class, 'edit'])->name('outputs.edit');
    Route::post('/outputs/update/{id}', [OutputController::class, 'update'])->name('outputs.update');
    Route::get('outputs/delete/{id}', [OutputController::class, 'destroy'])->name('outputs.delete');
    Route::post('/outputs/edit-multiple', [OutputController::class, 'editMultiple'])->name('outputs.editMultiple');
    Route::post('/outputs/delete-multiple', [OutputController::class, 'deleteMultiple'])->name('outputs.deleteMultiple');
    Route::post('/toggle-outputs-status', [OutputController::class, 'toggleStatus'])->name('outputs.status');
    Route::get('/api/warehouses/{warehouse}/products', [OutputController::class, 'productsByWarehouse']);

    Route::get('/workers', [WorkerController::class, 'index'])->name('workers.index');
    Route::get('/add-workers', [WorkerController::class, 'add'])->name('workers.add');
    Route::post('/save-workers', [WorkerController::class, 'save'])->name('workers.save');
    Route::get('/edit-workers/{id}', [WorkerController::class, 'edit'])->name('workers.edit');
    Route::post('/workers/update/{id}', [WorkerController::class, 'update'])->name('workers.update');
    Route::get('workers/delete/{id}', [WorkerController::class, 'destroy'])->name('workers.delete');
    Route::post('/workers/edit-multiple', [WorkerController::class, 'editMultiple'])->name('workers.editMultiple');
    Route::post('/workers/delete-multiple', [WorkerController::class, 'deleteMultiple'])->name('workers.deleteMultiple');
    Route::post('/toggle-worker-status', [WorkerController::class, 'toggleStatus'])->name('workers.status');

    Route::get('/diseaseplans', [DiseaseplanController::class, 'index'])->name('diseaseplans.index');
    Route::get('/add-diseaseplans', [DiseaseplanController::class, 'add'])->name('diseaseplans.add');
    Route::post('/save-diseaseplans', [DiseaseplanController::class, 'save'])->name('diseaseplans.save');
    Route::get('/edit-diseaseplans/{id}', [DiseaseplanController::class, 'edit'])->name('diseaseplans.edit');
    Route::post('/diseaseplans/update/{id}', [DiseaseplanController::class, 'update'])->name('diseaseplans.update');
    Route::get('diseaseplans/delete/{id}', [DiseaseplanController::class, 'destroy'])->name('diseaseplans.delete');
    Route::post('/diseaseplans/edit-multiple', [DiseaseplanController::class, 'editMultiple'])->name('diseaseplans.editMultiple');
    Route::post('/diseaseplans/delete-multiple', [DiseaseplanController::class, 'deleteMultiple'])->name('diseaseplans.deleteMultiple');
    Route::post('/toggle-diseaseplan-status', [DiseaseplanController::class, 'toggleStatus'])->name('diseaseplan.status');

    Route::get('/materialproposals', [MaterialProposalController::class, 'index'])->name('materialproposals.index');
    Route::get('/add-materialproposals', [MaterialProposalController::class, 'add'])->name('materialproposals.add');
    Route::post('/save-materialproposals', [MaterialProposalController::class, 'save'])->name('materialproposals.save');
    Route::get('/edit-materialproposals/{id}', [MaterialProposalController::class, 'edit'])->name('materialproposals.edit');
    Route::post('/materialproposals/update/{id}', [MaterialProposalController::class, 'update'])->name('materialproposals.update');
    Route::get('materialproposals/delete/{id}', [MaterialProposalController::class, 'destroy'])->name('materialproposals.delete');
    Route::post('/materialproposals/edit-multiple', [MaterialProposalController::class, 'editMultiple'])->name('materialproposals.editMultiple');
    Route::post('/materialproposals/delete-multiple', [MaterialProposalController::class, 'deleteMultiple'])->name('materialproposals.deleteMultiple');
    Route::post('/toggle-materialproposals-status', [MaterialProposalController::class, 'toggleStatus'])->name('materialproposals.status');

    Route::get('/treatmentslips', [TreatmentSlipController::class, 'index'])->name('treatmentslips.index');
    Route::get('/add-treatmentslips', [TreatmentSlipController::class, 'add'])->name('treatmentslips.add');
    Route::post('/save-treatmentslips', [TreatmentSlipController::class, 'save'])->name('treatmentslips.save');
    Route::get('/edit-treatmentslips/{id}', [TreatmentSlipController::class, 'edit'])->name('treatmentslips.edit');
    Route::post('/treatmentslips/update/{id}', [TreatmentSlipController::class, 'update'])->name('treatmentslips.update');
    Route::get('treatmentslips/delete/{id}', [TreatmentSlipController::class, 'destroy'])->name('treatmentslips.delete');
    Route::post('/treatmentslips/edit-multiple', [TreatmentSlipController::class, 'editMultiple'])->name('treatmentslips.editMultiple');
    Route::post('/treatmentslips/delete-multiple', [TreatmentSlipController::class, 'deleteMultiple'])->name('treatmentslips.deleteMultiple');
    Route::post('/toggle-treatmentslip-status', [TreatmentSlipController::class, 'toggleStatus'])->name('treatmentslip.status');

    Route::get('/treesfelleds', [TreesFelledController::class, 'index'])->name('treesfelleds.index');
    Route::post('/save-treesfelleds', [TreesFelledController::class, 'save'])->name('treesfelleds.save');
    Route::get('/edittreesfelleds/{id}', [TreesFelledController::class, 'edit'])->name('treesfelleds.edit');
    Route::post('/treesfelleds/update/{id}', [TreesFelledController::class, 'update'])->name('treesfelleds.update');
    Route::get('treesfelleds/delete/{id}', [TreesFelledController::class, 'destroy'])->name('treesfelleds.delete');
    Route::post('/treesfelleds/edit-multiple', [TreesFelledController::class, 'editMultiple'])->name('treesfelleds.editMultiple');
    Route::post('/treesfelleds/delete-multiple', [TreesFelledController::class, 'deleteMultiple'])->name('treesfelleds.deleteMultiple');
    Route::post('/toggle-treesfelleds-status', [TreesFelledController::class, 'toggleStatus'])->name('treesfelleds.status');

    Route::get('/units', [WarehousesController::class, 'index_u'])->name('units.index');
    Route::post('/save-units', [WarehousesController::class, 'save_u'])->name('units.save');
    Route::get('/edit-units/{id}', [WarehousesController::class, 'edit_u'])->name('units.edit');
    Route::post('/units/update/{id}', [WarehousesController::class, 'update_u'])->name('units.update');
    Route::get('units/delete/{id}', [WarehousesController::class, 'destroy_u'])->name('units.delete');
    Route::post('/units/edit-multiple', [WarehousesController::class, 'editMultiple_u'])->name('units.editMultiple');
    Route::post('/units/delete-multiple', [WarehousesController::class, 'deleteMultiple_u'])->name('units.deleteMultiple');
    Route::post('/toggle-units-status', [WarehousesController::class, 'toggleStatus_u'])->name('units.status');

    Route::get('/products', [ListMaterialController::class, 'index'])->name('products.index');
    Route::post('/save-products', [ListMaterialController::class, 'save'])->name('products.save');
    Route::get('/edit-products/{id}', [ListMaterialController::class, 'edit'])->name('products.edit');
    Route::post('/products/update/{id}', [ListMaterialController::class, 'update'])->name('products.update');
    Route::get('products/delete/{id}', [ListMaterialController::class, 'destroy'])->name('products.delete');
    Route::post('/products/edit-multiple', [ListMaterialController::class, 'editMultiple'])->name('products.editMultiple');
    Route::post('/products/delete-multiple', [ListMaterialController::class, 'deleteMultiple'])->name('products.deleteMultiple');
    Route::post('/toggle-products-status', [ListMaterialController::class, 'toggleStatus'])->name('products.status');

    Route::get('/seedgardens', [SeedGardenController::class, 'index'])->name('seedgardens.index');
    Route::post('/save-seedgardens', [SeedGardenController::class, 'save'])->name('seedgardens.save');
    Route::get('/edit-seedgardens/{id}', [SeedGardenController::class, 'edit'])->name('seedgardens.edit');
    Route::post('/seedgardens/update/{id}', [SeedGardenController::class, 'update'])->name('seedgardens.update');
    Route::get('seedgardens/delete/{id}', [SeedGardenController::class, 'destroy'])->name('seedgardens.delete');
    Route::post('/seedgardens/edit-multiple', [SeedGardenController::class, 'editMultiple'])->name('seedgardens.editMultiple');
    Route::post('/seedgardens/delete-multiple', [SeedGardenController::class, 'deleteMultiple'])->name('seedgardens.deleteMultiple');
    Route::post('/toggle-seedgardens-status', [SeedGardenController::class, 'toggleStatus'])->name('seedgardens.status');
    Route::post('/seedgardens/confirm-delete-multiple', [SeedGardenController::class, 'confirmDeleteMultiple'])->name('seedgardens.confirm-delete-multiple');
    Route::post('/seedgardens/update-status', [SeedGardenController::class, 'updateStatus']);

    Route::get('/warehouses', [WarehousesController::class, 'index'])->name('warehouses.index');
    Route::post('/save-warehouses', [WarehousesController::class, 'save'])->name('warehouses.save');
    Route::get('/edit-warehouses/{id}', [WarehousesController::class, 'edit'])->name('warehouses.edit');
    Route::post('/warehouses/update/{id}', [WarehousesController::class, 'update'])->name('warehouses.update');
    Route::get('warehouses/delete/{id}', [WarehousesController::class, 'destroy'])->name('warehouses.delete');
    Route::post('/warehouses/edit-multiple', [WarehousesController::class, 'editMultiple'])->name('warehouses.editMultiple');
    Route::post('/warehouses/delete-multiple', [WarehousesController::class, 'deleteMultiple'])->name('warehouses.deleteMultiple');
    Route::post('/toggle-warehouses-status', [WarehousesController::class, 'toggleStatus'])->name('warehouses.status');
    Route::post('/warehouses/confirm-delete-multiple', [WarehousesController::class, 'confirmDeleteMultiple'])->name('warehouses.confirm-delete-multiple');
    Route::post('/warehouses/update-status', [WarehousesController::class, 'updateStatus']);

    Route::get('/categories', [WarehousesController::class, 'index_c'])->name('categories.index');
    Route::post('/save-categories', [WarehousesController::class, 'save_c'])->name('categories.save');
    Route::get('/edit-categories/{id}', [WarehousesController::class, 'edit_c'])->name('categories.edit');
    Route::post('/categories/update/{id}', [WarehousesController::class, 'update_c'])->name('categories.update');
    Route::get('categories/delete/{id}', [WarehousesController::class, 'destroy_c'])->name('categories.delete');
    Route::post('/categories/edit-multiple', [WarehousesController::class, 'editMultiple_c'])->name('categories.editMultiple');
    Route::post('/categories/delete-multiple', [WarehousesController::class, 'deleteMultiple_c'])->name('categories.deleteMultiple');
    Route::post('/toggle-categories-status', [WarehousesController::class, 'toggleStatus_c'])->name('categories.status');
    Route::post('/categories/confirm-delete-multiple', [WarehousesController::class, 'confirmDeleteMultiple_c'])->name('categories.confirm-delete-multiple');
    Route::post('/categories/update-status', [WarehousesController::class, 'updateStatus_c'])->name('categories.status');

    Route::get('/workps', [WorkProposalsController::class, 'index'])->name('workps.index');
    Route::get('/add-workps', [WorkProposalsController::class, 'add'])->name('workps.add');
    Route::get('/add-workps/{taskID}', [WorkProposalsController::class, 'addProposal'])->name('workps.addProposal');
    Route::post('/save-workps', [WorkProposalsController::class, 'save'])->name('workps.save');
    Route::get('/edit-workps/{id}', [WorkProposalsController::class, 'edit'])->name('workps.edit');
    Route::post('/workps/update/{id}', [WorkProposalsController::class, 'update'])->name('workps.update');
    Route::get('workps/delete/{id}', [WorkProposalsController::class, 'destroy'])->name('workps.delete');
    Route::post('/workps/edit-multiple', [WorkProposalsController::class, 'editMultiple'])->name('workps.editMultiple');
    Route::post('/workps/delete-multiple', [WorkProposalsController::class, 'deleteMultiple'])->name('workps.deleteMultiple');
    Route::post('/toggle-workps-status', [WorkProposalsController::class, 'toggleStatus'])->name('workps.status');

    Route::get('/get-farms-by-unit', function (Request $request) {
        $unit = $request->query('unit');
        $farms = \App\Models\Farm::where('unit', $unit)->get(['id', 'farm_name']);
        return response()->json($farms);
    });

    Route::get('/api/get-farms-by-unit', function (Request $request) {
        $unit = $request->query('unit');
        $farms = \App\Models\Farm::where('unit', $unit)->where('status', 'Hoạt động')->get(['id', 'farm_name']);
        return response()->json($farms);
    });

    Route::get('/workers/{id}/task-stats', function ($id) {
        $worker = Worker::find($id);
        if (!$worker) {
            return response()->json(['error' => 'Worker not found'], 404);
        }

        $countWork = GenTask::where('workerID', $id)->count();
        $countCofirm = GenTask::where('workerID', $id)->where('workStatus', 'Duyệt')->count();
        $countUn = GenTask::where('workerID', $id)->where('workStatus', 'Đang chờ')->count();

        return response()->json([
            'countWork' => $countWork,
            'countCofirm' => $countCofirm,
            'countUn' => $countUn
        ]);
    });

    Route::get('/check-login', [CheckLoginController::class, 'index'])->name('checkLogin.index');
    Route::get('/check-action', [CheckActionController::class, 'index'])->name('checkAction.index');


    // Xuất Excel
    Route::get('/export-excel', [ExportExcelController::class, 'exportExcel']);
    // Thêm khu vực trồng bằng excel
    Route::get('/add-excel', [PlotImportController::class, 'add_excel'])->name('add-excel');
    Route::post('/import-plots', [PlotImportController::class, 'importExcel'])->name('import-plots');
    Route::get('/edit-excel', [UpdatePlantingAreaImportController::class, 'edit_excel'])->name('edit-excel');
    Route::post('/edit-import-plantingareas', [UpdatePlantingAreaImportController::class, 'importExcel'])->name('edit-import-plantingareas');

    // Báo cáo
    Route::get('/report', [ReportController::class, 'index'])->name('report.index');

    //     // Cài đặt
    Route::get('/setting', [SettingController::class, 'index'])->name('setting.index');
    Route::post('/settings/update', [SettingController::class, 'update'])->name('settings.update');
    Route::post('/settings/webmap', [SettingController::class, 'updateWm'])->name('settings.wm');
    Route::post('/settings/token', [SettingController::class, 'updateToken'])->name('settings.token');
    Route::post('/settings/update-login', [SettingController::class, 'updateLogin'])->name('settings.updateLogin');
    Route::post('/settings/update-AM', [SettingController::class, 'updateAppMap'])->name('settings.updateWebmap');
    Route::post('/settings/update-runtime', [SettingController::class, 'updateruntime'])->name('settings.updateruntime');
    Route::post('/settings/all-save', [SettingController::class, 'saveAllSettings'])->name('settings.saveAllSettings');
});

Route::get('/login', [LoginController::class, 'loginForm'])->name('login');
Route::post('/login', [LoginController::class, 'handle_login'])->name('handle_login');



Route::get('/get-data', [HomeController::class, 'get_data']);
// Route::get('/createuser', [LoginController::class, 'createuser']);


Route::get('/forgot-password', [LoginController::class, 'forgotIndex'])->name('forgotIndex');
Route::post('/forgot-password', [LoginController::class, 'forgot'])->name('forgot');



Route::post('/logout', [LoginController::class, 'logout'])->name('logout');




// Auth::routes();

Route::post('/change-location', [WarehouseController::class, 'change_location']);
Route::post('/store-location', [WarehouseController::class, 'store_location']);
Route::post('/delete-all', [BatchController::class, 'delete_all']);
Route::post('/export', [WarehouseController::class, 'export'])->name('wexport');

Route::delete('/delete-rubber-items', [RubberController::class, 'delete_items'])->name('rubber-delete-items');
Route::delete('/delete-rubber-datas', [RubberController::class, 'delete_datas'])->name('rubber-delete-datas');
Route::delete('/delete-rolling-items', [RollingController::class, 'delete_items'])->name('rolling-delete-items');
Route::delete('/delete-machining-items', [MachineController::class, 'delete_items'])->name('machining-delete-items');
Route::delete('/delete-heat-items', [HeatController::class, 'delete_items'])->name('heat-delete-items');
Route::delete('/delete-bale-items', [BaleController::class, 'delete_items'])->name('bale-delete-items');
Route::delete('/delete-batch-items', [BatchController::class, 'delete_items'])->name('batch-delete-items');

Route::get('/factory/material-entry', [MaterialController::class, 'createFactoryEntry'])->name('factory.material.entry');
Route::post('/factory/material-entry', [MaterialController::class, 'storeFactoryData'])->name('factory.material.store');

Route::post('/update-reset-time', [ResetTimeController::class, 'update']);

Route::post('/update-contract-status', [ContractController::class, 'updateStatus']);

Route::post('/update-shipment', [ShipmentController::class, 'updateShipment']);


Route::post('/adjust-time', [HeatController::class, 'adjustTime'])->name('adjust-time');

Route::get('/export-excel', [ExportExcelController::class, 'index'])->name('export-excel');
Route::get('/download-excel', [ExportExcelController::class, 'export'])->name('download-excel');
Route::get('/download-tntl', [ExportExcelController::class, 'export_tntl'])->name('download-tntl');
Route::get('/download-cvtt-f', [ExportExcelController::class, 'export_cvtt'])->name('download-cvtt');
Route::get('/download-gchtt', [ExportExcelController::class, 'export_gchtt'])->name('download-gchtt');
Route::get('/download-gcntt', [ExportExcelController::class, 'export_gcntt'])->name('download-gcntt');
Route::get('/download-rl', [ExportExcelController::class, 'export_rl'])->name('download-rl');
Route::post('/download-bc', [ExportExcelController::class, 'export_bc'])->name('download-bc');
Route::get('/download-crb', [ExportExcelController::class, 'checkrubber'])->name('download-crb');

Route::get('/download-gch', [ExportExcelController::class, 'check_gch'])->name('download-gch');
Route::get('/download-gcn', [ExportExcelController::class, 'check_gcn'])->name('download-gcn');
Route::get('/download-crl', [ExportExcelController::class, 'check_rl'])->name('download-crl');

Route::get('/download-ttnl', [RubberController::class, 'downloadTnnl'])->name('downloadTnnl');

Route::get('/filter-batches', [HomeController::class, 'filterBatches']);
Route::get('/batchesEp', [BatchesEpController::class, 'index']);
Route::post('/batchesEp/export', [BatchesEpController::class, 'exportEp'])->name('batchesEp.export');
// Route::group(['middleware' => ['isAdmin']], function () {
Route::get('all-permissions', [PermissionController::class, 'all_permissions'])->name('all.permissions');
Route::post('add-permissions', [PermissionController::class, 'store'])->name('store.permissions');
Route::get('edit-permissions/{permission}', [PermissionController::class, 'show'])->name('show.permissions');
Route::post('edit-permissions/{permission}', [PermissionController::class, 'update'])->name('edit.permissions');
Route::delete('delete-permissions/{permission}', [PermissionController::class, 'delete'])->name('delete.permissions');

Route::get('all-roles', [RoleController::class, 'all_roles'])->name('all.roles');
Route::post('add-roles', [RoleController::class, 'store'])->name('store.roles');
Route::get('edit-roles/{role}', [RoleController::class, 'show'])->name('show.roles');
Route::post('edit-roles/{role}', [RoleController::class, 'update'])->name('edit.roles');
Route::delete('delete-roles/{role}', [RoleController::class, 'delete'])->name('delete.roles');

Route::get('give-permission/{role}', [RoleController::class, 'addPermissionToRole'])->name('show.per');
Route::post('give-permission/{role}', [RoleController::class, 'postPermissionToRole']);

Route::get('all-users', [UserControllerGD::class, 'all_users'])->name('all.users');
Route::post('add-users', [UserControllerGD::class, 'store'])->name('store.users');
Route::get('edit-users/{users}', [UserControllerGD::class, 'show'])->name('show.users');
Route::post('edit-users/{users}', [UserControllerGD::class, 'update'])->name('edit.users');
Route::delete('delete-users/{users}', [UserControllerGD::class, 'delete'])->name('delete.users');
Route::get('filter-selects', [UserControllerGD::class, 'all_users'])->name('filter.users');

Route::middleware(['permission:Danh Sách Chức Vụ'])->get('/duty', [DutyController::class, 'index'])->name('duty.index');
Route::middleware(['permission:Thêm Chức Vụ'])->post('/save-duty', [DutyController::class, 'save'])->name('duty.save');
Route::middleware(['permission:Sửa Chức Vụ'])->get('/edit-duty/{id}', [DutyController::class, 'edit'])->name('duty.edit');
Route::middleware(['permission:Xóa Chức Vụ'])->post('/duty/delete-multiple', [DutyController::class, 'deleteMultiple'])->name('farms.deleteMultiple');

Route::middleware(['permission:Danh Sách Tổ'])->get('/teams', [TeamController::class, 'index'])->name('teams.index');
Route::middleware(['permission:Thêm Tổ'])->post('/save-teams', [TeamController::class, 'save'])->name('teams.save');
Route::middleware(['permission:Sửa Tổ'])->get('/edit-teams/{id}', [TeamController::class, 'edit'])->name('teams.edit');
Route::middleware(['permission:Xóa Tổ'])->post('/teams/delete-multiple', [TeamController::class, 'deleteMultiple'])->name('teams.deleteMultiple');

Route::middleware(['permission:Danh Sách Công Nhân'])->get('/workers', [WorkerController::class, 'index'])->name('workers.index');
Route::middleware(['permission:Thêm Công Nhân'])->get('/add-workers', [WorkerController::class, 'add'])->name('workers.add');
Route::middleware(['permission:Sửa Công Nhân'])->post('/update-workers/{id}', [WorkerController::class, 'update'])->name('workers.update');
Route::middleware(['permission:Xóa Công Nhân'])->post('/workers/delete-multiple', [WorkerController::class, 'deleteMultiple'])->name('workers.deleteMultiple');

Route::middleware(['permission:Danh Sách Loại Công Việc'])->get('/aworks', [WorkController::class, 'index1'])->name('aworks.index');
Route::middleware(['permission:Thêm Loại Công Việc'])->post('/add-aworks', [WorkController::class, 'save1'])->name('aworks.add');
Route::middleware(['permission:Sửa Loại Công Việc'])->post('/update-aworks/{id}', [WorkController::class, 'update1'])->name('aworks.update');
Route::middleware(['permission:Xóa Loại Công Việc'])->post('/aworks/delete-multiple', [WorkController::class, 'deleteMultiple1'])->name('deletedeleteMultiple');

Route::middleware(['permission:Danh Sách Phân Công'])->get('/works', [WorkController::class, 'index'])->name('works.index');
Route::middleware(['permission:Thêm Phân Công'])->get('/add-works', [WorkController::class, 'add'])->name('works.add');
Route::middleware(['permission:Sửa Phân Công'])->get('/edit-works/{id}', [WorkController::class, 'edit'])->name('works.edit');
Route::middleware(['permission:Xóa Phân Công'])->post('/works/delete-multiple', [WorkController::class, 'deleteMultiple'])->name('works.deleteMultiple');

Route::middleware(['permission:Danh Sách Đề Xuất'])->get('/workps', [WorkProposalsController::class, 'index'])->name('workps.index');
Route::middleware(['permission:Thêm Đề Xuất'])->get('/add-workps', [WorkProposalsController::class, 'add'])->name('workps.add');
Route::middleware(['permission:Sửa Đề Xuất'])->post('/update-workps/{id}', [WorkProposalsController::class, 'update'])->name('workps.update');
Route::middleware(['permission:Xóa Đề Xuất'])->post('/workps/delete-multiple', [WorkProposalsController::class, 'deleteMultiple'])->name('workps.deleteMultiple');

Route::middleware(['permission:Danh Sách Đánh Giá'])->get('/comments', [CommentController::class, 'index'])->name('comments.index');
Route::middleware(['permission:Thêm Đánh Giá'])->post('/save-comments', [CommentController::class, 'save'])->name('comments.save');
Route::middleware(['permission:Sửa Đánh Giá'])->post('/update-comments/{id}', [CommentController::class, 'update'])->name('comments.update');
Route::middleware(['permission:Xóa Đánh Giá'])->post('/comments/delete-multiple', [CommentController::class, 'deleteMultiple'])->name('comments.deleteMultiple');


    //midw tài khoản
    // Route::middleware(['permission:Danh Sách Tài Khoản'])->get('/all-users', [UserController::class, 'all_users'])->name('all.users');
    // Route::middleware(['permission:Thêm Tài Khoản'])->post('/add-users', [UserController::class, 'store'])->name('store.users');
    // Route::middleware(['permission:Sửa Tài Khoản'])->get('/edit-users/{users}', [UserController::class, 'show'])->name('show.users');
    // Route::middleware(['permission:Xóa Tài Khoản'])->delete('/delete-users/{users}', [UserController::class, 'delete'])->name('delete.users');
// });
