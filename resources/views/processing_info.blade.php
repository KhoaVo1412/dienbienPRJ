@extends('layouts.myapp')

@section('content')
<div class="container-fluid">
    <h4 class="fw-bold">Thông Tin Gia Công Hạt Nhiệt và Ra Lò Ép Kiện</h4>

    @php
    $defaultFrom = request('filter_date_range_from') ?? \Carbon\Carbon::today()->subDays(30)->format('Y-m-d');
    $defaultTo = request('filter_date_range_to') ?? '';
    $areaVal = request('filter_area', '');
    $linkVal = request('filter_link', '');
    @endphp

    <form id="filter-form" method="GET" action="#" class="mb-4" autocomplete="off">
        <div class="row align-items-end g-3">
            <div class="col-md-3">
                <label for="filter_date_range_from" class="form-label">Từ ngày</label>
                <input type="date" name="filter_date_range_from" id="filter_date_range_from" class="form-control"
                    value="{{ $defaultFrom }}">
            </div>

            <div class="col-md-3">
                <label for="filter_date_range_to" class="form-label">Đến ngày</label>
                <input type="date" name="filter_date_range_to" id="filter_date_range_to" class="form-control"
                    value="{{ $defaultTo }}">
            </div>

            <div class="col-md-2">
                <label for="filter_area" class="form-label">Nguồn nguyên liệu</label>
                <select name="filter_area" id="filter_area" class="form-select">
                    <option value="" {{ $areaVal==='' ? 'selected' : '' }}>Tất Cả</option>
                    <option value="NLNT1" {{ $areaVal==='NLNT1' ? 'selected' : '' }}>NLNT1</option>
                    <option value="NLNT2" {{ $areaVal==='NLNT2' ? 'selected' : '' }}>NLNT2</option>
                    <option value="NLNT3" {{ $areaVal==='NLNT3' ? 'selected' : '' }}>NLNT3</option>
                    <option value="NLNT4" {{ $areaVal==='NLNT4' ? 'selected' : '' }}>NLNT4</option>
                    <option value="NLNT5" {{ $areaVal==='NLNT5' ? 'selected' : '' }}>NLNT5</option>
                    <option value="NLNT6" {{ $areaVal==='NLNT6' ? 'selected' : '' }}>NLNT6</option>
                    <option value="NLNT7" {{ $areaVal==='NLNT7' ? 'selected' : '' }}>NLNT7</option>
                    <option value="NLNT8" {{ $areaVal==='NLNT8' ? 'selected' : '' }}>NLNT8</option>
                    <option value="NLTNSR" {{ $areaVal==='NLTNSR' ? 'selected' : '' }}>NLTNSR</option>
                    <option value="NLTM" {{ $areaVal==='NLTM' ? 'selected' : '' }}>THU MUA</option>
                </select>
            </div>

            <div class="col-md-2">
                <label for="filter_link" class="form-label">Dây chuyền</label>
                <select name="filter_link" id="filter_link" class="form-select">
                    <option value="" {{ $linkVal==='' ? 'selected' : '' }}>Tất cả</option>
                    <option value="3" {{ $linkVal==='3' ? 'selected' : '' }}>3 tấn</option>
                    <option value="6" {{ $linkVal==='6' ? 'selected' : '' }}>6 tấn</option>
                </select>
            </div>

            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100"><i
                        class="fa-solid fa-magnifying-glass"></i></button>
                <button type="button" id="btn-reset-filter" class="btn btn-outline-secondary"><i
                        class="fa-solid fa-repeat"></i></button>
            </div>
        </div>
    </form>
    <div class="d-flex justify-content-end align-items-center mt-3">
        <button class="addBtn  btn my-3 btn-dark">Thêm thùng</button>
    </div>

    @include('partials.errors')
    <div class="card mb-4 form-machine">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Thêm lệnh</h5>
        </div>
        <div class="card-body">

            <form action="{{ route('machining.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="mb-3 col-lg-4">
                        <label class="form-label">Nhà ủ</label>
                        <select name="curing_house" class="form-select w-100" id="curing_house" required>
                            <option value="">Chọn nhà ủ</option>
                            @foreach ($combinedAreas as $item)
                            <option value="{{ $item->id }}" data-containing="{{ $item->containing }}"
                                data-house-code="{{ $item->code }}">{{ $item->code }}</option>
                            @endforeach
                        </select>

                    </div>

                    <div class="mb-3 col-lg-4">
                        <label class="form-label">Vị trí</label>
                        <select name="location" id="location" class="form-select w-100">
                            <option value="A1" data-house="NLCVNT1">A1</option>
                            <option value="A2" data-house="NLCVNT1">A2</option>
                            <option value="A3" data-house="NLCVNT1">A3</option>
                            <option value="A4" data-house="NLCVNT1">A4</option>
                            <option value="A5" data-house="NLCVNT1">A5</option>
                            <option value="A6" data-house="NLCVNT1">A6</option>
                            <option value="A7" data-house="NLCVNT1">A7</option>
                            <option value="A8" data-house="NLCVNT1">A8</option>
                            <option value="A9" data-house="NLCVNT1">A9</option>
                            <option value="A10" data-house="NLCVNT1">A10</option>

                            <option value="B1" data-house="NLCVNT2">B1</option>
                            <option value="B2" data-house="NLCVNT2">B2</option>
                            <option value="B3" data-house="NLCVNT2">B3</option>
                            <option value="B4" data-house="NLCVNT2">B4</option>
                            <option value="B5" data-house="NLCVNT2">B5</option>
                            <option value="B6" data-house="NLCVNT2">B6</option>
                            <option value="B7" data-house="NLCVNT2">B7</option>
                            <option value="B8" data-house="NLCVNT2">B8</option>
                            <option value="B9" data-house="NLCVNT2">B9</option>
                            <option value="B10" data-house="NLCVNT2">B10</option>

                            <option value="C1" data-house="NLCVNT3">C1</option>
                            <option value="C2" data-house="NLCVNT3">C2</option>
                            <option value="C3" data-house="NLCVNT3">C3</option>
                            <option value="C4" data-house="NLCVNT3">C4</option>
                            <option value="C5" data-house="NLCVNT3">C5</option>
                            <option value="C6" data-house="NLCVNT3">C6</option>
                            <option value="C7" data-house="NLCVNT3">C7</option>
                            <option value="C8" data-house="NLCVNT3">C8</option>
                            <option value="C9" data-house="NLCVNT3">C9</option>
                            <option value="C10" data-house="NLCVNT3">C10</option>

                            <option value="D1" data-house="NLCVNT6">D1</option>
                            <option value="D2" data-house="NLCVNT6">D2</option>
                            <option value="D3" data-house="NLCVNT6">D3</option>
                            <option value="D4" data-house="NLCVNT6">D4</option>
                            <option value="D5" data-house="NLCVNT6">D5</option>
                            <option value="D6" data-house="NLCVNT6">D6</option>
                            <option value="D7" data-house="NLCVNT6">D7</option>
                            <option value="D8" data-house="NLCVNT6">D8</option>
                            <option value="D9" data-house="NLCVNT6">D9</option>
                            <option value="D10" data-house="NLCVNT6">D10</option>

                            <option value="E1" data-house="NLCVNT4">E1</option>
                            <option value="E2" data-house="NLCVNT4">E2</option>
                            <option value="E3" data-house="NLCVNT4">E3</option>
                            <option value="E4" data-house="NLCVNT4">E4</option>
                            <option value="E5" data-house="NLCVNT4">E5</option>
                            <option value="E6" data-house="NLCVNT4">E6</option>
                            <option value="E7" data-house="NLCVNT4">E7</option>
                            <option value="E8" data-house="NLCVNT4">E8</option>
                            <option value="E9" data-house="NLCVNT4">E9</option>
                            <option value="E10" data-house="NLCVNT4">E10</option>

                            <option value="F1" data-house="NLCVNT5">F1</option>
                            <option value="F2" data-house="NLCVNT5">F2</option>
                            <option value="F3" data-house="NLCVNT5">F3</option>
                            <option value="F4" data-house="NLCVNT5">F4</option>
                            <option value="F5" data-house="NLCVNT5">F5</option>
                            <option value="F6" data-house="NLCVNT5">F6</option>
                            <option value="F7" data-house="NLCVNT5">F7</option>
                            <option value="F8" data-house="NLCVNT5">F8</option>
                            <option value="F9" data-house="NLCVNT5">F9</option>
                            <option value="F10" data-house="NLCVNT5">F10</option>

                            <option value="G1" data-house="NLCVNT7">G1</option>
                            <option value="G2" data-house="NLCVNT7">G2</option>
                            <option value="G3" data-house="NLCVNT7">G3</option>
                            <option value="G4" data-house="NLCVNT7">G4</option>
                            <option value="G5" data-house="NLCVNT7">G5</option>
                            <option value="G6" data-house="NLCVNT7">G6</option>
                            <option value="G7" data-house="NLCVNT7">G7</option>
                            <option value="G8" data-house="NLCVNT7">G8</option>
                            <option value="G9" data-house="NLCVNT7">G9</option>
                            <option value="G10" data-house="NLCVNT7">G10</option>

                            <option value="H1" data-house="NLCVNT8">H1</option>
                            <option value="H2" data-house="NLCVNT8">H2</option>
                            <option value="H3" data-house="NLCVNT8">H3</option>
                            <option value="H4" data-house="NLCVNT8">H4</option>
                            <option value="H5" data-house="NLCVNT8">H5</option>
                            <option value="H6" data-house="NLCVNT8">H6</option>
                            <option value="H7" data-house="NLCVNT8">H7</option>
                            <option value="H8" data-house="NLCVNT8">H8</option>
                            <option value="H9" data-house="NLCVNT8">H9</option>
                            <option value="H10" data-house="NLCVNT8">H10</option>

                            <option value="I1" data-house="NLCVTM">I1</option>
                            <option value="I2" data-house="NLCVTM">I2</option>
                            <option value="I3" data-house="NLCVTM">I3</option>
                            <option value="I4" data-house="NLCVTM">I4</option>
                            <option value="I5" data-house="NLCVTM">I5</option>
                            <option value="I6" data-house="NLCVTM">I6</option>
                            <option value="I7" data-house="NLCVTM">I7</option>
                            <option value="I8" data-house="NLCVTM">I8</option>
                            <option value="I9" data-house="NLCVTM">I9</option>
                            <option value="I10" data-house="NLCVTM">I10</option>

                            <option value="J1" data-house="NLCVTNSR">J1</option>
                            <option value="J2" data-house="NLCVTNSR">J2</option>
                            <option value="J3" data-house="NLCVTNSR">J3</option>
                            <option value="J4" data-house="NLCVTNSR">J4</option>
                            <option value="J5" data-house="NLCVTNSR">J5</option>
                            <option value="J6" data-house="NLCVTNSR">J6</option>
                            <option value="J7" data-house="NLCVTNSR">J7</option>
                            <option value="J8" data-house="NLCVTNSR">J8</option>
                            <option value="J9" data-house="NLCVTNSR">J9</option>
                            <option value="J10" data-house="NLCVTNSR">J10</option>
                        </select>
                    </div>

                    <div class="mb-3 col-lg-4">
                        <label class="form-label">Ngày cán vắt</label>
                        <select name="rolling_code" class="form-select w-100" id="rollingSelect">
                            <option value="">Chọn ngày</option>
                            @foreach ($rollings as $item)
                            @if ($item->status == 0)
                            <option value="{{$item->id}}"
                                data-maxval="{{$item->remaining ? $item->remaining : $item->weight_to_roll}}"
                                data-house="{{$item->house->code}}">
                                ({{$item->id}}) {{\Carbon\Carbon::parse($item->date)->format('d/m/Y')}}
                                ( còn lại {{$item->remaining ? $item->remaining : $item->weight_to_roll}}kg
                                {{$item->area->code}})
                            </option>
                            @endif
                            @endforeach
                        </select>
                    </div>



                    <div class="mb-3 col-lg-4">
                        <label class="form-label">Dây chuyền</label>
                        <select name="link" class="form-select custom-select w-100 rolling-code-select">
                            @if (Gate::allows('admin') || Gate::allows('3t'))
                            <option value="3">3T/H</option>
                            @endif

                            @if (Gate::allows('admin') || Gate::allows('6t'))
                            <option value="6">6T/H</option>
                            @endif
                        </select>
                    </div>


                    <div class="mb-3 col-lg-4">
                        <label class="form-label">Số thùng</label>
                        <input type="number" required name="drums" id="" min="1" class="form-control">
                    </div>




                    <div class="mb-3 col-lg-4">
                        <label class="form-label">Khối lượng cán</label>
                        <input type="number" min="0" name="weight" id="weight" class="form-control">
                    </div>

                    <div class="mb-3 col-lg-4">
                        <label class="form-label">Ngày thực hiện</label>
                        <input type="date" name="date" id="dateInput" class="form-control">
                    </div>

                    <!-- <div class="mb-3 col-lg-4">
                    <label class="form-label">Thời gian thùng đầu</label>
                    <input type="date" name="time" id="timeInput" class="form-control" required>
                </div>

                <div class="mb-3 col-lg-4">
                    <label class="form-label">Số phút xử lý</label>
                    <input type="number" min="1" name="duration" class="form-control" required>
                </div> -->

                    <div class="mb-3 col-lg-4">
                        <label class="form-label">Tạp chất loại bỏ</label>
                        <input type="text" name="impurity_removing" required class="form-control"
                            value="Cát, lá cây, dăm cạo">
                    </div>

                    <div class="mb-3 col-lg-4">
                        <label class="form-label">Bề dày tờ mủ (mm)</label>
                        <input type="text" name="thickness" required class="form-control" value="0.8">
                    </div>

                    <div class="mb-3 col-lg-4">
                        <label class="form-label">Trạng thái cốm</label>
                        <input type="text" required name="trang_thai_com" class="form-control" value="đồng đều">
                    </div>


                    <button type="submit" class="btn btn-primary mt-2">Thực hiện</button>
                </div>
            </form>
        </div>
    </div>
    {{-- <script>
        $(function () {
        const $house   = $("#curing_house");
        const $loc     = $("#location");
        const $rolling = $("#rollingSelect");
        const $weight  = $("#weight");

        const ALL_LOC_OPTS  = $loc.find("option").clone();
        const ALL_ROLL_OPTS = $rolling.find("option").clone();

        function rebuildSelect($select, allOptions, predicate) {
            const frag = document.createDocumentFragment();
            allOptions.each(function () {
            const $opt = $(this);
            if (predicate($opt)) {
                frag.appendChild($opt.clone()[0]);
            }
            });
            $select.empty().append(frag);
        }

        function applyMax(autofill = false) {
            const $opt = $rolling.find("option:selected");
            const max  = parseFloat($opt.data("maxval")) || 0;

            if (max > 0) {
            $weight.attr("max", max);
            if (autofill) $weight.val(max);
            $weight.attr("placeholder", "≤ " + max + " kg");
            } else {
            $weight.removeAttr("max");
            if (autofill) $weight.val("");
            $weight.removeAttr("placeholder");
            }
        }

        function onHouseChange({ autofill = true } = {}) {
            const code = $house.find("option:selected").data("house-code") || "";

            rebuildSelect($loc, ALL_LOC_OPTS, function ($o) {
            const v = $o.val();
            return !v || ($o.data("house") === code);
            });
            const firstLocVal = $loc.find("option").filter(function(){ return $(this).val(); }).first().val() || "";
            $loc.val(firstLocVal);

            rebuildSelect($rolling, ALL_ROLL_OPTS, function ($o) {
            const v = $o.val();
            return !v || ($o.data("house") === code);
            });
            const firstRollVal = $rolling.find("option").filter(function(){ return $(this).val(); }).first().val() || "";
            $rolling.val(firstRollVal);

            applyMax(autofill);
        }

        $house.on("change", function(){ onHouseChange({autofill:true}); });
        $rolling.on("change", function(){ applyMax(false); });

        if ($house.val()) {
            onHouseChange({autofill:true});
        } else {
            const firstHouse = $house.find("option").filter(function(){ return $(this).val(); }).first().val();
            if (firstHouse) {
            $house.val(firstHouse);
            onHouseChange({autofill:true});
            }
        }
        });
    </script> --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const btnReset = document.getElementById('btn-reset-filter');
            if (!btnReset) return;

            btnReset.addEventListener('click', function () {
            const $ = (sel) => document.querySelector(sel);
            const today = new Date();
            const pad = (n) => String(n).padStart(2, '0');
            const thirtyAgo = new Date(today.getFullYear(), today.getMonth(), today.getDate() - 30);
            const fmt = (d) => `${d.getFullYear()}-${pad(d.getMonth()+1)}-${pad(d.getDate())}`;

            $('#filter_date_range_from').value = fmt(thirtyAgo);
            $('#filter_date_range_to').value   = '';
            $('#filter_area').value            = '';
            $('#filter_link').value            = '';

            if (window.DataTable) {
                try {
                const dt = DataTable.tables({ api: true }).to$ ? new DataTable('#processing-info-table') : null;
                } catch (e) {}
            }
            if (window.table && typeof window.table.ajax?.reload === 'function') {
                window.table.ajax.reload();
            } else if (typeof jQuery !== 'undefined' && jQuery.fn.dataTable) {
                jQuery('#processing-info-table').DataTable().ajax.reload();
            }
            });
        });
    </script>
    <div id="row-action-bar" class="d-none mb-3 border rounded p-2 bg-white shadow-sm">
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <div class="text-muted">
                Đang chọn thùng: <strong id="row-action-name">—</strong>
                <span class="ms-3">Mã: <code id="row-action-id">—</code></span>
            </div>

            <div class="ms-auto d-flex gap-2">
                <button type="button" class="btn btn-outline-secondary btn-sm" id="btn-canvat">Sửa Cán vắt</button>
                <button type="button" class="btn btn-outline-primary btn-sm" id="btn-hat">Sửa Gia công hạt</button>
                <button type="button" class="btn btn-outline-danger  btn-sm" id="btn-nhiet">Sửa Gia công nhiệt</button>
                <button type="button" class="btn btn-outline-success btn-sm" id="btn-ralo">Sửa Ra lò/Ép kiện</button>
            </div>
        </div>
        <input type="hidden" id="current-drum-id" value="">
    </div>


    <div class="table-responsive">
        <table id="processing-info-table" class="ui table table-striped table-bordered w-100">
            <thead>
                <tr class="section-header">
                    <th rowspan="2" class="text-center">
                        <input type="checkbox" id="select-all" class="form-check-input">
                    </th>
                    <th colspan="9">Thông Tin Chung</th>
                    <th colspan="5">Gia Công Hạt</th>
                    <th colspan="6">Gia Công Nhiệt</th>
                    <th colspan="4" class="blue-header">Ra Lò - Ép Kiện</th>
                </tr>
                <tr class="sub-header">
                    <th>Dây chuyền</th>
                    <th>Tên thùng</th>
                    <th>Trạng thái</th>
                    <th>Ca sản xuất</th>
                    <th>Sự cố trong ca</th>
                    <th>Ghi chú</th>
                    <th>Nguồn nguyên liệu</th>
                    <th>Nhà ủ</th>
                    <th>Ngày cán vắt</th>

                    <th>Ngày gia công</th>
                    <th>Giờ gia công</th>
                    <th>Bè dày tờ mủ</th>
                    <th>Trạng thái côm</th>
                    <th>Tạp chất loại bỏ</th>

                    <th>Ngày sấy</th>
                    <th>Lò</th>
                    <th>Thời gian bắt đầu sấy</th>
                    <th>Nhiệt độ T1</th>
                    <th>Nhiệt độ T2</th>
                    <th>Thời gian sấy (phút)</th>

                    <th>Thời gian ra lò</th>
                    <th>Ngày ra lò</th>
                    <th>Bành</th>
                    <th>Lô hàng</th>
                </tr>
            </thead>
            <input type="hidden" id="current-rolling-id" value="">
            {{-- DataTables --}}
        </table>
    </div>
    <ul class="nav nav-tabs pt-10" id="overviewTab" role="tablist">
        {{-- 1: Machine --}}
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="machine-tab" data-bs-toggle="tab" data-bs-target="#machine-content"
                type="button" role="tab" aria-controls="machine-content" aria-selected="true">
                Gia Công Hạt
            </button>
        </li>
        {{-- 2: Heat --}}
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="heat-tab" data-bs-toggle="tab" data-bs-target="#heat-content" type="button"
                role="tab" aria-controls="heat-content" aria-selected="false">
                Xử Lý Nhiệt
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="bale-tab" data-bs-toggle="tab" data-bs-target="#bale-content" type="button"
                role="tab" aria-controls="bale-content" aria-selected="false">
                Ép Kiện
            </button>
        </li>
        {{-- 3: Batch --}}
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="batch-tab" data-bs-toggle="tab" data-bs-target="#batch-content" type="button"
                role="tab" aria-controls="batch-content" aria-selected="false">
                Đóng Gói (Lô)
            </button>
        </li>
    </ul>

    <div class="tab-content" id="overviewTabContent" style="border: 1px solid #ddd; border-top: none; padding: 15px;">
        {{-- (Machine) --}}
        <div class="tab-pane fade show active" id="machine-content" role="tabpanel" aria-labelledby="machine-tab">
            @include('over_v.ov_machine', $machineData)
        </div>
        {{-- (Heat) --}}
        <div class="tab-pane fade" id="heat-content" role="tabpanel" aria-labelledby="heat-tab">
            @include('over_v.ov_heat', $heatData)
        </div>
        <div class="tab-pane fade" id="bale-content" role="tabpanel" aria-labelledby="bale-tab">
            @include('over_v.ov_bale', $baleData)
        </div>
        {{-- (Batch) --}}
        <div class="tab-pane fade" id="batch-content" role="tabpanel" aria-labelledby="batch-tab">
            {{-- @include('over_v.ov_batch', $batchData) --}}
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
        
        const buttons = document.querySelectorAll('.overview-toggle-btn');

        buttons.forEach(button => {
            button.addEventListener('click', function() {
                
                const targetSelector = this.getAttribute('data-target');
                const targetSection = document.querySelector(targetSelector);

                const isVisible = targetSection.style.display === 'block';

                if (isVisible) {
                    targetSection.style.display = 'none';
                    this.classList.remove('active');
                } else {
                    targetSection.style.display = 'block';
                    this.classList.add('active');
                }
                
            });
        });
        });
    </script>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (window.processingTable) return;
        const table = new DataTable('#processing-info-table', {
            processing: true,
            serverSide: true,
            paging: true,
            pageLength: 25,
            info: true,
            deferRender: true,
            fixedHeader: true,
            fixedColumns: { start: 4 },
            scrollX: true,
            scrollY: '80vh',
            scrollCollapse: true,
            autoWidth: false,
            order: [[10, 'desc']],
            rowId: 'drum_id',
            ajax: {
                url: '{{ route("processing.data") }}',
                data: function (d) {
                    d.filter_date_range_from = document.getElementById('filter_date_range_from')?.value || '';
                    d.filter_date_range_to   = document.getElementById('filter_date_range_to')?.value   || '';
                    d.filter_area            = document.getElementById('filter_area')?.value            || '';
                    d.filter_link            = document.getElementById('filter_link')?.value            || '';
                },
                error: function (xhr) {
                    console.error('DT Ajax error:', xhr.status, xhr.responseText);
                    alert('Không tải được dữ liệu (HTTP ' + xhr.status + '). Kiểm tra console để biết chi tiết.');
                }
            },
            columns: [
            {
                data: null, orderable: false, searchable: false,
                defaultContent: '', render: DataTable.render.select(),
                className: 'dt-select', width: '32px'
            },
            // --- 9 cột "Thông Tin Chung"
            { data: 'link' },
            { data: 'name' },
            { data: 'status', orderable: false, searchable: false },
            { data: 'supervisor',   defaultContent: '' },
            { data: null,           defaultContent: '' },
            { data: null,           defaultContent: '' },
            { data: 'from_farm',    defaultContent: '' },
            { data: 'curing_house_code', defaultContent: '' },
            { data: 'date_curing_dmy',   orderable: false },
            // --- 5 cột "Gia Công Hạt"
            { data: 'drum_date_dmy' }, 
            { data: 'time',               defaultContent: '' },
            { data: 'thickness',          defaultContent: '' },
            { data: 'trang_thai_com',     defaultContent: '' },
            { data: 'impurity_removing',  defaultContent: '' },
            // --- 6 cột "Gia Công Nhiệt"
            { data: 'heated_start_date',  orderable: false },
            { data: 'oven',               defaultContent: '' },
            { data: 'heated_start_time',  orderable: false },
            { data: 'temp',               defaultContent: '' },
            { data: 'temp2',              defaultContent: '' },
            { data: 'time_to_dry',        defaultContent: '' },
            // --- 4 cột "Ra Lò - Ép Kiện"
            { data: 'heated_end_time',    orderable: false },
            { data: 'heated_end_date',    orderable: false },
            { data: 'bale_counts',        defaultContent: '' },
            { data: 'batch_codes',        defaultContent: '' },
            ],
            select: {
                style: 'single',
                // style: 'multi',
                // items: 'row',
                // selector: 'td.dt-select, td.dt-select input.dt-select-checkbox'
            },
            language: {
                sProcessing: 'Đang xử lý...',
                sLengthMenu: 'Hiển thị _MENU_ mục trên mỗi trang',
                sZeroRecords: 'Không tìm thấy kết quả',
                sEmptyTable: 'Không có dữ liệu trong bảng',
                sInfo: 'Hiển thị từ _START_ đến _END_ của _TOTAL_ mục',
                sInfoEmpty: 'Hiển thị từ 0 đến 0 của 0 mục',
                sInfoFiltered: '(lọc từ _MAX_ mục)',
                sSearch: 'Tìm kiếm:',
                oPaginate: { sFirst: 'Đầu tiên', sPrevious: 'Trước', sNext: 'Tiếp theo', sLast: 'Cuối cùng' },
            },
            drawCallback: function () {
                const selAll = document.getElementById('select-all');
                if (selAll) {
                    selAll.checked = false;
                    selAll.indeterminate = false;
                }
            },
        });
        window.processingTable = table;
        const filterForm = document.getElementById('filter-form');
        if (filterForm) {
            filterForm.addEventListener('submit', function(e){
            e.preventDefault();
            table.ajax.reload();
            });
        }
        const selectAll = document.getElementById('select-all');
        if (selectAll) {
            selectAll.addEventListener('change', function(){
            if (this.checked) table.rows({ page: 'current' }).select();
            else table.rows({ page: 'current' }).deselect();
                updateButtons();
                syncHeaderSelectAll();
            });
        }
        table.on('select deselect', function(){
            updateButtons();
            syncHeaderSelectAll();
        });
        function getSelectedIds() {
            const rows = table.rows({ selected: true }).data().toArray();
            return rows.map(r => r.drum_id).filter(Boolean);
        }
        function setValue(selector, val) {
            if (window.jQuery) { jQuery(selector).val(val); return; }
            document.querySelectorAll(selector).forEach(el => { el.value = val; });
        }
        function toggleClass(selector, show) {
            if (window.jQuery) { jQuery(selector).toggleClass('d-none', !show); return; }
            document.querySelectorAll(selector).forEach(el => {
            el.classList.toggle('d-none', !show);
            });
        }
        function updateButtons(){
            const ids = getSelectedIds();
            const joined = ids.join(',');
            setValue('#selected-drums, #selected-drums2, #batchesToExport, #drumsEdit, #rubberEdit, #rubbersDRC', joined);
            const on = ids.length > 0;
            toggleClass('.form-delete-items', on);
            toggleClass('.editMat', on);
            toggleClass('.storeButton', on);
            toggleClass('.editDRC', on);
        }
        function syncHeaderSelectAll() {
            const total = table.rows({ page: 'current' }).count();
            const selected = table.rows({ page: 'current', selected: true }).count();
            if (!selectAll) return;
            selectAll.indeterminate = selected > 0 && selected < total;
            selectAll.checked = total > 0 && selected === total;
        }
        // === Tham chiếu tới action bar & field hiển thị
        const actionBar   = document.getElementById('row-action-bar');
        const drumIdInput = document.getElementById('current-drum-id');
        const rollingIdInput = document.getElementById('current-rolling-id');
        const nameSpan    = document.getElementById('row-action-name');
        const idSpan      = document.getElementById('row-action-id');

        const tbody = document.querySelector('#processing-info-table tbody');
        tbody.addEventListener('click', function (e) {
            const tr = e.target.closest('tr');
            if (!tr) return;
            const row = table.row(tr);
            const data = row.data();
            if (!data) return;
            table.rows().every(function () {
                const n = this.node();
                if (n) n.classList.remove('row-active');
            });
            tr.classList.add('row-active');
            // thông tin cho action
            drumIdInput.value = data.drum_id || '';
            rollingIdInput.value = data.rolling_code || '';
            nameSpan.textContent = data.name || '—';
            idSpan.textContent   = data.drum_id || '—';
            // Hiện action bar
            actionBar.classList.remove('d-none');
        });
        // Ẩn action bar khi đổi trang / filter lại (tuỳ thích)
        table.on('draw', function () {
            // nếu muốn giữ thì bỏ 3 dòng dưới
            drumIdInput.value = '';
            actionBar.classList.add('d-none');
            table.rows().every(function () {
            const n = this.node();
            if (n) n.classList.remove('row-active');
            });
        });
        const ROUTES = {
            hat   : "{{ route('drums.hat.edit',   ['drum' => ':id']) }}",
            nhiet : "{{ route('drums.nhiet.edit', ['drum' => ':id']) }}",
            ralo : "{{ route('drums.ralo.edit', ['drum' => ':id']) }}",
            canvat: "{{ route('rollings.edit',    ['rolling' => ':id']) }}"
        };
        function goto(stage) {
            const id = drumIdInput.value;
            if (!id) return;
            const url = ROUTES[stage].replace(':id', encodeURIComponent(id));
            window.location.href = url;
        }
        function gotoCanVat() {
        const rollingId = document.getElementById('current-rolling-id').value;
        if (!rollingId) { alert('Không tìm thấy Rolling cho thùng này.'); return; }
        const url = ROUTES.canvat.replace(':id', encodeURIComponent(rollingId));
        window.location.href = url + '?tab=canvat'; // tuỳ bạn có dùng tab hay không
        }
        document.getElementById('btn-hat')   ?.addEventListener('click', () => goto('hat'));
        document.getElementById('btn-nhiet') ?.addEventListener('click', () => goto('nhiet'));
        document.getElementById('btn-canvat')?.addEventListener('click', gotoCanVat);
        document.getElementById('btn-ralo')?.addEventListener('click', () => goto('ralo'));
    });
</script>
<style>
    .section-header th {
        background: #fff !important;
        font-weight: 700;
    }

    .sub-header th {
        background: #fff !important;
    }

    .nav-link {
        color: #ffffff !important;
    }

    #processing-info-table tbody tr.row-active {
        outline: 2px solid #0d6efd;
        outline-offset: -2px;
        background: #f5f9ff;
    }

    .pt-10 {
        padding-top: 15px;
    }
</style>
@endsection