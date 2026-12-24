<?php

return [
    // Endereço do servidor remoto do minerouter. Ex.: http://100.101.102.103:4000
    // (a interface do túnel Tailscale/WireGuard). Não exponha porta na internet.
    'url' => env('MINEROUTER_URL', ''),

    // Token de acesso (Authorization: Bearer), gerado por `minerouter remote`.
    'token' => env('MINEROUTER_TOKEN', ''),
];
