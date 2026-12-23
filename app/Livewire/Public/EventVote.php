<?php

namespace App\Livewire\Public;

use App\Models\CompetitionCategory;
use App\Models\Eventner;
use App\Models\OverlaySetting;
use App\Models\Registration;
use App\Models\VoteBooster;
use App\Models\VoteTransaction;
use App\Services\AutoGoPay;
use App\Services\PendingPaymentGuard;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.frontend')]
class EventVote extends Component
{
    public $eventner;
    public $view = 'categories'; // 'categories', 'participants', 'payment', 'success'
    public $selectedCategoryId;
    public $search = '';
    public $selectedRegistrationId;
    public $voterName;
    public $voterEmail;
    public $voteCount = 10;
    public $voterComment = '';
    public $voterPhotoData = null;
    public bool $fancamEnabled = false;

    // Payment state
    public $qrImageUrl;
    public $expiryTime;
    public $currentTransactionId;
    public $autoGoPayTransactionId;
    public $paymentAmount;
    public $paymentConfirmed = false;

    /**
     * QR yang ditampilkan adalah QR lama milik email ini, bukan yang baru
     * diterbitkan. Dipakai view untuk menampilkan pemberitahuan.
     */
    public $reusedExisting = false;

    protected $queryString = [
        'search' => ['except' => ''],
        'selectedCategoryId' => ['except' => ''],
    ];

    /**
     * Anggaran percobaan kirim vote per menit — DUA angka, dan bedanya
     * disengaja.
     *
     * Kunci IP dipakai BERSAMA oleh semua orang di satu jaringan: satu sekolah,
     * satu kantor, satu warnet semuanya keluar lewat IP yang sama. Anggaran
     * kecil di kunci IP berarti satu orang yang menekan "Bayar" berulang kali
     * menahan seluruh jaringan — persis keluhan yang membuat pembatasan per
     * email ditambahkan. Kunci email sebaliknya hanya milik satu orang, jadi
     * anggarannya boleh ketat; itulah yang menahan satu pembeli yang berpindah
     * jaringan. Karena IP = banyak orang dan email = satu orang, anggaran IP
     * harus jauh lebih longgar.
     */
    private const MAX_ATTEMPTS_PER_IP = 20;

    private const MAX_ATTEMPTS_PER_EMAIL = 5;

    private const THROTTLE_DECAY_SECONDS = 60;

    /**
     * Aturan validasi sebagai method, bukan properti $rules.
     *
     * Batas atas voteCount bergantung pada event yang sedang dibuka
     * (`vote_max_per_order`), dan properti tidak bisa membaca objek. Tanpa
     * batas ini satu permintaan bisa meminta jumlah vote berapa pun — nominal
     * QRIS-nya ditentukan klien, bukan penyelenggara.
     *
     * @return array<string, string>
     */
    public function rules(): array
    {
        return [
            'selectedRegistrationId' => 'required|exists:registrations,id',
            'voterName' => 'required|string|max:255',
            'voterEmail' => 'required|email|max:255',
            'voteCount' => 'required|integer|min:1|max:' . $this->maxVotePerOrder,
        ];
    }

    /** Pesan batas atas menyebut angkanya — "max" bawaan tidak berguna di sini. */
    public function messages(): array
    {
        return [
            'voteCount.max' => 'Jumlah vote per transaksi maksimal ' . number_format($this->maxVotePerOrder, 0, ',', '.') . '.',
        ];
    }

    /**
     * Batas jumlah vote per transaksi untuk event ini.
     *
     * Dibaca dari konfigurasi event, meniru `maxPerOrder` di halaman tiket.
     * Kolomnya NOT NULL dengan default 1000 (migrasi
     * 2026_10_20_000003_batas_vote_per_transaksi), jadi tidak ada cabang
     * "kolom kosong" yang perlu ditebak di sini; `max(1, ...)` hanya penjaga
     * terakhir supaya batasnya tidak pernah 0 dan memblokir semua pembelian.
     */
    public function getMaxVotePerOrderProperty(): int
    {
        return max(1, (int) $this->eventner->vote_max_per_order);
    }

    public function mount($slug = null)
    {
        $resolved = app()->bound('current_eventner') ? app('current_eventner') : null;
        if ($resolved) {
            $this->eventner = $resolved;
        } else {
            $this->eventner = Eventner::with(['competitionCategories' => function ($q) {
                $q->whereNotNull('parent_id')->withCount('registrations');
            }])->approved()->where('slug', $slug)->firstOrFail();
        }

        // Cek voting ditutup
        if (!$this->eventner->vote_active) {
            if (in_array($this->view, ['payment', 'success'])) {
                $this->view = $this->selectedCategoryId ? 'participants' : 'categories';
            }
        }

        // Cek jadwal
        if ($this->eventner->vote_active && $this->eventner->vote_end && now()->gt($this->eventner->vote_end)) {
            $this->view = 'closed';
        }
        if ($this->eventner->vote_active && $this->eventner->vote_start && now()->lt($this->eventner->vote_start)) {
            $this->view = 'scheduled';
        }

        // Only allow participant view if voting is active and not scheduled/closed
        if ($this->selectedCategoryId && !in_array($this->view, ['scheduled', 'closed'])) {
            $this->view = 'participants';
        }

        $setting = OverlaySetting::where('eventner_id', $this->eventner->id)->first();
        $this->fancamEnabled = $setting ? (bool) $setting->enable_vote_fancam : false;
    }

    public function selectCategory($id)
    {
        $this->selectedCategoryId = $id;
        $this->view = 'participants';
    }

    public function backToCategories()
    {
        $this->view = 'categories';
        $this->selectedCategoryId = null;
        $this->search = '';
    }

    public function selectTeam($id)
    {
        // Peserta yang boleh divote HANYA milik event ini. Tampaknya id-nya
        // memang cuma dirender dari daftar event ini, tapi $id datang dari
        // DOM dan bisa diganti klien — tanpa cek ini suara (dan uang) bisa
        // dibukukan ke peserta event lain.
        $milikEventIni = Registration::where('eventner_id', $this->eventner->id)->find($id);

        if (!$milikEventIni) {
            $this->selectedRegistrationId = null;
            session()->flash('error', 'Peserta tidak ditemukan pada event ini.');
            return;
        }

        $this->selectedRegistrationId = $milikEventIni->id;
    }

    public function incrementVote()
    {
        // Tombol "+" tidak boleh melewati batas event: biarkan validasi yang
        // menolak angka yang DIKETIK, tapi menaikkan lewat tombol sampai
        // mustahil dibayar cuma bikin pembeli menabrak galat yang sama.
        $this->voteCount = min((int) $this->voteCount + 1, $this->maxVotePerOrder);
    }

    public function decrementVote()
    {
        $this->voteCount = max(1, (int)$this->voteCount - 1);
    }

    /**
     * Apakah voting sedang terbuka — satu-satunya sumber aturan ini.
     *
     * mount() memeriksa jadwal (vote_start/vote_end) untuk memilih tampilan,
     * tapi submitVote() hanya memeriksa vote_active. Karena view == 'payment'
     * TIDAK pernah dikembalikan ke 'closed'/'scheduled' oleh mount(), pembeli
     * yang membuka halaman sebelum vote_start masih memegang form lama: ia
     * bisa menekan bayar setelah voting ditutup (atau sebelum dibuka) dan
     * QRIS-nya tetap dibuat — uangnya masuk, suaranya tidak pernah sah.
     *
     * @return array{0:bool,1:string} [terbuka, pesan alasan bila tertutup]
     */
    public function votingState(): array
    {
        if (! $this->eventner->vote_active) {
            return [false, 'Fitur Vote Online sudah ditutup.'];
        }

        if ($this->eventner->vote_start && now()->lt($this->eventner->vote_start)) {
            return [false, 'Voting belum dibuka.'];
        }

        if ($this->eventner->vote_end && now()->gt($this->eventner->vote_end)) {
            return [false, 'Voting sudah ditutup.'];
        }

        return [true, ''];
    }

    /**
     * Kunci pembatas laju beserta anggaran masing-masing: satu per IP, satu per
     * email pembeli.
     *
     * Dulu hanya IP. Karena halaman ini publik dan anonim, satu orang di satu
     * jaringan (sekolah, kantor, warnet) cukup menekan "Bayar" berkali-kali
     * untuk menahan SEMUA pembeli lain di jaringan itu — dan sebaliknya, satu
     * pembeli yang berpindah jaringan bebas menumpuk QRIS PENDING sebanyak
     * yang ia mau. Email dinormalkan lewat PendingPaymentGuard supaya kuncinya
     * sama dengan yang dipakai gerbang satu-QR-per-email; kalau berbeda,
     * "Budi@Email.com" dan "budi@email.com" jadi dua kunci terpisah.
     *
     * Anggarannya dibawa bersama kuncinya, bukan disamakan: lihat komentar
     * MAX_ATTEMPTS_PER_IP soal kenapa IP dan email tidak boleh seketat itu.
     *
     * @return array<string, int> kunci => anggaran per menit
     */
    private function kunciPembatas(): array
    {
        $kunci = ['vote-submit:' . request()->ip() => self::MAX_ATTEMPTS_PER_IP];
        $email = PendingPaymentGuard::normalizeEmail($this->voterEmail);

        if ($email !== '') {
            $kunci['vote-submit-email:' . $email] = self::MAX_ATTEMPTS_PER_EMAIL;
        }

        return $kunci;
    }

    public function submitVote()
    {
        foreach ($this->kunciPembatas() as $kunci => $batas) {
            if (RateLimiter::tooManyAttempts($kunci, $batas)) {
                session()->flash('error', 'Terlalu banyak permintaan. Silakan coba lagi dalam satu menit.');
                return;
            }
        }

        foreach ($this->kunciPembatas() as $kunci => $batas) {
            RateLimiter::hit($kunci, self::THROTTLE_DECAY_SECONDS);
        }

        [$terbuka, $pesan] = $this->votingState();

        if (! $terbuka) {
            session()->flash('error', $pesan);
            $this->view = $terbuka ? $this->view : 'participants';

            return;
        }

        $this->validate();

        $basePrice = $this->eventner->vote_price ?? 1000;
        $multiplier = 1;

        // Cek vote booster aktif
        $activeBooster = VoteBooster::where('eventner_id', $this->eventner->id)
            ->active()
            ->orderByDesc('vote_multiplier')
            ->first();

        if ($activeBooster) {
            $multiplier = $activeBooster->vote_multiplier;
        }

        $totalVotes = $this->voteCount * $multiplier;
        $amount = $this->voteCount * $basePrice; // harga tetap per transaksi

        // Sudah punya QR hidup untuk email ini? Buka yang lama — jangan
        // menumpuk QR baru di gateway (lihat PendingPaymentGuard).
        $lama = PendingPaymentGuard::find(
            VoteTransaction::class,
            $this->eventner->id,
            $this->voterEmail,
        );

        if ($lama) {
            // Label di kartu pembayaran dibaca dari state, jadi jumlahnya harus
            // disamakan dengan baris lama — kalau tidak, pembeli melihat
            // "10 transaksi" di atas QR yang sebenarnya bernilai 3.
            $this->voteCount = max(1, (int) round($lama->amount / max(1, $basePrice)));
            $this->voterName = $lama->voter_name ?: $this->voterName;
            $this->voterComment = $lama->comment ?: $this->voterComment;
            $this->showExistingPayment($lama);

            return;
        }

        try {
            // Generate QRIS via AutoGoPay
            $service = new AutoGoPay();
            $result = $service->generateQris($amount);

            if (!($result['success'] ?? false)) {
                session()->flash('error', 'Gagal membuat QRIS. Silakan coba lagi.');
                return;
            }

            $data = $result['data'];

            $fancamActiveNow = (bool) (OverlaySetting::where('eventner_id', $this->eventner->id)->value('enable_vote_fancam') ?? false);
            $photoPath = null;
            if ($fancamActiveNow && $totalVotes > 50 && is_string($this->voterPhotoData)) {
                $photoPath = $this->storeVoterPhoto($this->voterPhotoData);
            }

            // Simpan transaksi PENDING. Email dinormalkan supaya gerbang
            // menemukan baris ini walau pembeli mengetik huruf besar/kecil beda.
            $transaction = VoteTransaction::create([
                'eventner_id' => $this->eventner->id,
                'registration_id' => $this->selectedRegistrationId,
                'autogopay_transaction_id' => $data['transaction_id'],
                'qr_url' => $data['qr_url'],
                'amount' => $amount,
                'votes_earned' => $totalVotes,
                'voter_name' => $this->voterName,
                'voter_email' => PendingPaymentGuard::normalizeEmail($this->voterEmail),
                'comment' => strip_tags($this->voterComment),
                'photo_path' => $photoPath,
                'status' => 'PENDING',
                'expires_at' => PendingPaymentGuard::deadlineFrom($data['expiry_time'] ?? null),
                'payable_until' => PendingPaymentGuard::payableUntil($data['expiry_time'] ?? null),
            ]);

            $this->voterPhotoData = null;
            $this->showPayment($transaction);

        } catch (\Exception $e) {
            Log::error('AutoGoPay QRIS generation failed (vote)', [
                'registration_id' => $this->selectedRegistrationId,
                'amount' => $amount,
                'error' => $e->getMessage(),
            ]);

            session()->flash('error', 'Gagal membuat QRIS: ' . $e->getMessage());
        }
    }

    private function storeVoterPhoto(string $dataUri): ?string
    {
        if (!preg_match('/^data:image\/(jpeg|jpg|png|webp);base64,(.+)$/i', $dataUri, $matches)) {
            return null;
        }

        $binary = base64_decode($matches[2], true);
        if ($binary === false || strlen($binary) > 700 * 1024) {
            return null;
        }

        $ext = strtolower($matches[1]) === 'jpeg' ? 'jpg' : strtolower($matches[1]);
        $path = 'vote-photos/' . date('Y/m') . '/' . Str::uuid() . '.' . $ext;
        Storage::disk('public')->put($path, $binary);

        return $path;
    }

    /**
     * Tampilkan QR dari baris transaksi yang SUDAH ada.
     *
     * `expiryTime` diambil dari kolom `expires_at`, bukan dari balasan gateway:
     * hitungan mundur di view harus menunjukkan sisa waktu QR lama, dan
     * memanggil ulang /qris/status hanya untuk itu berarti satu panggilan
     * gateway tambahan pada setiap klik "Bayar".
     */
    private function showExistingPayment(VoteTransaction $transaction): void
    {
        $this->qrImageUrl = $transaction->qr_url;
        $this->expiryTime = PendingPaymentGuard::expiryForDisplay($transaction)->toIso8601String();
        $this->currentTransactionId = $transaction->id;
        $this->autoGoPayTransactionId = $transaction->autogopay_transaction_id;
        $this->paymentAmount = $transaction->amount;
        $this->paymentConfirmed = false;
        $this->reusedExisting = true;
        $this->view = 'payment';
    }

    private function showPayment(VoteTransaction $transaction): void
    {
        $this->qrImageUrl = $transaction->qr_url;
        $this->expiryTime = PendingPaymentGuard::expiryForDisplay($transaction)->toIso8601String();
        $this->currentTransactionId = $transaction->id;
        $this->autoGoPayTransactionId = $transaction->autogopay_transaction_id;
        $this->paymentAmount = $transaction->amount;
        $this->paymentConfirmed = false;
        $this->reusedExisting = false;
        $this->view = 'payment';
    }

    /**
     * Polling untuk cek status pembayaran (fallback jika webhook delay).
     */
    public function checkPaymentStatus()
    {
        if (!$this->autoGoPayTransactionId || $this->paymentConfirmed) {
            return;
        }

        // Cek dari database dulu (lebih cepat jika webhook sudah masuk)
        $tx = VoteTransaction::find($this->currentTransactionId);
        if ($tx && $tx->status === 'PAID') {
            $this->paymentConfirmed = true;
            $this->view = 'success';
            return;
        }

        // Status EXPIRED tidak langsung dipercaya sebagai akhir: pembeli bisa
        // menyelesaikan pembayaran setelah QR dinyatakan kedaluwarsa. Karena
        // itu tetap dicek ke gateway — kalau ternyata settlement, vote-nya
        // dikreditkan (claimPaid menerima PENDING maupun EXPIRED).
        $expired = $tx && $tx->status === 'EXPIRED';

        // Fallback: cek langsung ke AutoGoPay API
        try {
            $service = new AutoGoPay();
            $result = $service->checkStatus($this->autoGoPayTransactionId);

            $status = $result['data']['transaction_status'] ?? 'pending';

            if ($status === 'settlement') {
                // Atomic claim — siapa yang duluan klaim yang menang.
                //
                // claimPaid() mengembalikan false bila barisnya sudah PAID
                // atau sudah tidak bisa diklaim. Dulu hasilnya diabaikan dan
                // halaman selalu bilang "berhasil", padahal bisa saja klaim
                // itu kalah dari webhook/polling lain — pembeli melihat sukses
                // untuk suara yang tidak pernah bertambah.
                $terklaim = $tx ? $tx->claimPaid() : false;

                if ($terklaim || ($tx && $tx->fresh()?->status === 'PAID')) {
                    $this->paymentConfirmed = true;
                    $this->view = 'success';
                } else {
                    session()->flash('error', 'Pembayaran belum bisa dikonfirmasi. Tunggu sebentar, lalu buka lagi halaman ini.');
                }
            } elseif ($status === 'expire') {
                if ($expired) {
                    $this->view = 'participants';
                    session()->flash('error', 'Pembayaran kedaluwarsa. Silakan coba lagi.');
                    return;
                }

                if ($tx) {
                    VoteTransaction::where('id', $tx->id)
                        ->where('status', 'PENDING')
                        ->update(['status' => 'EXPIRED']);
                }
                $this->view = 'participants';
                session()->flash('error', 'Pembayaran kedaluwarsa. Silakan coba lagi.');
            }
        } catch (\Exception $e) {
            // Silently fail — akan retry di polling berikutnya
            Log::warning('AutoGoPay status check failed', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Batalkan QR yang sedang ditampilkan lalu kembali ke daftar peserta.
     *
     * Sebelumnya method ini hanya membersihkan state Livewire: baris PENDING
     * dan QR di gateway tetap hidup dan tetap bisa dibayar, jadi pembeli yang
     * mengira sudah membatalkan tetap meninggalkan QR beredar.
     *
     * Kalau gateway menolak membatalkan, state-nya sengaja TIDAK dibersihkan —
     * QR-nya masih bisa dibayar, jadi menutup layarnya hanya menyembunyikan
     * masalah sekaligus menahan pembeli tanpa penjelasan.
     */
    public function resetPayment()
    {
        if ($this->currentTransactionId) {
            $row = VoteTransaction::find($this->currentTransactionId);

            if ($row && ! PendingPaymentGuard::release($row)) {
                session()->flash('error', 'QR tidak bisa dibatalkan di sisi gateway. Coba lagi sebentar lagi, atau tunggu QR-nya kedaluwarsa.');

                return;
            }
        }

        $this->qrImageUrl = null;
        $this->expiryTime = null;
        $this->currentTransactionId = null;
        $this->autoGoPayTransactionId = null;
        $this->paymentAmount = null;
        $this->paymentConfirmed = false;
        $this->reusedExisting = false;
        $this->view = 'participants';
    }

    /**
     * Jumlah vote yang BENAR-BENAR tercatat untuk transaksi yang baru dibayar.
     *
     * voteCount cuma jumlah yang diketik pembeli; yang tersimpan di
     * votes_earned sudah dikali vote booster aktif. Halaman sukses dulu
     * mencetak voteCount apa adanya, jadi saat booster jalan pembeli melihat
     * angka yang lebih kecil daripada yang benar-benar masuk ke peringkat.
     */
    public function getCreditedVotesProperty(): int
    {
        if ($this->currentTransactionId) {
            $tx = VoteTransaction::find($this->currentTransactionId);

            if ($tx) {
                return (int) $tx->votes_earned;
            }
        }

        return (int) $this->voteCount;
    }

    public function getActiveBoosterProperty()
    {
        return VoteBooster::where('eventner_id', $this->eventner->id)
            ->active()
            ->orderByDesc('vote_multiplier')
            ->first();
    }

    public function getAllBoostersProperty()
    {
        return VoteBooster::where('eventner_id', $this->eventner->id)
            ->where('is_active', true)
            ->orderBy('starts_at')
            ->get();
    }

    /**
     * Top 10 pendukung seluruh kategori — agregasi per email voter.
     */
    public function getTopSupportersProperty()
    {
        return VoteTransaction::where('eventner_id', $this->eventner->id)
            ->where('status', 'PAID')
            ->whereNotNull('voter_email')
            ->selectRaw('voter_email, MAX(voter_name) as voter_name, SUM(votes_earned) as total_votes, COUNT(*) as total_transactions')
            ->groupBy('voter_email')
            ->orderByDesc('total_votes')
            ->limit(10)
            ->get();
    }

    public function getClosedVoteResultsProperty()
    {
        return $this->eventner->competitionCategories()
            ->whereNotNull('parent_id')
            ->with([
                'parent',
                'registrations' => function ($q) {
                    $q->withSum(['voteTransactions as total_votes' => function ($q) {
                        $q->where('status', 'PAID');
                    }], 'votes_earned')->orderByDesc('total_votes');
                },
            ])
            ->orderBy('sort_order')
            ->get();
    }

    public function render()
    {
        $participants = collect();
        $selectedCategory = null;
        $recentComments = collect();

        if ($this->selectedCategoryId) {
            $selectedCategory = CompetitionCategory::find($this->selectedCategoryId);

            $query = Registration::where('competition_category_id', $this->selectedCategoryId)
                ->withSum(['voteTransactions as total_votes' => function($q) {
                    $q->where('status', 'PAID');
                }], 'votes_earned')
                ->orderByDesc('total_votes');

            if ($this->search) {
                $query->where(function ($q) {
                    $q->where('nama_sekolah', 'like', '%' . $this->search . '%')
                      ->orWhere('nama_pelatih', 'like', '%' . $this->search . '%');
                });
            }

            $participants = $query->get();

            // Load recent comments per participant
            $regIds = $participants->pluck('id');
            $recentComments = \App\Models\VoteTransaction::whereIn('registration_id', $regIds)
                ->where('status', 'PAID')
                ->whereNotNull('comment')
                ->where('comment', '!=', '')
                ->orderByDesc('paid_at')
                ->get()
                ->groupBy('registration_id');

        }

        // All comments for floating widget (from all participants in event)
        $allComments = \App\Models\VoteTransaction::with('registration')
            ->where('eventner_id', $this->eventner->id)
            ->where('status', 'PAID')
            ->whereNotNull('comment')
            ->where('comment', '!=', '')
            ->orderByDesc('paid_at')
            ->limit(50)
            ->get();

        // Total vote count across all participants
        $totalEventVotes = \App\Models\VoteTransaction::where('eventner_id', $this->eventner->id)
            ->where('status', 'PAID')
            ->sum('votes_earned');

        $categories = $this->eventner->competitionCategories()
            ->whereNotNull('parent_id')
            ->with('parent')
            ->withCount('registrations')
            ->orderBy('sort_order')
            ->get();

        $categoryStats = collect();
        if (! $this->selectedCategoryId && $categories->isNotEmpty()) {
            $regsByCat = Registration::where('eventner_id', $this->eventner->id)
                ->whereIn('competition_category_id', $categories->pluck('id'))
                ->withSum(['voteTransactions as total_votes' => fn($q) => $q->where('status', 'PAID')], 'votes_earned')
                ->get()
                ->groupBy('competition_category_id');

            foreach ($categories as $cat) {
                $catRegs = $regsByCat->get($cat->id, collect())->sortByDesc('total_votes')->values();
                $top = $catRegs->first();
                $categoryStats[$cat->id] = [
                    'total_votes' => (int) $catRegs->sum('total_votes'),
                    'leader_name' => $top && (int) $top->total_votes > 0 ? $top->display_name : null,
                    'leader_votes' => $top ? (int) $top->total_votes : 0,
                ];
            }
        }

        return view('livewire.public.event-vote', [
            'participants' => $participants,
            'selectedCategory' => $selectedCategory,
            'categories' => $categories,
            'categoryStats' => $categoryStats,
            'recentComments' => $recentComments,
            'allComments' => $allComments ?? collect(),
            'totalEventVotes' => $totalEventVotes ?? 0,
        ])->title('Vote Peserta - ' . $this->eventner->nama_event)
         ->layoutData(['eventner' => $this->eventner]);
    }
}
