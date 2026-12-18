# Escondidinho & Cia — Pacote refatorado

Este pacote contém o cardápio digital e a pasta pontodevenda associados ao domínio escondidinhoamargosa.bacuridigital.com.

## Banco do cardápio
Importe o arquivo:

sql/bacuridi_escondidinhoamargosa.sql

Ele contém:
- categorias novas: Escondidinho na Marmita, Cardápio do Dia, Marmitas Fitness e Bebidas;
- produtos ativos do Escondidinho & Cia;
- tabela produto_opcoes;
- opções P/M/G para escondidinhos, feijoada e carne de panela;
- opções avulsa/semanal/mensal para marmitas fitness.

## Banco do ponto de venda
A conexão do ponto de venda foi apontada para:

bacuridi_escondidinhoamargosa_pdv

Arquivo SQL associado incluído:

sql/bacuridi_escondidinhoamargosa_pdv.sql

Observação: o SQL de PDV que veio dentro do sistema é antigo e enxuto. Ele foi mantido no pacote, mas a revisão completa do PDV deve ser feita em uma etapa separada para não misturar com a refatoração do cardápio.

## Arquivos principais ajustados
- config/Database.php
- class/Produto.php
- save.php
- js/script.js
- css/foods.css
- index.php
- cart.php
- checkout.php
- form.php
- process_order.php
- inc/header.php
- top_menu.php
- pontodevenda/conexao.php
- pontodevenda/inc/session.php

## Imagens
As imagens finais dos produtos serão criadas na próxima etapa. Enquanto isso, o sistema tem fallback para images/escondidinho2.png se o arquivo informado no banco não existir.
