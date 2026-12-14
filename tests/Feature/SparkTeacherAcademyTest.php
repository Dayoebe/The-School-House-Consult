<?php

namespace Tests\Feature;

use App\Livewire\ProgramRegistrationForm;
use App\Mail\ProgramRegistrationSubmitted;
use App\Models\Program;
use App\Models\ProgramRegistration;
use App\Models\User;
use Database\Seeders\SparkTeacherAcademySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use Tests\TestCase;

class SparkTeacherAcademyTest extends TestCase
{
    use RefreshDatabase;

    public function test_published_academy_page_displays_verified_information_and_registration_form(): void
    {
        $program = Program::factory()->sparkTeacherAcademy()->create([
            'featured_image' => 'images/adedamola-ogidan.jpeg',
            'seo_title' => 'The Spark Teacher Academy | Teacher Development Programme',
            'seo_description' => 'A focused description for the academy.',
        ]);

        $this->get($program->publicUrl())
            ->assertOk()->assertSee('The Spark Teacher Academy')->assertSee('Cohort 1')
            ->assertSee('Saturday, 9 January')->assertSee('Saturday, 27 March')->assertSee('₦50,000')
            ->assertSee('Certificate of completion')->assertSee("The Spark Teacher's Manual")
            ->assertSee('Full name')->assertSee('A focused description for the academy.', false)
            ->assertDontSee('Saturday, 9 January 2027');
        $home = $this->get('/')->assertOk()->assertSee('teacher-academy', false)->assertSee('The Spark Teacher Academy')->assertSee('Teacher Academy');
        $this->assertGreaterThanOrEqual(4, substr_count($home->getContent(), $program->publicUrl()));
        $programs = $this->get(route('programs.index'))->assertOk()->assertSee('The Spark Teacher Academy');
        $this->assertGreaterThanOrEqual(3, substr_count($programs->getContent(), $program->publicUrl()));
        $this->get('/sitemap.xml')->assertOk()->assertSee('/spark-teacher-academy')->assertDontSee('/programs/spark-teacher-academy');
        $this->get('/programs/spark-teacher-academy')->assertStatus(301)->assertRedirect('/spark-teacher-academy');
    }

    public function test_valid_registration_is_normalised_and_saved_with_consent(): void
    {
        Mail::fake();
        $program = Program::factory()->sparkTeacherAcademy()->create();

        Livewire::test(ProgramRegistrationForm::class, ['programId' => $program->id])
            ->set('full_name', 'Ada Teacher')->set('email', ' ADA@EXAMPLE.COM ')
            ->set('phone', '+234 806 123 4567')->set('whatsapp_number', '08061234567')
            ->set('professional_role', 'Primary School Teacher')->set('institution', 'Example School')
            ->set('state', 'Ondo')->set('teaching_experience', '3–5 years')
            ->set('motivation', 'I want to strengthen my teaching practice and use better tools.')
            ->set('consent', true)->call('submit')->assertHasNoErrors()->assertSet('submitted', true)
            ->assertSee('Your application has been received successfully.');

        $registration = ProgramRegistration::query()->firstOrFail();
        $this->assertSame('ada@example.com', $registration->email);
        $this->assertSame('new', $registration->status);
        $this->assertNotNull($registration->consent_at);
        $this->assertTrue($registration->program->is($program));
        Mail::assertSent(ProgramRegistrationSubmitted::class, function (ProgramRegistrationSubmitted $mail) use ($registration): bool {
            return $mail->hasTo('theschoolhouseconsult@gmail.com')
                && $mail->registration->is($registration)
                && $mail->hasReplyTo('ada@example.com');
        });
    }

    public function test_registration_notification_contains_the_submitted_application_and_dashboard_link(): void
    {
        $registration = ProgramRegistration::factory()->for(
            Program::factory()->sparkTeacherAcademy(),
        )->create([
            'full_name' => 'Ada Teacher',
            'email' => 'ada@example.com',
            'phone' => '08061234567',
            'whatsapp_number' => '08069876543',
            'professional_role' => 'Primary School Teacher',
            'institution' => 'Bright School',
            'state' => 'Ondo',
            'teaching_experience' => '3–5 years',
            'motivation' => 'I want to strengthen my classroom practice.',
            'additional_information' => 'Please contact me in the afternoon.',
        ]);

        $mail = new ProgramRegistrationSubmitted($registration->load('program'));

        $mail->assertSeeInHtml('Ada Teacher');
        $mail->assertSeeInHtml('08061234567');
        $mail->assertSeeInHtml('08069876543');
        $mail->assertSeeInHtml('Bright School');
        $mail->assertSeeInHtml('I want to strengthen my classroom practice.');
        $mail->assertSeeInHtml(route('admin.section', ['section' => 'program-registrations']));
    }

    public function test_invalid_spam_and_duplicate_registrations_are_rejected(): void
    {
        $program = Program::factory()->sparkTeacherAcademy()->create();

        Livewire::test(ProgramRegistrationForm::class, ['programId' => $program->id])
            ->set('email', 'invalid')->call('submit')
            ->assertHasErrors(['full_name', 'email', 'phone', 'whatsapp_number', 'professional_role', 'institution', 'state', 'teaching_experience', 'motivation', 'consent']);
        Livewire::test(ProgramRegistrationForm::class, ['programId' => $program->id])
            ->set('website', 'spam.example')->call('submit')->assertHasErrors('submission');

        ProgramRegistration::factory()->create(['program_id' => $program->id, 'email' => 'teacher@example.com']);
        $this->validRegistrationForm($program)->set('email', ' TEACHER@EXAMPLE.COM ')->call('submit')->assertHasErrors('email');
        $this->assertDatabaseCount('program_registrations', 1);
    }

    public function test_closed_registration_rejects_writes_and_unpublished_programme_is_private(): void
    {
        $closed = Program::factory()->sparkTeacherAcademy()->create(['registrations_open' => false]);
        $this->validRegistrationForm($closed)->call('submit')->assertHasErrors('submission');
        $this->assertDatabaseCount('program_registrations', 0);

        $closed->update(['status' => 'draft']);
        $this->get('/spark-teacher-academy')->assertNotFound();
        $this->get('/')->assertDontSee('teacher-academy', false);
    }

    public function test_academy_seed_is_idempotent_and_requires_date_confirmation_before_publication(): void
    {
        $this->seed(SparkTeacherAcademySeeder::class);
        $this->seed(SparkTeacherAcademySeeder::class);
        $program = Program::query()->where('slug', 'spark-teacher-academy')->firstOrFail();

        $this->assertDatabaseCount('programs', 1);
        $this->assertSame('draft', $program->status);
        $this->assertFalse($program->dates_confirmed);

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->patch(route('admin.programs.update', ['programId' => $program->id]), $this->programPayload($program, ['status' => 'published']))
            ->assertSessionHasErrors('dates_confirmed');
        $this->actingAs($admin)->patch(route('admin.programs.update', ['programId' => $program->id]), $this->programPayload($program, [
            'status' => 'published', 'dates_confirmed' => '1', 'registrations_open' => '1',
        ]))->assertSessionHasNoErrors();

        $this->assertDatabaseHas('programs', ['id' => $program->id, 'status' => 'published', 'dates_confirmed' => true, 'registrations_open' => true]);
    }

    public function test_admin_registration_management_is_authorised_filterable_and_exportable(): void
    {
        $program = Program::factory()->sparkTeacherAcademy()->create();
        $matching = ProgramRegistration::factory()->create(['program_id' => $program->id, 'full_name' => 'Matching Applicant', 'institution' => 'Bright School', 'status' => 'new']);
        ProgramRegistration::factory()->create(['program_id' => $program->id, 'full_name' => 'Other Applicant', 'institution' => 'Other School', 'status' => 'declined']);

        $this->get(route('admin.section', ['section' => 'program-registrations']))->assertRedirect(route('login'));
        $member = User::factory()->create(['role' => 'member']);
        $this->actingAs($member)->get(route('admin.section', ['section' => 'program-registrations']))->assertForbidden();
        $this->actingAs($member)->patch(route('admin.program-registrations.update', $matching), ['status' => 'confirmed'])->assertForbidden();

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->get(route('admin.section', ['section' => 'program-registrations', 'search' => 'Bright', 'registration_status' => 'new']))
            ->assertOk()->assertSee('Matching Applicant')->assertDontSee('Other Applicant');
        $this->actingAs($admin)->patch(route('admin.program-registrations.update', $matching), [
            'status' => 'contacted', 'admin_notes' => 'Called applicant and awaiting response.',
        ])->assertRedirect();
        $this->assertDatabaseHas('program_registrations', ['id' => $matching->id, 'status' => 'contacted', 'admin_notes' => 'Called applicant and awaiting response.']);

        $export = $this->actingAs($admin)->get(route('admin.program-registrations.export', ['search' => 'Bright']));
        $export->assertOk()->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $content = $export->streamedContent();
        $this->assertStringContainsString('Matching Applicant', $content);
        $this->assertStringNotContainsString('Other Applicant', $content);
    }

    private function validRegistrationForm(Program $program): Testable
    {
        return Livewire::test(ProgramRegistrationForm::class, ['programId' => $program->id])
            ->set('full_name', 'Test Teacher')->set('email', 'teacher@example.com')
            ->set('phone', '08061234567')->set('whatsapp_number', '08061234567')
            ->set('professional_role', 'Teacher')->set('institution', 'Example School')->set('state', 'Ondo')
            ->set('teaching_experience', '3–5 years')
            ->set('motivation', 'I want to strengthen my teaching practice and use better tools.')->set('consent', true);
    }

    /** @param array<string, mixed> $overrides @return array<string, mixed> */
    private function programPayload(Program $program, array $overrides = []): array
    {
        return array_merge([
            'title' => $program->title, 'slug' => $program->slug, 'description' => $program->description,
            'target_audience' => $program->target_audience, 'duration' => $program->duration, 'cohort' => $program->cohort,
            'delivery_mode' => $program->delivery_mode, 'starts_on' => $program->starts_on->format('Y-m-d'),
            'ends_on' => $program->ends_on->format('Y-m-d'), 'session_schedule' => $program->session_schedule,
            'investment_amount' => $program->investment_amount, 'facilitator_name' => $program->facilitator_name,
            'facilitator_title' => $program->facilitator_title, 'seo_title' => $program->seo_title,
            'seo_description' => $program->seo_description, 'status' => $program->status,
        ], $overrides);
    }
}
