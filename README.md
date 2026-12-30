# Kattus CRM

CRM Kattus baseado em Krayin CRM com inbox multicanal, WhatsApp via Evolution API, contatos, leads, funil, atividades, produtos, cotações, personalização visual e interface adaptada para celular.

## Instalação rápida no Windows

Requer Docker Desktop. No PowerShell, dentro da pasta do projeto:

```powershell
.\install.ps1
```

O instalador pede a senha de `admin@admin.com`, grava os segredos apenas em `.env` (ignorado pelo Git) e executa `docker compose up -d --build`. O primeiro boot cria um banco novo e o administrador; os próximos deploys preservam banco e arquivos e executam apenas as migrações.

Para atualizar um ambiente existente:

```powershell
.\install.ps1 -Update
```

A senha não deve ser informada no terminal como argumento, colocada no compose ou commitada. Em servidores, cadastre os valores de `.env.example` como variáveis/segredos do provedor.

## Deploy e operação

Consulte [DEPLOY.md](DEPLOY.md) para instalação limpa, atualização, backup, limites de upload, persistência e configuração dos segredos.

- `Dockerfile`: imagem de produção, assets e dependências PHP.
- `compose.yaml`: serviços da aplicação e MySQL com volumes persistentes.
- `install.ps1`: instalador e atualizador por terminal.
- `public/.user.ini`: limite PHP de 100 MiB por arquivo.

## Dados

Uma instalação nova não contém leads, contatos, conversas ou mensagens fictícias. Os seeders criam somente dados básicos do CRM (perfis, campos e funil) e o usuário `admin@admin.com`. Defina `ADMIN_PASSWORD` no deploy. A imagem e este repositório não armazenam credenciais, banco nem mídia de usuário.

## Opções de instalação

A instalação normal por Docker continua disponível em compose.yaml e install.ps1. Para instalação manual PHP/Apache/MySQL, consulte DEPLOY.md. Para Coolify com aplicação e banco no mesmo recurso, use [COOLIFY.md](COOLIFY.md) e compose.coolify.yaml a partir da fonte Git deste repositório.
