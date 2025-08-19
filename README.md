# Sistema de Atas de Reuniões - Laravel

Um sistema completo para geração automática de atas de reuniões usando Laravel e Inteligência Artificial.

## Funcionalidades

### 🎯 Principais Recursos
- **Criação de Reuniões**: Suporte para reuniões presenciais, online e híbridas
- **Geração Automática de Atas**: Usando IA para criar atas baseadas em informações da reunião
- **Transcrição de Áudio**: Conversão automática de áudio para texto usando OpenAI Whisper
- **Integração com Plataformas**: Zoom, Google Meet, Microsoft Teams, etc.
- **Geração de PDF**: Exportação das atas em formato PDF
- **Gestão de Participantes**: Controle de presença e ausência
- **Workflow de Aprovação**: Sistema de revisão e aprovação de atas

### 🤖 Recursos de IA
- Transcrição automática de áudio
- Geração de conteúdo estruturado
- Extração de discussões, decisões e itens de ação
- Análise inteligente de transcrições

## Requisitos do Sistema

- PHP 8.2 ou superior
- Composer
- Laravel 12.x
- SQLite (ou MySQL/PostgreSQL)
- Chave da API OpenAI

## Instalação

### 1. Clone o repositório
```bash
git clone <repository-url>
cd meeting-minutes-generator
```

### 2. Instale as dependências
```bash
composer install
```

### 3. Configure o ambiente
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Configure a API do OpenAI
Edite o arquivo `.env` e adicione sua chave da API:
```env
OPENAI_API_KEY=sua_chave_api_aqui
```

### 5. Configure o banco de dados
```bash
php artisan migrate
```

### 6. Configure o storage
```bash
php artisan storage:link
```

### 7. Inicie o servidor
```bash
php artisan serve
```

## Configuração da API OpenAI

1. Acesse [OpenAI Platform](https://platform.openai.com/)
2. Crie uma conta ou faça login
3. Vá para "API Keys" e crie uma nova chave
4. Copie a chave e adicione ao arquivo `.env`:
   ```env
   OPENAI_API_KEY=sk-...
   ```

## Como Usar

### 1. Criar uma Reunião

1. Acesse `/meetings/create`
2. Preencha as informações da reunião:
   - Título e descrição
   - Data e horário
   - Tipo de reunião (presencial/online/híbrida)
   - Plataforma (Zoom, Google Meet, etc.)
   - Presidente e secretário
   - Agenda e objetivos
   - Participantes

### 2. Upload de Áudio (Opcional)

1. Durante a criação ou edição da reunião
2. Faça upload do arquivo de áudio da reunião
3. Formatos suportados: MP3, WAV, M4A
4. Tamanho máximo: 10MB

### 3. Gerar Ata Automaticamente

1. Acesse a página da reunião
2. Clique em "Gerar Ata Automaticamente"
3. O sistema irá:
   - Transcrever o áudio (se fornecido)
   - Gerar conteúdo estruturado usando IA
   - Criar a ata com todas as seções

### 4. Editar e Aprovar Ata

1. Acesse a ata gerada
2. Edite o conteúdo conforme necessário
3. Aprove a ata
4. Gere o PDF final

## Estrutura do Banco de Dados

### Tabelas Principais

#### `meetings`
- Informações básicas da reunião
- Tipo, plataforma, horários
- Caminho para arquivo de áudio
- Status da reunião

#### `meeting_minutes`
- Conteúdo da ata
- Método de geração (manual/IA)
- Status de aprovação
- Caminho para PDF

#### `participants`
- Lista de participantes
- Status de presença
- Informações de contato

## API Endpoints

### Reuniões
- `GET /meetings` - Listar reuniões
- `POST /meetings` - Criar reunião
- `GET /meetings/{id}` - Ver reunião
- `PUT /meetings/{id}` - Atualizar reunião
- `DELETE /meetings/{id}` - Excluir reunião
- `POST /meetings/{id}/generate-minutes` - Gerar ata
- `POST /meetings/{id}/start` - Iniciar reunião
- `POST /meetings/{id}/end` - Finalizar reunião

### Atas
- `GET /meeting-minutes` - Listar atas
- `POST /meeting-minutes` - Criar ata manual
- `GET /meeting-minutes/{id}` - Ver ata
- `PUT /meeting-minutes/{id}` - Atualizar ata
- `DELETE /meeting-minutes/{id}` - Excluir ata
- `POST /meeting-minutes/{id}/approve` - Aprovar ata
- `POST /meeting-minutes/{id}/finalize` - Finalizar ata
- `GET /meeting-minutes/{id}/generate-pdf` - Gerar PDF
- `GET /meeting-minutes/{id}/view-pdf` - Visualizar PDF

## Integração com Plataformas

### Zoom
- Extração automática de transcrições
- Importação de participantes
- Sincronização de horários

### Google Meet
- Integração com Google Calendar
- Transcrições automáticas
- Exportação de participantes

### Microsoft Teams
- Sincronização com Outlook
- Transcrições via Microsoft Graph
- Integração com SharePoint

## Personalização

### Templates de Ata
Edite os arquivos de view em `resources/views/meeting-minutes/` para personalizar o layout das atas.

### Prompts de IA
Modifique os prompts no `MeetingMinuteGenerationService` para ajustar o comportamento da IA.

### Configurações de PDF
Ajuste as configurações do DOMPDF no arquivo de configuração.

## Troubleshooting

### Problemas Comuns

1. **Erro de API OpenAI**
   - Verifique se a chave da API está correta
   - Confirme se tem créditos suficientes na conta

2. **Erro de Upload de Arquivo**
   - Verifique as permissões da pasta storage
   - Confirme o tamanho máximo do arquivo

3. **Erro de Geração de PDF**
   - Instale as dependências do DOMPDF
   - Verifique as configurações de fontes

## Contribuição

1. Fork o projeto
2. Crie uma branch para sua feature
3. Commit suas mudanças
4. Push para a branch
5. Abra um Pull Request

## Licença

Este projeto está licenciado sob a MIT License.

## Suporte

Para suporte, entre em contato através de:
- Email: suporte@exemplo.com
- Issues do GitHub
- Documentação: [link-da-documentacao]

## Roadmap

### Próximas Funcionalidades
- [ ] Integração com mais plataformas
- [ ] Reconhecimento de voz em tempo real
- [ ] Análise de sentimento das discussões
- [ ] Dashboard avançado com métricas
- [ ] API REST completa
- [ ] Aplicativo mobile
- [ ] Integração com sistemas de gestão
- [ ] Backup automático na nuvem
- [ ] Sistema de notificações
- [ ] Relatórios avançados
