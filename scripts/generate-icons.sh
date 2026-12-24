#!/usr/bin/env bash
# Regenera os ícones do app (ic_launcher*) a partir dos SVGs em resources/images/.
# Rode depois de `php artisan native:install android`, que recria o shell com ícones padrão.
set -euo pipefail

cd "$(dirname "$0")/.."

logo=resources/images/logo.svg
foreground=resources/images/logo-foreground.svg

# densidade -> (tamanho do ícone legado, tamanho do foreground adaptativo)
for spec in "mdpi:48:108" "hdpi:72:162" "xhdpi:96:216" "xxhdpi:144:324" "xxxhdpi:192:432"; do
  d="${spec%%:*}"; rest="${spec#*:}"; legacy="${rest%%:*}"; adaptive="${rest##*:}"
  dir="nativephp/android/app/src/main/res/mipmap-$d"

  rsvg-convert -w "$legacy" -h "$legacy" "$logo" -o "$dir/ic_launcher.png"
  magick "$dir/ic_launcher.png" "$dir/ic_launcher.webp"
  cp "$dir/ic_launcher.webp" "$dir/ic_launcher_round.webp"
  rm "$dir/ic_launcher.png"

  rsvg-convert -w "$adaptive" -h "$adaptive" "$foreground" -o "$dir/ic_launcher_foreground.png"
  magick "$dir/ic_launcher_foreground.png" "$dir/ic_launcher_foreground.webp"
  rm "$dir/ic_launcher_foreground.png"
done

echo "Ícones regenerados em nativephp/android/app/src/main/res/mipmap-*"
