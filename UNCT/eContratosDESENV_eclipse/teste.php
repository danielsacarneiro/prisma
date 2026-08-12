<?php
include_once("config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_util."bibliotecaSEI.php");
include_once(caminho_util."bibliotecaSistemasExternos.php");
include_once(caminho_util."constantes.class.php");

try{	
	//inicia os parametros
	inicio();

	$titulo = "MENU de Funcoes";
	setCabecalho($titulo);
	
	include_once(caminho_util. "dominioTabelas.php");
	include_once(caminho_vos. "stdClassArray.php");
	
	if(!isUsuarioAdmin()){
	    echoo(getMsgHTMLErro("USUARIO NAO EH ADMIN"));
	}
	
	//$objWS = getObjetoComunicacaoSEI();
	

	// -------------------------------------------------------------------------
	// EXECUTANDO A BUSCA
	// -------------------------------------------------------------------------
	
	
	/*$objWS = getObjetoComunicacaoSEI();
	$idunidadegeac = dominioTabelas::getIDUnidadeSEI(dominioTabelas::$CD_UNID_GEAC);	
	$ret = listarAndamentos('1500000070.001383/2025-71', array($objWS, $idunidadegeac));
	
	$std = new stdClassSEIAndamento($ret[0]);*/
	
	/*$colecao = consultarContratosAlerta();
	$registro = $colecao[0];
	$vocontrato = vocontrato::getVOContratoConsolidacaoTermoATUAL($registro);
	varDumpAdmin($vocontrato);
	
	$naoIncluirAlerta = isMaterContrato($vocontrato) && getQtdDiasEntreDatas($vocontrato->dtVigenciaInicial, $vocontrato->dtVigenciaFinal) > 181;
	varDumpAdmin($naoIncluirAlerta);
	varDumpAdmin(getQtdDiasEntreDatas($vocontrato->dtVigenciaInicial, $vocontrato->dtVigenciaFinal));
	varDumpAdmin($registro[filtroConsultarContratoConsolidacao::$NmColQtdDiasParaVencimento]);*/
	
	//limparBlocoDocumento('1033443', true, array(null, dominioTabelas::getIDUnidadeSEI(dominioTabelas::$CD_UNID_GEAC_APOST)));
	//limparBlocoDocumento('1033433');
	
	
	//listarContratosProgramaIntegridadeObrigatorio();
	
	
	//manterDadosContratoPEIntegrado();
	
	
	//imprimeColecao($reteorno);
	
<<<<<<< HEAD
	$vodoc = new voDocumento();
	$vocontrato = new vocontrato();
	$vocontratoinfo = new voContratoInfo();
	//teste consulta PL de UJ desativada metodo $CD_ENDPOINT_LISTAR_PL
	$vocontrato->anoContrato = 2024;
	$vocontrato->cdContrato = 9;
	$vocontrato->tipo = 'U';
	$vocontrato->cdEspecie = 'AP';
	$vocontrato->sqEspecie = 8;
	
	$vocontrato->dtVigenciaInicial = "03/07/2026";
	$colecao = getVOContratoTermoAnterior($vocontrato);
	varDumpAdmin($colecao);
	
	//teste consulta PL pelo numero metodo $CD_ENDPOINT_CONSULTAR_PL
	/*$vocontrato->anoContrato = 2026;
	$vocontrato->cdContrato = 4;
	$vocontrato->tipo = 'P';
	$vocontrato->cdEspecie = 'CM';
	$vocontrato->sqEspecie = 1;*/
	
	//$registrobanco = consultarDadosContratoSistemasExternos($vocontrato);
			
	$vocontratoinfo->getDadosBanco($registrobanco);
	$vocontrato->getDadosBanco($registrobanco);	
	
	/*
	// ==========================================
	// EXEMPLO DE USO PRÁTICO
	// ==========================================	 
	//$array = gerarPdfDeUrl(getLinkContratoPNCPVO($vocontratoinfo), $caminhoDestino);
	//varDumpAdmin($array[0]);
	
	
	/*$cnpj = acessoPNCP::getCNPJPorContrato($vocontrato);	
	$token = acessoPNCP::getTokenAcesso($registrobanco);
	$retorno = acessoSistemasExternos::inserirDocumentoInstrumentoJuridicoGeral(constantes::$CD_FUNCAO_PUBLICAR_PNCP, array($token, $cnpj, $registrobanco));*/	 
		
	
	//$retorno = incluirContratacaoPNCP($vocontrato);
	//$retorno = consultarAmparosLegais();	
	
	/*$stdClassConformidade = new stdClassConformidadeIJ_Modalidade_Amparolegal(null);
	$stdClassConformidade->amparoLegalId = 3; 
	$stdClassConformidade->tipoInstrumentoConvocatorioId = 2;
	$stdClassConformidade->modalidadeId = 1;
	$retorno = consultarConformidadeIJModalidadeAmparoLegal($stdClassConformidade);	
	varDumpAdmin($retorno[0]);*/
	
	
	//$token = acessoSistemasExternos::getTokenAcessoGeral(constantes::$CD_FUNCAO_PUBLICAR_PNCP, $registro);
	//$array = consultarContratoGeral(constantes::$CD_FUNCAO_PUBLICAR_PNCP, array($token, $registro));
	

	//limparBlocoDocumento(1822024);
	
	
	/*$token = acessoRemessaTCE::getTokenAcesso($registrobanco);
	$cnpj = acessoSistemasExternos::$CNPJ_SEFAZ_PROFISCO;
	
	$arrayjson = acessoRemessaTCE::montarArrayJsonPL($registrobanco,$cnpj
	        , acessoRemessaTCE::$CD_ENDPOINT_CONSULTAR_PL, 999307, null, 60057684);
	
	$arrayjson = acessoRemessaTCE::montarArrayJsonPL($registrobanco,$cnpj
	        , acessoRemessaTCE::$CD_ENDPOINT_CONSULTAR_PL);
	
	//unset($arrayjson["codigoUj"]);
	//unset($arrayjson[acessoRemessaTCE::$NmmParametroCdUJ_TCE]);
	//unset($arrayjson["unidadeJurisdicionada"]);
	//unset($arrayjson["numero"]);
	//unset($arrayjson["ano"]);	
	        
	//teste consulta uj desativada
    $urlalternativa = "https://portal.tce.pe.gov.br/remessatcepe/services/licon/api/webservice/processo-licitatorios/listar?id=60057684&unidadeJurisdicionada=999307";
    $urlalternativa = "https://portal.tce.pe.gov.br/remessatcepe/services/licon/api/webservice/processo-licitatorios?id=60057684&unidadeJurisdicionada=999307";
    $urlalternativa = "https://portal.tce.pe.gov.br/remessatcepe/services/licon/api/webservice/processo-licitatorios?numero=14&ano=2024&unidadeJurisdicionada=999307";*/
    
	
	/*$count = 0;
	$array = getMensagemPorPrazoSemAtividadeArray($count, array(null, array(dominioSetor::$CD_SETOR_DILC,dominioSetor::$CD_SETOR_SUAD), true, $id_user, true));
	$msgAlerta = $array[0];
	$colecaoAlerta = $array[1];*/
		
=======
	$vocontrato = new vocontrato();
	/*$vodoc = new voDocumento();
	$vocontratoinfo = new voContratoInfo();
	//teste consulta PL de UJ desativada metodo $CD_ENDPOINT_LISTAR_PL
	$vocontrato->anoContrato = 2026;
	$vocontrato->cdContrato = 4;
	$vocontrato->tipo = 'P';
	//$vocontrato->cdEspecie = 'AP';
	//$vocontrato->sqEspecie = 8;
	
	//$vocontrato->dtVigenciaInicial = "03/07/2026";
	//$colecao = getVOContratoTermoAnterior($vocontrato);
	//varDumpAdmin($colecao);
	*/
	//teste consulta PL pelo numero metodo $CD_ENDPOINT_CONSULTAR_PL
	$vocontrato->anoContrato = 2026;
	$vocontrato->cdContrato = 20;
	$vocontrato->tipo = 'T';
	$vocontrato->cdEspecie = 'CM';
	
	$registrobanco = consultarDadosContratoSistemasExternos($vocontrato);
	unset($registrobanco[voContratoInfo::$nmAtrContratoPNCP]);
	unset($registrobanco[voContratoInfo::$nmAtrAnoContratoPNCP]);
	unset($registrobanco[voContratoInfo::$nmAtrCdContratoPNCP]);
	
	$token = acessoPNCP::getTokenAcesso($registrobanco);
	$cnpj = acessoSistemasExternos::$CNPJ_SEFAZ_TESOURO;
	$array = new stdClassManterSistemasExternos(null);
	$array->token = $token;
	$array->registro = $registrobanco;
	$array->cnpj = $cnpj;
	$ret = consultarPublicacaoContratosPL(constantes::$CD_FUNCAO_PUBLICAR_PNCP, $array);
	varDumpAdmin($ret);
	
			
	//$vocontratoinfo->getDadosBanco($registrobanco);
	//$vocontrato->getDadosBanco($registrobanco);	
	
	/*
	// ==========================================
	// EXEMPLO DE USO PRÁTICO
	// ==========================================	 
	//$array = gerarPdfDeUrl(getLinkContratoPNCPVO($vocontratoinfo), $caminhoDestino);
	//varDumpAdmin($array[0]);
	
	
	/*$cnpj = acessoPNCP::getCNPJPorContrato($vocontrato);	
	$token = acessoPNCP::getTokenAcesso($registrobanco);
	$retorno = acessoSistemasExternos::inserirDocumentoInstrumentoJuridicoGeral(constantes::$CD_FUNCAO_PUBLICAR_PNCP, array($token, $cnpj, $registrobanco));*/	 
		
	
	//$retorno = incluirContratacaoPNCP($vocontrato);
	//$retorno = consultarAmparosLegais();	
	
	/*$stdClassConformidade = new stdClassConformidadeIJ_Modalidade_Amparolegal(null);
	$stdClassConformidade->amparoLegalId = 3; 
	$stdClassConformidade->tipoInstrumentoConvocatorioId = 2;
	$stdClassConformidade->modalidadeId = 1;
	$retorno = consultarConformidadeIJModalidadeAmparoLegal($stdClassConformidade);	
	varDumpAdmin($retorno[0]);	
	//$token = acessoSistemasExternos::getTokenAcessoGeral(constantes::$CD_FUNCAO_PUBLICAR_PNCP, $registro);
	//$array = consultarContratoGeral(constantes::$CD_FUNCAO_PUBLICAR_PNCP, array($token, $registro));
	//limparBlocoDocumento(1822024);
	
	
	$token = acessoRemessaTCE::getTokenAcesso($registrobanco);
	$cnpj = acessoSistemasExternos::$CNPJ_SEFAZ_PROFISCO;	
	$arrayjson = acessoRemessaTCE::montarArrayJsonPL($registrobanco,$cnpj
	        , acessoRemessaTCE::$CD_ENDPOINT_CONSULTAR_PL, 999375, null, 60057684);	
	$arrayjson = acessoRemessaTCE::montarArrayJsonPL($registrobanco,$cnpj
	        , acessoRemessaTCE::$CD_ENDPOINT_CONSULTAR_PL);
		        
	//teste consulta uj desativada
    $urlalternativa = "https://portal.tce.pe.gov.br/remessatcepe/services/licon/api/webservice/processo-licitatorios?numero=27&ano=2025&unidadeJurisdicionada=999375";
    //$urlalternativa = "https://portal.tce.pe.gov.br/remessatcepe/services/licon/api/webservice/processo-licitatorios?numero=27&ano=2025";
    
	$arrayparam[] = $token;
    $arrayparam[] = $cnpj;
    $arrayparam[] = $arrayjson;
    $arrayparam[] = constantes::$CD_FUNCAO_PUBLICAR_TCE;
    $arrayparam[] = $urlalternativa;
    
    $ret = envioRequisicaoSistemasExternos($arrayparam);
    varDumpAdmin($ret);
    */
>>>>>>> refs/remotes/econti/principal
	
	?>

<HTML>

<style>
  .destaque-sublinhado-ondulado {
    text-decoration: underline wavy red; /* Cor, estilo */
  }

  .destaque-sublinhado-pontilhado {
    text-decoration: underline dotted blue;
  }
</style>

<p>Esta palavra tem um <span class="destaque-sublinhado-ondulado">sublinhado ondulado</span>.</p>
<p>Esta palavra tem um <span class="destaque-sublinhado-pontilhado">sublinhado pontilhado</span>.</p>

2.
<style>
  .destaque-circulo {
    display: inline-block;
    border: 2px solid green;
    border-radius: 50%; /* Cria um cï¿½rculo se largura e altura forem iguais */
    padding: 0.2em 0.4em; /* Ajuste o padding para o tamanho do cï¿½rculo */
  }
</style>

<p>Esta palavra estï¿½ em um <span class="destaque-circulo">cï¿½rculo</span>.</p>

3.
<style>
  .destaque-caixa {
    background-color: lightyellow;
    color: black;
    border: 1px solid orange;
    padding: 0.1em 0.3em;
  }

  .destaque-borda-arredondada {
    background-color: lightyellow;
    border: 2px solid blue;
    border-radius: 5px;
    padding: 0.1em 0.3em;
  }
</style>

<p>Esta palavra estï¿½ em uma <span class="destaque-caixa">caixa de destaque</span>.</p>
<p>Esta palavra tem uma <span class="destaque-borda-arredondada">borda arredondada</span>.</p>
<HEAD>

<link rel="stylesheet" href="estilo.css"/>
<script type="text/javascript" src="jquery-1.4.2.js"></script>

<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>tooltip.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_principal.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_treemenu.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_select.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_text.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_oficio.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_datahora.js"></SCRIPT>

<SCRIPT language="javascript">

function inicio(){
	getDiasBissextoAMAisIntervaloDatas();
}

function getDiasBissextoAMAisIntervaloDatas(){
	var datainicio = "28/02/2023";
	var datafim = "01/03/2028";
	
	var anoinicio = getAnoData(datainicio);
	var anofim = getAnoData(datafim);

	var dif = anofim - anoinicio;
	var qtdAnosBissextos = parseInt(dif/4);

	//se as datas inicio ou fim forem dia 29/02, nao devem contar como bissexto, posto que ja serao contabilizadas na qtd de dias entre as datas

	//presume que os anos inicio e fim sao bissextos pra depois remover caso contrario, dai a soma de +1
	qtdAnosBissextos = qtdAnosBissextos + 1;
	var retorno = qtdAnosBissextos;

	if(!isAnoBissexto(anoinicio) || (isAnoBissexto(anoinicio) && isDataMaior("28/02/"+anoinicio, datainicio, true))){
		alert("removeu ano inicio");
		retorno--;
	}
	if(!isAnoBissexto(anofim) || (isAnoBissexto(anofim) && !isDataMaior("29/02/"+anofim, datafim, true))){
		alert("removeu ano fim");
		retorno--;
	}

	if(retorno < 0){
		retorno = 0;
	}
		
	alert(retorno);
	return retorno;
}

</SCRIPT>
</HEAD>


<BODY CLASS="paginadados" onload=''>
	<FORM name="frm_principal" method="post">
		<INPUT type="hidden" id="id_contexto_sessao" name="id_contexto_sessao" value=""> 
		<INPUT type="hidden" id="evento" name="evento" value=""> 
			<TABLE id="table_conteiner" class="conteiner" cellpadding="0" cellspacing="0">
    			<TBODY>
        			<?php 
        			echo cabecalho;	
        			?>
        			<TR>
            			<TD class="conteinerconteudodados">
            			 <DIV id="div_conteudodados" class="conteudodados">
            				<?=$msgAlerta?>
            			</TD>
        			</TR>        			
    			</TBODY>
			</TABLE>
		</FORM>
</BODY>
<script type="text/javascript" src="script.js"></script>
</HTML>
<?php 
}catch(Exception $ex){
	echo $ex->getTrace() . "<br>";
	echo $ex->getMessage();
	//tratarExcecaoHTML($ex, null, "funcoes/mensagemErro.php");
}
?>
