<?php

namespace App\Services;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

/**
 * Cliente MCP (streamable HTTP) para falar com o servidor `minerouter remote`.
 *
 * Implementa o mínimo do protocolo MCP: initialize, notificação de inicialização
 * e tools/call. Cada POST é JSON-RPC sobre HTTP, com o token em Authorization.
 */
class McpClient
{
    private int $nextId = 1;

    private ?string $sessionId = null;

    public function __construct(
        private readonly string $baseUrl,
        private readonly string $token,
    ) {}

    /**
     * Faz o handshake e guarda o id de sessão para as chamadas seguintes.
     */
    public function connect(): void
    {
        $response = $this->post('initialize', [
            'protocolVersion' => '2025-06-18',
            'capabilities' => new \stdClass(),
            'clientInfo' => ['name' => 'minerouter-app', 'version' => '0.1.0'],
        ]);

        $this->captureSession($response);

        // Notificação: o cliente terminou de inicializar.
        $this->post('notifications/initialized');
    }

    /**
     * Chama uma ferramenta e devolve o resultado estruturado (já decodificado).
     *
     * @return array<mixed>
     */
    public function callTool(string $name, array $arguments = []): array
    {
        $response = $this->post('tools/call', ['name' => $name, 'arguments' => $arguments]);
        $this->captureSession($response);

        $body = $response->json();

        // O minerouter responde `CallToolResult::structured`: content[0].text é um JSON.
        $text = $body['result']['content'][0]['text'] ?? '';

        return json_decode($text, true) ?? [];
    }

    /**
     * Lista os aparelhos da rede (ferramenta list_devices do minerouter).
     *
     * @return array<int, array<string, mixed>>
     */
    public function listDevices(bool $onlineOnly = false): array
    {
        $result = $this->callTool('list_devices', ['online_only' => $onlineOnly]);

        return $result['devices'] ?? [];
    }

    private function post(string $method, array $params = []): Response
    {
        $payload = [
            'jsonrpc' => '2.0',
            'method' => $method,
        ];

        if ($method !== 'notifications/initialized') {
            $payload['id'] = $this->nextId++;
            $payload['params'] = $params;
        }

        $request = Http::withToken($this->token)
            ->withHeaders(['Accept' => 'application/json'])
            ->timeout(15);

        if ($this->sessionId !== null) {
            $request->withHeaders(['Mcp-Session-Id' => $this->sessionId]);
        }

        return $request->post(rtrim($this->baseUrl, '/').'/mcp', $payload);
    }

    private function captureSession(Response $response): void
    {
        $id = $response->header('Mcp-Session-Id');
        if (is_string($id) && $id !== '') {
            $this->sessionId = $id;
        }
    }
}
