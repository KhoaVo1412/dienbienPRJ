@extends('layouts.myapp')

@section('content')


<h4 class="fw-bold my-4">Xuất hàng mã lệnh <button class="btn btn-dark">{{$order->ma_xuat}}</button></h4>

<div class="row">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0 text-center text-white text-uppercase fw-bold">Thông tin yêu cầu</h5>
            </div>
            <div class="card-body mt-3">
                <div class="mb-3 row">
                    <label class="col-sm-4 col-form-label fw-bold">Loại hàng:</label>
                    <div class="col-sm-8">
                        <p class="form-control-plaintext text-dark fw-bold">{{ $order->loai_hang }}</p>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-4 col-form-label fw-bold">Số lượng:</label>
                    <div class="col-sm-8">
                        <p class="form-control-plaintext text-dark fw-bold">{{ $order->so_luong }} tấn</p>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-4 col-form-label fw-bold">Khách hàng:</label>
                    <div class="col-sm-8">
                        <p class="form-control-plaintext text-dark fw-bold">{{ $order->contract->customer->name }}</p>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-4 col-form-label fw-bold">Ngày đóng cont:</label>
                    <div class="col-sm-8">
                        <p class="form-control-plaintext text-dark fw-bold">
                            {{ $order->ngay_dong_cont ? \Carbon\Carbon::parse($order->ngay_dong_cont)->format('d-m-Y') : "" }}
                        </p>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-4 col-form-label fw-bold">Ngày xuất hàng:</label>
                    <div class="col-sm-8">
                        <p class="form-control-plaintext text-dark fw-bold">
                            {{ $order->ngay_xuat ? \Carbon\Carbon::parse($order->ngay_xuat)->format('d-m-Y') : "" }}</p>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-4 col-form-label fw-bold">Ngày nhận hàng:</label>
                    <div class="col-sm-8">
                        <p class="form-control-plaintext text-dark fw-bold">
                            {{ $order->ngay_nhan_hang ? \Carbon\Carbon::parse($order->ngay_nhan_hang)->format('d-m-Y') : "" }}
                        </p>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-4 col-form-label fw-bold">Lệnh xuất hàng:</label>
                    <div class="col-sm-8">
                        @if ($order->pdf)
                        <a target="_blank" href="{{ asset('contract_orders/' . $order->pdf) }}"
                            class="btn btn-warning">Xem tệp</a>
                        @else
                        <span class="text-danger">Chưa cung cấp file</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0 text-center text-white text-uppercase fw-bold">Danh sách lô hàng</h5>
                <form action="/export-batches" id="exportFormB" method="POST">
                    @csrf
                    <input type="hidden" name="batch_and_bale" id="batch_and_bale">
                    <input type="hidden" name="shipment_id" value="{{$order->id}}">
                    <input type="hidden" name="customer_id" value="{{$order->contract->customer->id}}">
                    <input type="hidden" name="com" value="CRCK2">
                    <button type="submit" class="btn btn-info">Xuất hàng</button>
                </form>
                <div class="">
                    <div class="fw-bold fs-5">Đã chọn: <span>0</span></div>
                    <div class="fw-bold fs-5">Tổng: <span style="color: aquamarine">0</span> / <span
                            id="maxWeight">{{ $order->so_luong * 1000 }}</span>kg</div>
                </div>
            </div>
            <div class="card-body overflow-auto mt-3" style="height: 400px">
                <div class="box-batch row"></div>
            </div>
        </div>
    </div>
</div>

@include('partials.errors')

<div class="mt-3">
    <div class="d-flex justify-content-between align-items-end">
        <div class="filter-section d-flex align-items-end gap-2 my-2">
             <div class="">
            <label class="text-dark fw-bold">Ngày</label>
            <div class="form-group">
                <select class="form-select" name="day" id="day">
                    <option value="">Chọn</option>
                </select>
            </div>
        </div>

        <div class="">
            <label class="text-dark fw-bold">Tháng</label>
            <div class="form-group">
                <select class="form-select" name="month" id="month">
                    <option value="">Chọn tháng</option>
                </select>
            </div>
        </div>

        <div class="">
            <label class="text-dark fw-bold">Năm</label>
            <div class="form-group">
                <select class="form-select" name="year" id="year">
                    <option value="">Chọn năm</option>
                    <option value="2024">2024</option>
                </select>
            </div>
        </div>

        <script>

            const $day = $("#day");
            const $month = $("#month");
            const $year = $("#year");

            const currentD = new Date();
            const currentYear = currentD.getFullYear();
            const currentMonth = currentD.getMonth() + 1; 
            const futureYears = 50;

            for (let month = 1; month <= 12; month++) {
                const selected = month === currentMonth ? "selected" : "";
                $month.append(`<option value="${month}" ${selected}>${month}</option>`);
            }

            for (let year = currentYear; year <= currentYear + futureYears; year++) {
                const selected = year === currentYear ? "selected" : "";
                $year.append(`<option value="${year}" ${selected}>${year}</option>`);
            }

            function updateDays() {
                const month = parseInt($month.val());
                const year = parseInt($year.val());

                $day.empty().append('<option value="">Chọn ngày</option>'); 

                if (month && year) {
                    const daysInMonth = new Date(year, month, 0).getDate(); 
                    for (let day = 1; day <= daysInMonth; day++) {
                        $day.append(`<option value="${day}">${day}</option>`);
                    }
                }
            }

            $month.on("change", updateDays);
            $year.on("change", updateDays);

            updateDays();
            
        </script>

            <div class="">
                <label for="FilterKho" style="font-size: 14px">Nơi lưu trữ</label>
                <select name="" id="FilterKho" class="form-select">
                    @foreach ($wares as $name => $items)
                    <option value="{{ $name }}">{{ $name }}</option>
                    @endforeach
                    <option value="">Tất cả</option>
                    <option value="0">Trống</option>
                </select>
            </div>

            <div class="">
                <label for="nongtruongFilterList" style="font-size: 14px">Nguồn</label>
                <select name="" id="nongtruongFilterList" class="form-select">
                    <option value="NLNT1">NT1</option>
                    <option value="NLNT2">NT2</option>
                    <option value="NLNT3">NT3</option>
                    <option value="NLNT6">NT6</option>
                    <option value="NLTM">TM</option>
                    <option value="MDCR">MDCR</option>
                    <option value="NLTMMD">NLTMMD</option>
                    <option value="">Tất cả</option>

                </select>
            </div>

            <input type="hidden" name="company_id" id="company_id" value="{{ $company->id }}">

            <button id="btnKhoFilter" class="btn btn-primary">Lọc</button>
        </div>
    </div>

    <table id="tableKho" class="ui celled table" style="width:100%">
        <thead>
            <tr>
                <th>Ngày</th> <!-- Date -->
                <th>Nơi lưu trữ</th> <!-- Warehouse -->
                <th>Mã lô</th> <!-- Batch Code -->
                <th>Số bành</th> <!-- Bale Count -->
                <th>Kiểm nghiệm</th> <!-- Checked -->
                <th>Trạng thái xuất kho</th> <!-- Exported Status -->
                <th>Hạng dự kiến (CSR10/20)</th> <!-- Expected Grade -->
                <th>Số mẫu cắt</th> <!-- Sample Cut Number -->
                <th>Dạng đóng gói</th> <!-- Packaging Type -->
            </tr>
        </thead>
    </table>
</div>





<style>
#tableKho th:not(:first-child),
#tableKho td:not(:first-child) {
    min-width: 100px;
    max-width: unset;
    text-align: center;
}
</style>






@endsection