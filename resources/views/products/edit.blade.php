@extends('layouts.app')

@section('content')
<h1>Chỉnh sửa sản phẩm</h1>

<form action="{{ route('products.update', $product) }}" method="post">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Tên</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $product->name) }}">
        @error('name')<div class="text-danger">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Giá</label>
        <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price', $product->price) }}">
        @error('price')<div class="text-danger">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Số lượng</label>
        <input type="number" name="quantity" class="form-control" value="{{ old('quantity', $product->quantity) }}">
        @error('quantity')<div class="text-danger">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Danh mục</label>
        <input type="text" name="category" class="form-control" value="{{ old('category', $product->category) }}">
        @error('category')<div class="text-danger">{{ $message }}</div>@enderror
    </div>

    <button class="btn btn-primary">Cập nhật</button>
    <a href="{{ route('products.index') }}" class="btn btn-secondary">Hủy</a>
</form>

@endsection
