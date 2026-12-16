{{-- Vote Form Header --}}
<div class="bg-primary text-white px-5 py-4 border-b border-outline-variant/30">
    <h5 class="font-display text-sm font-bold text-white inline-flex items-center gap-1.5 mb-0">
        <i class="ti ti-heart-filled"></i>
        Formulir Dukungan Voting
    </h5>
</div>

{{-- Form Body --}}
<div class="p-5 font-sans" x-data>
    <form wire:submit.prevent="submitVote" class="flex flex-col gap-4">
        {{-- Vote Count Counter --}}
        <div>
            <label class="text-xs font-bold text-deep-slate block mb-1.5 uppercase tracking-wider">Jumlah Vote</label>
            <div class="flex max-w-[160px] border border-outline-variant/60 rounded-lg overflow-hidden h-11 bg-surface">
                <button type="button" x-on:click="$wire.voteCount = Math.max(1, Number($wire.voteCount || 0) - 1)" class="w-12 flex items-center justify-center font-bold text-lg text-primary hover:bg-primary/5 border-r border-outline-variant/60 transition cursor-pointer select-none">−</button>
                <input type="number" x-model="$wire.voteCount" class="flex-1 text-center font-bold text-sm text-deep-slate border-none outline-none h-full w-full bg-transparent px-1 [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none" min="1" max="{{ $this->maxVotePerOrder }}">
                <button type="button" x-on:click="$wire.voteCount = Math.min({{ $this->maxVotePerOrder }}, Number($wire.voteCount || 0) + 1)" class="w-12 flex items-center justify-center font-bold text-lg text-primary hover:bg-primary/5 border-l border-outline-variant/60 transition cursor-pointer select-none">+</button>
            </div>

            {{-- Tombol cepat di atas batas event sengaja tidak dirender: menawarkan
                 angka yang pasti ditolak validasi bukan pilihan, hanya jebakan. --}}
            <div class="flex flex-wrap gap-1.5 mt-2.5">
                @foreach([10, 50, 100, 500, 1000] as $cepat)
                    @if($cepat <= $this->maxVotePerOrder)
                        <button type="button" x-on:click="$wire.voteCount = {{ $cepat }}" class="chip py-1.5 px-3 text-center font-bold justify-center hover:bg-primary hover:text-white transition cursor-pointer select-none">{{ $cepat }}</button>
                    @endif
                @endforeach
            </div>
            <p class="text-[11px] text-on-surface-variant font-medium mt-2">Maksimal {{ number_format($this->maxVotePerOrder, 0, ',', '.') }} vote per transaksi.</p>
            @error('voteCount') <span class="text-red-500 text-xs font-semibold mt-1 block">{{ $message }}</span> @enderror
        </div>

        {{-- Name --}}
        <div>
            <label class="text-xs font-bold text-deep-slate block mb-1.5 uppercase tracking-wider">Nama Lengkap</label>
            <input type="text" wire:model="voterName" placeholder="Contoh: Budi Santoso" class="field-input w-full">
            @error('voterName') <span class="text-red-500 text-xs font-semibold mt-1 block">{{ $message }}</span> @enderror
        </div>

        {{-- Email --}}
        <div>
            <label class="text-xs font-bold text-deep-slate block mb-1.5 uppercase tracking-wider">Email (Untuk Bukti Transaksi)</label>
            <input type="email" wire:model="voterEmail" placeholder="email@contoh.com" class="field-input w-full">
            @error('voterEmail') <span class="text-red-500 text-xs font-semibold mt-1 block">{{ $message }}</span> @enderror
        </div>

        {{-- Comment --}}
        <div>
            <label class="text-xs font-bold text-deep-slate block mb-1.5 uppercase tracking-wider">Pesan / Komentar <span class="text-on-surface-variant font-normal normal-case">(Opsional)</span></label>
            <textarea wire:model="voterComment" placeholder="Berikan semangat untuk tim ini..." rows="2" class="field-input w-full resize-none"></textarea>
        </div>

        {{-- VIP Fan Cam (> 50 Vote) --}}
        @if($fancamEnabled)
        <div x-show="Number($wire.voteCount || 0) > 50"
             x-cloak
             x-data="{
                 stream: null,
                 cameraOpen: false,
                 camError: '',
                 preview: null,
                 async openCamera() {
                     this.camError = '';
                     if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                         this.camError = 'Kamera langsung tidak didukung browser ini. Gunakan tombol Unggah Foto.';
                         return;
                     }
                     try {
                         this.stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user', width: { ideal: 640 }, height: { ideal: 640 } }, audio: false });
                         this.cameraOpen = true;
                         this.$nextTick(() => {
                             if (this.$refs.camVideo) this.$refs.camVideo.srcObject = this.stream;
                         });
                     } catch (e) {
                         this.camError = 'Izin kamera ditolak atau tidak tersedia. Gunakan tombol Unggah Foto.';
                     }
                 },
                 stopCamera() {
                     if (this.stream) {
                         this.stream.getTracks().forEach(t => t.stop());
                         this.stream = null;
                     }
                     this.cameraOpen = false;
                 },
                 capturePhoto() {
                     const v = this.$refs.camVideo;
                     if (!v || !v.videoWidth) return;
                     const size = 480;
                     const c = document.createElement('canvas');
                     c.width = size; c.height = size;
                     const ctx = c.getContext('2d');
                     const minDim = Math.min(v.videoWidth, v.videoHeight);
                     const sx = (v.videoWidth - minDim) / 2;
                     const sy = (v.videoHeight - minDim) / 2;
                     ctx.translate(size, 0);
                     ctx.scale(-1, 1);
                     ctx.drawImage(v, sx, sy, minDim, minDim, 0, 0, size, size);
                     const dataUri = c.toDataURL('image/jpeg', 0.82);
                     this.preview = dataUri;
                     $wire.voterPhotoData = dataUri;
                     this.stopCamera();
                 },
                 handleFile(e) {
                     const file = e.target.files?.[0];
                     if (!file) return;
                     const img = new Image();
                     const reader = new FileReader();
                     reader.onload = (ev) => {
                         img.onload = () => {
                             const size = 480;
                             const c = document.createElement('canvas');
                             c.width = size; c.height = size;
                             const ctx = c.getContext('2d');
                             const minDim = Math.min(img.width, img.height);
                             const sx = (img.width - minDim) / 2;
                             const sy = (img.height - minDim) / 2;
                             ctx.drawImage(img, sx, sy, minDim, minDim, 0, 0, size, size);
                             const dataUri = c.toDataURL('image/jpeg', 0.82);
                             this.preview = dataUri;
                             $wire.voterPhotoData = dataUri;
                         };
                         img.src = ev.target.result;
                     };
                     reader.readAsDataURL(file);
                 },
                 clearPhoto() {
                     this.preview = null;
                     $wire.voterPhotoData = null;
                     this.stopCamera();
                 }
             }"
             class="rounded-xl border border-primary/30 bg-primary/5 p-3.5">
            <div class="flex items-center justify-between gap-2 mb-2">
                <span class="inline-flex items-center gap-1.5 text-xs font-bold text-primary uppercase tracking-wider">
                    <i class="ti ti-camera"></i> VIP Fan Cam (&gt; 50 Vote)
                </span>
                <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-primary/10 text-primary">Tampil di Live!</span>
            </div>
            <p class="text-[11px] text-on-surface-variant mb-3 leading-relaxed">
                Ambil foto selfie agar muncul di layar <strong>Sorotan Live</strong> setelah pembayaran berhasil (opsional).
            </p>

            <div x-show="camError" x-text="camError" class="text-[11px] text-red-600 font-semibold mb-2"></div>

            <div x-show="cameraOpen" class="mb-3">
                <video x-ref="camVideo" autoplay playsinline muted class="w-full max-w-[240px] mx-auto aspect-square object-cover rounded-xl border border-outline-variant/60 bg-black" style="transform: scaleX(-1);"></video>
                <div class="flex justify-center gap-2 mt-2.5">
                    <button type="button" x-on:click="capturePhoto()" class="btn-primary py-2 px-4 text-xs font-bold inline-flex items-center gap-1.5 cursor-pointer">
                        <i class="ti ti-camera-check"></i> Ambil Foto
                    </button>
                    <button type="button" x-on:click="stopCamera()" class="chip py-2 px-3 text-xs font-semibold cursor-pointer">Batal</button>
                </div>
            </div>

            <div x-show="preview && !cameraOpen" class="mb-3 flex items-center gap-3">
                <img :src="preview" alt="Preview Fan Cam" class="w-16 h-16 rounded-xl object-cover border border-primary/40">
                <div class="flex-1 min-w-0">
                    <div class="text-xs font-bold text-deep-slate">Foto siap tampil di live!</div>
                    <button type="button" x-on:click="clearPhoto()" class="text-[11px] font-semibold text-red-600 hover:underline mt-0.5 cursor-pointer">Hapus / Ulangi</button>
                </div>
            </div>

            <div x-show="!cameraOpen && !preview" class="flex flex-wrap gap-2">
                <button type="button" x-on:click="openCamera()" class="btn-secondary py-2 px-3.5 text-xs font-bold inline-flex items-center gap-1.5 cursor-pointer">
                    <i class="ti ti-camera"></i> Buka Kamera
                </button>
                <label class="chip py-2 px-3.5 text-xs font-semibold inline-flex items-center gap-1.5 cursor-pointer">
                    <i class="ti ti-photo-up"></i> Unggah / Kamera HP
                    <input type="file" accept="image/*" capture="user" x-on:change="handleFile($event)" class="hidden">
                </label>
            </div>
        </div>
        @endif

        {{-- Price Summary --}}
        <div class="bg-surface-container-low border border-outline-variant/40 rounded-xl p-3.5 mt-2">
            <div class="flex justify-between items-center text-xs font-semibold text-on-surface-variant mb-1.5">
                <span>Harga per Vote</span>
                <span>Rp {{ number_format($eventner->vote_price ?? 1000, 0, ',', '.') }}</span>
            </div>
            <div class="border-t border-outline-variant/30 pt-1.5 flex justify-between items-center">
                <span class="text-xs font-bold text-deep-slate">Total Pembayaran</span>
                <span class="text-base font-extrabold text-primary" x-text="'Rp ' + (Number($wire.voteCount || 0) * {{ $eventner->vote_price ?? 1000 }}).toLocaleString('id-ID')">Rp {{ number_format((int)$voteCount * ($eventner->vote_price ?? 1000), 0, ',', '.') }}</span>
            </div>
        </div>

        {{-- Submit button --}}
        <button type="submit"
            class="btn-primary py-3.5 px-6 font-bold text-sm w-full text-center inline-flex justify-center cursor-pointer shadow-md hover:shadow-lg disabled:opacity-50 disabled:cursor-not-allowed mt-2"
            {{ !$selectedRegistrationId ? 'disabled' : '' }}
            wire:loading.attr="disabled">
            <span wire:loading.remove>Lanjutkan Ke Pembayaran</span>
            <span wire:loading class="inline-flex items-center gap-2">
                <span class="h-4 w-4 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
                Memproses...
            </span>
        </button>

        @if(!$selectedRegistrationId)
            <div class="p-2.5 rounded-lg bg-red-500/5 border border-red-500/10 text-red-500 text-center text-xs font-semibold leading-normal">
                <i class="ti ti-alert-circle"></i> Silakan pilih kontingen/sekolah terlebih dahulu
            </div>
        @endif

        <div class="text-center mt-3 border-t border-outline-variant/30 pt-3">
            <img src="https://upload.wikimedia.org/wikipedia/commons/a/a2/Logo_QRIS.svg" class="h-5 opacity-60 mx-auto" alt="QRIS">
            <p class="text-[10px] text-on-surface-variant font-medium mt-1">Pembayaran aman dengan QRIS GoPay</p>
        </div>
    </form>
</div>
