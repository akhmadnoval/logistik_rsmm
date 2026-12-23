<?php

namespace App\Livewire\Admin;

use App\Models\Setting;
use Livewire\Component;

class KonfigurasiWhatsapp extends Component
{
    // Template text for direct wa.me notification
    public string $wa_message_template = '';

    // Warehouse SLA timer in minutes
    public string $sla_minutes = '10';

    // Test send state
    public string $test_phone = '';

    // Sample data for live preview
    public string $sample_name = 'Ns. Siti Rahmawati';

    public string $sample_unit = 'Rawat Inap Arafah 1';

    public string $sample_ticket = 'TKT-20261102-0001';

    public string $sample_items = 'Alkohol Swab (2 box), Spuit 3cc (10 pcs)';

    public function mount(): void
    {
        $defaultTemplate = "Halo {nama}, pesanan logistik Anda (No. Tiket: {tiket}) untuk unit {unit} sudah selesai disiapkan dan *SIAP DIAMBIL* di Loket Gudang Logistik RS Muhammadiyah Mardhatillah.\n\n*Rincian Barang:* {barang}\n\nMohon dapat segera diambil di loket gudang logistik. Terima kasih.";

        $this->wa_message_template = Setting::getValue('wa_message_template', $defaultTemplate);
        $this->sla_minutes = Setting::getValue('sla_minutes', '10');
    }

    public function resetToDefaultTemplate(): void
    {
        $this->wa_message_template = "Halo {nama}, pesanan logistik Anda (No. Tiket: {tiket}) untuk unit {unit} sudah selesai disiapkan dan *SIAP DIAMBIL* di Loket Gudang Logistik RS Muhammadiyah Mardhatillah.\n\n*Rincian Barang:* {barang}\n\nMohon dapat segera diambil di loket gudang logistik. Terima kasih.";
        session()->flash('info', 'Template telah dikembalikan ke format bawaan RSMM. Klik "Simpan Template" untuk menerapkan.');
    }

    public function saveSettings(): void
    {
        $this->validate([
            'wa_message_template' => 'required|string|min:10|max:1500',
            'sla_minutes' => 'required|integer|min:1|max:120',
        ], [
            'wa_message_template.required' => 'Template teks pesan WhatsApp tidak boleh kosong.',
            'sla_minutes.required' => 'Target batas waktu penyiapan wajib diisi.',
            'sla_minutes.integer' => 'Target batas waktu harus berupa angka menit bulat.',
        ]);

        Setting::setValue('wa_message_template', $this->wa_message_template);
        Setting::setValue('sla_minutes', $this->sla_minutes);

        session()->flash('success', 'Template pesan WhatsApp dan target waktu penyiapan berhasil disimpan.');
    }

    /**
     * Compute parsed message for the live preview bubble.
     */
    public function getParsedPreviewMessage(): string
    {
        $time = now()->format('H:i').' WIB';

        return str_replace(
            ['{nama}', '{unit}', '{tiket}', '{barang}', '{waktu}'],
            [$this->sample_name, $this->sample_unit, $this->sample_ticket, $this->sample_items, $time],
            $this->wa_message_template
        );
    }

    /**
     * Compute direct wa.me link for the test button.
     */
    public function getTestWaLinkProperty(): ?string
    {
        if (empty($this->test_phone)) {
            return null;
        }

        $phone = preg_replace('/[^0-9]/', '', $this->test_phone);
        if (str_starts_with($phone, '08')) {
            $phone = '62'.substr($phone, 1);
        }

        return 'https://wa.me/'.$phone.'?text='.rawurlencode($this->getParsedPreviewMessage());
    }

    public function render()
    {
        return view('livewire.admin.konfigurasi-whatsapp', [
            'previewMessage' => $this->getParsedPreviewMessage(),
            'testWaLink' => $this->testWaLink,
        ])->layout('layouts.app', ['title' => 'Template Pesan WhatsApp']);
    }
}
