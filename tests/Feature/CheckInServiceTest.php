<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\CheckIn;
use App\Models\Event;
use App\Models\Registration;
use App\Models\Ticket;
use App\Models\User;
use App\Services\CheckInService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use RuntimeException;
use Tests\TestCase;

class CheckInServiceTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Membuat data pendaftaran untuk pengujian check-in.
     */
    private function createRegistration(string $status = 'paid'): Registration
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
            'registration_code' => 'TEST-' . Str::random(10),
            'status' => $status,
            'total_price' => 25000,
            'registered_at' => now(),
        ]);
    }

    /**
     * Peserta dengan pembayaran paid berhasil check-in.
     */
    public function test_paid_participant_can_check_in(): void
    {
        $registration = $this->createRegistration('paid');

        $service = new CheckInService();

        $checkIn = $service->process(
            $registration->registration_code
        );

        $this->assertDatabaseHas('check_ins', [
            'id' => $checkIn->id,
            'registration_id' => $registration->id,
            'status' => 'present',
        ]);

        $this->assertStringStartsWith(
            'CHK-',
            $checkIn->check_in_code
        );

        $this->assertNotNull($checkIn->checked_in_at);
    }

    /**
     * Peserta yang belum membayar tidak boleh check-in.
     */
    public function test_unpaid_participant_cannot_check_in(): void
    {
        $registration = $this->createRegistration('pending');

        $service = new CheckInService();

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage(
            'Tiket belum dibayar atau belum dikonfirmasi admin.'
        );

        $service->process($registration->registration_code);
    }

    /**
     * Peserta tidak boleh melakukan check-in dua kali.
     */
    public function test_participant_cannot_check_in_twice(): void
    {
        $registration = $this->createRegistration('paid');

        CheckIn::create([
            'registration_id' => $registration->id,
            'check_in_code' => 'CHK-' . Str::random(10),
            'checked_in_at' => now(),
            'status' => 'present',
        ]);

        $service = new CheckInService();

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage(
            'Tiket ini sudah pernah digunakan untuk check-in.'
        );

        $service->process($registration->registration_code);
    }
}
