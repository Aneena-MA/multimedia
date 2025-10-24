<!DOCTYPE html>
<html>
<head>
    <title>Add Media</title>
    <style>
        body { margin: 0; }
    </style>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>
<body class="bg-light">
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
      <a class="navbar-brand" href="{{ route('adminpanel') }}"><i class="bi bi-tv-fill me-2"></i>Screen Management</a>
      <div class="d-flex align-items-center gap-3 ms-auto">
        <div class="text-end text-white-50 small d-none d-md-block">
          <span id="currentTime"></span>
        </div>
        <a href="{{ route('adminpanel') }}" class="btn btn-outline-light btn-sm"><i class="bi bi-arrow-left me-1"></i> Back</a>
        <form action="{{ route('logout') }}" method="POST" class="d-inline">
          @csrf
          <button type="submit" class="btn btn-outline-light btn-sm">
            <i class="bi bi-box-arrow-right me-1"></i> Logout
          </button>
        </form>
      </div>
    </div>
  </nav>
  <div class="container py-4">
    <div class="row justify-content-center">
      <div class="col-12 col-md-8 col-lg-6">
        <h4 class="mb-3">Add Media</h4>

        @if(session('success'))
          <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        @endif

        @if ($errors->any())
          <div class="alert alert-danger">
            <div class="fw-semibold mb-1">Please fix the following:</div>
            <ul class="mb-0">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <div class="card shadow-sm">
          <div class="card-body">
            <form action="{{ route('media.store') }}" method="POST" enctype="multipart/form-data">
              @csrf
              <div class="mb-3">
                <label for="name" class="form-label">Media Name</label>
                <input type="text" id="name" name="name" class="form-control" placeholder="e.g. Lobby Poster, Promo Clip" required>
              </div>
              <div class="mb-3">
                <label for="media" class="form-label">Upload File</label>
                <input type="file" id="media" name="media" class="form-control" accept="image/*,video/*" required>
                <div class="form-text">Supported: images and videos</div>
              </div>
              <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('adminpanel') }}" class="btn btn-light">Cancel</a>
                <button class="btn btn-success"><i class="bi bi-upload me-1"></i> Store</button>
              </div>
            </form>
          </div>
        </div>

      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
  <script>
    function updateTime() {
      const el = document.getElementById('currentTime');
      if (!el) return;
      el.textContent = new Date().toLocaleString();
    }
    updateTime();
    setInterval(updateTime, 1000);
  </script>
</body>
</html>
