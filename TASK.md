# TremTrade - Planejamento Inicial

Documentacao da API Mercado Bitcoin:
https://api.mercadobitcoin.net/api/v4/docs

As chaves de API ficarao no arquivo `.env`.

## Objetivo

Criar um sistema para gerenciar posicoes em criptomoedas por blocos e pacotes,
permitindo que um bot monitore cotacoes, identifique oportunidades de venda com
lucro e, posteriormente, recompre buscando aumentar a quantidade total de
criptomoedas acumuladas.

O desenvolvimento deve priorizar controle, auditoria e simulacao antes de
qualquer operacao real automatica.

## Fase 1 - Base de Dados e Controle Manual

- [ ] Cadastro de criptomoedas
  - Simbolo.
  - Nome.
  - Par negociado na API.
  - Precisao decimal.
  - Status ativo/inativo.

- [ ] Cadastro de blocos de aquisicao
  - Criptomoeda.
  - Quantidade inicial adquirida.
  - Custo unitario em reais.
  - Custo total.
  - Data de aquisicao.
  - Status do bloco.

- [ ] Divisao de blocos em pacotes
  - Ao cadastrar um bloco, definir quantos pacotes serao criados.
  - Exemplo: bloco de 50.000 unidades dividido em 50 pacotes de 1.000 unidades.
  - Cada pacote deve manter:
    - Quantidade.
    - Custo unitario.
    - Valor total de aquisicao.
    - Margem-alvo de lucro.
    - Status: disponivel, em_venda, vendido, recomprado ou encerrado.

- [ ] Estrategia de margens
  - Evitar margem puramente aleatoria como regra principal.
  - Preferir uma escada configuravel de margens.
  - Exemplo:
    - 20% dos pacotes com alvo de 1%.
    - 30% dos pacotes com alvo de 2%.
    - 30% dos pacotes com alvo de 3%.
    - 20% dos pacotes com alvo de 5%.
  - Permitir ajustes futuros por criptomoeda ou por bloco.

## Fase 2 - Cotacoes e Simulacao do Bot

- [ ] Integrar com a API do Mercado Bitcoin para buscar cotacoes.

- [ ] Criar um bot em modo simulacao
  - O bot deve consultar o preco atual.
  - Deve verificar quais pacotes atingiram a margem-alvo.
  - Deve registrar que uma venda teria sido executada.
  - Nesta fase, nenhuma ordem real deve ser enviada para a corretora.

- [ ] Registrar decisoes simuladas
  - Pacote analisado.
  - Preco de mercado no momento.
  - Margem calculada.
  - Motivo da decisao.
  - Data e hora.

- [ ] Calcular lucro considerando custos reais
  - Taxas da corretora.
  - Spread.
  - Quantidade minima de negociacao.
  - Arredondamentos exigidos pela API.

## Fase 3 - Ordens, Vendas e Recompras

- [ ] Registrar ordens e operacoes
  - Tipo: compra ou venda.
  - Origem: manual, bot_simulacao, bot_real ou IA.
  - Status: criada, enviada, executada, parcial, cancelada ou erro.
  - Preco solicitado.
  - Preco executado.
  - Quantidade solicitada.
  - Quantidade executada.
  - Taxas.
  - Retorno bruto da API.

- [ ] Venda de pacotes
  - Quando um pacote atingir a margem definida, o bot podera marcar o pacote
    para venda.
  - Ao vender, registrar:
    - Preco de venda.
    - Lucro bruto.
    - Lucro liquido.
    - Lucro da ultima venda.
    - Lucro acumulado do bloco.
  - O saldo em criptomoeda do pacote/bloco deve ser abatido.

- [ ] Recompra para aumento de quantidade
  - O bot podera recomprar criptomoedas para pacotes/blocos ja vendidos.
  - A recompra so deve ocorrer quando o valor disponivel permitir comprar uma
    quantidade maior que a vendida, ja considerando taxas e custos.
  - Exemplo:
    - Um pacote com 100 criptos foi vendido com lucro.
    - O bot so deve recomprar se conseguir adquirir mais de 100 criptos com o
      valor disponivel.
    - Idealmente, comprar 105 ou mais criptos quando a estrategia permitir.

## Fase 4 - Operacao Real com Limites de Seguranca

- [ ] Ativar modo real somente depois da simulacao validada.

- [ ] Criar limites obrigatorios
  - Limite diario de operacoes.
  - Limite diario de valor financeiro.
  - Limite por criptomoeda.
  - Limite por bloco.
  - Bloqueio automatico em caso de erro repetido.

- [ ] Validacoes antes de enviar ordem real
  - Confirmar saldo disponivel.
  - Confirmar quantidade minima de negociacao.
  - Confirmar se ja existe ordem aberta para o mesmo pacote.
  - Confirmar se o preco ainda atende a estrategia.

- [ ] Auditoria
  - Toda decisao do bot deve ser registrada.
  - Toda ordem enviada deve guardar o retorno completo da API.
  - Toda alteracao manual importante deve ser rastreavel.

## Fase 5 - IA como Camada de Analise

- [ ] A IA nao deve executar ordens diretamente no inicio.

- [ ] A IA deve atuar como recomendador
  - Analisar historico recente de precos.
  - Identificar cenarios onde o preco caiu, subiu parcialmente, mas nao atingiu
    os alvos normais de compra ou venda.
  - Avaliar se pode fazer sentido vender em baixa para tentar recomprar ainda
    mais barato.
  - Gerar justificativa da recomendacao.

- [ ] Execucao condicionada por regras objetivas
  - Mesmo com recomendacao da IA, a ordem so deve ser permitida se passar pelas
    regras de seguranca do sistema.
  - Exemplo de regras:
    - Perda maxima permitida.
    - Potencial minimo de aumento de quantidade.
    - Volume suficiente no mercado.
    - Nenhuma ordem aberta conflitante.

## Observacoes Importantes

- O MVP deve comecar em modo manual e simulado.
- Operacao real automatica so deve ser ativada depois de testes e auditoria.
- O foco principal nao e apenas lucro em reais, mas aumento controlado da
  quantidade de criptomoedas acumuladas.
- Todas as decisoes precisam ser rastreaveis para permitir ajuste da estrategia.
