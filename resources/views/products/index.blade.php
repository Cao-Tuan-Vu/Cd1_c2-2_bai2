@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Danh sách sản phẩm</h1>
    <a href="{{ route('products.create') }}" class="btn btn-primary">Thêm sản phẩm</a>
</div>

<form method="get" class="row g-2 mb-3">
    <div class="col-auto">
        <input type="text" name="search" value="{{ old('search', $search ?? '') }}" class="form-control" placeholder="Tìm theo tên">
    </div>
    <div class="col-auto">
        <button class="btn btn-outline-secondary">Tìm</button>
    </div>
</form>

<div class="table-responsive">
<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>#</th>
            <th>Tên</th>
            <th>Giá</th>
            <th>Số lượng</th>
            <th>Danh mục</th>
            <th>Trạng thái</th>
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
    @forelse($products as $p)
        <tr>
            <td>{{ $p->id }}</td>
            <td>{{ $p->name }}</td>
            <td>{{ number_format($p->price, 2) }}</td>
            <td>{{ $p->quantity }}</td>
            <td>{{ $p->category }}</td>
            <td>
                @if($p->quantity == 0)
                    <span class="badge bg-danger">Hết hàng</span>
                @elseif($p->quantity < 5)
                    <span class="badge bg-warning text-dark">Sắp hết hàng</span>
                @else
                    <span class="badge bg-success">Còn hàng</span>
                @endif
            </td>
            <td>
                <a href="{{ route('products.edit', $p) }}" class="btn btn-sm btn-secondary">Sửa</a>

                <form action="{{ route('products.destroy', $p) }}" method="post" class="d-inline" onsubmit="return confirm('Bạn có chắc muốn xóa?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">Xóa</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="7">Không có sản phẩm.</td></tr>
    @endforelse
    </tbody>
</table>
</div>

{{ $products->links() }}

@endsection
