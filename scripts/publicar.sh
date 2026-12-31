#!/usr/bin/env bash
# Publica no site o tema que está na main do GitHub.
#
#   scripts/publicar.sh         mostra o que vai mudar e pede confirmação
#   scripts/publicar.sh --sim   publica sem perguntar
#
# Faz backup, envia o tema e testa o site. Se algo falhar, volta para a versão anterior.
# O endereço do servidor fica no .env (PUBLICAR_SSH e PUBLICAR_PASTA).
set -euo pipefail
cd "$(dirname "${BASH_SOURCE[0]}")/.."

erro() {
	printf '\n✖ %s\n' "$1" >&2
	exit 1
}

# Lê só a variável pedida: o .env também tem senhas, que não são usadas aqui.
config() {
	local valor=${!1:-}
	[ -n "$valor" ] || valor=$(sed -n "s/^$1=//p" .env 2>/dev/null | tail -n 1)
	printf '%s' "$valor"
}

SERVIDOR=$(config PUBLICAR_SSH)
PASTA=$(config PUBLICAR_PASTA)
URL=$(config PUBLICAR_URL)
URL=${URL:-https://pragmatico.dev}
[ -n "$SERVIDOR" ] && [ -n "$PASTA" ] || erro 'preencha PUBLICAR_SSH e PUBLICAR_PASTA no .env.'
[[ $PASTA =~ ^/[A-Za-z0-9._/-]+$ ]] || erro 'PUBLICAR_PASTA deve ser um caminho completo e sem espaços.'

# Executa no servidor os comandos recebidos pela entrada padrão.
no_servidor() {
	ssh -o BatchMode=yes -o ConnectTimeout=10 "$SERVIDOR" "PASTA='$PASTA' bash -euo pipefail -s"
}

# Copia uma versão para a pasta do tema e limpa o cache de padrões do WordPress.
# A pasta é atualizada no lugar: ela está montada no container, e trocá-la por outra não teria efeito.
ativar() {
	no_servidor <<-COMANDOS
		rsync -rlt --delete --chmod=D755,F644 "\$PASTA/repo/$1/" "\$PASTA/repo/pragmatico/"
		cd "\$PASTA"
		echo "$2" > repo/COMMIT
		docker compose run --rm -T wpcli wp eval 'wp_get_theme()->delete_pattern_cache();' </dev/null >/dev/null 2>&1
	COMANDOS
}

desfazer() {
	echo '↩ Voltando para a versão anterior'
	ativar anterior "$ATUAL" || erro "$1 A volta para a versão anterior também falhou: confira o site. Ela está em $PASTA/repo/anterior, no servidor."
	erro "$1 O site voltou para ${ATUAL:0:7}."
}

testar() {
	local caminho codigo
	for caminho in / /posts/ '/?s=php'; do
		codigo=$(curl -s -m 20 -o /dev/null -w '%{http_code}' "$URL$caminho") || true
		echo "    $codigo $caminho"
		[ "$codigo" = 200 ] || return 1
	done
	# O CSS no ar precisa ser igual ao da main.
	if [ "$(curl -s -m 20 "$URL/wp-content/themes/pragmatico/style.css?v=$NOVO" | sha256sum)" != \
		"$(git show "$NOVO:pragmatico/style.css" | sha256sum)" ]; then
		echo '    o CSS no ar não é o da main'
		return 1
	fi
}

git fetch --quiet origin main || erro 'não foi possível buscar a main no GitHub.'
NOVO=$(git rev-parse origin/main)
ATUAL=$(no_servidor <<<'cat "$PASTA/repo/COMMIT"') || erro 'não foi possível ler a versão atual no servidor.'

if [ "$NOVO" = "$ATUAL" ]; then
	echo "O site já está na versão mais recente (${NOVO:0:7})."
	exit 0
fi

echo "Publicar em $URL: ${ATUAL:0:7} → ${NOVO:0:7}"
if git cat-file -e "$ATUAL^{commit}" 2>/dev/null; then
	git --no-pager log --oneline --no-merges "$ATUAL..$NOVO" -- pragmatico
	git --no-pager diff --stat "$ATUAL" "$NOVO" -- pragmatico
fi
if [ "${1:-}" != '--sim' ]; then
	read -r -p 'Continuar? [s/N] ' resposta || true
	[[ ${resposta:-} =~ ^[sS]$ ]] || erro 'publicação cancelada. Nada mudou.'
fi

echo '1/4 Backup do banco e das imagens'
no_servidor <<<'"$PASTA/backup.sh" </dev/null >/dev/null' || erro 'o backup falhou. Nada mudou.'

echo '2/4 Envio do tema'
git archive "$NOVO" pragmatico | ssh -o BatchMode=yes "$SERVIDOR" \
	"rm -rf '$PASTA/repo/novo' && mkdir -p '$PASTA/repo/novo' && tar -x --strip-components=1 -C '$PASTA/repo/novo'" ||
	erro 'o envio falhou. Nada mudou.'

echo '3/4 Troca da versão'
no_servidor <<<'rsync -rlt --delete "$PASTA/repo/pragmatico/" "$PASTA/repo/anterior/"' ||
	erro 'não foi possível guardar a versão atual. Nada mudou.'
ativar novo "$NOVO" || desfazer 'A troca falhou.'

echo '4/4 Teste do site'
testar || desfazer 'O site não passou no teste.'

printf '\n✔ Publicado: %s (%s)\n' "$URL" "${NOVO:0:7}"
