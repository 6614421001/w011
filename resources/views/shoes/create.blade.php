@extends('layout')

@section('content')
<h3 class="mb-3">เพิ่มรองเท้า</h3>

<form method="POST" action="{{ route('shoes.store') }}" class="row g-3">
  @csrf

  <div class="col-md-6">
    <label class="form-label">ชื่อรุ่น</label>
    <input name="model_name" class="form-control" required>
  </div>

  <div class="col-md-6">
    <label class="form-label">สี</label>
    <input name="color" class="form-control" required>
  </div>

  <div class="col-md-3">
    <label class="form-label">ไซซ์</label>
    <input name="size" type="number" class="form-control" required>
  </div>

  <div class="col-md-3">
    <label class="form-label">ราคา</label>
    <input name="price" type="number" step="0.01" class="form-control" required>
  </div>

  <div class="col-md-3">
    <label class="form-label">คงเหลือ</label>
    <input name="stock" type="number" class="form-control" required>
  </div>

  <div class="col-md-3">
    <label class="form-label">วันที่วางขาย</label>
    <input name="release_date" type="date" class="form-control" required>
  </div>

  <div class="col-md-6">
    <label class="form-label">ยี่ห้อ</label>
    <select name="brand_id" class="form-select" required>
      <option value="">-- เลือกยี่ห้อ --</option>
      @foreach($brands as $b)
        <option value="{{ $b->brand_id }}">{{ $b->brand_name }}</option>
      @endforeach
    </select>
  </div>

  <div class="col-md-6">
    <label class="form-label">หมวดหมู่</label>
    <select name="category_id" class="form-select" required>
      <option value="">-- เลือกหมวด --</option>
      @foreach($categories as $c)
        <option value="{{ $c->category_id }}">{{ $c->category_name }}</option>
      @endforeach
    </select>
  </div>

  <div class="col-12 d-flex gap-2">
    <button class="btn btn-primary">บันทึก</button>
    <a class="btn btn-secondary" href="{{ route('shoes.index') }}">ย้อนกลับ</a>
  </div>
</form>
@endsection
