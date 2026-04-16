@extends('layouts.app')
@section('content')
<div class="container-fluid">
    <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb custom-page-header">
        <h5 class="page-title fw-semibold fs-18 mb-0 page-title-bar">Quản Lý Công Việc</h5>
        <div class="ms-md-1 ms-0">
            <nav>
                <ol class="breadcrumb mb-0 padding">
                    <li class="breadcrumb-item"><a href="javascript:void(0);">Trang Chủ</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Danh Sách Công Việc</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<form id="works-form" action="{{ route('works.save') }}" method="POST" enctype="multipart/form-data">
    {{ csrf_field() }}
    <div class="modal fade" id="create-works" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title">Tạo Công Việc</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body px-4">
                    <div class="row gy-2">
                        <div class="form-row">
                            <!-- Form chọn công việc -->
                            <div class="form-group">
                                {{-- <input type="text" name="code" class="form-control mt-2" placeholder=""> --}}

                                <label>Tên Việc</label>

                                <select name="workID" class="form-select" id="workID-select" required>
                                    <option value="">Chọn công việc</option>
                                    @foreach ($works as $work)
                                    <option value="{{ $work->id }}" data-type="{{ $work->workType }}">{{ $work->workName
                                        }}
                                    </option>
                                    @endforeach
                                </select>
                                <input type="text" id="work-type-display" class="form-control mt-2" readonly
                                    placeholder="Loại công việc sẽ hiển thị ở đây">
                            </div>
                            <!-- Tự động hiển thị Loại -->

                            <div class="form-group">
                                <label>Người phụ trách</label>
                                <select name="workerID" class="form-select">
                                    @foreach ($workers as $worker)
                                    <option value="{{ $worker->id }}">{{ $worker->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="form-row">

                            <div class="form-group">
                                <label>Ngày bắt đầu</label>
                                <input type="date" name="workDate" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label>Lô</label>
                                <select name="plotID" class="form-select">
                                    @foreach ($plots as $plot)
                                    <option value="{{ $plot->id }}">{{ $plot->plotName }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="form-row">

                            <div class="form-group">
                                <label>Loại nhiệm vụ</label>
                                <select name="type" class="form-select">
                                    <option value="Khai thác">Khai thác</option>
                                    <option value="Chăm Sóc">Chăm Sóc</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Mức độ ưu tiên</label>
                                <select name="priority" class="form-select">
                                    <option value="Thấp">Thấp</option>
                                    <option value="Trung bình">Trung bình</option>
                                    <option value="Cao">Cao</option>
                                    <option value="Khẩn cấp">Khẩn cấp</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Mô tả công việc</label>
                            <textarea name="description" class="form-control"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-success" id="submit-btn-works">Lưu</button>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- works List -->
<div class="row">
    <div class="col-xl-12">
        <div class="card custom-card">
            <div class="row g-3">
                <div class="col-md-12">
                    <div class="search-box">
                        <input type="text" class="search-inputs" placeholder="Tìm kiếm...">
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-content">
                    <div class="form-section">
                        <!-- First Filter Row -->
                        <div class="form-row">

                            <div class="form-group">
                                <label class="form-label">Loại Công Việc</label>
                                <select class="form-select" id="typeWork">
                                    <option value="">Tất cả</option>
                                    @foreach($works as $w)
                                    <option value="{{ $w->id }}">{{ $w->workType }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Lô</label>
                                <select class="form-select" id="plotID">
                                    <option value="">Tất cả</option>
                                    @foreach($plots as $p)
                                    <option value="{{ $p->id }}">{{ $p->plotName }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Mức độ ưu tiên</label>
                                <select class="form-select" id="priority">
                                    <option value="">Tất cả</option>
                                    <option value="Thấp">Thấp</option>
                                    <option value="Trung bình">Trung bình</option>
                                    <option value="Cao">Cao</option>
                                    <option value="Khẩn cấp">Khẩn cấp</option>
                                </select>
                            </div>
                        </div>

                        <!-- Second Filter Row -->
                        <div class="form-row">

                            <div class="form-group">
                                <label class="form-label">Thời gian bắt đầu</label>
                                <input type="date" class="form-input" id="taskStartDate">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Thời gian kết thúc</label>
                                <input type="date" class="form-input" id="taskEndDate">
                            </div>
                            {{-- <div class="form-group" style="display: flex; align-items: end;">
                                <button class="btn btn-success btn-w" onclick="filterTasks()">
                                    <i class="fa-light fa-filter-list"></i>
                                    Lọc
                                </button>
                            </div> --}}
                        </div>
                    </div>

                </div>
            </div>
            <div class="card-content">
                <div class="task-controls"
                    style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
                    <div class="task-filter-buttons">
                        <button class="task-filter-btn" id="fn-selected-btn" value="Hoàn thành">
                            Đã Hoàn Thành
                        </button>
                        <button class="task-filter-btn" id="ufn-selected-btn" value="Đang chờ">
                            Chưa Hoàn Thành
                        </button>
                    </div>
                    @unlessrole('Công Nhân')
                    <button class="btn btn-success add-task-btn">
                        <a href="{{route('works.add')}}" class="text-white">
                            <i class="fas fa-plus"></i>
                            Thêm Công Việc
                        </a>
                    </button>
                    @endunlessrole
                </div>

                <div class="card-body">
                    <table id="works-table" class="table table-bordered text-nowrap w-100">
                        <div id="buttons-container" class="d-flex justify-content-end gap-2">
                            <button id="edit-selected-btn" class="btn btn-warning"
                                style="border-radius: 30px; color: #FFFFFF">Không/Hoạt
                                Động</button>
                            <button id="delete-selected-btn" class="btn btn-danger" style="border-radius: 30px;">
                                Xóa
                            </button>
                        </div>
                        <thead>
                            <tr>
                                <th></th>
                                <th>
                                    <input class="form-check-input check-all" type="checkbox" id="select-all-works"
                                        value="" aria-label="...">
                                </th>
                                {{-- <th scope="col">STT</th> --}}
                                <th scope="col">Mã</th>
                                <th scope="col">Tên Công Việc</th>
                                <th scope="col">Lô</th>
                                <th scope="col">Loại Công Việc</th>
                                <th scope="col">Ngày Làm</th>
                                <th scope="col">Ngày Kết Thúc</th>
                                <th scope="col">Thực Hiện</th>
                                <th scope="col">Mức Độ</th>
                                <th scope="col">Trạng Thái</th>
                                <th scope="col">Thao Tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- DataTables will populate this section -->
                        </tbody>
                        <tfoot>
                            <tr>
                                <th></th>
                                <th></th>
                                {{-- <th scope="col">STT</th> --}}
                                <th scope="col">Mã</th>
                                <th scope="col">Tên Công Việc</th>
                                <th scope="col">Lô</th>
                                <th scope="col">Loại Công Việc</th>
                                <th scope="col">Ngày Làm</th>
                                <th scope="col">Ngày Kết Thúc</th>
                                <th scope="col">Thực Hiện</th>
                                <th scope="col">Mức Độ</th>
                                <th scope="col">Trạng Thái</th>
                                <th scope="col">Thao Tác</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmModalLabel">Xác Nhận Cập Nhật</h5>
                    <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Bạn chắc chắn muốn cập nhật trạng thái đã chọn?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="button" id="confirmUpdateBtn" class="btn btn-success">Xác Nhận</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal Xoa -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel">Xác Nhận Xóa</h5>
                    <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Bạn chắc chắn muốn xóa Công Việc đã chọn?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="button" id="confirmDeleteBtn" class="btn btn-success">Xác Nhận</button>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
            let currentStatus = '';
            var selectedRows = new Set();
            var dataTable = $('#works-table').DataTable({
                 "language": {
                     "url": "//cdn.datatables.net/plug-ins/1.10.21/i18n/Vietnamese.json",
                     "emptyTable": "Không có dữ liệu",
                 },
                dom: 'lrtip',
                processing: true,
                serverSide: true,
                // responsive: true,
                columnDefs: [{
                    className: 'dtr-control',
                    orderable: false,
                    targets: 0,
                }],
                order: [1, 'asc'],
                responsive: {
                    details: {
                        type: 'column',
                        renderer: function(api, rowIdx, columns) {
                            var data = $.map(columns, function(col, i) {
                                return col.hidden ?
                                    '<li data-dtr-index="' + i + '" data-dt-row="' + rowIdx +
                                    '" data-dt-column="' + col.columnIndex + '">' +
                                    '<span class="dtr-title">' + col.title + ':</span> ' +
                                    '<span class="dtr-data">' + col.data + '</span>' +
                                    '</li>' :
                                    '';
                            }).join('');

                            return data ? $('<ul data-dtr-index="' + rowIdx + '" class="dtr-details"/>')
                                .append(data) : false;
                        }
                    }
                },
                ajax: {
                    url: '{{ route('works.index') }}',
                    type: 'GET',
                    data: function (d) {
                        d.work_id    = $('#typeWork').val();
                        d.plot_id    = $('#plotID').val();
                        d.priority   = $('#priority').val();
                        d.start_date = $('#taskStartDate').val();
                        d.end_date   = $('#taskEndDate').val();
                        d.workStatus       = currentStatus;
                    }
                },
                columns: [{
                        data: null,
                        name: null,
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            return '';
                        }

                    },
                    {
                        data: 'check',
                        name: 'check',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'code',
                        name: 'code'
                    },
                    {
                        data: 'workName',
                        name: 'workName'
                    },
                    {
                        data: 'plotName',
                        name: 'plotName'
                    },
                    {
                        data: 'workType',
                        name: 'workType'
                    },
                    {
                        data: 'workDate',
                        name: 'workDate'
                    },
                    {
                        data: 'dateEnd',
                        name: 'dateEnd'
                    },
                    {
                        data: 'workerID',
                        name: 'workerID'
                    },
                    {
                        data: 'priority',
                        name: 'priority'
                    },
                    {
                        data: 'workStatus',
                        name: 'workStatus'
                    },
                    { data: 'action', name: 'action', orderable: false, searchable: false }
                ],
                rowCallback: function(row, data) {
                    $(row).attr('data-id', data.id);
                }
            });
            let t;
            $('.search-inputs').on('input', function () {
                clearTimeout(t);
                const v = this.value;
                t = setTimeout(() => dataTable.search(v).draw(), 250);
            });
            $('#typeWork, #plotID, #priority, #taskStartDate, #taskEndDate').on('change', function () {
                dataTable.ajax.reload(null, true);
            });
            $('#fn-selected-btn, #ufn-selected-btn').on('click', function () {
                currentStatus = $(this).val();
                $('#fn-selected-btn, #ufn-selected-btn').removeClass('workStatus');
                $(this).addClass('workStatus');

                dataTable.ajax.reload(null, true);
            });
            $('#select-all-works').on('change', function() {
                var checked = $(this).prop('checked');
                $('#works-table tbody .form-check-input').each(function() {
                    var workId = $(this).data('id');
                    if (checked) {
                        selectedRows.add(workId);
                    } else {
                        selectedRows.delete(workId);
                    }
                    $(this).prop('checked', checked);
                });
                toggleButtons();

                console.log([...selectedRows]);
            });
            $('#works-table tbody').on('change', '.form-check-input', function() {
                var workId = $(this).data('id');
                toggleButtons();

                if ($(this).prop('checked')) {
                    selectedRows.add(workId);
                } else {
                    selectedRows.delete(workId);
                }
                console.log([...selectedRows]);
            });

            $('#works-table').on('draw.dt', function() {
                $('#works-table tbody .form-check-input').each(function() {
                    var workId = $(this).data('id');
                    if (selectedRows.has(workId)) {
                        $(this).prop('checked', true);
                    }
                });
            });
            $('#edit-selected-btn').on('click', function() {
                $('#confirmModal').modal('show');
                $('#confirmUpdateBtn').on('click', function() {
                    $.ajax({
                        url: '/works/edit-multiple',
                        type: 'POST',
                        data: {
                            ids: [...selectedRows],
                            status: 'Không hoạt động'
                        },
                        success: function(response) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Thành công!',
                                text: 'Trạng thái đã được cập nhật.',
                                confirmButtonText: 'OK'
                            }).then(() => {
                                selectedRows.clear();
                                $('#confirmModal').modal('hide');
                                $('#buttons-container').hide();
                                location.reload();
                            });
                        },
                        error: function(xhr) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Lỗi!',
                                text: 'Có lỗi khi cập nhật trạng thái.',
                                confirmButtonText: 'OK'
                            });
                        }
                    });
                });
                $('#confirmModal').on('hidden.bs.modal', function() {
                    $('#confirmUpdateBtn').off('click');
                });
            });
            $('#delete-selected-btn').on('click', function() {
                $('#deleteModal').modal('show');
                $('#confirmDeleteBtn').on('click', function() {
                    $.ajax({
                        url: '/works/delete-multiple',
                        type: 'POST',
                        data: {
                            ids: [...selectedRows]
                        },
                        success: function(response) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Thành công!',
                                text: 'Dữ liệu đã được xóa thành công.',
                                confirmButtonText: 'OK'
                            }).then(() => {
                                selectedRows.clear();
                                $('#deleteModal').modal('hide');
                                $('#buttons-container').hide();
                                location.reload();
                            });
                        },
                        error: function(xhr) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Lỗi!',
                                text: 'Có lỗi khi xóa dữ liệu.',
                                confirmButtonText: 'OK'
                            });
                        }
                    });
                });

                $('#deleteModal').on('hidden.bs.modal', function() {
                    $('#confirmDeleteBtn').off('click');
                });
            });
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            function toggleButtons() {
                var selected = $('#works-table tbody .form-check-input:checked').length;
                if (selected > 0) {
                    $('#buttons-container').css('visibility', 'visible');
                } else {
                    $('#buttons-container').css('visibility', 'hidden');
                }
            }

        });
</script>

<!-- SweetAlert2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.3.5/dist/sweetalert2.min.css" rel="stylesheet">
<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.3.5/dist/sweetalert2.min.js"></script>

<script>
    // Bản đồ trạng thái → class badge + icon
    const STATUS_MAP = {
        'Đang chờ':       { cls: 'bg-secondary',           icon: '⏳' },
        'Đang làm':       { cls: 'bg-primary',             icon: '🔄' },
        'Chờ xác nhận':   { cls: 'bg-warning text-dark',   icon: '🔔' },
        'Hoàn thành':     { cls: 'bg-success',             icon: '✅' },
        'Hoàn thành trễ': { cls: 'bg-danger',              icon: '⚠️' },
    };

    // Bản đồ trạng thái → tiêu đề confirm dialog
    const CONFIRM_TEXT = {
        'Đang chờ':       { title: 'Nhận việc?',          text: 'Bạn muốn bắt đầu thực hiện công việc này?' },
        'Đang làm':       { title: 'Hoàn thành?',         text: 'Bạn muốn báo hoàn thành công việc này (chờ tổ trưởng xác nhận)?' },
        'Chờ xác nhận':   { title: 'Xác nhận hoàn thành?',text: 'Bạn (tổ trưởng) xác nhận công việc này đã hoàn thành?' },
        'Hoàn thành':     { title: 'Đặt lại trạng thái?', text: 'Bạn muốn chuyển công việc về "Đang chờ"?' },
        'Hoàn thành trễ': { title: 'Đặt lại trạng thái?', text: 'Bạn muốn chuyển công việc về "Đang chờ"?' },
    };

    $(document).on('click', '.toggle-status', function (e) {
        e.preventDefault();
        e.stopPropagation();

        const button    = $(this);
        const id        = button.data('id');
        const curStatus = button.data('status') || button.text().trim();
        const confirm   = CONFIRM_TEXT[curStatus] || { title: 'Xác nhận?', text: 'Thay đổi trạng thái công việc này?' };

        Swal.fire({
            title: confirm.title,
            text:  confirm.text,
            icon:  'question',
            showCancelButton:     true,
            confirmButtonColor:   '#3085d6',
            cancelButtonColor:    '#d33',
            confirmButtonText:    'Đồng ý',
            cancelButtonText:     'Hủy'
        }).then((result) => {
            if (!result.isConfirmed) return;

            button.prop('disabled', true);

            $.ajax({
                url:      '{{ route('works.status') }}',
                type:     'POST',
                dataType: 'json',
                data: {
                    _token: '{{ csrf_token() }}',
                    id: id
                },
                success: function (res) {
                    if (!res || !res.success) {
                        Swal.fire({
                            icon:  'error',
                            text:  (res && res.message) || 'Không thể thay đổi trạng thái.',
                            timer: 3500
                        });
                        button.prop('disabled', false);
                        return;
                    }

                    // Cập nhật badge
                    const info = STATUS_MAP[res.status] || { cls: 'bg-secondary', icon: '?' };
                    button
                        .removeClass('bg-secondary bg-primary bg-warning bg-success bg-danger text-dark')
                        .addClass(info.cls)
                        .text(info.icon + ' ' + res.status)
                        .data('status', res.status)       // cập nhật data-status cho lần click tiếp
                        .attr('data-status', res.status);

                    // Tooltip (nếu có)
                    if (res.tooltip) {
                        button.attr('title', res.tooltip);
                        try {
                            const tip = bootstrap.Tooltip.getInstance(button[0]);
                            if (tip) tip.dispose();
                            new bootstrap.Tooltip(button[0]);
                        } catch (_) {}
                    }

                    Swal.fire({
                        icon:  'success',
                        text:  res.message || 'Trạng thái đã được cập nhật.',
                        timer: 2500,
                        showConfirmButton: false
                    });
                },
                error: function (xhr) {
                    let msg = 'Không thể thay đổi trạng thái, vui lòng thử lại.';
                    if (xhr.status === 403) {
                        msg = (xhr.responseJSON && xhr.responseJSON.message)
                            || 'Bạn không có quyền thực hiện thao tác này.';
                    } else if (xhr.status === 419) {
                        msg = 'Phiên CSRF hết hạn. Vui lòng tải lại trang.';
                    }
                    Swal.fire({ icon: 'error', text: msg, timer: 3500 });
                },
                complete: function () {
                    button.prop('disabled', false);
                }
            });
        });
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const filterButtons = document.querySelectorAll('.task-filter-btn');
    
    const defaultActiveButton = document.getElementById('');
    if (defaultActiveButton) {
        defaultActiveButton.classList.add('active');
    }

    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
                        filterButtons.forEach(btn => {
                btn.classList.remove('active');
            });
                        this.classList.add('active');
        
        });
    });
});
</script>

<style>
    #buttons-container {
        visibility: hidden;
    }

    .bg-warning1 {
        background-color: rgb(255 252 78) !important;
    }
</style>
@endsection