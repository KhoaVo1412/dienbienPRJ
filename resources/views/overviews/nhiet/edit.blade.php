@extends('layouts.myapp')
@section('content')
@php
use Carbon\Carbon;
$heatedStartVal = old('heated_date', optional(Carbon::parse($drum->heated_date))->format('Y-m-d\TH:i'));
$heatedEndVal = old('heated_end', optional(Carbon::parse($drum->heated_end ))->format('Y-m-d\TH:i'));
@endphp
<div class="card my-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-3">Gia công nhiệt — Thùng: {{ $drum->name }} (#{{ $drum->id }})</h5>
    </div>
    @if(session('status')) <div class="alert alert-success">{{ session('status') }}</div> @endif
    @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif

    <div class="card-body">
        <div class="alert alert-info d-flex justify-content-between align-items-center">
            <div>
                Bước 1: Nhập thông tin <strong>nhiệt độ</strong>.
            </div>
        </div>
        <form method="POST" action="{{ route('drums.nhiet.save', $drum) }}" class="row g-3 mb-4">
            @csrf @method('PATCH')

            <div class="col-md-4">
                <label class="form-label">Bắt đầu sấy</label>
                <input type="datetime-local" name="heated_date" class="form-control" value="{{ $heatedStartVal }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Thời gian ra lò</label>
                <input type="datetime-local" name="heated_end" class="form-control" value="{{ $heatedEndVal }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Thời gian sấy (phút)</label>
                <input type="number" name="time_to_dry" min="0" step="0.1" class="form-control"
                    value="{{ $drum->time_to_dry }}" readonly>
            </div>
            <div class="col-md-4">
                <label class="form-label">Nhiệt độ T1</label>
                <input type="number" min="1" step="0.1" name="temp" class="form-control"
                    value="{{ old('temp', $drum->temp) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Nhiệt độ T2</label>
                <input type="number" min="1" step="0.1" name="temp2" class="form-control"
                    value="{{ old('temp2', $drum->temp2) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Lò</label>
                <input type="number" min="1" max="3" name="oven" class="form-control"
                    value="{{ old('oven', $drum->oven) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Dây chuyền</label>
                <select name="link" class="form-select">
                    @php $l = old('link', $drum->link); @endphp
                    <option value="3" {{ $l==3?'selected':'' }}>3T</option>
                    <option value="6" {{ $l==6?'selected':'' }}>6T</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Giám sát (sấy)</label>
                <input type="text" name="heating_supervisor" class="form-control"
                    value="{{ old('heating_supervisor', $drum->heating_supervisor) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Giám sát (chung)</label>
                <input type="text" name="supervisor" class="form-control"
                    value="{{ old('supervisor', $drum->supervisor) }}">
            </div>

            <div class="col-md-4">
                <label class="form-label">Đánh giá</label>
                <input type="text" name="validation" class="form-control"
                    value="{{ old('validation', $drum->validation) }}">
            </div>
            <div class="col-md-4">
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
            <div class="col-12">
                <label class="form-label">Vệ sinh thùng</label>
                <textarea name="state" class="form-control" rows="2">{{ old('state', $drum->state) }}</textarea>
            </div>
            <div class="mt-3 d-flex gap-2">
                <button class="btn btn-primary">Cập Nhật</button>
                {{-- <a class="btn btn-outline-secondary" href="{{ route('showProcessingInfo1') }}">Quay lại danh
                    sách</a> --}}
            </div>
        </form>
        {{-- Bước 2: Hoàn tất (status=5) --}}
        <form method="POST" action="{{ route('drums.nhiet.finalize', $drum) }}">
            @csrf
            <div class="alert alert-info d-flex justify-content-between align-items-center">
                <div>
                    Bước 2: Đánh dấu <strong>Hoàn tất xử lý nhiệt</strong> (set <code>Đã đóng lô</code>).
                    @if(empty($drum->heated_end))
                    Nếu <code>heated_end</code> đang trống sẽ tự gán <em>hiện tại</em>.
                    @endif
                </div>
                <button class="btn btn-success" onclick="return confirm('Xác nhận hoàn tất xử lý nhiệt?')">Hoàn
                    tất</button>
            </div>
        </form>
    </div>
</div>
@endsection