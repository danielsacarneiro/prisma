<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");

//inicia os parametros
inicio();

$vo = new voContratoConsumoItem();

$titulo = "CONSULTAR " . $vo::getTituloJSP();
setCabecalho($titulo);

$filtro  = new filtroManterContratoConsumoItem();
$filtro->voPrincipal = $vo;
$filtro = filtroManter::verificaFiltroSessao($filtro);
	
$cdHistorico = $filtro->cdHistorico;
$cdOrdenacao = $filtro->cdOrdenacao;
$isHistorico = "S" == $cdHistorico; 

$isFuncaoListar = $vo->getArrayAtributosFiltroListarVOEntidade($filtro, true);

$dbprocesso = $vo->dbprocesso;
$colecao = $dbprocesso->consultarTelaConsultaFiltro($filtro);

$paginacao = $filtro->paginacao;
if($filtro->temValorDefaultSetado){
	;
}

$qtdRegistrosPorPag = $filtro->qtdRegistrosPorPag;
$numTotalRegistros = $filtro->numTotalRegistros;

if(!isAtributoValido($filtro->cdOrdenacao)){
	$filtro->cdOrdenacao = constantes::$CD_ORDEM_DECRESCENTE;
}

$idCampoCarac = voContratoConsumoItem::$nmAtrInCaracteristicas;
$nmCampoCarac = $idCampoCarac ."[]";

?>

<!DOCTYPE html>
<HTML>
<HEAD>

<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_principal.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_datahora.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_text.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_oficio.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_radiobutton.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_checkbox.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_moeda.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript">

// Verifica se o formulario esta valido para alteracao, exclusao ou detalhamento
function isFormularioValido() {
	if (!isRadioButtonConsultaSelecionado("document.frm_principal.rdb_consulta"))
		return false;		
	return true;
}

function saldoConsumo(isSCI) {
	var funcao = "<?=constantes::$CD_FUNCAO_LISTAR?>";	
	var link ="<?=getLinkManter("indexSaldo.php")?>?funcao=" + funcao;
	if(isSCI){
		//link ="<?=getLinkManter("indexSaldoSCI.php")?>?funcao=" + funcao;
		link ="<?=getLinkManter("indexSaldo.php")?>?funcao=" + funcao;
	}
	link = link + "&lupa=S"
	abrirJanelaAuxiliar(link,true, false, false);
}

function saldoFinanceiro() {
	var funcao = "<?=constantes::$CD_FUNCAO_LISTAR?>";	
	var link ="<?=getLinkManter("indexSaldoFinanceiro.php")?>?funcao=" + funcao;
	link = link + "&lupa=S"
	abrirJanelaAuxiliar(link,true, false, false);
}

function detalhar(isExcluir) {

	if(!isApenasUmCheckBoxSelecionado("rdb_consulta"))
		return;
	
    if(isExcluir == null || !isExcluir)
        funcao = "<?=constantes::$CD_FUNCAO_DETALHAR?>";
    else
        funcao = "<?=constantes::$CD_FUNCAO_EXCLUIR?>";
    	
    var chave = retornarValoresCheckBoxesSelecionadosComoArray("rdb_consulta")[0];
    //alert(chave);	
	location.href="<?=getLinkManter("detalhar.php")?>&chave=" + chave + "&funcao=" + funcao;
}

function excluir() {
	if(isApenasUmCheckBoxSelecionado("rdb_consulta", true)){
		detalhar(true);
	}else{
		excluirVarios();
	}
}

function excluirVarios() {

	if(!isCheckBoxConsultaSelecionado("rdb_consulta"))
		return;
	
	var funcao = "<?=constantes::$CD_FUNCAO_EXCLUIR_VARIOS?>";	
	var chave = retornarValoresCheckBoxesSelecionadosComoString("rdb_consulta", true);

	//alert("Implementar Funcao." + chave);
	if(confirm("<?=voMensageria::$MSG_CONFIRMACAO_EXCLUSAO_VARIOS?>")){
		//consultar vai como S porque, para excluir varios, eh preciso ter consultado antes
		location.href="confirmar.php?funcao=" + funcao + "&chave=" + chave;
	}	
}

function incluir() {
	location.href="<?=getLinkManter("manter.php", constantes::$CD_FUNCAO_INCLUIR)?>";
	//location.href="manter.php?funcao=<?=constantes::$CD_FUNCAO_INCLUIR?>";
}

function alterar() {
	if(!isCheckBoxConsultaSelecionado("rdb_consulta"))
		return;
        
    <?php
    if($isHistorico){
    	echo "exibirMensagem('Registro de historico nao permite alteracao.');return";
    }
    ?>
    var chave = retornarValoresCheckBoxesSelecionadosComoArray("rdb_consulta")[0];
    //alert(chave);
    location.href="<?=getLinkManter("manter.php",constantes::$CD_FUNCAO_ALTERAR)?>&chave=" + chave;
}

function transferirDadosEvento(sq, ano, cd, tp, cdEspecie, sqEspecie){
	var campoAnoContrato = document.frm_principal.<?=vocontrato::$nmAtrAnoContrato?>;
	var campoCdContrato = document.frm_principal.<?=vocontrato::$nmAtrCdContrato?>;
	var campoTipoContrato = document.frm_principal.<?=vocontrato::$nmAtrTipoContrato?>;
	var campoCdEspecie = document.frm_principal.<?=vocontrato::$nmAtrCdEspecieContrato?>;
	var campoSqEspecie = document.frm_principal.<?=vocontrato::$nmAtrSqEspecieContrato?>;
	var campoSqEvento = document.frm_principal.<?=voContratoEvento::$nmAtrTp?>;

	campoAnoContrato.value = ano;
	campoCdContrato.value = completarNumeroComZerosEsquerda(cd,3);
	campoTipoContrato.value = tp;
	campoCdEspecie.value = cdEspecie;
	campoSqEspecie.value = sqEspecie;
	campoSqEvento.value = sq;
}

function selecionar() {
	if(!isCheckBoxConsultaSelecionado("rdb_consulta"))
		return;
		
	if (window.opener != null) {
		var str = retornarValoresCheckBoxesSelecionadosComoString("rdb_consulta", true);
		//alert(str);						
		window.opener.transferirDadosEventoItens(str);
		window.close();
	}
}

function iniciar(){
	<?php
	submitFormFuncaoListarJS($isFuncaoListar);
	?>
}

</SCRIPT>
<?=setTituloPagina($vo::getTituloJSP())?>
</HEAD>
<BODY class="paginadados" onload="iniciar();">
	  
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
	        <?php	        	
	        require_once (caminho_funcoes . vocontrato::getNmTabela() . "/biblioteca_htmlContrato.php");
	        ?>
            <TR>
	            <TH class="campoformulario" nowrap width="1%">Contrato:</TH>
	            <TD class="campoformulario" colspan=3>
	            <?php	             
	            /*$pArray = array($filtro->voContratoEvento->vocontrato,
	            		constantes::$CD_CLASS_CAMPO_NAO_OBRIGATORIO,
	            		false,
	            		true,
	            		false,
	            		null,	            		
	            		null);
	             
	            getContratoEntradaArrayGenerico($pArray);*/
	             
	            $voContratoFiltro = $filtro->voContratoEvento->vocontrato;	             
	            $arrayComplementoHTML = array (
	            		" ",
	            		" ",
	            		" ",
	            		" multiple ",
	            		" ",
	            );
	            
	            $pNmCampoCdContrato = vocontrato::$nmAtrCdContrato;
	            $pNmCampoAnoContrato = vocontrato::$nmAtrAnoContrato;
	            $pNmCampoTipoContrato = vocontrato::$nmAtrTipoContrato . "[]";
	            $pNmCampoCdEspecieContrato = vocontrato::$nmAtrCdEspecieContrato . "[]";
	            $pNmCampoSqEspecieContrato = vocontrato::$nmAtrSqEspecieContrato;
	            $nmCampoDivPessoaContratada = vopessoa::$nmAtrNome;
	            
	            $arrayNmCamposFormularioContrato[0] = $pNmCampoCdContrato;
	            $arrayNmCamposFormularioContrato[1] = $pNmCampoAnoContrato;
	            $arrayNmCamposFormularioContrato[2] = $pNmCampoTipoContrato;
	            $arrayNmCamposFormularioContrato[3] = $pNmCampoCdEspecieContrato;
	            $arrayNmCamposFormularioContrato[4] = $pNmCampoSqEspecieContrato;
	            $arrayNmCamposFormularioContrato[5] = $nmCampoDivPessoaContratada;
	            
	            $pArray = array($voContratoFiltro,
	            		constantes::$CD_CLASS_CAMPO_NAO_OBRIGATORIO,
	            		false,
	            		true,
	            		false,
	            		null,
	            		$arrayNmCamposFormularioContrato,
	            		$arrayComplementoHTML,
	            		true,
	            );
	             
	            getContratoEntradaArrayGenerico($pArray);
				?>
				</TD>
	        </TR>
			<TR>
	            <TH class="campoformulario" nowrap width="1%">Evento:</TH>
	            <TD class="campoformulario" width="1%" nowrap>
				<?php                        
				$combo = new select(dominioCaracteristicasContrato::getColecao());
				echo "Tipo: ". $combo->getHtmlCombo(voContratoEvento::$nmAtrTp, voContratoEvento::$nmAtrTp, $filtro->voContratoEvento->tp, true, "camponaoobrigatorio", false, "");
				echo " |Sq.: ".getInputText(voContratoEvento::$nmAtrSq, voContratoEvento::$nmAtrSq, complementarCharAEsquerda($filtro->voContratoEvento->sq, "0", 3), "camponaoobrigatorio", 3);
				?>
				</TD>
				<TH class="campoformulario" nowrap width="1%">Documento:</TH>
	            <TD class="campoformulario">
				<?php                        
				$combo = new select(dominioAreaSEFAZ::getColecao());
				$arrayarea = array(voContratoConsumoItem::$nmAtrInArea, voContratoConsumoItem::$nmAtrInArea, $filtro->inArea, true, "camponaoobrigatorio", false, "");
				$arrayarea[13] = true;
				echo " Área: ". $combo->getHtmlComboArray($arrayarea);
				
				$combo = new select(dominioTpDocConsumo::getColecao());
				echo " |Tipo.Doc.: ". $combo->getHtmlCombo(voContratoConsumoItem::$nmAtrTpDoc, voContratoConsumoItem::$nmAtrTpDoc, $filtro->tpDocConsumo, true, "camponaoobrigatorio", false, "");				
				echo " |Id.Doc.SEI.: ".getInputText(voContratoConsumoItem::$nmAtrIdDocSEI, voContratoConsumoItem::$nmAtrIdDocSEI, $filtro->IdDocSEI, "camponaoobrigatorio", 10);				
				echo "<br> |Num.: ".getInputText(voContratoConsumoItem::$nmAtrNumDoc, voContratoConsumoItem::$nmAtrNumDoc, complementarCharAEsquerda($filtro->numDoc, "0", 3), "camponaoobrigatorio", 3);
				echo " Num.doc.Inicial: ". getInputText(filtroManterContratoConsumoItem::$ID_REQ_NumDocInicial, filtroManterContratoConsumoItem::$ID_REQ_NumDocInicial, complementarCharAEsquerda($filtro->numDocInicial, "0", 3), "camponaoobrigatorio", 3);
				echo " a Num.doc.Final: ". getInputText(filtroManterContratoConsumoItem::$ID_REQ_NumDocFinal, filtroManterContratoConsumoItem::$ID_REQ_NumDocFinal, complementarCharAEsquerda($filtro->numDocFinal, "0", 3), "camponaoobrigatorio", 3);
				?>
				</TD>								
	        </TR>	        
	        <TR>
	        <?php
            include_once(caminho_util. "dominioSimNao.php");
            $comboSimNao = new select(dominioSimNao::getColecao());            
            ?>
				<TH class="campoformulario" nowrap width="1%">Item:</TH>
	            <TD class="campoformulario" colspan=3>
	            Cd.Efisco: <INPUT type="text" id="<?=voContratoEventoItem::$nmAtrCdItem?>" name="<?=voContratoEventoItem::$nmAtrCdItem?>"  
	            value="<?php echo($filtro->cdItem);?>" 
	            class="camponaoobrigatorio" size="12"
	            onkeyup="validarCampoNumericoPositivo(this);"
	            >
	            | Lote: <INPUT type="text" id="<?=voContratoEventoItem::$nmAtrSqLote?>" name="<?=voContratoEventoItem::$nmAtrSqLote?>"  
	            value="<?php echo($filtro->sqLote);?>" 
	            class="camponaoobrigatorio" size="3"
	            onkeyup="validarCampoNumericoPositivo(this);"
	            >	            
	            | Período.Registro: 
	            <?php 
	            $idTextDtEfeitos = filtroManterContratoConsumoItem::$ID_REQ_DtRegistroInicial;
	            echo getInputTextData($idTextDtEfeitos, $idTextDtEfeitos, $filtro->dtRegistroInicial);
	            
	            $idTextDtEfeitos = filtroManterContratoConsumoItem::$ID_REQ_DtRegistroFinal;
	            echo " a ".getInputTextData($idTextDtEfeitos, $idTextDtEfeitos, $filtro->dtRegistroFinal);
	             
	            $comboCentralit = new select(dominioProjetosCentralIT::getColecao());
	            $arrayProjetos = array(voContratoConsumoItem::$nmAtrCdItemNivel2, voContratoConsumoItem::$nmAtrCdItemNivel2, $filtro->cdItemNivel2, true, true, "camponaoobrigatorio", true, "");
	            $arrayProjetos[13] = true; 
	            	 
	            echo "| Projetos: ". $comboCentralit->getHtmlComboArray($arrayProjetos);
	            
	            $arrayParamCarac = array($nmCampoCarac, $filtro->inCaracteristicas, null, 1, false, "", false, " ");
	            $arrayParamCarac[12] = true;
	            echo dominioCaracteristicasContratoConsumo::getHtmlChecksBoxArray($arrayParamCarac);	            	            
	            ?> 
	            </TD>                        
        	</TR>
	        <TR>
				<TH class="campoformulario" nowrap width="1%">Valores:</TH>
	            <TD class="campoformulario" colspan=3>
	            Valor:  
	            <INPUT type="text" id="<?=filtroManterContratoConsumoItem::$ID_REQ_VlConsumoInicial?>" name="<?=filtroManterContratoConsumoItem::$ID_REQ_VlConsumoInicial?>"  
	            value="<?=$filtro->vlConsumoInicial;?>"
            	onkeyup="formatarCampoMoedaComSeparadorMilhar(this, 2, event, true);"           		
            	class="camponaoobrigatorioalinhadodireita" size="15">
            	a
            	<INPUT type="text" id="<?=filtroManterContratoConsumoItem::$ID_REQ_VlConsumoFinal?>" name="<?=filtroManterContratoConsumoItem::$ID_REQ_VlConsumoFinal?>"  
	            value="<?=$filtro->vlConsumoFinal;?>"
            	onkeyup="formatarCampoMoedaComSeparadorMilhar(this, 2, event, true);"           		
            	class="camponaoobrigatorioalinhadodireita" size="15">            	

	            |Glosa:  
	            <INPUT type="text" id="<?=filtroManterContratoConsumoItem::$ID_REQ_VlPercGlosaInicial?>" name="<?=filtroManterContratoConsumoItem::$ID_REQ_VlPercGlosaInicial?>"  
	            value="<?=$filtro->vlPercGlosaInicial;?>"
            	onkeyup="formatarCampoMoedaComSeparadorMilhar(this, 2, event, true);"           		
            	class="camponaoobrigatorioalinhadodireita" size="15">
            	a
            	<INPUT type="text" id="<?=filtroManterContratoConsumoItem::$ID_REQ_VlPercGlosaFinal?>" name="<?=filtroManterContratoConsumoItem::$ID_REQ_VlPercGlosaFinal?>"  
	            value="<?=$filtro->vlPercGlosaFinal;?>"
            	onkeyup="formatarCampoMoedaComSeparadorMilhar(this, 2, event, true);"           		
            	class="camponaoobrigatorioalinhadodireita" size="15">            	
	            
	            <?php	            
	            echo "| Saldo.Outra.Área?: " . $comboSimNao->getHtmlCombo(voContratoConsumoItem::$nmAtrInAutorizacaoSaldoGestao,
	            		voContratoConsumoItem::$nmAtrInAutorizacaoSaldoGestao,
	            		$filtro->inAutorizacaoSaldoOutraArea, true, "camponaoobrigatorio", false, " ");
	            
	            echo "| Saldo.Negativo: " . $comboSimNao->getHtmlCombo(filtroManterContratoConsumoItem::$ID_REQ_InSaldoNegativo,
	            		filtroManterContratoConsumoItem::$ID_REQ_InSaldoNegativo,
	            		$filtro->inSaldoNegativo, true, "camponaoobrigatorio", false, " ");	            
	            ?> 
	            </TD>                        
        	</TR>        	        	        	                	        	        	        	        
       <?php
        //$comboOrdenacao = new select(voContratoEvento::getAtributosOrdenacao($cdHistorico));        
        //echo getComponenteConsultaFiltro($comboOrdenacao, false, $filtro);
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
                  <TH class="headertabeladadosalinhadocentro" width="1%"><?=getXGridConsulta("rdb_consulta", true)?></TH>
                  <?php 
                  if($isHistorico){					                  	
                  	?>
                  	<TH class="headertabeladados" width="1%">Sq.Hist</TH>
                  <?php 
                  }
                  ?>
                    <TH class="headertabeladados" width="1%" nowrap>Sq.</TH>
                    <TH class="headertabeladados" width="1%" nowrap>Lote</TH>
					<TH class="headertabeladados" width="1%" nowrap >Tipo</TH>
                    <TH class="headertabeladados" width="1%" >Contrato</TH>                    
                    <TH class="headertabeladados" width="1%" nowrap>Efisco</TH>
                    <TH class="headertabeladados" width="1%" nowrap>Item</TH>
                    <TH class="headertabeladados" width="80%" nowrap>Descrição</TH>
                    <TH class="headertabeladados" width="1%" nowrap>Área</TH>
                    <TH class="headertabeladados" width="1%" nowrap>Carac.</TH>
                    <TH class="headertabeladados" width="1%" nowrap>Projeto</TH>
                    <TH class="headertabeladados" width="1%" nowrap>Tp.Doc</TH>
                    <TH class="headertabeladados" width="1%" nowrap>Num.Doc</TH>
                    <TH class="headertabeladados" width="1%" nowrap>Doc.SEI</TH>
					<TH class="headertabeladados" width="1%" nowrap>Dt.Ref</TH>                    
                    <TH class="headertabeladados" width="1%" nowrap >Vl.Unit</TH>
                    <TH class="headertabeladados" width="1%" nowrap >Fator</TH>
                    <TH class="headertabeladados" width="1%" nowrap >Qtd.Original</TH>
                    <TH class="headertabeladados" width="1%" nowrap >Vl.Original</TH>                   
                    <TH class="headertabeladados" width="1%" nowrap >Glosa</TH>                     
                    <TH class="headertabeladados" width="1%" nowrap >Qtd</TH>
                    <TH class="headertabeladados" width="1%" nowrap >Valor</TH>                    
                </TR>
                <?php								
                if (is_array($colecao))
                        $tamanho = sizeof($colecao);
                else 
                        $tamanho = 0;
                                
                $colspan=21+1;
                if($isHistorico){
                	$colspan++;
                }
                
                for ($i=0;$i<$tamanho;$i++) {
                		$registro = $colecao[$i];
                		$voAtualContratoConsumo = new voContratoConsumoItem();
                		$voAtualContratoConsumo->getDadosBanco($registro);
                		
                		$voAtualcontratoev = new voContratoEvento();
                		$voAtualcontratoev->getDadosBanco($registro);
                		
                		$voAtual = new voContratoEventoItem();
                        $voAtual->getDadosBanco($registro);  
                                                
                        $vocontratoAtual = $voAtualcontratoev->vocontrato;
                        //$vocontratoAtual->getDadosBanco($registro);
                        $empresa = $registro[vopessoa::$nmAtrNome];
                        $contrato = $vocontratoAtual->getCodigoContratoFormatado(true,true);
                        if(isAtributoValido($empresa)){
                        	$contrato .= ": ".$empresa;
                        }  
                        
                        $dsCaracteristicas = $vocontratoAtual->inCaracteristicas;
                        $dsCaracteristicas = dominioCaracteristicasContrato::getDescricaoColecaoChave($dsCaracteristicas, false, dominioCaracteristicasContrato::getColecaoConsulta());
                        
                        $tipo = $voAtualcontratoev->tp;
                        $tipo = getTextoHTMLDestacado(dominioTipoContratoEvento::getDescricao($tipo), dominioTipoContratoEvento::getCorTipoEvento($tipo), false);
                        
                        $qtdSaldo = $registro[filtroManterContratoConsumoItem::$nmColQtdTotal];
                        $vlSaldo = $registro[filtroManterContratoConsumoItem::$nmColVlConsumoTotal];
                        $nmclasscelula = "tabeladados";
                        if(floatval($vlSaldo) == 0){
                        	$nmclasscelula = "tabeladadosdestacado";
                        }else if($vlSaldo < 0){
                        	$nmclasscelula = "tabeladadosdestacadovermelho";
                        }
                        
                        $tpdoc = $voAtualContratoConsumo->tpDoc;
                        $classTDvermelho = "tabeladadosdestacadovermelho";
                        $classTDTpDoc = "tabeladadosdestacadoazul";
                        if($tpdoc == dominioTpDocConsumo::$CD_DOC_FATURA){
                        	$classTDTpDoc = "tabeladadosdestacadovermelho";
                        }
                        $classvloriginal = "tabeladadosdestacado";
                        
                        $temGlosa = $voAtualContratoConsumo->vlPercGlosa > 0;
                        $classGlosa = "tabeladados";
                        if($temGlosa){
                        	$classGlosa = $classTDvermelho;
                        }
                        
                        $area = $voAtualContratoConsumo->inArea;
                        $classTabelaDadosArea = "tabeladadosdestacadovermelhoclaro";
                        if($area == dominioAreaSEFAZ::$IN_AREA_MEIO){
                        	$classTabelaDadosArea = "tabeladadosdestacadoazulclaro";
                        }      
                        
                        $dsCaracteristicasConsumo = $voAtualContratoConsumo->inCaracteristicas;
                        $classTabelaDadosFonte = "tabeladados";                        
                        $isfontetesouro = existeItemNoArrayOuString(dominioCaracteristicasContratoConsumo::$CD_SALDO_TESOURO, $dsCaracteristicasConsumo);
                        $isfonteProfisco = existeItemNoArrayOuString(dominioCaracteristicasContratoConsumo::$CD_SALDO_PROFISCO, $dsCaracteristicasConsumo);
                        if($isfontetesouro){
                        	$classTabelaDadosFonte = "tabeladadosdestacadoamarelo";
                        }elseif($isfonteProfisco){
                        	$classTabelaDadosFonte = "tabeladadosdestacadoazul";
                        }
                        $dsCaracteristicasConsumo = dominioCaracteristicasContratoConsumo::getDescricaoColecaoChave($dsCaracteristicasConsumo, false);
                        
                        echo getHTMLAbreTRConsulta($voAtualContratoConsumo);
                ?>
                    <TD class="tabeladados">                    
                    <?php echo getHTMLCheckBoxConsulta("rdb_consulta", "rdb_consulta", $voAtualContratoConsumo);?>					
                    </TD>
                  <?php                  
                  if($isHistorico){                  	
                  	?>
                  	<TD class="tabeladados"><?php echo complementarCharAEsquerda($colecao[$i][voContratoEvento::$nmAtrSqHist], "0", TAMANHO_CODIGOS);?></TD>
                  <?php 
                  }
                  $cdItemEfisco = $voAtual->cdItem;
                  ?>                    
                    <TD class="tabeladados" width="1%" nowrap><?=complementarZerosAEsquerda($voAtualContratoConsumo->sq);?></TD>
                    <TD class="tabeladados" width="1%" nowrap><?=getTextoHTMLNegrito(complementarZerosAEsquerda($voAtual->sqLote));?></TD>
                    <TD class="tabeladados" width="1%" nowrap><?php echo $tipo;?></TD>
                    <TD class="tabeladados" nowrap><?php echo $contrato;?></TD>                    
                    <TD class="tabeladados" width="1%" nowrap><?=getTextoHTMLNegrito($cdItemEfisco);?></TD>
                    <TD class="tabeladados" ><?=getTextoHTMLNegrito(dominioItemEfiscoCentralIT::getCdItemARP($cdItemEfisco));?></TD>
                    <TD class="tabeladados" ><?=dominioItemEfiscoCentralIT::getDsItemARP($cdItemEfisco);?></TD>
                    <TD class="<?=$classTabelaDadosArea?>" ><?=dominioAreaSEFAZ::getDescricao($area);?></TD>
                    <TD class="<?=$classTabelaDadosFonte?>" ><?=$dsCaracteristicasConsumo;?></TD>
                    <TD class="tabeladados" ><?=dominioProjetosCentralIT::getDescricao($voAtualContratoConsumo->cdItemNivel2);?></TD>
                    <TD class="<?=$classTDTpDoc?>" width="1%" nowrap><?=dominioTpDocConsumo::getDescricao($tpdoc);?></TD>
					<TD class="tabeladados" width="1%" nowrap><?=complementarZerosAEsquerda($voAtualContratoConsumo->numDoc,3);?></TD>
                    <TD class="tabeladados" width="1%" nowrap><?=getDocExibicaoPadraoEconti($voAtualContratoConsumo->idDocSEI);?></TD>                    
                    <TD class="tabeladados" width="1%" nowrap><?=getData($voAtualContratoConsumo->dtReferencia);?></TD>
                    <TD class="tabeladados" width="1%" nowrap><?=getMoeda($voAtual->vlUnitario,4);?></TD>
                    <TD class="tabeladados" width="1%" nowrap><?=getMoeda($voAtual->fator);?></TD>
					<TD class="<?=$classvloriginal?>" width="1%" nowrap><?=getMoeda($voAtual->qtd);?></TD>
                    <TD class="<?=$classvloriginal?>" width="1%" nowrap><?=getMoeda($voAtual->vlItem);?></TD>
                    <TD class="<?=$classGlosa?>" width="1%" nowrap><?=getMoeda($voAtualContratoConsumo->vlPercGlosa);?>%</TD>                    
					<TD class="tabeladados" width="1%" nowrap><?=getMoeda($voAtualContratoConsumo->qtd);?></TD>
                    <TD class="tabeladados" width="1%" nowrap><?=getMoeda($voAtualContratoConsumo->vlConsumo);?></TD>                    
                </TR>					
                <?php
				}	
				
				echo $filtro->getHTMLColunasTotalizadores($colspan);								
                ?>
                <TR>
                    <TD class="tabeladadosalinhadocentro" colspan=<?=$colspan?>><?=$paginacao->criarLinkPaginacaoGET()?></TD>
                </TR>				
                <TR>
                    <TD class="totalizadortabeladadosalinhadodireita" colspan=<?=$colspan?>>Total de registro(s) na página: <?=$i?></TD>
                </TR>
                <TR>
                    <TD class="totalizadortabeladadosalinhadodireita" colspan=<?=$colspan?>>Total de registro(s): <?=$numTotalRegistros?></TD>
                </TR>
                
                <?php
                //$filtro = new filtroManterContratoConsumoItem();
                $incarac = $filtro->inCaracteristicas;
                if(isAtributoValido($incarac)){
                	$fontetesouro = dominioCaracteristicasContratoConsumo::$CD_SALDO_TESOURO;
                	$fonteprofisco = dominioCaracteristicasContratoConsumo::$CD_SALDO_PROFISCO;
                	
                	$isTesouroSelecionado = existeItemNoArrayOuString($fontetesouro, $incarac);
                	$isProfiscoSelecionado = existeItemNoArrayOuString($fonteprofisco, $incarac);                	
                	
                	$arraytotalizador = $filtro->getColecaoTotalizadores();
                	$vlTotalizado = $arraytotalizador[voContratoConsumoItem::$nmAtrVlConsumo];
                	
                	if($isTesouroSelecionado){
                		$saldo = voContratoQTDCentralIT::getSaldoPorFonteRecurso($fontetesouro, $filtro->inArea, false);
                		//varDumpAdmin($saldo);
                		
                		$saldo = $saldo - $vlTotalizado;
                		$saldoMoeda = getMoeda($saldo);
                		$descricao = "SALDO TESOURO";
                		$descricao = getTextoHTMLDestaqueAmarelo("$descricao : $saldoMoeda");
                		echo "<TR><TD class=totalizadortabeladadosalinhadodireita colspan=$colspan>$descricao</TD></TR>";
                	}
                	
                	if($isProfiscoSelecionado){
                		$saldo = voContratoQTDCentralIT::getSaldoPorFonteRecurso($fonteprofisco, $filtro->inArea, false);
                		//varDumpAdmin($saldo);
                		$saldo = $saldo - $vlTotalizado;
                		//varDumpAdmin($vlTotalizado);
                		if($saldo < 0){
                			$descricao = "SALDO NEGATIVO, VERIFICAR CALCULO UTILIZADO! ";
                		}
                		$saldoMoeda = getMoeda($saldo);
                		
                		$descricao .= "SALDO PROFISCO";
                		$descricao = getTextoHTMLDestaqueAmarelo("$descricao : $saldoMoeda");
                		echo "<TR><TD class=totalizadortabeladadosalinhadodireita colspan=$colspan>$descricao</TD></TR>";
                	}
                	 
                }												
                ?>                				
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
                            <?php 
                            if(isUsuarioAdmin()){
                                echo getBotoesRodape();
                            }
                            ?>
							<!-- <TD class="botaofuncao"><?=getBotao("bttSaldo", "Saldo.Total", 'botaofuncaog', false, "onClick='javascript:saldoConsumo();' accesskey='s'")?></TD>-->
							<TD class="botaofuncao"><?=getBotao("bttSaldoSCI", "Saldo", 'botaofuncaog', false, "onClick='javascript:saldoConsumo(true);' accesskey='s'")?></TD>
							<TD class="botaofuncao"><?=getBotao("bttSaldoFinanceiro", "Saldo.Fin", 'botaofuncaog', false, "onClick='javascript:saldoFinanceiro();' accesskey='f'")?></TD>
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