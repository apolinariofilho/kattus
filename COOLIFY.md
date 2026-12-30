# Instalação no Coolify

Crie uma aplicação a partir do seu fork Git, selecione Docker Compose e o arquivo `/compose.coolify.yaml`. O build usa o Dockerfile deste repositório; não cole esse Compose como serviço sem fonte Git, pois ele precisa do contexto de build.

Defina APP_URL com HTTPS e seu domínio; no serviço app configure o mesmo domínio, porta interna 80. MySQL fica na rede privada do Compose, sem porta pública. Os volumes kattus-db e kattus-storage são persistentes e exclusivos do recurso.

Configure como segredos APP_KEY (chave Laravel base64 de 32 bytes), ADMIN_PASSWORD, DB_PASSWORD e DB_ROOT_PASSWORD. ADMIN_EMAIL é admin@admin.com por padrão. Não reutilize segredos da instalação local. O provedor deve manter APP_KEY e as senhas estáveis entre deploys.

O entrypoint aguarda o banco, aplica migrations, executa os seeders apenas quando não há usuários e sincroniza a senha do administrador com ADMIN_PASSWORD. Uma instalação nova contém dados estruturais (permissões, atributos, países, funil, etapas, modelos e workflows padrão), um administrador e nenhum contato, lead, mensagem ou conexão real. Não execute db:seed manualmente num banco existente: os seeders de origem contêm exclusões de tabelas.

Para atualizar, faça backup do MySQL e storage, preserve os volumes, altere a revisão Git e reconstrua. Nunca use down -v na instalação real. Para restaurar, restaure banco e storage do mesmo backup e mantenha APP_KEY original. O dump real não faz parte da distribuição.

Para Docker local use compose.yaml e APP_PORT livre. Para Coolify, compose.coolify.yaml evita publicar uma porta fixa do host. Configure a Evolution API e e-mail pela aplicação após instalar; suas credenciais e mensagens não acompanham a imagem.
