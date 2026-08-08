@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_heading', 'Tong quan')

@section('content')
<div class="stat-grid">
    <div class="stat-card">
        <div class="num">{{ $stats['categories'] }}</div>
        <div class="label">Danh muc</div>
    </div>
    <div class="stat-card">
        <div class="num">{{ $stats['products'] }}</div>
        <div class="label">San pham</div>
    </div>
    <div class="stat-card">
        <div class="num">{{ number_format($stats['inventory_value']) }} d</div>
        <div class="label">Gia tri ton kho (SUM price * qty)</div>
    </div>
</div>

<div class="card" style="margin-top:16px;">
    <p style="color:#6b7280;font-size:14px;">
        * 3 con so tren la <strong>query that</strong> tu DB
        (<code>Category::count()</code>, <code>Product::count()</code>,
        <code>SUM(price * qty)</code>) — khong hardcode.
    </p>
</div>
@endsection
