Consulte [COOLIFY.md](COOLIFY.md) para o procedimento automatizado atual e [DISTRIBUTION-REVIEW.md](DISTRIBUTION-REVIEW.md) para a comparação com a instalação local. No Compose, não é necessário acessar o instalador nem executar seeders manualmente.

# Kattus CRM — deploy e recuperação

## Segredos e dados

- Nunca versionar `.env`, senhas, chaves Evolution, banco, `storage/`, mídia ou backups.
- `ADMIN_EMAIL` é `admin@admin.com` por padrão. Defina `ADMIN_PASSWORD` como segredo obrigatório do ambiente de deploy; não use valor de exemplo.
- No Docker, `ADMIN_PASSWORD` é a senha efetiva do administrador: o início do contêiner sincroniza o hash no banco sem registrar nem exibir o segredo. Se a senha for alterada pela interface, atualize também o segredo do deploy antes do próximo reinício.
- Cada instalação começa com banco novo. Rode as migrations e os seeders oficiais: eles criam as tabelas, papéis, funil inicial e somente o administrador, sem contatos, leads ou mensagens de exemplo.
- Persistir `storage/` e o volume MySQL fora da imagem. Atualizar a imagem nunca deve apagar esses volumes.

## Instalação nova

1. Configure `APP_KEY`, `APP_URL`, `DB_*`, `ADMIN_EMAIL` e `ADMIN_PASSWORD` como segredos/variáveis no provedor.
2. Crie um banco vazio e execute `composer install --no-dev --optimize-autoloader` na imagem.
3. Rode `php artisan key:generate --force` apenas na primeira instalação, `php artisan migrate --force` e `php artisan db:seed --force`.
4. Acesse o instalador e informe `admin@admin.com` e a senha fornecida no deploy. Nunca grave a senha em Dockerfile, compose versionado ou documentação.
5. Rode `php artisan storage:link` e `php artisan optimize`.

## Atualizações

- Faça backup do banco e de `storage/` antes de atualizar.
- Construa imagem pelo commit, implante e rode `php artisan migrate --force`, depois `php artisan optimize:clear` e `php artisan optimize`.
- Fora do Docker Compose, execute `php infra/sync-admin.php` após as migrações para aplicar a senha definida no ambiente sem apagar os demais dados.
- Não recrie nem zere volumes persistentes em atualização. A rotina de instalação nova é separada da rotina de deploy.

## Limites e desempenho incluídos

- Uploads do inbox: limite de aplicação de 100 MiB. O PHP também precisa aceitar `upload_max_filesize=100M` e `post_max_size=110M` (`public/.user.ini`).
- Inbox carrega no máximo mil mensagens de prévia e não lê o JSON de mídia/base64 nessa lista. A conversa aberta lê seu histórico paginado/limitado.
- Sincronização por polling é limitada por instância a uma chamada Evolution por minuto, evitando chamadas repetidas em cada visita e no ciclo de 12 segundos.
- Horários usam `America/Sao_Paulo`.
- A barra inferior móvel oferece Painel, Correio, Leads, Contatos e Menu; o menu lateral continua disponível.

## Observação de manutenção

Este repositório deve receber o código-fonte do CRM e as migrações versionadas. Não importar volumes ou conteúdo de `storage/` para o Git. Configuração de chaves e senha é feita somente no ambiente de deploy.

## Validação da imagem — v1.0.1

Build completo executado com sucesso usando `docker build -t kattus-crm:1.0 .`.
A imagem foi verificada com Laravel 10.48.20, validação da configuração Apache e sintaxe do entrypoint.
O Dockerfile inclui a extensão PHP calendar, prepara cache/storage e normaliza o entrypoint para Linux.
Esta verificação não inclui uma instalação completa em banco novo nem testes das integrações externas.

## Validação da instalação — v1.0.2

Teste isolado com MySQL 8.4 e volumes de validação próprios. Corrigidas a migração inicial de evolution_settings e a checagem de usuários no entrypoint, que pulava os seeders.
Confirmados: migrações e seeders concluídos; exatamente admin@admin.com; senha fornecida pelo ambiente válida; zero contatos, leads, mensagens e instâncias; login por HTTP seguido de dashboard, inbox, leads e conexões com HTTP 200. Reinicialização e recriação do container preservaram o administrador e o banco.
Integrações externas (WhatsApp e e-mail) dependem de credenciais e não foram exercitadas neste teste.

## Verificações adicionais — v1.0.3

- Sintaxe PHP: 550 arquivos verificados sem erros.
- Cache Blade: 289 templates compilados e PHP gerado validado sem erros.
- Sintaxe JavaScript: 46 arquivos compilados verificados com node --check sem erros.
- Corrigida a pasta de views do módulo Core, ausente no Git por estar vazia; a ausência interrompia php artisan view:cache.
- Build completo da imagem kattus-crm:1.0.3 concluído; cache Blade repetido dentro da imagem final.
Essas verificações complementam o teste de instalação, login e persistência da v1.0.2. Não cobrem interação visual no navegador nem envio/recebimento por serviços externos.

## Instalação manual (sem Docker)

Use PHP 8.2 com bcmath, calendar, exif, gd, intl, pdo_mysql e zip; Composer 2, Node 20 e MySQL 8.4. Instale numa pasta nova, copie .env.example para .env e configure o banco vazio, URL, APP_KEY e ADMIN_PASSWORD. Ajuste DB_HOST para seu servidor MySQL. Nunca use credenciais de exemplo em produção.

Execute composer install --no-dev --prefer-dist --optimize-autoloader, npm ci e npm run build. Na primeira instalação gere APP_KEY com php artisan key:generate (somente se ainda vazia); execute php artisan migrate --force, php artisan db:seed --force e php infra/sync-admin.php. Crie storage/installed, execute php artisan storage:link e php artisan optimize. Configure Apache com rewrite, DocumentRoot apontando para public e permissão de escrita apenas em storage e bootstrap/cache. Não execute db:seed em atualizações. Preserve APP_KEY, banco e storage.

Os assets administrativos compilados acompanham o repositório. O npm run build da raiz recompila apenas os assets da raiz; mudanças nos fontes do pacote Admin exigem executar também o build desse pacote.
