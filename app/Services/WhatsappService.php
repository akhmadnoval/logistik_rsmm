<?php

namespace App\Services;

use App\Models\Setting;
use App\Models\WhatsappLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsappService
{
    /**
     * Send WhatsApp notification for "Siap Diambil" status.
     *
     * @param  array{request_id: int, phone: string, nama: string, unit: string, tiket: string}  $data
     */
    public function sendReadyNotification(array $data): bool
    {
        $gatewayUrl = Setting::getValue('wa_gateway_url', 'https://api.fonnte.com/send');
        $token = Setting::getValue('wa_gateway_token', '');
        $template = Setting::getValue('wa_message_template', 'Pesanan {tiket} dari {unit} siap diambil.');

        $message = str_replace(
            ['{nama}', '{unit}', '{tiket}'],
            [$data['nama'], $data['unit'], $data['tiket']],
            $template
        );

        $phone = $this->formatPhone($data['phone']);

        $log = WhatsappLog::create([
            'request_id' => $data['request_id'],
            'phone' => $phone,
            'message' => $message,
            'status' => 'pending',
        ]);

        if (empty($token)) {
            $log->update(['status' => 'failed', 'response' => 'Token WA Gateway belum dikonfigurasi.']);
            Log::warning('WhatsApp gateway token not configured.');

            return false;
        }

        try {
            $response = Http::withToken($token)->post($gatewayUrl, [
                'target' => $phone,
                'message' => $message,
            ]);

            $log->update([
                'status' => $response->successful() ? 'sent' : 'failed',
                'response' => $response->body(),
                'sent_at' => now(),
            ]);

            return $response->successful();
        } catch (\Exception $e) {
            $log->update([
                'status' => 'failed',
                'response' => $e->getMessage(),
            ]);

            Log::error('WhatsApp send failed: '.$e->getMessage());

            return false;
        }
    }

    /**
     * Format phone number to international format.
     */
    private function formatPhone(string $phone): string
    {
        $phone = preg_replace('/[^0-9]/', '', $phone);

        if (str_starts_with($phone, '08')) {
            $phone = '62'.substr($phone, 1);
        }

        return $phone;
    }
}
