<?php

namespace App\NativeComponents;

use App\Services\McpClient;
use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

class Home extends NativeComponent
{
    public function render(): View
    {
        return view('native.home', $this->data());
    }

    /**
     * Busca os aparelhos da rede no servidor remoto do minerouter.
     *
     * @return array{devices: array<int, array<string, mixed>>, error: ?string}
     */
    private function data(): array
    {
        $url = (string) config('minerouter.url');
        $token = (string) config('minerouter.token');

        if ($url === '' || $token === '') {
            return ['devices' => [], 'error' => 'Configure MINEROUTER_URL e MINEROUTER_TOKEN no .env do app.'];
        }

        try {
            $client = new McpClient($url, $token);
            $client->connect();

            return ['devices' => $client->listDevices(), 'error' => null];
        } catch (\Throwable $e) {
            return ['devices' => [], 'error' => 'Sem conexão: '.$e->getMessage()];
        }
    }
}
