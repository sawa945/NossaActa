<?php

namespace App\Http\Controllers;

use App\Models\Meeting;
use App\Models\MeetingMinute;
use App\Models\User;
use App\Traits\UserHelper;
use Barryvdh\DomPDF\PDF;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class MeetingMinuteController extends Controller
{
    use UserHelper;

    protected $pdf;

    public function __construct(PDF $pdf)
    {
        $this->pdf = $pdf;
        $this->middleware(['auth']);
        $this->middleware(['password.changed'])->except(['viewPdf']);
        $this->middleware(['approver'])->only(['approve']);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $meetingMinutes = MeetingMinute::with(['meeting', 'creator'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('meeting-minutes.index', compact('meetingMinutes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $meetings = Meeting::where('status', 'completed')
            ->whereDoesntHave('meetingMinute')
            ->get();

        return view('meeting-minutes.create', compact('meetings'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'meeting_id' => 'required|exists:meetings,id',
            'meeting_number' => 'required|string|max:255|unique:meeting_minutes',
            'meeting_date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i|after:start_time',
            'president_name' => 'required|string|max:255',
            'secretary_name' => 'nullable|string|max:255',
            'attendees_list' => 'nullable|string',
            'absentees_list' => 'nullable|string',
            'agenda_items' => 'nullable|string',
            'discussions' => 'nullable|string',
            'decisions' => 'nullable|string',
            'action_items' => 'nullable|string',
            'next_meeting' => 'nullable|string',
            'additional_notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $meeting = Meeting::findOrFail($request->meeting_id);

        $meetingMinute = MeetingMinute::create([
            'meeting_id' => $request->meeting_id,
            'meeting_number' => $request->meeting_number,
            'meeting_date' => $request->meeting_date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'president_name' => $request->president_name,
            'secretary_name' => $request->secretary_name,
            'attendees_list' => $request->attendees_list,
            'absentees_list' => $request->absentees_list,
            'agenda_items' => $request->agenda_items,
            'discussions' => $request->discussions,
            'decisions' => $request->decisions,
            'action_items' => $request->action_items,
            'next_meeting' => $request->next_meeting,
            'additional_notes' => $request->additional_notes,
            'generation_method' => 'manual',
            'status' => 'draft',
            'created_by' => $this->getCurrentUserId(),
        ]);

        return redirect()->route('meeting-minutes.show', $meetingMinute)
            ->with('success', 'Ata criada com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(MeetingMinute $meetingMinute)
    {
        $meetingMinute->load(['meeting', 'creator', 'approver']);
        
        return view('meeting-minutes.show', compact('meetingMinute'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MeetingMinute $meetingMinute)
    {
        $meetingMinute->load('meeting');
        
        return view('meeting-minutes.edit', compact('meetingMinute'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, MeetingMinute $meetingMinute)
    {
        $validator = Validator::make($request->all(), [
            'meeting_number' => 'required|string|max:255|unique:meeting_minutes,meeting_number,' . $meetingMinute->id,
            'meeting_date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i|after:start_time',
            'president_name' => 'required|string|max:255',
            'secretary_name' => 'nullable|string|max:255',
            'attendees_list' => 'nullable|string',
            'absentees_list' => 'nullable|string',
            'agenda_items' => 'nullable|string',
            'discussions' => 'nullable|string',
            'decisions' => 'nullable|string',
            'action_items' => 'nullable|string',
            'next_meeting' => 'nullable|string',
            'additional_notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $meetingMinute->update([
            'meeting_number' => $request->meeting_number,
            'meeting_date' => $request->meeting_date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'president_name' => $request->president_name,
            'secretary_name' => $request->secretary_name,
            'attendees_list' => $request->attendees_list,
            'absentees_list' => $request->absentees_list,
            'agenda_items' => $request->agenda_items,
            'discussions' => $request->discussions,
            'decisions' => $request->decisions,
            'action_items' => $request->action_items,
            'next_meeting' => $request->next_meeting,
            'additional_notes' => $request->additional_notes,
            'manual_content' => $request->discussions . "\n\n" . $request->decisions . "\n\n" . $request->action_items,
        ]);

        return redirect()->route('meeting-minutes.show', $meetingMinute)
            ->with('success', 'Ata atualizada com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MeetingMinute $meetingMinute)
    {
        // Remove arquivo PDF se existir
        if ($meetingMinute->pdf_file_path) {
            Storage::disk('public')->delete($meetingMinute->pdf_file_path);
        }

        $meetingMinute->delete();

        return redirect()->route('meeting-minutes.index')
            ->with('success', 'Ata excluída com sucesso!');
    }

    /**
     * Aprova a ata
     */
    public function approve(MeetingMinute $meetingMinute)
    {
        $meetingMinute->approve($this->getCurrentUser());

        return redirect()->back()
            ->with('success', 'Ata aprovada com sucesso!');
    }

    /**
     * Finaliza a ata
     */
    public function finalize(MeetingMinute $meetingMinute)
    {
        $meetingMinute->finalize();

        return redirect()->back()
            ->with('success', 'Ata finalizada com sucesso!');
    }

    /**
     * Gera PDF da ata
     */
    public function generatePdf(MeetingMinute $meetingMinute)
    {
        $meetingMinute->load(['meeting', 'creator', 'approver']);

        $this->pdf->loadView('meeting-minutes.pdf', compact('meetingMinute'));
        
        // Salva o PDF no storage
        $pdfPath = 'meeting-minutes/' . $meetingMinute->meeting_number . '.pdf';
        Storage::disk('public')->put($pdfPath, $this->pdf->output());
        
        $meetingMinute->update(['pdf_file_path' => $pdfPath]);

        return $this->pdf->download($meetingMinute->meeting_number . '.pdf');
    }

    /**
     * Visualiza PDF da ata
     */
    public function viewPdf(MeetingMinute $meetingMinute)
    {
        if (!$meetingMinute->hasPdf()) {
            return redirect()->back()
                ->with('error', 'PDF não encontrado. Gere o PDF primeiro.');
        }

        $pdfPath = Storage::disk('public')->path($meetingMinute->pdf_file_path);
        
        return response()->file($pdfPath);
    }
}
