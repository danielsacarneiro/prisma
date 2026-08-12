<?php
include_once("config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_util."constantes.class.php");

//inicia os parametros
inicio();

$titulo = "Dashboard";
setCabecalho($titulo);

$dbconsolidacao = new dbContratoInfo();
$filtro = new filtroConsultarContratoConsolidacao ( false );
$vo = new voContratoInfo();
//$filtro->voPrincipal = $vo;
$filtro->setCdHistorico("N", $vo);
$filtro->isValidarConsulta = false;
$filtro->setaFiltroConsultaSemLimiteRegistro ();
$filtro->valorInicial = 0.01;
$filtro->tpVigencia = dominioTpVigencia::$CD_OPCAO_VIGENTES;
$filtro->inConsultaValorAnualContrato = constantes::$CD_SIM;

setFiltroConsultarContratoProrrogacaoValido($filtro);

$nmTabelaContratoInfo = voContratoInfo::getNmTabela();
$filtro->cdAtrOrdenacao = filtroConsultarContratoConsolidacao::$NmColQtdDiasParaVencimento 
. ",$nmTabelaContratoInfo." . voContratoInfo::$nmAtrAnoContrato 
. "," . "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrTipoContrato 
. "," . "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrCdContrato;

$colecao = $dbconsolidacao->consultarTelaConsultaConsolidacao ($filtro, true);
$colecaotipoContrato = dominioTipoContrato::getColecao();
$colecaoClass = dominioClassificacaoContrato::getColecao();

$idNome = "name";
$idValor = "y";
$idQTD = "QTD";
$idChave = "drilldown";

$dados_gerais = array();
$dados_detalhados = array();
$dados_contratos = array(); // Nova matriz para os dados analíticos individuais

if(!isColecaoVazia($colecao)){
    $arraytpJavisto = array();
    $arraytpClassificacaoJavisto = array();
    foreach ($colecao as $registrobanco){
        $vocontrato = new vocontrato();
        $vocontrato->getDadosBanco($registrobanco);        
        $vocontrato->cdEspecie = $registrobanco[filtroConsultarContratoConsolidacao::$NmColCdEspecieContratoAtual];
        $vocontrato->sqEspecie = $registrobanco[filtroConsultarContratoConsolidacao::$NmColSqEspecieContratoAtual];
        
        
        $vocontratoinfo = new voContratoInfo();
        $vocontratoinfo->getDadosBanco($registrobanco);
        
        $chave = $vocontrato->tipo;
        if(!in_array($chave, $arraytpJavisto)){
            $arraytpJavisto[] = $chave;
            $dados = array();
            $dados[$idNome] = dominioTipoContrato::getDescricaoStatic($chave, $colecaotipoContrato);
            $dados[$idValor] = (float) $registrobanco[filtroConsultarContratoConsolidacao::$NmColDashBoardValor];
            $dados[$idQTD] = (int) $registrobanco[filtroConsultarContratoConsolidacao::$NmColDashBoardQTD];
            $dados[$idChave] = $chave;
            $dados_gerais[] = $dados;
        }
        
        $chaveClass = $vocontratoinfo->cdClassificacao;
        $chaveClassValor = getIdComponenteHTMLPorChave($chave, $chaveClass);
        if(!in_array($chaveClassValor, $arraytpClassificacaoJavisto)){
            $arraytpClassificacaoJavisto[] = $chaveClassValor;
            $dadosclass = array();
            $dadosclass[$idNome] = dominioTipoContrato::getDescricaoStatic($chaveClass, $colecaoClass);
            $dadosclass[$idValor] = (float) $registrobanco[filtroConsultarContratoConsolidacao::$NmColDashBoardValorPorClass];
            $dadosclass[$idQTD] = (int) $registrobanco[filtroConsultarContratoConsolidacao::$NmColDashBoardQTDPorClass];
            $dadosclass['id_classificacao'] = $chaveClassValor; // Guardamos para o vínculo no clique do JS
            $dados_detalhados[$chave][] = $dadosclass;
        }
        
        $dtfim = $registrobanco[filtroConsultarContratoConsolidacao::$NmColDtFimVigencia];
        if(isAtributoValido($dtfim)){
            $dtfim = getData($dtfim);
        }else{
            $dtfim = "";
        }
        // Alimenta a lista analítica de contratos individuais amarrados à classificação correspondente
        $dados_contratos[$chaveClassValor][] = array(
                'cdContrato'   => $vocontrato->getCodigoTextoHTML(),
                'empresa'  => $registrobanco[vopessoa::$nmAtrNome],
                'dtinicial'=> getData($registrobanco[filtroConsultarContratoConsolidacao::$NmColDtInicioVigencia]),
                'dtfinal'=>  $dtfim,
                'valorContrato'=> (float) $vocontrato->vlGlobalSQL
        );
    }
}

$json_gerais = json_encode($dados_gerais);
$json_detalhados = json_encode($dados_detalhados);
$json_contratos = json_encode($dados_contratos);
?>
<!DOCTYPE html>
<html>
<head>
    <SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_principal.js"></SCRIPT>
    <!-- Bibliotecas Oficiais do Highcharts (Carregadas na ordem correta) -->
    <script src="https://code.highcharts.com/highcharts.js"></script>    

    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 30px; background-color: #f8f9fa; }
        .dashboard-container { max-width: 900px; margin: 0 auto; background: #ffffff; padding: 25px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        #grafico_pizza { width: 100%; height: 420px; margin-bottom: 20px; }
        .tabela-container { margin-top: 20px; position: relative; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; background: #fff; }
        th, td { padding: 12px 15px; border-bottom: 1px solid #e9ecef; }
        th { background-color: #198754; color: white; font-weight: 600; text-align: left; }
        .text-right { text-align: right; }
        
        /* Destaque visual indicando que a linha da classificação é clicável */
        tr.linha-clicavel { cursor: pointer; transition: background-color 0.2s; }
        tr.linha-clicavel:hover { background-color: #e2f0d9; }
        tr:hover:not(.linha-clicavel) { background-color: #f1f3f5; }
        
        h3 { color: #343a40; margin-bottom: 5px; font-size: 1.4rem; }
        .subtitulo { color: #6c757d; font-size: 0.9rem; margin-top: 0; display: inline-block; }
        .fade-mudar { animation: fadeIn 0.4s ease-in-out; }
        @keyframes fadeIn { from { opacity: 0.2; } to { opacity: 1; } }
        tfoot tr { font-weight: bold; background-color: #f8f9fa; }
        tfoot td { border-top: 2px solid #343a40; border-bottom: none; padding: 12px 15px; }

        .btn-voltar {
            display: none;
            margin-bottom: 15px;
            padding: 8px 16px;
            background-color: #6c757d;
            color: #ffffff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 600;
            font-size: 0.9rem;
            transition: background-color 0.2s;
        }
        .btn-voltar:hover { background-color: #5a6268; }
        
        /* Links de ordenação no cabeçalho da tabela */
        th a.link-ordenacao {
            text-decoration: none;
            color: #ffffff;
            border-bottom: 1px dashed rgba(255, 255, 255, 0.6);
            padding-bottom: 2px;
            cursor: pointer;
            transition: color 0.2s ease, border-color 0.2s ease;
        }
        
        th a.link-ordenacao:hover {
            color: #e2f0d9; /* Tom de verde claro usado no hover das linhas */
            border-bottom-color: #e2f0d9;
        }
    </style>
    
    <?=setTituloPagina($titulo)?>
</head>
<BODY>
	  
<div class="dashboard-container">
    <div id="grafico_pizza"></div>
    <div class="tabela-container">
        <button id="btn-voltar-lista" class="btn-voltar" type="button">← Voltar Visão</button>
        
        <h3 id="titulo-lista">Visão Geral</h3>
        <span id="status-filtro" class="subtitulo">Exibindo despesas consolidadas macro</span>
        <table id="tabela-dados">
            <thead id="cabecalho-tabela">
                <tr>
                    <th>Item Cadastrado</th>
                    <th class="text-right">Qtd.</th>
                    <th class="text-right">Valor Total (R$)</th>
                </tr>
            </thead>
            <tbody id="corpo-tabela">
                <!-- Injetado via JS -->
            </tbody>
            <tfoot id="rodape-tabela">
                <!-- Injetado via JS -->
            </tfoot>
        </table>
    </div>
</div>

<script>
// Captura dos dados estruturados no PHP
const dadosGerais = <?php echo $json_gerais; ?>;
const dadosDetalhados = <?php echo $json_detalhados; ?>;
const dadosContratos = <?php echo $json_contratos; ?>;

// Variáveis de controle de estado para a navegação de 3 níveis
let nivelAtualTabela = 'macro'; // Pode ser: 'macro', 'detalhe' ou 'contratos'
let chaveMacroAtual = '';       // Armazena qual tipo macro está aberto no momento
let idClassificacaoAtual = ''; // Guarda o ID da classificação aberta
let colunaOrdenacao = '';       // Armazena 'dtinicial', 'dtfinal' ou 'valorContrato'
let direcaoOrdenacao = 'asc';   // 'asc' ou 'desc'

// Formata valores numéricos para o padrão de moeda R$
function formatarMoeda(valor) {
    return valor.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
}

//Converte data DD/MM/AAAA para objeto Date nativo do JS permitir ordenação
function converterStringParaData(stringData) {
    if (!stringData) return new Date(0);
    const partes = stringData.split('/');
    if (partes.length !== 3) return new Date(0);
    return new Date(partes[2], partes[1] - 1, partes[0]);
}

// Trata a inversão do clique e aplica o .sort() na lista correspondente
function ordenarContratos(coluna, titulo, subtitulo, lista) {
    if (colunaOrdenacao === coluna) {
        direcaoOrdenacao = direcaoOrdenacao === 'asc' ? 'desc' : 'asc';
    } else {
        colunaOrdenacao = coluna;
        direcaoOrdenacao = 'asc';
    }

    lista.sort((a, b) => {
        let valorA = a[coluna];
        let valorB = b[coluna];

        if (coluna === 'dtinicial' || coluna === 'dtfinal') {
            valorA = converterStringParaData(valorA);
            valorB = converterStringParaData(valorB);
        }

        if (valorA < valorB) return direcaoOrdenacao === 'asc' ? -1 : 1;
        if (valorA > valorB) return direcaoOrdenacao === 'asc' ? 1 : -1;
        return 0;
    });

    filtrarListaAbaixo(titulo, subtitulo, lista, 'contratos');
}


//Controla estritamente a reconstrução da tabela de linhas e calcula o totalizador
function filtrarListaAbaixo(titulo, subtitulo, listaFiltrada, nivel) {
    nivelAtualTabela = nivel;
    const tabela = document.getElementById('tabela-dados');
    const btnVoltar = document.getElementById('btn-voltar-lista');
    const cabecalho = document.getElementById('cabecalho-tabela');
    const tbody = document.getElementById('corpo-tabela');
    const tfoot = document.getElementById('rodape-tabela');

    document.getElementById('titulo-lista').innerText = titulo;
    document.getElementById('status-filtro').innerText = subtitulo;

    if (nivel === 'macro') {
        btnVoltar.style.display = 'none';
    } else {
        btnVoltar.style.display = 'inline-block';
    }

    tbody.innerHTML = '';
    tfoot.innerHTML = '';
    tabela.classList.remove('fade-mudar');
    void tabela.offsetWidth; // Força reflow para reiniciar a animação CSS fade
    tabela.classList.add('fade-mudar');

    // Modifica a estrutura e o cabeçalho dinamicamente baseado no nível de navegação
    if (nivel === 'contratos') {
        const setaInicio = colunaOrdenacao === 'dtinicial' ? (direcaoOrdenacao === 'asc' ? ' &#8593;' : ' &#8595;') : '';
        const setaFim = colunaOrdenacao === 'dtfinal' ? (direcaoOrdenacao === 'asc' ? ' &#8593;' : ' &#8595;') : '';
        const setaValor = colunaOrdenacao === 'valorContrato' ? (direcaoOrdenacao === 'asc' ? ' &#8593;' : ' &#8595;') : '';

        const titEscapado = titulo.replace(/'/g, "\\'");
        const subEscapado = subtitulo.replace(/'/g, "\\'");

        cabecalho.innerHTML = `
        	<tr>
            <th>Código</th>
            <th>Fornecedor</th>
            <th><a href="#" class="link-ordenacao" onclick="event.preventDefault(); ordenarContratos('dtinicial', '${titEscapado}', '${subEscapado}', dadosContratos['${idClassificacaoAtual}'])">Início${setaInicio}</a></th>
            <th><a href="#" class="link-ordenacao" onclick="event.preventDefault(); ordenarContratos('dtfinal', '${titEscapado}', '${subEscapado}', dadosContratos['${idClassificacaoAtual}'])">Fim${setaFim}</a></th>
            <th class="text-right" nowrap><a href="#" class="link-ordenacao" onclick="event.preventDefault(); ordenarContratos('valorContrato', '${titEscapado}', '${subEscapado}', dadosContratos['${idClassificacaoAtual}'])">Vl.ANUAL(R$)${setaValor}</a></th>
        </tr>
        `;

        if (listaFiltrada && listaFiltrada.length > 0) {
            const valorTotalConsolidado = listaFiltrada.reduce((acumulador, item) => acumulador + item.valorContrato, 0);
            
            listaFiltrada.forEach(item => {
                const linha = `<tr>
                    <td nowrap>${item.cdContrato}</td>
                    <td>${item.empresa}</td>
                    <td>${item.dtinicial}</td>
                    <td>${item.dtfinal}</td>
                    <td class="text-right">${formatarMoeda(item.valorContrato)}</td>
                </tr>`;
                tbody.innerHTML += linha;
            });

            const linhaTotal = `<tr>
                <td colspan="4"><strong>TOTAL DOS CONTRATOS</strong></td>
                <td class="text-right"><strong>${formatarMoeda(valorTotalConsolidado)}</strong></td>
            </tr>`;
            tfoot.innerHTML = linhaTotal;
        }
    } else {
        // Layout padrão para Visão Geral (macro) e Detalhamento (detalhe)
        cabecalho.innerHTML = `
            <tr>
                <th>Item Cadastrado</th>
                <th class="text-right">Qtd.</th>
                <th class="text-right">Valor Total (R$)</th>
            </tr>
        `;

        if (listaFiltrada && listaFiltrada.length > 0) {
            const valorTotalConsolidado = listaFiltrada.reduce((acumulador, item) => acumulador + item.<?=$idValor?>, 0);
            const qtdTotalConsolidado = listaFiltrada.reduce((acumulador, item) => acumulador + item.<?=$idQTD?>, 0);

            /*listaFiltrada.forEach(item => {
                const classeLinha = (nivel === 'detalhe') ? 'class="linha-clicavel"' : '';
                const clickAttr = (nivel === 'detalhe') ? `onclick="exibirContratosAnalitico('${item.id_classificacao}', '${item.name}')"` : '';

                const linha = `<tr ${classeLinha} ${clickAttr}>
                    <td>
                        <strong>${item.name}</strong> 
                        ${(nivel === 'detalhe' ? ' <small style="color:#198754; font-weight:normal;">(Clique para ver contratos)</small>' : '')}
                    </td>
                    <td class="text-right">${complementarZerosAEsquerda(item.<?=$idQTD?>)}</td>
                    <td class="text-right">${formatarMoeda(item.<?=$idValor?>)}</td>
                </tr>`;
                tbody.innerHTML += linha;
            });*/

            listaFiltrada.forEach(item => {
                // Define se a linha é clicável (agora tanto 'macro' quanto 'detalhe' são)
                const classeLinha = (nivel === 'macro' || nivel === 'detalhe') ? 'class="linha-clicavel"' : '';
                
                // Define a função de clique correta para cada nível
                let clickAttr = '';
                if (nivel === 'macro') {
                    // Passa o id do drilldown (id_classificacao ou similar usado no gráfico) e o nome amigável
                    clickAttr = `onclick="clicarLinhaMacro('${item.<?=$idChave?>}', '${item.name}')"`;
                } else if (nivel === 'detalhe') {
                    clickAttr = `onclick="exibirContratosAnalitico('${item.id_classificacao}', '${item.name}')"`;
                }

                const linha = `<tr ${classeLinha} ${clickAttr}>
                    <td>
                        <strong>${item.name}</strong> 
                        ${(nivel === 'macro' ? ' <small style="color:#198754; font-weight:normal;">(Clique para detalhar)</small>' : '')}
                        ${(nivel === 'detalhe' ? ' <small style="color:#198754; font-weight:normal;">(Clique para ver contratos)</small>' : '')}
                    </td>
                    <td class="text-right">${complementarZerosAEsquerda(item.<?=$idQTD?>)}</td>
                    <td class="text-right">${formatarMoeda(item.<?=$idValor?>)}</td>
                </tr>`;
                tbody.innerHTML += linha;
            });

            const linhaTotal = `<tr>
                <td><strong>TOTAL</strong></td>
                <td class="text-right"><strong>${complementarZerosAEsquerda(qtdTotalConsolidado)}</strong></td>
                <td class="text-right"><strong>${formatarMoeda(valorTotalConsolidado)}</strong></td>
            </tr>`;
            tfoot.innerHTML = linhaTotal;
        }
    }
}

// Renderiza a listagem analítica dinâmica com base na classificação selecionada
function exibirContratosAnalitico(idClassificacao, nomeClassificacao) {
    idClassificacaoAtual = idClassificacao; // Adicione esta linha aqui
    colunaOrdenacao = ''; // Reseta ordem ao mudar de categoria
    const contratosFiltrados = dadosContratos[idClassificacao] || [];
    
    filtrarListaAbaixo(
        `Contratos: ${nomeMacroAtual} ${nomeClassificacao}`,
        `Listando registros individuais que compõem este item`,
        contratosFiltrados,
        'contratos'
    );
}

//Simula o clique da fatia de pizza ao clicar na linha macro da tabela
function clicarLinhaMacro(idDrilldown, nomeFatia) {
    nomeMacroAtual = nomeFatia;
    chaveMacroAtual = idDrilldown;
    
    const subDados = dadosDetalhados[chaveMacroAtual];
    if (subDados) {
        // 1. Atualiza a tabela para o nível de detalhe
        filtrarListaAbaixo(
            `Detalhamento: ${nomeMacroAtual}`,
            `Filtrado estritamente por ${nomeMacroAtual}`,
            subDados,
            'detalhe'
        );
        
        // 2. Faz o gráfico de pizza também disparar o drilldown visualmente para acompanhar a tabela
        if (chartPizza) {
            const pontoGrafico = chartPizza.series[0].points.find(p => p.id === idDrilldown || p.drilldown === idDrilldown);
            if (pontoGrafico) {
                pontoGrafico.doDrilldown();
            }
        }
    }
}


// Inicialização com dados macro (Gerais)
filtrarListaAbaixo('Visão Geral', 'Exibindo despesas consolidadas macro', dadosGerais, 'macro');

//Crie uma nova variável global no topo do script ou use junto com as outras:
let nomeMacroAtual = '';
// Inicialização do Gráfico com Cliques Blindados
const chartPizza = Highcharts.chart('grafico_pizza', {
    chart: {
        type: 'pie',
        events: {
            drillup: function (e) {
                filtrarListaAbaixo('Visão Geral', 'Exibindo despesas consolidadas macro', dadosGerais, 'macro');
            }
        }
    },
    title: { text: '<?="Gestão ANUAL de Contratos"?>'},
    subtitle: { text: 'Clique em uma fatia para abrir o detalhamento' },
    tooltip: {
        formatter: function () {
            return `<b>${this.point.name}</b><br/>Valor: <b>${formatarMoeda(this.y)}</b><br/>Qtd.:<b>${complementarZerosAEsquerda(this.point.QTD)}</b><br/>Participação: <b>${this.percentage.toFixed(1)}%</b>`;
        }
    },
    plotOptions: {
        pie: {
            allowPointSelect: false,
            cursor: 'pointer',
            dataLabels: {
                enabled: true,
                formatter: function() {
                    return `<b>${this.point.name}</b>: ${formatarMoeda(this.y)}`;
                }
            },
            point: {
                events: {
                	click: function () {
                	    if (this.drilldown) {
                	        nomeMacroAtual = this.name; // <--- Guarda o nome amigável (Ex: C-PROFISCO)
                	        chaveMacroAtual = this.drilldown;
                	        const subDados = dadosDetalhados[chaveMacroAtual];
                	        if (subDados) {
                	            filtrarListaAbaixo(
                	                `Detalhamento: ${nomeMacroAtual}`,
                	                `Filtrado estritamente por ${nomeMacroAtual}`,
                	                subDados,
                	                'detalhe'
                	            );
                	        }
                	    }
                	}
                }
            }
        }
    },
    series: [{
        name: 'Setores',
        colorByPoint: true,
        data: dadosGerais
    }],
    drilldown: {
        series: [
            <?php
            $series = "";
            if(isset($dados_gerais) && is_array($dados_gerais)){
                foreach ($dados_gerais as $arraychave){
                    $chavedados = $arraychave[$idChave];
                    $series .= "\n{ id: '".$chavedados."', name: '".$arraychave[$idNome]."', data: dadosDetalhados['".$chavedados."'] },";
                }
                $series = removerUltimaString(",", $series);
                echo $series;
            }
            ?>
        ]
    }
});

// Ouvinte de evento do botão voltar personalizado lidando com a árvore de 3 níveis
document.getElementById('btn-voltar-lista').addEventListener('click', function() {
    if (nivelAtualTabela === 'contratos') {
        // Agora usa a variável 'nomeMacroAtual' garantindo que o título e o subtítulo retornem idênticos
        const subDados = dadosDetalhados[chaveMacroAtual];
        filtrarListaAbaixo(
            `Detalhamento: ${nomeMacroAtual}`,
            `Filtrado estritamente por ${nomeMacroAtual}`,
            subDados,
            'detalhe'
        );
    } else if (chartPizza && chartPizza.drilldownLevels && chartPizza.drilldownLevels.length > 0) {
        chartPizza.drillUp();
    } else {
        filtrarListaAbaixo('Visão Geral', 'Exibindo despesas consolidadas macro', dadosGerais, 'macro');
    }
});
</script>
</body>
</html>

