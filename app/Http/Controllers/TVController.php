<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use App\Models\Media;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class TVController extends Controller
{
    public function getCommand($tvId)
    {
        $command = Cache::get("tv_command_$tvId");
        return response()->json($command ?? []);
    }

    public function sendCommand(Request $request)
    {
        $tvId = $request->screen_id;
        $image_url = $request->image_url;
        $video_url = $request->video_url;

        // $play_list = [env('APP_URL').'/storage/videos/'.$play.'/video-1.mp4', env('APP_URL').'/storage/videos/'.$play.'/video-2.mp4'];
        // Cache::put("tv_command_$tvId", ['play_list' => $play_list], now()->addMinutes(10));

        $play_list = [
            'image_url' => $request->image_url,
            'video_url' => $request->video_url,
        ];
        Cache::put("tv_command_$tvId", ['play_list' => $play_list], now()->addMinutes(10));
        return redirect()->back()->with([
            'success' => 'Screen play command sent!',
            'selected_image_url' => $request->image_url,
            'selected_video_url' => $request->video_url,
        ]);
        dd("Screen Play Command Sent!");
        //  return back()->with('success', 'Command sent');
    }

    public function findTV(request $request)
    {
        return view('tv-player', ['tvId' => $request->tv_id]);
    }
    public function createMedia(Request $request)
    {
        return view('create-media');
    }
    public function storeMedia(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'media' => 'required|file|mimes:jpg,jpeg,png,gif,webp,mp4,mov,mkv,webm,avi'
        ]);

        $file = $request->file('media');
        $mime = $file->getMimeType();
        $isImage = str_starts_with($mime, 'image/');
        $type = $isImage ? 'photo' : 'video';

        $folder = $isImage ? 'images' : 'videos';
        $file_url = $file->store($folder, 'public');

        $data = [
            'name' => $request->name,
            'url' => $file_url,
        ];
        if (Schema::hasColumn('media', 'type')) {
            $data['type'] = $type;
        }
        Media::create($data);

        return redirect()->back()->with('success', ucfirst($type).' uploaded successfully!');
    }

    public function deleteMedia(Media $media)
    {
        if ($media->url) {
            Storage::disk('public')->delete($media->url);
        }
        $media->delete();
        return redirect()->back()->with('danger', 'Media deleted successfully!');
    }
}
