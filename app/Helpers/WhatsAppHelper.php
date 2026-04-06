<?php

namespace App\Helpers;

class WhatsAppHelper
{
    const PHONE = '62895343346237';
    const BASE_URL = 'https://wa.me/';

    public static function buildMessage(array $data): string
    {
        $service     = $data['service']     ?? 'Belum dipilih';
        $package     = $data['package']     ?? 'Belum dipilih';
        $budget      = $data['budget']      ?? 'Belum ditentukan';
        $description = $data['description'] ?? '-';
        $name        = $data['name']        ?? 'Kak';

        return "Halo kak 👋\n"
            . "Saya *{$name}* tertarik dengan layanan Digital Creative Value.\n\n"
            . "📋 *Detail Pesanan:*\n"
            . "• Layanan   : {$service}\n"
            . "• Paket     : {$package}\n"
            . "• Budget    : {$budget}\n"
            . "• Deskripsi : {$description}\n\n"
            . "Mohon info lebih lanjut ya kak 🙏";
    }

    public static function buildUrl(array $data): string
    {
        $message = self::buildMessage($data);
        return self::BASE_URL . self::PHONE . '?text=' . rawurlencode($message);
    }

    public static function quickUrl(string $text = ''): string
    {
        $msg = $text ?: "Halo kak 👋 Saya ingin konsultasi tentang layanan Digital Creative Value.";
        return self::BASE_URL . self::PHONE . '?text=' . rawurlencode($msg);
    }
}
