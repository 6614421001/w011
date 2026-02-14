@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Categories</h3>
  <a class="btn btn-success" href="{{ route('categories.create') }}">+ เพิ่มหมวด</a>
</div>

<table class="table table-bordered">
  <thead>
    <tr>
      <th>ID</th><th>ชื่อหมวด</th><th>จัดการ</th>
    </tr>
  </thead>
  <tbody>
    @foreach($categories as $c)
    <tr>
      <td>{{ $c->category_id }}</td>
      <td>{{ $c->category_name }}</td>
      <td class="d-flex gap-2">
        <a class="btn btn-warning btn-sm" href="{{ route('categories.edit', $c->category_id) }}">แก้ไข</a>
        <form method="POST" action="{{ route('categories.destroy', $c->category_id) }}">
          @csrf @method('DELETE')
          <button class="btn btn-danger btn-sm" onclick="return confirm('ลบหมวดนี้?')">ลบ</button>
        </form>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>
@endsection
