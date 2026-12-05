<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PengajuanSuratResource\Pages;
use App\Models\PengajuanSurat;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Actions\Action;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class PengajuanSuratResource extends Resource
{
    protected static ?string $model = PengajuanSurat::class;
    protected static ?string $navigationIcon = 'heroicon-o-envelope';
    protected static ?string $navigationLabel = 'Permohonan Surat';
    protected static ?string $pluralModelLabel = 'Permohonan Surat';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Group::make()->schema([
                    Forms\Components\Card::make()->schema([
                        Forms\Components\Select::make('penduduk_id')
                            ->relationship('penduduk', 'nama_lengkap')
                            ->disabled() 
                            ->required(),
                            
                        Forms\Components\Select::make('jenis_surat_id')
                            ->relationship('jenisSurat', 'nama_surat')
                            ->disabled()
                            ->required(),
                            
                        Forms\Components\Textarea::make('keperluan')
                            ->disabled()
                            ->columnSpanFull(),

                        Forms\Components\Placeholder::make('bukti_pendukung')
                            ->label('Dokumen Persyaratan Wajib (Berkas Warga)')
                            ->content(fn ($record) =>
                                $record && $record->bukti_pendukung
                                    ? new \Illuminate\Support\HtmlString(
                                        collect(json_decode($record->bukti_pendukung, true) ?? [])
                                            ->map(function ($path, $key) use ($record) {
                                                $labelName = match ($key) {
                                                    'rekomendasi_banjar' => 'SURAT_PENGANTAR',
                                                    'pengantar_rt'       => 'SURAT_PENGANTAR_RT_RW',
                                                    'foto_usaha'         => 'FOTO_FISIK_TEMPAT_USAHA',
                                                    'nota_insidentil'    => 'NOTA_PEMBELIAN_INVENTARIS',
                                                    'foto_rumah'         => 'FOTO_RUMAH_TINGGAL',
                                                    'pas_foto'           => 'PAS_FOTO_WARGA',
                                                    'bukti_tinggal'      => 'BUKTI_TEMPAT_TINGGAL',
                                                    'surat_rs'           => 'SURAT_KETERANGAN_MEDIS',
                                                    'akta_kematian'      => 'SCAN_AKTA_KEMATIAN',
                                                    'surat_bidan'        => 'SURAT_LAHIR_BIDAN_RS',
                                                    default              => strtoupper((string) $key),
                                                };

                                                $safeLabel = e(str_replace('_', ' ', $labelName));
                                                $viewUrl = e(route('dokumen.pengajuan.bukti', ['pengajuan' => $record->id, 'key' => $key]));
                                                $downloadUrl = e(route('dokumen.pengajuan.bukti', ['pengajuan' => $record->id, 'key' => $key, 'download' => 1]));

                                                return "
                                                    <div style='background-color: #f9fafb; border: 1px solid #e5e7eb; border-radius: 10px; padding: 12px 14px; margin-bottom: 10px; display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;'>
                                                        <div style='display: inline-flex; align-items: center; gap: 8px; font-weight: 700; font-size: 0.75rem; color: #374151; letter-spacing: 0.04em; text-transform: uppercase;'>
                                                            <svg style='width: 16px; height: 16px; color: #059669; flex-shrink: 0;' xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke-width='2' stroke='currentColor'>
                                                                <path stroke-linecap='round' stroke-linejoin='round' d='m18.375 12.739-7.693 7.693a4.5 4.5 0 0 1-6.364-6.364l10.94-10.94A3 3 0 1 1 19.5 7.372L8.552 18.32m.009-.01-.01.01m5.699-9.941-7.81 7.81a1.5 1.5 0 0 0 2.112 2.13' />
                                                            </svg>
                                                            <span>{$safeLabel}</span>
                                                        </div>
                                                        <div style='display: flex; gap: 8px;'>
                                                            <a href='{$viewUrl}' target='_blank' rel='noopener' style='display: inline-flex; align-items: center; gap: 6px; padding: 5px 12px; background-color: #ffffff; border: 1px solid #d1d5db; color: #374151; font-size: 0.75rem; font-weight: 600; border-radius: 8px; text-decoration: none;'>
                                                                <svg style='width: 14px; height: 14px;' xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke-width='2' stroke='currentColor'>
                                                                    <path stroke-linecap='round' stroke-linejoin='round' d='M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z' />
                                                                    <path stroke-linecap='round' stroke-linejoin='round' d='M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z' />
                                                                </svg>
                                                                Lihat
                                                            </a>
                                                            <a href='{$downloadUrl}' style='display: inline-flex; align-items: center; gap: 6px; padding: 5px 12px; background-color: #059669; color: #ffffff; font-size: 0.75rem; font-weight: 600; border-radius: 8px; text-decoration: none;'>
                                                                <svg style='width: 14px; height: 14px;' xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke-width='2' stroke='currentColor'>
                                                                    <path stroke-linecap='round' stroke-linejoin='round' d='M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3' />
                                                                </svg>
                                                                Unduh
                                                            </a>
                                                        </div>
                                                    </div>
                                                ";
                                            })->implode('')
                                    )
                                    : 'Warga tidak melampirkan berkas pendukung.'
                            )
                            ->columnSpanFull(),
                    ])->columns(2),
                ])->columnSpan(2),

                Forms\Components\Group::make()->schema([
                    Forms\Components\Card::make()->schema([
                        Forms\Components\Select::make('status')
                            ->options([
                                'pending'   => 'Pending',
                                'disetujui' => 'Disetujui',
                                'ditolak'   => 'Ditolak',
                            ])
                            ->required()
                            ->native(false),
                            
                        Forms\Components\Textarea::make('catatan_admin')
                            ->label('Alasan Ditolak / Catatan')
                            ->placeholder('Tulis alasan jika berkas warga salah/ditolak'),
                    ]),
                ])->columnSpan(1),
            ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('created_at')->label('Tanggal Masuk')->dateTime('d M Y H:i')->sortable(),
                Tables\Columns\TextColumn::make('penduduk.nama_lengkap')->label('Nama Pemohon')->searchable(),
                Tables\Columns\TextColumn::make('jenisSurat.nama_surat')->label('Jenis Surat'),
                Tables\Columns\TextColumn::make('nomor_surat')->label('No. Surat')->placeholder('Belum Terbit'),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending'   => 'gray',
                        'disetujui' => 'info',
                        'ditolak'   => 'danger',
                        default     => 'gray',
                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make()->label('Proses Surat'),

                Action::make('preview_surat')
                    ->label('Preview')
                    ->icon('heroicon-o-eye')
                    ->color('info')
                    ->modalHeading('Pratinjau Dokumen Surat')
                    ->modalSubmitAction(false)
                    ->modalContent(fn ($record) => view('surat.preview', [
                        'record' => $record,
                        'data_surat' => json_decode($record->data_kustom, true) ?? [],
                        'warga' => $record->penduduk,
                        'nomor_surat' => $record->nomor_surat ?? '470/XXX/KODE/ROM/'.date('Y'),
                        'tanggal_cetak' => Carbon::parse($record->disetujui_pada ?? now())->translatedFormat('d F Y')
                    ])),

                Action::make('setujui_otomatis')
                    ->label('Setujui & Buat PDF')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn ($record) => strtolower($record->status) === 'pending')
                    ->action(function ($record) {
                        // Memaksa sistem internal melokalisasi penulisan tanggal ke Bahasa Indonesia murni
                        Carbon::setLocale('id');
                        config(['app.locale' => 'id']);
                        setlocale(LC_TIME, 'id_ID.utf8', 'id_ID', 'id');

                        $now = Carbon::now();
                        $tahun = $now->year;
                        
                        $array_bln = [1=>'I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'];
                        $bulanRomawi = $array_bln[$now->month];
                        
                        // KUNCI INCREMENT OTOMATIS BERDASARKAN JENIS SURAT
                        $urutanSurat = PengajuanSurat::whereYear('created_at', $tahun)
                            ->where('status', 'disetujui')
                            ->where('jenis_surat_id', $record->jenis_surat_id)
                            ->count() + 1;
                        
                        $kodeSurat = match($record->jenisSurat->slug ?? 'surat') {
                            'surat-keterangan-domisili'         => 'DOM',
                            'surat-keterangan-usaha-sku'        => 'SKU',
                            'surat-keterangan-tidak-mampu-sktm' => 'SKTM',
                            'surat-keterangan-kelakuan-baik'    => 'SKB',
                            'surat-pengantar-skck'              => 'SKCK',
                            'surat-pindah'                      => 'PNDH',
                            'surat-keterangan-kematian'         => 'KMTN',
                            'surat-keterangan-ahli-waris'       => 'WARIS',
                            'surat-keterangan-kelahiran'        => 'KLHRN',
                            default                             => 'SRT',
                        };

                        $nomorOtomatis = sprintf("470/%03d/%s/%s/%d", $urutanSurat, $kodeSurat, $bulanRomawi, $tahun);
                        $templatePath = 'surat.template_master';

                        $dataUntukPdf = [
                            'nomor_surat'   => $nomorOtomatis,
                            'warga'         => $record->penduduk,
                            'data_surat'    => json_decode($record->data_kustom, true) ?? [],
                            'tanggal_cetak' => $now->translatedFormat('d F Y'),
                            'record'        => $record,
                            'tte_kades'     => true // Flag pemicu cetak gambar TTE di berkas pisah Blade
                        ];

                        $pdf = Pdf::loadView($templatePath, $dataUntukPdf)->setPaper('a4', 'portrait');
                        $namaFile = strtoupper(str_replace('-', '_', $record->jenisSurat->slug ?? 'STANDAR')) . "-{$tahun}-" . sprintf('%03d', $urutanSurat) . '.pdf';
                        $pathSimpan = "surat_keluar/{$namaFile}";

                        \Illuminate\Support\Facades\Storage::disk('local')->put($pathSimpan, $pdf->output());

                        $record->update([
                            'status'         => 'disetujui',
                            'nomor_surat'    => $nomorOtomatis,
                            'jalur_pdf'      => $pathSimpan,
                            'diproses_oleh'  => \Filament\Facades\Filament::auth()->id(),
                            'disetujui_pada' => $now,
                        ]);

                        \Filament\Notifications\Notification::make()
                            ->title('Surat Berhasil Diarsip!')
                            ->body("Nomor {$nomorOtomatis} telah diterbitkan.")
                            ->success()
                            ->send();
                    }),

                Action::make('unduh_pdf')
                    ->label('Unduh PDF')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('success')
                    ->visible(fn ($record) => filled($record->jalur_pdf))
                    ->url(fn ($record) => route('dokumen.pengajuan.surat', ['pengajuan' => $record->id, 'download' => 1]))
                    ->openUrlInNewTab(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListPengajuanSurats::route('/'),
            'create' => Pages\CreatePengajuanSurat::route('/create'),
            'edit'  => Pages\EditPengajuanSurat::route('/{record}/edit'),
        ];
    }
    public static function getNavigationBadge(): ?string
{
    // Otomatis memunculkan jumlah pengajuan yang statusnya masih pending/belum diproses
    return static::getModel()::where('status', 'pending')->count() ?: null;
}

// Opsional: Memberikan warna merah/kuning menyala pada badge notifikasinya
public static function getNavigationBadgeColor(): ?string
{
    return 'warning'; // atau 'danger' (merah)
}
}