@extends('layouts.myapp')

@section('content')
<h4 class="fw-bold py-3 mb-4">Gia công cơ</h4>

<h5 class="fw-bold">Sơ đồ nhà ủ</h5>
<div class="row">
    <div class="col-lg-6">
        <div class="grid-areas">
            @foreach ($houses as $item)
            <div data-id="{{$item->id}}" data-place="house"
                class="area-item mac btn btn-{{$item->containing > 0 ? 'warning containing' : 'dark' }}">
                <div class="code">
                    {{$item->code}}
                </div>
                <span class="number">{{ number_format($item->containing, 0, '.', ',') }}</span> kg
            </div>
            @endforeach
        </div>
    </div>
    <div class="col-lg-6">

        <div class="grid-areas" style="direction: rtl;">
            @foreach ($areas as $item)

            <div data-id="{{$item->id}}" data-place="area"
                class="area-item btn btn-{{$item->containing > 0 ? 'success' : 'dark' }}" style="direction: ltr;">
                <div class="code">
                    {{$item->code}}
                </div>
                <span class="number">{{ number_format($item->containing, 0, '.', ',') }}</span> kg
            </div>

            @endforeach
        </div>

    </div>
</div>


<div class="row">
    <div class="">
        <div class="d-flex gap-3 align-items-center justify-content-end">
            <div class="fs-4 fw-bold">
                Kết quả SX {{$date}}
                <div style="font-size: 14px">Reset lúc

                    @if(Gate::allows('admin'))
                    <input type="time" name="time" value="{{$reset->time}}" id="resetTime" class="form-control"
                        style="width: fit-content; display:inline-block">
                    @else
                    <input type="time" value="{{$reset->time}}" id="resetTime" class="form-control"
                        style="width: fit-content; display:inline-block" disabled>
                    @endif
                    mỗi ngày
                </div>

            </div>

            <script>
                document.getElementById('resetTime').addEventListener('change', function() {
                let selectedTime = this.value;

                fetch('/update-reset-time', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            time: selectedTime
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        alert(data.message);
                    })
                    .catch(error => {
                        console.error('Error:', error);
                    });
            });
            </script>

            <button class="tag3 btn btn-info">
                {{count($drums_per_day_3tan) > 0 ? $drums_per_day_3tan[0]['total_number'] : 0}}
            </button>

            <button class="tag6 btn btn-warning">
                {{count($drums_per_day_6tan) > 0 ? $drums_per_day_6tan[0]['total_number'] : 0}}
            </button>

            <style>
                .tag3,
                .tag6 {
                    width: fit-content;
                    /* height: 50px; */
                    font-size: 30px;
                    position: relative;
                }

                .tag3::before {
                    content: '3T/H';
                    position: absolute;
                    top: 0%;
                    left: 50%;
                    font-size: 10px;
                    color: #fff;
                    font-weight: bold;
                    padding: 3px;
                    transform: translate(-50%, -50%);
                    background: green;

                }

                .tag6::before {
                    content: '6T/H';
                    position: absolute;
                    top: 0%;
                    left: 50%;
                    font-size: 10px;
                    color: #fff;
                    font-weight: bold;
                    padding: 3px;
                    transform: translate(-50%, -50%);
                    background: green;


                }
            </style>



        </div>
    </div>
</div>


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
                    @php
                    $combinedAreas = $houses_containing->merge($areas);
                    @endphp

                    <select name="curing_house" class="form-select custom-select w-100 rolling-code-select"
                        id="curing_house" required>
                        <option value="">Chọn nhà ủ</option>
                        @foreach ($combinedAreas as $item)
                        <option value="{{$item->id}}" data-containing="{{$item->containing}}">{{$item->code}}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3 col-lg-4">
                    <label class="form-label">Vị trí</label>
                    <select name="location" id="location" class="form-select w-100">
                        <!-- A -->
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

                        <!-- B -->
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

                        <!-- C -->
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

                        <!-- D -->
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

                        <!-- E -->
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

                        <!-- F -->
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

                        <!-- G -->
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

                        <!-- H -->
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

                        <!-- I -->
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

                        <!-- J -->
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


<div class="d-flex flex-wrap justify-content-between align-items-center">
    <div class="filter-section flex-wrap  d-flex align-items-end gap-2 my-2">
        <div class="">
            <label for="dateFilterGiaconghat" class="" style="font-size: 14px">Ngày tạo thùng</label>
            <input type="text" id="dateFilterGiaconghat" class="form-control" placeholder="Chọn ngày"
                style="width: 120px" />
        </div>

        <div class="">
            <label for="statusFilterGiaconghat" style="font-size: 14px">Trạng thái</label>
            <select name="" id="statusFilterGiaconghat" class="form-select">
                <option value="">Tất cả</option>
                <option value="cho">Chờ xử lý nhiệt</option>
                <option value="dang">Đang xử lý nhiệt</option>
                <option value="da">Đã xử lý nhiệt</option>
                <option value="ep">Đã ép kiện</option>
                <option value="lo">Đã đóng lô</option>
                <option value="giao">Chuyển ca</option>
                {{-- <option value="doi">Đổi ca</option> --}}
            </select>

        </div>

        <div class="">
            <label for="linkFilterGiaconghat" style="font-size: 14px">Dây chuyền</label>
            <select name="" id="linkFilterGiaconghat" class="form-select" style="width: 100px">

                @if (Gate::allows('admin'))
                <option value="">Tất cả</option>
                @endif
                @if (Gate::allows('admin') || Gate::allows('3t'))
                <option value="3">3 tấn</option>
                @endif
                @if (Gate::allows('admin') || Gate::allows('6t'))
                <option value="6">6 tấn</option>
                @endif
            </select>
        </div>

        <div class="">
            <label for="areaFilterGiaconghat" style="font-size: 14px">Nhà ủ</label>
            <select name="" id="areaFilterGiaconghat" class="form-select">
                <option value=""></option>
                <option value="1">NLCVNT1</option>
                <option value="2">NLCVNT2</option>
                <option value="3">NLCVNT3</option>
                <option value="4">NLCVNT4</option>
                <option value="5">NLCVNT5</option>
                <option value="6">NLCVNT6</option>
                <option value="7">NLCVNT7</option>
                <option value="8">NLCVNT8</option>
                <option value="9">TNSR</option>
                <option value="10">THU MUA</option>

            </select>

        </div>
        <button id="btnGiaconghatFilter" class="btn btn-primary">Lọc</button>
        <!-- <form id="exportForm" action="{{route('download-gch')}}" method="GET" onsubmit="return confirmDownload()">
            <input type="hidden" name="dateFilterGiaconghat" id="hiddenDateFilterGiaconghat">
            <input type="hidden" name="linkFilterGiaconghat" id="hiddenLinkFilterGiaconghat">

            <input type="hidden" name="areaFilterGiaconghat" id="hiddenAreaFilterGiaconghat">

            <button type="submit" class="btn btn-dark">Xuất dữ liệu</button>
        </form> -->
    </div>

    <div class="d-flex justify-content-end gap-2">
        <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#myModal">Cập nhật thông tin
            thùng</button>

        <div class="d-flex align-items-end  gap-2" style="
            ">
            <form action="{{ route('machining-delete-items') }}" class="form-delete-items2 d-none" method="POST"
                onsubmit="return handleMachineDelete();">
                @csrf
                @method('DELETE')
                <input type="hidden" name="drums" id="selected-drums2">

                <button class="btn btn-danger" type="submit" name="action" value="delete">Xóa</button>
            </form>

        </div>

        <script>
            function handleMachineDelete() {
                    return confirm("Xác nhận xóa các thùng đã chọn");
                }
        </script>

    </div>


    <div class="modal fade" id="myModal" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="myModalLabel">Quản lý thùng tạo</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Tabs -->
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="update-tab" data-bs-toggle="tab"
                                data-bs-target="#update" type="button" role="tab" aria-controls="update"
                                aria-selected="true">Danh sách thùng</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="upload-tab" data-bs-toggle="tab" data-bs-target="#upload"
                                type="button" role="tab" aria-controls="upload" aria-selected="false">Upload
                                File</button>
                        </li>
                    </ul>

                    <div class="tab-content p-0 mt-3" id="myTabContent">

                        <div class="tab-pane fade show active" id="update" role="tabpanel" aria-labelledby="update-tab">
                            <form method="GET" action="/drum-update-manually-download">
                                @csrf
                                <ul class="text-danger fw-bold" style="list-style: inside;padding-left:0">
                                    <div class="">*Lưu ý:</div>
                                    <li>Chọn ngày, dây chuyền và tải file xuống, điều chỉnh nội dung trong file, và úp
                                        file đó ngược lên phần "Upload File" kế bên</li>
                                    <li>Trong file sẽ có mục mã cán vắt, mã cán vắt là phần số đầu tiên trong ngoặc ở ô
                                        chọn ngày cán vắt</li>
                                    <li>Chỉnh sửa có liên quan ngày cán vắt phải nhờ bộ phận cán vắt điều chỉnh dữ
                                        liệu lại cho phù hợp</li>

                                </ul>

                                <img src="/assets/images/screenshot_1735806886.png" class="w-100" alt="">
                                <div class="row">
                                    <div class="col-lg-6 mb-2">
                                        <label for="from_date" class="form-label">Chọn ngày</label>
                                        <input type="date" class="form-control" id="from_date" name="date" required>
                                    </div>
                                    <div class="col-lg-6 mb-2">
                                        <label for="link" class="form-label">Dây chuyền</label>
                                        <select name="link" id="link" class="form-select">
                                            <option value="3">3 tấn</option>
                                            <option value="6">6 tấn</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="modal-footer mt-3">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Đóng</button>
                                    <button type="submit" class="btn btn-primary">Tải file</button>
                                </div>
                            </form>
                        </div>

                        <div class="tab-pane fade" id="upload" role="tabpanel" aria-labelledby="upload-tab">
                            <form method="POST" action="/update-drum-file" enctype="multipart/form-data">
                                @csrf
                                <div class="mb-3">
                                    <label for="file" class="form-label">Chọn tệp</label>
                                    <input type="file" class="form-control" id="file" name="file" required>
                                </div>
                                <div class="modal-footer mt-3">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Đóng</button>
                                    <button type="submit" class="btn btn-primary">Upload</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .nav-tabs .nav-link.active,
        .nav-tabs .nav-item.show .nav-link {

            background-color: #696cff;

        }

        .nav-tabs .nav-item .nav-link {
            color: #fff;
        }

        .nav-tabs .nav-item .nav-link:not(.active) {
            background-color: #aeb1b5;
        }

        .nav-tabs .nav-item .nav-link:hover,
        .nav-tabs .nav-item .nav-link:focus {
            color: unset;
        }
    </style>
</div>



<table id="giaconghatTable" class="ui celled table" style="width:100%">
    <thead>
        <tr>
            {{-- <th><input type="checkbox" id="selectAllCheckbox"></th> --}}
            <th>Ngày </th>
            <th>Trạng thái</th>
            <th>Tên thùng</th>
            <th>Giờ gia công</th>
            <th>Ngày cán vắt</th>
            <th>Nhà ủ</th>
            <th>Dây chuyền</th>
            <th>Bề dày tờ mủ</th>
            <th>Trạng thái cốm</th>
            <th>Tạp chất loại bỏ</th>
            <th>Trưởng ca</th>
        </tr>
    </thead>
</table>

<style>
    #giaconghatTable th:not(:first-child),
    #giaconghatTable td:not(:first-child) {
        min-width: 100px;
        max-width: unset;
        text-align: center;
    }
</style>


<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-dark p-2">
                <h5 class="modal-title" id="editModalLabel" style="color: #fff">Chỉnh sửa</h5>
            </div>
            <div class="modal-body">
                <form id="editForm" action="/update-drum-details" method="POST">
                    @csrf
                    <input type="hidden" name="drumsEdit" id="drumsEdit">
                    <div class="row g-3">
                        <div class="col-md-6 col-lg-4 mb-2">
                            <label class="form-label">Nhà ủ</label><br>

                            @php
                            $combinedAreas = $houses_containing->merge($areas);
                            @endphp

                            <select name="curing_house" class="form-select w-100" id="curing_house">
                                <option value="">Chọn nhà ủ</option>
                                @foreach ($houses as $item)
                                <option value="{{$item->id}}" data-containing="{{$item->containing}}">{{$item->code}}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 col-lg-4 mb-2">
                            <label class="form-label">Dây chuyền</label>
                            <select name="link" class="form-control" id="editLink">
                                <option value="3">3T/H</option>
                                <option value="6">6T/H</option>
                            </select>
                        </div>
                        <div class="col-md-6 col-lg-4 mb-2">
                            <label class="form-label">Tạp chất loại bỏ</label>
                            <input type="text" name="impurity_removing" id="editImpurity" class="form-control"
                                placeholder="Nhập tạp chất loại bỏ">
                        </div>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6 col-lg-4 mb-2">
                            <label class="form-label">Bề dày tờ mủ (mm)</label>
                            <input type="text" name="thickness" id="editThickness" class="form-control"
                                placeholder="Nhập bề dày tờ mủ">
                        </div>
                        <div class="col-md-6 col-lg-4 mb-2">
                            <label class="form-label">Trạng thái cốm</label>
                            <input type="text" name="trang_thai_com" id="editTrangThaiCom" class="form-control"
                                placeholder="Nhập trạng thái cốm">
                        </div>

                    </div>
                    <input type="hidden" id="drumId" name="drum_id">
                    <div class="modal-footer p-0">
                        <button type="submit" class="btn btn-success" id="saveChangesBtn" form="editForm">Lưu thay
                            đổi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<script>
    document.addEventListener('DOMContentLoaded', function() {
    const checkboxes = document.querySelectorAll('.select-row');

    checkboxes.forEach(function(checkbox) {
        checkbox.addEventListener('change', function() {
            const currentRow = parseInt(this.getAttribute('data-row'));

            if (this.checked) {
                for (let i = 0; i < checkboxes.length; i++) {
                    const checkboxRow = parseInt(checkboxes[i].getAttribute('data-row'));
                    if (checkboxRow <= currentRow) {
                        checkboxes[i].checked = true;
                    }
                }
            } else {

            }
        });
    });
});
</script>
<!-- <script>
    document.querySelector('#exportForm').addEventListener('submit', function(event) {
        var dateValue = document.querySelector('#dateFilterGiaconghat').value;
        var fromValue = document.querySelector('#areaFilterGiaconghat').value;
        var fromValue = document.querySelector('#linkFilterGiaconghat').value;

        document.querySelector('#hiddenDateFilterGiaconghat').value = dateValue;
        document.querySelector('#hiddenLinkFilterGiaconghat').value = fromValue;
        // document.querySelector('#hiddenAreaFilterGiaconghat').value = fromValue;
    });
</script> -->
@endsection