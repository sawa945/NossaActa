<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acta de Reunião - {{ $meetingMinute->meeting_number }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }
        .title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .subtitle {
            font-size: 14px;
            margin-bottom: 5px;
        }
        .section {
            margin-bottom: 20px;
        }
        .section-title {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 10px;
            border-bottom: 1px solid #ccc;
            padding-bottom: 5px;
        }
        .info-row {
            margin-bottom: 8px;
        }
        .label {
            font-weight: bold;
            display: inline-block;
            width: 120px;
        }
        .value {
            display: inline-block;
        }
        .content {
            text-align: justify;
            margin-bottom: 15px;
        }
        .list {
            margin-left: 20px;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
        .signature-section {
            margin-top: 30px;
            display: flex;
            justify-content: space-between;
        }
        .signature-box {
            width: 45%;
            text-align: center;
            border-top: 1px solid #333;
            padding-top: 10px;
        }
        .page-break {
            page-break-before: always;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">ACTA DE REUNIÃO</div>
        <div class="subtitle">{{ $meetingMinute->meeting_number }}</div>
        <div class="subtitle">{{ $meetingMinute->meeting->title ?? 'Reunião' }}</div>
    </div>

    <div class="section">
        <div class="section-title">INFORMAÇÕES GERAIS</div>
        
        <div class="info-row">
            <span class="label">Data:</span>
            <span class="value">{{ \Carbon\Carbon::parse($meetingMinute->meeting_date)->format('d/m/Y') }}</span>
        </div>
        
        <div class="info-row">
            <span class="label">Horário:</span>
            <span class="value">{{ $meetingMinute->start_time }} - {{ $meetingMinute->end_time ?? 'Em andamento' }}</span>
        </div>
        
        <div class="info-row">
            <span class="label">Presidente:</span>
            <span class="value">{{ $meetingMinute->president_name }}</span>
        </div>
        
        @if($meetingMinute->secretary_name)
        <div class="info-row">
            <span class="label">Secretário:</span>
            <span class="value">{{ $meetingMinute->secretary_name }}</span>
        </div>
        @endif
        
        @if($meetingMinute->meeting && $meetingMinute->meeting->location)
        <div class="info-row">
            <span class="label">Local:</span>
            <span class="value">{{ $meetingMinute->meeting->location }}</span>
        </div>
        @endif
    </div>

    @if($meetingMinute->attendees_list)
    <div class="section">
        <div class="section-title">PARTICIPANTES PRESENTES</div>
        <div class="content">
            {!! nl2br(e($meetingMinute->attendees_list)) !!}
        </div>
    </div>
    @endif

    @if($meetingMinute->absentees_list)
    <div class="section">
        <div class="section-title">PARTICIPANTES AUSENTES</div>
        <div class="content">
            {!! nl2br(e($meetingMinute->absentees_list)) !!}
        </div>
    </div>
    @endif

    @if($meetingMinute->agenda_items)
    <div class="section">
        <div class="section-title">PONTOS DA PAUTA</div>
        <div class="content">
            {!! nl2br(e($meetingMinute->agenda_items)) !!}
        </div>
    </div>
    @endif

    @if($meetingMinute->discussions)
    <div class="section">
        <div class="section-title">DISCUSSÕES</div>
        <div class="content">
            {!! nl2br(e($meetingMinute->discussions)) !!}
        </div>
    </div>
    @endif

    @if($meetingMinute->decisions)
    <div class="section">
        <div class="section-title">DECISÕES</div>
        <div class="content">
            {!! nl2br(e($meetingMinute->decisions)) !!}
        </div>
    </div>
    @endif

    @if($meetingMinute->action_items)
    <div class="section">
        <div class="section-title">AÇÕES A SEREM REALIZADAS</div>
        <div class="content">
            {!! nl2br(e($meetingMinute->action_items)) !!}
        </div>
    </div>
    @endif

    @if($meetingMinute->next_meeting)
    <div class="section">
        <div class="section-title">PRÓXIMA REUNIÃO</div>
        <div class="content">
            {!! nl2br(e($meetingMinute->next_meeting)) !!}
        </div>
    </div>
    @endif

    @if($meetingMinute->additional_notes)
    <div class="section">
        <div class="section-title">OBSERVAÇÕES ADICIONAIS</div>
        <div class="content">
            {!! nl2br(e($meetingMinute->additional_notes)) !!}
        </div>
    </div>
    @endif

    <div class="signature-section">
        <div class="signature-box">
            <strong>{{ $meetingMinute->president_name }}</strong><br>
            Presidente
        </div>
        <div class="signature-box">
            <strong>{{ $meetingMinute->secretary_name ?? 'Secretário' }}</strong><br>
            Secretário
        </div>
    </div>

    <div class="footer">
        <p>Documento gerado automaticamente em {{ now()->format('d/m/Y H:i:s') }}</p>
        <p>Status: {{ ucfirst($meetingMinute->status) }}</p>
        @if($meetingMinute->approver)
        <p>Aprovado por: {{ $meetingMinute->approver->name }} em {{ $meetingMinute->approved_at ? \Carbon\Carbon::parse($meetingMinute->approved_at)->format('d/m/Y H:i:s') : 'N/A' }}</p>
        @endif
    </div>
</body>
</html>
