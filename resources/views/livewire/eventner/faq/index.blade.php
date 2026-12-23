<div>
    <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">FAQ (Tanya Jawab)</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="{{ route('dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">FAQ (Tanya Jawab)</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-3 text-end mb-n5">
                    <img src="{{ asset('templates/assets/images/breadcrumb/ChatBc.png') }}" alt="" class="img-fluid mb-n4" style="max-height: 80px;" />
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card w-100 mb-4">
                <div class="card-body p-4">
                    <h5 class="card-title fw-semibold mb-1">{{ $editingId ? 'Edit FAQ' : 'Tambah FAQ' }}</h5>
                    <p class="text-muted small mb-4">Tambahkan pertanyaan yang sering diajukan agar peserta mudah menemukan informasi di halaman publik.</p>

                    <form wire:submit="save">
                        <div class="mb-3">
                            <label for="faq_question" class="form-label fw-semibold">Pertanyaan <span class="text-danger">*</span></label>
                            <input type="text" id="faq_question" class="form-control @error('question') is-invalid @enderror" wire:model="question" placeholder="Misal: Kapan batas akhir pendaftaran?" required>
                            @error('question') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="faq_answer" class="form-label fw-semibold">Jawaban <span class="text-danger">*</span></label>
                            <textarea id="faq_answer" class="form-control @error('answer') is-invalid @enderror" wire:model="answer" rows="4" placeholder="Tulis jawaban yang singkat dan jelas..." required></textarea>
                            @error('answer') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="d-flex gap-2">
                            @if($editingId)
                                <button type="button" class="btn btn-light" wire:click="$reset('editingId','question','answer')">Batal</button>
                            @endif
                            <button type="submit" class="btn btn-primary flex-fill" wire:loading.attr="disabled" wire:target="save">
                                <span wire:loading.remove wire:target="save">
                                    <i class="ti ti-{{ $editingId ? 'device-floppy' : 'plus' }} me-1"></i> {{ $editingId ? 'Simpan' : 'Tambah' }}
                                </span>
                                <span wire:loading wire:target="save">
                                    <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Menyimpan...
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card w-100 mb-4">
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                        <div>
                            <h5 class="card-title fw-semibold mb-1">Daftar FAQ</h5>
                            <p class="text-muted small mb-0">Pertanyaan dan jawaban yang tampil di halaman publik event.</p>
                        </div>
                        <span class="badge rounded-pill bg-primary-subtle text-primary px-3 py-2">
                            {{ $faqs->count() }} Pertanyaan
                        </span>
                    </div>

                    @if($faqs->isEmpty())
                        <div class="text-center py-5">
                            <i class="ti ti-help-circle fs-10 text-muted d-block mb-3" aria-hidden="true"></i>
                            <h5 class="fw-semibold text-muted mb-1">Belum ada FAQ</h5>
                            <p class="text-muted small mb-0">Tambahkan pertanyaan dan jawaban melalui formulir di samping.</p>
                        </div>
                    @else
                        <div class="d-flex flex-column gap-2">
                            @foreach($faqs as $f)
                                <div class="border rounded p-3" wire:key="faq-{{ $f->id }}">
                                    <div class="d-flex align-items-start justify-content-between gap-3">
                                        <div class="min-w-0">
                                            <h6 class="fw-semibold mb-1 text-body">{{ $f->question }}</h6>
                                            <p class="text-muted mb-0 small">{{ $f->answer }}</p>
                                        </div>
                                        <div class="d-flex gap-1 flex-shrink-0">
                                            <button type="button" class="btn btn-sm btn-outline-primary p-1" wire:click="edit({{ $f->id }})" title="Edit FAQ" aria-label="Edit FAQ {{ $f->question }}">
                                                <i class="ti ti-pencil" aria-hidden="true"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-danger p-1" wire:click="delete({{ $f->id }})" wire:confirm="Hapus FAQ ini?" title="Hapus FAQ" aria-label="Hapus FAQ {{ $f->question }}">
                                                <i class="ti ti-trash" aria-hidden="true"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
