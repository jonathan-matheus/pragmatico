# Pragmatico

Tema de blocos do WordPress para o site [pragmatico.dev](https://pragmatico.dev), portfólio com blog de Jonathan Matheus. O repositório é **público**.

## Estrutura

- `pragmatico/`: o tema. É a única parte que vai para o site.
  - `theme.json`: cores, fontes e tamanhos.
  - `style.css`: só o layout, usando as variáveis do `theme.json`.
  - `patterns/`: textos e seções da página inicial, da lateral e do rodapé.
  - `templates/` e `parts/`: estrutura das páginas.
- `scripts/publicar.sh`: publica o tema no site.
- `tests/`: testes unitários. O WordPress é simulado com o Brain Monkey.
- `wordpress/` e `database/`: ambiente local, fora do Git. Não edite nem apague.

O que é alterado em Aparência > Editor fica só no banco e tem prioridade sobre os arquivos. Para entrar no Git, a mudança precisa ser feita nos arquivos do tema.

## Ambiente

Tudo roda pelo Docker. Não é preciso instalar PHP, Composer nem Node.

Primeira vez em uma máquina:

```bash
cp .env.example .env
docker compose run --rm composer install
docker compose run --rm npm ci
git config core.hooksPath .githooks
docker compose up -d
```

O site abre em http://localhost.

| Para | Comando |
|---|---|
| Lint do PHP | `docker compose run --rm composer lint` |
| Lint do CSS | `docker compose run --rm npm run lint` |
| Testes | `docker compose run --rm composer test` |
| Corrigir o PHP | `docker compose run --rm composer lint:fix` |
| Corrigir o CSS | `docker compose run --rm npm run lint:fix` |

## Fluxo de desenvolvimento: GitHub Flow

A `main` está sempre pronta para publicar. Nada é commitado direto nela.

1. **Atualize a `main` e crie uma branch** com nome curto que descreva a mudança:

   ```bash
   git switch main
   git pull
   git switch -c links-dos-projetos
   ```

2. **Faça commits pequenos**, um assunto por vez. A mensagem é em português e começa com verbo no presente: "Adiciona links dos projetos".
3. **Envie a branch e abra um pull request** para a `main`, dizendo o que mudou, por que e como conferir. Se mudar o visual, inclua capturas em desktop e celular. Para pedir opinião antes de terminar, abra como rascunho.
4. **Espere as verificações.** O GitHub Actions roda os linters e os testes em todo pull request. Se algo falhar, corrija na mesma branch.
5. **Faça o merge** só com as verificações verdes e a revisão concluída. Depois, apague a branch.
6. **Publique** com `scripts/publicar.sh`. O merge não atualiza o site.

Correções urgentes seguem o mesmo caminho.

### Hook de pre-commit

O hook em `.githooks/pre-commit` roda os linters e os testes no conteúdo que será commitado e cancela o commit se algo falhar. Corrija a causa. Não use `--no-verify`.

## Publicação

O pragmatico.dev roda em uma VPS, com WordPress e banco próprios. Para publicar o tema que está na `main`:

```bash
scripts/publicar.sh
```

O script mostra o que vai mudar, pede confirmação, faz backup, envia o tema e testa o site. Se algo falhar, volta sozinho para a versão anterior. Ele publica a `main` do GitHub, e não os arquivos da sua pasta.

Antes da primeira vez, preencha `PUBLICAR_SSH` e `PUBLICAR_PASTA` no `.env`.

- Só o tema é publicado. Posts, páginas e imagens são criados direto no painel do site e não passam pelo Git.
- Para desfazer uma publicação que passou no teste, reverta o pull request no GitHub, faça o merge e publique de novo.

## Regras do código

- PHP segue o padrão do WordPress. Funções começam com `pragmatico_`.
- Nomes, comentários e textos são em português.
- Cores, fontes e tamanhos novos entram no `theme.json`, não soltos no CSS.
- Links internos usam `home_url()`. Não escreva `localhost` nem `pragmatico.dev` fixos nos padrões.
- Ao editar blocos à mão, mantenha o comentário `<!-- wp:... -->` e o HTML de acordo um com o outro. Os testes pegam blocos mal fechados, mas não toda divergência: confira também no editor.
- Mudança de comportamento vem com teste.
- O visual é minimalista. Listas e posts não mostram a imagem destacada, por decisão de projeto.
- Nunca commite senhas, o `.env` ou dados do banco.

## Para agentes de IA

- Trabalhe sempre em uma branch. Não faça commit nem push na `main`.
- Peça autorização antes de fazer merge, publicar no site ou reescrever o histórico já enviado.
- Antes de dizer que terminou, rode os linters e os testes e confira a página em desktop e celular.
