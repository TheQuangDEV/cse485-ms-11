@extends('layouts.admin')

@section('title', 'Them danh muc')
@section('page_heading', 'Them danh muc')

@section('content')
<div class="card">
    @if($errors->any())
        <ul style="color:#b91c1c;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('admin.categories.store') }}">
        @csrf

        <p>
            <label>Ten danh muc</label><br>
            <input type="text" name="name" value="{{ old('name') }}" required>
        </p>

        <p>
            <label>Mo ta</label><br>
            <textarea name="description" rows="3">{{ old('description') }}</textarea>
        </p>

        <button class="btn" type="submit">Luu</button>
        <a href="{{ route('admin.categories.index') }}">Huy</a>
    </form>
</div>
@endsection
