<div class="modal fade" id="handoverBeritaAcaraModal" tabindex="-1" aria-labelledby="handoverBeritaAcaraModalLabel" aria-hidden="true" wire:ignore.self>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('eventner.handover.berita-acara-pdf') }}" method="GET" target="_blank">
                <div class="modal-header">
                    <h5 class="modal-title fw-semibold" id="handoverBeritaAcaraModalLabel">
                        <i class="ti ti-file-certificate me-1 text-primary"></i> Berita Acara Serah Terima (PDF)
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted small mb-3">
                        Atur potongan pajak dan biaya aplikasi (opsional) sebelum mengunduh Berita Acara Serah Terima hasil Voting &amp; Tiket.
                    </p>

                    {{-- Potongan Pajak --}}
                    <div class="p-3 rounded border bg-light mb-3">
                        <label class="form-label fw-semibold mb-2">Potongan Pajak</label>
                        <div class="row g-2">
                            <div class="col-12">
                                <input type="text" name="tax_label" class="form-control form-control-sm" value="Potongan Pajak" placeholder="Label (mis. PPh / Pajak Hiburan)">
                            </div>
                            <div class="col-5">
                                <select name="tax_type" class="form-select form-select-sm">
                                    <option value="percent" selected>Persentase (%)</option>
                                    <option value="nominal">Nominal (Rp)</option>
                                </select>
                            </div>
                            <div class="col-7">
                                <input type="number" name="tax_value" step="0.01" min="0" value="0" class="form-control form-control-sm" placeholder="0">
                            </div>
                        </div>
                    </div>

                    {{-- Potongan Aplikasi --}}
                    <div class="p-3 rounded border bg-light mb-3">
                        <label class="form-label fw-semibold mb-2">Potongan Aplikasi (Berbaris.app)</label>
                        <div class="row g-2">
                            <div class="col-12">
                                <input type="text" name="app_fee_label" class="form-control form-control-sm" value="Potongan Aplikasi Berbaris.app" placeholder="Label biaya aplikasi">
                            </div>
                            <div class="col-5">
                                <select name="app_fee_type" class="form-select form-select-sm">
                                    <option value="percent" selected>Persentase (%)</option>
                                    <option value="nominal">Nominal (Rp)</option>
                                </select>
                            </div>
                            <div class="col-7">
                                <input type="number" name="app_fee_value" step="0.01" min="0" value="0" class="form-control form-control-sm" placeholder="0">
                            </div>
                        </div>
                    </div>

                    {{-- Pihak Pertama & Catatan --}}
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Nama Penanda Tangan (Pihak Pertama / Berbaris.app)</label>
                        <input type="text" name="first_party_name" class="form-control form-control-sm" value="Tim Berbaris.app">
                    </div>
                    <div>
                        <label class="form-label small fw-semibold">Catatan Tambahan (Opsional)</label>
                        <textarea name="notes" rows="2" class="form-control form-control-sm" placeholder="Misal: Nomor rekening tujuan settlement atau keterangan kesepakatan..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="ti ti-download me-1"></i> Unduh Berita Acara PDF
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
