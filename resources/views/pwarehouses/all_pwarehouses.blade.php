@extends('layouts.app')
@section('content')
<div class="container-fluid">
    <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb custom-page-header">
        <h5 class="page-title fw-semibold fs-18 mb-0 page-title-bar">Danh Sách Phiếu Kho</h5>
        <div class="ms-md-1 ms-0">
            <nav>
                <ol class="breadcrumb mb-0 padding">
                    <li class="breadcrumb-item"><a href="javascript:void(0);">Trang Chủ</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Phiếu Kho</li>
                </ol>
            </nav>
        </div>
    </div>
</div>


<!-- pwarehouses List -->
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
                                <label class="form-label">Kho</label>
                                <select class="form-select" id="warehouseID" required>
                                    <option value="">Tất Cả</option>
                                    @foreach($warehouses as $w)
                                    <option value="{{ $w->id }}">{{ $w->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Loại Phiếu</label>
                                <select class="form-input" id="type">
                                    <option value="">Tất Cả</option>
                                    <option value="Nhập">Phiếu Nhập</option>
                                    <option value="Xuất">Phiếu Xuất</option>
                                    <option value="Khai Thác">Khai Thác</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Ngày Tạo</label>
                                <input type="date" class="form-input" id="taskStartDate">
                            </div>
                        </div>


                    </div>

                </div>
            </div>
            <div class="card-content">
                <div class="task-controls"
                    style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
                    <div class="task-filter-buttons" style="display: flex;">
                        <!-- <button class="task-filter-btn" id="all-selected-btn" data-filter="all">
                            <span>Tất Cả</span>
                            <span class="task-count" id="allTasksCount"></span>
                        </button> -->
                        <button class="task-filter-btn" id="fn-selected-btn" value="Hoàn thành" data-filter="completed">
                            <span>Đã Hoàn Thành</span>
                            (<span class="task-count" id="completedTasksCount"></span>)
                        </button>
                        <button class="task-filter-btn" id="ufn-selected-btn" value="Chưa hoàn thành" data-filter="pending">
                            <span>Chưa Hoàn Thành</span>
                            (<span class="task-count" id="pendingTasksCount"></span>)
                        </button>
                    </div>
                </div>

                <div class="card-body">
                    <table id="pwarehouses-table" class="table table-bordered text-nowrap w-100">
                        <div id="buttons-container" class="d-flex justify-content-end gap-2">
                            {{-- <button id="edit-selected-btn" class="btn btn-warning"
                                style="border-radius: 7px; color: #FFFFFF; display: none">Không/Hoạt
                                Động</button> --}}
                            <button id="delete-selected-btn" class="btn btn-danger"
                                style="border-radius: 7px; display: none;">
                                Xóa
                            </button>
                            <button id="add-selected-btn" class="btn btn-success" style="border-radius: 7px;">
                                <a href="{{route('pwarehouses.add')}}" class="text-white"><i class="fas fa-plus"></i>
                                    Tạo Phiếu Kho</a>
                            </button>
                        </div>
                        <thead>
                            <tr>
                                <th></th>
                                <th>
                                    <input class="form-check-input check-all" type="checkbox"
                                        id="select-all-pwarehouses" value="" aria-label="...">
                                </th>
                                <th scope="col">Mã Phiếu</th>
                                <th scope="col">Loại Phiếu</th>
                                <th scope="col">Kho</th>
                                <th scope="col">Tên Phiếu</th>
                                <th scope="col">Ngày Tạo</th>
                                <th scope="col">Kiểm Duyệt</th>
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
                                <th scope="col">Mã Phiếu</th>
                                <th scope="col">Loại Phiếu</th>
                                <th scope="col">Kho</th>
                                <th scope="col">Tên Phiếu</th>
                                <th scope="col">Ngày Tạo</th>
                                <th scope="col">Kiểm Duyệt</th>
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
                    Bạn chắc chắn muốn xóa Phiếu Kho đã chọn?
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
            var dataTable = $('#pwarehouses-table').DataTable({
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
                    url: "{{ route('pwarehouses.index') }}",
                    type: 'GET',
                    data: function (d) {
                        d.start_date = $('#taskStartDate').val();
                        d.warehouse_id   = $('#warehouseID').val();
                        d.type   = $('#type').val();
                        d.active       = currentStatus;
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
                        data: 'type',
                        name: 'type'
                    },
                    {
                        data: 'warehouseID',
                        name: 'warehouseID'
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'createDate',
                        name: 'createDate'
                    },
                    {
                        data: 'active',
                        name: 'active'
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
             $('#taskStartDate, #warehouseID, #type').on('change', function () {
                dataTable.ajax.reload(null, true);
            });
             $('#all-selected-btn, #fn-selected-btn, #ufn-selected-btn').on('click', function () {
                currentStatus = $(this).attr('value') || '';
                $('#all-selected-btn, #fn-selected-btn, #ufn-selected-btn').removeClass('active');
                $(this).addClass('active');

                dataTable.ajax.reload(null, true);
            });

            dataTable.on('xhr', function() {
                var json = dataTable.ajax.json();
                if (json && json.allCount !== undefined) {
                    $('#allTasksCount').text(json.allCount);
                    $('#completedTasksCount').text(json.completedCount);
                    $('#pendingTasksCount').text(json.pendingCount);
                }
            });
            $('#select-all-pwarehouses').on('change', function() {
                var checked = $(this).prop('checked');
                $('#pwarehouses-table tbody .form-check-input').each(function() {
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
            $('#pwarehouses-table tbody').on('change', '.form-check-input', function() {
                var workId = $(this).data('id');
                toggleButtons();

                if ($(this).prop('checked')) {
                    selectedRows.add(workId);
                } else {
                    selectedRows.delete(workId);
                }
                console.log([...selectedRows]);
            });

            $('#pwarehouses-table').on('draw.dt', function() {
                $('#pwarehouses-table tbody .form-check-input').each(function() {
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
                        url: '/pwarehouses/edit-multiple',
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
                                $('#deleteModal').modal('hide');
                                // $('#buttons-container').hide();
                                $('#edit-selected-btn').hide();
                                $('#delete-selected-btn').hide();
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
                        url: '/pwarehouses/delete-multiple',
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
                                // $('#buttons-container').hide();
                                $('#edit-selected-btn').hide();
                                $('#delete-selected-btn').hide();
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
                var selected = $('#pwarehouses-table tbody .form-check-input:checked').length;
                if (selected > 0) {
                    $('#edit-selected-btn').show();
                    $('#delete-selected-btn').show();
                } else {
                    $('#edit-selected-btn').hide();
                    $('#delete-selected-btn').hide();
                }
                $('#add-selected-btn').show();
            }
        });
</script>

<!-- SweetAlert2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.3.5/dist/sweetalert2.min.css" rel="stylesheet">
<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.3.5/dist/sweetalert2.min.js"></script>

<script>
    $(document).ready(function() {
        $(document).on('click', '.toggle-active', function() {
            var id = $(this).data('id'); // Lấy id của phiếu kho
            var row = $(this).closest('tr'); // Lấy dòng của phiếu kho tương ứng
            var button = $(this); // Nút toggle-active trong dòng

            Swal.fire({
                title: 'Bạn có chắc chắn muốn xác nhận?',
                text: "Xác nhận kiểm duyệt.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Xác nhận',
                cancelButtonText: 'Hủy'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '/pickings/' + id + '/toggle-active', 
                        method: 'POST',
                        data: {
                            id: id,
                            _token: $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            if (response.success) {
                                button.text(response.status);
                                button.removeClass('bg-success bg-danger');
                                button.addClass(response.status === 'Hoàn thành' ? 'bg-success' : 'bg-danger');
                                
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Cập nhật phiếu thành công!',
                                    text: response.message,
                                    confirmButtonText: 'OK'
                                }).then(() => {
                                    location.reload();
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Lỗi!',
                                    text: response.message,
                                    confirmButtonText: 'OK'
                                });
                            }
                        },
                        error: function() {
                            Swal.fire({
                                icon: 'error',
                                title: 'Lỗi kết nối!',
                                text: 'Không thể kết nối đến máy chủ. Vui lòng thử lại sau.',
                                confirmButtonText: 'OK'
                            });
                        }
                    });
                }
            });
        });
    });
</script>


<script>
    $(document).on('click', '.toggle-status', function(e) {
            e.preventDefault();

            let button = $(this);
            let id = button.data('id');

            Swal.fire({
                title: "Xác nhận thay đổi",
                text: "Bạn có chắc chắn muốn thay đổi trạng thái của Sản Lượng này?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Thay đổi",
                cancelButtonText: "Hủy"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "{{ route('pwarehouses.status') }}",
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            id: id
                        },
                        success: function(response) {
                            if (response.success) {
                                if (response.status === 'Hoạt động') {
                                    button.removeClass('bg-danger').addClass('bg-success').text(
                                        'Hoạt động');
                                } else {
                                    button.removeClass('bg-success').addClass('bg-danger').text(
                                        'Không hoạt động');
                                }

                                Swal.fire({
                                    text: 'Trạng thái của Phiếu Kho đã được cập nhật.',
                                    icon: 'success',
                                    confirmButtonText: 'OK',
                                    timer: 3000
                                });
                            } else {
                                Swal.fire({
                                    text: response.message ||
                                        'Không thể thay đổi trạng thái.',
                                    icon: 'error',
                                    confirmButtonText: 'OK',
                                    timer: 3000
                                });
                            }
                        },
                        error: function() {
                            Swal.fire({
                                text: 'Không thể thay đổi trạng thái, vui lòng thử lại.',
                                icon: 'error',
                                confirmButtonText: 'OK',
                                timer: 3000
                            });
                        }
                    });
                }
            });
        });
</script>
<script>
    // Server-side filtering is handled by DataTables reload
</script>
<style>
    .card {
        margin-bottom: 0px !important;
    }
</style>
@endsection