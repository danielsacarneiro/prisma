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
$filtro->cdAtrOrdenacao = filtroConsultarContratoConsolidacao::$NmColQtdDiasParaVencimento . ",$nmTabelaContratoInfo." . voContratoInfo::$nmAtrAnoContrato . "," . "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrTipoContrato . "," . "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrCdContrato;
$colecao = $dbconsolidacao->consultarTelaConsultaConsolidacao ($filtro, true);
$colecaotipoContrato = dominioTipoContrato::getColecao();
$colecaoClass = dominioClassificacaoContrato::getColecao();

$idNome = "name";
$idValor = "y";
$idQTD = "QTD";
$idChave = "drilldown";

$dados_gerais = array();
$dados_detalhados = array();

if(!isColecaoVazia($colecao)){
    $arraytpJavisto = array();
    $arraytpClassificacaoJavisto = array();
    foreach ($colecao as $registrobanco){
        $vocontrato = new vocontrato();
        $vocontrato->getDadosBanco($registrobanco);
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
            $dados_detalhados[$chave][] = $dadosclass;
        }
    }
}

$json_gerais = json_encode($dados_gerais);
$json_detalhados = json_encode($dados_detalhados);
?>
<!DOCTYPE html>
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
        tr:hover { background-color: #f1f3f5; }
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
    </style>
    
    <?=setTituloPagina($titulo)?>
</head>
<BODY>
	  
<div class="dashboard-container">
    <div id="grafico_pizza"></div>
    <div class="tabela-container">
        <button id="btn-voltar-lista" class="btn-voltar" type="button">← Voltar para Visão Geral</button>
        
        <h3 id="titulo-lista">Visão Geral</h3>
        <span id="status-filtro" class="subtitulo">Exibindo despesas consolidadas macro</span>
        <table id="tabela-dados">
            <thead>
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
const dadosGerais = <?php echo $json_gerais; ?>;
const dadosDetalhados = <?php echo $json_detalhados; ?>;

// Formata valores numéricos para o padrão de moeda R$
function formatarMoeda(valor) {
    return valor.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
}

function formatarQTD(valor) {
    return valor.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
}
// Controla estritamente a reconstrução da tabela de linhas e calcula o totalizador
function filtrarListaAbaixo(titulo, subtitulo, listaFiltrada, ehMacro) {
    const tabela = document.getElementById('tabela-dados');
    const btnVoltar = document.getElementById('btn-voltar-lista');
    
    document.getElementById('titulo-lista').innerText = titulo;
    document.getElementById('status-filtro').innerText = subtitulo;
    
    if (ehMacro) {
        btnVoltar.style.display = 'none';
    } else {
        btnVoltar.style.display = 'inline-block';
    }
    
    const tbody = document.getElementById('corpo-tabela');
    const tfoot = document.getElementById('rodape-tabela');
    tbody.innerHTML = ''; 
    tfoot.innerHTML = '';

    tabela.classList.remove('fade-mudar');
    void tabela.offsetWidth; 
    tabela.classList.add('fade-mudar');

    if (listaFiltrada && listaFiltrada.length > 0) {
        const valorTotalConsolidado = listaFiltrada.reduce((acumulador, item) => acumulador + item.<?=$idValor?>, 0);
        const qtdTotalConsolidado = listaFiltrada.reduce((acumulador, item) => acumulador + item.<?=$idQTD?>, 0);

        listaFiltrada.forEach(item => {
            const linha = `<tr>
                <td><strong>${item.name}</strong></td>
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

// Inicialização com dados macro (Gerais)
filtrarListaAbaixo('Visão Geral', 'Exibindo despesas consolidadas macro', dadosGerais, true);

// Inicialização do Gráfico com Cliques Blindados armazenado em uma constante
const chartPizza = Highcharts.chart('grafico_pizza', {
    chart: {
        type: 'pie',
        events: {
            drillup: function (e) {
                filtrarListaAbaixo('Visão Geral', 'Exibindo despesas consolidadas macro', dadosGerais, true);
            }
        }
    },
    title: { text: '<?="Gestão ANUAL de Contratos"?>'}, 
    subtitle: { text: 'Clique em uma fatia para abrir o detalhamento' },
    tooltip: {
        formatter: function () {
            //return `<b>${this.point.name}</b><br/>Valor: <b>${formatarMoeda(this.<?=$idValor?>)}</b><br/>Participação: <b>${this.percentage.toFixed(1)}%</b>`;
            return `<b>${this.point.name}</b><br/>Valor: <b>${formatarMoeda(this.<?=$idValor?>)}</b><br/>Qtd.:<b>${complementarZerosAEsquerda(this.<?=$idQTD?>)}</b><br/>Participação: <b>${this.percentage.toFixed(1)}%</b>`;
        }
    },
    plotOptions: {
        pie: {
            allowPointSelect: false, 
            cursor: 'pointer',
            dataLabels: {
                enabled: true,
                formatter: function() {
                    return `<b>${this.point.name}</b>: ${formatarMoeda(this.<?=$idValor?>)}`;
                }
            },
            point: {
                events: {
                    click: function () {
                        if (this.drilldown) {
                            const nomeFatia = this.name;
                            const subDados = dadosDetalhados[this.drilldown];
                            if (subDados) {
                                filtrarListaAbaixo(
                                    `Detalhamento: ${nomeFatia}`, 
                                    `Filtrado estritamente por ${nomeFatia}`, 
                                    subDados,
                                    false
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

// Ouvinte de evento do botão voltar personalizado
document.getElementById('btn-voltar-lista').addEventListener('click', function() {
    if (chartPizza && chartPizza.drilldownLevels && chartPizza.drilldownLevels.length > 0) {
        chartPizza.drillUp();
    } else {
        filtrarListaAbaixo('Visão Geral', 'Exibindo despesas consolidadas macro', dadosGerais, true);
    }
});
</script>
</body>
</html>
