<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TVController;
use App\Models\Media;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('adminpanel')
        : redirect()->route('login');
});

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');



Route::get('/tv/command/{tv_id}', [TVController::class, 'getCommand'])->name('tv.command');
Route::get('tv-player', [TVController::class, 'findTV']);

Route::post('send-command', [TVController::class, 'sendCommand'])->name('send.command');
Route::get('admin-panel', function(){
    if (Schema::hasColumn('media', 'type')) {
        $photos = Media::where('type', 'photo')->orderBy('created_at', 'desc')->get();
        $videos = Media::where('type', 'video')->orderBy('created_at', 'desc')->get();
    } else {
        $all = Media::orderBy('created_at', 'desc')->get();
        $photos = $all->filter(function($m){
            $ext = strtolower(pathinfo($m->url, PATHINFO_EXTENSION));
            return in_array($ext, ['jpg','jpeg','png','gif','webp']);
        });
        $videos = $all->filter(function($m){
            $ext = strtolower(pathinfo($m->url, PATHINFO_EXTENSION));
            return in_array($ext, ['mp4','mov','mkv','webm','avi']);
        });
    }
    return view('admin-panel', ['photos' => $photos, 'videos' => $videos]);
})->name('adminpanel');

Route::get('create-media', [TVController::class, 'createMedia'])->name('media.create');
Route::post('store-media', [TVController::class, 'storeMedia'])->name('media.store');
Route::delete('media/{media}', [TVController::class, 'deleteMedia'])->name('media.destroy');
});
require __DIR__.'/auth.php';
