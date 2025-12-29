<?php

namespace App\Services;

use BaconQrCode\Writer;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use Illuminate\Support\Facades\Storage;

class QrService
{
    public static function generate(string $text = null, string $filename = null)
    {
        $chars = "abcdefghijklmnopqrstuvwxyz0123456789";
        $randomString = str_shuffle($chars);
        $text = $randomString;
        $filename = $filename ?? 'qr_' . md5($text . time()) . '.svg';
        $path = 'event/qrcodes/' . $filename;

        $renderer = new ImageRenderer(
            new RendererStyle(300),
            new SvgImageBackEnd()
        );

        $writer = new Writer($renderer);
        $svg = $writer->writeString($text);

        // Storage::disk('public')->makeDirectory('qrcodes');
        Storage::disk('private')->put($path, $svg);

        $qrData = ['fileName' => $filename, 'code' => $text];
        return $qrData;
    }
}
