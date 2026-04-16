@extends('layouts.app')
@section('content')
<section>
    <div class="d-md-flex d-block align-items-center justify-content-between my-2 page-header-breadcrumb">
        <h5 class="page-title fw-semibold fs-18 mb-0">
            Thêm Đề Xuất (Theo Phân Công)
        </h5>
        <div class="ms-md-1 ms-0">
            <nav>
                <ol class="breadcrumb mb-0 padding">
                    <li class="breadcrumb-item"><a href="javascript:void(0);">Trang Chủ</a></li>
                    <li class="breadcrumb-item"><a href="{{route('workps.index')}}">Danh Sách</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Thêm Đề Xuất</li>
                </ol>
            </nav>
        </div>
    </div>
    <style>
        .select2-search__field {
            height: 26px;
        }

        .select2-container .select2-results__option {
            color: black;
        }

        .select2-container .select2-results__option[aria-disabled="true"] {
            color: #ccc;
            font-weight: normal;
        }
    </style>
    @if(session('error'))
    <div class="alert alert-danger">
        <ul>
            <li>{{ session('error') }}</li>
        </ul>
    </div>
    @endif
    <div class="row">
        <div class="col-xl-12">
            <form id="form-workers" action="{{route('workps.save')}}" method="POST" enctype="multipart/form-data">
                {{ csrf_field() }}
                <div class="card custom-card">
                    <div class="card-body">
                        <div id="batch-container">
                            <div class="row gy-2">
                                <div class="container pt-3">
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label class="form-label">Mã Công Việc</label>
                                            <input type="hidden" name="taskID" value="{{ $gentask->id }}">
                                            <input type="text" value="{{ $gentask->code }} - {{ $gentask->workName }}" class="form-control read-only-locked" readonly>
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label">Tên Phiếu</label>
                                            <input type="text" class="form-input" name="proposaName"
                                                placeholder="Tên phiếu" value="{{old('proposaName')}}" required>
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label class="form-label">Ngày Gửi</label>
                                            <input type="date" class="form-input" id="sendDate" name="proposalDate"
                                                value="{{old('proposalDate', date('Y-m-d'))}}" required>
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label">Ngày Nhận</label>
                                            <input type="date" class="form-input" id="receiveDate" name="approvalDate"
                                                value="{{old('approvalDate', date('Y-m-d'))}}" required>
                                        </div>
                                    </div>
                                </div>
                                <!-- Content Section -->
                                <div class="content-section">
                                    <div class="material-section">
                                        <div class="section-header">
                                            <div class="section-title form-label"
                                                style="margin-bottom: 0; padding-bottom: 0; border-bottom: none;">Đề
                                                Xuất Vật Tư</div>
                                            <button type="button" class="btn-add-row" onclick="addMaterialRow()"
                                                title="Thêm dòng mới">
                                                <i class="fas fa-plus"></i>
                                            </button>
                                        </div>

                                        <div class="material-table-container">
                                            <table class="material-table" id="materialTable">
                                                <thead>
                                                    <tr>
                                                        <th style="width: 15%;">Kho</th>
                                                        <th style="width: 15%;">Tên vật tư</th>
                                                        <th style="width: 10%;">Số lượng</th>
                                                        <th style="width: 15%;">Đơn vị</th>
                                                        <th style="width: 20%;">Người đề xuất</th>
                                                        <th style="width: 15%;">Ghi chú</th>
                                                        <th style="width: 5%;"></th>
                                                    </tr>
                                                </thead>
                                                <tbody id="materialTableBody">
                                                    <!-- Editable rows -->
                                                    <tr>
                                                        <td class="editable-cell">
                                                            <select name="items[0][warehouseID]"
                                                                class="editable-select">
                                                                <option value="">Chọn kho</option>
                                                                @foreach($warehouses as $w)
                                                                <option value="{{ $w->id }}">{{ $w->name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </td>
                                                        <td class="editable-cell">
                                                            <select name="items[0][productID]" class="editable-select" disabled>
                                                                <option value="">Chọn kho trước</option>
                                                            </select>
                                                        </td>
                                                        <td class="editable-cell">
                                                            <input type="text" name="items[0][quantity]"
                                                                class="editable-input" placeholder="Số lượng">
                                                        </td>
                                                        <td class="editable-cell">
                                                            <select name="items[0][unit]" class="editable-select" disabled>
                                                                <option value="">Chọn vật tư trước</option>
                                                            </select>
                                                        </td>
                                                        <td class="editable-cell">
                                                            <input type="hidden" name="items[0][created_by]"
                                                                value="{{ auth()->id() }}">

                                                            <input type="text" name="items[0][proposer_name]"
                                                                class="editable-input"
                                                                value="{{ auth()->user()->name }}" readonly>
                                                        </td>
                                                        <td class="editable-cell">
                                                            <input type="text" name="items[0][note]"
                                                                class="editable-input" placeholder="Ghi chú">
                                                        </td>
                                                        <td style="text-align: center;">
                                                            <button type="button" class="btn-remove-row"
                                                                onclick="removeMaterialRow(this)" style="display: none;">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <div class="empty-table" id="emptyState" style="display: none;">
                                                <i class="fas fa-inbox" style="margin-right: 8px;"></i>
                                                Chưa có vật tư nào được đề xuất
                                            </div>
                                        </div>
                                    </div>

                                    <div class="action-buttons">
                                        <button class="btnnn btn-approve" type="submit">
                                            <i class="fas fa-check"></i>
                                            Tạo Đề Xuất
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>

<script>
    (function(){
        const API_STOCK = (wh) => `/api/stock-items?warehouseID=${encodeURIComponent(wh||'')}`;
        const stockCache = new Map();

        async function fetchStocksByWarehouse(warehouseID){
            const key = String(warehouseID || '');
            if (stockCache.has(key)) return stockCache.get(key);
            if (!warehouseID) return [];
            try{
                const res = await fetch(API_STOCK(warehouseID));
                const data = await res.json();
                const list = Array.isArray(data) ? data : [];
                stockCache.set(key, list);
                return list;
            }catch(e){
                console.error('Load stock error:', e);
                return [];
            }
        }

        const tbody = document.getElementById('materialTableBody');
        function esc(s){ return String(s ?? '').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m])); }

        function getRowEls(row){
            return {
                whSel:   row.querySelector('select[name^="items["][name$="[warehouseID]"]'),
                prodSel: row.querySelector('select[name^="items["][name$="[productID]"]'),
                unitSel: row.querySelector('select[name^="items["][name$="[unit]"]'),
                qtyInp:  row.querySelector('input[name^="items["][name$="[quantity]"]')
            };
        }

        function fillProductsFromStock(row, stockList){
            const { prodSel } = getRowEls(row);
            if (!prodSel) return;

            if (!stockList || !stockList.length){
                prodSel.innerHTML = `<option value="">Kho chưa có tồn</option>`;
                prodSel.disabled = true;
                return;
            }

            const agg = new Map();
            stockList.forEach(s => {
                const k = String(s.productID);
                const cur = agg.get(k) || { name: s.productName || '', qty: 0 };
                cur.qty += (+s.quantity || 0);
                cur.name = cur.name || (s.productName || '');
                agg.set(k, cur);
            });

            let html = `<option value="">Chọn vật tư</option>`;
            agg.forEach((v, pid) => {
                html += `<option value="${esc(pid)}">${esc(v.name)}</option>`;
            });

            prodSel.disabled = false;
            prodSel.innerHTML = html;
        }

        function aggregateUnitsForProduct(stockList, productID){
            const agg = new Map();
            stockList
                .filter(s => String(s.productID) === String(productID))
                .forEach(s => {
                    const k = String(s.unitID);
                    const cur = agg.get(k) || { unitName: s.unitName || '', qty: 0 };
                    cur.qty += (+s.quantity || 0);
                    cur.unitName = cur.unitName || (s.unitName || '');
                    agg.set(k, cur);
                });
            return agg;
        }

        function fillUnitsFromStock(row, unitAgg){
            const { unitSel } = getRowEls(row);
            if (!unitSel) return;
            if (!unitAgg || unitAgg.size === 0){
                unitSel.innerHTML = `<option value="">Không có đơn vị tồn</option>`;
                unitSel.disabled = true;
                return;
            }
            let html = `<option value="">Chọn đơn vị</option>`;
            unitAgg.forEach((v, unitID) => {
                html += `<option value="${esc(unitID)}" data-qty="${esc(v.qty)}">${esc(v.unitName)}</option>`;
            });
            unitSel.disabled = false;
            unitSel.innerHTML = html;
        }

        async function refreshRowFromStock(row){
            const { whSel, prodSel } = getRowEls(row);
            if (!whSel?.value){
                if (prodSel){ prodSel.innerHTML = `<option value="">Chọn kho trước</option>`; prodSel.disabled = true; }
                resetUnit(row, 'Chọn vật tư trước');
                return;
            }
            const list = await fetchStocksByWarehouse(whSel.value);
            fillProductsFromStock(row, list);
            resetUnit(row, 'Chọn vật tư trước');
        }

        async function refreshUnitsForProduct(row, stockList){
            const { prodSel } = getRowEls(row);
            if (!prodSel?.value){
                resetUnit(row, 'Chọn vật tư trước');
                return;
            }
            const unitAgg = aggregateUnitsForProduct(stockList, prodSel.value);
            fillUnitsFromStock(row, unitAgg);
        }

        function resetUnit(row, placeholder){
            const { unitSel, qtyInp } = getRowEls(row);
            if (unitSel){
                unitSel.innerHTML = `<option value="">${placeholder || 'Chọn đơn vị'}</option>`;
                unitSel.disabled = true;
            }
        }

        document.addEventListener('change', function(e){
            if (e.target.matches('#materialTableBody select[name^="items["][name$="[warehouseID]"]')) {
                const row = e.target.closest('tr');
                refreshRowFromStock(row);
            }
        });

        document.addEventListener('change', async function(e){
            if (e.target.matches('#materialTableBody select[name^="items["][name$="[productID]"]')) {
                const row = e.target.closest('tr');
                const { whSel } = getRowEls(row);
                if (!whSel?.value) return;
                const list = await fetchStocksByWarehouse(whSel.value);
                await refreshUnitsForProduct(row, list);
            }
        });

        function nextRowIndex(){
            let max = -1;
            tbody.querySelectorAll('select[name^="items["][name$="[productID]"]').forEach(sel=>{
                const m = sel.name.match(/^items\[(\d+)\]\[productID\]$/);
                if (m) max = Math.max(max, parseInt(m[1], 10));
            });
            return max + 1;
        }

        window.addMaterialRow = function addMaterialRow(){
            const idx = nextRowIndex();
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td class="editable-cell">
                    <select name="items[${idx}][warehouseID]" class="editable-select">
                        <option value="">Chọn kho</option>
                        @foreach($warehouses as $w)
                        <option value="{{ $w->id }}">{{ $w->name }}</option>
                        @endforeach
                    </select>
                </td>
                <td class="editable-cell">
                    <select name="items[${idx}][productID]" class="editable-select" disabled>
                        <option value="">Chọn kho trước</option>
                    </select>
                </td>
                <td class="editable-cell">
                    <input type="text" name="items[${idx}][quantity]" class="editable-input" placeholder="Số lượng">
                </td>
                <td class="editable-cell">
                    <select name="items[${idx}][unit]" class="editable-select" disabled>
                        <option value="">Chọn vật tư trước</option>
                    </select>
                </td>
                <td class="editable-cell">
                    <input type="hidden" name="items[${idx}][created_by]" value="{{ auth()->id() }}">
                    <input type="text" name="items[${idx}][proposer_name]" class="editable-input" value="{{ auth()->user()->name }}" readonly>
                </td>
                <td class="editable-cell">
                    <input type="text" name="items[${idx}][note]" class="editable-input" placeholder="Ghi chú">
                </td>
                <td style="text-align: center;">
                    <button type="button" class="btn-remove-row" onclick="removeMaterialRow(this)">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            `;
            tbody.appendChild(tr);
            updateRemoveButtons();
        };

        window.removeMaterialRow = function removeMaterialRow(button){
            if (!confirm('Bạn có chắc muốn xóa dòng này?')) return;
            button.closest('tr')?.remove();
            updateRemoveButtons();
        };

        function updateRemoveButtons() {
            const rows = document.querySelectorAll('#materialTableBody tr');
            rows.forEach((row, index) => {
                const removeBtn = row.querySelector('.btn-remove-row');
                if (removeBtn) {
                    removeBtn.style.display = rows.length > 1 ? 'inline-block' : 'none';
                }
            });
        }
    })();
</script>

<style>
    .form-label { font-weight: bold; }
    .container { max-width: 100%; }
    .form-row { display: flex; gap: 20px; margin-bottom: 15px; }
    .form-group { flex: 1; }
    .form-input, .form-control { width: 100%; border: 1px solid #7e8490; padding: 8px; border-radius: 4px; }
    .material-section { margin-top: 20px; }
    .section-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; border-bottom: 2px solid #e5e7eb; padding-bottom: 10px; }
    .section-title { font-weight: bold; font-size: 1.1rem; }
    .btn-add-row { background: #10b981; color: white; border: none; border-radius: 50%; width: 30px; height: 30px; cursor: pointer; }
    .material-table { width: 100%; border-collapse: collapse; }
    .material-table th { background: #f9fafb; padding: 10px; text-align: left; }
    .material-table td { padding: 10px; border-bottom: 1px solid #f1f5f9; }
    .editable-select, .editable-input { width: 100%; border: 1px solid #7e8490; padding: 6px; border-radius: 4px; }
    .btn-remove-row { background: #ef4444; color: white; border: none; border-radius: 4px; padding: 5px 10px; cursor: pointer; }
    .action-buttons { margin-top: 20px; text-align: right; }
    .btn-approve { background: #10b981; color: white; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer; font-weight: bold; }
    .read-only-locked { background-color: #e9ecef; }
</style>
@endsection