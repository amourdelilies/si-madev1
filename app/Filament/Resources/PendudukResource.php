<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PendudukResource\Pages;
use App\Models\Penduduk;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PendudukResource extends Resource
{
    protected static ?string $model = Penduduk::class;
    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $navigationLabel = 'Data Penduduk';
    protected static ?string $pluralModelLabel = 'Data Penduduk';
    
    
    protected static ?string $slug = 'penduduks';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Identitas')->schema([
                    Forms\Components\TextInput::make('nik')
                        ->label('NIK (Nomor Induk Kependudukan)')
                        ->required()
                        ->maxLength(16)
                        ->minLength(16)
                        ->unique(ignoreRecord: true),
                        
                    Forms\Components\TextInput::make('no_kk')
                        ->label('Nomor Kartu Keluarga (KK)')
                        ->required()
                        ->maxLength(16)
                        ->minLength(16),
                        
                    Forms\Components\TextInput::make('nama_lengkap')
                        ->label('Nama Lengkap')
                        ->required(),

                    Forms\Components\TextInput::make('nomor_telepon')
                        ->label('Nomor HP / WhatsApp')
                        ->tel()
                        ->maxLength(20),
                ])->columns(2),

                Forms\Components\Section::make('Data Kelahiran & Profil')->schema([
                    Forms\Components\TextInput::make('tempat_lahir')
                        ->required(),
                        
                    Forms\Components\DatePicker::make('tanggal_lahir')
                        ->required()
                        ->native(false)
                        ->displayFormat('d/m/Y'),
                        
                    Forms\Components\Select::make('jenis_kelamin')
                        ->options([
                            'L' => 'Laki-laki',
                            'P' => 'Perempuan',
                        ])
                        ->required()
                        ->native(false),
                        
                    Forms\Components\Select::make('status_perkawinan')
                        ->options([
                            'Belum Kawin' => 'Belum Kawin',
                            'Kawin' => 'Kawin',
                            'Cerai Hidup' => 'Cerai Hidup',
                            'Cerai Mati' => 'Cerai Mati',
                        ])
                        ->required()
                        ->native(false),
                        
                    Forms\Components\TextInput::make('pekerjaan')
                        ->required(),
                        
                    Forms\Components\Toggle::make('is_aktif')
                        ->label('Status Domisili Aktif')
                        ->default(true),
                ])->columns(2),

                Forms\Components\Section::make('Alamat')->schema([
                    Forms\Components\Textarea::make('alamat')
                        ->required()
                        ->placeholder('Tulis alamat lengkap beserta jalan/rt/rw')
                        ->columnSpanFull(),
                ]),

               // 🌟 FIX: Hanya memunculkan tombol aksi tanpa langsung menampilkan gambar di halaman
               Forms\Components\Section::make('Berkas Digital Warga')->schema([
                Forms\Components\Placeholder::make('foto_preview')
                    ->label('Aksi Berkas Dokumen Warga')
                    ->content(function ($record) {
                        if (! $record || (! $record->foto_ktp && ! $record->foto_kk)) {
                            return 'Warga belum mengunggah berkas digital.';
                        }

                        $ktpViewUrl = $record->foto_ktp ? e(route('dokumen.penduduk', ['penduduk' => $record->id, 'jenis' => 'ktp'])) : null;
                        $ktpDownloadUrl = $record->foto_ktp ? e(route('dokumen.penduduk', ['penduduk' => $record->id, 'jenis' => 'ktp', 'download' => 1])) : null;
                        $kkViewUrl = $record->foto_kk ? e(route('dokumen.penduduk', ['penduduk' => $record->id, 'jenis' => 'kk'])) : null;
                        $kkDownloadUrl = $record->foto_kk ? e(route('dokumen.penduduk', ['penduduk' => $record->id, 'jenis' => 'kk', 'download' => 1])) : null;

                        $htmlOutput = "<div class='flex flex-col space-y-4 mt-2'>";

                        // --- TOMBOL UNTUK KTP ---
                        if ($ktpViewUrl) {
                            $htmlOutput .= "
                                <div class='flex items-center justify-between border border-gray-200 p-3 rounded-xl bg-gray-50/50 shadow-sm'>
                                    <div class='flex items-center space-x-2'>
                                        <span class='text-base'></span>
                                        <span class='text-sm font-medium text-gray-700'>Dokumen Foto KTP</span>
                                    </div>
                                    <div class='flex gap-2'>
                                        <a href='{$ktpViewUrl}' target='_blank' rel='noopener' class='inline-flex items-center px-3 py-1.5 text-xs font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition shadow-sm gap-1.5'>
                                            <svg class='w-4 h-4 text-gray-500' xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke-width='2' stroke='currentColor'>
                                                <path stroke-linecap='round' stroke-linejoin='round' d='M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z' />
                                                <path stroke-linecap='round' stroke-linejoin='round' d='M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z' />
                                            </svg>
                                            Lihat
                                        </a>
                                        <a href='{$ktpDownloadUrl}' class='inline-flex items-center px-3 py-1.5 text-xs font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition shadow-sm gap-1.5'>
                                            <svg class='w-4 h-4 text-gray-500' xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke-width='2' stroke='currentColor'>
                                                <path stroke-linecap='round' stroke-linejoin='round' d='M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3' />
                                            </svg>
                                            Unduh
                                        </a>
                                    </div>
                                </div>";
                        }

                        // --- TOMBOL UNTUK KK ---
                        if ($kkViewUrl) {
                            $htmlOutput .= "
                                <div class='flex items-center justify-between border border-gray-200 p-3 rounded-xl bg-gray-50/50 shadow-sm'>
                                    <div class='flex items-center space-x-2'>
                                        <span class='text-base'></span>
                                        <span class='text-sm font-medium text-gray-700'>Dokumen Kartu Keluarga (KK)</span>
                                    </div>
                                    <div class='flex gap-2'>
                                        <a href='{$kkViewUrl}' target='_blank' rel='noopener' class='inline-flex items-center px-3 py-1.5 text-xs font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition shadow-sm gap-1.5'>
                                            <svg class='w-4 h-4 text-gray-500' xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke-width='2' stroke='currentColor'>
                                                <path stroke-linecap='round' stroke-linejoin='round' d='M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z' />
                                                <path stroke-linecap='round' stroke-linejoin='round' d='M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z' />
                                            </svg>
                                            Lihat
                                        </a>
                                        <a href='{$kkDownloadUrl}' class='inline-flex items-center px-3 py-1.5 text-xs font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition shadow-sm gap-1.5'>
                                            <svg class='w-4 h-4 text-gray-500' xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke-width='2' stroke='currentColor'>
                                                <path stroke-linecap='round' stroke-linejoin='round' d='M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3' />
                                            </svg>
                                            Unduh
                                        </a>
                                    </div>
                                </div>";
                        }

                        $htmlOutput .= "</div>";
                        return new \Illuminate\Support\HtmlString($htmlOutput);
                    })
                    ->columnSpanFull(),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // 🌟 FIX FOTO TABEL: Membaca kolom foto_ktp untuk pratinjau lingkaran kecil di tabel admin
            
                Tables\Columns\TextColumn::make('nik')
                    ->label('NIK')
                    ->searchable(),
                Tables\Columns\TextColumn::make('nama_lengkap')
                    ->label('Nama Lengkap')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('jenis_kelamin')
                    ->label('JK')
                    ->alignCenter(),
                Tables\Columns\TextColumn::make('pekerjaan')
                    ->label('Pekerjaan'),
                Tables\Columns\IconColumn::make('is_aktif')
                    ->label('Aktif')
                    ->boolean(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('jenis_kelamin')
                    ->options([
                        'L' => 'Laki-laki',
                        'P' => 'Perempuan',
                    ]),
            ])
            ->actions([
                Tables\Actions\Action::make('reset_password_warga')
                    ->label('Reset Password')
                    ->icon('heroicon-o-key')
                    ->color('warning')
                    ->modalHeading(fn (Penduduk $record): string => "Reset Password — {$record->nama_lengkap}")
                    ->modalDescription('Verifikasi KTP asli warga terlebih dahulu, lalu berikan password sementara di bawah ini.')
                    ->form([
                        Forms\Components\TextInput::make('password_sementara')
                            ->label('Password Sementara Baru')
                            ->default(fn (): string => 'Desa' . random_int(1000, 9999) . '!')
                            ->required()
                            ->minLength(8)
                            ->helperText('Minimal 8 karakter. Salin dan sampaikan password ini kepada warga.'),
                        Forms\Components\Toggle::make('wajib_ganti')
                            ->label('Wajibkan warga mengganti password saat pertama kali login')
                            ->default(true),
                    ])
                    ->action(function (Penduduk $record, array $data): void {
                        $hashed = \Illuminate\Support\Facades\Hash::make($data['password_sementara']);
                        $mustChange = (bool) ($data['wajib_ganti'] ?? true);

                        if ($record->user) {
                            $record->user->update([
                                'password' => $hashed,
                                'must_change_password' => $mustChange,
                            ]);
                        } else {
                            $user = \App\Models\User::updateOrCreate(
                                ['email' => $record->nik . '@simade.id'],
                                [
                                    'name' => $record->nama_lengkap,
                                    'password' => $hashed,
                                    'must_change_password' => $mustChange,
                                    'role' => 'penduduk',
                                ]
                            );
                            $record->update(['user_id' => $user->id]);
                        }

                        \Filament\Notifications\Notification::make()
                            ->title('Password Warga Berhasil Direset')
                            ->body("Password baru untuk {$record->nama_lengkap} telah diaktifkan.")
                            ->success()
                            ->send();
                    }),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPenduduks::route('/'),
            'create' => Pages\CreatePenduduk::route('/create'),
            'edit' => Pages\EditPenduduk::route('/{record}/edit'),
        ];
    }
}