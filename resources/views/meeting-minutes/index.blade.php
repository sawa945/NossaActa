@extends('layouts.app')

@section('title', 'Actas - Gerador de Actas')

@section('content')
<div class="page-header fade-in-up">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">
                <i class="fas fa-file-alt me-3"></i>Actas de Reunião
            </h1>
            <p class="page-subtitle">Gerencie e visualize todas as actas de reunião do sistema</p>
        </div>
        <a href="{{ route('meeting-minutes.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Nova Acta
        </a>
    </div>
</div>

<div class="card fade-in-up">
    <div class="card-body">
        @if($meetingMinutes->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Número</th>
                            <th>Reunião</th>
                            <th>Data</th>
                            <th>Presidente</th>
                            <th>Secretário</th>
                            <th>Status</th>
                            <th>Método</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($meetingMinutes as $minute)
                            <tr>
                                <td>
                                    <strong>{{ $minute->meeting_number }}</strong>
                                </td>
                                <td>
                                    <a href="{{ route('meetings.show', $minute->meeting) }}" class="text-decoration-none">
                                        {{ $minute->meeting->title }}
                                    </a>
                                </td>
                                <td>
                                    <i class="fas fa-calendar me-1"></i>
                                    {{ $minute->meeting_date->format('d/m/Y') }}
                                    @if($minute->start_time)
                                        <br>
                                        <small class="text-muted">{{ $minute->start_time->format('H:i') }}</small>
                                    @endif
                                </td>
                                <td>
                                    <i class="fas fa-user me-1"></i>
                                    {{ $minute->president_name }}
                                </td>
                                <td>
                                    @if($minute->secretary_name)
                                        <i class="fas fa-user-tie me-1"></i>
                                        {{ $minute->secretary_name }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @switch($minute->status)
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
                                </td>
                                <td>
                                    @switch($minute->generation_method)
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
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('meeting-minutes.show', $minute) }}" 
                                           class="btn btn-sm btn-outline-primary" 
                                           title="Ver detalhes">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        
                                        @if($minute->status === 'draft')
                                            <a href="{{ route('meeting-minutes.edit', $minute) }}" 
                                               class="btn btn-sm btn-outline-secondary" 
                                               title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        @endif
                                        
                                        @if($minute->status === 'draft')
                                            <form action="{{ route('meeting-minutes.approve', $minute) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-success" title="Aprovar">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                        @endif
                                        
                                        @if($minute->status === 'approved')
                                            <form action="{{ route('meeting-minutes.finalize', $minute) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-info" title="Finalizar">
                                                    <i class="fas fa-flag-checkered"></i>
                                                </button>
                                            </form>
                                        @endif
                                        
                                        @if($minute->status === 'finalized')
                                            <a href="{{ route('meeting-minutes.generate-pdf', $minute) }}" 
                                               class="btn btn-sm btn-outline-warning" 
                                               title="Gerar PDF">
                                                <i class="fas fa-file-pdf"></i>
                                            </a>
                                            
                                            <a href="{{ route('meeting-minutes.view-pdf', $minute) }}" 
                                               class="btn btn-sm btn-outline-dark" 
                                               title="Ver PDF" target="_blank">
                                                <i class="fas fa-external-link-alt"></i>
                                            </a>
                                        @endif
                                        
                                        <button type="button" 
                                                class="btn btn-sm btn-outline-danger delete-minute-btn" 
                                                title="Excluir"
                                                data-minute-id="{{ $minute->id }}"
                                                data-minute-number="{{ $minute->meeting_number }}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                        
                                        <form id="delete-minute-form-{{ $minute->id }}" 
                                              action="{{ route('meeting-minutes.destroy', $minute) }}" 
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
                {{ $meetingMinutes->links() }}
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-file-alt"></i>
                <h4>Nenhuma acta encontrada</h4>
                <p>Comece criando sua primeira acta para organizar suas reuniões.</p>
                <a href="{{ route('meeting-minutes.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Criar Primeira Acta
                </a>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // SweetAlert para exclusão de atas
    document.querySelectorAll('.delete-minute-btn').forEach(function(button) {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            const minuteId = this.getAttribute('data-minute-id');
            const minuteNumber = this.getAttribute('data-minute-number');
            
            Swal.fire({
                title: 'Confirmar Exclusão',
                html: `
                    <div class="text-center">
                                                 <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #ff6b35, #e55a2b); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                            <i class="fas fa-exclamation-triangle text-white" style="font-size: 2rem;"></i>
                        </div>
                        <h4 style="color: #1e293b; margin-bottom: 1rem;">Excluir Acta</h4>
                        <p style="color: #64748b; font-size: 1.1rem;">Tem certeza que deseja excluir a acta <strong style="color: #1e293b;">${minuteNumber}</strong>?</p>
                        <p style="color: #94a3b8; font-size: 0.9rem; margin-top: 0.5rem;">Esta ação não pode ser desfeita.</p>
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
                                <p style="color: #64748b;">Aguarde enquanto excluímos a acta...</p>
                            </div>
                        `,
                        allowOutsideClick: false,
                        showConfirmButton: false
                    });
                    
                    // Submeter o formulário
                    document.getElementById(`delete-minute-form-${minuteId}`).submit();
                }
            });
        });
    });
});
</script>
@endpush
