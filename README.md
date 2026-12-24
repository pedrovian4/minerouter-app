# minerouter-app

![minerouter](docs/logo.png)

App móvel (NativePHP/Laravel) para acessar o minerouter pelo celular. Conecta no servidor
remoto do minerouter (`minerouter remote`, MCP over HTTP) e mostra os aparelhos da rede.

## Como funciona

```
Celular (este app) ──HTTPS/túnel──▶ Computador rodando `minerouter remote` ──▶ roteador/rede
```

O app fala o protocolo MCP (streamable HTTP) com o servidor, autenticando por
`Authorization: Bearer <token>`. O transporte criptografado fica por conta de um túnel
(Tailscale/WireGuard), conforme `workspace/10-acesso-remoto.md` do minerouter.

## Configuração

O jeito mais fácil é escanear o **QR code** que o minerouter imprime:

```bash
minerouter remote   # já detecta o IP da rede e imprime um QR de conexão
```

No app, toque em "Escaneie o QR do minerouter". A URL e o token são salvos no SecureStorage
do aparelho, sem digitar nada e sem `.env`.

Também dá para configurar pelo `.env` (fallback):

```env
MINEROUTER_URL=http://100.101.102.103:4000   # a interface do túnel
MINEROUTER_TOKEN=seu-token                    # gerado por `minerouter remote`
```

Nunca exponha a porta do minerouter direto na internet: o alvo deve estar dentro do túnel.

## Rodar

Sem Android Studio, dá para rodar no aparelho via **Jump** (build na nuvem + QR code):

```bash
composer install
php artisan native:jump
```

Com Android Studio configurado (ver [Environment Setup](https://nativephp.com/docs/mobile/4/getting-started/environment-setup)):

```bash
composer install
php artisan native:install
php artisan native:run
```

## Estrutura

- `app/Services/McpClient.php` — cliente MCP (initialize + tools/call) sobre HTTP.
- `app/NativeComponents/Home.php` — tela de aparelhos.
- `resources/views/native/home.blade.php` — UI (componentes EDGE).
- `config/minerouter.php` — URL e token (vêm do `.env`).

## Status

- Lista os aparelhos (`list_devices`) e configura a conexão escaneando o QR (sem `.env`).
- Próximos passos: ações (bloquear, ping), filtro/busca, e as demais ferramentas do minerouter.
