<!DOCTYPE html>
<html>
<head>
    <title>TV Video Player</title>
    <style>
        body { margin: 0; background: black; }
        video { width: 95vw; height: 95vh; object-fit: cover; }
    </style>
</head>
<body style="text-align:center;">
<video id="tvVideo" autoplay muted playsinline loop></video>

<script>
let video = document.getElementById('tvVideo');
let playList = [];
let currentIndex = 0;
let lastCommandHash = '';

// Event binding FIRST
video.addEventListener('ended', () => {
    console.log('Video ended');
    currentIndex++;
    if (currentIndex < playList.length) {
        playVideoAtIndex(currentIndex);
    } else {
        console.log('Playlist complete');
    }
});

async function checkCommand() {
    try {
        const res = await fetch("{{ route('tv.command', ['tv_id' => $tvId]) }}");
        const data = await res.json();

        if (data.play_list && Array.isArray(data.play_list)) {
            const newHash = JSON.stringify(data.play_list);

            if (newHash !== lastCommandHash) {
                lastCommandHash = newHash;
                playList = data.play_list;
                currentIndex = 0;
                playVideoAtIndex(currentIndex);
            }
        }
    } catch (err) {
        console.error('Error fetching command:', err);
    }
}

function playVideoAtIndex(index) {
    if (index >= playList.length) {
        console.log('End of playlist');
        return;
    }

    const url = playList[index];
    console.log('Loading video:', url);
    video.src = url;
    video.load();

    video.play().then(() => {
        console.log('Playing:', url);
    }).catch((err) => {
        console.error('Play error:', err);
        // skip to next if error
        currentIndex++;
        playVideoAtIndex(currentIndex);
    });
}

setInterval(checkCommand, 5000);
checkCommand();
</script>


</body>
</html>
