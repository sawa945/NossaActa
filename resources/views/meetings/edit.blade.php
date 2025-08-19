@extends('layouts.app')

@section('title', 'Editar Reunião - Gerador de Actas')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">
                <i class="fas fa-edit me-2"></i>Editar Reunião
            </h1>
            <a href="{{ route('meetings.show', $meeting) }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Voltar
            </a>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('meetings.update', $meeting) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="row">
                <!-- Informações Básicas -->
                <div class="col-md-8">
                    <h5 class="card-title mb-3">
                        <i class="fas fa-info-circle me-2"></i>Informações Básicas
                    </h5>
                    
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="title" class="form-label">Título da Reunião *</label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                   id="title" name="title" value="{{ old('title', $meeting->title) }}" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-12 mb-3">
                            <label for="description" class="form-label">Descrição</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="3">{{ old('description', $meeting->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="start_time" class="form-label">Data e Hora de Início *</label>
                            <input type="datetime-local" class="form-control @error('start_time') is-invalid @enderror" 
                                   id="start_time" name="start_time" 
                                   value="{{ old('start_time', $meeting->start_time->format('Y-m-d\TH:i')) }}" required>
                            @error('start_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="end_time" class="form-label">Data e Hora de Fim</label>
                            <input type="datetime-local" class="form-control @error('end_time') is-invalid @enderror" 
                                   id="end_time" name="end_time" 
                                   value="{{ old('end_time', $meeting->end_time ? $meeting->end_time->format('Y-m-d\TH:i') : '') }}">
                            @error('end_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <h5 class="card-title mb-3 mt-4">
                        <i class="fas fa-map-marker-alt me-2"></i>Local e Tipo
                    </h5>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="meeting_type" class="form-label">Tipo de Reunião *</label>
                            <select class="form-select @error('meeting_type') is-invalid @enderror" 
                                    id="meeting_type" name="meeting_type" required>
                                <option value="">Selecione...</option>
                                <option value="presential" {{ old('meeting_type', $meeting->meeting_type) == 'presential' ? 'selected' : '' }}>
                                    Presencial
                                </option>
                                <option value="online" {{ old('meeting_type', $meeting->meeting_type) == 'online' ? 'selected' : '' }}>
                                    Online
                                </option>
                                <option value="hybrid" {{ old('meeting_type', $meeting->meeting_type) == 'hybrid' ? 'selected' : '' }}>
                                    Híbrida
                                </option>
                            </select>
                            @error('meeting_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="location" class="form-label">Local</label>
                            <input type="text" class="form-control @error('location') is-invalid @enderror" 
                                   id="location" name="location" value="{{ old('location', $meeting->location) }}">
                            @error('location')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3" id="platform_field" style="display: none;">
                            <label for="platform" class="form-label">Plataforma</label>
                            <input type="text" class="form-control @error('platform') is-invalid @enderror" 
                                   id="platform" name="platform" value="{{ old('platform', $meeting->platform) }}" 
                                   placeholder="Ex: Zoom, Teams, Google Meet">
                            @error('platform')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3" id="meeting_link_field" style="display: none;">
                            <label for="meeting_link" class="form-label">Link da Reunião</label>
                            <input type="url" class="form-control @error('meeting_link') is-invalid @enderror" 
                                   id="meeting_link" name="meeting_link" value="{{ old('meeting_link', $meeting->meeting_link) }}">
                            @error('meeting_link')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3" id="meeting_id_field" style="display: none;">
                            <label for="meeting_id" class="form-label">ID da Reunião</label>
                            <input type="text" class="form-control @error('meeting_id') is-invalid @enderror" 
                                   id="meeting_id" name="meeting_id" value="{{ old('meeting_id', $meeting->meeting_id) }}">
                            @error('meeting_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                
                <!-- Informações Adicionais -->
                <div class="col-md-4">
                    <h5 class="card-title mb-3">
                        <i class="fas fa-users me-2"></i>Organização
                    </h5>
                    
                    <div class="mb-3">
                        <label for="president_name" class="form-label">Presidente *</label>
                        <input type="text" class="form-control @error('president_name') is-invalid @enderror" 
                               id="president_name" name="president_name" value="{{ old('president_name', $meeting->president_name) }}" required>
                        @error('president_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="secretary_name" class="form-label">Secretário</label>
                        <input type="text" class="form-control @error('secretary_name') is-invalid @enderror" 
                               id="secretary_name" name="secretary_name" value="{{ old('secretary_name', $meeting->secretary_name) }}">
                        @error('secretary_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="expected_participants" class="form-label">Participantes Esperados</label>
                        <input type="number" class="form-control @error('expected_participants') is-invalid @enderror" 
                               id="expected_participants" name="expected_participants" 
                               value="{{ old('expected_participants', $meeting->expected_participants) }}" min="0">
                        @error('expected_participants')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="status" class="form-label">Status *</label>
                        <select class="form-select @error('status') is-invalid @enderror" 
                                id="status" name="status" required>
                            <option value="scheduled" {{ old('status', $meeting->status) == 'scheduled' ? 'selected' : '' }}>
                                Agendada
                            </option>
                            <option value="in_progress" {{ old('status', $meeting->status) == 'in_progress' ? 'selected' : '' }}>
                                Em Andamento
                            </option>
                            <option value="completed" {{ old('status', $meeting->status) == 'completed' ? 'selected' : '' }}>
                                Concluída
                            </option>
                            <option value="cancelled" {{ old('status', $meeting->status) == 'cancelled' ? 'selected' : '' }}>
                                Cancelada
                            </option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <h5 class="card-title mb-3 mt-4">
                        <i class="fas fa-file-audio me-2"></i>Arquivo de Áudio
                    </h5>
                    
                    <div class="mb-3">
                        <label for="audio_file" class="form-label">Arquivo de Áudio (MP3, WAV, M4A)</label>
                        <input type="file" class="form-control @error('audio_file') is-invalid @enderror" 
                               id="audio_file" name="audio_file" accept=".mp3,.wav,.m4a">
                        <small class="form-text text-muted">Máximo 10MB</small>
                        @if($meeting->audio_file_path)
                            <div class="mt-2">
                                <small class="text-muted">
                                    <i class="fas fa-file-audio me-1"></i>
                                    Arquivo atual: {{ basename($meeting->audio_file_path) }}
                                </small>
                            </div>
                        @endif
                        @error('audio_file')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            
            <h5 class="card-title mb-3 mt-4">
                <i class="fas fa-list me-2"></i>Pauta e Objetivos
            </h5>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="agenda" class="form-label">Pauta</label>
                    <textarea class="form-control @error('agenda') is-invalid @enderror" 
                              id="agenda" name="agenda" rows="4">{{ old('agenda', $meeting->agenda) }}</textarea>
                    @error('agenda')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="objectives" class="form-label">Objetivos</label>
                    <textarea class="form-control @error('objectives') is-invalid @enderror" 
                              id="objectives" name="objectives" rows="4">{{ old('objectives', $meeting->objectives) }}</textarea>
                    @error('objectives')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('meetings.show', $meeting) }}" class="btn btn-outline-secondary">
                    <i class="fas fa-times me-2"></i>Cancelar
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>Atualizar Reunião
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const meetingTypeSelect = document.getElementById('meeting_type');
    const platformField = document.getElementById('platform_field');
    const meetingLinkField = document.getElementById('meeting_link_field');
    const meetingIdField = document.getElementById('meeting_id_field');
    
    function toggleOnlineFields() {
        const selectedValue = meetingTypeSelect.value;
        
        if (selectedValue === 'online' || selectedValue === 'hybrid') {
            platformField.style.display = 'block';
            meetingLinkField.style.display = 'block';
            meetingIdField.style.display = 'block';
        } else {
            platformField.style.display = 'none';
            meetingLinkField.style.display = 'none';
            meetingIdField.style.display = 'none';
        }
    }
    
    meetingTypeSelect.addEventListener('change', toggleOnlineFields);
    toggleOnlineFields(); // Executar na carga inicial
});
</script>
@endpush
