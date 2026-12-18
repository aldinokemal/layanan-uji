#!/bin/bash
# PreToolUse: blokir edit ke file sensitif. Exit 2 = blokir, pesan stderr dikirim ke Claude.
FILE=$(jq -r '.tool_input.file_path // ""')
case "$FILE" in
  *.env.example) exit 0 ;;
  *.env|*.env.*|*/.git/*|*composer.lock)
    echo "Diblokir: $FILE dilindungi. Ubah .env.example atau minta user mengedit sendiri." >&2
    exit 2 ;;
esac
exit 0
