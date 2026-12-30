# Revisão da distribuição (30/12/2026)

## Origem e comparação

O serviço local é krayin-crm, imagem krayin-local:installed (ID f84dcc42816f…), porta 127.0.0.1:3000 para 80. Código em /var/www/html/laravel-crm. Sem metadados Git no contêiner. Não é possível atribuir-lhe um commit exato. Os volumes existentes são krayin_mysql_data e krayin_storage; não foram modificados por esta revisão.

HEAD e main remoto consultado: 58dc667bb5d5c4d3ed758d4dd63419deb13182c8. A árvore local estava limpa antes desta preparação.

Comparação SHA-256 de app, packages, routes, config, database, resources e public (excluindo public/build e public/storage), mais composer.json, composer.lock, package.json, vite.config.js, artisan e bootstrap/app.php: sete arquivos diferentes. Vendor, node_modules, cache, env e storage não são código de distribuição e não foram copiados.

- UserSeeder.php: runtime usa credencial fixa de exemplo; distribuição recebe senha por ambiente.
- Installer.php: runtime contém senha padrão e a imprime; distribuição remove esse comportamento.
- installer/index.blade.php: e-mail padrão antigo no runtime.
- EmailController.php: runtime usa nome da última mensagem; distribuição contém correção para nome estável.
- config/app.php: fallback de fuso antigo no runtime; distribuição usa São Paulo.
- vite.config.js e packages/Webkul/Admin/vite.config.js: configuração de nomes de assets e URLs difere.

As diferenças não representam funcionalidades novas exclusivas do runtime. Foram preservadas as correções mais recentes do repositório. Os assets administrativos compilados já estão versionados; o build raiz não recompila o pacote Admin. Alterações futuras nesse pacote exigem seu próprio build.

## Dados e segredos

A instalação local contém contatos, leads, mensagens, dados de usuário, conexão Evolution e arquivos operacionais. Há configuração de ambiente e chave de API criptografada no banco. Esses dados e segredos não integram a distribuição; nenhum valor é reproduzido neste relatório.

Nenhum dump, banco SQLite ou .env está rastreado. Busca por padrões de chaves privadas, tokens GitHub e chaves AWS nos arquivos rastreados não encontrou correspondências; isso é uma inspeção por padrões, não garantia universal. .dockerignore passou a excluir dumps, backups, chaves e caches PHP locais.

## Preparação

- compose.coolify.yaml: app + MySQL privado, sem porta fixa no host, volumes persistentes.
- COOLIFY.md: instalação Git/Compose, segredos, atualização e recuperação.
- Dockerfile + package-lock.json: dependências npm fixadas, npm ci.
- .gitignore: permite versionar o lock npm.
- .dockerignore: proteção adicional de contexto de build.

Estrutura do banco distribuída pelas migrations existentes. Não há necessidade de dump real ou novas migrations nesta revisão. Os seeders existentes criam dados estruturais e um administrador. Não executar seeders manualmente em banco existente, pois contêm exclusões.

## Validação

Build inicial completo passou. Em rede isolada kattus-review-net e MySQL 8.4 novo: 80 migrations aplicadas, um administrador padrão com hash validado contra segredo temporário de teste; zero contatos, leads, emails, mensagens e instâncias. Login HTTP redirecionou ao dashboard. Dashboard, inbox, leads e conexões retornaram 200 após reinício do contêiner de teste. .env ausente na imagem. Integrações externas não exercitadas.

Nenhum push, commit ou deploy realizado. Nenhum comando de migração/seed foi executado no banco real.

Build final com npm ci concluído. Imagem kattus-review:final iniciada contra o banco de validação existente: login HTTP 200, 1 usuário e 80 migrations preservados. Apache e sintaxe shell aprovados. Compose Coolify validado com config --quiet. Contêineres de revisão parados ao concluir; imagens e banco de teste permanecem apenas no Docker local. Tags base ainda são móveis, portanto não há garantia de imagem bit a bit idêntica em builds futuros.
