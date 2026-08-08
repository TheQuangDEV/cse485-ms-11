@extends('layouts.admin')

@section('title', 'San pham')
@section('page_heading', 'Danh sach san pham')

@section('content')
<div class="card">
    <p>
        <a class="btn" href="{{ route('admin.products.create') }}">+ Them san pham</a>
    </p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>SKU</th>
                <th>Ten</th>
                <th>Danh muc</th>
                <th>Gia</th>
                <th>SL ton</th>
                <th>Thao tac</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td>{{ $product->sku }}</td>
                    <td>{{ $product->name }}</td>
                    {{-- $product->category duoc lay san nho with('category') trong Controller, khong tao them query --}}
                    <td>{{ $product->category?->name ?? '—' }}</td>
                    <td>{{ number_format($product->price) }} d</td>
                    <td>{{ $product->qty }}</td>
                    <td>
                        {{-- Sua/Xoa se them o Phieu 12 --}}
                        <span style="color:#6b7280">Sap co Sua/Xoa</span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Chua co san pham.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top:1rem">
        {{ $products->links() }}
    </div>
</div>
@endsection
