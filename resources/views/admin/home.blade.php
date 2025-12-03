@extends('layouts.myapp')



@section('content')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>

<div class="row">
    <canvas id="myChart" width="400" height="200" class="mb-5"></canvas>

    <div class="row" style="width: 100%; display: flex;">
        <div class="col-6-sm" style="width: 50%">
            <h3>Khối lượng mủ dây theo nông trường</h3>
            <form id="filterForm" method="GET" action="/">
                <div class="col-6-sm">
                    <label for="month">Tháng:</label>
                    <select name="month" id="month" style="width: 140px;">
                        <option value="">Tất cả</option>
                        @for ($i = 1; $i <= 12; $i++) <option value="{{ $i }}" {{ $i==$month ? 'selected' : '' }}>{{ $i
                            }}</option>
                            @endfor
                    </select>
                </div>
                <div class="col-6-sm">
                    <label for="year">Năm:</label>
                    <select name="year" id="year" style="width: 140px;">
                        <option value="">Tất cả</option>
                        @for ($i = 2024; $i <= now()->year; $i++)
                            <option value="{{ $i }}" {{ $i==$year ? 'selected' : '' }}>
                                {{ $i }}
                            </option>
                            @endfor
                    </select>
                </div>
                <button type="submit">Lọc</button>
            </form>
            <canvas id="farmDryWeightChart" width="400" height="400"></canvas>
            <script>
                window.farmDryWeightChart = null;
                document.addEventListener('DOMContentLoaded', function() {
                    const farmNameMdc = @json($farmNameMdc);
                    const dryWeights = @json($dryWeights);
                    const dryWeightMdc = @json($dryWeightMdc);

                    function updateChart(farmNameMdc, dryWeights, dryWeightMdc) {
                        const ctx = document.getElementById('farmDryWeightChart').getContext('2d');

                        if (window.farmDryWeightChart instanceof Chart) {
                            window.farmDryWeightChart.destroy();
                        }
                        window.farmDryWeightChart = new Chart(ctx, {
                            type: 'line',
                            data: {
                                labels: farmNameMdc,
                                datasets: [{
                                        label: 'Mủ đóng chén',
                                        data: dryWeightMdc,
                                        backgroundColor: 'rgba(174, 68, 90, 0.8)',
                                        borderColor: 'rgba(174, 68, 90, 0.8)',
                                        borderWidth: 2,
                                        pointBackgroundColor: 'rgba(174, 68, 90, 1)',
                                        pointBorderColor: 'rgba(174, 68, 90, 1)',
                                        pointRadius: 4,
                                    },
                                    {
                                        label: 'Mủ dây',
                                        data: dryWeights,
                                        backgroundColor: 'rgba(0, 49, 97, 0.8)',
                                        borderColor: 'rgba(0, 49, 97, 0.8)',
                                        borderWidth: 2,
                                        pointBackgroundColor: 'rgba(0, 49, 97, 1)',
                                        pointBorderColor: 'rgba(0, 49, 97, 1)',
                                        pointRadius: 4,
                                    }
                                ]
                            },
                            options: {
                                responsive: true,
                                plugins: {
                                    legend: {
                                        position: 'bottom',
                                    }
                                }
                            }
                        });

                    }
                    updateChart(farmNameMdc, dryWeights, dryWeightMdc);
                    document.getElementById('filterForm').addEventListener('submit', function(e) {
                        e.preventDefault();
                        const month = document.getElementById('month').value;
                        const year = document.getElementById('year').value;
                        const url = new URL(this.action);
                        url.searchParams.set('month', month);
                        url.searchParams.set('year', year);

                        fetch(url, {
                                method: 'GET',
                                headers: {
                                    'X-Requested-With': 'XMLHttpRequest',
                                },
                            })
                            .then(response => {
                                if (!response.ok) throw new Error('Network response was not ok');
                                return response.json();
                            })
                            .then(data => {
                                console.log(data);
                                updateChart(data.farmNameMdc, data.dryWeights, data.dryWeightMdc);
                            })
                            .catch(error => {
                                console.error('Lỗi:', error);
                            });
                    });
                });
            </script>
        </div>
        <div class="col-6-sm" style="width: 50%">
            <h3>Khối lượng mủ theo công ty</h3>
            <form id="filterFormCpn" method="GET" action="/">
                <div class="col-6-sm">
                    <label for="monthCpn">Tháng:</label>
                    <select name="monthCpn" id="monthCpn" style="width: 140px;">
                        <option value="">Tất cả</option>
                        @for ($i = 1; $i <= 12; $i++) <option value="{{ $i }}" {{ $i==$monthCpn ? 'selected' : '' }}>
                            {{ $i }}
                            </option>
                            @endfor
                    </select>
                </div>
                <div class="col-6-sm">
                    <label for="yearCpn">Năm:</label>
                    <select name="yearCpn" id="yearCpn" style="width: 140px;">
                        <option value="">Tất cả</option>
                        @for ($i = 2024; $i <= now()->year; $i++)
                            <option value="{{ $i }}" {{ $i==$yearCpn ? 'selected' : '' }}>
                                {{ $i }}
                            </option>
                            @endfor
                    </select>
                </div>
                <button type="submit">Lọc</button>
            </form>
            <canvas id="farmDryWeightChartCpn" width="400" height="400"></canvas>
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const farmNamesCpn = @json($farmNamesCpn);
                    const dryWeightsCpn = @json($dryWeightsCpn);

                    function updateChartCpn(farmNamesCpn, dryWeightsCpn) {
                        const ctx = document.getElementById('farmDryWeightChartCpn').getContext('2d');

                        if (window.farmDryWeightChartCpn instanceof Chart) {
                            window.farmDryWeightChartCpn.destroy();
                        }

                        window.farmDryWeightChartCpn = new Chart(ctx, {
                            type: 'doughnut',
                            data: {
                                labels: farmNamesCpn,
                                datasets: [{
                                    label: 'Tổng khối lượng mủ công ty',
                                    data: dryWeightsCpn,
                                    backgroundColor: [
                                        'rgba(255, 205, 86, 0.8)',
                                        'rgba(54, 162, 235, 0.8)',
                                        'rgba(255, 99, 132, 0.8)',
                                        'rgba(255, 182, 193, 0.8)',
                                    ],
                                    borderColor: [
                                        'rgba(0,0,0)',
                                        'rgba(0,0,0)',
                                        'rgba(0,0,0)',
                                        'rgba(0,0,0)',
                                    ],
                                    borderWidth: 1
                                }]
                            },
                            options: {
                                responsive: true,
                                plugins: {
                                    legend: {
                                        position: 'bottom',
                                    },
                                },
                            },
                        });
                    }

                    updateChartCpn(farmNamesCpn, dryWeightsCpn);

                    document.getElementById('filterFormCpn').addEventListener('submit', function(e) {
                        e.preventDefault();

                        const month = document.getElementById('monthCpn').value;
                        const year = document.getElementById('yearCpn').value;

                        const url = new URL(this.action);
                        url.searchParams.set('monthCpn', month);
                        url.searchParams.set('yearCpn', year);

                        fetch(url, {
                                method: 'GET',
                                headers: {
                                    'X-Requested-With': 'XMLHttpRequest',
                                },
                            })
                            .then(response => {
                                if (!response.ok) throw new Error('Network response was not ok');
                                return response.json();
                            })
                            .then(data => {
                                console.log(data);
                                updateChartCpn(data.farmNamesCpn, data.dryWeightsCpn);
                            })
                            .catch(error => {
                                console.error('Lỗi:', error);
                            });
                    });
                });
            </script>
        </div>
    </div>
    <div class="row" style="width: 100%; display: flex; padding-top: 25px;">
        <h3>Thống kê lô hàng trong tháng</h3>
        <form id="filterFormCpn">
            <div>
                <label for="company">Công ty:</label>
                <select name="company" id="company">
                    <option value="">Tất cả</option>
                    <option value="1">BHCK</option>
                    <option value="2">CRCK2</option>
                    <option value="8">TNSR</option>
                </select>
            </div>
            <div>
                <label for="monthB">Tháng:</label>
                <select name="monthB" id="monthB">
                    @for ($i = 1; $i <= 12; $i++)
                        <option value="{{ $i }}" @if ($i==now()->month) selected @endif>
                        {{ $i }}
                        </option>
                        @endfor
                </select>
            </div>
            <button type="button" id="filterButton">Lọc</button>
        </form>
        <div id="loader" style="display: none;">Đang tải...</div>
        <table id="datatable123" class="ui celled table hover" style="width:100%">
            <thead>
                <tr>
                    <th>Công Ty</th>
                    <th>Nguồn nguyên liệu</th>
                    <th>Tháng</th>
                    <th>Số lô hàng</th>
                    <th>Tổng khối lượng (kg)</th>
                    <th>Khối lượng nguyên liệu (kg)</th>
                </tr>
            </thead>
            <tbody id="tableBody">
                <!-- Dữ liệu sẽ được tải qua AJAX -->
            </tbody>
        </table>

        <style>
            #datatable123 td,
            #datatable123 th {
                text-align: center;
            }
        </style>
    </div>

    <script>
        $(document).ready(function() {
            let table = $('#datatable123').DataTable({
                "paging": true,
                "pageLength": 10,
                "lengthMenu": [5, 10, 25, 50, 100],
                "searching": true,
                "ordering": true,
                "info": true,
                "destroy": true
            });

            $('#filterButton').on('click', function() {
                let loader = $('#loader');
                loader.show();

                let company = $('#company').val();
                let monthB = $('#monthB').val();

                // Log the filter data for debugging
                console.log('Dữ liệu lọc:', {
                    company,
                    monthB
                });

                // Validate inputs
                if (!company && !monthB) {
                    alert('Vui lòng chọn ít nhất một tiêu chí lọc.');
                    loader.hide();
                    return;
                }

                $.ajax({
                    url: '/filter-batches',
                    method: 'GET',
                    data: {
                        company: company || '', // Ensure empty values are sent properly
                        monthB: monthB || ''
                    },
                    success: function(response) {
                        table.clear(); // Clear the table before populating new data
                        console.log('Dữ liệu trả về từ server:', response);

                        if (response.data && response.data.length > 0) {
                            response.data.forEach(function(batch) {
                                table.row.add([
                                    batch.company_name || 'Không xác định', // Handle null/undefined
                                    batch.from_farm || 'Không xác định', // Handle null/undefined
                                    batch.monthB || 'Không xác định', // Handle null/undefined
                                    batch.total_balecount || 0, // Handle null/undefined
                                    (batch.total_balecount * 144 * 35).toLocaleString('vi-VN', {
                                        minimumFractionDigits: 0,
                                        maximumFractionDigits: 0
                                    }),
                                    batch.total_raw_weight ?
                                    batch.total_raw_weight.toLocaleString('vi-VN', {
                                        minimumFractionDigits: 2,
                                        maximumFractionDigits: 2
                                    }) :
                                    '0.00' // Handle null/undefined
                                ]);
                            });
                            table.draw(); // Redraw the table with the new data
                        } else {
                            // If no data is returned, show a message
                            table.row.add(['Không có dữ liệu', '', '', '', '', '']).draw();
                        }
                        loader.hide(); // Hide loader once done
                    },
                    error: function(xhr, status, error) {
                        console.error('Lỗi AJAX:', error);
                        alert('Có lỗi xảy ra: ' + xhr.responseText || error);
                        loader.hide();
                    }
                });
            });

        });
    </script>
    {{-- <div class="col-lg-6">
        <canvas id="myPieChart" width="200" height="200"></canvas>
    </div>
    <div class="col-lg-6">
        <div class="row">
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-body text-center bg-light text-dark shadow-lg">
                        <span class="fw-semibold d-block mb-3 fs-5"> Nguyên liệu BHCK </span>
                        <h1 class="card-title mb-2 text-dark">{{$total_bhck /1000}} tấn</h1>
</div>
</div>
</div>

<div class="col-lg-6">
    <div class="card">
        <div class="card-body text-center bg-dark text-white shadow-lg">
            <span class="fw-semibold d-block mb-3 fs-5">Nguyên liệu CRCK2</span>
            <h1 class="card-title mb-2 text-white">{{$total_crck2 /1000}} tấn</h1>
        </div>
    </div>
</div>

<div class="col-lg-6">
    <div class="card">
        <div class="card-body text-center bg-dark text-white shadow-lg">
            <span class="fw-semibold d-block mb-3 fs-5">Số lô tháng
                {{\Carbon\Carbon::createFromFormat('d/m/Y', $date)->format('n')}} </span>
            <h1 class="card-title mb-2 text-white">{{$totalBatches}}</h1>
        </div>
    </div>
</div>

<div class="col-lg-6">
    <div class="card">
        <div class="card-body text-center bg-light text-dark shadow-lg">
            <span class="fw-semibold d-block mb-3 fs-5">Lệnh xuất hàng</span>
            <h1 class="card-title mb-2 text-dark">{{$orders}}</h1>
        </div>
    </div>
</div>
</div>
</div> --}}
</div>
<script>
    function getRandomPastelColor() {
        const r = Math.floor(Math.random() * 127 + 127);
        const g = Math.floor(Math.random() * 127 + 127);
        const b = Math.floor(Math.random() * 127 + 127);
        return `rgba(${r}, ${g}, ${b})`;
    }

    document.addEventListener('DOMContentLoaded', function() {

        fetch('/get-data')
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                console.log(data);

                const ctx = document.getElementById('myChart').getContext('2d');
                // const ctx2 = document.getElementById('myPieChart').getContext('2d');

                // const backgroundColors = data.khoi_luong.map(() => getRandomPastelColor());

                // console.log(data);

                // const myChart = new Chart(ctx, {


                //     type: 'bar', 
                //     data: {
                //         labels: data.nha_u,
                //         datasets: [{
                //             label: 'Khối lượng cao su (tấn)',
                //             data: data.khoi_luong,
                //             backgroundColor: backgroundColors,
                //             borderWidth: 1
                //         }]
                //     },
                //     options: {
                //         scales: {
                //             y: {
                //                 beginAtZero: true
                //             }
                //         }
                //     }
                // });

                const myBarChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        datasets: [{
                                label: 'Mủ đông chén',
                                data: data.fresh_weight_cup,
                                backgroundColor: 'rgba(0, 106, 103, 0.8)',
                            },
                            {
                                label: 'Mủ dây',
                                data: data.fresh_weight_string,
                                backgroundColor: 'rgba(250, 188, 63, 0.8)',
                            }
                        ]
                    },
                    options: {
                        scales: {
                            y: {
                                beginAtZero: true,
                                stacked: true
                            },
                            x: {
                                stacked: true
                            }
                        },
                        plugins: {
                            legend: {
                                display: true,
                            },
                            title: {
                                display: true,
                                text: 'Nguyên liệu mủ tươi trong ngày (kg)'
                            }
                        }
                    }
                });


                // const myPieChart = new Chart(ctx2, {
                //     type: 'doughnut',
                //     data: {
                //         labels: ['Dây Chuyền 3 tấn', 'Dây Chuyền 6 tấn'], 
                //         datasets: [{
                //             label: 'Số thùng',
                //             data: data.thung,
                //             backgroundColor: [
                //                 'rgba(255, 99, 132)', 
                //                 'rgba(54, 162, 235)'
                //             ],
                //         }]
                //     },
                //     options: {
                //         responsive: true,
                //         plugins: {
                //             legend: {
                //                 position: 'bottom',
                //             },
                //             tooltip: {
                //                 callbacks: {
                //                     label: function(tooltipItem) {
                //                         return `${tooltipItem.label}: ${tooltipItem.raw}`; 
                //                     }
                //                 }
                //             },
                //             title: {
                //                 display: true,
                //                 text: 'Số thùng trong ngày' 
                //             },
                //             datalabels: {
                //                 anchor: 'center',
                //                 align: 'center',
                //                 formatter: (value) => {
                //                     return value; 
                //                 },
                //                 color: 'white',
                //                 font: {
                //                     size: 20, 
                //                     weight: 'bold' 
                //                 }
                //             },

                //         }
                //     },
                //     plugins: [ChartDataLabels]
                // });
            })
            .catch(error => {
                console.error('There was a problem with the fetch operation:', error);
            });
    });
</script>
<style>
    .card {
        margin-bottom: 24px;
    }


    form {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        background-color: #f9f9f9;
        padding: 20px;
        border: 1px solid #ddd;
        border-radius: 8px;
        margin-bottom: 20px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    form label {
        font-size: 16px;
        font-weight: bold;
        margin-bottom: 5px;
        display: block;
        color: #333;
    }

    form select,
    form input[type="text"],
    form input[type="number"] {
        width: 200px;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
        font-size: 14px;
        color: #333;
        outline: none;
        transition: border-color 0.3s ease;
    }

    form select:hover,
    form input:hover {
        border-color: #007bff;
    }

    form select:focus,
    form input:focus {
        border-color: #007bff;
        box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
    }

    form button {
        padding: 10px 20px;
        background-color: #007bff;
        color: #fff;
        font-size: 14px;
        font-weight: bold;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        transition: background-color 0.3s ease;
        margin-top: 25px;
    }

    form button:hover {
        background-color: #0056b3;
    }

    form button:focus {
        outline: none;
        box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
    }
</style>
@endsection