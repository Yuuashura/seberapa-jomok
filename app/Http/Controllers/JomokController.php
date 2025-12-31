<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class JomokController extends Controller
{
    private $images = [
        'normal' => 'images/jomok-levels/normal.jpg',
        'stadium1' => 'images/jomok-levels/stadium1.jpg',
        'junior' => 'images/jomok-levels/junior.jpg',
        'senior' => 'images/jomok-levels/senior.jpg',
        'sepuh' => 'images/jomok-levels/sepuh.jpg',
        'legendary' => 'images/jomok-levels/legendary.jpg',
    ];

    private $descriptions = [
        "Normal" => ["Masih aman!", "Pertahankan!", "Jangan terpengaruh teman!", "Level bersih!"],
        "Stadium 1" => ["Mulai waspada!", "Awas gejala!", "Jangan dibiarkan!", "Sedikit-sedikit!"],
        "Junior" => ["Sudah mulai parah!", "Butuh pengobatan!", "Hati-hati nular!", "Sudah terlatih!"],
        "Senior" => ["Sudah kronis!", "Butuh terapi!", "Expert level!", "Master jomok!"],
        "Sepuh" => ["Master jomok!", "Level guru!", "Sudah tidak bisa disembuhkan!", "Legenda hidup!"],
        "JOMOK LEGENDARY" => ["LEGENDARY!", "MITOS HIDUP!", "TINGKAT DEWA!", "JOMOK SEJATI!"]
    ];

    private $quotes = [
        "Jomok itu bukan pilihan, tapi takdir!",
        "Semakin jomok, semakin bahagia!",
        "Jomok level: Expert",
        "Ini bukan sekedar jomok, ini seni!",
        "Jomok adalah jalan ninjaku!",
        "Dari jomok kita belajar tentang kehidupan!",
        "Jomok itu relatif, yang penting happy!",
        "Tingkat jomokmu mencerminkan pengalaman hidup!",
    ];

    public function index()
    {
        return view('index');
    }

    public function cek(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:50'
        ]);

        $nama = $request->input('nama');
        $persen = rand(0, 100);

        // Cheat codes
        $cheatCodes = $this->getCheatCodeResult($nama, $persen);
        $persen = $cheatCodes['persen'];

        // Get result details
        $result = $this->getResultDetails($persen, $nama);

        // Log activity
        Log::info('Cek Jomok: ' . $nama . ' - ' . $persen . '% - ' . $result['status']);

        return view('index', array_merge([
            'nama' => $nama,
            'persen' => $persen,
            'quote' => $this->quotes[array_rand($this->quotes)],
        ], $result));
    }

    private function getCheatCodeResult($nama, $persen)
    {
        $lowerNama = strtolower($nama);

        if ($lowerNama == 'jomok' || $lowerNama == 'ganteng' || $lowerNama == 'keren') {
            return ['persen' => 100, 'special' => true];
        } elseif ($lowerNama == 'normal' || $lowerNama == 'baik' || $lowerNama == 'santai') {
            return ['persen' => 10, 'special' => true];
        } elseif ($lowerNama == 'admin' || $lowerNama == 'developer') {
            return ['persen' => rand(1, 100), 'special' => true];
        }

        return ['persen' => $persen, 'special' => false];
    }

    private function getResultDetails($persen, $nama)
    {
        $status = $this->getStatus($persen);
        $imageKey = strtolower(str_replace(' ', '', $status));

        // Default to first available image
        $imageFile = $this->images[$imageKey] ?? $this->images['normal'];

        // Check if file exists
        $imagePath = public_path($imageFile);
        if (!file_exists($imagePath)) {
            // Use fallback
            $img = "https://api.dicebear.com/7.x/avataaars/svg?seed=" . urlencode($nama) . "&background=%230f172a&color=%23fbbf24";
        } else {
            $img = asset($imageFile);
        }

        return [
            'status' => $status,
            'img' => $img,
            'color' => $this->getColor($persen),
            'emoji' => $this->getEmoji($persen),
            'desc' => $this->descriptions[$status][array_rand($this->descriptions[$status])]
        ];
    }

    private function getStatus($persen)
    {
        if ($persen <= 20)
            return "Normal";
        if ($persen <= 40)
            return "Stadium 1";
        if ($persen <= 60)
            return "Junior";
        if ($persen <= 80)
            return "Senior";
        if ($persen <= 95)
            return "Sepuh";
        return "JOMOK LEGENDARY";
    }

    private function getColor($persen)
    {
        if ($persen <= 20)
            return "from-green-500 to-emerald-500";
        if ($persen <= 40)
            return "from-yellow-500 to-amber-500";
        if ($persen <= 60)
            return "from-orange-500 to-yellow-500";
        if ($persen <= 80)
            return "from-red-500 to-orange-500";
        if ($persen <= 95)
            return "from-purple-500 to-red-500";
        return "from-red-600 via-yellow-500 to-red-600";
    }

    private function getEmoji($persen)
    {
        if ($persen <= 20)
            return "😇";
        if ($persen <= 40)
            return "😏";
        if ($persen <= 60)
            return "😎";
        if ($persen <= 80)
            return "🤪";
        if ($persen <= 95)
            return "👴";
        return "🔥";
    }

    public function apiCek($nama = null)
    {
        if (!$nama) {
            return response()->json([
                'error' => 'Nama tidak boleh kosong',
                'contoh' => '/api/cek-jomok/NamaAnda'
            ], 400);
        }

        $persen = rand(0, 100);
        $status = $this->getStatus($persen);

        return response()->json([
            'nama' => $nama,
            'persen' => $persen,
            'status' => $status,
            'emoji' => $this->getEmoji($persen),
            'pesan' => 'Cek kadar jomokmu dengan lengkap di website kami!',
            'timestamp' => now()->format('Y-m-d H:i:s')
        ]);
    }
}