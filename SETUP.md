# Configuração do Sistema de Atas de Reuniões

## Passos para Configuração

### 1. Configurar o arquivo .env

Edite o arquivo `.env` e adicione as seguintes linhas no final:

```env
# OpenAI Configuration
OPENAI_API_KEY=sua_chave_api_aqui

# Filesystem Configuration
FILESYSTEM_DISK=public
```

### 2. Obter Chave da API OpenAI

1. Acesse [OpenAI Platform](https://platform.openai.com/)
2. Crie uma conta ou faça login
3. Vá para "API Keys" e crie uma nova chave
4. Copie a chave e substitua `sua_chave_api_aqui` no arquivo .env

### 3. Configurar Storage

Execute os seguintes comandos:

```bash
php artisan storage:link
mkdir storage\app\public\meetings\audio
mkdir storage\app\public\meeting-minutes
```

### 4. Executar Migrações

```bash
php artisan migrate
```

### 5. Iniciar o Servidor

```bash
php artisan serve
```

## Estrutura do Projeto

### Modelos Criados
- `Meeting` - Gerencia reuniões
- `MeetingMinute` - Gerencia atas
- `Participant` - Gerencia participantes

### Controllers Criados
- `MeetingController` - CRUD de reuniões
- `MeetingMinuteController` - CRUD de atas
- `ParticipantController` - CRUD de participantes

### Services Criados
- `MeetingMinuteGenerationService` - Geração automática de atas usando IA

### Rotas Configuradas
- `/meetings` - Gestão de reuniões
- `/meeting-minutes` - Gestão de atas
- `/participants` - Gestão de participantes
- `/dashboard` - Dashboard principal

## Funcionalidades Implementadas

### ✅ Concluído
- [x] Estrutura do banco de dados
- [x] Modelos Eloquent com relacionamentos
- [x] Controllers com validação
- [x] Service para geração automática de atas
- [x] Integração com OpenAI
- [x] Geração de PDF
- [x] Upload de arquivos de áudio
- [x] Sistema de rotas
- [x] Configuração básica

### 🔄 Próximos Passos
- [ ] Criar views (templates)
- [ ] Implementar autenticação
- [ ] Criar dashboard
- [ ] Adicionar validações avançadas
- [ ] Implementar testes
- [ ] Criar documentação da API

## Como Usar

### 1. Criar Reunião
- Acesse `/meetings/create`
- Preencha as informações
- Faça upload do áudio (opcional)
- Salve a reunião

### 2. Gerar Ata
- Acesse a reunião criada
- Clique em "Gerar Ata Automaticamente"
- O sistema irá transcrever o áudio e gerar a ata

### 3. Editar e Aprovar
- Acesse a ata gerada
- Edite conforme necessário
- Aprove a ata
- Gere o PDF

## Troubleshooting

### Problema: Erro de API OpenAI
**Solução**: Verifique se a chave da API está correta no arquivo .env

### Problema: Erro de upload de arquivo
**Solução**: Verifique se as pastas de storage foram criadas corretamente

### Problema: Erro de geração de PDF
**Solução**: Verifique se o DOMPDF está configurado corretamente

## Suporte

Para dúvidas ou problemas, consulte:
1. README.md - Documentação completa
2. Issues do GitHub
3. Documentação do Laravel
