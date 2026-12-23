<div>
    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
                <div class="card-body px-4 py-3">
                    <div class="row align-items-center">
                        <div class="col-9">
                            <h4 class="fw-semibold mb-8">Activity Log</h4>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="{{ route('dashboard') }}">Dashboard</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Activity Log</li>
                                </ol>
                            </nav>
                        </div>
                        <div class="col-3 text-end mb-n5">
                            <img src="{{ asset('templates/assets/images/breadcrumb/ChatBc.png') }}" alt="" class="img-fluid mb-n4" style="max-height: 80px;" />
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="card w-100 mb-4">
                <div class="card-body p-4">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-6">
                            <label for="activitySearch" class="form-label fw-semibold">Cari Aktivitas</label>
                            <input type="text" id="activitySearch" class="form-control" wire:model.live="search" placeholder="Cari aktivitas..." aria-label="Cari aktivitas">
                        </div>
                        <div class="col-md-4">
                            <label for="activityFilterEvent" class="form-label fw-semibold">Jenis Event</label>
                            <select id="activityFilterEvent" class="form-select" wire:model.live="filterEvent" aria-label="Filter jenis event">
                                <option value="">Semua Event</option>
                                <option value="created">Dibuat</option>
                                <option value="updated">Diperbarui</option>
                                <option value="deleted">Dihapus</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-outline-secondary w-100" wire:click="$set('search', ''); $set('filterEvent', '')" wire:loading.attr="disabled">
                                <i class="ti ti-refresh me-1"></i> Reset
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Activity Table -->
            <div class="card w-100 mb-4">
                <div class="card-header bg-transparent border-bottom py-3 px-4">
                    <h5 class="card-title fw-semibold mb-1">Riwayat Aktivitas</h5>
                    <p class="text-muted small mb-0">Catatan perubahan data yang dilakukan oleh panitia dan sistem.</p>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-bottom-0 ps-4" width="180px"><h6 class="fw-semibold mb-0">Waktu</h6></th>
                                    <th class="border-bottom-0" width="120px"><h6 class="fw-semibold mb-0">Tipe</h6></th>
                                    <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Deskripsi</h6></th>
                                    <th class="border-bottom-0" width="150px"><h6 class="fw-semibold mb-0">Oleh</h6></th>
                                    <th class="border-bottom-0" width="100px"><h6 class="fw-semibold mb-0">Event</h6></th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($activities as $activity)
                                    <tr>
                                        <td class="ps-4">
                                            <span class="fw-semibold">{{ $activity->created_at->format('d/m/Y') }}</span>
                                            <br><span class="text-muted fs-2">{{ $activity->created_at->format('H:i') }}</span>
                                        </td>
                                        <td>
                                            @php
                                                $shortType = class_basename($activity->subject_type);
                                            @endphp
                                            <span class="badge bg-secondary-subtle text-secondary">{{ $shortType }}</span>
                                        </td>
                                        <td>{{ $activity->description }}</td>
                                        <td>
                                            @if($activity->causer)
                                                {{ $activity->causer->name ?? 'System' }}
                                            @else
                                                <span class="text-muted">System</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($activity->event === 'created')
                                                <span class="badge bg-success-subtle text-success">Dibuat</span>
                                            @elseif($activity->event === 'updated')
                                                <span class="badge bg-info-subtle text-info">Diupdate</span>
                                            @elseif($activity->event === 'deleted')
                                                <span class="badge bg-danger-subtle text-danger">Dihapus</span>
                                            @else
                                                <span class="badge bg-secondary-subtle text-secondary">{{ ucfirst($activity->event) }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5 text-muted">
                                            <i class="ti ti-history fs-10 text-muted d-block mb-2"></i>
                                            <p class="mb-0">Belum ada aktivitas tercatat.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if($activities->hasPages())
                <div class="card-footer bg-transparent border-top py-3 px-4">
                    {{ $activities->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
