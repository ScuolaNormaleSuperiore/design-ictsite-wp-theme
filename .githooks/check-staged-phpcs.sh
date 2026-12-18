#!/usr/bin/env bash
# Check staged first-party PHP, CSS and SCSS without reading working-tree contents.
set -euo pipefail

repo_root="$(git rev-parse --show-toplevel)"
cd "$repo_root"

if [ ! -f vendor/bin/phpcs ]; then
	echo 'PHPCS is not installed; run composer install before committing.' >&2
	exit 1
fi

failed=0
while IFS= read -r -d '' file; do
	case "$file" in
		*.php|*.css|*.scss) ;;
		*) continue ;;
	esac
	# Keep these exclusions aligned with phpcs.xml.dist: stdin bypasses its path exclusions.
	case "/$file" in
		*/vendor/*|*/node_modules/*|*/build/*|*/dist/*|*/languages/*|*/tests/*|*/SETUP/Docker/*|*/assets/bootstrap-italia/*|*/assets/bootstrap-icons/*|*/assets/css/compiled/*|*/assets/algolia/dis-algolia.*|*/admin/css/jquery-ui.css|*/.agents/*|*/.claude/*|*/.codex/*|*/.codex-tmp/*|*/.composer-cache/*|*/.composer-home/*|*/DEV/*|*/tmp/*|*.min.css|*.min.js|*.map) continue ;;
	esac
	if ! git show ":$file" | php vendor/bin/phpcs --standard=phpcs.xml.dist -n --stdin-path="$file" -; then
		echo "PHPCS failed for staged file: $file" >&2
		failed=1
	fi
done < <(git diff --cached --name-only -z --diff-filter=ACMR)

exit "$failed"
