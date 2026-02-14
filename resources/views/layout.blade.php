<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Nike Shoes</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

  <nav class="mb-4 d-flex gap-2">
    <a class="btn btn-outline-primary" href="{{ route('shoes.index') }}">Shoes</a>
    <a class="btn btn-outline-primary" href="{{ route('brands.index') }}">Brands</a>
    <a class="btn btn-outline-primary" href="{{ route('categories.index') }}">Categories</a>
  </nav>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  @if($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach($errors->all() as $e)
          <li>{{ $e }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <div class="container">
    @yield('content')
  </div>

</body>
</html>
