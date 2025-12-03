@extends('layouts.myapp')
@section('content')

<div class="card my-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-3">Ra lò – Ép kiện — Thùng: {{ $drum->name }} (#{{ $drum->id }})</h5>
    </div>
    @if(session('status')) <div class="alert alert-success">{{ session('status') }}</div> @endif
    <div class="card-body">
        <form method="POST" action="{{ route('drums.ralo.update', $drum) }}" class="row g-3">
            @csrf @method('PATCH')
            <div class="col-md-3">
                <label class="form-label">Nhiệt độ ép (press_temperature)</label>
                <input type="number" step="0.1" name="press_temperature" class="form-control"
                    value="{{ old('press_temperature', $bale->press_temperature ?? '') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Số bành (number_of_bales)</label>
                <input type="number" name="number_of_bales" class="form-control"
                    value="{{ old('number_of_bales', $bale->number_of_bales ?? '') }}">
            </div>
            {{-- <div class="col-md-3">
                <label class="form-label">Mã lô (batch_number)</label>
                <input type="text" name="batch_number" class="form-control"
                    value="{{ old('batch_number', $bale->batch_number ?? '') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Lô hàng (batch_code)</label>
                <input type="text" name="batch_code" class="form-control"
                    value="{{ old('batch_code', $bale->batch_code ?? '') }}">
            </div> --}}
            <div class="col-md-3">
                <label class="form-label">Khối lượng (weight)</label>
                <input type="number" step="0.01" name="weight" class="form-control"
                    value="{{ old('weight', $bale->weight ?? '') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Cắt kiểm tra (cut_check)</label>
                <input type="text" name="cut_check" class="form-control"
                    value="{{ old('cut_check', $bale->cut_check ?? '') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Đánh giá (evaluation)</label>
                <input type="text" name="evaluation" class="form-control"
                    value="{{ old('evaluation', $bale->evaluation ?? '') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Hạng kỳ vọng (expected_grade)</label>
                <input type="text" name="expected_grade" class="form-control"
                    value="{{ old('expected_grade', $bale->expected_grade ?? '') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Số mẫu cắt (sample_cut_number)</label>
                <input type="number" name="sample_cut_number" class="form-control"
                    value="{{ old('sample_cut_number', $bale->sample_cut_number ?? '') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Loại bao (packaging_type)</label>
                <input type="text" name="packaging_type" class="form-control"
                    value="{{ old('packaging_type', $bale->packaging_type ?? '') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Nơi lưu (storage_location)</label>
                <input type="text" name="storage_location" class="form-control"
                    value="{{ old('storage_location', $bale->storage_location ?? '') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Ngày ép kiện</label>
                <input type="date" name="date" class="form-control"
                    value="{{ old('date', optional(optional($bale)->date ? \Carbon\Carbon::parse($bale->date) : null)?->format('Y-m-d')) }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Giờ ép kiện</label>
                <input type="time" name="time" class="form-control" value="{{ old('time', $bale->time ?? '') }}">
            </div>
            <div class="mt-4 d-flex gap-2">
                <button class="btn btn-primary" name="action" value="save">Lưu</button>
                {{-- <button class="btn btn-success" name="action" value="save_mark"
                    onclick="return confirm('Đánh dấu thùng này đã ép kiện?')">
                    Lưu & Đánh dấu đã ép kiện
                </button>
                <a class="btn btn-outline-secondary" href="{{ route('processing.index') }}">Quay lại danh sách</a> --}}
            </div>
        </form>
    </div>
</div>
@endsection