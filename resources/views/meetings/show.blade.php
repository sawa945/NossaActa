@extends('layouts.app')

@section('title', $meeting->title . ' - Gerador de Actas')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">
                <i class="fas fa-users me-2"></i>{{ $meeting->title }}
            </h1>
            <div class="btn-group" role="group">
                <a href="{{ route('meetings.edit', $meeting) }}" class="btn btn-outline-secondary">
                    <i class="fas fa-edit me-2"></i>Editar
                </a>
                <a href="{{ route('meetings.index') }}" class="btn btn-outline-primary">
                    <i class="fas fa-arrow-left me-2"></i>Voltar
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Informações Principais -->
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-info-circle me-2"></i>Informações da Reunião
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <strong>Status:</strong>
                        @switch($meeting->status)
                            @case('scheduled')
                                <span class="badge bg-secondary">
                                    <i class="fas fa-clock me-1"></i>Agendada
                                </span>
                                @break
                            @case('in_progress')
                                <span class="badge bg-warning">
                                    <i class="fas fa-play me-1"></i>Em Andamento
                                </span>
                                @break
                            @case('completed')
                                <span class="badge bg-success">
                                    <i class="fas fa-check me-1"></i>Concluída
                                </span>
                                @break
                            @case('cancelled')
                                <span class="badge bg-danger">
                                    <i class="fas fa-times me-1"></i>Cancelada
                                </span>
                                @break
                        @endswitch
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <strong>Tipo:</strong>
                        @switch($meeting->meeting_type)
                            @case('presential')
                                <span class="badge bg-primary">
                                    <i class="fas fa-users me-1"></i>Presencial
                                </span>
                                @break
                            @case('online')
                                <span class="badge bg-info">
                                    <i class="fas fa-video me-1"></i>Online
                                </span>
                                @break
                            @case('hybrid')
                                <span class="badge bg-warning">
                                    <i class="fas fa-hybrid me-1"></i>Híbrida
                                </span>
                                @break
                        @endswitch
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <strong><i class="fas fa-calendar me-1"></i>Data de Início:</strong><br>
                        {{ $meeting->start_time->format('d/m/Y H:i') }}
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <strong><i class="fas fa-clock me-1"></i>Data de Fim:</strong><br>
                        @if($meeting->end_time)
                            {{ $meeting->end_time->format('d/m/Y H:i') }}
                        @else
                            <span class="text-muted">Não definido</span>
                        @endif
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <strong><i class="fas fa-map-marker-alt me-1"></i>Local:</strong><br>
                        @if($meeting->location)
                            {{ $meeting->location }}
                        @else
                            <span class="text-muted">Não informado</span>
                        @endif
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <strong><i class="fas fa-user me-1"></i>Presidente:</strong><br>
                        {{ $meeting->president_name }}
                    </div>
                    
                    @if($meeting->secretary_name)
                        <div class="col-md-6 mb-3">
                            <strong><i class="fas fa-user-tie me-1"></i>Secretário:</strong><br>
                            {{ $meeting->secretary_name }}
                        </div>
                    @endif
                    
                    @if($meeting->expected_participants)
                        <div class="col-md-6 mb-3">
                            <strong><i class="fas fa-users me-1"></i>Participantes Esperados:</strong><br>
                            {{ $meeting->expected_participants }}
                        </div>
                    @endif
                    
                    @if($meeting->platform)
                        <div class="col-md-6 mb-3">
                            <strong><i class="fas fa-video me-1"></i>Plataforma:</strong><br>
                            {{ $meeting->platform }}
                        </div>
                    @endif
                    
                    @if($meeting->meeting_link)
                        <div class="col-md-6 mb-3">
                            <strong><i class="fas fa-link me-1"></i>Link da Reunião:</strong><br>
                            <a href="{{ $meeting->meeting_link }}" target="_blank" class="text-decoration-none">
                                {{ $meeting->meeting_link }}
                            </a>
                        </div>
                    @endif
                    
                    @if($meeting->meeting_id)
                        <div class="col-md-6 mb-3">
                            <strong><i class="fas fa-hashtag me-1"></i>ID da Reunião:</strong><br>
                            {{ $meeting->meeting_id }}
                        </div>
                    @endif
                </div>
                
                @if($meeting->description)
                    <div class="mt-3">
                        <strong>Descrição:</strong>
                        <p class="mb-0">{{ $meeting->description }}</p>
                    </div>
                @endif
            </div>
        </div>
        
        <!-- Pauta e Objetivos -->
        @if($meeting->agenda || $meeting->objectives)
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-list me-2"></i>Pauta e Objetivos
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        @if($meeting->agenda)
                            <div class="col-md-6">
                                <strong>Pauta:</strong>
                                <div class="mt-2">
                                    {!! nl2br(e($meeting->agenda)) !!}
                                </div>
                            </div>
                        @endif
                        
                        @if($meeting->objectives)
                            <div class="col-md-6">
                                <strong>Objetivos:</strong>
                                <div class="mt-2">
                                    {!! nl2br(e($meeting->objectives)) !!}
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endif
        
        <!-- Participantes -->
        @if($meeting->participants->count() > 0)
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-users me-2"></i>Participantes ({{ $meeting->participants->count() }})
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Nome</th>
                                    <th>Email</th>
                                    <th>Telefone</th>
                                    <th>Função</th>
                                    <th>Organização</th>
                                    <th>Tipo</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($meeting->participants as $participant)
                                    <tr>
                                        <td>{{ $participant->name }}</td>
                                        <td>{{ $participant->email ?? '-' }}</td>
                                        <td>{{ $participant->phone ?? '-' }}</td>
                                        <td>{{ $participant->role ?? '-' }}</td>
                                        <td>{{ $participant->organization ?? '-' }}</td>
                                        <td>
                                            <span class="badge bg-{{ $participant->participation_type === 'attendee' ? 'primary' : 'secondary' }}">
                                                {{ ucfirst($participant->participation_type) }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $participant->status === 'present' ? 'success' : ($participant->status === 'absent' ? 'danger' : 'warning') }}">
                                                {{ ucfirst($participant->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif
    </div>
    
    <!-- Sidebar com Ações -->
    <div class="col-md-4">
        <!-- Ações da Reunião -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-cogs me-2"></i>Ações
                </h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    @if($meeting->status === 'scheduled')
                        <form action="{{ route('meetings.start', $meeting) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-success w-100">
                                <i class="fas fa-play me-2"></i>Iniciar Reunião
                            </button>
                        </form>
                    @endif
                    
                    @if($meeting->status === 'in_progress')
                        <form action="{{ route('meetings.end', $meeting) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-warning w-100">
                                <i class="fas fa-stop me-2"></i>Finalizar Reunião
                            </button>
                        </form>
                    @endif
                    
                    @if($meeting->status === 'completed' && !$meeting->meetingMinute)
                        <form action="{{ route('meetings.generate-minutes', $meeting) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-info w-100">
                                <i class="fas fa-file-alt me-2"></i>Gerar Ata Automaticamente
                            </button>
                        </form>
                    @endif
                    
                    @if($meeting->status === 'completed' && !$meeting->meetingMinute)
                        <a href="{{ route('meeting-minutes.create') }}?meeting_id={{ $meeting->id }}" class="btn btn-outline-primary w-100">
                            <i class="fas fa-edit me-2"></i>Criar Ata Manualmente
                        </a>
                    @endif
                    
                    @if($meeting->meetingMinute)
                        <a href="{{ route('meeting-minutes.show', $meeting->meetingMinute) }}" class="btn btn-outline-success w-100">
                            <i class="fas fa-file-alt me-2"></i>Ver Ata
                        </a>
                    @endif
                    
                    @if($meeting->audio_file_path)
                        <a href="{{ Storage::url($meeting->audio_file_path) }}" class="btn btn-outline-secondary w-100" target="_blank">
                            <i class="fas fa-play me-2"></i>Reproduzir Áudio
                        </a>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Informações do Criador -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-user me-2"></i>Criado por
                </h5>
            </div>
            <div class="card-body">
                <p class="mb-1">
                    <strong>{{ $meeting->creator->name ?? 'Sistema' }}</strong>
                </p>
                <small class="text-muted">
                    <i class="fas fa-calendar me-1"></i>
                    {{ $meeting->created_at->format('d/m/Y H:i') }}
                </small>
            </div>
        </div>
        
        <!-- Estatísticas -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-chart-bar me-2"></i>Estatísticas
                </h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <h4 class="text-primary">{{ $meeting->participants->count() }}</h4>
                        <small class="text-muted">Participantes</small>
                    </div>
                    <div class="col-6">
                        <h4 class="text-success">{{ $meeting->participants->where('status', 'present')->count() }}</h4>
                        <small class="text-muted">Presentes</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
