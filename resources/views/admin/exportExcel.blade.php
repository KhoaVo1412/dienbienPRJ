@extends('layouts.myapp')

@section('content')
{{-- @if (session('message'))
<div class="alert alert-warning">
    {{ session('message') }}
</div>
@endif --}}


<div class="card p-3 bg-white mb-3 shadow-lg">
    <h4 style="font-weight: bold">Theo Dõi Bãi Ủ</h4>
    <form action="/bu-export" method="GET">
        <div class="row align-items-end">
            <div class="col-md-3 col-6 mb-2">
                <label for="from_date" class="form-label">Từ ngày</label>
                <input type="date" class="form-control" id="from_date" name="from_date" required>
            </div>
            <div class="col-md-3 col-6 mb-2">
                <label for="to_date" class="form-label">Đến ngày</label>
                <input type="date" class="form-control" id="to_date" name="to_date">
            </div>
            <div class="col-md-3 col-6 mb-2">
                <label for="farm" class="form-label">Nông trường</label>
                <select class="form-control" id="farm" name="farm" required>

                    <option value="1">Nông trường 1</option>
                    <option value="2">Nông trường 2</option>
                    <option value="3">Nông trường 3</option>
                    <option value="4">Nông trường 4</option>
                    <option value="5">Nông trường 5</option>
                    <option value="6">Nông trường 6</option>
                    <option value="7">Nông trường 7</option>
                    <option value="8">Nông trường 8</option>
                    <option value="10">Thu mua</option>
                    <option value="9">TNSR</option>
                </select>
            </div>
            <div class="col-md-3 col-6 mb-2">
                <button type="submit" class="btn btn-primary text-nowrap">
                    <i class="fas fa-file-excel"></i> Tải xuống
                </button>
            </div>
        </div>
    </form>
</div>

<div class="card p-3 bg-white mb-3 shadow-lg">
    <h4 style="font-weight: bold">Cân Xe - Quản Lý</h4>
    <form action="{{ route('download-excel') }}" method="GET">
        <div class="row align-items-end">
            <div class="col-md-3 col-6 mb-2">
                <label for="from_date" class="form-label">Từ ngày</label>
                <input type="date" class="form-control" id="start_date" name="start_date" required>
            </div>
            <div class="col-md-3 col-6 mb-2">
                <label for="start_date" class="form-label">Đến ngày</label>
                <input type="date" class="form-control" id="end_date" name="end_date">
            </div>
            <div class="col-md-3 col-6 mb-2">
                <label for="fromFilterNguyenLieu" style="font-size: 14px">Nguồn nguyên liệu</label>
                <select name="farm_cxql" id="fromFilterNguyenLieu" class="form-select">
                    @foreach ($farms as $item)
                    <option value="{{$item->id}}">{{$item->name}}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 col-6 mb-2">
                <button type="submit" class="btn btn-primary text-nowrap">
                    <i class="fas fa-file-excel"></i> Tải xuống
                </button>
            </div>
        </div>
    </form>
</div>

<div class="card p-3 bg-white mb-3 shadow-lg">
    <h4 style="font-weight: bold">Tiếp Nhận Nguyên Liệu</h4>
    <form action="{{route('download-tntl')}}" method="GET">
        <div class="row align-items-end">
            <div class="col-md-3 col-6 mb-2">
                <label for="from_date" class="form-label">Từ ngày</label>
                <input type="date" class="form-control" id="start_date_tnnl" name="start_date_tnnl" required>
            </div>
            <div class="col-md-3 col-6 mb-2">
                <label for="to_date" class="form-label">Đến ngày</label>
                <input type="date" class="form-control" id="end_date_tnnl" name="end_date_tnnl">
            </div>
            <div class="col-md-3 col-6 mb-2">
                <label for="farm" class="form-label">Nông trường</label>
                <select class="form-control" id="farm_tnnl" name="farm_tnnl" required>
                    @foreach ($farms as $item)
                    <option value="{{$item->id}}">{{$item->name}}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 col-6 mb-2">
                <button type="submit" class="btn btn-primary text-nowrap">
                    <i class="fas fa-file-excel"></i> Tải xuống
                </button>
            </div>
        </div>
    </form>
</div>

<div class="card p-3 bg-white mb-3 shadow-lg">
    <h4 style="font-weight: bold">Cán Vắt</h4>
    <form action="{{route('download-cvtt')}}" method="GET">
        <div class="row align-items-end">
            <div class="col-md-3 col-6 mb-2">
                <label for="from_date" class="form-label">Từ ngày</label>
                <input type="date" class="form-control" id="start_date_cv" name="start_date_cv" required>
            </div>
            <div class="col-md-3 col-6 mb-2">
                <label for="end_date" class="form-label">Đến ngày</label>
                <input type="date" class="form-control" id="end_date_cv" name="end_date_cv">
            </div>
            <div class="col-md-3 col-6 mb-2">
                <label for="areaCanvat" style="font-size: 14px">Bãi nguyên liệu</label>
                <select name="areaCanvat" id="areaCanvat" class="form-select">
                    <option value="1">NLNT1</option>
                    <option value="2">NLNT2</option>
                    <option value="3">NLNT3</option>
                    <option value="4">NLNT4</option>
                    <option value="5">NLNT5</option>
                    <option value="6">NLNT6</option>
                    <option value="7">NLNT7</option>
                    <option value="8">NLNT8</option>
                    <option value="9">TNSR</option>
                    <option value="10">THU MUA</option>
                </select>
            </div>
            <div class="col-md-3 col-6 mb-2">
                <button type="submit" class="btn btn-primary text-nowrap">
                    <i class="fas fa-file-excel"></i> Tải xuống
                </button>
            </div>
        </div>
    </form>
</div>

<div class="card p-3 bg-white mb-3 shadow-lg">
    <h4 style="font-weight: bold">Gia Công Hạt</h4>
    <form action="{{route('download-gchtt')}}" method="GET">
        <div class="row align-items-end">
            <div class="col-md-3 col-6 mb-2">
                <label for="start_date_gch" class="form-label">Từ ngày</label>
                <input type="date" class="form-control" id="start_date_gch" name="start_date_gch" required>
            </div>
            <div class="col-md-3 col-6 mb-2">
                <label for="end_date_gch" class="form-label">Đến ngày</label>
                <input type="date" class="form-control" id="end_date_gch" name="end_date_gch">
            </div>
            <div class="col-md-3 col-6 mb-2">
                <label class="form-label" for="daychuyen_gch">Dây chuyền</label>
                <select name="daychuyen_gch" id="daychuyen_gch" class="form-select">
                    @if (Gate::allows('admin') || Gate::allows('3t'))
                    <option value="3">3 tấn</option>
                    @endif
                    @if (Gate::allows('admin') || Gate::allows('6t'))
                    <option value="6">6 tấn</option>
                    @endif
                </select>
            </div>
            <div class="col-md-3 col-6 mb-2">
                <button type="submit" class="btn btn-primary text-nowrap">
                    <i class="fas fa-file-excel"></i> Tải xuống
                </button>
            </div>
        </div>
    </form>
</div>

<div class="card p-3 bg-white mb-3 shadow-lg">
    <h4 style="font-weight: bold">Gia Công Nhiệt</h4>
    <form action="{{route('download-gcntt')}}" method="GET">
        <div class="row align-items-end">
            <div class="col-md-3 col-6 mb-2">
                <label for="start_date_gcn" class="form-label">Từ ngày</label>
                <input type="date" class="form-control" id="start_date_gcn" name="start_date_gcn" required>
            </div>
            <div class="col-md-3 col-6 mb-2">
                <label for="end_date_gcn" class="form-label">Đến ngày</label>
                <input type="date" class="form-control" id="end_date_gcn" name="end_date_gcn">
            </div>
            <div class="col-md-3 col-6 mb-2">
                <label class="form-label" for="daychuyen_gcn">Dây chuyền</label>
                <select name="daychuyen_gcn" id="daychuyen_gcn" class="form-select">
                    @if (Gate::allows('admin') || Gate::allows('3t'))
                    <option value="3">3 tấn</option>
                    @endif
                    @if (Gate::allows('admin') || Gate::allows('6t'))
                    <option value="6">6 tấn</option>
                    @endif
                </select>
            </div>
            <div class="col-md-3 col-6 mb-2">
                <button type="submit" class="btn btn-primary text-nowrap">
                    <i class="fas fa-file-excel"></i> Tải xuống
                </button>
            </div>
        </div>
    </form>
</div>

<div class="card p-3 bg-white mb-3 shadow-lg">
    <h4 style="font-weight: bold">Ra Lò-EK-BG</h4>
    <form action="{{route('download-rl')}}" method="GET">
        <div class="row align-items-end">
            <div class="col-md-3 col-6 mb-2">
                <label for="start_date_rl" class="form-label">Từ ngày</label>
                <input type="date" class="form-control" id="start_date_rl" name="start_date_rl" required>
            </div>
            <div class="col-md-3 col-6 mb-2">
                <label for="end_date_rl" class="form-label">Đến ngày</label>
                <input type="date" class="form-control" id="end_date_rl" name="end_date_rl">
            </div>
            <div class="col-md-3 col-6 mb-2">
                <label class="form-label" for="daychuyen_rl">Dây chuyền</label>
                <select name="daychuyen_rl" id="daychuyen_rl" class="form-select">
                    @if (Gate::allows('admin') || Gate::allows('3t'))
                    <option value="3">3 tấn</option>
                    @endif
                    @if (Gate::allows('admin') || Gate::allows('6t'))
                    <option value="6">6 tấn</option>
                    @endif
                </select>
            </div>
            <div class="col-md-3 col-6 mb-2">
                <button type="submit" class="btn btn-primary text-nowrap">
                    <i class="fas fa-file-excel"></i> Tải xuống
                </button>
            </div>
        </div>
    </form>
</div>

<div class="card p-3 bg-white mb-3 shadow-lg">
    <h4 style="font-weight: bold">Báo Cáo Ngày</h4>
    <form action="{{ route('download-bc') }}" method="POST">
        @csrf
        <div class="row align-items-end">
            <div class="col-md-3 col-6 mb-2">
                <label for="start_date_bc" class="form-label">Chọn Ngày</label>
                <input type="date" class="form-control" id="start_date_bc" name="start_date_bc" required>
            </div>
            <div class="col-md-6 col-6 mb-2">
                <button type="submit" class="btn btn-primary text-nowrap">
                    <i class="fas fa-file-excel"></i> Tải xuống
                </button>
            </div>
        </div>
    </form>
</div>

<div class="card p-3 bg-white mb-3 shadow-lg">
    <h4 style="font-weight: bold">File Kiểm Tra Mủ</h4>
    <form action="{{ route('download-crb') }}" method="GET">
        <div class="row align-items-end">
            <div class="col-md-3 col-6 mb-2">
                <label for="date" class="form-label">Chọn Ngày</label>
                <input type="date" class="form-control" id="date" name="date" required>
            </div>
            <div class="col-md-3 col-6 mb-2">
                <label for="location" class="form-label">Chọn Loại</label>
                <select class="form-control" id="location" name="location">
                    <option value="1">Nông Trường 1</option>
                    <option value="2">Nông Trường 2</option>
                    <option value="3">Nông Trường 3</option>
                    <option value="4">Nông Trường 4</option>
                    <option value="5">Nông Trường 5</option>
                    <option value="6">Nông Trường 6</option>
                    <option value="7">Nông Trường 7</option>
                    <option value="8">Nông Trường 8</option>
                    <option value="9">Thu Mua</option>
                    <option value="10">TNSR</option>
                </select>
            </div>
            <div class="col-md-3 col-6 mb-2">
                <button type="submit" class="btn btn-primary text-nowrap">
                    <i class="fas fa-file-excel"></i> Tải xuống
                </button>
            </div>
        </div>
    </form>
</div>
{{-- <div class="d-flex justify-content-center align-items-center min-vh-1 mb-3">
    <div class="d-flex justify-content-center align-items-center min-vh-1 mb-3">
        <div class="card p-3 me-3 shadow-lg" style="width: 100%;">
            <h4 style="font-weight: bold">Xuất File Báo Cáo Ngày</h4>
            <form action="" method="POST" onsubmit="return confirmDownload()">
                @csrf
                <div class="row mb-4">
                    <div class="col-sm-12">
                        <label for="start_date_bc" class="form-label">Chọn Ngày</label>
                        <input type="date" class="form-control" id="start_date_bc" name="start_date_bc" required>
                    </div>

                </div>
                <div class="">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="fas fa-file-excel"></i> Download File
                    </button>
                    <span>(Chọn một ngày để xuất báo cáo.)</span>
                </div>
            </form>
        </div>
    </div>
    <div class="d-flex justify-content-center align-items-center min-vh-1 mb-3">
        <div class="card p-3 me-3 shadow-lg" style="width: 100%;">
            <h4 style="font-weight: bold">Xuất File Kiểm Tra Mủ</h4>
            <form action="" method="GET" onsubmit="return confirmDownload()">
                <div class="row mb-4">
                    <div class="col-sm-6">
                        <label for="date" class="form-label">Chọn Ngày</label>
                        <input type="date" class="form-control" id="date" name="date" required>
                    </div>
                    <div class="col-sm-6">
                        <label for="location" class="form-label">Chọn Loại</label>
                        <select class="form-control" id="location" name="location">
                            <option value="1">Nông Trường 1</option>
                            <option value="2">Nông Trường 2</option>
                            <option value="3">Nông Trường 3</option>
                            <option value="4">Nông Trường 4</option>
                            <option value="5">Nông Trường 5</option>
                            <option value="6">Nông Trường 6</option>
                            <option value="7">Nông Trường 7</option>
                            <option value="8">Nông Trường 8</option>
                            <option value="9">Thu Mua</option>
                            <option value="10">TNSR</option>
                        </select>
                    </div>
                </div>

                <div class="">
                    <button type="submit" class="btn btn-warning btn-lg">
                        <i class="fas fa-file-excel"></i> Download File
                    </button>
                    <span>(Chọn một ngày để xuất báo cáo.)</span>

                </div>
            </form>
        </div>
    </div>
</div> --}}
@endsection