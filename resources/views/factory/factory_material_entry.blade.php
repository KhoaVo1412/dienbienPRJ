@extends('layouts.app')

@section('content')

<div class="container-fluid">
    <div class="d-md-flex d-block align-items-center justify-content-between my-2 page-header-breadcrumb">
        <h5 class="page-title fw-semibold fs-18 mb-0 title-header">Nhập Liệu Nguyên Liệu (Nhà Máy)</h5>
        <div class="ms-md-1 ms-0">
            <nav>
                <ol class="breadcrumb mb-0 padding">
                    <li class="breadcrumb-item"><a href="javascript:void(0);">Trang Chủ</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Nhập Liệu NL</li>
                </ol>
            </nav>
        </div>
    </div>
</div>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-11">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('factory.material.store') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <!-- Thông tin phiếu -->
                            <div class="col-12">
                                <h6 class="border-bottom pb-2 mb-3 text-success"><i class="fas fa-file-alt me-2"></i>Thông Tin Phiếu</h6>
                            </div>
                            
                            <div class="col-md-4">
                                <label for="so_phieu" class="form-label fw-bold">Số Phiếu <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="so_phieu" name="so_phieu" required value="{{ old('so_phieu') }}" placeholder="Nhập số phiếu...">
                            </div>
                            
                            <div class="col-md-4">
                                <label for="loai_phieu" class="form-label fw-bold">Loại Phiếu <span class="text-danger">*</span></label>
                                <select class="form-select" id="loai_phieu" name="loai_phieu" required>
                                    <option value="">-- Chọn Loại Phiếu --</option>
                                    <option value="Phiếu Nhập" {{ old('loai_phieu') == 'Phiếu Nhập' ? 'selected' : '' }}>Phiếu Nhập</option>
                                    <option value="Phiếu Xuất" {{ old('loai_phieu') == 'Phiếu Xuất' ? 'selected' : '' }}>Phiếu Xuất</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label for="nguon_goc" class="form-label fw-bold">Nguồn Gốc (Nông Trường) <span class="text-danger">*</span></label>
                                <select class="form-select select2" id="nguon_goc" name="nguon_goc" required>
                                    <option value="">-- Chọn Nông Trường --</option>
                                    @foreach(['NT1', 'NT2', 'NT3', 'NT4', 'NT5', 'NT6', 'NT7', 'NT8', 'TNSR', 'TÂY NINH SR', 'TNSI'] as $nt)
                                        <option value="{{ $nt }}" {{ old('nguon_goc') == $nt ? 'selected' : '' }}>{{ $nt }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="chung_loai" class="form-label fw-bold">Chủng Loại <span class="text-danger">*</span></label>
                                <select class="form-select" id="chung_loai" name="chung_loai" required>
                                    <option value="">-- Chọn Chủng Loại --</option>
                                    <option value="MỦ NƯỚC" {{ old('chung_loai') == 'MỦ NƯỚC' ? 'selected' : '' }}>MỦ NƯỚC</option>
                                    <option value="MỦ ĐÔNG CHÉN" {{ old('chung_loai') == 'MỦ ĐÔNG CHÉN' ? 'selected' : '' }}>MỦ ĐÔNG CHÉN</option>
                                    <option value="MĐC GIA CÔNG" {{ old('chung_loai') == 'MĐC GIA CÔNG' ? 'selected' : '' }}>MĐC GIA CÔNG</option>
                                    <option value="MDC" {{ old('chung_loai') == 'MDC' ? 'selected' : '' }}>MDC</option>
                                    <option value="MỦ DÂY" {{ old('chung_loai') == 'MỦ DÂY' ? 'selected' : '' }}>MỦ DÂY</option>
                                    <option value="THU MUA MD" {{ old('chung_loai') == 'THU MUA MD' ? 'selected' : '' }}>THU MUA MD</option>
                                    <option value="MD" {{ old('chung_loai') == 'MD' ? 'selected' : '' }}>MD</option>
                                    <option value="Rubber cup lump" {{ old('chung_loai') == 'Rubber cup lump' ? 'selected' : '' }}>Rubber cup lump</option>
                                    <option value="Rubber tree lace" {{ old('chung_loai') == 'Rubber tree lace' ? 'selected' : '' }}>Rubber tree lace</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="ten_lo" class="form-label fw-bold">Tên Lô</label>
                                <input type="text" class="form-control" id="ten_lo" name="ten_lo" value="{{ old('ten_lo') }}" placeholder="Nhập tên lô...">
                            </div>

                            <!-- Phương tiện & Tài xế -->
                            <div class="col-12 mt-4">
                                <h6 class="border-bottom pb-2 mb-3 text-success"><i class="fas fa-truck me-2"></i>Thông Tin Vận Chuyển</h6>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="bien_so_xe" class="form-label fw-bold">Biển Số Xe</label>
                                <input type="text" class="form-control" id="bien_so_xe" name="bien_so_xe" value="{{ old('bien_so_xe') }}" placeholder="VD: 70C-123.45">
                            </div>
                            
                            <div class="col-md-6">
                                <label for="tai_xe" class="form-label fw-bold">Tài Xế</label>
                                <input type="text" class="form-control" id="tai_xe" name="tai_xe" value="{{ old('tai_xe') }}" placeholder="Tên tài xế...">
                            </div>

                            <!-- Khối lượng & Cân -->
                            <div class="col-12 mt-4">
                                <h6 class="border-bottom pb-2 mb-3 text-success"><i class="fas fa-balance-scale me-2"></i>Thông Tin Cân Đo</h6>
                            </div>

                            <div class="col-md-3">
                                <label for="khoi_luong_mu" class="form-label fw-bold">Khối Lượng Mủ (Kg) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" class="form-control" id="khoi_luong_mu" name="khoi_luong_mu" required value="{{ old('khoi_luong_mu') }}" placeholder="0.00">
                            </div>

                            <div class="col-md-3">
                                <label for="so_can_tong" class="form-label fw-bold">Số Cân Tổng (Kg)</label>
                                <input type="number" step="0.01" class="form-control" id="so_can_tong" name="so_can_tong" value="{{ old('so_can_tong') }}" placeholder="0.00">
                            </div>

                            <div class="col-md-3">
                                <label for="so_can_bi" class="form-label fw-bold">Số Cân Bì (Kg)</label>
                                <input type="number" step="0.01" class="form-control" id="so_can_bi" name="so_can_bi" value="{{ old('so_can_bi') }}" placeholder="0.00">
                            </div>

                            <div class="col-md-3">
                                <label for="so_can_phieu" class="form-label fw-bold">Số Cân Phiếu (Kg)</label>
                                <input type="number" step="0.01" class="form-control" id="so_can_phieu" name="so_can_phieu" value="{{ old('so_can_phieu') }}" placeholder="0.00">
                            </div>

                            <!-- Thời gian -->
                            <div class="col-12 mt-4">
                                <h6 class="border-bottom pb-2 mb-3 text-success"><i class="fas fa-clock me-2"></i>Thông Tin Thời Gian</h6>
                            </div>

                            <div class="col-md-4">
                                <label for="thoi_gian" class="form-label fw-bold">Thời Gian</label>
                                <input type="datetime-local" class="form-control" id="thoi_gian" name="thoi_gian" value="{{ old('thoi_gian', now()->format('Y-m-d\TH:i')) }}">
                            </div>

                            <div class="col-md-4">
                                <label for="gio_can_tong" class="form-label fw-bold">Giờ Cân Tổng</label>
                                <input type="datetime-local" class="form-control" id="gio_can_tong" name="gio_can_tong" value="{{ old('gio_can_tong') }}">
                            </div>

                            <div class="col-md-4">
                                <label for="gio_can_bi" class="form-label fw-bold">Giờ Cân Bì</label>
                                <input type="datetime-local" class="form-control" id="gio_can_bi" name="gio_can_bi" value="{{ old('gio_can_bi') }}">
                            </div>

                            <!-- Lát cạo & Kho -->
                            <div class="col-12 mt-4">
                                <h6 class="border-bottom pb-2 mb-3 text-success"><i class="fas fa-info-circle me-2"></i>Thông Tin Khác</h6>
                            </div>

                            <div class="col-md-6">
                                <label for="lat_cao" class="form-label fw-bold">Lát Cạo</label>
                                <input type="text" class="form-control" id="lat_cao" name="lat_cao" value="{{ old('lat_cao') }}" placeholder="Lát cạo...">
                                <div class="form-text">Phân cách các zone bằng dấu chấm phẩy (;).</div>
                            </div>

                            <div class="col-md-6">
                                <label for="kho" class="form-label fw-bold">Kho</label>
                                <input type="text" class="form-control" id="kho" name="kho" value="{{ old('kho') }}" placeholder="Tên kho nhận...">
                            </div>

                            <div class="col-12">
                                <label for="note" class="form-label fw-bold">Ghi Chú</label>
                                <textarea class="form-control" id="note" name="note" rows="3" placeholder="Nhập ghi chú hoặc lý do xuất/nhập...">{{ old('note') }}</textarea>
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-top d-flex justify-content-end">
                            <button type="reset" class="btn btn-outline-secondary me-2"><i class="fas fa-undo me-1"></i>Nhập Lại</button>
                            <button type="submit" class="btn btn-success px-4"><i class="fas fa-paper-plane me-1"></i>Gửi Dữ Liệu</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .form-label {
        color: #2d3748;
    }
    .form-control:focus, .form-select:focus {
        border-color: #34A853;
        box-shadow: 0 0 0 0.2rem rgba(52, 168, 83, 0.25);
    }
    .card-header {
        border-radius: 0.375rem 0.375rem 0 0 !important;
    }
</style>

@endsection
