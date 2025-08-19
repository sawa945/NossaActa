<?php

namespace App\Services;

use App\Models\Meeting;
use App\Models\MeetingMinute;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use OpenAI\Laravel\Facades\OpenAI;

class MeetingMinuteGenerationService
{
    /**
     * Gera uma ata automaticamente baseada em informações da reunião
     */
    public function generateFromMeeting(Meeting $meeting, User $user): MeetingMinute
    {
        $meetingNumber = $this->generateMeetingNumber();
        
        $content = $this->generateContentFromMeeting($meeting);
        
        return MeetingMinute::create([
            'meeting_id' => $meeting->id,
            'meeting_number' => $meetingNumber,
            'meeting_date' => $meeting->start_time->toDateString(),
            'start_time' => $meeting->start_time,
            'end_time' => $meeting->end_time,
            'president_name' => $meeting->president_name,
            'secretary_name' => $meeting->secretary_name,
            'attendees_list' => $this->formatAttendeesList($meeting),
            'absentees_list' => $this->formatAbsenteesList($meeting),
            'agenda_items' => $meeting->agenda,
            'discussions' => $content['discussions'] ?? null,
            'decisions' => $content['decisions'] ?? null,
            'action_items' => $content['action_items'] ?? null,
            'next_meeting' => $content['next_meeting'] ?? null,
            'additional_notes' => $content['additional_notes'] ?? null,
            'generation_method' => 'ai_transcript',
            'ai_generated_content' => json_encode($content),
            'status' => 'draft',
            'created_by' => $user->id,
        ]);
    }

    /**
     * Gera uma ata a partir de um arquivo de áudio
     */
    public function generateFromAudio(Meeting $meeting, string $audioFilePath, User $user): MeetingMinute
    {
        $transcript = $this->transcribeAudio($audioFilePath);
        $content = $this->generateContentFromTranscript($transcript, $meeting);
        
        $meetingNumber = $this->generateMeetingNumber();
        
        return MeetingMinute::create([
            'meeting_id' => $meeting->id,
            'meeting_number' => $meetingNumber,
            'meeting_date' => $meeting->start_time->toDateString(),
            'start_time' => $meeting->start_time,
            'end_time' => $meeting->end_time,
            'president_name' => $meeting->president_name,
            'secretary_name' => $meeting->secretary_name,
            'attendees_list' => $this->formatAttendeesList($meeting),
            'absentees_list' => $this->formatAbsenteesList($meeting),
            'agenda_items' => $meeting->agenda,
            'discussions' => $content['discussions'] ?? null,
            'decisions' => $content['decisions'] ?? null,
            'action_items' => $content['action_items'] ?? null,
            'next_meeting' => $content['next_meeting'] ?? null,
            'additional_notes' => $content['additional_notes'] ?? null,
            'generation_method' => 'ai_audio',
            'ai_generated_content' => json_encode($content),
            'manual_content' => $transcript,
            'status' => 'draft',
            'created_by' => $user->id,
        ]);
    }

    /**
     * Transcreve um arquivo de áudio usando OpenAI Whisper
     */
    private function transcribeAudio(string $audioFilePath): string
    {
        try {
            // Verifica se a API key da OpenAI está configurada
            if (empty(config('openai.api_key')) || config('openai.api_key') === 'your_openai_api_key_here') {
                return "Transcrição de áudio não disponível sem configuração da API OpenAI.";
            }
            
            $response = OpenAI::audio()->transcriptions()->create([
                'file' => fopen($audioFilePath, 'r'),
                'model' => 'whisper-1',
                'response_format' => 'text',
            ]);

            return $response->text;
        } catch (\Exception $e) {
            return "Erro ao transcrever áudio: " . $e->getMessage();
        }
    }

    /**
     * Gera conteúdo estruturado a partir da transcrição
     */
    private function generateContentFromTranscript(string $transcript, Meeting $meeting): array
    {
        try {
            // Verifica se a API key da OpenAI está configurada
            if (empty(config('openai.api_key')) || config('openai.api_key') === 'your_openai_api_key_here') {
                // Gera conteúdo básico sem usar OpenAI
                return $this->generateBasicContentFromTranscript($transcript, $meeting);
            }
            
            $prompt = $this->buildPromptForTranscript($transcript, $meeting);
            
            $response = OpenAI::chat()->create([
                'model' => 'gpt-4',
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'Você é um assistente especializado em criar atas de reuniões. Analise a transcrição fornecida e extraia as informações relevantes para criar uma ata estruturada.'
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt
                    ]
                ],
                'temperature' => 0.3,
            ]);

            $content = $response->choices[0]->message->content;
            return $this->parseStructuredContent($content);
        } catch (\Exception $e) {
            // Em caso de erro, gera conteúdo básico
            return $this->generateBasicContentFromTranscript($transcript, $meeting);
        }
    }

    /**
     * Gera conteúdo baseado nas informações da reunião
     */
    private function generateContentFromMeeting(Meeting $meeting): array
    {
        try {
            // Verifica se a API key da OpenAI está configurada
            if (empty(config('openai.api_key')) || config('openai.api_key') === 'your_openai_api_key_here') {
                // Gera conteúdo básico sem usar OpenAI
                return $this->generateBasicContentFromMeeting($meeting);
            }
            
            $prompt = $this->buildPromptForMeeting($meeting);
            
            $response = OpenAI::chat()->create([
                'model' => 'gpt-4',
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'Você é um assistente especializado em criar atas de reuniões. Com base nas informações fornecidas, gere uma ata estruturada.'
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt
                    ]
                ],
                'temperature' => 0.3,
            ]);

            $content = $response->choices[0]->message->content;
            return $this->parseStructuredContent($content);
        } catch (\Exception $e) {
            // Em caso de erro, gera conteúdo básico
            return $this->generateBasicContentFromMeeting($meeting);
        }
    }

    /**
     * Gera conteúdo básico a partir de transcrição sem usar OpenAI
     */
    private function generateBasicContentFromTranscript(string $transcript, Meeting $meeting): array
    {
        return [
            'discussions' => "Discussão baseada na transcrição da reunião: {$meeting->title}",
            'decisions' => "Decisões extraídas da transcrição serão documentadas aqui.",
            'action_items' => "Itens de ação identificados na transcrição.",
            'next_meeting' => "Próxima reunião será agendada conforme necessário.",
            'additional_notes' => "Notas adicionais baseadas na transcrição."
        ];
    }

    /**
     * Constrói o prompt para transcrição
     */
    private function buildPromptForTranscript(string $transcript, Meeting $meeting): string
    {
        return "Analise a seguinte transcrição de uma reunião e extraia as informações para criar uma ata estruturada:

Título da Reunião: {$meeting->title}
Presidente: {$meeting->president_name}
Agenda: {$meeting->agenda}
Objetivos: {$meeting->objectives}

Transcrição:
{$transcript}

Por favor, extraia e organize as seguintes informações:
1. Discussões principais realizadas
2. Decisões tomadas
3. Itens de ação com responsáveis
4. Próxima reunião (se mencionada)
5. Notas adicionais importantes

Formate a resposta em JSON com as seguintes chaves: discussions, decisions, action_items, next_meeting, additional_notes";
    }

    /**
     * Gera conteúdo básico sem usar OpenAI
     */
    private function generateBasicContentFromMeeting(Meeting $meeting): array
    {
        return [
            'discussions' => "Discussão sobre {$meeting->title}. " . ($meeting->description ?: "Reunião realizada conforme agenda."),
            'decisions' => "Decisões tomadas durante a reunião serão documentadas aqui.",
            'action_items' => "Itens de ação a serem implementados.",
            'next_meeting' => "Data da próxima reunião será definida conforme necessário.",
            'additional_notes' => "Notas adicionais sobre a reunião."
        ];
    }

    /**
     * Constrói o prompt para informações da reunião
     */
    private function buildPromptForMeeting(Meeting $meeting): string
    {
        return "Com base nas seguintes informações da reunião, gere uma ata estruturada:

Título: {$meeting->title}
Descrição: {$meeting->description}
Presidente: {$meeting->president_name}
Agenda: {$meeting->agenda}
Objetivos: {$meeting->objectives}
Tipo de Reunião: {$meeting->meeting_type}
Plataforma: {$meeting->platform}
Participantes Esperados: {$meeting->expected_participants}

Por favor, gere:
1. Discussões típicas baseadas na agenda
2. Possíveis decisões baseadas nos objetivos
3. Itens de ação sugeridos
4. Sugestão para próxima reunião
5. Notas adicionais relevantes

Formate a resposta em JSON com as seguintes chaves: discussions, decisions, action_items, next_meeting, additional_notes";
    }

    /**
     * Parse do conteúdo estruturado
     */
    private function parseStructuredContent(string $content): array
    {
        try {
            // Tenta extrair JSON da resposta
            if (preg_match('/\{.*\}/s', $content, $matches)) {
                return json_decode($matches[0], true) ?: [];
            }
            
            // Se não conseguir extrair JSON, retorna conteúdo como discussões
            return [
                'discussions' => $content,
                'decisions' => null,
                'action_items' => null,
                'next_meeting' => null,
                'additional_notes' => null,
            ];
        } catch (\Exception $e) {
            return [
                'discussions' => $content,
                'decisions' => null,
                'action_items' => null,
                'next_meeting' => null,
                'additional_notes' => null,
            ];
        }
    }

    /**
     * Gera número único para a ata
     */
    private function generateMeetingNumber(): string
    {
        $year = date('Y');
        $count = MeetingMinute::whereYear('created_at', $year)->count() + 1;
        return "ATA-{$year}-" . str_pad($count, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Formata lista de participantes presentes
     */
    private function formatAttendeesList(Meeting $meeting): string
    {
        $attendees = $meeting->participants()->attended()->get();
        return $attendees->pluck('name')->implode(', ');
    }

    /**
     * Formata lista de participantes ausentes
     */
    private function formatAbsenteesList(Meeting $meeting): string
    {
        $absentees = $meeting->participants()->absent()->get();
        return $absentees->pluck('name')->implode(', ');
    }
}
