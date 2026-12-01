<div class="sky-bezel">
    <div class="sky-bezel-inner p-6 sm:p-8 space-y-5">
        @if (session()->has('message'))
            <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-900 rounded-2xl text-sm font-medium">
                {{ session('message') }}
            </div>
        @endif

        <form wire:submit.prevent="kirimPermohonan" class="space-y-5">
            <div class="border-b border-slate-100 pb-3">
                <span class="text-xs text-slate-400 font-medium block mb-0.5">/ Pengajuan Daring /</span>
                <h3 class="text-lg font-bold text-[#0B1215]">Formulir Permohonan Surat</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Pilih Jenis Surat <span class="text-rose-500">*</span></label>
                    <select wire:model.live="jenis_surat_id" required
                        class="w-full rounded-xl border-slate-200 bg-[#F6F8FB] focus:bg-white px-4 py-2.5 text-sm">
                        <option value="">-- Pilih Jenis Surat --</option>
                        @foreach($daftarJenisSurat as $surat)
                            <option value="{{ $surat->id }}">{{ $surat->nama_surat }}</option>
                        @endforeach
                    </select>
                    @error('jenis_surat_id') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Keperluan / Alasan Pengajuan <span class="text-rose-500">*</span></label>
                    <input type="text" wire:model="keperluan" placeholder="Contoh: Syarat membuat KUR" required
                        class="w-full rounded-xl border-slate-200 bg-[#F6F8FB] focus:bg-white px-4 py-2.5 text-sm placeholder:text-slate-400">
                    @error('keperluan') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            @if($currentSlug === 'surat-keterangan-usaha-sku')
                <div class="bg-[#F6F8FB] border border-slate-200/80 rounded-2xl p-5 space-y-4">
                    <h4 class="text-xs font-bold text-[#0B1215] uppercase tracking-wider">Detail Informasi Usaha (SKU)</h4>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Usaha <span class="text-rose-500">*</span></label>
                            <input type="text" wire:model="data_kustom.nama_usaha" placeholder="Contoh: Toko Sembako Melati" required
                                class="w-full rounded-xl border-slate-200 bg-white px-3.5 py-2 text-sm">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Jenis Usaha / Sektor <span class="text-rose-500">*</span></label>
                            <input type="text" wire:model="data_kustom.jenis_usaha" placeholder="Contoh: Perdagangan Sembako" required
                                class="w-full rounded-xl border-slate-200 bg-white px-3.5 py-2 text-sm">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Alamat Lengkap Fisik Usaha <span class="text-rose-500">*</span></label>
                            <input type="text" wire:model="data_kustom.alamat_usaha" placeholder="Contoh: Banjar Dinas Semeton, Desa Badung" required
                                class="w-full rounded-xl border-slate-200 bg-white px-3.5 py-2 text-sm">
                        </div>
                    </div>
                </div>

                <div class="bg-[#F6F8FB] border border-slate-200/80 rounded-2xl p-5 space-y-3">
                    <p class="text-xs font-bold text-[#0B1215] uppercase tracking-wider">Unggah Dokumen Persyaratan Wajib (Maks. 2MB)</p>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-white p-3.5 rounded-xl border border-slate-200/80">
                            <label class="block text-xs font-bold text-[#0B1215] mb-1.5">Foto Fisik Tempat Usaha <span class="text-rose-500">*</span></label>
                            <input type="file" wire:model="foto_usaha" accept=".jpg,.jpeg,.png" required
                                class="block w-full text-xs text-slate-600 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-[#F6F8FB] file:text-[#0B1215] hover:file:bg-[#C8F963]">
                        </div>
                        <div class="bg-white p-3.5 rounded-xl border border-slate-200/80">
                            <label class="block text-xs font-bold text-[#0B1215] mb-1.5">Nota Pembelian Bahan Usaha <span class="text-rose-500">*</span></label>
                            <input type="file" wire:model="nota_bahan" accept=".jpg,.jpeg,.png" required
                                class="block w-full text-xs text-slate-600 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-[#F6F8FB] file:text-[#0B1215] hover:file:bg-[#C8F963]">
                        </div>
                    </div>
                </div>
            @endif

            <div class="flex justify-end pt-2">
                <button type="submit"
                    class="px-6 py-3 bg-[#0B1215] hover:bg-slate-800 text-white text-xs sm:text-sm font-bold rounded-full shadow-xs transition cursor-pointer inline-flex items-center gap-2">
                    <span>Kirim Pengajuan Surat</span>
                    <span class="w-4 h-4 rounded-full bg-[#C8F963] text-[#0B1215] inline-flex items-center justify-center text-[10px]">↗</span>
                </button>
            </div>
        </form>
    </div>
</div>
