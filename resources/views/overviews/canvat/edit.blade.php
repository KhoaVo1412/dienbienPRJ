@extends('layouts.myapp')
@section('content')

<div class="card my-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-3">Cán vắt (Rolling) — #{{ $rolling->id }}</h5>
    </div>
    @if(session('status')) <div class="alert alert-success">{{ session('status') }}</div> @endif
    <div class="card-body">
        <form method="POST" action="{{ route('rollings.update', $rolling) }}" class="row g-3">
            @csrf @method('PATCH')
            {{-- Ngày cán vắt (chính) --}}
            <div class="col-md-3">
                <label class="form-label">Ngày cán vắt</label>
                <input type="date" name="date_curing" class="form-control"
                    value="{{ old('date_curing', $rolling->date_curing?->format('Y-m-d')) }}">
            </div>

            {{-- Tùy cần dùng thêm ngày/giờ chung --}}
            <div class="col-md-3">
                <label class="form-label">Ngày gia công (nếu có)</label>
                <input type="date" name="date" class="form-control"
                    value="{{ old('date', $rolling->date?->format('Y-m-d')) }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Giờ</label>
                <input type="time" name="time" class="form-control" value="{{ old('time', $rolling->time) }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Thời gian cán (timeRoll)</label>
                <input type="number" name="timeRoll" class="form-control"
                    value="{{ old('timeRoll', $rolling->timeRoll) }}">
            </div>

            <div class="col-md-4">
                <label class="form-label">Trọng lượng cán (weight_to_roll)</label>
                <input type="number" step="0.01" name="weight_to_roll" class="form-control"
                    value="{{ old('weight_to_roll', $rolling->weight_to_roll) }}">
            </div>
            <div class="col-md-8">
                <label class="form-label">Tạp chất loại bỏ</label>
                <input type="text" name="impurity_removing" class="form-control"
                    value="{{ old('impurity_removing', $rolling->impurity_removing) }}">
            </div>

            <div class="col-md-6">
                <label class="form-label">Nhà ủ</label>
                <select name="curing_house_id" class="form-select">
                    <option value="">-- Chọn nhà ủ --</option>
                    @foreach($houses as $id => $code)
                    <option value="{{ $id }}" {{ (string)old('curing_house_id', $rolling->curing_house_id) ===
                        (string)$id ? 'selected' : '' }}>
                        {{ $code }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Khu ủ</label>
                <select name="curing_area_id" class="form-select">
                    <option value="">-- Chọn khu ủ --</option>
                    @foreach($areas as $id => $name)
                    <option value="{{ $id }}" {{ (string)old('curing_area_id', $rolling->curing_area_id) === (string)$id
                        ? 'selected' : '' }}>
                        {{ $name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button class="btn btn-primary">Lưu</button>
                <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">Quay lại</a>
            </div>
        </form>
    </div>
</div>
@endsection