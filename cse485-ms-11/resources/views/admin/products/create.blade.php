@extends('layouts.admin')

@section('title', 'Them san pham')
@section('page_heading', 'Them san pham')

@section('content')
<div class="card">
    @if($errors->any())
        <ul style="color:#b91c1c;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('admin.products.store') }}">
        @csrf

        <p>
            <label>Danh muc</label><br>
            {{-- Select nay chinh la quan hệ belongsTo: moi Product thuoc 1 Category --}}
            <select name="category_id" required>
                <option value="">-- Chon --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </p>

        <p>
            <label>SKU</label><br>
            <input type="text" name="sku" value="{{ old('sku') }}" required>
        </p>

        <p>
            <label>Ten san pham</label><br>
            <input type="text" name="name" value="{{ old('name') }}" required>
        </p>

        <p>
            <label>Gia (VND)</label><br>
            <input type="number" name="price" value="{{ old('price') }}" min="0" required>
        </p>

        <p>
            <label>So luong</label><br>
            <input type="number" name="qty" value="{{ old('qty', 0) }}" min="0" required>
        </p>

        <p>
            <label>Mo ta</label><br>
            <textarea name="description" rows="4">{{ old('description') }}</textarea>
        </p>

        <button class="btn" type="submit">Luu</button>
        <a href="{{ route('admin.products.index') }}">Huy</a>
    </form>
</div>
@endsection
