@extends('layouts.app')

@section('title', 'Nova Acta - Gerador de Actas')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">
                <i class="fas fa-plus me-2"></i>Nova Acta
            </h1>
            <a href="{{ route('meeting-minutes.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Voltar
            </a>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('meeting-minutes.store') }}" method="POST">
            @csrf
            
            <div class="row">
                <!-- Informações Básicas -->
                <div class="col-md-8">
                    <h5 class="card-title mb-3">
                        <i class="fas fa-info-circle me-2"></i>Informações Básicas
                    </h5>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="meeting_id" class="form-label">Reunião *</label>
                            <select class="form-select @error('meeting_id') is-invalid @enderror" 
                                    id="meeting_id" name="meeting_id" required>
                                <option value="">Selecione uma reunião...</option>
                                @foreach($meetings as $meeting)
                                    <option value="{{ $meeting->id }}" 
                                            {{ old('meeting_id', request('meeting_id')) == $meeting->id ? 'selected' : '' }}>
                                        {{ $meeting->title }} - {{ $meeting->start_time->format('d/m/Y H:i') }}
                                    </option>
                                @endforeach
                            </select>
                            @error('meeting_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="meeting_number" class="form-label">Número da Acta *</label>
                            <input type="text" class="form-control @error('meeting_number') is-invalid @enderror" 
                                   id="meeting_number" name="meeting_number" value="{{ old('meeting_number') }}" required>
                            @error('meeting_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="meeting_date" class="form-label">Data da Reunião *</label>
                            <input type="date" class="form-control @error('meeting_date') is-invalid @enderror" 
                                   id="meeting_date" name="meeting_date" value="{{ old('meeting_date') }}" required>
                            @error('meeting_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-3 mb-3">
                            <label for="start_time" class="form-label">Hora de Início *</label>
                            <input type="time" class="form-control @error('start_time') is-invalid @enderror" 
                                   id="start_time" name="start_time" value="{{ old('start_time') }}" required>
                            @error('start_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-3 mb-3">
                            <label for="end_time" class="form-label">Hora de Fim</label>
                            <input type="time" class="form-control @error('end_time') is-invalid @enderror" 
                                   id="end_time" name="end_time" value="{{ old('end_time') }}">
                            @error('end_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <h5 class="card-title mb-3 mt-4">
                        <i class="fas fa-users me-2"></i>Organização
                    </h5>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="president_name" class="form-label">Presidente *</label>
                            <input type="text" class="form-control @error('president_name') is-invalid @enderror" 
                                   id="president_name" name="president_name" value="{{ old('president_name') }}" required>
                            @error('president_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="secretary_name" class="form-label">Secretário</label>
                            <input type="text" class="form-control @error('secretary_name') is-invalid @enderror" 
                                   id="secretary_name" name="secretary_name" value="{{ old('secretary_name') }}">
                            @error('secretary_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                
                <!-- Informações Adicionais -->
                <div class="col-md-4">
                    <h5 class="card-title mb-3">
                        <i class="fas fa-info me-2"></i>Dicas
                    </h5>
                    
                    <div class="alert alert-info">
                        <h6><i class="fas fa-lightbulb me-2"></i>Como criar uma boa ata:</h6>
                        <ul class="mb-0 small">
                            <li>Seja objetivo e claro</li>
                            <li>Registre todas as decisões tomadas</li>
                            <li>Anote as ações a serem realizadas</li>
                            <li>Inclua prazos quando possível</li>
                            <li>Mantenha um tom profissional</li>
                        </ul>
                    </div>
                    
                    <div class="alert alert-warning">
                        <h6><i class="fas fa-exclamation-triangle me-2"></i>Importante:</h6>
                        <p class="mb-0 small">
                            Após criar a acta, você poderá editá-la até que seja aprovada. 
                            Uma vez aprovada, ela não poderá mais ser alterada.
                        </p>
                    </div>
                </div>
            </div>
            
            <h5 class="card-title mb-3 mt-4">
                <i class="fas fa-list me-2"></i>Participação
            </h5>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="attendees_list" class="form-label">Lista de Presentes</label>
                    <textarea class="form-control @error('attendees_list') is-invalid @enderror" 
                              id="attendees_list" name="attendees_list" rows="4" 
                              placeholder="Nome dos participantes presentes...">{{ old('attendees_list') }}</textarea>
                    @error('attendees_list')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="absentees_list" class="form-label">Lista de Ausentes</label>
                    <textarea class="form-control @error('absentees_list') is-invalid @enderror" 
                              id="absentees_list" name="absentees_list" rows="4" 
                              placeholder="Nome dos participantes ausentes...">{{ old('absentees_list') }}</textarea>
                    @error('absentees_list')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <h5 class="card-title mb-3 mt-4">
                <i class="fas fa-clipboard-list me-2"></i>Conteúdo da Acta
            </h5>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="agenda_items" class="form-label">Itens da Pauta</label>
                    <textarea class="form-control @error('agenda_items') is-invalid @enderror" 
                              id="agenda_items" name="agenda_items" rows="4" 
                              placeholder="Lista dos itens discutidos na reunião...">{{ old('agenda_items') }}</textarea>
                    @error('agenda_items')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="discussions" class="form-label">Discussões</label>
                    <textarea class="form-control @error('discussions') is-invalid @enderror" 
                              id="discussions" name="discussions" rows="4" 
                              placeholder="Principais discussões e debates realizados...">{{ old('discussions') }}</textarea>
                    @error('discussions')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="decisions" class="form-label">Decisões Tomadas</label>
                    <textarea class="form-control @error('decisions') is-invalid @enderror" 
                              id="decisions" name="decisions" rows="4" 
                              placeholder="Decisões e resoluções aprovadas...">{{ old('decisions') }}</textarea>
                    @error('decisions')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="action_items" class="form-label">Ações a Realizar</label>
                    <textarea class="form-control @error('action_items') is-invalid @enderror" 
                              id="action_items" name="action_items" rows="4" 
                              placeholder="Tarefas e responsabilidades definidas...">{{ old('action_items') }}</textarea>
                    @error('action_items')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <h5 class="card-title mb-3 mt-4">
                <i class="fas fa-calendar-plus me-2"></i>Informações Adicionais
            </h5>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="next_meeting" class="form-label">Próxima Reunião</label>
                    <textarea class="form-control @error('next_meeting') is-invalid @enderror" 
                              id="next_meeting" name="next_meeting" rows="3" 
                              placeholder="Data, hora e local da próxima reunião...">{{ old('next_meeting') }}</textarea>
                    @error('next_meeting')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="additional_notes" class="form-label">Observações Adicionais</label>
                    <textarea class="form-control @error('additional_notes') is-invalid @enderror" 
                              id="additional_notes" name="additional_notes" rows="3" 
                              placeholder="Outras informações relevantes...">{{ old('additional_notes') }}</textarea>
                    @error('additional_notes')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('meeting-minutes.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-times me-2"></i>Cancelar
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>Criar Acta
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const meetingSelect = document.getElementById('meeting_id');
    const meetingDateInput = document.getElementById('meeting_date');
    const startTimeInput = document.getElementById('start_time');
    const endTimeInput = document.getElementById('end_time');
    const presidentInput = document.getElementById('president_name');
    const secretaryInput = document.getElementById('secretary_name');
    
    // Dados das reuniões (seria melhor buscar via AJAX, mas para simplicidade vamos usar um objeto)
    const meetingsData = {
        @foreach($meetings as $meeting)
            {{ $meeting->id }}: {
                date: '{{ $meeting->start_time->format('Y-m-d') }}',
                startTime: '{{ $meeting->start_time->format('H:i') }}',
                endTime: '{{ $meeting->end_time ? $meeting->end_time->format('H:i') : '' }}',
                president: '{{ $meeting->president_name }}',
                secretary: '{{ $meeting->secretary_name ?? '' }}'
            },
        @endforeach
    };
    
    meetingSelect.addEventListener('change', function() {
        const selectedMeetingId = this.value;
        const meetingData = meetingsData[selectedMeetingId];
        
        if (meetingData) {
            meetingDateInput.value = meetingData.date;
            startTimeInput.value = meetingData.startTime;
            endTimeInput.value = meetingData.endTime;
            presidentInput.value = meetingData.president;
            secretaryInput.value = meetingData.secretary;
        }
    });
});
</script>
@endpush
