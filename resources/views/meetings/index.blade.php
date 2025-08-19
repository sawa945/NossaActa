@extends('layouts.app')

@section('title', 'Reuniões - Gerador de Actas')

@section('content')
<div class="page-header fade-in-up">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">
                <i class="fas fa-users me-3"></i>Reuniões
            </h1>
            <p class="page-subtitle">Gerencie e organize todas as suas reuniões</p>
        </div>
        <a href="{{ route('meetings.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Nova Reunião
        </a>
    </div>
</div>

<div class="card fade-in-up">
    <div class="card-body">
        @if($meetings->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Título</th>
                            <th>Data/Hora</th>
                            <th>Local</th>
                            <th>Tipo</th>
                            <th>Status</th>
                            <th>Presidente</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($meetings as $meeting)
                            <tr>
                                <td>
                                    <strong>{{ $meeting->title }}</strong>
                                    @if($meeting->description)
                                        <br>
                                        <small class="text-muted">{{ Str::limit($meeting->description, 50) }}</small>
                                    @endif
                                </td>
                                <td>
                                    <i class="fas fa-calendar me-1"></i>
                                    {{ $meeting->start_time->format('d/m/Y H:i') }}
                                    @if($meeting->end_time)
                                        <br>
                                        <small class="text-muted">até {{ $meeting->end_time->format('H:i') }}</small>
                                    @endif
                                </td>
                                <td>
                                    @if($meeting->location)
                                        <i class="fas fa-map-marker-alt me-1"></i>
                                        {{ $meeting->location }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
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
                                </td>
                                <td>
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
                                </td>
                                <td>
                                    <i class="fas fa-user me-1"></i>
                                    {{ $meeting->president_name }}
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('meetings.show', $meeting) }}" 
                                           class="btn btn-sm btn-outline-primary" 
                                           title="Ver detalhes">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        
                                        @if($meeting->status === 'scheduled')
                                            <form action="{{ route('meetings.start', $meeting) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-success" title="Iniciar reunião">
                                                    <i class="fas fa-play"></i>
                                                </button>
                                            </form>
                                        @endif
                                        
                                        @if($meeting->status === 'in_progress')
                                            <form action="{{ route('meetings.end', $meeting) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-warning" title="Finalizar reunião">
                                                    <i class="fas fa-stop"></i>
                                                </button>
                                            </form>
                                        @endif
                                        
                                        @if($meeting->status === 'completed' && !$meeting->meetingMinute)
                                            <form action="{{ route('meetings.generate-minutes', $meeting) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-info" title="Gerar ata">
                                                    <i class="fas fa-file-alt"></i>
                                                </button>
                                            </form>
                                        @endif
                                        
                                        <a href="{{ route('meetings.edit', $meeting) }}" 
                                           class="btn btn-sm btn-outline-secondary" 
                                           title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        
                                        <button type="button" 
                                                class="btn btn-sm btn-outline-danger delete-meeting-btn" 
                                                title="Excluir"
                                                data-meeting-id="{{ $meeting->id }}"
                                                data-meeting-title="{{ $meeting->title }}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                        
                                        <form id="delete-meeting-form-{{ $meeting->id }}" 
                                              action="{{ route('meetings.destroy', $meeting) }}" 
                                              method="POST" 
                                              class="d-none">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Paginação -->
            <div class="d-flex justify-content-center mt-4">
                {{ $meetings->links() }}
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-users"></i>
                <h4>Nenhuma reunião encontrada</h4>
                <p>Comece criando sua primeira reunião para organizar seus encontros.</p>
                <a href="{{ route('meetings.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Criar Primeira Reunião
                </a>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // SweetAlert para exclusão de reuniões
    document.querySelectorAll('.delete-meeting-btn').forEach(function(button) {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            const meetingId = this.getAttribute('data-meeting-id');
            const meetingTitle = this.getAttribute('data-meeting-title');
            
            Swal.fire({
                title: 'Confirmar Exclusão',
                html: `
                    <div class="text-center">
                                                 <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #ff6b35, #e55a2b); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                            <i class="fas fa-exclamation-triangle text-white" style="font-size: 2rem;"></i>
                        </div>
                        <h4 style="color: #1e293b; margin-bottom: 1rem;">Excluir Reunião</h4>
                        <p style="color: #64748b; font-size: 1.1rem;">Tem certeza que deseja excluir a reunião <strong style="color: #1e293b;">"${meetingTitle}"</strong>?</p>
                        <p style="color: #94a3b8; font-size: 0.9rem; margin-top: 0.5rem;">Esta ação não pode ser desfeita e também excluirá a ata associada, se existir.</p>
                    </div>
                `,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#64748b',
                confirmButtonText: '<i class="fas fa-trash me-2"></i>Sim, excluir',
                cancelButtonText: '<i class="fas fa-times me-2"></i>Cancelar',
                reverseButtons: true,
                customClass: {
                    confirmButton: 'btn btn-danger',
                    cancelButton: 'btn btn-secondary'
                },
                background: 'rgba(255, 255, 255, 0.98)',
                backdrop: 'rgba(0, 0, 0, 0.4)'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Mostrar loading
                    Swal.fire({
                        title: 'Excluindo...',
                        html: `
                            <div class="text-center">
                                <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #ff6b35, #e55a2b); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                                    <i class="fas fa-spinner fa-spin text-white" style="font-size: 1.5rem;"></i>
                                </div>
                                <p style="color: #64748b;">Aguarde enquanto excluímos a reunião...</p>
                            </div>
                        `,
                        allowOutsideClick: false,
                        showConfirmButton: false
                    });
                    
                    // Submeter o formulário
                    document.getElementById(`delete-meeting-form-${meetingId}`).submit();
                }
            });
        });
    });
});
</script>
@endpush
