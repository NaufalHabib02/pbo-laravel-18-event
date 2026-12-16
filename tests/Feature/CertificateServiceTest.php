<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Certificate;
use App\Models\CheckIn;
use App\Models\Event;
use App\Models\Registration;
use App\Models\Ticket;
use App\Models\User;
use App\Services\CertificateService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use RuntimeException;
use Tests\TestCase;

class CertificateServiceTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Membuat data pendaftaran untuk pengujian sertifikat.
     */
    private function createRegistration(
        string $status = 'paid',
        bool $withCheckIn = true,
        bool $eventFinished = true
    ): Registration {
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
            'start_date' => now()->subDays(2),
            'end_date' => $eventFinished
                ? now()->subHours(2)
                : now()->addDays(2),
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

        $registration = Registration::create([
            'user_id' => $user->id,
            'event_id' => $event->id,
            'ticket_id' => $ticket->id,
            'registration_code' => 'TEST-' . Str::random(10),
            'status' => $status,
            'total_price' => 25000,
            'registered_at' => now(),
        ]);

        if ($withCheckIn) {
            CheckIn::create([
                'registration_id' => $registration->id,
                'check_in_code' => 'CHK-' . Str::random(10),
                'checked_in_at' => now(),
                'status' => 'present',
            ]);
        }

        return $registration;
    }

    /**
     * Sertifikat tidak tersedia sebelum event selesai.
     */
    public function test_certificate_cannot_be_issued_before_event_ends(): void
    {
        $registration = $this->createRegistration(
            'paid',
            true,
            false
        );

        $service = new CertificateService();

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage(
            'Sertifikat belum tersedia karena event belum selesai.'
        );

        $service->issueForRegistration($registration->id);
    }

    /**
     * Sertifikat tidak tersedia jika peserta belum check-in.
     */
    public function test_certificate_cannot_be_issued_without_check_in(): void
    {
        $registration = $this->createRegistration(
            'paid',
            false,
            true
        );

        $service = new CertificateService();

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage(
            'Sertifikat hanya diberikan kepada peserta yang sudah check-in.'
        );

        $service->issueForRegistration($registration->id);
    }

    /**
     * Sertifikat berhasil diterbitkan jika semua persyaratan terpenuhi.
     */
    public function test_certificate_can_be_issued_after_event_ends(): void
    {
        $registration = $this->createRegistration(
            'paid',
            true,
            true
        );

        $service = new CertificateService();

        $certificate = $service->issueForRegistration(
            $registration->id
        );

        $this->assertDatabaseHas('certificates', [
            'id' => $certificate->id,
            'registration_id' => $registration->id,
        ]);

        $this->assertStringStartsWith(
            'LEX-CERT-',
            $certificate->certificate_code
        );

        $this->assertNotNull($certificate->issued_at);
    }

    /**
     * Sertifikat yang sudah tersedia tidak dibuat dua kali.
     */
    public function test_existing_certificate_is_not_duplicated(): void
    {
        $registration = $this->createRegistration(
            'paid',
            true,
            true
        );

        $existingCertificate = Certificate::create([
            'registration_id' => $registration->id,
            'certificate_code' => 'LEX-CERT-EXISTING',
            'issued_at' => now(),
        ]);

        $service = new CertificateService();

        $result = $service->issueForRegistration(
            $registration->id
        );

        $this->assertEquals(
            $existingCertificate->id,
            $result->id
        );

        $this->assertDatabaseCount('certificates', 1);
    }
}
