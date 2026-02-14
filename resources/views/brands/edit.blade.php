@extends('layout')

@section('content')
<h3 class="mb-3">แก้ไขยี่ห้อ</h3>

<form method="POST" action="{{ route('brands.update', $brand->brand_id) }}" class="row g-3">
  @csrf @method('PUT')

  <div class="col-md-6">
    <label class="form-label">ชื่อยี่ห้อ</label>
    <input class="form-control" name="brand_name" value="{{ $brand->brand_name }}" required>
  </div>

  <div class="col-md-6">
    <label class="form-label">ประเทศ</label>
    <input class="form-control" name="country" value="{{ $brand->country }}" required>
  </div>

  <div class="col-12 d-flex gap-2">
    <button class="btn btn-primary">อัปเดต</button>
    <a class="btn btn-secondary" href="{{ route('brands.index') }}">ย้อนกลับ</a>
  </div>
</form>
@endsection
