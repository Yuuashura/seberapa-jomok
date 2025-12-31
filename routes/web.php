<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JomokController;

Route::get('/', [JomokController::class, 'index']);
Route::post('/cek', [JomokController::class, 'cek']);
Route::get('/api/cek-jomok/{nama?}', [JomokController::class, 'apiCek']);

// Redirect jik   a akses /cek via GET
Route::get('/cek', function () {
    return redirect('/')->with('info', 'Silakan masukkan nama terlebih dahulu!');
});

// Route untuk melihat gambar
Route::get('/gambar-jomok', function () {
    $images = [];
    $path = public_path('images/jomok-levels');
    
    if (file_exists($path)) {
        $files = scandir($path);
        foreach ($files as $file) {
            if (!in_array($file, ['.', '..']) && in_array(pathinfo($file, PATHINFO_EXTENSION), ['png', 'jpg', 'jpeg', 'gif'])) {
                $images[] = [
                    'nama' => $file,
                    'url' => asset('images/jomok-levels/' . $file),
                    'size' => filesize($path . '/' . $file),
                    'modified' => date('Y-m-d H:i:s', filemtime($path . '/' . $file))
                ];
            }
        }
    }
    
    return response()->json([
        'total_gambar' => count($images),
        'gambar' => $images,
        'path' => $path,
        'note' => 'Pastikan gambar dengan nama: normal.png, stadium1.png, junior.png, senior.png, sepuh.png, legendary.png'
    ]);
});

// Fallback route
Route::fallback(function () {
    return redirect('/');
});