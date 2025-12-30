<div class="table-responsive">
    <table class="table align-middle table-row-dashed fs-6 gy-5">
        <thead>
        <tr class="text-center bg-secondary text-dark fw-bold fs-7 text-uppercase border-bottom-0">
            <th class="text-center rounded-start ps-4" style="width: 50px;">#</th>
            <th class="text-start" style="width: 30%;">Nama</th>
            <th class="text-center" style="width: 15%;">Tipe</th>
            <th class="text-center" style="width: 15%;">Icon</th>
            <th class="text-center" style="width: 15%;">Warna</th>
            <th class="text-center pe-4 rounded-end" style="width: 120px;">Aksi</th>
        </tr>
        </thead>
        <tbody class="">
        @php($no = 1)
        @if($categories instanceof \Illuminate\Pagination\LengthAwarePaginator)
            @php($no = (($categories->currentPage()-1) * $categories->perPage()) + 1)
        @endif
        @forelse($categories as $category)
            <tr>
                <td class="text-center ps-4">{{ $no++ }}</td>
                <td class="text-start fw-semibold">{{ $category->name }}</td>
                <td class="text-center">
                    @if($category->type === 'income')
                        <span class="badge bg-success">Income</span>
                    @else
                        <span class="badge bg-danger">Expense</span>
                    @endif
                </td>
                <td class="text-center">{{ $category->icon ?? '-' }}</td>
                <td class="text-center">
                    @if(!empty($category->color))
                        <span class="badge" style="background: {{ $category->color }}; color: #fff;">{{ $category->color }}</span>
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
                <td class="text-center text-nowrap pe-4">
                    <button class="btn btn-sm btn-light-primary ps-7" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Action <i class="ki-duotone ki-down fs-5 ms-1"></i>
                    </button>
                    <div class="menu menu-sub menu-sub-dropdown dropdown-menu menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-auto py-4" data-kt-menu="true">
                        <div class="menu-item px-3"><a onclick="info({{ $category->id }})" href="javascript:void(0)" class="menu-link px-3">Edit</a></div>
                        <div class="menu-item px-3"><a onclick="confirm_delete({{ $category->id }})" href="javascript:void(0)" class="menu-link px-3">Delete</a></div>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center text-muted py-4">Belum ada data kategori.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="d-flex flex-row justify-content-center">
    @if($categories instanceof \Illuminate\Pagination\LengthAwarePaginator)
        {{ $categories->links('vendor.pagination.custom') }}
    @endif
</div>