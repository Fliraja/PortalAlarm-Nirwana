<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\File;

class QzTrayController extends Controller
{
    public function certificate(): Response
    {
        $certPath = $this->resolvePath((string) config('alarm.apotek_print.certificate_path'));

        if (! File::exists($certPath)) {
            return response(
                'Sertifikat QZ Tray belum tersedia. Jalankan php artisan qz:generate-keys di server.',
                404,
                ['Content-Type' => 'text/plain; charset=UTF-8']
            );
        }

        return response(File::get($certPath), 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Cache-Control' => 'no-store',
        ]);
    }

    public function sign(Request $request): Response
    {
        if ($request->isJson() || $request->has('request')) {
            $payload = $request->input('request');
            $payload = is_string($payload) ? $payload : '';
        } else {
            $raw = $request->getContent();
            $payload = is_string($raw) ? $raw : '';
        }

        if ($payload === '') {
            return response('Payload request wajib diisi.', 422, [
                'Content-Type' => 'text/plain; charset=UTF-8',
            ]);
        }

        $keyPath = $this->resolvePath((string) config('alarm.apotek_print.private_key_path'));
        if (! File::exists($keyPath)) {
            return response(
                'Private key QZ Tray belum tersedia. Jalankan php artisan qz:generate-keys di server.',
                500,
                ['Content-Type' => 'text/plain; charset=UTF-8']
            );
        }

        $privateKey = openssl_pkey_get_private(File::get($keyPath));
        if ($privateKey === false) {
            return response('Private key QZ Tray tidak valid.', 500, [
                'Content-Type' => 'text/plain; charset=UTF-8',
            ]);
        }

        $signature = '';
        $ok = openssl_sign($payload, $signature, $privateKey, OPENSSL_ALGO_SHA512);
        if (! $ok) {
            return response('Gagal menandatangani request QZ Tray.', 500, [
                'Content-Type' => 'text/plain; charset=UTF-8',
            ]);
        }

        return response(base64_encode($signature), 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Cache-Control' => 'no-store',
        ]);
    }

    private function resolvePath(string $path): string
    {
        if ($path === '') {
            return storage_path('app/qz/digital-certificate.txt');
        }

        if (str_starts_with($path, '/') || preg_match('/^[A-Za-z]:[\\\\\/]/', $path) === 1) {
            return $path;
        }

        return base_path($path);
    }
}
