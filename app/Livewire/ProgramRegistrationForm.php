<?php

namespace App\Livewire;

use App\Mail\ProgramRegistrationSubmitted;
use App\Models\Program;
use App\Models\ProgramRegistration;
use Illuminate\Contracts\View\View;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Throwable;

class ProgramRegistrationForm extends Component
{
    #[Locked]
    public int $programId;

    public string $full_name = '';

    public string $email = '';

    public string $phone = '';

    public string $whatsapp_number = '';

    public string $professional_role = '';

    public string $institution = '';

    public string $state = '';

    public string $teaching_experience = '';

    public string $motivation = '';

    public string $additional_information = '';

    public bool $consent = false;

    public bool $payment_made = false;

    public string $website = '';

    #[Locked]
    public bool $submitted = false;

    public function mount(int $programId): void
    {
        $this->programId = $programId;
    }

    public function submit(): void
    {
        if ($this->submitted) {
            return;
        }

        if ($this->website !== '') {
            $this->addError('submission', 'We could not process this application. Please contact us directly.');

            return;
        }

        $program = Program::published()->find($this->programId);
        if ($program === null || ! $program->acceptsRegistrations()) {
            $this->addError('submission', 'Registration is not currently open for this programme.');

            return;
        }

        foreach (['full_name', 'email', 'phone', 'whatsapp_number', 'professional_role', 'institution', 'state', 'motivation', 'additional_information'] as $field) {
            $this->$field = trim($this->$field);
        }
        $this->email = Str::lower($this->email);

        $validated = $this->validate([
            'full_name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^\+?[0-9 ()-]{7,30}$/'],
            'whatsapp_number' => ['required', 'string', 'max:30', 'regex:/^\+?[0-9 ()-]{7,30}$/'],
            'professional_role' => ['required', 'string', 'min:2', 'max:120'],
            'institution' => ['required', 'string', 'min:2', 'max:160'],
            'state' => ['required', 'string', 'min:2', 'max:100'],
            'teaching_experience' => ['required', Rule::in(['Less than 1 year', '1–2 years', '3–5 years', '6–10 years', 'More than 10 years'])],
            'motivation' => ['required', 'string', 'min:20', 'max:3000'],
            'additional_information' => ['nullable', 'string', 'max:2000'],
            'payment_made' => ['boolean'],
            'consent' => ['accepted'],
        ]);

        if (ProgramRegistration::query()->where('program_id', $program->getKey())->where('email', $this->email)->exists()) {
            $this->addError('email', 'An application for this cohort has already been received using this email address.');

            return;
        }

        $rateLimitKey = 'program-registration:'.$program->getKey().':'.hash('sha256', (string) request()->ip());
        if (RateLimiter::tooManyAttempts($rateLimitKey, 5)) {
            $this->addError('submission', 'Too many application attempts. Please try again in '.RateLimiter::availableIn($rateLimitKey).' seconds.');

            return;
        }
        RateLimiter::hit($rateLimitKey, 600);

        unset($validated['consent']);
        unset($validated['payment_made']);
        $validated['program_id'] = $program->getKey();
        $validated['registration_reference'] = 'STA1-'.Str::upper((string) Str::ulid());
        $validated['consent_at'] = now();
        $validated['payment_declared_at'] = $this->payment_made ? now() : null;
        $validated['status'] = 'new';

        try {
            $registration = DB::transaction(fn (): ProgramRegistration => ProgramRegistration::query()->create($validated));
        } catch (QueryException $exception) {
            if (ProgramRegistration::query()->where('program_id', $program->getKey())->where('email', $this->email)->exists()) {
                $this->addError('email', 'An application for this cohort has already been received using this email address.');

                return;
            }

            report($exception);
            $this->addError('submission', 'Your application could not be saved. Please try again or contact The School House Consult directly.');

            return;
        } catch (Throwable $exception) {
            report($exception);
            $this->addError('submission', 'Your application could not be saved. Please try again or contact The School House Consult directly.');

            return;
        }

        try {
            $registration->loadMissing('program');
            Mail::to((string) config('mail.program_registration_recipient'))->send(new ProgramRegistrationSubmitted($registration));
        } catch (Throwable $exception) {
            report($exception);
        }

        $this->reset([
            'full_name', 'email', 'phone', 'whatsapp_number', 'professional_role', 'institution',
            'state', 'teaching_experience', 'motivation', 'additional_information', 'payment_made', 'consent',
        ]);
        $this->submitted = true;
    }

    public function render(): View
    {
        return view('livewire.program-registration-form', [
            'program' => Program::query()->findOrFail($this->programId),
        ]);
    }
}
