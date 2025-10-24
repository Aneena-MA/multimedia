<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    <style>
        body { margin: 0; }
        .content-scroll { height: 420px; overflow-y: scroll; }
        /* Make scrollbar clearly visible */
        .content-scroll { scrollbar-width: thin; scrollbar-color: #adb5bd #f1f3f5; }
        .content-scroll::-webkit-scrollbar { width: 10px; }
        .content-scroll::-webkit-scrollbar-track { background: #f1f3f5; }
        .content-scroll::-webkit-scrollbar-thumb { background-color: #adb5bd; border-radius: 8px; border: 2px solid #f1f3f5; }
        /* Consistent thumbnail size for images and videos */
        .img-thumb { width: 180px; height: 110px; object-fit: cover; }
        /* Consistent preview area for both image and video */
        .preview-media { width: 100%; height: 360px; object-fit: contain; background: #f8f9fa; }
    </style>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>
<body class="bg-light text-dark mb-2">
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
      <a class="navbar-brand" href="#"><i class="bi bi-tv-fill me-2"></i>Screen Management</a>
      <div class="d-flex align-items-center gap-3 ms-auto">
        <div class="text-end text-white-50 small d-none d-md-block">
          <span id="currentTime"></span>
        </div>
        <form action="{{ route('logout') }}" method="POST" class="d-inline">
          @csrf
          <button type="submit" class="btn btn-outline-light btn-sm">
            <i class="bi bi-box-arrow-right me-1"></i> Logout
          </button>
        </form>
      </div>
    </div>
  </nav>
  
  <div class="container-fluid py-3">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if(session('danger'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('danger') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        <div class="row g-3">
            <div class="col-12 col-md-4">
                <div class="card mb-3">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="bi bi-image me-2 text-secondary"></i>Images</h5>
                    </div>
                    <div class="card-body content-scroll">
                        @forelse ($photos as $photo)
                            <div class="d-flex align-items-center justify-content-between mb-2 gap-2">
                                <img src="/storage/{{ $photo->url }}" width="180" id="image-{{ $photo->id }}" class="img-thumb rounded border"/>
                                <div class="d-flex align-items-center gap-1">
                                    <button class="btn btn-primary btn-sm rounded-circle d-inline-flex align-items-center justify-content-center" style="width:32px;height:32px" onclick="updatePanel('image-{{ $photo->id }}')" data-bs-toggle="tooltip" data-bs-title="Send to panel">
                                        <i class="bi bi-box-arrow-in-right"></i>
                                    </button>
                                    <form action="{{ route('media.destroy', $photo->id) }}" method="POST" onsubmit="return confirm('Delete this image?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm rounded-circle d-inline-flex align-items-center justify-content-center" style="width:32px;height:32px" data-bs-toggle="tooltip" data-bs-title="Delete image">
                                            <i class="bi bi-trash3-fill"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="text-muted small">No images uploaded yet.</div>
                        @endforelse
                    </div>
                </div>
                <div class="card">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="bi bi-film me-2 text-secondary"></i>Videos</h5>
                    </div>
                    <div class="card-body content-scroll">
                        @forelse ($videos as $video)
                            <div class="d-flex align-items-center justify-content-between mb-2 gap-2">
                                <video src="/storage/{{ $video->url }}" width="180" id="video-{{ $video->id }}" class="img-thumb rounded border"></video>
                                <div class="d-flex align-items-center gap-1">
                                    <button class="btn btn-primary btn-sm rounded-circle d-inline-flex align-items-center justify-content-center" style="width:32px;height:32px" onclick="updatePanel('video-{{ $video->id }}', false)" data-bs-toggle="tooltip" data-bs-title="Send to panel">
                                        <i class="bi bi-box-arrow-in-right"></i>
                                    </button>
                                    <form action="{{ route('media.destroy', $video->id) }}" method="POST" onsubmit="return confirm('Delete this video?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm rounded-circle d-inline-flex align-items-center justify-content-center" style="width:32px;height:32px" data-bs-toggle="tooltip" data-bs-title="Delete video">
                                            <i class="bi bi-trash3-fill"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="text-muted small">No videos uploaded yet.</div>
                        @endforelse
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-8">
                <div class="row g-3">
                    <div class="col-12 col-lg-8">
                        <div class="card h-100">
                            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">Manage Screen Content</h5>
                                <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#addMediaModal">
                                    <i class="bi bi-plus-circle me-1"></i>Add Media
                                </button>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('send.command') }}" method="POST" id="myForm">
                                    @csrf
                                    <div class="row g-3 align-items-center mb-3">
                                        <div class="col-sm-6">
                                            <label for="screen_id" class="form-label">Screen</label>
                                            <select name="screen_id" class="form-select" id="screen_id" required>
                                                <option value="">Choose a Screen</option>
                                                <option value="TV001">Screen Type 1 (TV001)</option>
                                                <option value="TV002">Screen Type 2 (TV002)</option>
                                            </select>
                                        </div>
                                    </div>
                                    <p class="text-muted">Choose a Photo and a Video to Play</p>
                                    <input type="hidden" value="" name="image_url" id="image_url" />
                                    <input type="hidden" value="" name="video_url" id="video_url" />
                                    <div class="text-danger small mb-2" id="error_msg" style="display:none;">Choose a Photo and a Video</div>
                                    <button type="submit" name="send" class="btn btn-primary"><i class="bi bi-play-fill me-1"></i>Start Screen Play</button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-4">
                        <div class="card h-100">
                            <div class="card-header bg-white">
                                <h6 class="mb-0">Currently Playing Screens</h6>
                            </div>
                            <div class="card-body">
                                <ul class="list-unstyled mb-0">
                                    @if(cache()->has('tv_command_TV001'))
                                        <li class="mb-1"><i class="bi bi-check-circle-fill text-success me-1"></i> TV001</li>
                                    @endif
                                    @if(cache()->has('tv_command_TV002'))
                                        <li><i class="bi bi-check-circle-fill text-success me-1"></i> TV002</li>
                                    @endif
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row g-3 mt-1">
                    <div class="col-12 col-lg-6">
                        <div class="card h-100">
                            <div class="card-header bg-white"><h6 class="mb-0">Panel I - Image</h6></div>
                            <div class="card-body text-center" id="imagePanel">
                                <img src="" id="image-preview" alt="" class="preview-media" >
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-6">
                        <div class="card h-100">
                            <div class="card-header bg-white"><h6 class="mb-0">Panel II - Video</h6></div>
                            <div class="card-body text-center" id="videoPanel">
                                <video id="video-preview" class="preview-media" controls style="display:none;"></video>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        
        </div>
  </div>

  <!-- Add Media Modal -->
  <div class="modal fade" id="addMediaModal" tabindex="-1" aria-labelledby="addMediaModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="addMediaModalLabel">Add Media</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="addMediaForm" action="{{ route('media.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
              <label for="media-name" class="form-label">Media Name</label>
              <input type="text" id="media-name" name="name" class="form-control" placeholder="e.g. Lobby Poster, Promo Clip" required>
            </div>
            <div class="mb-3">
              <label for="media-file" class="form-label">Upload File</label>
              <input type="file" id="media-file" name="media" class="form-control" accept="image/*,video/*" required>
              <div class="form-text">Supported: images and videos</div>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" form="addMediaForm" class="btn btn-success"><i class="bi bi-upload me-1"></i> Store</button>
        </div>
      </div>
    </div>
  </div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
<script>
    function updatePanel(image_id, is_image=true)
    {
        var preview = null;
        if(is_image){
            preview = document.getElementById("image-preview");
            document.getElementById("image_url").value = document.getElementById(image_id).src;
        }
        else{
            preview = document.getElementById("video-preview");
            document.getElementById("video_url").value = document.getElementById(image_id).src;
        }
        preview.style.display = 'block';
        preview.src = document.getElementById(image_id).src;
    }

    document.getElementById('myForm').addEventListener('submit', function(e) {
    // Prevent form submission by default
    e.preventDefault();

    // Run custom validation
    if (validateForm()) {
        // If valid, submit form manually
        this.submit();
    } 
});


    function validateForm()
    {
        const screen = document.getElementById("screen_id");
        const image_url = document.getElementById("image_url");
        const video_url = document.getElementById("video_url");
        const error_msg = document.getElementById("error_msg");
        error_msg.style.display = 'none';

        if(image_url.value == '' || video_url.value == ''){
            error_msg.style.display = 'block';
            return false;
        }

        return true;
    }

    // simple current time display in navbar
    function updateTime() {
        const el = document.getElementById('currentTime');
        if (!el) return;
        const now = new Date();
        el.textContent = now.toLocaleString();
    }
    updateTime();
    setInterval(updateTime, 1000);

    // enable tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    tooltipTriggerList.forEach(function (tooltipTriggerEl) {
      new bootstrap.Tooltip(tooltipTriggerEl)
    })

    // restore previews after redirect if present
    const flashedImage = @json(session('selected_image_url'));
    const flashedVideo = @json(session('selected_video_url'));
    if (flashedImage) {
        const imgPrev = document.getElementById('image-preview');
        imgPrev.src = flashedImage;
        imgPrev.style.display = 'block';
        const imgInput = document.getElementById('image_url');
        if (imgInput) imgInput.value = flashedImage;
    }
    if (flashedVideo) {
        const vidPrev = document.getElementById('video-preview');
        vidPrev.src = flashedVideo;
        vidPrev.style.display = 'block';
        const vidInput = document.getElementById('video_url');
        if (vidInput) vidInput.value = flashedVideo;
    }
</script>
</body>
</html>
