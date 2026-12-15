<?php

namespace App\Http\Controllers;

use App\Models\ProgramRegistration;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response as ResponseFacade;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminProgramRegistrationController extends Controller
{
    public function update(Request $request, ProgramRegistration $programRegistration): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(ProgramRegistration::STATUSES)],
            'admin_notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $programRegistration->status = $validated['status'];
        $programRegistration->admin_notes = $validated['admin_notes'] ?? null;
        $programRegistration->save();

        return back()->with('status', $programRegistration->registration_reference.' updated.');
    }

    public function export(Request $request): StreamedResponse
    {
        $registrations = $this->filteredQuery($request)->get();
        $filename = 'programme-registrations-'.now()->format('Y-m-d-His').'.csv';

        return ResponseFacade::streamDownload(function () use ($registrations): void {
            $output = fopen('php://output', 'wb');
            if ($output === false) {
                return;
            }

            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, ['Reference', 'Programme', 'Cohort', 'Applicant', 'Email', 'Phone', 'WhatsApp', 'Role', 'Institution', 'State', 'Experience', 'Motivation', 'Additional information', 'Payment declared', 'Status', 'Submitted']);

            foreach ($registrations as $registration) {
                fputcsv($output, array_map($this->escapeSpreadsheetCell(...), [
                    $registration->registration_reference,
                    $registration->program->title,
                    $registration->program->cohort,
                    $registration->full_name,
                    $registration->email,
                    $registration->phone,
                    $registration->whatsapp_number,
                    $registration->professional_role,
                    $registration->institution,
                    $registration->state,
                    $registration->teaching_experience,
                    $registration->motivation,
                    $registration->additional_information,
                    $registration->payment_declared_at?->toIso8601String(),
                    $registration->status,
                    $registration->created_at->toIso8601String(),
                ]));
            }

            fclose($output);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function filteredQuery(Request $request): Builder
    {
        $search = trim($request->string('search')->toString());
        $status = $request->string('status')->toString();
        $programId = $request->integer('program_id');
        $direction = $request->string('sort')->toString() === 'oldest' ? 'asc' : 'desc';

        return ProgramRegistration::query()
            ->with('program')
            ->when($search !== '', fn (Builder $query) => $query->where(function (Builder $query) use ($search): void {
                $query->where('full_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('institution', 'like', "%{$search}%");
            }))
            ->when(in_array($status, ProgramRegistration::STATUSES, true), fn (Builder $query) => $query->where('status', $status))
            ->when($programId > 0, fn (Builder $query) => $query->where('program_id', $programId))
            ->orderBy('created_at', $direction);
    }

    private function escapeSpreadsheetCell(mixed $value): string
    {
        $value = (string) ($value ?? '');

        return preg_match('/^[=+\-@]/', $value) === 1 ? "'{$value}" : $value;
    }
}
