@extends('layouts.myapp')

@section('content')
<style>
    body {
        background-color: #f9f9f9;
        margin: 0;
        padding: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    .container {
        background-color: #d9d9d9;
        padding: 30px 30px;
        border-radius: 10px;
        width: 100%;
        max-width: 70%;
    }

    h1 {
        font-size: 24px;
        text-align: center;
        color: #333333;
        margin-bottom: 20px;
    }

    label {
        font-size: 14px;
        color: #555555;
        margin-bottom: 5px;
        display: block;
    }

    input[type="date"],
    select {
        width: 100%;
        padding: 10px;
        margin-bottom: 15px;
        border: 1px solid #cccccc;
        border-radius: 5px;
        font-size: 14px;
    }

    button {
        width: 100%;
        padding: 12px;
        font-size: 16px;
        color: #ffffff;
        background-color: #4caf50;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    button:hover {
        background-color: #45a049;
    }

    .form-group {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 20px;
        margin-bottom: 15px;
    }

    .form-group>div {
        flex: 1;
    }

    .error-message {
        color: red;
        font-size: 14px;
        margin-top: 10px;
        text-align: center;
    }
</style>

<div class="container">
    <h1>Xuất danh sách lô hàng</h1>
    <form action="{{ route('batchesEp.export') }}" method="POST">
        @csrf

        <div class="form-group">
            <div>
                <label for="start_date">Nhập ngày:</label>
                <input class="form-control" type="text" name="start_date" id="start_date" placeholder="YYYY-MM-DD"
                    required>
            </div>
            <div>
                <label for="link">Dây chuyền:</label>
                <select name="link" id="link">
                    <option value="3">3T</option>
                    <option value="6">6T</option>
                </select>
            </div>
        </div>
        <small>Nhập: YYYY-MM-DD, ngày: DD, tháng: YYYY-MM, năm: YYYY</small>

        <button type="submit">Xuất Excel</button>
    </form>

    @if(session('error'))
    <p class="error-message">{{ session('error') }}</p>
    @endif
</div>

@endsection