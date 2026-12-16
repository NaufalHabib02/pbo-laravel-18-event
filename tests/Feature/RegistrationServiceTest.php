<?php

namespace Tests\Feature;

use App\Exceptions\RegistrationException;
use App\Models\Category;
use App\Models\Event;
use App\Models\Registration;
use App\Models\Ticket;
use App\Models\User;
use App\Services\RegistrationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationServiceTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Membuat data pendaftaran untuk kebutuhan pengujian.
     */
    private function createPendingRegistration(): Registration
    {
        $user = User::factory()->create();

        $category = Category::create([
            'name' => 'Testing Category',
            'description' => 'Kategori pengujian.',
        ]);

        $event = Event::create([
            'category_id' => $category->id,
            'title' => 'Testing Event',
            'description' => 'Event khusus pengujian.',
            'location' => 'Kampus UMPRI',
            'start_date' => now()->addDays(10),
            'end_date' => now()->addDays(10)->addHours(3),
            'status' => 'upcoming',
        ]);

        $ticket = Ticket::create([
            'event_id' => $event->id,
            'name' => 'Regular',
            'description' => 'Tiket pengujian.',
            'price' => 25000,
            'quota' => 10,
            'sold' => 1,
        ]);

        return Registration::create([
            'user_id' => $user->id,
            'event_id' => $event->id,
            'ticket_id' => $ticket->id,
            'registration_code' => 'TEST-' . uniqid(),
            'status' => 'pending',
            'total_price' => 25000,
            'registered_at' => now(),
        ]);
    }

    /**
     * Peserta berhasil mendaftar event.
     */
    public function test_participant_can_register_for_available_event(): void
    {
        $user = User::factory()->create();

        $category = Category::create([
            'name' => 'Testing Category',
            'description' => 'Kategori untuk pengujian.',
        ]);

        $event = Event::create([
            'category_id' => $category->id,
            'title' => 'Testing Event',
            'description' => 'Event khusus pengujian.',
            'location' => 'Kampus UMPRI',
            'start_date' => now()->addDays(10),
            'end_date' => now()->addDays(10)->addHours(3),
            'status' => 'upcoming',
        ]);

        $ticket = Ticket::create([
            'event_id' => $event->id,
            'name' => 'Regular',
            'description' => 'Tiket pengujian.',
            'price' => 25000,
            'quota' => 10,
            'sold' => 0,
        ]);

        $service = new RegistrationService();

        $registration = $service->register($user->id, $ticket->id);

        $this->assertDatabaseHas('registrations', [
            'id' => $registration->id,
            'user_id' => $user->id,
            'event_id' => $event->id,
            'ticket_id' => $ticket->id,
            'status' => 'pending',
            'total_price' => 25000,
        ]);

        $this->assertEquals(1, $ticket->fresh()->sold);
    }

    /**
     * Pendaftaran ditolak ketika kuota tiket habis.
     */
    public function test_registration_is_rejected_when_ticket_quota_is_full(): void
    {
        $user = User::factory()->create();

        $category = Category::create([
            'name' => 'Testing Category',
            'description' => 'Kategori pengujian.',
        ]);

        $event = Event::create([
            'category_id' => $category->id,
            'title' => 'Testing Event',
            'description' => 'Event pengujian.',
            'location' => 'Kampus UMPRI',
            'start_date' => now()->addDays(10),
            'end_date' => now()->addDays(10)->addHours(3),
            'status' => 'upcoming',
        ]);

        $ticket = Ticket::create([
            'event_id' => $event->id,
            'name' => 'Regular',
            'description' => 'Tiket pengujian.',
            'price' => 25000,
            'quota' => 1,
            'sold' => 1,
        ]);

        $service = new RegistrationService();

        $this->expectException(RegistrationException::class);
        $this->expectExceptionMessage('Maaf, kuota tiket sudah habis.');

        $service->register($user->id, $ticket->id);
    }

    /**
     * Pendaftaran ditolak ketika event tidak tersedia.
     */
    public function test_registration_is_rejected_when_event_is_not_available(): void
    {
        $user = User::factory()->create();

        $category = Category::create([
            'name' => 'Testing Category',
            'description' => 'Kategori pengujian.',
        ]);

        $event = Event::create([
            'category_id' => $category->id,
            'title' => 'Closed Event',
            'description' => 'Event tidak tersedia.',
            'location' => 'Kampus UMPRI',
            'start_date' => now()->addDays(10),
            'end_date' => now()->addDays(10)->addHours(3),
            'status' => 'completed',
        ]);

        $ticket = Ticket::create([
            'event_id' => $event->id,
            'name' => 'Regular',
            'description' => 'Tiket pengujian.',
            'price' => 25000,
            'quota' => 10,
            'sold' => 0,
        ]);

        $service = new RegistrationService();

        $this->expectException(RegistrationException::class);
        $this->expectExceptionMessage(
            'Event ini tidak tersedia untuk pendaftaran.'
        );

        $service->register($user->id, $ticket->id);
    }

    /**
     * Pembayaran berhasil dikonfirmasi oleh admin.
     */
    public function test_pending_registration_can_be_marked_as_paid(): void
    {
        $registration = $this->createPendingRegistration();
        $admin = User::factory()->create();

        $service = new RegistrationService();

        $result = $service->markAsPaid(
            $registration->id,
            'qris',
            'TEST-QRIS-001',
            $admin->id
        );

        $this->assertDatabaseHas('registrations', [
            'id' => $registration->id,
            'status' => 'paid',
            'payment_method' => 'qris',
            'payment_reference' => 'TEST-QRIS-001',
            'verified_by' => $admin->id,
        ]);

        $this->assertNotNull($result->paid_at);
    }

    /**
     * Metode pembayaran yang tidak valid harus ditolak.
     */
    public function test_invalid_payment_method_is_rejected(): void
    {
        $registration = $this->createPendingRegistration();

        $service = new RegistrationService();

        $this->expectException(RegistrationException::class);
        $this->expectExceptionMessage('Metode pembayaran tidak valid.');

        $service->markAsPaid(
            $registration->id,
            'transfer_aneh'
        );
    }

    /**
     * Admin berhasil menolak pendaftaran yang masih pending.
     */
    public function test_pending_registration_can_be_rejected(): void
    {
        $registration = $this->createPendingRegistration();

        $service = new RegistrationService();

        $result = $service->markAsRejected($registration->id);

        $this->assertDatabaseHas('registrations', [
            'id' => $registration->id,
            'status' => 'rejected',
        ]);

        $this->assertEquals('rejected', $result->status);
    }

    /**
     * Pendaftaran yang sudah paid tidak boleh ditolak.
     */
    public function test_paid_registration_cannot_be_rejected(): void
    {
        $registration = $this->createPendingRegistration();

        $service = new RegistrationService();

        $service->markAsPaid(
            $registration->id,
            'qris'
        );

        $this->expectException(RegistrationException::class);
        $this->expectExceptionMessage(
            'Hanya pendaftaran dengan status pending yang dapat ditolak.'
        );

        $service->markAsRejected($registration->id);
    }
}
