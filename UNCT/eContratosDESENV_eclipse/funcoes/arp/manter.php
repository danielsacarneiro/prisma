<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_util."selectExercicio.php");

try{
	//inicia os parametros
	inicioComValidacaoUsuario(true);

	//$vo = new voARP();
	$vo = new voARP();
	$funcao = @$_GET["funcao"];

	$readonly = "";
	$isInclusao = $funcao == constantes::$CD_FUNCAO_INCLUIR;

	$classChaves = "campoobrigatorio";
	$readonlyChaves = "";

	$nmFuncao = "";
	if($isInclusao){
		$nmFuncao = "INCLUIR ";
	}else{
		$classChaves = "camporeadonly";
		$readonlyChaves = "readonly";

		$readonly = "readonly";
		$vo->getVOExplodeChave();
		//varDumpAdmin($vo);
		$isHistorico = ($vo->sqHist != null && $vo->sqHist != "");

		$dbprocesso = $vo->dbprocesso;
		$colecao = $dbprocesso->consultarPorChaveTela($vo, $isHistorico);
		$vo->getDadosBanco($colecao);

		putObjetoSessao($vo->getNmTabela(), $vo);

		$nmFuncao = "ALTERAR ";
	}

	$titulo = $vo->getTituloJSP();
	$titulo = $nmFuncao . $titulo;
	setCabecalho($titulo);
	
	$idCampoCarac =  voARP::$nmAtrInCaracteristicas;
	$nmCampoCaracteristicasHtml = $idCampoCarac ."[]";
	
	$nmCampoDocPessoa = voARP::$nmAtrCdDocPessoaContratada;
	$nmCampoPessoaDs = vocontrato::$nmAtrContratadaContrato;
	$nmCampoDocPessoaArray = $nmCampoDocPessoa ."[]";
	$nmCampoPessoaDsArray = $nmCampoPessoaDs . "[]";
	?>
<!DOCTYPE html>
<HEAD>

<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_principal.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_text.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_select.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_checkbox.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_datahora.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_pessoa.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_moeda.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_oficio.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_ajax.js"></script>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_cnpfcnpj.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_contrato.js"></SCRIPT>

<SCRIPT language="JavaScript" type="text/javascript">

function validaCampoContratada() {
	var camposDs = document.getElementsByName("<?=$nmCampoPessoaDsArray?>");
	var camposDoc = document.getElementsByName("<?=$nmCampoDocPessoaArray?>");
	var i;
	var tam = camposDs.length;
	for (i=0;i<camposDs.length;i++){
		var camposDsTemp = camposDs[i];
		var camposDocTemp = camposDoc[i];
		if (camposDocTemp != null && !isCampoCNPFouCNPJValido(camposDocTemp, true)){
			return false;		
		}	
	}
	return true;
}

// Verifica se o formulario esta valido para alteracao, exclusao ou detalhamento
function isFormularioValido() {
	var documento = document.frm_principal;
	var campoPL = getElementByIdValido("<?=voProcLicitatorio::$nmAtrObjeto?>");
	var campoCPL = getElementByIdValido("<?=voProcLicitatorio::$nmAtrCdCPL?>");
	var isPLObrigatorio = campoCPL != null && campoCPL.value != <?=dominioComissaoProcLicitatorio::$CD_CPL_OUTROS?>; 
	if(isPLObrigatorio && (campoPL == null || campoPL.value == "")){
		exibirMensagem("Cadastre o Processo licitatório relacionado.");
		return false;
	} 
		
	if (!validaCampoContratada()){
		return false;		
	}	

	if (!isCampoTextoValido(document.frm_principal.<?=voARP::$nmAtrCdOrgaoGestor?>, true, 1, <?=TAMANHO_CODIGOS?>, true)){
		exibirMensagem("Selecione o Órgão Gestor!");
	    return false;
	}	

	var campoDataInicial = documento.<?=voARP::$nmAtrDtVigenciaInicio?>;
	var campoDataFinal = documento.<?=voARP::$nmAtrDtVigenciaFim?>;
	var campoDataAssinatura = documento.<?=voARP::$nmAtrDtAssinatura?>;
	var dataInicial = campoDataInicial.value;
	var dataAssinatura = campoDataAssinatura.value;
	//var dataAssinatura = campoDataAssinatura.value;
	//function isPeriodoValido(pCampoDataInicial, pCampoDataFinal, pColocarFocoNaDataFinal, pInCampoDataFinalOpcional, pInCampoDataInicialObrigatoria, pSemMensagem, pInNaoPermitirDatasIguais) {
	if(!isPeriodoValido(campoDataInicial, campoDataFinal, true, true)){
		return false;
	}

		if(!isPeriodoValido(campoDataAssinatura, campoDataInicial, false, true, false, true)){
			//(pCampoDataInicial, pCampoDataFinal, pColocarFocoNaDataFinal, pInCampoDataFinalOpcional, pInCampoDataInicialObrigatoria, pSemMensagem, pInNaoPermitirDatasIguais) {
			exibirMensagem("A data de assinatura deve ser anterior ao início da vigência.");
			return false;
		}

		if(!isPeriodoValido(campoDataAssinatura, campoDataInicial, true, true, false, true)){
			exibirMensagem("A data de assinatura não deve ser posterior ao início da vigência.");
			return false;
		}

	var campoCaracteristicas = documento.<?=$idCampoCarac?>;
	var nmCampoCaracteristicas = "<?=$nmCampoCaracteristicasHtml?>";			
	if(!isCheckBoxSelecionado(nmCampoCaracteristicas, true)){
		exibirMensagem("Selecione pelo menos um item 'Características'.");		
		return false;		
	}

	return true;
}

function transferirDadosOrgaoGestor(cdGestor, dsGestor, inLicitante) {
	if(inLicitante != "S"){
		exibirMensagem("Órgão selecionado não é licitante.");
		return;	
	}

	var campocpl = getElementByIdValido("<?=voProcLicitatorio::$nmAtrCdCPL?>");
	if(campocpl != null){		
		if(cdGestor != <?=dominioCaracteristicasGestor::$CD_ORGAO_SEFAZ?>){
			campocpl.value = <?=dominioComissaoProcLicitatorio::$CD_CPL_OUTROS?>; 
		}	
	}

	document.getElementsByName("<?=voARP::$nmAtrCdOrgaoGestor?>").item(0).value = completarNumeroComZerosEsquerda(cdGestor, <?=TAMANHO_CODIGOS?>);
	document.getElementsByName("<?=vogestor::$nmAtrDescricao?>").item(0).value = dsGestor;
	
	carregaCdProximoARP();
	carregaDadosPL();
}

function transferirDadosPessoa(cd, nm, doc) {
	var camposDs = document.getElementsByName("<?=$nmCampoPessoaDsArray?>");
	var camposDoc = document.getElementsByName("<?=$nmCampoDocPessoaArray?>");
	var i;
	var tam = camposDs.length;
	for (i=0;i<camposDs.length;i++){
		var camposDsTemp = camposDs[i];
		var camposDocTemp = camposDoc[i];
		//se tam == 1, eh pq so tem ele, ai vai no proprio campo, mesmo que nao vazio
		//se nao, procura o ultimo vazio
		if(tam == 1 || !isAtributoValido(camposDsTemp.value)){
			camposDsTemp.value = nm;
			camposDocTemp.value = doc;
			formatarCampoCNPFouCNPJ(camposDocTemp);
			break;
		} 
	}
	/*campoDoc = document.getElementById("<?=voARP::$nmAtrCdDocPessoaContratada?>"); 
	campoDoc.value = doc;
	document.getElementById("<?=vocontrato::$nmAtrContratadaContrato?>").value = nm;
	formatarCampoCNPFouCNPJ(campoDoc);*/
}

function cancelar() {
	location.href="<?=getLinkRetornoConsulta()?>";
}

function carregaCdProximoARP(){
	var cd = document.getElementById("<?=voARP::$nmAtrCd?>").value;
	var ano = document.getElementById("<?=voARP::$nmAtrAno?>").value;
	var cdOrgao = document.getElementById("<?=voARP::$nmAtrCdOrgaoGestor?>").value;
	pNmCampoDiv = "<?=voARP::$ID_REQ_PROXIMO_SQ?>";

	var isChavePermiteConsulta = ano != "" && cdOrgao != "";
	var isCdInserido = cd != null && cd != "";
		
	if(isChavePermiteConsulta){
		//fica assim por conta do formato da chave do vocontrato
		var str = ano + CD_CAMPO_SEPARADOR + cd + CD_CAMPO_SEPARADOR + cdOrgao;

		if(!isCdInserido){			
			//vai buscar o proximo termo quando possivel para exibir na tela
			link = "../arp/campoSqProximoTermo.php";
			//biblio ajax
			getDadosPorChaveGenerica(str, link, pNmCampoDiv);
			return;			
		}
			
	}else{
		//limpa o campodiv da contratada
		limpaCampoDiv(pNmCampoDiv);		
	}
}

function carregaDadosPL(){
	var campoAnoPL = getElementByIdValido("<?=voProcLicitatorio::$nmAtrAno?>");
	var campoCdPL = getElementByIdValido("<?=voProcLicitatorio::$nmAtrCd?>");
	var campoCdCPL = getElementByIdValido("<?=voProcLicitatorio::$nmAtrCdCPL?>");	
	var campoMod = getElementByIdValido("<?=voProcLicitatorio::$nmAtrCdModalidade?>");
	var campoCdOrgao = getElementByIdValido("<?=voARP::$nmAtrCdOrgaoGestor?>");

	var cd = parseFloat(campoCdPL.value);
	var ano = parseFloat(campoAnoPL.value);	
	var cdMod = campoMod.value;
	var cdCPL = campoCdCPL.value;
	var cdOrgao = campoCdOrgao.value;
	var sqHist = "";

	if( cd > 0 && ano > 0 && cdMod != null && cdMod != "" && cdOrgao != null && cdOrgao != ""){
		item = ano + '<?=CAMPO_SEPARADOR?>' + cd + '<?=CAMPO_SEPARADOR?>' + cdMod + '<?=CAMPO_SEPARADOR?>' 
				+ sqHist + '<?=CAMPO_SEPARADOR?>' + cdCPL + '<?=CAMPO_SEPARADOR?>' + cdOrgao;
		//limparCamposItem();
		//vai no ajax
		getDadosPorChaveGenerica(item, "../proc_licitatorio/campoDadosPL.php", "<?=voProcLicitatorio::$ID_REQ_PROXIMO_SQ_PL?>");
	}
}

function getDiferencaDiasVigencia(){
	var campoDataIni = document.getElementById("<?=voARP::$nmAtrDtVigenciaInicio?>");
	var campoDataFim = document.getElementById("<?=voARP::$nmAtrDtVigenciaFim?>");
	var campoNumDias = document.getElementById("<?=vocontrato::$ID_REQ_NumDias?>");

	var pDataInicial = campoDataIni.value;
	var pDataFinal = campoDataFim.value;
	campoNumDias.value = getQtDias(pDataInicial, pDataFinal);
}

function transferirDadosDemanda(pArray){
	var campoAnoDemanda = document.getElementById("<?=voDemanda::$nmAtrAno?>");
	var campoCdDemanda = document.getElementById("<?=voDemanda::$nmAtrCd?>");

	campoAnoDemanda.value = pArray[0];
	campoCdDemanda.value = completarNumeroComZerosEsquerda(pArray[1],3);
	
}

function confirmar() {
	return confirmarFormulario("<?=voMensageria::$MSG_INFORMAR_SUPORTE?>");
}

function iniciar(){
	//carregaDadosContrato();
	//formataForm(false);
	//getValorItem();
	carregaDadosPL();
}

</SCRIPT>
<?=setTituloPagina($vo->getTituloJSP())?>
</HEAD>
<BODY class="paginadados" onload="iniciar();">
	  
<FORM name="frm_principal" method="post" action="<?=getFuncaoFormSubmit()?>" onSubmit="return confirmar();">

<INPUT type="hidden" id="funcao" name="funcao" value="<?=$funcao?>">
 
<TABLE id="table_conteiner" class="conteiner" cellpadding="0" cellspacing="0">
    <TBODY>
		<TR>
		<TD class="conteinerfiltro"><?=cabecalho?></TD>
		</TR>
        <TR>
            <TD class="conteinerfiltro">
            <DIV id="div_filtro" class="div_filtro">
            <TABLE id="table_filtro" class="filtro" cellpadding="0" cellspacing="0">
            <TBODY> 
		<TR>
            <TH class="campoformulario" nowrap>Data Assinatura:</TH>
            <TD class="campoformulario"  colspan="1">
            	<INPUT type="text" 
            	       id="<?=voARP::$nmAtrDtAssinatura?>" 
            	       name="<?=voARP::$nmAtrDtAssinatura?>" 
            			value="<?=getData($vo->dtAssinatura);?>"
            			onkeyup="formatarCampoData(this, event, false);" 
            			class="camponaoobrigatorio" 
            			size="10" 
            			maxlength="10" required><?=$msgAssinatura?>
			</TD>
	        <TH class="campoformulario" nowrap width="1%"><?=voDemanda::getNomeObjetoJSP() . getTextoHTMLTagMouseOver("", "Numeração exclusiva do " . constantes::$nomeSistema);?>:</TH>
	        <TD class="campoformulario">
	            <?php 
	            //require_once (caminho_funcoes . vodemanda::getNmTabela() . "/biblioteca_htmlDemanda.php");	            
	            getCampoDadosDemanda($vo->vodemanda, constantes::$CD_CLASS_CAMPO_OBRIGATORIO);
	            ?>	        
	        </TD>			
           </TR>
		<TR>
            </TD>
	            <TH class="campoformulario" nowrap width="1%">Características:</TH>
	            <TD class="campoformulario" colspan=3>
	            <?php 
	            $itemNenhum = constantes::$CD_OPCAO_NENHUM;
	            $javaScript = "onClick=marcarCheckBoxesExcludentes(this, '$nmCampoCaracteristicasHtml', '$itemNenhum');";
	            $arrayParamCarac = array($nmCampoCaracteristicasHtml, $vo->inCaracteristicas, dominioCaracteristicasARP::getColecao(), 1, false, $javaScript, false, " ");
	            $arrayParamCarac[12] = true;
	            echo dominioCaracteristicasARP::getHtmlChecksBoxArray($arrayParamCarac);
	             ?>
	            </TD>            
        </TR>
			<TR>
			<?php
			$nmTextARP = voarp::$nmAtrARP;
			$textoARP = $vo->arp;
			?>
	            <TH class="campoformulario" nowrap><?=getTextoHTMLTagMouseOver("ARP", "Informe o número completo da ATA, conforme determinado no PL")?>:</TH>
	            <TD class="campoformulario" width="1%" colspan=3>
	            <INPUT type="text" id="<?=$nmTextARP?>" name="<?=$nmTextARP?>"  value="<?php echo($textoARP);?>"  
	            class="campoobrigatorio" size="50" required>	            
	            </TD>
	        </TR>        
			<?php			
	           $selectExercicio = new selectExercicio();
	           $nmEmpresa = $colecao[vopessoa::$nmAtrNome];
	        ?>
			<TR>
		        <TH class="campoformulario" nowrap width="1%">ARP(econti):</TH>
		        <TD class="campoformulario" colspan=3>
		        Órgão Gestor: <INPUT type="text" id="<?=voARP::$nmAtrCdOrgaoGestor?>" name="<?=voARP::$nmAtrCdOrgaoGestor?>" 
		        	value="<?=complementarCharAEsquerda($vo->cdOrgaoGestor, "0", TAMANHO_CODIGOS)?>"  class="camporeadonly" size="5" readonly>
	            <?php 
	            echo "Descrição: " . getDetalhamentoHTML(vogestor::$nmAtrDescricao, vogestor::$nmAtrDescricao, $colecao[vogestor::$nmAtrDescricao]);	            
	            if($isInclusao){
	            	echo getLinkPesquisa("../gestor");
	            	$nmCampos = array(voARP::$nmAtrCdOrgaoGestor,
	            			vogestor::$nmAtrDescricao
	            	);
	            	echo getBorracha($nmCampos,"carregaCdProximoARP()");	            	
	            	?>
	            
				    Número: <INPUT type="text" onkeyup="validarCampoNumericoPositivo(this)" id="<?=voARP::$nmAtrCd?>" name="<?=voARP::$nmAtrCd?>"  value="<?php echo(complementarCharAEsquerda($vo->cd, "0", 3));?>"  
				    class="camponaoobrigatorioalinhadodireita" size="6" maxlength="5" required
				    onBlur='carregaCdProximoARP();'>
			    <?php 
				    echo "Ano: " . $selectExercicio->getHtmlCombo(voARP::$nmAtrAno,voARP::$nmAtrAno, $vo->ano, true, "campoobrigatorio", false, " onChange='carregaCdProximoARP();' required ");
	            }else{
	            	echo getDetalhamentoHTMLCodigoAno($vo->ano, $vo->cd);
	            	echo getInputHidden(voARP::$nmAtrAno,voARP::$nmAtrAno, $vo->ano);
	            	echo getInputHidden(voARP::$nmAtrCd,voARP::$nmAtrCd, $vo->cd);
	            }
	            echo getTagHTMLDIV(voARP::$ID_REQ_PROXIMO_SQ);
			    ?>			    
	        </TR>                          		
			<TR>
		        <TH class="campoformulario" nowrap width="1%">P.L.:</TH>
		        <TD class="campoformulario" colspan=3>		        
		        <?php 		        
		        $arrayParamPL = array($vo->vopl, null, " onChange='carregaDadosPL();' required ", true, voProcLicitatorio::$ID_REQ_PROXIMO_SQ_PL);		        
		        getCampoDadosProcLicitatorioArray($arrayParamPL);
				?>
	        </TR>                          		
<TR>
            <TH class="campoformulario" width="1%" nowrap>Contratada:</TH>
            <TD class="campoformulario" colspan=3>
            <?php
            $doccontratada = $vo->cdDocPessoaContratada;
            $arraydoccontratada = explode(constantes::$CD_CAMPO_SEPARADOR, $doccontratada);
            $ismultiplosfornecedores = sizeof($arraydoccontratada)>1;
            //if(!$ismultiplosfornecedores){
            if(false){
            $nmlupa = "teste1";
            $nmBorracha = "teste2";
            
            $arrayparamnovocomponentecontratada[] = $nmCampoDocPessoa;
            $arrayparamnovocomponentecontratada[] = $nmCampoPessoaDs;
            $arrayparamnovocomponentecontratada[] = $nmlupa;
            $arrayparamnovocomponentecontratada[] = $nmBorracha;
            
            $nmcolecaoComponentecontratada = "arrayVarContratada";
            
            $colecaocomponente = getJSColecaoComoVariavel($arrayparamnovocomponentecontratada, $nmcolecaoComponentecontratada);
            echo getTagHtmlJavaScript($colecaocomponente);
            
            //$jsonclickContratada = "onclick=\"criarNovoComponenteContratada('contratada', $nmcolecaoComponentecontratada)\"";
            $jsonclickContratada = "criarNovoComponenteContratada('contratada', $nmcolecaoComponentecontratada)\"";            
            
            ?>            
	            <INPUT type="text" id="<?=vocontrato::$nmAtrContratadaContrato?>" name="<?=$nmCampoPessoaDsArray?>"  
	            value="<?php echo($nmEmpresa);?>"  class="camporeadonly" size="50" readonly required>
	            | CNPJ/CNPF:
	            <INPUT type="text" id="<?=voARP::$nmAtrCdDocPessoaContratada?>" name="<?=$nmCampoDocPessoaArray?>"  
	            value="<?php echo(documentoPessoa::getNumeroDocFormatado($vo->cdDocPessoaContratada));?>"  
	            onkeyup="formatarCampoCNPFouCNPJ(this, event);" class="camporeadonly" size="20" maxlength="40"  readonly required>
	                    <?php 
	                    //echo getLinkPesquisa("../pessoa");	                    
	                    
	                    $link = "../pessoa";
	                    $link = "javascript:" . $jsOpcional . "abrirJanelaAuxiliar('$link',true, false, false);\" ";	                    
	                    echo getImagemLinkArray(array($link, "lupa.png", $nmlupa));
	                    $nmCamposDocApagar = array(
	                    		vocontrato::$nmAtrContratadaContrato,
	                    		voARP::$nmAtrCdDocPessoaContratada,
	                    );
	                    //echo getBorracha($nmCamposDocApagar, "");
	                    
	                    echo getBorrachaArray(array($nmCamposDocApagar, $nmBorracha));
	                    	                    
	                    echo "&nbsp;" . getImagemLink ("javascript:$jsonclickContratada", "sinal_mais.gif" );
	                    echo "&nbsp;" . getImagemLink ("javascript:limparDiv('contratada')", "sinal_menos.gif" );
	                    ?>
	         <div id='contratada'>           
             </div> 
             <?php
            }else{				
            	//varDumpAdmin($doccontratada);
				$array = array($nmCampoPessoaDs, $nmCampoDocPessoa, $nmEmpresa, $doccontratada, $nmCampoPessoaDsArray, $nmCampoDocPessoaArray);            	
            	$html = getComponenteHTMLContratada($array);
            	echo $html;
            }
             ?>
            </TD>
        </TR>	                	        
		<TR>
            <TH class="campoformulario" nowrap>Validade:</TH>
            <TD class="campoformulario" nowrap width="1%">
            	<INPUT type="text" 
            	       id="<?=voARP::$nmAtrDtVigenciaInicio?>" 
            	       name="<?=voARP::$nmAtrDtVigenciaInicio?>" 
            			value="<?=getData($vo->dtVigenciaInicio)?>"
            			onkeyup="formatarCampoData(this, event, false);" 
            			onBlur='getDiferencaDiasVigencia();'
            			class="camponaoobrigatorio" 
            			size="10" 
            			maxlength="10" required > a
            	<INPUT type="text" 
            	       id="<?=voARP::$nmAtrDtVigenciaFim?>" 
            	       name="<?=voARP::$nmAtrDtVigenciaFim?>" 
            			value="<?=getData($vo->dtVigenciaFim)?>"
            			onkeyup="formatarCampoData(this, event, false);" 
            			onBlur='getDiferencaDiasVigencia();'
            			class="camponaoobrigatorio" 
            			size="10" 
            			maxlength="10" required>
            	<?php
            	//$numDias = getQtdDiasEntreDatas(getDataSQL($dtVigenciaInicial), getDataSQL($dtVigenciaFinal));
            	$numDias = getQtdDiasEntreDatas($dtVigenciaInicial, $dtVigenciaFinal);
            	?>		
            	<INPUT type="text" 
            	       id="<?=vocontrato::$ID_REQ_NumDias?>" 
            	       name="<?=vocontrato::$ID_REQ_NumDias?>" 
            			value="<?php echo($numDias);?>" 
            			class="camporeadonly" 
            			size="4" 
            			readonly> (dias aprox.)
            			
			</TD>
			<TH class="campoformulario" nowrap width="1%">Datas:</TH>
               <TD class="campoformulario">
                    	Proposta: <INPUT type="text" 
                    	       id="<?=voARP::$nmAtrDtProposta?>" 
                    	       name="<?=voARP::$nmAtrDtProposta?>" 
                    			value="<?=getData($vo->dtProposta);?>"
                    			onkeyup="formatarCampoData(this, event, false);" 
                    			class="camponaoobrigatorio" 
                    			size="10" 
                    			maxlength="10" required>
                    			
                    	Publicação: <INPUT type="text" 
                    	       id="<?=voARP::$nmAtrDtPublicacao?>" 
                    	       name="<?=voARP::$nmAtrDtPublicacao?>" 
                    			value="<?=getData($vo->dtPublicacao)?>"
                    			onkeyup="formatarCampoData(this, event, false);" 
                    			class="camponaoobrigatorio" 
                    			size="10" 
                    			maxlength="10" required>                    			
    		</TD>
        </TR>
		<TR>	
	<TH class="campoformulario" nowrap>Valor:</TH>
            <TD class="campoformulario" colspan=3>
            <INPUT type="text" id="<?=voARP::$nmAtrValor?>" name="<?=voARP::$nmAtrValor?>"  value="<?=getMoeda($vo->valor);?>"
            onkeyup="formatarCampoMoedaComSeparadorMilhar(this, 2, event);" 
            class="camponaoobrigatorioalinhadodireita" size="15" required>
            </TD>
        </TR>
        <?php
        if(!$isInclusao){
        ?>
			<TR>
		        <TH class="campoformulario" nowrap width="1%">Documento:</TH>
		        <?php
		        /*		        
		        $arrayRetorno = getHTMLDocumentosContrato($voContrato, false, true);*/
		        $temDocsAExibir = $arrayRetorno[0];
		        $docsAexibir = $arrayRetorno[1];
		        ?>
				<TD class="campoformulario" colspan=3>
				<TABLE id="table_filtro" class="filtro" cellpadding="0" cellspacing="0">
					<TR>
				<?php
				echo $docsAexibir;
				?>			
					</TR>
			    </TABLE>
				</TD>								
			</TR>	
        <?php
        }
        ?>					
			<TR>
            <TH class="campoformulario" nowrap>Objeto:</TH>
            <TD class="campoformulario" colspan="3">
				<textarea rows=5 cols="80" id="<?=voARP::$nmAtrObs?>" name="<?=voARP::$nmAtrObs?>" class="camponaoobrigatorio" required><?php echo($vo->obs);?></textarea>
				<?php 
				$pArrayResponsabilidade = array(
						voARP::$nmAtrDtAssinatura,
						voARP::$nmAtrDtProposta,
						voARP::$nmAtrDtPublicacao,
						voARP::$nmAtrDtVigenciaInicio,
						voARP::$nmAtrDtVigenciaFim,
						voARP::$nmAtrARP,
						voDemanda::$nmAtrAno,
						voDemanda::$nmAtrCd,
				);
				
				echo "<br>".getInputCampoCheckResponsabilidade($pArrayResponsabilidade);
				?>  
			</TD>
        </TR>      	        	
	        <?php
	        if(!$isInclusao){
	            echo "<TR>" . incluirUsuarioDataHoraDetalhamento($vo) .  "</TR>";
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
							<?=getBotoesRodape();?>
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
<?php 
}catch(Exception $ex){
	tratarExcecaoHTML($ex, $vo);
}
?>
