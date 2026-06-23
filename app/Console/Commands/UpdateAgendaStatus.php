<?php

namespace App\Console\Commands;

use App\Models\Agenda;
use App\Models\Notification;
use Illuminate\Console\Command;

class UpdateAgendaStatus extends Command
{
    protected $signature   = 'agenda:update-status';
    protected $description = 'Auto update status agenda berdasarkan waktu';

    public function handle(): void
    {
        // Tandai berlangsung dan buat notifikasi
        $startingAgendas = Agenda::where('status', 'akan_datang')
            ->where('start_datetime', '<=', now())
            ->where(function($q) {
                $q->whereNull('end_datetime')
                  ->orWhere('end_datetime', '>=', now());
            })
            ->get();

        foreach ($startingAgendas as $agenda) {
            $agenda->update(['status' => 'berlangsung']);

            // Buat notifikasi untuk agenda yang sedang berlangsung
            Notification::create([
                'type' => 'agenda_starting',
                'title' => 'Agenda Sedang Berlangsung',
                'message' => "Agenda \"{$agenda->title}\" sedang berlangsung di {$agenda->location}",
                'data' => [
                    'agenda_id' => $agenda->id,
                    'start_datetime' => $agenda->start_datetime,
                    'location' => $agenda->location,
                ],
            ]);
        }

        // Tandai selesai
        Agenda::where('status', 'berlangsung')
            ->where('end_datetime', '<', now())
            ->update(['status' => 'selesai']);

        // Tandai gagal verifikasi jika sudah lewat 1 jam dari jadwal mulai
        $failedAgendas = Agenda::where('status', 'akan_datang')
            ->where('start_datetime', '<=', now()->subHour())
            ->get();

        foreach ($failedAgendas as $agenda) {
            $agenda->update(['status' => 'gagal_verifikasi']);

            // Buat notifikasi untuk agenda yang gagal verifikasi
            Notification::create([
                'type' => 'agenda_failed',
                'title' => 'Agenda Gagal Verifikasi',
                'message' => "Agenda \"{$agenda->title}\" gagal diverifikasi karena sudah lewat 1 jam dari jadwal",
                'data' => [
                    'agenda_id' => $agenda->id,
                    'start_datetime' => $agenda->start_datetime,
                    'location' => $agenda->location,
                ],
            ]);
        }

        $this->info('Status agenda berhasil diperbarui.');
    }
}