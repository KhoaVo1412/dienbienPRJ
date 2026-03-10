@extends('layouts.app')
@section('content')
<section>
    <div class="d-md-flex d-block align-text-center justify-content-between my-2 page-header-breadcrumb">
        <h5 class="page-title fw-semibold fs-18 mb-0">Chỉnh sửa: {{ $proposal->proposaName }}</h5>
        <div class="ms-md-1 ms-0">
            <nav>
                <ol class="breadcrumb mb-0 padding">
                    <li class="breadcrumb-item"><a href="javascript:void(0);">Trang Chủ</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('materialproposals.index') }}">Danh Sách</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Chỉnh Sửa</li>
                </ol>
            </nav>
        </div>
    </div>

    <style>
        .tab-content {
            border-right: 1px solid #dee2e6;
            border-left: 1px solid #dee2e6;
            border-bottom: 1px solid #dee2e6;
            padding: 5px;
        }

        .col-xl-4 {
            padding-top: 15px;
        }

        .form-label {
            font-weight: bold;
        }
    </style>

    <div class="row">
        <div class="col-xl-12">
            <form id="form-edit-proposal" action="{{ route('materialproposals.update', $proposal->id) }}" method="POST">
                @csrf
                <div class="card custom-card">
                    <div class="card-body">
                        <div class="row gy-2">
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Mã phân công</label>
                                    <select class="form-control" name="diseaseplantID" required>
                                        @foreach($diseaseplants as $d)
                                        <option value="{{ $d->id }}" {{ $d->id == $proposal->diseaseplantID ?
                                            'selected' : ''
                                            }}>
                                            {{ $d->code }} - {{ $d->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Tên phiếu</label>
                                    <input type="text" class="form-control" name="proposaName"
                                        value="{{ $proposal->proposaName }}" required>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Ngày gửi</label>
                                    <input type="date" class="form-control" name="proposalDate"
                                        value="{{ $proposal->proposalDate->format('Y-m-d') }}" required>
                                </div>

                                <div class="form-group">
                                    <label>Ngày nhận</label>
                                    <input type="date" class="form-control" name="approvalDate"
                                        value="{{ $proposal->approvalDate->format('Y-m-d') }}" required>
                                </div>
                            </div>
                            {{-- <div class="form-group">
                                <label class="form-label">Tình Trạng</label>
                                <select name="status" class="form-control" required>
                                    <option value="Duyệt" {{ $proposal->status=='Duyệt' ? 'selected' : ''
                                        }}>Đã
                                        duyệt</option>
                                    <option value="Chờ duyệt" {{ $proposal->status=='Chờ duyệt' ? 'selected' :
                                        '' }}>Chờ
                                        duyệt</option>
                                    <option value="Từ chối" {{ $proposal->status=='Từ chối' ? 'selected' : ''
                                        }}>Từ chối
                                    </option>
                                </select>
                            </div> --}}
                        </div>

                        <hr>
                        <div class="content-section">

                            <div class="section-header">
                                <div class="section-title form-label"
                                    style="margin-bottom: 0; padding-bottom: 0; border-bottom: none;">Đề
                                    Danh sách vật tư </div>
                            </div>
                            <div class="material-table-container">
                                <table class="material-table" id="materialsTable">
                                    <thead>
                                        <tr>
                                            <th style="width: 20%;">Kho</th>
                                            <th style="width: 20%;">Tên vật tư</th>
                                            <th style="width: 10%;">Số lượng</th>
                                            <th style="width: 15%;">Đơn vị</th>
                                            <th style="width: 20%;">Ghi chú</th>
                                            <th style="width: 10%;">Thao Tác</th>
                                        </tr>
                                    </thead>
                                    <tbody id="materialTableBody">
                                        @foreach($proposal->items as $index => $item)
                                        <tr>
                                            <input type="hidden" name="items[{{ $index }}][id]" value="{{ $item->id }}">
                                            <td>
                                                <select name="items[{{ $index }}][warehouseID]" class="form-control">
                                                    @foreach($warehouses as $w)
                                                    <option value="{{ $w->id }}" {{ $w->id == $item->warehouseID ?
                                                        'selected' : '' }}>
                                                        {{ $w->name }}
                                                    </option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <select name="items[{{ $index }}][productID]" class="form-control">
                                                    @foreach($products as $product)
                                                    <option value="{{ $product->id }}" {{ $product->id ==
                                                        $item->productID ?
                                                        'selected' : '' }}>
                                                        {{ $product->name }}
                                                    </option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <input type="number" name="items[{{ $index }}][quantity]"
                                                    class="form-control" value="{{ $item->materialQuantity }}" required>
                                            </td>
                                            <td>
                                                <select name="items[{{ $index }}][unitID]" class="form-control"
                                                    data-prev="{{ old(" items.$index.unitID", $item->unitID ??
                                                    $item->unit?->id)
                                                    }}">
                                                    @foreach($units as $u)
                                                    <option value="{{ $u->id }}" @selected(old("items.$index.unitID",
                                                        $item->
                                                        unitID ?? $item->unit?->id) == $u->id)>
                                                        {{ $u->name }}
                                                    </option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <input type="text" name="items[{{ $index }}][note]" class="form-control"
                                                    value="{{ $item->note }}">
                                            </td>
                                            <td class="d-flex">
                                                <button type="button" class="btn btn-success btn-sm btn-add-row"
                                                    onclick="addMaterialRow()" title="Thêm dòng mới">
                                                    <i class="fas fa-plus"></i>
                                                </button>
                                                <button type="button" class="btn btn-danger btn-sm btn-remove-row"
                                                    onclick="removeMaterialRow(this)">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="mt-3">
                                <button type="submit" class="btn btn-success">Cập nhật</button>
                                <a href="{{ route('materialproposals.index') }}" class="btn btn-secondary">Hủy</a>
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
        const stockCache = new Map(); // key: warehouseID -> array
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
        // ===== Utils =====
        const tbody = document.getElementById('materialTableBody');
        function nf(n){ try { return new Intl.NumberFormat('vi-VN').format(+n||0); } catch { return n; } }
        function esc(s){ return String(s ?? '').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m])); }
        function getRowEls(row){
            return {
            whSel:   row.querySelector('select[name^="items["][name$="[warehouseID]"]'),
            prodSel: row.querySelector('select[name^="items["][name$="[productID]"]'),
            unitSel: row.querySelector('select[name^="items["][name$="[unitID]"], select[name^="items["][name$="[unit]"]'),
            qtyInp:  row.querySelector('input[name^="items["][name$="[quantity]"]'),
            };
        }
        function aggregateProducts(list){
            const map = new Map();
            list.forEach(s=>{
            const k = String(s.productID);
            const cur = map.get(k) || { name: s.productName||'', qty: 0 };
            cur.qty += (+s.quantity||0);
            cur.name = cur.name || (s.productName||'');
            map.set(k, cur);
            });
            return map;
        }
        function aggregateUnitsForProduct(list, productID){
            const map = new Map(); // unitID -> {unitName, qty}
            list.filter(s => String(s.productID) === String(productID))
                .forEach(s=>{
                const k = String(s.unitID);
                const cur = map.get(k) || { unitName: s.unitName||'', qty: 0 };
                cur.qty += (+s.quantity||0);
                cur.unitName = cur.unitName || (s.unitName||'');
                map.set(k, cur);
                });
            return map;
        }
        function fillProducts(row, list){
            const { prodSel } = getRowEls(row);
            if (!prodSel) return;
            if (!list.length){
            prodSel.innerHTML = `<option value="">Kho chưa có tồn</option>`;
            prodSel.disabled = true;
            return;
            }
            const agg = aggregateProducts(list);
            let html = `<option value="">Chọn vật tư</option>`;
            agg.forEach((v, pid)=>{
            html += `<option value="${esc(pid)}">${esc(v.name)}</option>`;
            // html += `<option value="${esc(pid)}">${esc(v.name)} (tồn: ${esc(nf(v.qty))})</option>`;
            });
            const prev = prodSel.getAttribute('data-prev');
            prodSel.disabled = false;
            prodSel.innerHTML = html;
            if (prev && agg.has(prev)) prodSel.value = prev;
        }
        function fillUnits(row, unitAgg){
            const { unitSel } = getRowEls(row);
            if (!unitSel) return;
            if (!unitAgg || unitAgg.size === 0){
            unitSel.innerHTML = `<option value="">Không có đơn vị tồn</option>`;
            unitSel.disabled = true;
            unitSel.removeAttribute('data-prev');
            return;
            }
            let html = `<option value="">Chọn đơn vị</option>`;
            unitAgg.forEach((v, unitID)=>{
            // html += `<option value="${esc(unitID)}" data-qty="${esc(v.qty)}">${esc(v.unitName)} (tồn: ${esc(nf(v.qty))})</option>`;
            html += `<option value="${esc(unitID)}" data-qty="${esc(v.qty)}">${esc(v.unitName)}</option>`;
            });
            const prev = unitSel.getAttribute('data-prev');
            unitSel.disabled = false;
            unitSel.innerHTML = html;
            if (prev && unitAgg.has(prev)) unitSel.value = prev;
        }
        // function applyQtyMax(row){
        //     const { unitSel, qtyInp } = getRowEls(row);
        //     if (!unitSel || !qtyInp) return;
        //     const opt = unitSel.selectedOptions[0];
        //     const max = opt ? (opt.dataset.qty || '') : '';
        //     if (max) qtyInp.max = max; else qtyInp.removeAttribute('max');
        // }
        async function refreshRow(row){
            const { whSel, prodSel } = getRowEls(row);
            if (!whSel?.value){
            if (prodSel){ prodSel.innerHTML = `<option value="">Chọn kho trước</option>`; prodSel.disabled = true; }
            resetUnit(row, 'Chọn vật tư trước');
            return;
            }
            const list = await fetchStocksByWarehouse(whSel.value);
            fillProducts(row, list);
            const chosenProd = prodSel?.value || prodSel?.getAttribute('data-prev') || '';
            if (!chosenProd){ resetUnit(row, 'Chọn vật tư trước'); return; }
            const unitAgg = aggregateUnitsForProduct(list, chosenProd);
            fillUnits(row, unitAgg);
            // applyQtyMax(row);
        }
        function resetUnit(row, placeholder){
            const { unitSel, qtyInp } = getRowEls(row);
            if (unitSel){
            unitSel.innerHTML = `<option value="">${placeholder||'Chọn đơn vị'}</option>`;
            unitSel.disabled = true;
            unitSel.removeAttribute('data-prev');
            }
            if (qtyInp) qtyInp.removeAttribute('max');
        }
        document.addEventListener('change', function(e){
            if (e.target.matches('#materialTableBody select[name^="items["][name$="[warehouseID]"]')) {
            const row = e.target.closest('tr');
            const { prodSel, unitSel } = getRowEls(row);
            if (prodSel) prodSel.setAttribute('data-prev', prodSel.value || prodSel.getAttribute('data-prev') || '');
            if (unitSel) unitSel.setAttribute('data-prev', unitSel.value || unitSel.getAttribute('data-prev') || '');
            refreshRow(row);
            }
        });
        document.addEventListener('change', async function(e){
            if (e.target.matches('#materialTableBody select[name^="items["][name$="[productID]"]')) {
            const row = e.target.closest('tr');
            const { whSel, prodSel, unitSel } = getRowEls(row);
            if (!whSel?.value) return;
            if (unitSel) unitSel.setAttribute('data-prev', unitSel.value || unitSel.getAttribute('data-prev') || '');
            const list = await fetchStocksByWarehouse(whSel.value);
            const unitAgg = aggregateUnitsForProduct(list, prodSel.value);
            fillUnits(row, unitAgg);
            // applyQtyMax(row);
            }
        });
        document.addEventListener('change', function(e){
            if (e.target.matches('#materialTableBody select[name^="items["][name$="[unitID]"], #materialTableBody select[name^="items["][name$="[unit]"]')) {
            const row = e.target.closest('tr');
            const sel = e.target;
            sel.setAttribute('data-prev', sel.value || '');
            // applyQtyMax(row);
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
            <input type="hidden" name="items[${idx}][id]" value="">
            <td>
                <select name="items[${idx}][warehouseID]" class="form-control" required>
                <option value="">Chọn kho</option>
                @foreach($warehouses as $w)
                    <option value="{{ $w->id }}">{{ $w->name }}</option>
                @endforeach
                </select>
            </td>
            <td>
                <select name="items[${idx}][productID]" class="form-control" data-prev="">
                <option value="">Chọn vật tư (theo kho)</option>
                </select>
            </td>
            <td>
                <input type="number" name="items[${idx}][quantity]" class="form-control"
                    placeholder="Số lượng" step="0.000001" min="0.000001" required>
            </td>
            <td>
                <select name="items[${idx}][unitID]" class="form-control" data-prev="">
                <option value="">Chọn đơn vị (theo tồn)</option>
                </select>
            </td>
            <td>
                <input type="text" name="items[${idx}][note]" class="form-control" placeholder="Ghi chú">
            </td>
            <td class="text-center d-flex justify-content-center align-items-center">
                <button type="button" class="btn btn-success btn-sm btn-add-row"
                        style="margin: 0 2px 0 0" onclick="addMaterialRow()" title="Thêm dòng mới">
                <i class="fas fa-plus"></i>
                </button>
                <button type="button" class="btn btn-danger btn-sm btn-remove-row"
                        onclick="removeMaterialRow(this)">
                <i class="fas fa-trash"></i>
                </button>
            </td>
            `;
            tbody.appendChild(tr);
        };
        window.removeMaterialRow = function removeMaterialRow(button){
            if (confirm('Bạn có chắc muốn xóa dòng này?')) {
            button.closest('tr')?.remove();
            }
        };
        // ===== Init =====
        document.addEventListener('DOMContentLoaded', async function(){
            window.rowIndex = {{ count($proposal->items) }};
            tbody.querySelectorAll('tr').forEach(row=>{
            const { prodSel, unitSel } = getRowEls(row);
            if (prodSel) prodSel.setAttribute('data-prev', prodSel.getAttribute('data-prev') || prodSel.value || '');
            if (unitSel) unitSel.setAttribute('data-prev', unitSel.getAttribute('data-prev') || unitSel.value || '');
            });
            for (const row of tbody.querySelectorAll('tr')) {
            await refreshRow(row);
            }
        });
        })();
</script>
<style>
    .form-label {
        font-weight: bold;
    }

    .select2-container--default .select2-selection--single {
        height: 37px;
    }

    .table input {
        width: 100%;
        min-width: 150px;
        height: 40px;
        font-size: 16px;
    }

    .read-only-locked {
        background-color: #e9ecef;
        pointer-events: none;
        /* không thể click */
        border-color: #ced4da;
        color: #495057;
    }

    .status-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: #374151;
        text-align: center;
        margin-bottom: 20px;
    }

    .header-row {
        display: grid;
        grid-template-columns: auto 1fr 1fr;
        gap: 20px;
        align-items: center;
    }

    .form-group {
        display: flex;
        flex-direction: column;
    }

    .form-input:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .form-input:read-only {
        background: #f9fafb;
        color: #6b7280;
    }

    .btn-receipt-name {
        background: #f3f4f6;
        color: #374151;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        padding: 10px 16px;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.2s ease;
        text-align: left;
        min-width: 120px;
    }

    .btn-receipt-name:hover {
        background: #e5e7eb;
        border-color: #9ca3af;
    }

    /* Content Section */
    .content-section {
        padding: 30px;
    }

    /* Material Request Section */
    .material-section {
        margin-bottom: 30px;
    }

    .section-title {
        font-size: 1rem;
        font-weight: 600;
        color: #374151;
        margin-bottom: 15px;
        padding-bottom: 8px;
        border-bottom: 2px solid #e5e7eb;
    }

    .material-table-container {
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        overflow: hidden;
        background: white;
        min-height: 200px;
    }

    .material-table {
        width: 100%;
        border-collapse: collapse;
    }

    .material-table th {
        background: #f9fafb;
        padding: 12px;
        text-align: left;
        font-weight: 600;
        font-size: 0.85rem;
        color: #374151;
        border-bottom: 1px solid #e5e7eb;
    }

    .material-table td {
        padding: 12px;
        border-bottom: 1px solid #f1f5f9;
        font-size: 0.9rem;
        color: #6b7280;
    }

    .material-table tr:hover {
        background: #f9fafb;
    }

    .material-table tr:last-child td {
        border-bottom: none;
    }

    /* Empty state */
    .empty-table {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 150px;
        color: #9ca3af;
        font-style: italic;
    }

    /* Reason Section */
    .reason-section {
        margin-bottom: 30px;
    }

    .reason-textarea {
        width: 100%;
        min-height: 120px;
        padding: 15px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        font-size: 0.9rem;
        font-family: inherit;
        resize: vertical;
        transition: all 0.2s ease;
        background: white;
    }

    .reason-textarea:focus {
        outline: none;
        border-color: #ef4444;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
    }

    .reason-textarea::placeholder {
        color: #9ca3af;
        font-style: italic;
    }

    /* Action Buttons */
    .action-buttons {
        display: flex;
        justify-content: flex-end;
        gap: 15px;
        padding-top: 20px;
        border-top: 1px solid #e5e7eb;
    }

    .btnnn {
        padding: 12px 24px;
        border: none;
        border-radius: 8px;
        font-size: 0.9rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        gap: 8px;
        min-width: 100px;
        justify-content: center;
    }

    .btn-approve {
        background: #10b981;
        color: white;
        box-shadow: 0 2px 8px rgba(16, 185, 129, 0.3);
    }

    .btn-approve:hover {
        background: #059669;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
    }

    .btn-reject {
        background: #ef4444;
        color: white;
        box-shadow: 0 2px 8px rgba(239, 68, 68, 0.3);
    }

    .btn-reject:hover {
        background: #dc2626;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.4);
    }

    .btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none !important;
    }

    /* Loading Animation */
    .loading {
        display: inline-block;
        width: 16px;
        height: 16px;
        border: 2px solid rgba(255, 255, 255, .3);
        border-radius: 50%;
        border-top-color: #fff;
        animation: spin 1s ease-in-out infinite;
    }

    @keyframes spin {
        to {
            transform: rotate(360deg);
        }
    }

    /* Success/Error Messages */
    .message {
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 16px 24px;
        border-radius: 8px;
        color: white;
        font-weight: 600;
        transform: translateX(400px);
        transition: transform 0.5s ease;
        z-index: 1000;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
    }

    .message.show {
        transform: translateX(0);
    }

    .message.success {
        background: #10b981;
    }

    .message.error {
        background: #ef4444;
    }

    /* Status Badge */
    .status-badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .status-pending {
        background: #fef3c7;
        color: #d97706;
    }

    .status-approved {
        background: #dcfce7;
        color: #166534;
    }

    .status-rejected {
        background: #fecaca;
        color: #991b1b;
    }

    /* Responsive Design */
    @media (max-width: 768px) {



        .btn-receipt-name {
            width: 100%;
            text-align: center;
        }

        .material-table {
            font-size: 0.8rem;
        }

        .material-table th,
        .material-table td {
            padding: 8px;
        }

        .action-buttons {
            flex-direction: column;
            gap: 10px;
        }

        .btnT {
            width: 100%;
        }

        .message {
            left: 10px;
            right: 10px;
            transform: translateY(-100px);
            top: 10px;
        }

        .message.show {
            transform: translateY(0);
        }
    }

    /* Print Styles */
    @media print {

        .action-buttons,
        .reason-section {
            display: none;
        }
    }

    /* Modal for Receipt Name */
    .modal {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 1000;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
    }

    .modal.show {
        opacity: 1;
        visibility: visible;
    }

    .modal-content {
        background: white;
        border-radius: 12px;
        padding: 30px;
        max-width: 500px;
        width: 90%;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    }

    .modal-header {
        font-size: 1.2rem;
        font-weight: 600;
        margin-bottom: 20px;
        color: #374151;
    }

    .modal-body {
        margin-bottom: 20px;
    }

    .modal-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }

    .btn-modal {
        padding: 8px 16px;
        border: none;
        border-radius: 6px;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .btn-modal.primary {
        background: #3b82f6;
        color: white;
    }

    .btn-modal.secondary {
        background: #f3f4f6;
        color: #374151;
        border: 1px solid #d1d5db;
    }

    .btn-add-row:hover {
        background: #059669;
        transform: scale(1.1);
        box-shadow: 0 4px 15px rgba(16, 185, 129, 0.4);
    }

    /* Section header with add button */
    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
        padding-bottom: 8px;
        border-bottom: 2px solid #e5e7eb;
    }

    .editable-input,
    .editable-select {
        width: 100%;
        border: 1px solid #7e8490;
        background: transparent;
        padding: 8px;
        border-radius: 4px;
        transition: all 0.2s ease;
        font-size: 0.9rem;
    }

    .editable-input:focus,
    .editable-select:focus {
        border-color: #10b981;
        background: white;
        outline: none;
        box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.1);
    }

    .editable-select {
        cursor: pointer;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
        background-position: right 8px center;
        background-repeat: no-repeat;
        background-size: 16px;
        padding-right: 30px;
        appearance: none;
    }

    .btn-remove-row:hover {
        background: #dc2626;
    }

    @media (max-width:500px) {
        .form-row {
            display: block;
        }

        .form-input {
            width: 100%;
        }

        . .material-table-container {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .material-table {
            min-width: 720px;
        }

        .material-table {
            min-width: 0;
            width: 100%;
        }

        /* .material-table thead {
            display: none;
        } */

        .material-table,
        .material-table tbody,
        .material-table tr,
        .material-table td {
            display: block;
            width: 100%;
        }

        .material-table tr {
            border: 1px solid #eee;
            border-radius: 10px;
            /* padding: 8px; */
            /* margin-bottom: 10px; */
            box-shadow: 0 1px 4px rgba(0, 0, 0, .05);
        }

        .material-table td {
            /* display: flex; */
            align-items: center;
            gap: 8px;
            padding: 6px 0;
            border: none;
        }

        .material-table td::before {
            content: attr(data-label);
            flex: 0 0 110px;
            font-weight: 600;
            color: #555;
        }

        /* kích thước control để không “bé tí” trên mobile */
        .editable-input,
        .editable-select,
        .form-control,
        .form-select {
            width: 100%;
            min-width: 0;
            font-size: 16px;
            height: 42px;
            /* line-height: 42px; */
            padding: 6px 8px;
        }

        .content-section {
            padding: 0px;
        }
    }
</style>
@endsection