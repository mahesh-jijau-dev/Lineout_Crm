<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

use App\Models\SurveyDocument;
use App\Models\Ticket;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class SurveyDocumentController extends Controller
{
    public function __construct()
    {
        $this->middleware('employee');
    }

    public function store(Request $request, Ticket $ticket): RedirectResponse|JsonResponse
    {
        // CRITICAL FIX: Validate user can access this ticket
        $user = Auth::user();
        if ($user->role !== 'super_admin') {
            if ($user->isBranchAdmin() && $user->branch_id !== $ticket->lead->branch_id) {
                abort(403, 'Unauthorized: Cannot access ticket from another branch');
            } elseif ($user->isEmployee() && $ticket->assigned_employee_id !== $user->id) {
                abort(403, 'Unauthorized: This ticket is not assigned to you');
            }
        }

        $validated = $request->validate([
            'type' => 'required|in:photo,land_document,measurement_file,report_pdf,client_document,cad_drawing',
            // 'mimes' does not reliably detect AutoCAD files by content, so .dwg/.dxf
            // are allowed by extension here and get a larger size cap (CAD files run bigger).
            'file' => [
                'required',
                'file',
                function ($attribute, $value, $fail) {
                    $ext = strtolower($value->getClientOriginalExtension());
                    $isCad = in_array($ext, SurveyDocument::CAD_EXTENSIONS, true);
                    $isStandard = in_array($ext, [
                        'jpg',
                        'jpeg',
                        'png',
                        'pdf',
                        'doc',
                        'docx'
                    ], true);

                    if (!$isCad && !$isStandard) {
                        $fail('The file must be one of: jpg, jpeg, png, pdf, doc, docx, dwg, dxf.');
                    }

                    $maxBytes = 20 * 1024 * 1024; // 20 MB
                    if ($value->getSize() > $maxBytes) {
                        $fail('The file size must not exceed 20 MB.');
                    }
                },
            ],
            'description' => 'nullable',
        ]);

        $file = $request->file('file');
        $path = Storage::disk('uploads')->putFile('documents', $file);

        $document = SurveyDocument::create([
            'ticket_id' => $ticket->id,
            'uploaded_by' => Auth::id(),
            'branch_id' => $ticket->lead->branch_id,  // CRITICAL FIX: Set branch_id from ticket's lead
            'file_type' => $validated['type'],
            'type' => $validated['type'],
            'file_path' => $path,
            'file_name' => $file->getClientOriginalName(),
            'file_size' => $file->getSize(),
            'description' => $validated['description'] ?? null,
        ]);

        ActivityLogService::logCreated($document);

        return redirect()->route('tickets.show', $ticket)->with('success', 'Document uploaded successfully.');
    }

    public function download(SurveyDocument $document)
    {
        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::disk('uploads');
        return $disk->download($document->file_path, $document->file_name);
    }

    public function destroy(SurveyDocument $document): RedirectResponse
    {
        // CRITICAL FIX: Add authorization check
        $user = Auth::user();
        $ticket = $document->ticket;

        if (!$user->isSuperAdmin()) {
            if ($user->isBranchAdmin() && $user->branch_id !== $ticket->lead->branch_id) {
                abort(403, 'Unauthorized: Cannot delete document from another branch');
            } elseif ($user->isEmployee() && $ticket->assigned_employee_id !== $user->id) {
                abort(403, 'Unauthorized: Cannot delete document from unassigned ticket');
            }
        }

        if (Storage::disk('uploads')->exists($document->file_path)) {
            Storage::disk('uploads')->delete($document->file_path);
        }

        ActivityLogService::logDeleted($document);
        $document->delete();

        return redirect()->route('tickets.show', $ticket)->with('success', 'Document deleted successfully.');
    }

    public function finalize(SurveyDocument $document): RedirectResponse
    {
        $user = Auth::user();

        // Only Branch Admin and Super Admin can finalize documents
        if (!$user->isBranchAdmin() && !$user->isSuperAdmin()) {
            abort(403, 'Only admins can finalize documents.');
        }

        // Branch Admin can only finalize documents belonging to their own branch
        if ($user->isBranchAdmin() && $user->branch_id !== $document->ticket->lead->branch_id) {
            abort(403, 'Unauthorized: Cannot finalize document from another branch.');
        }

        $document->update([
            'is_finalized' => !$document->is_finalized, // Toggle finalize/unfinalize status
            'finalized_by' => $document->is_finalized ? null : $user->id,
            'finalized_at' => $document->is_finalized ? null : now(),
        ]);

        $message = $document->fresh()->is_finalized
            ? 'Document marked as final.'
            : 'Document unmarked as final.';

        return redirect()->back()->with('success', $message);
    }
}
