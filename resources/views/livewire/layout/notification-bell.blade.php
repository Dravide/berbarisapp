<li class="nav-item nav-icon-hover-bg rounded-circle dropdown position-relative"
    wire:poll.30s
    x-data="{ open: false }"
    @click.outside="open = false"
    @keydown.escape.window="open = false">

    @php
        $unread = $this->unreadCount;
        $items = $this->items;
        $hasRead = $items->contains(fn ($n) => $n->read_at !== null);
    @endphp

    <a class="nav-link position-relative"
       href="javascript:void(0)"
       id="drop2"
       role="button"
       @click.prevent="open = !open"
       :aria-expanded="open ? 'true' : 'false'"
       aria-label="Notifikasi">
        <i class="ti ti-bell-ringing"></i>
        @if ($unread > 0)
            <span class="position-absolute translate-middle badge rounded-pill bg-danger"
                  style="top: 14px; right: 2px; font-size: 10px; padding: 2px 5px; line-height: 1.1;">
                {{ $unread > 99 ? '99+' : $unread }}
            </span>
        @endif
    </a>

    <div class="dropdown-menu content-dd dropdown-menu-end shadow-lg border"
         :class="{ 'show': open }"
         x-show="open"
         x-transition.opacity.duration.150ms
         x-cloak
         aria-labelledby="drop2"
         style="right: 0; left: auto; min-width: 340px; max-width: 92vw;">

        {{-- Header dropdown --}}
        <div class="d-flex align-items-center justify-content-between py-3 px-4 border-bottom">
            <div class="d-flex align-items-center gap-2">
                <h6 class="mb-0 fw-semibold">Notifikasi</h6>
                @if ($unread > 0)
                    <span class="badge text-bg-primary rounded-pill px-2 py-1" style="font-size: 11px;">{{ $unread }} baru</span>
                @endif
            </div>
            @if ($unread > 0)
                <button type="button"
                        wire:click="markAllAsRead"
                        class="btn btn-link btn-sm p-0 text-decoration-none fw-semibold"
                        style="font-size: 12px;">
                    Tandai semua dibaca
                </button>
            @endif
        </div>

        {{-- Daftar notifikasi --}}
        <div class="message-body" style="max-height: 360px; overflow-y: auto;">
            @if ($items->isEmpty())
                <div class="py-5 px-4 text-center">
                    <i class="ti ti-bell-off fs-7 d-block mb-2 text-muted opacity-50"></i>
                    <span class="fs-2 d-block text-body-secondary">Belum ada notifikasi</span>
                </div>
            @else
                @foreach ($items as $item)
                    @php
                        $data = $item->data ?? [];
                        $isUnread = $item->read_at === null;
                        $color = in_array($data['color'] ?? 'primary', ['primary', 'success', 'warning', 'info', 'danger'], true)
                            ? $data['color']
                            : 'primary';
                        $icon = $data['icon'] ?? 'ti-bell';
                    @endphp
                    <a href="javascript:void(0)"
                       wire:key="hdr-notif-{{ $item->id }}"
                       wire:click.prevent="openNotification('{{ $item->id }}')"
                       class="py-3 px-4 d-flex align-items-start gap-3 dropdown-item border-bottom text-wrap {{ $isUnread ? 'bg-primary-subtle bg-opacity-25' : '' }}"
                       style="white-space: normal;">
                        <span class="flex-shrink-0 rounded-circle d-inline-flex align-items-center justify-content-center bg-{{ $color }}-subtle text-{{ $color }}"
                              style="width: 38px; height: 38px;">
                            <i class="ti {{ $icon }} fs-5"></i>
                        </span>
                        <div class="flex-grow-1 min-w-0">
                            <div class="d-flex align-items-center justify-content-between gap-2">
                                <span class="fw-semibold text-dark small {{ $isUnread ? '' : 'text-opacity-75' }}">
                                    {{ $data['title'] ?? 'Notifikasi' }}
                                </span>
                                @if ($isUnread)
                                    <span class="rounded-circle bg-primary flex-shrink-0" style="width: 8px; height: 8px;"></span>
                                @endif
                            </div>
                            <p class="mb-1 text-muted" style="font-size: 12px; line-height: 1.4;">
                                {{ $data['body'] ?? '' }}
                            </p>
                            <span class="text-muted" style="font-size: 11px;">
                                {{ $item->created_at?->diffForHumans() }}
                            </span>
                        </div>
                    </a>
                @endforeach
            @endif
        </div>

        {{-- Footer dropdown --}}
        @if ($hasRead)
            <div class="py-2 px-4 border-top text-center bg-light-subtle">
                <button type="button"
                        wire:click="clearRead"
                        class="btn btn-link btn-sm p-0 text-muted text-decoration-none"
                        style="font-size: 12px;">
                    <i class="ti ti-trash me-1"></i> Bersihkan yang sudah dibaca
                </button>
            </div>
        @endif
    </div>
</li>
