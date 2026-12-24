<column
    ref="screen"
    fill
    class="safe-area bg-theme-background px-4 py-4"
>
    <text ref="title" class="text-xl font-bold text-theme-on-surface">
        minerouter
    </text>
    <text ref="subtitle" class="mb-4 text-sm text-theme-on-surface-variant">
        Aparelhos na rede
    </text>

    <row
        ref="scan"
        a11y-label="Escanear QR"
        a11y-hint="Abre a câmera para ler o QR de conexão"
        class="mb-4 w-full items-center gap-3 rounded-lg border border-theme-outline bg-theme-surface px-4 py-[14]"
        @press="scanQr"
    >
        <icon name="qrcode" class="text-theme-on-surface" :size="20" />
        <text class="flex-1 text-sm text-theme-on-surface">
            Escaneie o QR do minerouter
        </text>
    </row>

    @if (! $configured)
        <text ref="empty" class="text-sm text-theme-on-surface-variant">
            Sem conexão configurada. Escaneie o QR do servidor (minerouter remote).
        </text>
    @elseif ($error !== null)
        <text ref="error" class="text-sm text-theme-error">
            {{ $error }}
        </text>
    @elseif (count($devices) === 0)
        <text ref="empty" class="text-sm text-theme-on-surface-variant">
            Nenhum aparelho encontrado.
        </text>
    @else
        @foreach ($devices as $device)
            <row
                ref="device-{{ $loop->index }}"
                class="mb-2 w-full items-center gap-3 rounded-lg bg-theme-surface px-4 py-3"
            >
                <column class="flex-1">
                    <text class="text-sm font-semibold text-theme-on-surface">
                        {{ $device['name'] }}
                    </text>
                    <text class="text-xs text-theme-on-surface-variant">
                        {{ $device['mac'] }}
                    </text>
                </column>
                <text class="text-xs text-theme-on-surface-variant">
                    {{ $device['vendor'] ?? '' }}
                </text>
            </row>
        @endforeach
    @endif
</column>
