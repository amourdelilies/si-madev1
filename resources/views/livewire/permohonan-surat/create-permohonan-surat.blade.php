<div class="surface-card p-6 sm:p-8 space-y-5">
    @if (session()->has('message'))
        <div class="p-4 bg-[#EAF3EC] border border-[#B7D3C0] text-[#1B4332] rounded-xl text-sm font-medium flex items-start gap-2.5">
            <x-heroicon-o-check-circle class="w-5 h-5 text-[#1B4332] shrink-0 mt-0.5" />
            <span>{{ session('message') }}</span>
        </div>
    @endif

    <form wire:submit.prevent="kirimPermohonan" class="space-y-5">
        <div class="border-b border-[#E6EEE8] pb-3">
            <p class="text-xs font-bold uppercase tracking-wider text-[#2D6A4F]">Pengajuan Surat</p>
            <h3 class="text-lg sm:text-xl font-bold text-[#16241B] mt-0.5">Formulir Permohonan Surat</h3>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-[#1E2D24] mb-1.5">Pilih Jenis Surat <span class="text-rose-500">*</span></label>
                <select wire:model.live="jenis_surat_id" required
                    class="w-full rounded-xl bg-white px-4 py-3 text-[15px]">
                    <option value="">-- Pilih Jenis Surat --</option>
                    @foreach($daftarJenisSurat as $surat)
                        <option value="{{ $surat->id }}">{{ $surat->nama_surat }}</option>
                    @endforeach
                </select>
                @error('jenis_surat_id') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-[#1E2D24] mb-1.5">Keperluan / Alasan Pengajuan <span class="text-rose-500">*</span></label>
                <input type="text" wire:model="keperluan" placeholder="Contoh: Syarat membuat KUR" required
                    class="w-full rounded-xl bg-white px-4 py-3 text-[15px] placeholder:text-slate-400">
                @error('keperluan') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
            </div>
        </div>

        @if($currentSlug === 'surat-keterangan-usaha-sku')
            <div class="bg-[#F7FAF8] border border-[#DCE7DF] rounded-xl p-5 space-y-4">
                <h4 class="text-sm font-bold text-[#1B4332] inline-flex items-center gap-1.5">
                    <x-heroicon-o-briefcase class="w-4 h-4 text-[#2D6A4F]" />
                    <span>Detail Informasi Usaha (SKU)</span>
                </h4>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-[#1E2D24] mb-1.5">Nama Usaha <span class="text-rose-500">*</span></label>
                        <input type="text" wire:model="data_kustom.nama_usaha" placeholder="Contoh: Toko Sembako Melati" required
                            class="w-full rounded-xl bg-white px-3.5 py-2.5 text-[15px]">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-[#1E2D24] mb-1.5">Jenis Usaha / Sektor <span class="text-rose-500">*</span></label>
                        <input type="text" wire:model="data_kustom.jenis_usaha" placeholder="Contoh: Perdagangan Sembako" required
                            class="w-full rounded-xl bg-white px-3.5 py-2.5 text-[15px]">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-[#1E2D24] mb-1.5">Alamat Lengkap Fisik Usaha <span class="text-rose-500">*</span></label>
                        <input type="text" wire:model="data_kustom.alamat_usaha" placeholder="Contoh: Banjar Dinas Semeton, Desa Badung" required
                            class="w-full rounded-xl bg-white px-3.5 py-2.5 text-[15px]">
                    </div>
                </div>
            </div>

            <div class="bg-[#F7FAF8] border border-[#DCE7DF] rounded-xl p-5 space-y-3">
                <p class="text-sm font-bold text-[#1B4332] inline-flex items-center gap-1.5">
                    <x-heroicon-o-paper-clip class="w-4 h-4 text-[#2D6A4F]" />
                    <span>Unggah Dokumen Persyaratan Wajib (Maks. 2MB)</span>
                </p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-white p-4 rounded-xl border border-[#DCE7DF]">
                        <label class="block text-sm font-semibold text-[#16241B] mb-1.5">Foto Fisik Tempat Usaha <span class="text-rose-500">*</span></label>
                        <input type="file" wire:model="foto_usaha" accept=".jpg,.jpeg,.png" required
                            class="block w-full text-sm text-[#47584D] file:mr-2.5 file:py-1.5 file:px-3.5 file:rounded-lg file:border file:border-[#C5D6CA] file:text-xs file:font-semibold file:bg-[#F7FAF8] file:text-[#1B4332] hover:file:bg-[#EAF3EC]">
                    </div>
                    <div class="bg-white p-4 rounded-xl border border-[#DCE7DF]">
                        <label class="block text-sm font-semibold text-[#16241B] mb-1.5">Nota Pembelian Bahan Usaha <span class="text-rose-500">*</span></label>
                        <input type="file" wire:model="nota_bahan" accept=".jpg,.jpeg,.png" required
                            class="block w-full text-sm text-[#47584D] file:mr-2.5 file:py-1.5 file:px-3.5 file:rounded-lg file:border file:border-[#C5D6CA] file:text-xs file:font-semibold file:bg-[#F7FAF8] file:text-[#1B4332] hover:file:bg-[#EAF3EC]">
                    </div>
                </div>
            </div>
        @endif

        <div class="flex justify-end pt-2">
            <button type="submit"
                class="px-6 py-3 bg-[#1B4332] hover:bg-[#143325] text-white text-[15px] font-semibold rounded-xl shadow-sm transition cursor-pointer inline-flex items-center gap-2">
                <x-heroicon-o-paper-airplane class="w-4 h-4" />
                <span>Kirim Pengajuan Surat</span>
            </button>
        </div>
    </form>
</div>
