@extends('layouts.admin')

@section('title', 'Categories')
@section('page_heading', 'Danh sach danh muc')

@section('content')
<div class="card">
    <p>
        <a class="btn" href="{{ route('admin.categories.create') }}">+ Them danh muc</a>
    </p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Ten danh muc</th>
                <th>Mo ta</th>
                <th>So san pham</th>
                <th>Thao tac</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $category)
                <tr>
                    <td>{{ $category->id }}</td>
                    <td>{{ $category->name }}</td>
                    <td>{{ $category->description ?? '—' }}</td>
                    {{-- products_count co san nho withCount('products') trong Controller --}}
                    <td>{{ $category->products_count }}</td>
                    <td>
                        {{-- Sua/Xoa se them o Phieu 12 --}}
                        <span style="color:#6b7280">Sap co Sua/Xoa</span>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">Chua co danh muc nao.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
