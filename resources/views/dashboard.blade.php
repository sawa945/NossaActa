@extends('layouts.app')

@section('title', 'Dashboard - Gerador de Actas')

@section('content')
<div class="page-header fade-in-up">
    <div>
        <h1 class="page-title">
            <i class="fas fa-tachometer-alt me-3"></i>Dashboard
        </h1>
        <p class="page-subtitle">Visão geral do seu sistema de gerenciamento de reuniões</p>
    </div>
</div>

<!-- Estatísticas -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card text-center fade-in-up" style="animation-delay: 0.1s;">
            <div class="card-body">
                                 <div class="stat-icon mb-3">
                     <i class="fas fa-users fa-3x" style="background: linear-gradient(135deg, #ff6b35, #e55a2b); -webkit-background-clip: text; -webkit-text-fill-color: transparent;"></i>
                 </div>
                <h3 class="card-title fw-bold text-primary mb-1">{{ $totalMeetings }}</h3>
                <p class="card-text text-muted fw-medium">Total de Reuniões</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card text-center fade-in-up" style="animation-delay: 0.2s;">
            <div class="card-body">
                                 <div class="stat-icon mb-3">
                     <i class="fas fa-check-circle fa-3x" style="background: linear-gradient(135deg, #38a169, #2f855a); -webkit-background-clip: text; -webkit-text-fill-color: transparent;"></i>
                 </div>
                <h3 class="card-title fw-bold text-success mb-1">{{ $completedMeetings }}</h3>
                <p class="card-text text-muted fw-medium">Reuniões Concluídas</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card text-center fade-in-up" style="animation-delay: 0.3s;">
            <div class="card-body">
                                 <div class="stat-icon mb-3">
                     <i class="fas fa-file-alt fa-3x" style="background: linear-gradient(135deg, #3182ce, #2c5282); -webkit-background-clip: text; -webkit-text-fill-color: transparent;"></i>
                 </div>
                <h3 class="card-title fw-bold text-info mb-1">{{ $totalMinutes }}</h3>
                <p class="card-text text-muted fw-medium">Total de Actas</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card text-center fade-in-up" style="animation-delay: 0.4s;">
            <div class="card-body">
                                 <div class="stat-icon mb-3">
                     <i class="fas fa-thumbs-up fa-3x" style="background: linear-gradient(135deg, #ed8936, #dd6b20); -webkit-background-clip: text; -webkit-text-fill-color: transparent;"></i>
                 </div>
                <h3 class="card-title fw-bold text-warning mb-1">{{ $approvedMinutes }}</h3>
                <p class="card-text text-muted fw-medium">Actas Aprovadas</p>
            </div>
        </div>
    </div>
</div>

<!-- Ações Rápidas -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card fade-in-up" style="animation-delay: 0.5s;">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-bolt me-2"></i>Ações Rápidas
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-2">
                        <a href="{{ route('meetings.create') }}" class="btn btn-primary w-100">
                            <i class="fas fa-plus me-2"></i>Nova Reunião
                        </a>
                    </div>
                                         <div class="col-md-4 mb-2">
                         <a href="{{ route('meeting-minutes.create') }}" class="btn btn-warning w-100">
                             <i class="fas fa-file-alt me-2"></i>Nova Acta
                         </a>
                     </div>
                     <div class="col-md-4 mb-2">
                         <a href="{{ route('meetings.index') }}" class="btn btn-secondary w-100">
                             <i class="fas fa-list me-2"></i>Ver Todas Reuniões
                         </a>
                     </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Conteúdo Principal -->
<div class="row">
    <!-- Reuniões Recentes -->
    <div class="col-md-6 mb-4">
        <div class="card h-100 fade-in-up" style="animation-delay: 0.6s;">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fas fa-users me-2"></i>Reuniões Recentes
                </h5>
                <a href="{{ route('meetings.index') }}" class="btn btn-sm btn-outline-primary">
                    Ver Todas
                </a>
            </div>
            <div class="card-body">
                @if($recentMeetings->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($recentMeetings as $meeting)
                            <div class="list-group-item border-0 px-0">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1">
                                            <a href="{{ route('meetings.show', $meeting) }}" class="text-decoration-none">
                                                {{ $meeting->title }}
                                            </a>
                                        </h6>
                                        <small class="text-muted">
                                            <i class="fas fa-calendar me-1"></i>
                                            {{ $meeting->start_time->format('d/m/Y H:i') }}
                                        </small>
                                        <br>
                                        <span class="badge bg-{{ $meeting->status === 'completed' ? 'success' : ($meeting->status === 'in_progress' ? 'warning' : 'secondary') }}">
                                            {{ ucfirst($meeting->status) }}
                                        </span>
                                    </div>
                                    <div class="ms-2">
                                        <a href="{{ route('meetings.show', $meeting) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted text-center py-3">
                        <i class="fas fa-inbox fa-2x mb-2"></i><br>
                        Nenhuma reunião encontrada
                    </p>
                @endif
            </div>
        </div>
    </div>

    <!-- Atas Recentes -->
    <div class="col-md-6 mb-4">
        <div class="card h-100 fade-in-up" style="animation-delay: 0.7s;">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fas fa-file-alt me-2"></i>Actas Recentes
                </h5>
                <a href="{{ route('meeting-minutes.index') }}" class="btn btn-sm btn-outline-primary">
                    Ver Todas
                </a>
            </div>
            <div class="card-body">
                @if($recentMinutes->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($recentMinutes as $minute)
                            <div class="list-group-item border-0 px-0">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1">
                                            <a href="{{ route('meeting-minutes.show', $minute) }}" class="text-decoration-none">
                                                {{ $minute->meeting_number }} - {{ $minute->meeting->title }}
                                            </a>
                                        </h6>
                                        <small class="text-muted">
                                            <i class="fas fa-calendar me-1"></i>
                                            {{ $minute->meeting_date->format('d/m/Y') }}
                                        </small>
                                        <br>
                                        <span class="badge bg-{{ $minute->status === 'approved' ? 'success' : ($minute->status === 'finalized' ? 'info' : 'warning') }}">
                                            {{ ucfirst($minute->status) }}
                                        </span>
                                    </div>
                                    <div class="ms-2">
                                        <a href="{{ route('meeting-minutes.show', $minute) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted text-center py-3">
                        <i class="fas fa-file-alt fa-2x mb-2"></i><br>
                        Nenhuma acta encontrada
                    </p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
