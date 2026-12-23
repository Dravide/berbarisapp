<div>
    {{-- Page Header --}}
    <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">Sertifikat Juara</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item">
                                <a class="text-muted text-decoration-none" href="{{ route('dashboard') }}">Home</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Sertifikat Juara</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-3 text-end mb-n5">
                    <img src="{{ asset('templates/assets/images/breadcrumb/ChatBc.png') }}" alt="" class="img-fluid mb-n4" style="max-height: 80px;" />
                </div>
            </div>
        </div>
    </div>

    {{-- Template Form --}}
    @if($showTemplateForm)
    <div class="card w-100 mb-4">
        <div class="card-header bg-transparent border-bottom py-3 px-4">
            <h5 class="card-title fw-semibold mb-0">{{ $editingTemplate ? 'Edit Template' : 'Tambah Template' }}</h5>
        </div>
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="tplName" class="form-label fw-semibold">Nama Template <span class="text-danger">*</span></label>
                    <input type="text" id="tplName" class="form-control @error('templateForm.name') is-invalid @enderror" wire:model="templateForm.name" placeholder="Contoh: Sertifikat Juara Umum SD">
                    @error('templateForm.name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label for="tplPreset" class="form-label fw-semibold">Ukuran Kertas</label>
                    <select id="tplPreset" class="form-select" wire:model.live="presetKey">
                        <option value="">-- Pilih Preset --</option>
                        @foreach($paperPresets as $key => $preset)
                            <option value="{{ $key }}">{{ $preset['label'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="tplWidth" class="form-label fw-semibold">Lebar (mm)</label>
                    <input type="number" id="tplWidth" class="form-control" wire:model="templateForm.width" step="0.1" min="50" max="1000">
                </div>
                <div class="col-md-2">
                    <label for="tplHeight" class="form-label fw-semibold">Tinggi (mm)</label>
                    <input type="number" id="tplHeight" class="form-control" wire:model="templateForm.height" step="0.1" min="50" max="1000">
                </div>
                <div class="col-md-6">
                    <label for="tplImage" class="form-label fw-semibold">Upload Gambar Template</label>
                    <input type="file" id="tplImage" class="form-control @error('templateImage') is-invalid @enderror" wire:model="templateImage" accept="image/png,image/jpeg,image/webp">
                    @error('templateImage') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    <small class="text-muted">Format PNG/JPG/WebP. Maks 10MB.</small>
                </div>
                <div class="col-md-12">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="show-besign" wire:model.live="templateForm.show_besign">
                        <label class="form-check-label" for="show-besign">Tampilkan BeSign<br><small class="text-muted">Watermark/lisensi kecil di pojok sertifikat</small></label>
                    </div>
                </div>
                <div class="col-md-6">
                    <label for="tplBesignText" class="form-label fw-semibold">Teks BeSign</label>
                    <input type="text" id="tplBesignText" class="form-control" wire:model="templateForm.besign_text"
                           placeholder="Contoh: Diterbitkan oleh {{ app_name() }}">
                    <small class="text-muted">Ditampilkan sebagai watermark kecil. Kosongkan untuk default "Diterbitkan oleh {nama_event}"</small>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="button" class="btn btn-primary" wire:click="saveTemplate" wire:loading.attr="disabled" wire:target="saveTemplate">
                    <span wire:loading.remove wire:target="saveTemplate"><i class="ti ti-device-floppy me-1"></i> Simpan</span>
                    <span wire:loading wire:target="saveTemplate"><span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Menyimpan...</span>
                </button>
                <button type="button" class="btn btn-light" wire:click="$set('showTemplateForm', false)">
                    Batal
                </button>
            </div>
        </div>
    </div>
    @endif

    {{-- Template List --}}
    <div class="card w-100 mb-4">
        <div class="card-header bg-transparent border-bottom py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
                <h5 class="card-title mb-0 fw-semibold">Daftar Template</h5>
                <span class="badge bg-primary-subtle text-primary">{{ count($templates) }}</span>
            </div>
            <button type="button" class="btn btn-primary btn-sm" wire:click="createTemplate">
                <i class="ti ti-plus me-1"></i> Template Baru
            </button>
        </div>
        <div class="table-responsive">
            <table class="table align-middle text-nowrap mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="border-bottom-0" style="width: 60px;"><h6 class="fw-semibold mb-0">Preview</h6></th>
                        <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Nama Template</h6></th>
                        <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Ukuran</h6></th>
                        <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Field Teks</h6></th>
                        <th class="border-bottom-0 text-center"><h6 class="fw-semibold mb-0">Aksi</h6></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($templates as $tpl)
                        <tr wire:key="tpl-{{ $tpl['id'] }}">
                            <td>
                                <div class="bg-body-tertiary border rounded-1 overflow-hidden" style="width: 50px; height: 35px;">
                                    @if($tpl['image_url'])
                                        <img src="{{ $tpl['image_url'] }}" alt="{{ $tpl['name'] }}" style="width:100%; height:100%; object-fit: cover;">
                                    @else
                                        <div class="d-flex align-items-center justify-content-center h-100 text-muted">
                                            <i class="ti ti-photo fs-6"></i>
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td class="fw-semibold">
                                {{ $tpl['name'] }}
                                @if($tpl['is_active'])
                                    <span class="badge bg-success-subtle text-success ms-1">Dipakai</span>
                                @endif
                            </td>
                            <td class="text-muted">{{ $tpl['width'] }} × {{ $tpl['height'] }} mm</td>
                            <td>
                                <span class="badge bg-info-subtle text-info">{{ $tpl['fields_count'] }}</span>
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    @unless($tpl['is_active'])
                                        <button type="button" class="btn btn-sm btn-success"
                                            wire:click="setActiveTemplate({{ $tpl['id'] }})"
                                            title="Pakai template ini untuk unduhan sertifikat">
                                            <i class="ti ti-check me-1"></i> Pakai
                                        </button>
                                    @endunless
                                    <a href="{{ route('eventner.certificate.editor', $tpl['id']) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="ti ti-edit me-1"></i> Atur Field
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline-danger"
                                        wire:click="openPdfModal({{ $tpl['id'] }})"
                                        title="Download PDF sertifikat dengan template ini"
                                        aria-label="Download PDF sertifikat"
                                        @if($tpl['fields_count'] == 0) disabled @endif>
                                        <i class="ti ti-file-download"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-light" wire:click="editTemplate({{ $tpl['id'] }})"
                                        title="Ubah nama/ukuran" aria-label="Ubah nama dan ukuran">
                                        <i class="ti ti-pencil"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-light text-danger"
                                        wire:click="deleteTemplate({{ $tpl['id'] }})"
                                        wire:confirm="Hapus template ini? Semua field teks juga akan dihapus."
                                        title="Hapus" aria-label="Hapus template">
                                        <i class="ti ti-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-5">
                                <i class="ti ti-certificate-off fs-10 text-muted d-block mb-3"></i>
                                <h5 class="fw-semibold text-muted">Belum Ada Template</h5>
                                <p class="text-muted mb-0">Klik "Template Baru" untuk memulai.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Modal Download PDF per Template --}}
    @if($pdfTemplateId)
    <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,.5); z-index: 1050;">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title text-white fw-semibold">
                        <i class="ti ti-file-download me-1"></i> Download Sertifikat PDF
                    </h5>
                    <button type="button" class="btn-close btn-close-white" wire:click="cancelPdfModal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    @php $pdfTpl = collect($templates)->firstWhere('id', $pdfTemplateId); @endphp
                    <div class="alert alert-danger border-0 bg-danger-subtle text-danger mb-3">
                        <i class="ti ti-certificate me-1"></i> Template: <strong>{{ $pdfTpl['name'] ?? '' }}</strong>
                    </div>
                    <div class="mb-3">
                        <label for="pdfChampionCat" class="form-label fw-semibold">Kategori Juara</label>
                        <select id="pdfChampionCat" class="form-select" wire:model.live="pdfChampionCategoryId">
                            <option value="">-- Pilih Kategori Juara --</option>
                            @foreach($championCategories as $cc)
                                <option value="{{ $cc->id }}">{{ $cc->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="pdfCompCat" class="form-label fw-semibold">Kategori Lomba</label>
                        <select id="pdfCompCat" class="form-select" wire:model.live="pdfCompetitionCategoryId">
                            <option value="">-- Pilih Kategori Lomba --</option>
                            @foreach($competitionCategories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->parent ? $cat->parent->name . ' - ' : '' }}{{ $cat->name }}</option>
                            @endforeach
                        </select>
                        <small class="form-text text-muted">Hanya tingkat yang relevan dengan kategori juara terpilih.</small>
                    </div>
                    <div class="mb-3">
                        <label for="pdfSchool" class="form-label fw-semibold">Sekolah</label>
                        <select id="pdfSchool" class="form-select" wire:model.live="pdfSchool"
                                @if(!$pdfCompetitionCategoryId) disabled @endif>
                            <option value="">-- Semua Sekolah --</option>
                            @foreach($schoolOptions as $opt)
                                <option value="{{ $opt['key'] }}">{{ $opt['label'] }}</option>
                            @endforeach
                        </select>
                        <small class="form-text text-muted">Pilih sekolah untuk mengunduh sertifikat juara sekolah tsb saja. Peringkat tetap dari kompetisi penuh.</small>
                    </div>
                    <div class="mb-3">
                        <label for="pdfMode" class="form-label fw-semibold">Mode Sertifikat</label>
                        <select id="pdfMode" class="form-select" wire:model.live="pdfMode">
                            <option value="participant">Per Siswa (1 sertifikat 1 nama)</option>
                            <option value="school">Per Pasukan (semua nama pasukan 1 sertifikat)</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" wire:click="cancelPdfModal">
                        <i class="ti ti-x me-1"></i> Batal
                    </button>
                    @php $pdfReady = $pdfChampionCategoryId && $pdfCompetitionCategoryId; @endphp
                    <a href="{{ route('eventner.certificate.pdf', [
                        'template_id' => $pdfTemplateId,
                        'champion_category_id' => $pdfChampionCategoryId,
                        'competition_category_id' => $pdfCompetitionCategoryId,
                        'school' => $pdfSchool,
                        'mode' => $pdfMode,
                    ]) }}"
                       target="_blank"
                       class="btn btn-danger {{ !$pdfReady ? 'disabled' : '' }}">
                        <i class="ti ti-file-download me-1"></i> Download PDF
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
