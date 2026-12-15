<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>New programme application</title>
</head>
<body style="margin: 0; background: #f1f5f9; color: #0f172a; font-family: Arial, sans-serif;">
    <div style="margin: 0 auto; max-width: 680px; padding: 32px 16px;">
        <div style="border-radius: 16px; background: #ffffff; padding: 32px; box-shadow: 0 8px 30px rgba(15, 23, 42, 0.08);">
            <p style="margin: 0 0 8px; color: #c2410c; font-size: 12px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase;">New programme application</p>
            <h1 style="margin: 0 0 8px; font-size: 26px;">{{ $registration->program->title }}</h1>
            <p style="margin: 0 0 24px; color: #64748b;">Reference: {{ $registration->registration_reference }}</p>

            <table role="presentation" style="width: 100%; border-collapse: collapse; font-size: 14px;">
                @foreach([
                    'Full name' => $registration->full_name,
                    'Email' => $registration->email,
                    'Phone' => $registration->phone,
                    'WhatsApp number' => $registration->whatsapp_number,
                    'Professional role' => $registration->professional_role,
                    'Institution' => $registration->institution,
                    'State' => $registration->state,
                    'Teaching experience' => $registration->teaching_experience,
                    'Payment declaration' => $registration->payment_declared_at ? 'Applicant marked payment as made — verification required' : 'Not marked as paid',
                    'Submitted' => $registration->created_at?->format('j M Y, g:i a'),
                ] as $label => $value)
                    <tr>
                        <th style="width: 34%; border-top: 1px solid #e2e8f0; padding: 12px 8px 12px 0; text-align: left; vertical-align: top;">{{ $label }}</th>
                        <td style="border-top: 1px solid #e2e8f0; padding: 12px 0; vertical-align: top;">{{ $value }}</td>
                    </tr>
                @endforeach
            </table>

            <h2 style="margin: 28px 0 8px; font-size: 17px;">Motivation</h2>
            <p style="margin: 0; white-space: pre-line; line-height: 1.6;">{{ $registration->motivation }}</p>

            @if($registration->additional_information)
                <h2 style="margin: 28px 0 8px; font-size: 17px;">Additional information</h2>
                <p style="margin: 0; white-space: pre-line; line-height: 1.6;">{{ $registration->additional_information }}</p>
            @endif

            <p style="margin: 30px 0 0;">
                <a href="{{ route('admin.section', ['section' => 'program-registrations']) }}" style="display: inline-block; border-radius: 10px; background: #0f766e; padding: 12px 18px; color: #ffffff; font-size: 14px; font-weight: 700; text-decoration: none;">Open applications dashboard</a>
            </p>
            <p style="margin: 18px 0 0; color: #64748b; font-size: 12px;">Replying to this email will reply directly to {{ $registration->full_name }}.</p>
        </div>
    </div>
</body>
</html>
