<?php

namespace App\NativeComponents;

use App\Services\McpClient;
use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;
use Native\Mobile\Events\Scanner\CodeScanned;
use Native\Mobile\Facades\Scanner;
use Native\Mobile\Facades\SecureStorage;

class Home extends NativeComponent
{
    public ?string $error = null;

    public function render(): View
    {
        return view('native.home', $this->viewData());
    }

    /**
     * Abre a câmera para escanear o QR de conexão do minerouter.
     */
    public function scanQr(): void
    {
        Scanner::scan()
            ->prompt('Escaneie o QR do minerouter')
            ->formats(['qr'])
            ->codeScanned(function (CodeScanned $event) {
                $this->applyConnection($event->data);
            })
            ->scannerCancelled(fn () => $this->error = null)
            ->scan();
    }

    private function applyConnection(string $payload): void
    {
        $connection = $this->parseConnection($payload);

        if ($connection === null) {
            $this->error = 'QR não reconhecido. Gere o QR com `minerouter remote`.';
            return;
        }

        SecureStorage::set('minerouter.url', $connection['url']);
        SecureStorage::set('minerouter.token', $connection['token']);
        $this->error = null;
    }

    /**
     * Lê `minerouter://connect?url=...&token=...`.
     *
     * @return array{url: string, token: string}|null
     */
    private function parseConnection(string $payload): ?array
    {
        if (! str_starts_with($payload, 'minerouter://connect?')) {
            return null;
        }

        parse_str(substr($payload, strlen('minerouter://connect?')), $params);

        if (empty($params['url']) || empty($params['token'])) {
            return null;
        }

        return ['url' => (string) $params['url'], 'token' => (string) $params['token']];
    }

    /**
     * Credenciais: o que o QR salvou no SecureStorage, com fallback no .env.
     *
     * @return array{0: string, 1: string}
     */
    private function credentials(): array
    {
        $url = SecureStorage::get('minerouter.url') ?? (string) config('minerouter.url');
        $token = SecureStorage::get('minerouter.token') ?? (string) config('minerouter.token');

        return [$url, $token];
    }

    /**
     * @return array{devices: array<int, array<string, mixed>>, error: ?string, configured: bool}
     */
    private function viewData(): array
    {
        [$url, $token] = $this->credentials();

        if ($url === '' || $token === '') {
            return ['devices' => [], 'error' => null, 'configured' => false];
        }

        try {
            $client = new McpClient($url, $token);
            $client->connect();

            return ['devices' => $client->listDevices(), 'error' => null, 'configured' => true];
        } catch (\Throwable $e) {
            return ['devices' => [], 'error' => 'Sem conexão: '.$e->getMessage(), 'configured' => true];
        }
    }
}
