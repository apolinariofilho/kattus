# Correio: áudio e fotos

O player deve inicializar depois do `app.mount` do Vue no evento `load` e
observar substituições de elementos. Antes disso, os controles podiam ficar
ligados aos elementos removidos pela montagem. O script tem versão na URL para
evitar o reaproveitamento do JavaScript anterior pelo navegador.

Áudios recebidos usam a foto do contato. Enviados usam os metadados da instância,
a mesma origem da foto em Conexões WhatsApp. A busca de contatos normaliza o
número, tenta a variante brasileira com nono dígito quando aplicável e consulta
a foto já armazenada na Evolution pelo JID exato. Resultados negativos expiram
em dois minutos; fotos disponíveis podem continuar restritas pela privacidade
do WhatsApp. Não há alteração de nomes nem migração de dados.

Mensagens encapsuladas como efêmeras também são reconhecidas na tela e no
endpoint de mídia. O endpoint mantém autorização por canal e resposta parcial
HTTP 206 para reprodução e avanço.

Testes isolados, sem banco ou mídia de produção:

```powershell
node tests/Standalone/voice-player.cjs
docker run --rm --entrypoint php -v "${PWD}:/review:ro" kattus-review:final /review/tests/Standalone/conversation-preview.php
docker run --rm --entrypoint php -v "${PWD}:/review:ro" kattus-review:final /review/tests/Standalone/whatsapp-media.php
```

`kattus-review:final` é uma imagem local de revisão com as dependências PHP em
`/var/www/html/vendor`. Os testes PHP usam a árvore atual montada em `/review`.
As respostas externas são simuladas; a mídia é um WAV silencioso gerado no teste.
Os testes JavaScript verificam montagem Vue, novos elementos, reprodução e pausa
em ambas as direções, reprodução exclusiva, avanço, velocidade e falhas visíveis.
Os testes PHP verificam renderização, fotos por direção, encapsulamentos, bytes,
MIME, HTTP 206 e autorização. Ainda é necessário validar com arquivos reais e
cliques no navegador após cada publicação.
