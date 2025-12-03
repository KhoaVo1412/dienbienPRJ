@extends('layouts.myapp')
@section('content')
@php
use Carbon\Carbon;
$timeVal = old('time', is_string($drum->time) ? substr($drum->time,0,5) : '');
@endphp
<div class="card my-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-3">Gia công hạt — Thùng: {{ $drum->name }} (#{{ $drum->id }})</h5>
    </div>
    @if(session('status')) <div class="alert alert-success">{{ session('status') }}</div> @endif
    <div class="card-body">
        <form method="POST" action="{{ route('drums.hat.update', $drum) }}" class="row g-3">
            @csrf @method('PATCH')
            {{-- Trạng thái & thông tin chung --}}
            <div class="col-md-3">
                <label class="form-label">Trạng thái</label>
                <select name="status" class="form-select">
                    @php $st = old('status', $drum->status); @endphp
                    <option value="0" {{ $st==0?'selected':'' }}>Chờ xử lý nhiệt</option>
                    <option value="1" {{ $st==1?'selected':'' }}>Đang xử lý nhiệt</option>
                    <option value="2" {{ $st==2?'selected':'' }}>Giao ca</option>
                    <option value="3" {{ $st==3?'selected':'' }}>Đổi ca</option>
                    <option value="5" {{ $st==5?'selected':'' }}>Đã đóng lô</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Mã code</label>
                <input type="text" name="code" class="form-control" value="{{ old('code', $drum->code) }}" readonly>
            </div>

            <div class="col-md-3">
                <label class="form-label">Tên thùng</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $drum->name) }}">
            </div>

            <div class="col-md-3">
                <label class="form-label">Dây chuyền</label>
                <input type="number" name="link" class="form-control" value="{{ old('link', $drum->link) }}"
                    placeholder="3/6">
            </div>

            <div class="col-md-3">
                <label class="form-label">Giám sát</label>
                <input type="text" name="supervisor" class="form-control"
                    value="{{ old('supervisor', $drum->supervisor) }}">
            </div>

            <div class="col-md-3">
                <label class="form-label">Còn lại (bành)</label>
                <input type="number" name="remaining_bales" class="form-control"
                    value="{{ old('remaining_bales', $drum->remaining_bales) }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Last index</label>
                <input type="number" name="last_index" class="form-control"
                    value="{{ old('last_index', $drum->last_index) }}">
            </div>

            {{-- HẠT --}}
            <div class="col-md-3">
                <label class="form-label">Ngày gia công</label>
                <input type="date" name="date" class="form-control" value="{{ old('date',$drum->date) }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Giờ gia công</label>
                <input type="time" name="time" class="form-control" value="{{ $timeVal }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Bè dày tờ mủ</label>
                <input type="text" name="thickness" class="form-control"
                    value="{{ old('thickness', $drum->thickness) }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Trạng thái côm</label>
                <input type="text" name="trang_thai_com" class="form-control"
                    value="{{ old('trang_thai_com', $drum->trang_thai_com) }}">
            </div>
            <div class="col-md-12">
                <label class="form-label">Tạp chất loại bỏ</label>
                <input type="text" name="impurity_removing" class="form-control"
                    value="{{ old('impurity_removing', $drum->impurity_removing) }}">
            </div>
            {{-- Thông tin khác thường lưu text --}}
            <div class="col-md-6">
                <label class="form-label">Đánh giá</label>
                <input type="text" name="validation" class="form-control"
                    value="{{ old('validation', $drum->validation) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Vệ sinh thùng</label>
                <textarea name="state" class="form-control" rows="1">{{ old('state', $drum->state) }}</textarea>
            </div>
            {{-- (tuỳ dùng) khóa ngoại/pivot --}}
            <div class="col-md-3">
                <label class="form-label">Baled</label>
                <input type="number" name="baled" class="form-control" value="{{ old('baled', $drum->baled) }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Bale ID</label>
                <input type="number" name="bale_id" class="form-control" value="{{ old('bale_id', $drum->bale_id) }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Batch ID</label>
                <input type="number" name="batch_id" class="form-control"
                    value="{{ old('batch_id', $drum->batch_id) }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Rolling code</label>
                <input type="number" name="rolling_code" class="form-control"
                    value="{{ old('rolling_code', $drum->rolling_code) }}">
            </div>

            <div class="mt-4 d-flex gap-2">
                <button class="btn btn-primary">Lưu</button>
                {{-- <a class="btn btn-outline-secondary" href="{{ route('showProcessingInfo1') }}">Quay lại danh
                    sách</a> --}}
            </div>
        </form>
    </div>
</div>
@endsection