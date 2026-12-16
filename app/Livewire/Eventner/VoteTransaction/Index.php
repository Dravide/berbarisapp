<?php

namespace App\Livewire\Eventner\VoteTransaction;

use App\Models\Registration;
use App\Traits\FeatureGatedComponent;
use App\Models\Ticket;
use App\Models\VoteTransaction;
use App\Services\AutoGoPay;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
class Index extends Component
{
    use WithPagination;
    use FeatureGatedComponent;

    protected string $requiredFeature = 'vote_transactions';

    protected string $paginationTheme = 'bootstrap';

    public string $search = '';
    public string $filterStatus = '';
    public string $filterRegistration = '';
    public string $dateFrom = '';
    public string $dateTo = '';
    public bool $showRevenue = false;

    /** Hasil audit ulang transaksi PAID terhadap AutoGoPay (read-only). */
    public ?array $paidAuditSummary = null;
    public array $paidAuditAnomalies = [];

    protected $queryString = [
        'search' => ['except' => ''],
        'filterStatus' => ['except' => ''],
        'filterRegistration' => ['except' => ''],
        'dateFrom' => ['except' => ''],
        'dateTo' => ['except' => ''],
    ];

    public function mount()
    {
        $this->bootFeatureGate();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterStatus()
    {
        $this->resetPage();
    }

    public function updatingFilterRegistration()
    {
        $this->resetPage();
    }

    public function updatingDateFrom()
    {
        $this->resetPage();
    }

    public function updatingDateTo()
    {
        $this->resetPage();
    }

    public function resetFilters()
    {
        $this->reset(['search', 'filterStatus', 'filterRegistration', 'dateFrom', 'dateTo']);
        $this->resetPage();
    }

    public function toggleRevenue()
    {
        $this->showRevenue = !$this->showRevenue;
    }

    public function syncPending()
    {
        $eventner = auth()->user()->eventner;
        abort_unless($eventner, 403);

        // Cek baik PENDING maupun EXPIRED (jalur pulih EXPIRED → PAID untuk
        // transaksi yang terlambat dibayar atau terlewat jendela 24 jam job).
        $pending = VoteTransaction::where('eventner_id', $eventner->id)
            ->whereIn('status', ['PENDING', 'EXPIRED'])
            ->whereNotNull('autogopay_transaction_id')
            ->orderByDesc('id')
            ->get();

        $pendingTickets = Ticket::where('eventner_id', $eventner->id)
            ->whereIn('status', ['PENDING', 'EXPIRED'])
            ->whereNotNull('autogopay_transaction_id')
            ->orderByDesc('id')
            ->get();

        $total = $pending->count() + $pendingTickets->count();
        if ($total === 0) {
            session()->flash('success', 'Tidak ada transaksi PENDING atau EXPIRED untuk disinkronkan.');
            return;
        }

        // Batch: hingga 150 transaksi per klik (dipecah per 50 ke HTTP pool)
        // agar 85+ transaksi PENDING/EXPIRED bisa selesai dalam 1 klik.
        $batch = 150;
        $voteBatch = $pending->take($batch);
        $voteLeft = $pending->count() - $voteBatch->count();
        $ticketBatch = $pendingTickets->take(max(0, $batch - $voteBatch->count()));
        $ticketLeft = $pendingTickets->count() - $ticketBatch->count();

        // Cek status semua transaksi batch secara paralel (HTTP pool per 50)
        $service = new AutoGoPay();
        $txnIds = $voteBatch->pluck('autogopay_transaction_id', 'autogopay_transaction_id')
            ->merge($ticketBatch->pluck('autogopay_transaction_id', 'autogopay_transaction_id'))
            ->all();

        $statuses = [];
        foreach (array_chunk($txnIds, 50, true) as $chunk) {
            $statuses += $service->checkStatusMany($chunk);
        }

        $synced = 0;
        $errors = 0;

        // Terapkan status vote transactions (atomic claimPaid: PENDING/EXPIRED → PAID)
        foreach ($voteBatch as $tx) {
            $status = $statuses[$tx->autogopay_transaction_id] ?? null;

            if ($status === null) {
                $errors++;
                continue;
            }

            if ($status === 'settlement') {
                if ($tx->claimPaid()) {
                    $synced++;
                }
            } elseif ($tx->status === 'PENDING' && in_array($status, ['expire', 'cancel'])) {
                $claimed = VoteTransaction::where('id', $tx->id)
                    ->where('status', 'PENDING')
                    ->update(['status' => AutoGoPay::mapStatus($status)]);

                if ($claimed) {
                    $synced++;
                }
            }
        }

        // Terapkan status ticket transactions (atomic claimPaid: PENDING/EXPIRED → PAID)
        foreach ($ticketBatch as $ticket) {
            $status = $statuses[$ticket->autogopay_transaction_id] ?? null;

            if ($status === null) {
                $errors++;
                continue;
            }

            if ($status === 'settlement') {
                if ($ticket->claimPaid()) {
                    $synced++;
                }
            } elseif ($ticket->status === 'PENDING' && in_array($status, ['expire', 'cancel'])) {
                $claimed = Ticket::where('id', $ticket->id)
                    ->where('status', 'PENDING')
                    ->update(['status' => AutoGoPay::mapStatus($status)]);

                if ($claimed) {
                    $synced++;
                }
            }
        }

        $remaining = $voteLeft + $ticketLeft;
        $message = "Sinkron selesai: {$synced} transaksi diperbarui";
        if ($errors > 0) {
            $message .= ", {$errors} gagal";
        }
        if ($remaining > 0) {
            $message .= ". Masih ada {$remaining} transaksi PENDING/EXPIRED — klik Sinkron lagi untuk lanjut";
        }
        $message .= '.';

        session()->flash('success', $message);
    }

    public function markAsPaid($id)
    {
        $eventner = auth()->user()->eventner;
        abort_unless($eventner, 403, 'Anda belum memiliki data Event terdaftar.');

        // Scope ke eventner milik user (cegah akses lintas tenant)
        $transaction = VoteTransaction::where('eventner_id', $eventner->id)->findOrFail($id);

        if ($transaction->status !== 'PENDING') {
            session()->flash('error', 'Transaksi ini tidak dapat dikonfirmasi (status: ' . $transaction->status . '). Hanya transaksi PENDING yang bisa dikonfirmasi manual.');
            return;
        }

        $transaction->update([
            'status' => 'PAID',
            'paid_at' => now(),
        ]);

        session()->flash('success', 'Transaksi voting berhasil dikonfirmasi sebagai PAID. Vote telah dihitung.');
    }

    public function verifyPaid(): void
    {
        $eventner = auth()->user()->eventner;
        abort_unless($eventner, 403);

        $paidRows = VoteTransaction::where('eventner_id', $eventner->id)
            ->where('status', 'PAID')
            ->when($this->dateFrom !== '', fn($q) => $q->whereDate('created_at', '>=', $this->dateFrom))
            ->when($this->dateTo !== '', fn($q) => $q->whereDate('created_at', '<=', $this->dateTo))
            ->orderByDesc('id')
            ->get();

        if ($paidRows->isEmpty()) {
            $this->paidAuditSummary = ['checked' => 0, 'matched' => 0, 'anomalies' => 0];
            $this->paidAuditAnomalies = [];
            return;
        }

        $txnIds = $paidRows->pluck('autogopay_transaction_id')
            ->filter()
            ->unique()
            ->values()
            ->all();

        $service = new AutoGoPay();
        $statuses = [];
        foreach (array_chunk($txnIds, 50) as $chunk) {
            $statuses += $service->checkStatusMany($chunk);
        }

        $matched = 0;
        $anomalies = [];

        foreach ($paidRows as $tx) {
            if (!$tx->autogopay_transaction_id) {
                $anomalies[] = [
                    'id' => $tx->id,
                    'voter' => $tx->voter_name ?: ($tx->voter_email ?: 'Anonim'),
                    'amount' => (int) $tx->amount,
                    'txn_id' => '-',
                    'gateway_status' => 'Tanpa ID AutoGoPay (Manual)',
                ];
                continue;
            }

            $gwStatus = $statuses[$tx->autogopay_transaction_id] ?? null;
            if ($gwStatus === 'settlement') {
                $matched++;
            } else {
                $anomalies[] = [
                    'id' => $tx->id,
                    'voter' => $tx->voter_name ?: ($tx->voter_email ?: 'Anonim'),
                    'amount' => (int) $tx->amount,
                    'txn_id' => $tx->autogopay_transaction_id,
                    'gateway_status' => $gwStatus ?? 'Gagal cek / Tidak ditemukan',
                ];
            }
        }

        $this->paidAuditSummary = [
            'checked' => $paidRows->count(),
            'matched' => $matched,
            'anomalies' => count($anomalies),
        ];
        $this->paidAuditAnomalies = $anomalies;
    }

    public function revertPaidToExpired(int $id): void
    {
        $eventner = auth()->user()->eventner;
        abort_unless($eventner, 403);

        $tx = VoteTransaction::where('eventner_id', $eventner->id)
            ->where('status', 'PAID')
            ->findOrFail($id);

        $tx->update(['status' => 'EXPIRED', 'paid_at' => null]);

        $this->paidAuditAnomalies = array_values(array_filter(
            $this->paidAuditAnomalies,
            fn($row) => (int) $row['id'] !== $id
        ));

        if ($this->paidAuditSummary) {
            $this->paidAuditSummary['anomalies'] = count($this->paidAuditAnomalies);
        }

        session()->flash('success', "Transaksi #{$id} dikembalikan ke status EXPIRED.");
    }

    public function closePaidAudit(): void
    {
        $this->paidAuditSummary = null;
        $this->paidAuditAnomalies = [];
    }

    public function render()
    {
        $eventner = auth()->user()->eventner;
        abort_unless($eventner, 403, 'Anda belum memiliki data Event terdaftar.');

        $eventnerId = $eventner->id;

        // Ambil daftar kontingen/sekolah untuk dropdown filter
        $registrations = Registration::where('eventner_id', $eventnerId)
            ->orderBy('nama_sekolah')
            ->with('competitionCategory:id,name,parent_id')
            ->get(['id', 'nama_sekolah', 'label_pasukan', 'npsn', 'competition_category_id']);

        // Query transaksi vote
        $query = VoteTransaction::query()
            ->where('eventner_id', $eventnerId)
            ->with(['registration:id,nama_sekolah,label_pasukan,npsn,competition_category_id', 'registration.competitionCategory:id,name']);

        // Filter search (nama pemilih, email pemilih, id transaksi)
        if ($this->search !== '') {
            $needle = '%' . $this->search . '%';
            $query->where(function ($w) use ($needle) {
                $w->where('voter_name', 'like', $needle)
                    ->orWhere('voter_email', 'like', $needle)
                    ->orWhere('autogopay_transaction_id', 'like', $needle);
            });
        }

        // Filter status
        if ($this->filterStatus !== '') {
            $query->where('status', $this->filterStatus);
        }

        // Filter kontingen/sekolah
        if ($this->filterRegistration !== '') {
            $query->where('registration_id', $this->filterRegistration);
        }

        // Filter rentang tanggal (berdasarkan created_at)
        if ($this->dateFrom !== '') {
            $query->whereDate('created_at', '>=', $this->dateFrom);
        }
        if ($this->dateTo !== '') {
            $query->whereDate('created_at', '<=', $this->dateTo);
        }

        // Paginate data transaksi
        $transactions = $query->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(20);

        // Hitung Summary untuk eventner ini (mengikuti filter tanggal jika diisi)
        $summaryScope = fn($q) => $q->where('eventner_id', $eventnerId)
            ->when($this->dateFrom !== '', fn($sq) => $sq->whereDate('created_at', '>=', $this->dateFrom))
            ->when($this->dateTo !== '', fn($sq) => $sq->whereDate('created_at', '<=', $this->dateTo));

        // 1. Total Transaksi PAID, Total Vote, Total Pendapatan
        $summaryPaid = $summaryScope(VoteTransaction::query())
            ->where('status', 'PAID')
            ->selectRaw('COUNT(*) as trx_count, COALESCE(SUM(votes_earned), 0) as total_votes, COALESCE(SUM(amount), 0) as total_amount')
            ->first();

        // 2. Total Transaksi (seluruh status)
        $totalTransactionsCount = $summaryScope(VoteTransaction::query())->count();

        // 3. Breakdown jumlah transaksi per status (PENDING, PAID, EXPIRED, FAILED)
        $statusCounts = $summaryScope(VoteTransaction::query())
            ->select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        return view('livewire.eventner.vote-transaction.index', [
            'transactions' => $transactions,
            'registrations' => $registrations,
            'summaryPaid' => $summaryPaid,
            'totalTransactionsCount' => $totalTransactionsCount,
            'statusCounts' => $statusCounts,
        ])->title('Transaksi Voting - ' . app_name());
    }
}
