@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Brands</h3>
  <a class="btn btn-success" href="{{ route('brands.create') }}">+ เพิ่มยี่ห้อ</a>
</div>

<table class="table table-bordered">
  <thead>
    <tr>
      <th>ID</th><th>ชื่อยี่ห้อ</th><th>ประเทศ</th><th>จัดการ</th>
    </tr>
  </thead>
  <tbody>
    @foreach($brands as $b)
    <tr>
      <td>{{ $b->brand_id }}</td>
      <td>{{ $b->brand_name }}</td>
      <td>{{ $b->country }}</td>
      <td class="d-flex gap-2">
        <a class="btn btn-warning btn-sm" href="{{ route('brands.edit', $b->brand_id) }}">แก้ไข</a>
        <form method="POST" action="{{ route('brands.destroy', $b->brand_id) }}">
          @csrf @method('DELETE')
          <button class="btn btn-danger btn-sm" onclick="return confirm('ลบยี่ห้อนี้?')">ลบ</button>
        </form>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>
@endsection
