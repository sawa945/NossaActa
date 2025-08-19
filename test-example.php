<?php

/**
 * Exemplo de uso do Sistema de Atas de Reuniões
 * 
 * Este arquivo demonstra como usar as principais funcionalidades do sistema
 */

require_once 'vendor/autoload.php';

use App\Models\Meeting;
use App\Models\MeetingMinute;
use App\Models\Participant;
use App\Services\MeetingMinuteGenerationService;

// Exemplo 1: Criar uma reunião
echo "=== Exemplo 1: Criando uma reunião ===\n";

$meeting = Meeting::create([
    'title' => 'Reunião de Planejamento Q1 2024',
    'description' => 'Reunião para discutir o planejamento do primeiro trimestre',
    'start_time' => '2024-01-15 14:00:00',
    'end_time' => '2024-01-15 16:00:00',
    'location' => 'Sala de Reuniões A',
    'meeting_type' => 'presential',
    'president_name' => 'João Silva',
    'secretary_name' => 'Maria Santos',
    'expected_participants' => 8,
    'agenda' => '1. Revisão do Q4 2023\n2. Objetivos Q1 2024\n3. Alocação de recursos\n4. Cronograma de projetos',
    'objectives' => 'Definir estratégias e metas para o primeiro trimestre',
    'status' => 'completed',
    'created_by' => 1,
]);

echo "Reunião criada: {$meeting->title}\n";

// Exemplo 2: Adicionar participantes
echo "\n=== Exemplo 2: Adicionando participantes ===\n";

$participants = [
    ['name' => 'Ana Costa', 'email' => 'ana@empresa.com', 'role' => 'Gerente de Projetos'],
    ['name' => 'Carlos Lima', 'email' => 'carlos@empresa.com', 'role' => 'Desenvolvedor Senior'],
    ['name' => 'Fernanda Oliveira', 'email' => 'fernanda@empresa.com', 'role' => 'Analista de Negócios'],
];

foreach ($participants as $participantData) {
    Participant::create([
        'meeting_id' => $meeting->id,
        'name' => $participantData['name'],
        'email' => $participantData['email'],
        'role' => $participantData['role'],
        'participation_type' => 'attendee',
        'status' => 'attended',
    ]);
    
    echo "Participante adicionado: {$participantData['name']}\n";
}

// Exemplo 3: Gerar ata automaticamente
echo "\n=== Exemplo 3: Gerando ata automaticamente ===\n";

try {
    $generationService = new MeetingMinuteGenerationService();
    $user = new \App\Models\User(); // Simular usuário
    $user->id = 1;
    
    $meetingMinute = $generationService->generateFromMeeting($meeting, $user);
    
    echo "Ata gerada com sucesso!\n";
    echo "Número da ata: {$meetingMinute->meeting_number}\n";
    echo "Status: {$meetingMinute->status}\n";
    
} catch (Exception $e) {
    echo "Erro ao gerar ata: " . $e->getMessage() . "\n";
}

// Exemplo 4: Listar reuniões
echo "\n=== Exemplo 4: Listando reuniões ===\n";

$meetings = Meeting::with('participants')->get();

foreach ($meetings as $meeting) {
    echo "Reunião: {$meeting->title}\n";
    echo "  Data: {$meeting->formatted_start_time}\n";
    echo "  Participantes: {$meeting->participants->count()}\n";
    echo "  Status: {$meeting->status}\n";
    echo "  ---\n";
}

// Exemplo 5: Estatísticas
echo "\n=== Exemplo 5: Estatísticas ===\n";

$totalMeetings = Meeting::count();
$completedMeetings = Meeting::where('status', 'completed')->count();
$totalMinutes = MeetingMinute::count();
$approvedMinutes = MeetingMinute::where('status', 'approved')->count();

echo "Total de reuniões: {$totalMeetings}\n";
echo "Reuniões concluídas: {$completedMeetings}\n";
echo "Total de atas: {$totalMinutes}\n";
echo "Atas aprovadas: {$approvedMinutes}\n";

echo "\n=== Fim dos exemplos ===\n";
