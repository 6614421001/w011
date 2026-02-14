@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Shoes</h3>
  <a class="btn btn-success" href="{{ route('shoes.create') }}">+ เพิ่มรองเท้า</a>
</div>

<table class="table table-bordered">
  <thead>
    <tr>
      <th>ID</th><th>รุ่น</th><th>สี</th><th>ไซซ์</th><th>ราคา</th><th>คงเหลือ</th>
      <th>ยี่ห้อ</th><th>หมวด</th><th>วางขาย</th><th>จัดการ</th>
    </tr>
  </thead>
  <tbody>
    @foreach($shoes as $s)
    <tr>
      <td>{{ $s->shoe_id }}</td>
      <td>{{ $s->model_name }}</td>
      <td>{{ $s->color }}</td>
      <td>{{ $s->size }}</td>
      <td>{{ $s->price }}</td>
      <td>{{ $s->stock }}</td>
      <td>{{ $s->brand?->brand_name }}</td>
      <td>{{ $s->category?->category_name }}</td>
      <td>{{ $s->release_date }}</td>
      <td class="d-flex gap-2">
        <a class="btn btn-warning btn-sm" href="{{ route('shoes.edit', $s->shoe_id) }}">แก้ไข</a>
        <form method="POST" action="{{ route('shoes.destroy', $s->shoe_id) }}">
          @csrf @method('DELETE')
          <button class="btn btn-danger btn-sm" onclick="return confirm('ลบรายการนี้?')">ลบ</button>
        </form>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>
@endsection
