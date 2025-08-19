<?php

namespace App\Http\Controllers;

use App\Models\Meeting;
use App\Models\Participant;
use App\Models\User;
use App\Services\MeetingMinuteGenerationService;
use App\Traits\UserHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class MeetingController extends Controller
{
    use UserHelper;

    protected $generationService;

    public function __construct(MeetingMinuteGenerationService $generationService)
    {
        $this->generationService = $generationService;
        $this->middleware(['auth']);
        $this->middleware(['password.changed']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $meetings = Meeting::with(['creator', 'participants'])
            ->orderBy('start_time', 'desc')
            ->paginate(10);

        return view('meetings.index', compact('meetings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('meetings.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_time' => 'required|date',
            'end_time' => 'nullable|date|after:start_time',
            'location' => 'nullable|string|max:255',
            'meeting_type' => 'required|in:presential,online,hybrid',
            'platform' => 'nullable|string|max:255',
            'meeting_link' => 'nullable|url',
            'meeting_id' => 'nullable|string|max:255',
            'president_name' => 'required|string|max:255',
            'secretary_name' => 'nullable|string|max:255',
            'expected_participants' => 'nullable|integer|min:0',
            'agenda' => 'nullable|string',
            'objectives' => 'nullable|string',
            'audio_file' => 'nullable|file|mimes:mp3,wav,m4a|max:10240', // 10MB max
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $meeting = Meeting::create([
            'title' => $request->title,
            'description' => $request->description,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'location' => $request->location,
            'meeting_type' => $request->meeting_type,
            'platform' => $request->platform,
            'meeting_link' => $request->meeting_link,
            'meeting_id' => $request->meeting_id,
            'president_name' => $request->president_name,
            'secretary_name' => $request->secretary_name,
            'expected_participants' => $request->expected_participants ?? 0,
            'agenda' => $request->agenda,
            'objectives' => $request->objectives,
            'status' => 'scheduled',
            'created_by' => $this->getCurrentUserId(),
        ]);

        // Upload do arquivo de áudio se fornecido
        if ($request->hasFile('audio_file')) {
            $audioPath = $request->file('audio_file')->store('meetings/audio', 'public');
            $meeting->update(['audio_file_path' => $audioPath]);
        }

        // Adicionar participantes se fornecidos
        if ($request->has('participants')) {
            foreach ($request->participants as $participantData) {
                if (!empty($participantData['name'])) {
                    Participant::create([
                        'meeting_id' => $meeting->id,
                        'name' => $participantData['name'],
                        'email' => $participantData['email'] ?? null,
                        'phone' => $participantData['phone'] ?? null,
                        'role' => $participantData['role'] ?? null,
                        'organization' => $participantData['organization'] ?? null,
                        'participation_type' => $participantData['participation_type'] ?? 'attendee',
                        'status' => 'invited',
                    ]);
                }
            }
        }

        return redirect()->route('meetings.show', $meeting)
            ->with('success', 'Reunião criada com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Meeting $meeting)
    {
        $meeting->load(['creator', 'participants', 'meetingMinute']);
        
        return view('meetings.show', compact('meeting'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Meeting $meeting)
    {
        $meeting->load('participants');
        
        return view('meetings.edit', compact('meeting'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Meeting $meeting)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_time' => 'required|date',
            'end_time' => 'nullable|date|after:start_time',
            'location' => 'nullable|string|max:255',
            'meeting_type' => 'required|in:presential,online,hybrid',
            'platform' => 'nullable|string|max:255',
            'meeting_link' => 'nullable|url',
            'meeting_id' => 'nullable|string|max:255',
            'president_name' => 'required|string|max:255',
            'secretary_name' => 'nullable|string|max:255',
            'expected_participants' => 'nullable|integer|min:0',
            'agenda' => 'nullable|string',
            'objectives' => 'nullable|string',
            'status' => 'required|in:scheduled,in_progress,completed,cancelled',
            'audio_file' => 'nullable|file|mimes:mp3,wav,m4a|max:10240',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $meeting->update([
            'title' => $request->title,
            'description' => $request->description,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'location' => $request->location,
            'meeting_type' => $request->meeting_type,
            'platform' => $request->platform,
            'meeting_link' => $request->meeting_link,
            'meeting_id' => $request->meeting_id,
            'president_name' => $request->president_name,
            'secretary_name' => $request->secretary_name,
            'expected_participants' => $request->expected_participants ?? 0,
            'agenda' => $request->agenda,
            'objectives' => $request->objectives,
            'status' => $request->status,
        ]);

        // Upload do arquivo de áudio se fornecido
        if ($request->hasFile('audio_file')) {
            // Remove arquivo anterior se existir
            if ($meeting->audio_file_path) {
                Storage::disk('public')->delete($meeting->audio_file_path);
            }
            
            $audioPath = $request->file('audio_file')->store('meetings/audio', 'public');
            $meeting->update(['audio_file_path' => $audioPath]);
        }

        return redirect()->route('meetings.show', $meeting)
            ->with('success', 'Reunião atualizada com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Meeting $meeting)
    {
        // Remove arquivos de áudio se existirem
        if ($meeting->audio_file_path) {
            Storage::disk('public')->delete($meeting->audio_file_path);
        }

        $meeting->delete();

        return redirect()->route('meetings.index')
            ->with('success', 'Reunião excluída com sucesso!');
    }

    /**
     * Gera ata automaticamente para a reunião
     */
    public function generateMinutes(Meeting $meeting)
    {
        try {
            $user = $this->getCurrentUser();

            if ($meeting->hasAudio()) {
                $audioPath = Storage::disk('public')->path($meeting->audio_file_path);
                $meetingMinute = $this->generationService->generateFromAudio($meeting, $audioPath, $user);
            } else {
                $meetingMinute = $this->generationService->generateFromMeeting($meeting, $user);
            }

            return redirect()->route('meeting-minutes.show', $meetingMinute)
                ->with('success', 'Ata gerada automaticamente com sucesso!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erro ao gerar ata: ' . $e->getMessage());
        }
    }

    /**
     * Inicia a reunião
     */
    public function start(Meeting $meeting)
    {
        $meeting->update([
            'status' => 'in_progress',
            'start_time' => now(),
        ]);

        return redirect()->back()
            ->with('success', 'Reunião iniciada!');
    }

    /**
     * Finaliza a reunião
     */
    public function end(Meeting $meeting)
    {
        $meeting->update([
            'status' => 'completed',
            'end_time' => now(),
        ]);

        return redirect()->back()
            ->with('success', 'Reunião finalizada!');
    }
}
