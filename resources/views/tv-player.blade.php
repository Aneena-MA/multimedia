<!DOCTYPE html>
<html>
<head>
    <title>Video Playlist Test</title>
    <style>
        body { margin: 0; height:100vh; background: black; }
        video { object-fit: cover; }
    </style>
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
</head>
<body class="bg-dark d-flex align-items-center">

    <div class="w-50 mx-2">
        <img src="" alt="" id="tvImage" class="img-fluid w-100"/>
    </div>
    <div class="w-50">
        <video id="tvVideo" autoplay muted playsinline controls loop class="img-fluid w-100"></video>
    </div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
<script>
const video = document.getElementById('tvVideo');
const image = document.getElementById('tvImage');

let playlist = null;
async function checkCommand() {
    try {
const res = await fetch("{{ route('tv.command', ['tv_id' => $tvId]) }}");
        const data = await res.json();

        // Only update playlist if it changed
        const newPlaylist = data.play_list || [];

       // video.src = newPlaylist.video_url;
        image.src = newPlaylist.image_url;

        // Compare newPlaylist with existing playlist to avoid reset if same
        if (JSON.stringify(newPlaylist) !== JSON.stringify(playlist)) {
           // playlist.length = 0;  // Clear current playlist
            playlist = newPlaylist;
            video.src = newPlaylist.video_url;
           // newPlaylist.forEach(el => playlist.push(el));
           // currentIndex = 0;
           // playCurrent();
      }
    }
     catch (err) {
        console.error('Error:', err);
    } 
    }

let currentIndex = 0;

video.addEventListener('ended', () => {
    console.log('Video ended');
    currentIndex++;
    if (currentIndex < playlist.length) {
        video.src = playlist[currentIndex];
        video.load();
        video.play();
    } else {
        console.log('All done');
    }
});

function playCurrent() {
    video.src = playlist[currentIndex];
    video.load();
    video.play();
}

setInterval(checkCommand, 5000);
checkCommand();
</script>
</body>
</html>
