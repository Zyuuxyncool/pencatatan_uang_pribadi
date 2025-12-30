@extends('layouts.layout')

@section('title', 'Transaksi')

@section('body')
<div class="d-flex flex-column flex-root app-root" id="kt_app_root">
    <div class="app-page flex-column flex-column-fluid" id="kt_app_page">
        <div class="app-wrapper flex-column flex-row-fluid" id="kt_app_wrapper">
            <div class="app-main flex-column flex-row-fluid" id="kt_app_main">
                <div class="d-flex flex-column flex-column-fluid">
                    <div id="kt_app_content" class="app-content flex-column-fluid pt-10">
                        <div id="kt_app_content_container" class="app-container container-xxl">
                            <div class="card mb-5">
                                <div class="card-body">
                                    <form id="form_search" class="row g-3 align-items-end">
                                        @csrf
                                        <div class="col-sm-3">
                                            <label class="form-label">Kata kunci</label>
                                            <input type="text" class="form-control" name="keyword" placeholder="Cari deskripsi...">
                                        </div>
                                        <div class="col-sm-2">
                                            <label class="form-label">Tipe</label>
                                            <select class="form-select" name="type">
                                                <option value="">Semua</option>
                                                <option value="income">Income</option>
                                                <option value="expense">Expense</option>
                                            </select>
                                        </div>
                                        <div class="col-sm-3">
                                            <label class="form-label">Kategori</label>
                                            <select class="form-select" name="category_id">
                                                <option value="">Semua</option>
                                                @foreach($categories as $cat)
                                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-sm-4 d-flex gap-2">
                                            <button type="submit" class="btn btn-primary">Cari</button>
                                            <button type="button" class="btn btn-success" onclick="info('')">Tambah</button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <div id="table" class="card">
                                <div class="card-body p-0">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

    <!-- Modal khusus halaman transaksi -->
    <div class="modal fade" id="modal_info" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Form Transaksi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="modal_info_transaction"></div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        let $form_search = $('#form_search'),
            $table = $('#table'),
            $modal_info = $('#modal_info'),
            $modal_info_transaction = $('#modal_info_transaction');
        let selected_page = 1, _token = '{{ csrf_token() }}', base_url = '{{ route('transaction.index') }}';

        let init = () => {
            $modal_info_transaction.html('');
            try { $modal_info.modal('hide'); } catch (e) { }
            search_data(selected_page);
        }

        let search_data = (page = 1) => {
            let data = get_form_data($form_search);
            data.paginate = 10;
            data.page = selected_page = get_selected_page(page, selected_page);
            $.post(base_url + '/search', data, (result) => $table.html(result)).fail((xhr) => $table.html(xhr.responseText));
        }

        let display_modal_info = (html) => {
            $modal_info_transaction.html(html);
            $modal_info.modal('show');
            init_form_element();
        }

        let info = (id = '') => {
            $.get(base_url + '/' + (id === '' ? 'create' : (id + '/edit')), (result) => display_modal_info(result)).fail((xhr) => display_modal_info(xhr.responseText));
        }

        let confirm_delete = (id) => {
            Swal.fire(swal_delete_params).then((result) => {
                if (result.isConfirmed) $.post(base_url + '/' + id, {_method: 'delete', _token}, () => swal.fire('Sucessfully Deleted').then(() => init())).fail((xhr) => {
                    if (xhr.error) swal.fire(xhr.error);
                    else $table.html(xhr.responseText);
                });
            });
        }

        let init_form = (id = '') => {
            let $form_info = $('#form_info');
            $form_info.submit((e) => {
                e.preventDefault();
                let url = base_url;
                let data = new FormData($form_info.get(0));
                if (id !== '') url += '/' + id + '?_method=put';
                Swal.fire({
                    title: 'Menyimpan...',
                    allowOutsideClick: false,
                    didOpen: () => { Swal.showLoading(); }
                });

                $.ajax({
                    url,
                    type: 'post',
                    data,
                    cache: false,
                    processData: false,
                    contentType: false,
                    success: () => {
                        Swal.close();
                        Swal.fire({ icon: 'success', title: 'Berhasil disimpan!' }).then(() => init());
                    },
                }).fail((xhr) => {
                    try { Swal.close(); } catch (e) {}
                    error_handle(xhr.responseText);
                    let msg = 'Terjadi kesalahan saat menyimpan.';
                    try { const body = JSON.parse(xhr.responseText); if (body.message) msg = body.message; } catch (e) {}
                    Swal.fire({ icon: 'error', title: 'Gagal', text: msg });
                });
            });
        }

        $form_search.submit((e) => { e.preventDefault(); search_data(); });

        init_form_element();
        init();
    </script>
@endpush
