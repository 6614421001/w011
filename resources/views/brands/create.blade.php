@extends('layout')

@section('content')
<h3 class="mb-3">เพิ่มยี่ห้อ</h3>

<form method="POST" action="{{ route('brands.store') }}" class="row g-3">
  @csrf
  <div class="col-md-6">
    <label class="form-label">ชื่อยี่ห้อ</label>
    <input class="form-control" name="brand_name" required>
  </div>
  <div class="col-md-6">
    <label class="form-label">ประเทศ</label>
    <input class="form-control" name="country" required>
  </div>
  <div class="col-12 d-flex gap-2">
    <button class="btn btn-primary">บันทึก</button>
    <a class="btn btn-secondary" href="{{ route('brands.index') }}">ย้อนกลับ</a>
  </div>
</form>
@endsection
