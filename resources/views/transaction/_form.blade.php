<form id="form_info">
    @csrf
    <div class="modal-header">
        <div class="card-title fs-3 fw-bold">{{ !empty($transaction->id) ? 'Ubah' : 'Tambah' }} Transaksi</div>
    </div>
    <div class="modal-body">
        <div class="row">
            <div class="col-md-6">
                <x-metronic-select name="category_id" caption="Kategori" :options="$categories->pluck('name', 'id')->toArray()" :value="$transaction->category_id ?? ''" />
            </div>
            <div class="col-md-6">
                <x-metronic-select name="type" caption="Tipe" :options="['income' => 'Income', 'expense' => 'Expense']" :value="$transaction->type ?? ''" />
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-md-6">
                <x-metronic-input name="amount" caption="Jumlah (Rp)" :value="$transaction->amount ?? ''" class="autonumeric" />
            </div>
            <div class="col-md-6">
                <x-metronic-input name="date" caption="Tanggal" :value="$transaction->date ? $transaction->date->format('d-m-Y') : date('d-m-Y')" class="datepicker" />
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-12">
                <x-metronic-textarea name="description" caption="Deskripsi" :value="$transaction->description ?? ''" :rows="3" :viewtype="2" />
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-12">
                <x-metronic-textarea name="notes" caption="Catatan (opsional)" :value="$transaction->notes ?? ''" :rows="2" :viewtype="2" />
            </div>
        </div>
    </div>

    <div class="modal-footer d-flex justify-content-end py-6">
        <button type="button" onclick="init()" class="btn btn-light btn-active-light-primary me-2">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </div>
</form>

<script>
    init_form_element();
    init_form({{ $transaction->id ?? '' }});
</script>
