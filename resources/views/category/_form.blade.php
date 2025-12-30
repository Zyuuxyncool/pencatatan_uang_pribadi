<form id="form_info">
    @csrf
    <div class="modal-header">
        <div class="card-title fs-3 fw-bold">{{ !empty($category->id) ? 'Ubah' : 'Tambah' }} Kategori</div>
    </div>
    <div class="modal-body">
        <div class="row">
            <div class="col-12">
                <x-metronic-input name="name" caption="Nama Kategori" :value="$category->name ?? ''" />
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-md-6">
                <x-metronic-select name="type" caption="Tipe" :options="['income' => 'Income', 'expense' => 'Expense']" :value="$category->type ?? ''" />
            </div>
            <div class="col-md-6">
                <x-metronic-input name="icon" caption="Icon (opsional)" :value="$category->icon ?? ''" placeholder="contoh: fa-solid fa-wallet" />
            </div>
        </div>
        
        <div class="row mt-3">
            <div class="col-md-6">
                <x-metronic-input name="color" caption="Warna (opsional)" :value="$category->color ?? ''" placeholder="#0ea5e9" />
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-12">
                <x-metronic-textarea name="description" caption="Deskripsi (opsional)" :value="$category->description ?? ''" :rows="3" :viewtype="2" />
            </div>
        </div>

    <div class="modal-footer d-flex justify-content-end py-6">
        <button type="button" onclick="init()" class="btn btn-light btn-active-light-primary me-2">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </div>
</form>

<script>
    init_form_element();
    init_form({{ $category->id ?? '' }});
</script>