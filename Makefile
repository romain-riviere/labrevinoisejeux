# Raccourcis pour les scripts du thème (voir README.md).
.PHONY: aide lint compat test test-74 test-83 verifier build site patch minor major

aide:
	@echo "make lint       syntaxe PHP/JS, en-tête, repères du jeu"
	@echo "make compat     aucun type de contenu / champ / réglage retiré depuis la version en production"
	@echo "make test       répétition de la mise à jour dans WordPress (PHP 7.4 et 8.3)"
	@echo "make verifier   lint + compat + test"
	@echo "make site       WordPress local avec le thème actuel, laissé démarré (admin / admin)"
	@echo "make build      fabrique dist/brevinoise.zip et l'annonce de mise à jour"
	@echo "make patch|minor|major   change la version du thème"
	@echo "publier         make patch|minor|major, fusionner dans main, puis git tag vX.Y.Z && git push origin vX.Y.Z"
	@echo "                (GitHub Actions vérifie tout et publie la release : .github/workflows/release.yml)"

lint:
	@scripts/lint.sh

compat:
	@scripts/compat.sh

test: test-74 test-83

test-74:
	@scripts/test-wp.sh --php 7.4

test-83:
	@scripts/test-wp.sh --php 8.3

verifier: lint compat test

site:
	@scripts/test-wp.sh --php 8.3 --garder

build:
	@scripts/build.sh

patch minor major:
	@scripts/version.sh $@
