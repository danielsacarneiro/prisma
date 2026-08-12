<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_util."constantes.class.php");
include_once(caminho_util. "select.php");

//inicia os parametros
inicio();
$vo = new voPesquisaUsuario();
$dbprocesso = $vo->dbprocesso;

$titulo = "CONSULTAR " . $vo::getTituloJSP();
setCabecalho($titulo);

$filtro  = new filtroManterPesquisaUsuario();
filtroManter::verificaFiltroSessaoReferencia($filtro);
if(!isAtributoValido($filtro->cdOrdenacao)){
	$filtro->cdOrdenacao = constantes::$CD_ORDEM_DECRESCENTE;
}
	
$isHistorico = $filtro->isHistorico(); 

$colecao = $dbprocesso->consultarTelaConsulta($filtro);

$paginacao = $filtro->paginacao;
if($filtro->temValorDefaultSetado){
	;
}

$qtdRegistrosPorPag = $filtro->qtdRegistrosPorPag;
$numTotalRegistros = $filtro->numTotalRegistros;

$idCampoCarac = voUsuarioInfo::$nmAtrInCaracteristicas;
$nmCampoCarac = $idCampoCarac ."[]";

?>

<!DOCTYPE html>
<HTML>
<HEAD>

<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_principal.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_datahora.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_cnpfcnpj.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_radiobutton.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>tooltip.js"></SCRIPT>

<SCRIPT language="JavaScript" type="text/javascript">

// Verifica se o formulario esta valido para alteracao, exclusao ou detalhamento
function isFormularioValido() {
	if (!isRadioButtonConsultaSelecionado("document.frm_principal.rdb_consulta"))
		return false;		
	return true;
}

function limparFormulario() {	

	for(i=0;i<frm_principal.length;i++){
		frm_principal.elements[i].value='';
	}	
}

function detalhar(isExcluir) {
	var funcao;
    if(isExcluir == null || !isExcluir)
        funcao = "<?=constantes::$CD_FUNCAO_DETALHAR?>";
    else
        funcao = "<?=constantes::$CD_FUNCAO_EXCLUIR?>";
    
    if (!isRadioButtonConsultaSelecionado("document.frm_principal.rdb_consulta"))
            return;
    	
	var chave = document.frm_principal.rdb_consulta.value;	
	location.href="<?=getLinkManter("detalhar.php")?>&chave=" + chave + "&funcao=" + funcao;
}

function excluir() {
    detalhar(true);
}

function incluir() {
	location.href="<?=getLinkManter("manter.php", constantes::$CD_FUNCAO_INCLUIR)?>";
}

function alterar() {
    if (!isRadioButtonConsultaSelecionado("document.frm_principal.rdb_consulta"))
            return;
        
    <?php
    if($isHistorico){
    	echo "exibirMensagem('Registro de historico nao permite alteracao.');return";
    }?>
    
	var chave = document.frm_principal.rdb_consulta.value;	
	location.href="<?=getLinkManter("manter.php",constantes::$CD_FUNCAO_ALTERAR)?>&chave=" + chave;
}

function selecionar() {
	if (!isRadioButtonConsultaSelecionado("document.frm_principal.rdb_consulta"))
		return;
		
	if (window.opener != null) {
		array = retornarValorRadioButtonSelecionadoComoArray("document.frm_principal.rdb_consulta", "<?=CAMPO_SEPARADOR?>");
				
		var id = array[0];
		var nome = array[1];
		
		window.opener.transferirDadosUsuario(id, nome);
		window.close();
	}
}

</SCRIPT>
<?=setTituloPagina($vo->getTituloJSP())?>
</HEAD>
<BODY class="paginadados" onload="">
	  
<FORM name="frm_principal" method="post" action="index.php?consultar=S">
<?php
inserirInputsFormConsultar($numTotalRegistros);
?>

<TABLE id="table_conteiner" class="conteiner" cellpadding="0" cellspacing="0">
    <TBODY>
		<TR>
		<TD class="conteinerfiltro">
        <?=cabecalho?>
		</TD>
		</TR>
<TR>
    <TD class="conteinerfiltro">
    <DIV id="div_filtro" class="div_filtro">
    <TABLE id="table_filtro" class="filtro" cellpadding="0" cellspacing="0">
        <TBODY>
	       	<TR>
	            <TH class="campoformulario" nowrap width="1%">Geral:</TH>
	            <TD class="campoformulario" colspan=3>
	            <?php
	            //varDumpAdmin($filtro);
            	 echo " |Periodo registro: " 
                    . getInputTextData(filtroManterPesquisaUsuario::$ID_REQ_DtRegistroInicial, filtroManterPesquisaUsuario::$ID_REQ_DtRegistroInicial, $filtro->dtRegistroInicio)
            	 	. " a "
            	 	. getInputTextData(filtroManterPesquisaUsuario::$ID_REQ_DtRegistroFinal, filtroManterPesquisaUsuario::$ID_REQ_DtRegistroFinal, $filtro->dtRegistroFim);
	            ?>
			    </TD>
	        </TR>            
       <?php
       echo getComponenteConsultaFiltro($vo->temTabHistorico, $filtro);
        ?>
       </TBODY>
  </TABLE>
		</DIV>
  </TD>
</TR>
<TR>
       <TD class="conteinertabeladados">
        <DIV id="div_tabeladados" class="tabeladados">
         <TABLE id="table_tabeladados" class="tabeladados" cellpadding="0" cellspacing="0">						
             <TBODY>
                <TR>
                  <TH class="headertabeladados" width="1%">&nbsp;&nbsp;X</TH>
                    <TH class="headertabeladados" width="1%">Sq</TH>
                    <TH class="headertabeladados" width="1%">Score</TH>
                    <TH class="headertabeladados" >Hash</TH>                    
                    <?php
                    $isusuadmin = isUsuarioAdmin();
                    $colspan=5;
                    $coluna = "<TH class='headertabeladados'>Demanda</TH>";
                    if(!$isusuadmin){
                        $colspan=4;
                        $coluna = "";                        
                    }
                    echo $coluna;
                    ?>
                    <TH class="headertabeladados" nowrap>Data</TH>
                </TR>
                <?php								
                if (is_array($colecao)){
                        $tamanho = sizeof($colecao);
                }else 
                        $tamanho = 0;
                
                if($isHistorico){
                	$colspan++;
                }
                    
                $arrayNotas=array();
                for ($i=0;$i<$tamanho;$i++) {
                	$registrotemp = $colecao[$i];
                        $voAtual = new voPesquisaUsuario();
                        $voAtual->getDadosBanco($registrotemp);
                        
                        $codigoDemanda = "";
                        if(isAtributoValido($voAtual->vodemanda->ano)){
                            $codigoDemanda = formatarCodigoAno($voAtual->vodemanda->cd, $voAtual->vodemanda->ano) . " " . getLinkPesquisaVO($voAtual->vodemanda);
                            $codigoDemanda = $voAtual->vodemanda->getLinkPesquisa(array($registrotemp, true, false));
                        }
                        
                        //"PRA LEMBRAR " . varDumpAdmin($registrotemp[filtroManterPesquisaUsuario::$NmColNumTotalAvaliacoes]);
                        if(!isset($arrayNotas[$voAtual->score])){
                            $arrayNotas[$voAtual->score] = $registrotemp[filtroManterPesquisaUsuario::$NmColNumQTDPorScore];
                        }
                        
                ?>
                <TR class="dados" <?=getJSLinhaSelecionarRegistro($voAtual)?>>
                    <TD class="tabeladados" width="1%" >
                    <?=getHTMLRadioButtonConsulta("rdb_consulta", "rdb_consulta", $voAtual);?>					
                    </TD>
                    <TD class="tabeladados" width="1%" nowrap><?php echo complementarZerosAEsquerda($voAtual->sq);?></TD>
                    <TD class="tabeladados"><?=dominioPesquisaSatisfacao::getDescricao($voAtual->score)?></TD>
                    <TD class="tabeladados"><?php echo $voAtual->cdHash;?></TD>
                    <?php
                    $coluna = "<TD class='tabeladados'>$codigoDemanda</TD>";
                    if(!$isusuadmin){
                        $coluna = "";                        
                    }
                    echo $coluna;
                    ?>
                    <TD class="tabeladados" nowrap><?php echo getDataHora($voAtual->dhInclusao);?></TD>
                </TR>					
                <?php
				}		
				
				if(!isColecaoVazia($arrayNotas)){
				    $nmimagem = "pesq.satisfacao/";
				    $extensao = ".png";
				    $arrayLabel = dominioPesquisaSatisfacao::getColecao();
				    				    
				    foreach ($arrayNotas as $nota => $qtd){
				        $linkpesquisa = "#";
				        $nmimagemcompleta = $nmimagem . $nota . $extensao;
				        $arrayimgpesquisa = array("", $nmimagemcompleta, null, $arrayLabel[$i], null, false, true);
				        $arrayimgpesquisa[8] = array(20,20);				        
				        $htmlnota .= getImagemLinkArray($arrayimgpesquisa) . (100*$qtd/$numTotalRegistros) . "% ";				        
				    }
				    //$htmlnota = getTextoHTMLNegrito($htmlnota);
				    
				    $htmlnota = getTextoHTMLNegrito("Situação atual ") .$htmlnota;
				    echo $htmlnota;
				}				 
                ?>
                <TR>
                    <TD class="tabeladadosalinhadocentro" colspan=12><?=$paginacao->criarLinkPaginacaoGET()?></TD>
                </TR>				
                <TR>
                    <TD class="totalizadortabeladadosalinhadodireita" colspan=12>Total de registro(s) na página: <?=$i?></TD>
                </TR>
                <TR>
                    <TD class="totalizadortabeladadosalinhadodireita" colspan=12>Total de registro(s): <?=$numTotalRegistros?></TD>
                </TR>
            </TBODY>
        </TABLE>
        </DIV>
       </TD>
</TR>
        <TR>
            <TD class="conteinerbarraacoes">
            <TABLE id="table_barraacoes" class="barraacoes" cellpadding="0" cellspacing="0">
                <TBODY>
                    <TR>
                       <TD>
                        <TABLE class="barraacoesaux" cellpadding="0" cellspacing="0">
	                   	<TR> 
                            <TD class="botaofuncao">
                            <?php
                            $arrayBotoesARemover = array(
                            		constantes::$CD_FUNCAO_INCLUIR,
                            		constantes::$CD_FUNCAO_EXCLUIR,                            		
                                    constantes::$CD_FUNCAO_ALTERAR,
                            );                            
                            //echo getBotoesRodapeComRestricao($arrayBotoesARemover, true, null, $voAtual);                            
                            ?>
                            </TD>
                            <?php
                            //echo "<TD class='botaofuncao'>". getBotaoAlterar(false, null, $voAtual) . "</TD>";
                            ?>                                                        
                         </TR>
                         </TABLE>
	                   </TD>
                    </TR>  
                </TBODY>
            </TABLE>
            </TD>
        </TR>
    </TBODY>
</TABLE>
</FORM>

</BODY>
</HTML>
