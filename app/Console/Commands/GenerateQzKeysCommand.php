<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class GenerateQzKeysCommand extends Command
{
    protected $signature = 'qz:generate-keys {--force : Timpa file sertifikat dan private key yang sudah ada}';

    protected $description = 'Buat pasangan kunci RSA (self-signed certificate + private key) untuk auto-sign QZ Tray';

    public function handle(): int
    {
        if (! extension_loaded('openssl')) {
            $this->error('Ekstensi PHP openssl tidak aktif.');

            return self::FAILURE;
        }

        $certPath = $this->resolvePath((string) config('alarm.apotek_print.certificate_path'));
        $keyPath = $this->resolvePath((string) config('alarm.apotek_print.private_key_path'));

        if (! $this->option('force') && (File::exists($certPath) || File::exists($keyPath))) {
            $this->warn('File sertifikat atau private key QZ Tray sudah ada. Gunakan --force untuk menimpa.');
            $this->line('Certificate: ' . $certPath);
            $this->line('Private key: ' . $keyPath);

            return self::SUCCESS;
        }

        File::ensureDirectoryExists(dirname($certPath));
        File::ensureDirectoryExists(dirname($keyPath));

        $opensslConfig = [
            'digest_alg' => 'sha512',
            'private_key_bits' => 2048,
            'private_key_type' => OPENSSL_KEYTYPE_RSA,
        ];

        $cnfPath = $this->detectOpenSslConfig();
        if ($cnfPath !== null) {
            $opensslConfig['config'] = $cnfPath;
        }

        $privateKey = @openssl_pkey_new($opensslConfig);
        if ($privateKey === false) {
            $this->error('Gagal membuat private key RSA: ' . (openssl_error_string() ?: 'unknown error'));

            return self::FAILURE;
        }

        $dn = [
            'countryName' => 'ID',
            'stateOrProvinceName' => 'Kalimantan Selatan',
            'localityName' => 'Banjarbaru',
            'organizationName' => 'RSU Nirwana',
            'organizationalUnitName' => 'Portal Alarm Apotek',
            'commonName' => 'portalalarm.rsunirwana.local',
        ];

        $csr = @openssl_csr_new($dn, $privateKey, $opensslConfig);
        if ($csr === false) {
            $this->error('Gagal membuat CSR: ' . (openssl_error_string() ?: 'unknown error'));

            return self::FAILURE;
        }

        $x509 = @openssl_csr_sign($csr, null, $privateKey, 3650, $opensslConfig);
        if ($x509 === false) {
            $this->error('Gagal menandatangani sertifikat X.509: ' . (openssl_error_string() ?: 'unknown error'));

            return self::FAILURE;
        }

        $certOut = '';
        $keyOut = '';
        if (! openssl_x509_export($x509, $certOut) || ! openssl_pkey_export($privateKey, $keyOut, null, $opensslConfig)) {
            $this->error('Gagal mengekspor sertifikat atau private key.');

            return self::FAILURE;
        }

        File::put($certPath, $certOut);
        File::put($keyPath, $keyOut);

        $this->info('Sertifikat dan private key QZ Tray berhasil dibuat.');
        $this->line('Certificate: ' . $certPath);
        $this->line('Private key: ' . $keyPath);

        return self::SUCCESS;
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

    private function detectOpenSslConfig(): ?string
    {
        $envConf = getenv('OPENSSL_CONF');
        if (is_string($envConf) && $envConf !== '' && is_file($envConf)) {
            return $envConf;
        }

        $candidates = [
            dirname(PHP_BINARY) . DIRECTORY_SEPARATOR . 'extras' . DIRECTORY_SEPARATOR . 'ssl' . DIRECTORY_SEPARATOR . 'openssl.cnf',
            'C:\\xampp\\php\\extras\\ssl\\openssl.cnf',
            'C:\\xampp\\apache\\conf\\openssl.cnf',
            '/etc/ssl/openssl.cnf',
        ];

        foreach ($candidates as $candidate) {
            if (is_file($candidate)) {
                return $candidate;
            }
        }

        return null;
    }
}
