@extends('layouts.app')
@section('content')
<div class="container-fluid">
    <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb custom-page-header">
        <h5 class="page-title fw-semibold fs-18 mb-0 page-title-bar">Danh Sách Kho</h5>
        <div class="ms-md-1 ms-0">
            <nav>
                <ol class="breadcrumb mb-0 padding">
                    <li class="breadcrumb-item"><a href="javascript:void(0);">Trang Chủ</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Danh Sách Kho</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<!-- Add warehouses Modal -->
<form id="warehouses-form" action="{{ route('warehouses.save') }}" method="POST" enctype="multipart/form-data">
    {{ csrf_field() }}
    <div class="modal fade" id="create-warehouses" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title">Thêm Kho</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body px-4">
                    <div class="row gy-2">
                        <div class="col-xl-12">
                            <label for="warehouse_code" class="form-label">Mã Kho</label>
                            <input type="text" class="form-control" name="code" required placeholder="Mã kho">
                        </div>
                        <div class="col-xl-12">
                            <label for="warehouse" class="form-label">Tên Kho</label>
                            <input type="text" class="form-control" name="name" required placeholder="Tên kho">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-success" id="submit-btn-warehouses">Lưu</button>
                </div>
            </div>
        </div>
    </div>
</form>
<!-- Add units Modal -->
<form id="units-form" action="{{ route('units.save') }}" method="POST" enctype="multipart/form-data">
    {{ csrf_field() }}
    <div class="modal fade" id="create-units" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title">Tạo Đơn Vị Vật Tư</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body px-4">
                    <div class="row gy-2">
                        {{-- <div class="col-xl-12">
                            <label for="status" class="form-label">Danh Mục</label>
                            <select class="form-control" name="status" id="status">
                                <option value="Hoạt động">Chọn Danh Mục</option>
                                <option value="Không hoạt động">Không hoạt động</option>
                            </select>
                        </div> --}}
                        <div class="col-xl-12">
                            <label for="unit_name" class="form-label">Mã Đơn Vị Vật Tư</label>
                            <input type="text" class="form-control" name="code" required placeholder="Mã đơn vị">
                        </div>
                        <div class="col-xl-12">
                            <label for="unit_name" class="form-label">Tên Đơn Vị Vật Tư</label>
                            <input type="text" class="form-control" name="name" id="name" required
                                placeholder="Tên đơn vị">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary" id="submit-btn-units">Lưu</button>
                </div>
            </div>
        </div>
    </div>
</form>
<!-- Add categories Modal -->
<form id="categories-form" action="{{ route('categories.save') }}" method="POST" enctype="multipart/form-data">
    {{ csrf_field() }}
    <div class="modal fade" id="create-categories" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title">Thêm Danh Mục Vật Tư</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body px-4">
                    <div class="row gy-2">
                        <!-- Tên danh mục -->
                        <div class="col-xl-12">
                            <label for="name" class="form-label">Tên Danh Mục Vật Tư</label>
                            <input type="text" class="form-control" name="name" id="name" required
                                placeholder="VD: Phân bón hữu cơ">
                        </div>

                        <!-- Kho -->
                        <div class="col-xl-12">
                            <label for="warehouseID" class="form-label">Chọn Kho</label>
                            <select name="warehouseID" id="warehouseID" class="form-select" required>
                                <option value="">-- Chọn Kho --</option>
                                @foreach($warehouses as $wh)
                                <option value="{{ $wh->id }}">{{ $wh->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Danh mục cha (phân cấp) -->
                        {{-- <div class="col-xl-12">
                            <label for="parentID" class="form-label">Danh Mục Cha (Nếu Có)</label>
                            <select name="parentID" id="parentID" class="form-select">
                                <option value="">-- Không có --</option>
                                @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div> --}}
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-success" id="submit-btn-categories">Lưu</button>
                </div>
            </div>
        </div>
    </div>
</form>
<!-- warehouses - Units- Category -->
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
            </div>
            <div class="card custom-card">
                <div class="container-fluid">
                    <div class="tabs">
                        <button class="tab-btn active" onclick="switchTab('t-warehouses')">Kho</button>
                        <button class="tab-btn" onclick="switchTab('t-units')">
                            Đơn Vị Vật Tư
                        </button>
                        <button class="tab-btn" onclick="switchTab('t-categories')">
                            Danh Mục Vật Tư
                        </button>
                    </div>
                    <!-- Tab: Kho -->
                    <div id="t-warehouses" class="tab-content active">
                        <table id="warehouses-table" class="table table-bordered text-nowrap w-100">
                            <div id="buttons-container" class="d-flex justify-content-end gap-2">
                                <button id="edit-selected-btn" class="btn btn-warning"
                                    style="border-radius: 7px; color: #FFFFFF; display: none">Không/Hoạt
                                    Động</button>
                                <button id="delete-selected-btn" class="btn btn-danger"
                                    style="border-radius: 7px; display: none;">
                                    Xóa
                                </button>
                                <button id="add-selected-btn" class="btn btn-success" data-bs-toggle="modal"
                                    data-bs-target="#create-warehouses" style="border-radius: 7px;">
                                    <i class="fa fa-plus"></i>Thêm Kho
                                </button>
                            </div>
                            <thead>
                                <tr>
                                    <th></th>
                                    <th>
                                        <input class="form-check-input check-all" type="checkbox"
                                            id="select-all-warehouses" value="" aria-label="...">
                                    </th>
                                    {{-- <th scope="col">STT</th> --}}
                                    <th scope="col">Mã Kho</th>
                                    <th scope="col">Tên Kho</th>
                                    <th scope="col">Trạng Thái</th>
                                    <th scope="col">Thao tác</th>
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
                                    <th scope="col">Mã Kho</th>
                                    <th scope="col">Tên Kho</th>
                                    <th scope="col">Trạng Thái</th>
                                    <th scope="col">Thao tác</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <!-- Tab: Đơn Vị Vật Tư -->
                    <div id="t-units" class="tab-content">
                        <table id="units-table" class="table table-bordered text-nowrap w-100">
                            <div id="buttons-container-u" class="d-flex justify-content-end gap-2">
                                <button id="edit-selected-btn-u" class="btn btn-warning"
                                    style="border-radius: 7px; color: #FFFFFF; display: none">Không/Hoạt
                                    Động</button>
                                <button id="delete-selected-btn-u" class="btn btn-danger"
                                    style="border-radius: 7px; display: none;">
                                    Xóa
                                </button>
                                <button id="add-selected-btn-u" class="btn btn-success" data-bs-toggle="modal"
                                    data-bs-target="#create-units" style="border-radius: 30px;">
                                    <i class="fa fa-plus"></i>Tạo Đơn Vị Vật Tư
                                </button>
                            </div>
                            <thead>
                                <tr>
                                    <th></th>
                                    <th>
                                        <input class="form-check-input check-all" type="checkbox" id="select-all-units"
                                            value="" aria-label="...">
                                    </th>
                                    {{-- <th scope="col">STT</th> --}}
                                    <th scope="col">Mã Đơn Vị Vật Tư</th>
                                    <th scope="col">Tên Đơn Vị Vật Tư</th>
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
                                    <th>
                                    </th>
                                    {{-- <th scope="col">STT</th> --}}
                                    <th scope="col">Mã Đơn Vị Vật Tư</th>
                                    <th scope="col">Tên Đơn Vị Vật Tư</th>
                                    <th scope="col">Trạng Thái</th>
                                    <th scope="col">Thao Tác</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <!-- Tab: Danh Mục Vật Tư -->
                    <div id="t-categories" class="tab-content">
                        <div class="card">
                            <div class="card-content">
                                <div class="form-section">
                                    <!-- First Filter Row -->
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label class="form-label">Kho</label>
                                            <select class="form-select" id="taskType">
                                                <option value="">Chọn kho</option>

                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label">Danh Mục</label>
                                            <select class="form-select" id="taskType">
                                                <option value="">Chọn danh mục</option>

                                            </select>
                                        </div>
                                        <div class="form-group" style="display: flex; align-items: end; width: 20%;">
                                            <button class="btn btn-success btn-w" onclick="filterTasks()">
                                                <i class="fa-light fa-filter-list"></i>
                                                Lọc
                                            </button>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <table id="categories-table" class="table table-bordered text-nowrap w-100">
                            <div id="buttons-container-c" class="d-flex justify-content-end gap-2">
                                <button id="edit-selected-btn-c" class="btn btn-warning"
                                    style="border-radius: 7px; color: #FFFFFF; display: none">Không/Hoạt
                                    Động</button>
                                <button id="delete-selected-btn-c" class="btn btn-danger"
                                    style="border-radius: 7px; display: none;">
                                    Xóa
                                </button>
                                <button id="add-selected-btn-c" class="btn btn-success" data-bs-toggle="modal"
                                    data-bs-target="#create-categories" style="border-radius: 7px;">
                                    <i class="fa fa-plus"></i>Thêm Danh Mục Vật Tư
                                </button>
                            </div>
                            <thead>
                                <tr>
                                    <th></th>
                                    <th>
                                        <input class="form-check-input check-all" type="checkbox"
                                            id="select-all-categories" value="" aria-label="...">
                                    </th>
                                    {{-- <th scope="col">STT</th> --}}
                                    <th scope="col">Tên Danh Mục Vật Tư</th>
                                    <th scope="col">Kho</th>
                                    <th scope="col">Trạng Thái</th>
                                    <th scope="col">Thao tác</th>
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
                                    <th scope="col">Tên Danh Mục Vật Tư</th>
                                    <th scope="col">Kho</th>
                                    <th scope="col">Trạng Thái</th>
                                    <th scope="col">Thao tác</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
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
                <button type="button" id="confirmUpdateBtn" class="btn btn-primary">Xác Nhận</button>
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
                Bạn chắc chắn muốn xóa kho đã chọn?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <button type="button" id="confirmDeleteBtn" class="btn btn-primary">Xác Nhận</button>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
            var selectedRows = new Set();
            var dataTable = $('#warehouses-table').DataTable({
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
                    url: '{{ route('warehouses.index') }}',
                    type: 'GET'
                },
                columns: [
                    {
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
                        data: 'name',
                        name: 'name'
                    },

                    {
                        data: 'status',
                        name: 'status'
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
            $('#select-all-warehouses').on('change', function() {
                var checked = $(this).prop('checked');
                $('#warehouses-table tbody .form-check-input').each(function() {
                    var WareId = $(this).data('id');
                    if (checked) {
                        selectedRows.add(WareId);
                    } else {
                        selectedRows.delete(WareId);
                    }
                    $(this).prop('checked', checked);
                });
                toggleButtons();

                console.log([...selectedRows]);
            });
            $('#warehouses-table tbody').on('change', '.form-check-input', function() {
                var WareId = $(this).data('id');
                toggleButtons();

                if ($(this).prop('checked')) {
                    selectedRows.add(WareId);
                } else {
                    selectedRows.delete(WareId);
                }
                console.log([...selectedRows]);
            });

            $('#warehouses-table').on('draw.dt', function() {
                $('#warehouses-table tbody .form-check-input').each(function() {
                    var WareId = $(this).data('id');
                    if (selectedRows.has(WareId)) {
                        $(this).prop('checked', true);
                    }
                });
            });
            $('#edit-selected-btn').on('click', function() {
                $('#confirmModal').modal('show');
                $('#confirmUpdateBtn').on('click', function() {
                    $.ajax({
                        url: '/warehouses/edit-multiple',
                        type: 'POST',
                        data: {
                            ids: [...selectedRows], // Chuyển Set thành mảng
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
                        url: '/warehouses/delete-multiple',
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
                var selected = $('#warehouses-table tbody .form-check-input:checked').length;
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

{{-- WareHouse SCR --}}
<script>
    $(document).on('click', '.toggle-status', function(e) {
            e.preventDefault();

            let button = $(this);
            let id = button.data('id');

            Swal.fire({
                title: "Xác nhận thay đổi",
                text: "Bạn có chắc chắn muốn thay đổi trạng thái của kho này?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Thay đổi",
                cancelButtonText: "Hủy"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route('warehouses.status') }}',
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
                                    text: 'Trạng thái của kho đã được cập nhật.',
                                    icon: 'success',
                                    confirmButtonText: 'OK',
                                    timer: 3000
                                });
                            } else {
                                Swal.fire({
                                    text: response.message ||
                                        'Không thể thay đổi trạng thái của kho.',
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
    function switchTab(tabName) {
            const tabs = document.querySelectorAll('.tab-content');
            tabs.forEach(tab => tab.classList.remove('active'));

            const buttons = document.querySelectorAll('.tab-btn');
            buttons.forEach(btn => btn.classList.remove('active'));

            document.getElementById(tabName).classList.add('active');

            event.target.classList.add('active');

            const addBtnText = document.getElementById('addBtnText');
            const textMap = {
                't-warehouses': 'Thêm Trường',
                't-units': 'Thêm Ngành',
                't-categories': 'Thêm Vị trí'
            };
            addBtnText.textContent = textMap[tabName];
        }

        function handleAdd() {
            alert('Chức năng thêm mới sẽ được triển khai');
        }

        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('delete')) {
                if (confirm('Bạn có chắc chắn muốn xóa?')) {
                    e.target.closest('.school-item').remove();
                }
            }
            if (e.target.classList.contains('edit')) {
                alert('Chức năng chỉnh sửa sẽ được triển khai');
            }
        });
</script>

{{-- UNIT SCR --}}
<script>
    $(document).ready(function() {
            var selectedRows = new Set();
            var dataTable = $('#units-table').DataTable({
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.10.21/i18n/Vietnamese.json"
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
                    url: '{{ route('units.index') }}',
                    type: 'GET'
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
                        data: 'name',
                        name: 'name'
                    },
                  
                    {
                        data: 'status',
                        name: 'status'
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
            $('#select-all-units').on('change', function() {
                var checked = $(this).prop('checked');
                $('#units-table tbody .form-check-input').each(function() {
                    var unitId = $(this).data('id');
                    if (checked) {
                        selectedRows.add(unitId);
                    } else {
                        selectedRows.delete(unitId);
                    }
                    $(this).prop('checked', checked);
                });
                toggleButtonsU();

                console.log([...selectedRows]);
            });
            $('#units-table tbody').on('change', '.form-check-input', function() {
                var unitId = $(this).data('id');
                toggleButtonsU();

                if ($(this).prop('checked')) {
                    selectedRows.add(unitId);
                } else {
                    selectedRows.delete(unitId);
                }

                console.log([...selectedRows]); 
            });

            $('#units-table').on('draw.dt', function() {
                $('#units-table tbody .form-check-input').each(function() {
                    var unitId = $(this).data('id');
                    if (selectedRows.has(unitId)) {
                        $(this).prop('checked', true);
                    }
                });
            });
            $('#edit-selected-btn-u').on('click', function() {
                $('#confirmModal').modal('show');
                $('#confirmUpdateBtn').on('click', function() {
                    $.ajax({
                        url: '/units/edit-multiple',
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
                                $('#buttons-container-u').hide();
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
            $('#delete-selected-btn-u').on('click', function() {
                $('#deleteModal').modal('show');
                $('#confirmDeleteBtn').on('click', function() {
                    $.ajax({
                        url: '/units/delete-multiple',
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
                                $('#buttons-container-u').hide();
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

            function toggleButtonsU() {
            var selected = $('#units-table tbody .form-check-input:checked').length;
            
            if (selected > 0) {
                $('#edit-selected-btn-u').show();
                $('#delete-selected-btn-u').show();
            } else {
                $('#edit-selected-btn-u').hide();
                $('#delete-selected-btn-u').hide();
            }
            
            $('#add-selected-btn-u').show(); 
        }
    });
</script>
<script>
    $(document).on('click', '.toggle-status_u', function(e) {
            e.preventDefault();

            let button = $(this);
            let id = button.data('id');

            Swal.fire({
                title: "Xác nhận thay đổi",
                text: "Bạn có chắc chắn muốn thay đổi trạng thái của đơn vị này?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Thay đổi",
                cancelButtonText: "Hủy"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route('units.status') }}',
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
                                    text: 'Trạng thái của đơn vị đã được cập nhật.',
                                    icon: 'success',
                                    confirmButtonText: 'OK',
                                    timer: 3000
                                });
                            } else {
                                Swal.fire({
                                    text: response.message ||
                                        'Không thể thay đổi trạng thái của đơn vị.',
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

{{-- Cate SCR --}}
<script>
    $(document).ready(function() {
            var selectedRows = new Set();
            var dataTable = $('#categories-table').DataTable({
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
                    url: '{{ route('categories.index') }}',
                    type: 'GET'
                },
                columns: [
                    {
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
                        data: 'name',
                        name: 'name'
                    },

                    {
                        data: 'warehouseID',
                        name: 'warehouseID'
                    },
                    {
                        data: 'status',
                        name: 'status'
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
            $('#select-all-categories').on('change', function() {
                var checked = $(this).prop('checked');
                $('#categories-table tbody .form-check-input').each(function() {
                    var WareId = $(this).data('id');
                    if (checked) {
                        selectedRows.add(WareId);
                    } else {
                        selectedRows.delete(WareId);
                    }
                    $(this).prop('checked', checked);
                });
                toggleButtonsC();

                console.log([...selectedRows]);
            });
            $('#categories-table tbody').on('change', '.form-check-input', function() {
                var WareId = $(this).data('id');
                toggleButtonsC();

                if ($(this).prop('checked')) {
                    selectedRows.add(WareId);
                } else {
                    selectedRows.delete(WareId);
                }
                console.log([...selectedRows]);
            });

            $('#categories-table').on('draw.dt', function() {
                $('#categories-table tbody .form-check-input').each(function() {
                    var WareId = $(this).data('id');
                    if (selectedRows.has(WareId)) {
                        $(this).prop('checked', true);
                    }
                });
            });
            $('#edit-selected-btn-c').on('click', function() {
                $('#confirmModal').modal('show');
                $('#confirmUpdateBtn').on('click', function() {
                    $.ajax({
                        url: '/categories/edit-multiple',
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
                                $('#edit-selected-btn-c').hide();
                                $('#delete-selected-btn-c').hide();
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
            $('#delete-selected-btn-c').on('click', function() {
                $('#deleteModal').modal('show');
                $('#confirmDeleteBtn').on('click', function() {
                    $.ajax({
                        url: '/categories/delete-multiple',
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
                                $('#edit-selected-btn-c').hide();
                                $('#delete-selected-btn-c').hide();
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
            function toggleButtonsC() {
                var selected = $('#categories-table tbody .form-check-input:checked').length;
                if (selected > 0) {
                    $('#edit-selected-btn-c').show();
                    $('#delete-selected-btn-c').show();
                } else {
                    $('#edit-selected-btn-c').hide();
                    $('#delete-selected-btn-c').hide();
                }
                $('#add-selected-btn-c').show();
            }

        });
</script>
<script>
    $(document).on('click', '.toggle-status_c', function(e) {
            e.preventDefault();

            let button = $(this);
            let id = button.data('id');

            Swal.fire({
                title: "Xác nhận thay đổi",
                text: "Bạn có chắc chắn muốn thay đổi trạng thái của danh mục này?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Thay đổi",
                cancelButtonText: "Hủy"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route('categories.status') }}',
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
                                    text: 'Trạng thái của danh mục đã được cập nhật.',
                                    icon: 'success',
                                    confirmButtonText: 'OK',
                                    timer: 3000
                                });
                            } else {
                                Swal.fire({
                                    text: response.message ||
                                        'Không thể thay đổi trạng thái của danh mục.',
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
<style>
    .card {
        background: white;
        border-radius: 0.75rem;
        margin-bottom: 1.5rem;
    }

    .card-header {
        padding: 1.5rem 1.5rem 0;
    }

    .card-title {
        font-size: 1.125rem;
        font-weight: 600;
        margin-bottom: 0.25rem;
    }

    .card-description {
        color: #64748b;
        font-size: 0.875rem;
    }

    @media (min-width: 1400px) {

        .container {
            max-width: 900px !important;
        }
    }
    .title {
        font-size: 24px;
        font-weight: 600;
        color: #1a3a52;
    }

    .tabs {
        display: flex;
        gap: 30px;
        border-bottom: 1px solid #e5e7eb;
        margin-bottom: 30px;
    }

    .tab-btn {
        background: none;
        border: none;
        padding: 12px 0;
        font-size: 15px;
        color: #6b7280;
        cursor: pointer;
        font-weight: 500;
        position: relative;
        transition: color 0.3s;
    }

    .tab-btn:hover {
        color: #1a3a52;
    }

    .tab-btn.active {
        color: #22c55e;
    }

    .tab-btn.active::after {
        content: '';
        position: absolute;
        bottom: -12px;
        left: 0;
        right: 0;
        height: 3px;
        background-color: #22c55e;
    }

    .tab-content {
        display: none;
    }

    .tab-content.active {
        display: block;
    }

    .db-list {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .db-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 15px;
        border: 1px solid #e5e7eb;
        border-radius: 6px;
        transition: background-color 0.3s;
    }

    .db-item:hover {
        background-color: #f9fafb;
    }

    .db-info {
        display: flex;
        align-items: center;
        gap: 15px;
        flex: 1;
    }

    .db-logo {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background-color: #e5e7eb;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        flex-shrink: 0;
    }

    .db-details h3 {
        font-size: 15px;
        font-weight: 600;
        color: #1a3a52;
        margin-bottom: 4px;
    }

    .db-details p {
        font-size: 13px;
        color: #6b7280;
    }

    .db-actions {
        display: flex;
        gap: 10px;
    }

    .action-btn {
        width: 36px;
        height: 36px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        transition: background-color 0.3s;
    }

    .action-btn.edit {
        background-color: #fef3c7;
        color: #f59e0b;
    }

    .action-btn.edit:hover {
        background-color: #fde68a;
    }

    .action-btn.delete {
        background-color: #fee2e2;
        color: #ef4444;
    }

    .action-btn.delete:hover {
        background-color: #fecaca;
    }

    .empty-state {
        text-align: center;
        padding: 40px 20px;
        color: #6b7280;
    }

    .empty-state p {
        font-size: 14px;
    }
</style>
@endsection