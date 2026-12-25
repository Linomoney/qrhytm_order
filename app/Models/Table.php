<?php

namespace App\Models;

use chillerlan\QRCode\Common\EccLevel;
use chillerlan\QRCode\Output\QRMarkupSVG;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Table extends Model
{
    use HasFactory;

    protected $table = 'table';

    protected $fillable = [
        'table_number',
        'qr_slug',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * Pesanan yang dibuat dari meja ini.
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Signature HMAC-SHA256 agar URL QR tidak bisa dipalsukan dengan mengubah nomor meja di URL.
     */
    public function qrSignature(): string
    {
        return substr(
            hash_hmac('sha256', $this->table_number . '|' . $this->qr_slug, (string) config('app.key')),
            0,
            16
        );
    }

    public function hasValidSignature(?string $sig): bool
    {
        if (! $sig) {
            return false;
        }

        return hash_equals($this->qrSignature(), $sig);
    }

    /**
     * URL bertanda tangan (signed) yang ditanam di QR Code meja.
     */
    public function signedQrUrl(): string
    {
        return route('customer.table.scan', [
            'table' => $this->table_number,
            'sig' => $this->qrSignature(),
        ]);
    }

    /**
     * Generate SVG QR Code offline untuk dicetak pada stiker/tent card meja.
     */
    public function qrSvg(): string
    {
        $options = new QROptions([
            'outputType' => QRMarkupSVG::class,
            'outputBase64' => false,
            'eccLevel' => EccLevel::M,
            'addQuietzone' => true,
        ]);

        return (new QRCode($options))->render($this->signedQrUrl());
    }
}
