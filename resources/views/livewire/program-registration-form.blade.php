<div class="min-w-0 max-w-full rounded-3xl border border-slate-200 bg-white p-6 shadow-[0_18px_50px_rgba(15,23,42,.08)] sm:p-9">
    @if($submitted)
        <div class="py-6" role="status" tabindex="-1" x-init="$el.focus()">
            <span class="grid h-14 w-14 place-items-center rounded-full bg-emerald-100 text-2xl font-bold text-emerald-700" aria-hidden="true">✓</span>
            <h3 class="mt-6 text-[25px] font-extrabold tracking-[-.03em] text-slate-950">Your application has been received successfully.</h3>
            <p class="mt-4 max-w-2xl text-[14px] leading-7 text-slate-600">Thank you for your interest in The Spark Teacher Academy – Cohort 1. The School House Consult will review your registration and contact you using the details supplied.</p>
        </div>
    @elseif(! $program->acceptsRegistrations())
        <div class="rounded-2xl border border-amber-200 bg-amber-50 p-6" role="status">
            <span class="grid h-11 w-11 place-items-center rounded-xl bg-amber-100 text-amber-800"><i class="fa-solid fa-lock" aria-hidden="true"></i></span>
            <h3 class="mt-5 text-[22px] font-extrabold text-slate-950">Registration is currently closed.</h3>
            <p class="mt-3 text-[13px] leading-6 text-slate-600">Please check back for an update or contact The School House Consult for programme information.</p>
        </div>
    @else
        <form wire:submit="submit" novalidate>
            <div class="mb-7 border-b border-slate-200 pb-5">
                <p class="text-[12px] font-extrabold uppercase tracking-widest text-orange">Cohort 1 application</p>
                <h3 class="mt-2 text-[24px] font-extrabold tracking-[-.03em] text-slate-950">Tell us about your professional practice</h3>
                <p class="mt-2 text-[12px] leading-6 text-slate-500">Fields marked with an asterisk are required. Submitting this form is an application, not confirmation of payment or admission.</p>
            </div>

            <section class="mb-7 rounded-2xl border border-emerald-200 bg-emerald-50 p-5" aria-labelledby="academy-payment-heading">
                <div class="flex items-start gap-3">
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-emerald-100 text-emerald-800" aria-hidden="true"><i class="fa-solid fa-building-columns"></i></span>
                    <div class="min-w-0 flex-1">
                        <p class="text-[12px] font-extrabold uppercase tracking-widest text-emerald-800">Bank transfer details</p>
                        <h4 id="academy-payment-heading" class="mt-1 text-[18px] font-extrabold text-slate-950">Pay the programme fee</h4>
                    </div>
                </div>
                <dl class="mt-5 grid gap-3 text-[12px] sm:grid-cols-3">
                    <div class="rounded-xl bg-white p-4"><dt class="font-bold text-slate-500">Account name</dt><dd class="mt-1 font-extrabold text-slate-950">{{ config('site.academy_bank.account_name') }}</dd></div>
                    <div class="rounded-xl bg-white p-4"><dt class="font-bold text-slate-500">Account number</dt><dd><button class="group mt-1 flex min-h-11 w-full items-center justify-between gap-3 rounded-lg text-left text-slate-950 outline-none transition hover:text-emerald-800 focus-visible:ring-2 focus-visible:ring-emerald-600 focus-visible:ring-offset-2" type="button" data-copy-value="{{ config('site.academy_bank.account_number') }}" aria-label="Copy account number {{ config('site.academy_bank.account_number') }}"><span class="select-all font-mono text-[17px] font-extrabold tracking-wider">{{ config('site.academy_bank.account_number') }}</span><span class="inline-flex shrink-0 items-center gap-1.5 rounded-full bg-emerald-100 px-2.5 py-1.5 font-sans text-[12px] font-bold tracking-normal text-emerald-800" data-copy-label aria-live="polite"><i class="fa-regular fa-copy" aria-hidden="true"></i><span>Copy</span></span></button></dd></div>
                    <div class="rounded-xl bg-white p-4"><dt class="font-bold text-slate-500">Bank</dt><dd class="mt-2 flex items-center gap-3 font-extrabold text-slate-950"><img class="h-9 w-9 shrink-0 rounded-lg border border-slate-200 bg-white object-contain p-1" src="{{ config('site.academy_bank.logo_url') }}" alt="" width="36" height="36" loading="lazy" decoding="async" referrerpolicy="no-referrer"><span>{{ config('site.academy_bank.bank_name') }}</span></dd></div>
                </dl>
                <p class="mt-4 text-[12px] leading-5 text-slate-600">Programme fee: <strong class="text-slate-900">₦{{ number_format($program->investment_amount) }}</strong>. Payment declarations are reviewed and verified by The School House Consult.</p>
            </section>

            @if($errors->any())
                <div class="mb-6 border-l-4 border-red-600 bg-red-50 p-4 text-[13px] text-red-800" role="alert" tabindex="-1" x-init="$el.focus()">
                    Please review the highlighted fields below.
                    @error('submission')<p class="mt-1 font-bold">{{ $message }}</p>@enderror
                </div>
            @endif

            <div class="grid grid-cols-2 gap-x-5 gap-y-6 max-[640px]:grid-cols-1">
                <x-form-field name="full_name" id="academy-name" label="Full name" required autocomplete="name" maxlength="120" />
                <x-form-field name="email" id="academy-email" label="Email address" type="email" required autocomplete="email" maxlength="190" />
                <x-form-field name="phone" id="academy-phone" label="Phone number" type="tel" required autocomplete="tel" maxlength="30" />
                <x-form-field name="whatsapp_number" id="academy-whatsapp" label="WhatsApp number" type="tel" required autocomplete="tel" maxlength="30" />
                <x-form-field name="professional_role" id="academy-role" label="Current professional role" required maxlength="120" />
                <x-form-field name="institution" id="academy-institution" label="School or institution" required autocomplete="organization" maxlength="160" />
                <x-form-field name="state" id="academy-state" label="State of residence" required maxlength="100" />
                <x-form-field name="teaching_experience" id="academy-experience" label="Years of teaching experience" type="select" required>
                    <option value="">Select your experience</option>
                    @foreach(['Less than 1 year', '1–2 years', '3–5 years', '6–10 years', 'More than 10 years'] as $option)<option>{{ $option }}</option>@endforeach
                </x-form-field>
                <x-form-field name="motivation" id="academy-motivation" label="Reason for joining the programme" type="textarea" required wide maxlength="3000" />
                <x-form-field name="additional_information" id="academy-additional" label="Additional information" type="textarea" wide maxlength="2000" />
            </div>

            <div class="absolute h-px w-px overflow-hidden [clip-path:inset(50%)]" aria-hidden="true">
                <label for="academy-website">Leave this field empty</label>
                <input id="academy-website" type="text" wire:model="website" tabindex="-1" autocomplete="off">
            </div>

            <label class="mt-6 flex cursor-pointer items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-[12px] leading-6 text-slate-700" for="academy-payment-made">
                <input id="academy-payment-made" class="mt-1 rounded border-slate-300 text-teal focus:ring-teal" type="checkbox" wire:model="payment_made">
                <span><strong class="text-slate-950">I have made payment</strong><br>I have transferred the programme fee to the Providus Bank account shown above. The payment is subject to verification.</span>
            </label>
            @error('payment_made')<p class="mt-2 text-[12px] text-red-700">{{ $message }}</p>@enderror

            <label class="mt-6 flex cursor-pointer items-start gap-3 rounded-2xl border border-slate-200 bg-slate-50 p-4 text-[12px] leading-6 text-slate-700" for="academy-consent">
                <input id="academy-consent" class="mt-1 rounded border-slate-300 text-teal focus:ring-teal" type="checkbox" wire:model="consent" required>
                <span>I consent to The School House Consult using the information supplied to process and respond to this programme application. <span class="text-orange" aria-hidden="true">*</span></span>
            </label>
            @error('consent')<p class="mt-2 text-[12px] text-red-700">{{ $message }}</p>@enderror

            <button class="mt-6 inline-flex min-h-[52px] w-full items-center justify-center rounded-xl bg-orange px-6 py-3 text-[12px] font-extrabold text-slate-950 transition hover:bg-[#b88c54] disabled:opacity-60 sm:w-auto" type="submit" wire:loading.attr="disabled" wire:target="submit">
                <span wire:loading.remove wire:target="submit">Submit application <span aria-hidden="true">→</span></span>
                <span wire:loading wire:target="submit" role="status">Submitting your application…</span>
            </button>
        </form>
    @endif
</div>
