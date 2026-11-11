<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'ticket_no', 'unit_id', 'requester_name', 'requester_phone',
    'is_cito', 'is_off_schedule', 'cito_reason', 'approved_by_karu',
    'status', 'submitted_at', 'sla_due_at', 'ready_at', 'handed_over_at', 'handled_by',
])]
class Request extends Model
{
    use SoftDeletes;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_cito' => 'boolean',
            'is_off_schedule' => 'boolean',
            'submitted_at' => 'datetime',
            'sla_due_at' => 'datetime',
            'ready_at' => 'datetime',
            'handed_over_at' => 'datetime',
        ];
    }

    /**
     * Unit that submitted this request.
     */
    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    /**
     * User who handled/is handling this request.
     */
    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    /**
     * Line items in this request.
     */
    public function requestItems(): HasMany
    {
        return $this->hasMany(RequestItem::class);
    }

    /**
     * Alias for requestItems.
     */
    public function items(): HasMany
    {
        return $this->hasMany(RequestItem::class);
    }

    /**
     * Status change history.
     */
    public function statusLogs(): HasMany
    {
        return $this->hasMany(RequestStatusLog::class);
    }

    /**
     * WhatsApp notifications sent for this request.
     */
    public function whatsappLogs(): HasMany
    {
        return $this->hasMany(WhatsappLog::class);
    }

    /**
     * Stock movements triggered by this request.
     */
    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    /**
     * Check if SLA has been exceeded.
     */
    public function isSlaExceeded(): bool
    {
        if (! $this->sla_due_at) {
            return false;
        }

        if (in_array($this->status, ['siap_diambil', 'selesai'])) {
            return false;
        }

        return now()->greaterThan($this->sla_due_at);
    }

    /**
     * Get remaining SLA seconds (negative if exceeded).
     */
    public function slaRemainingSeconds(): ?int
    {
        if (! $this->sla_due_at) {
            return null;
        }

        return (int) now()->diffInSeconds($this->sla_due_at, false);
    }

    /**
     * Generate a unique ticket number.
     */
    public static function generateTicketNo(): string
    {
        $date = now()->format('Ymd');
        $lastTicket = static::where('ticket_no', 'like', "TKT-{$date}-%")
            ->orderByDesc('ticket_no')
            ->value('ticket_no');

        if ($lastTicket) {
            $lastNumber = (int) substr($lastTicket, -4);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        return sprintf('TKT-%s-%04d', $date, $nextNumber);
    }

    /**
     * Generate direct WhatsApp wa.me notification link using configured message template.
     */
    public function getWhatsappLinkAttribute(): ?string
    {
        if (empty($this->requester_phone)) {
            return null;
        }

        $phone = preg_replace('/[^0-9]/', '', (string) $this->requester_phone);
        if (str_starts_with($phone, '08')) {
            $phone = '62'.substr($phone, 1);
        }

        $unitName = $this->unit->name ?? 'Unit';

        $itemsList = $this->items->map(function ($it) {
            return ($it->item->name ?? 'Barang').' ('.$it->qty.' '.($it->item->unit_of_measure ?? 'pcs').')';
        })->implode(', ');

        $defaultTemplate = "Halo {nama}, pesanan logistik Anda (No. Tiket: {tiket}) untuk unit {unit} sudah selesai disiapkan dan *SIAP DIAMBIL* di Loket Gudang Logistik RS Muhammadiyah Mardhatillah.\n\n*Rincian Barang:* {barang}\n\nMohon dapat segera diambil di loket gudang logistik. Terima kasih.";
        $template = Setting::getValue('wa_message_template', $defaultTemplate);

        $readyTime = $this->updated_at ? $this->updated_at->format('H:i').' WIB' : now()->format('H:i').' WIB';

        $message = str_replace(
            ['{nama}', '{unit}', '{tiket}', '{barang}', '{waktu}'],
            [$this->requester_name, $unitName, $this->ticket_no, $itemsList ?: '-', $readyTime],
            $template
        );

        return "https://wa.me/{$phone}?text=".rawurlencode($message);
    }
}
