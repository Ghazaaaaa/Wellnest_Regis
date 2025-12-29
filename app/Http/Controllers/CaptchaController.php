<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Session;
use Storage;

class CaptchaController extends Controller
{
    public static function generateCaptcha()
    {
    // Hapus CAPTCHA lama jika ada
    // $this->deleteAllCaptchas();

    // Karakter yang diizinkan (angka dan huruf kecil, tanpa i, q, j, a)
    $characters = 'bcdefghkmnprstuvwxyz';
    $captchaCode = '';

    // Buat kode CAPTCHA dengan 3 karakter
    for ($i = 0; $i < 3; $i++) {
        $captchaCode .= $characters[rand(0, strlen($characters) - 1)];
    }

    // Simpan kode CAPTCHA di session
    Session::put('captcha_code', $captchaCode);

    // Ukuran gambar CAPTCHA
    $width = 150;
    $height = 50;

    // Buat gambar
    $image = imagecreate($width, $height);

    // Warna background dan teks
    $backgroundColor = imagecolorallocate($image, 255, 255, 255); // Putih
    $textColor = imagecolorallocate($image, 0, 0, 0); // Hitam
    $lineColor = imagecolorallocate($image, 64, 64, 64); // Warna untuk garis

    // Tambahkan distorsi garis acak
    for ($i = 0; $i < 5; $i++) {
        imageline($image, rand(0, $width), rand(0, $height), rand(0, $width), rand(0, $height), $lineColor);
    }

    // Path ke font TTF (pastikan kamu sudah meng-upload font ini di direktori storage)
    $fontPath = 'fonts/arial/arial.ttf' ; // Ganti dengan path font kamu

    // Ukuran font lebih besar
    $fontSize = 24;

    // Posisi teks
    $x = 20;
    $y = 35; // Atur posisi vertikal teks agar terlihat di tengah gambar

    // Tulis teks CAPTCHA dengan font TTF
    imagettftext($image, $fontSize, 0, $x, $y, $textColor, $fontPath, $captchaCode);

    // Simpan gambar CAPTCHA ke storage menggunakan Laravel Storage
    ob_start(); // Mulai output buffering
    imagepng($image); // Tulis gambar PNG ke buffer
    $imageContent = ob_get_clean(); // Ambil isi buffer

    // Path di storage untuk menyimpan CAPTCHA
    // $filePath = 'public/captcha/captcha_' . time() . '.png';
    $fileName = 'captcha_' . time() . '.png';
    $filePath = 'public/captcha/'.$fileName; 


    // Simpan gambar CAPTCHA ke storage
    Storage::put($filePath, $imageContent);

    // Menghancurkan gambar untuk membebaskan memori
    imagedestroy($image);

    // Simpan path gambar di session untuk nanti dihapus
    Session::put('captcha_image', $filePath);

    // Kembalikan URL gambar CAPTCHA
    return $fileName;
}

// public function deleteAllCaptchas()
// {
//     // Ambil semua file di folder captcha di storage
//     $files = Storage::files('captcha');

//     // Hapus semua file di folder captcha
//     foreach ($files as $file) {
//         Storage::delete($file); // Hapus file dari storage
//     }
// }
}

