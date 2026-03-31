@extends('layouts.app')

@section('content')
<h1>Thêm sản phẩm</h1>

<form action="{{ route('products.store') }}" method="post">
    @csrf

    <div class="mb-3">
        <label class="form-label">Tên</label>
        <input type="text" name="name" class="form-control" value="{{ old('name') }}">
        @error('name')<div class="text-danger">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Giá</label>
        <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price') }}">
        @error('price')<div class="text-danger">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Số lượng</label>
        <input type="number" name="quantity" class="form-control" value="{{ old('quantity', 0) }}">
        @error('quantity')<div class="text-danger">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Danh mục</label>
        <input type="text" name="category" class="form-control" value="{{ old('category') }}">
        @error('category')<div class="text-danger">{{ $message }}</div>@enderror
    </div>

    <button class="btn btn-primary">Lưu</button>
    <a href="{{ route('products.index') }}" class="btn btn-secondary">Hủy</a>
</form>

@endsection
