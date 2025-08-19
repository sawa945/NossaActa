@extends('layouts.app')

@section('title', 'Acta ' . $meetingMinute->meeting_number . ' - Gerador de Actas')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">
                <i class="fas fa-file-alt me-2"></i> Acta {{ $meetingMinute->meeting_number }}
            </h1>
            <div class="btn-group" role="group">
                @if($meetingMinute->status === 'draft')
                    <a href="{{ route('meeting-minutes.edit', $meetingMinute) }}" class="btn btn-outline-secondary">
                        <i class="fas fa-edit me-2"></i>Editar
                    </a>
                @endif
                <a href="{{ route('meeting-minutes.index') }}" class="btn btn-outline-primary">
                    <i class="fas fa-arrow-left me-2"></i>Voltar
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Conteúdo Principal -->
    <div class="col-md-8">
        <!-- Cabeçalho da Ata -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-info-circle me-2"></i>Informações da Acta
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <strong>Status:</strong>
                        @switch($meetingMinute->status)
                            @case('draft')
                                <span class="badge bg-secondary">
                                    <i class="fas fa-edit me-1"></i>Rascunho
                                </span>
                                @break
                            @case('pending_approval')
                                <span class="badge bg-warning">
                                    <i class="fas fa-clock me-1"></i>Aguardando Aprovação
                                </span>
                                @break
                            @case('approved')
                                <span class="badge bg-success">
                                    <i class="fas fa-check me-1"></i>Aprovada
                                </span>
                                @break
                            @case('finalized')
                                <span class="badge bg-info">
                                    <i class="fas fa-flag-checkered me-1"></i>Finalizada
                                </span>
                                @break
                            @case('rejected')
                                <span class="badge bg-danger">
                                    <i class="fas fa-times me-1"></i>Rejeitada
                                </span>
                                @break
                        @endswitch
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <strong>Método de Geração:</strong>
                        @switch($meetingMinute->generation_method)
                            @case('automatic')
                                <span class="badge bg-primary">
                                    <i class="fas fa-robot me-1"></i>Automático
                                </span>
                                @break
                            @case('manual')
                                <span class="badge bg-secondary">
                                    <i class="fas fa-hand-paper me-1"></i>Manual
                                </span>
                                @break
                            @case('hybrid')
                                <span class="badge bg-warning">
                                    <i class="fas fa-magic me-1"></i>Híbrido
                                </span>
                                @break
                        @endswitch
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <strong><i class="fas fa-calendar me-1"></i>Data da Reunião:</strong><br>
                        {{ $meetingMinute->meeting_date->format('d/m/Y') }}
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <strong><i class="fas fa-clock me-1"></i>Horário:</strong><br>
                        {{ $meetingMinute->start_time->format('H:i') }}
                        @if($meetingMinute->end_time)
                            - {{ $meetingMinute->end_time->format('H:i') }}
                        @endif
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <strong><i class="fas fa-user me-1"></i>Presidente:</strong><br>
                        {{ $meetingMinute->president_name }}
                    </div>
                    
                    @if($meetingMinute->secretary_name)
                        <div class="col-md-6 mb-3">
                            <strong><i class="fas fa-user-tie me-1"></i>Secretário:</strong><br>
                            {{ $meetingMinute->secretary_name }}
                        </div>
                    @endif
                </div>
                
                <div class="mt-3">
                    <strong>Reunião:</strong>
                    <p class="mb-0">
                        <a href="{{ route('meetings.show', $meetingMinute->meeting) }}" class="text-decoration-none">
                            {{ $meetingMinute->meeting->title }}
                        </a>
                    </p>
                </div>
            </div>
        </div>
        
        <!-- Participação -->
        @if($meetingMinute->attendees_list || $meetingMinute->absentees_list)
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-users me-2"></i>Participação
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        @if($meetingMinute->attendees_list)
                            <div class="col-md-6">
                                <strong>Presentes:</strong>
                                <div class="mt-2">
                                    {!! nl2br(e($meetingMinute->attendees_list)) !!}
                                </div>
                            </div>
                        @endif
                        
                        @if($meetingMinute->absentees_list)
                            <div class="col-md-6">
                                <strong>Ausentes:</strong>
                                <div class="mt-2">
                                    {!! nl2br(e($meetingMinute->absentees_list)) !!}
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endif
        
        <!-- Conteúdo da Acta -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-clipboard-list me-2"></i>Conteúdo da Acta
                </h5>
            </div>
            <div class="card-body">
                @if($meetingMinute->agenda_items)
                    <div class="mb-4">
                        <strong>Itens da Pauta:</strong>
                        <div class="mt-2">
                            {!! nl2br(e($meetingMinute->agenda_items)) !!}
                        </div>
                    </div>
                @endif
                
                @if($meetingMinute->discussions)
                    <div class="mb-4">
                        <strong>Discussões:</strong>
                        <div class="mt-2">
                            {!! nl2br(e($meetingMinute->discussions)) !!}
                        </div>
                    </div>
                @endif
                
                @if($meetingMinute->decisions)
                    <div class="mb-4">
                        <strong>Decisões Tomadas:</strong>
                        <div class="mt-2">
                            {!! nl2br(e($meetingMinute->decisions)) !!}
                        </div>
                    </div>
                @endif
                
                @if($meetingMinute->action_items)
                    <div class="mb-4">
                        <strong>Ações a Realizar:</strong>
                        <div class="mt-2">
                            {!! nl2br(e($meetingMinute->action_items)) !!}
                        </div>
                    </div>
                @endif
                
                @if($meetingMinute->next_meeting)
                    <div class="mb-4">
                        <strong>Próxima Reunião:</strong>
                        <div class="mt-2">
                            {!! nl2br(e($meetingMinute->next_meeting)) !!}
                        </div>
                    </div>
                @endif
                
                @if($meetingMinute->additional_notes)
                    <div class="mb-4">
                        <strong>Observações Adicionais:</strong>
                        <div class="mt-2">
                            {!! nl2br(e($meetingMinute->additional_notes)) !!}
                        </div>
                    </div>
                @endif
            </div>
        </div>
        
        <!-- Conteúdo Gerado Automaticamente -->
        @if($meetingMinute->generation_method === 'automatic' && $meetingMinute->generated_content)
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-robot me-2"></i>Conteúdo Gerado Automaticamente
                    </h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Este conteúdo foi gerado automaticamente a partir do áudio da reunião.
                    </div>
                    <div class="mt-3">
                        {!! nl2br(e($meetingMinute->generated_content)) !!}
                    </div>
                </div>
            </div>
        @endif
    </div>
    
    <!-- Sidebar com Ações -->
    <div class="col-md-4">
        <!-- Ações da Ata -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-cogs me-2"></i>Ações
                </h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    @if($meetingMinute->status === 'draft')
                        @if(auth()->user() && auth()->user()->isApprover())
                            <form action="{{ route('meeting-minutes.approve', $meetingMinute) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-success w-100">
                                    <i class="fas fa-check me-2"></i>Aprovar Acta
                                </button>
                            </form>
                        @endif
                    @endif
                    
                    @if($meetingMinute->status === 'approved')
                        <form action="{{ route('meeting-minutes.finalize', $meetingMinute) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-info w-100">
                                <i class="fas fa-flag-checkered me-2"></i>Finalizar Acta
                            </button>
                        </form>
                    @endif
                    
                    @if($meetingMinute->status === 'finalized')
                        <a href="{{ route('meeting-minutes.generate-pdf', $meetingMinute) }}" class="btn btn-warning w-100">
                            <i class="fas fa-file-pdf me-2"></i>Gerar PDF
                        </a>
                        
                        <a href="{{ route('meeting-minutes.view-pdf', $meetingMinute) }}" class="btn btn-dark w-100" target="_blank">
                            <i class="fas fa-external-link-alt me-2"></i>Ver PDF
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
                    <strong>{{ $meetingMinute->creator->name ?? 'Sistema' }}</strong>
                </p>
                <small class="text-muted">
                    <i class="fas fa-calendar me-1"></i>
                    {{ $meetingMinute->created_at->format('d/m/Y H:i') }}
                </small>
            </div>
        </div>
        
        <!-- Informações de Aprovação -->
        @if($meetingMinute->approver)
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-thumbs-up me-2"></i>Aprovado por
                    </h5>
                </div>
                <div class="card-body">
                    <p class="mb-1">
                        <strong>{{ $meetingMinute->approver->name }}</strong>
                    </p>
                    <small class="text-muted">
                        <i class="fas fa-calendar me-1"></i>
                        {{ $meetingMinute->approved_at->format('d/m/Y H:i') }}
                    </small>
                </div>
            </div>
        @endif
        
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
                        <h4 class="text-primary">{{ $meetingMinute->meeting->participants->count() }}</h4>
                        <small class="text-muted">Participantes</small>
                    </div>
                    <div class="col-6">
                        <h4 class="text-success">{{ $meetingMinute->meeting->participants->where('status', 'present')->count() }}</h4>
                        <small class="text-muted">Presentes</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
