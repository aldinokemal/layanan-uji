#!/bin/bash
# PostToolUse: rapikan file PHP yang baru diedit Claude dengan Pint (formatter bawaan Laravel).
FILE=$(jq -r '.tool_input.file_path // ""')
case "$FILE" in
  *.php) "$CLAUDE_PROJECT_DIR"/vendor/bin/pint "$FILE" >/dev/null 2>&1 ;;
esac
exit 0
