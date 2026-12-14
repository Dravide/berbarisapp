<?php

namespace Tests\Feature;

use App\Livewire\Eventner\FinanceDashboard;
use App\Models\CompetitionCategory;
use App\Models\Eventner;
use App\Models\Registration;
use App\Models\RegistrationPayment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class FinancePaymentCorrectionTest extends TestCase
{
    use RefreshDatabase;

    private function buatEventner(): array
    {
        $user = User::factory()->create(['role' => 'Eventner']);
        $eventner = Eventner::factory()->create([
            'user_id' => $user->id,
            'status' => 'approved',
        ]);
        $category = CompetitionCategory::factory()->create([
            'eventner_id' => $eventner->id,
            'parent_id' => CompetitionCategory::factory()->create([
                'eventner_id' => $eventner->id,
                'parent_id' => null,
            ])->id,
        ]);

        return [$user, $eventner, $category];
    }

    public function test_eventner_dapat_memperbaiki_nominal_pembayaran_yang_salah_input(): void
    {
        [$user, $eventner, $category] = $this->buatEventner();

        $reg = Registration::factory()->for($eventner, 'eventner')->create([
            'competition_category_id' => $category->id,
            'total_fee' => 600000,
            'amount_paid' => 600,
            'payment_status' => 'dp_paid',
        ]);

        $payment = RegistrationPayment::create([
            'registration_id' => $reg->id,
            'kind' => RegistrationPayment::KIND_PELUNASAN,
            'amount' => 600,
            'status' => RegistrationPayment::STATUS_VERIFIED,
            'verified_at' => now(),
            'verified_by' => $user->id,
        ]);

        Livewire::actingAs($user)
            ->test(FinanceDashboard::class)
            ->call('openDetailModal')
            ->call('openKoreksiNominal', $reg->id)
            ->assertSet('editingRegId', $reg->id)
            ->assertSet('koreksiNominal.' . $payment->id, 600.0)
            ->set('koreksiNominal.' . $payment->id, 600000)
            ->call('simpanKoreksiNominal', $payment->id)
            ->assertHasNoErrors()
            ->assertSet('feeRevenue', 600000.0)
            ->assertSet('piutang', 0.0);

        $this->assertEquals(600000.0, (float) $payment->fresh()->amount);
        $this->assertEquals(600000.0, (float) $reg->fresh()->amount_paid);
        $this->assertSame('paid', $reg->fresh()->payment_status);
    }

    public function test_eventner_dapat_memperbaiki_nominal_pendaftaran_tanpa_riwayat_transaksi(): void
    {
        [$user, $eventner, $category] = $this->buatEventner();

        $reg = Registration::factory()->for($eventner, 'eventner')->create([
            'competition_category_id' => $category->id,
            'total_fee' => 600000,
            'amount_paid' => 0,
            'payment_status' => 'unpaid',
        ]);

        Livewire::actingAs($user)
            ->test(FinanceDashboard::class)
            ->call('openKoreksiNominal', $reg->id)
            ->set('koreksiManualNominal', 600000)
            ->call('simpanKoreksiManual')
            ->assertHasNoErrors()
            ->assertSet('feeRevenue', 600000.0);

        $this->assertEquals(600000.0, (float) $reg->fresh()->amount_paid);
        $this->assertSame('paid', $reg->fresh()->payment_status);
        $this->assertDatabaseHas('registration_payments', [
            'registration_id' => $reg->id,
            'amount' => 600000,
            'status' => RegistrationPayment::STATUS_VERIFIED,
        ]);
    }

    public function test_eventner_tidak_dapat_memperbaiki_pembayaran_eventner_lain(): void
    {
        [$user] = $this->buatEventner();
        [$otherUser, $otherEventner, $otherCategory] = $this->buatEventner();

        $otherReg = Registration::factory()->for($otherEventner, 'eventner')->create([
            'competition_category_id' => $otherCategory->id,
            'total_fee' => 600000,
            'amount_paid' => 600,
            'payment_status' => 'dp_paid',
        ]);

        $otherPayment = RegistrationPayment::create([
            'registration_id' => $otherReg->id,
            'kind' => RegistrationPayment::KIND_PELUNASAN,
            'amount' => 600,
            'status' => RegistrationPayment::STATUS_VERIFIED,
            'verified_at' => now(),
            'verified_by' => $otherUser->id,
        ]);

        Livewire::actingAs($user)
            ->test(FinanceDashboard::class)
            ->call('openKoreksiNominal', $otherReg->id)
            ->assertSet('editingRegId', null)
            ->set('koreksiNominal.' . $otherPayment->id, 600000)
            ->call('simpanKoreksiNominal', $otherPayment->id);

        $this->assertEquals(600.0, (float) $otherPayment->fresh()->amount);
        $this->assertEquals(600.0, (float) $otherReg->fresh()->amount_paid);
    }

    public function test_nominal_negatif_ditolak_validasi(): void
    {
        [$user, $eventner, $category] = $this->buatEventner();

        $reg = Registration::factory()->for($eventner, 'eventner')->create([
            'competition_category_id' => $category->id,
            'total_fee' => 600000,
            'amount_paid' => 600,
            'payment_status' => 'dp_paid',
        ]);

        $payment = RegistrationPayment::create([
            'registration_id' => $reg->id,
            'kind' => RegistrationPayment::KIND_PELUNASAN,
            'amount' => 600,
            'status' => RegistrationPayment::STATUS_VERIFIED,
            'verified_at' => now(),
            'verified_by' => $user->id,
        ]);

        Livewire::actingAs($user)
            ->test(FinanceDashboard::class)
            ->call('openKoreksiNominal', $reg->id)
            ->set('koreksiNominal.' . $payment->id, -500)
            ->call('simpanKoreksiNominal', $payment->id)
            ->assertHasErrors(['koreksiNominal.' . $payment->id]);

        $this->assertEquals(600.0, (float) $payment->fresh()->amount);
    }
}
