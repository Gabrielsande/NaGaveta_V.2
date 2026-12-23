# Na Gaveta

1. Importe `jogo_futebol.sql` no MySQL/MariaDB (banco `jogo_futebol`).
2. Ajuste a conexão em `db.local.php` (host, banco, usuario, senha) se não for root sem senha.
3. Coloque esta pasta no servidor (ex.: htdocs/NaGaveta) e abra `index.php`.
4. Cadastre-se, entre, escolha o Modo Carreira e um clube.

Novos endpoints: carreira/criar, carreira/atual, escalacao/obter, escalacao/salvar,
copa/listar, copa/simular, agenda/simular.

## Série B + Copa do Brasil com 32 clubes
Importe no banco `jogo_futebol` (pode rodar de novo sem problema):
1. `SQL/migracao_serie_b.sql` – adiciona a coluna `divisao`, os 20 clubes da Série B e os elencos.
2. `SQL/migracao_copa_32.sql` – novas fases da copa (16 avos, oitavas, quartas, semifinal e final).
A Copa do Brasil reúne os 32 clubes (Série A + Série B) e vai dos 16 avos de final até a final; o campeonato de pontos corridos é disputado só entre os clubes da divisão do seu clube.


## Atualização da Copa do Brasil (chaveamento geral)

Para atualizar um banco já existente, faça backup e execute no phpMyAdmin, nesta ordem, se ainda não tiver aplicado:

1. `SQL/migracao_copa_32.sql` (caso o campo `copa_confrontos.fase` ainda não aceite `PRIMEIRA` e `OITAVAS`).
2. `SQL/migracao_copa_chaveamento.sql` (adiciona, se necessário, o marcador de clubes com vaga direta no formato de 12 participantes).

Em uma instalação nova que importe o arquivo `SQL/jogo_futebol.sql` atualizado, não é necessário executar a migração da coluna `isento_primeira`.

A nova interface monta o chaveamento completo até a final. No banco de demonstração com 12 clubes, quatro entram diretamente nas quartas e oito disputam a fase preliminar. Copas já iniciadas preservam os participantes e resultados existentes; o novo formato é aplicado ao criar uma nova Copa.
