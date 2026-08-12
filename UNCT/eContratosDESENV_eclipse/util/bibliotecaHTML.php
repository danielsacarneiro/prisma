<?php
include_once (caminho_wordpress . "wp-config.php");
include_once ("mensagens.class.php");
include_once ("constantes.class.php");
include_once ("bibliotecaDataHora.php");
include_once ("dominioPermissaoUsuario.php");
include_once ("dominioSimNao.php");
include_once ("dominioQtdObjetosPagina.php");
include_once ("radiobutton.php");
include_once ("dominioCoresCrescente.php");
include_once ("sessao.php");
include_once (caminho_lib . "filtromanter.php");
include_once (caminho_vos . "vousuario.php");
include_once (caminho_vos . "voUsuarioInfo.php");
require_once (caminho_funcoes . "contrato/dominioTipoContrato.php");
require_once (caminho_funcoes . "usuario_info/biblioteca_htmlUsuario.php");
require_once ("dominioDiaMesAno.php");

// .................................................................................................................

// Class bibliotecaHTML {
function listarObjetoSessaoPorString($param) {
	$arraychave = array_keys($_SESSION);
	$tam = sizeof($_SESSION);
	
	for($i=0; $i<$tam;$i++){
		$chave = $arraychave[$i];
		
		if(existeStr1NaStr2($param, $chave, true)){
			echoo($chave);
		}
	}	
}

function getServicosMenu(){
	$nmTileLArgo = "tileLargo";
	$nmTile = "tile";
	//$arraycores = array("amarelo", "azul", "verde", "vermelho");
	$corcontratos = "azul";
	$cordemanda = "vermelho";
	$corpl = "verde";

	//$corcontratos =  $cordemanda = $corpl = "laranja";
	
	$itensservico[] = array("Documentos", "s01.documento.png", caminho_funcoesHTML . "documento");
	$itensservico[] = array("Órgãos", "s01.orgao.png", caminho_funcoesHTML . "gestor");
	$itensservico[] = array("Pessoas", "s01.pessoa.png", caminho_funcoesHTML . "pessoa", $nmTileLArgo);
	$itensservico[] = array("Registro", "s01.registro.png", caminho_funcoesHTML . "registro_livro");	
	$itensservico[] = array("Mensageria", "S08.mensageria.png", caminho_funcoesHTML . voMensageria::getNmTabela());
		
	if(isUsuarioChefia()){
		$itensservico[] = array("Usuários", "S05.usuarios.png", caminho_funcoesHTML . voUsuarioInfo::getNmTabela(),$nmTile, $cordemanda);
	}
	
	$servicos[] = array("TABELAS", $itensservico);
	
	$itensservico=null;
	$itensservico[] = array("Contratos", "s02.contrato.png", caminho_funcoesHTML . "contrato", $nmTileLArgo, $corcontratos);
	$itensservico[] = array("GERAL", "s02.contrato.geral.png", caminho_funcoesHTML . "contrato_info", $nmTile, $corcontratos);
	$itensservico[] = array("Consolidação", "s02.contrato.consolidacao.png", caminho_funcoesHTML . "contrato_consolidacao", $nmTileLArgo, $corcontratos);
	$itensservico[] = array("Eventos", "s02.contrato.png", caminho_funcoesHTML . "contrato_evento",$nmTile, $corcontratos);
	$itensservico[] = array("Itens", "s02.contrato.png", caminho_funcoesHTML . "contratoev_item",$nmTile, $corcontratos);
	$itensservico[] = array("S.Externos", "s02.contrato.licon.png", caminho_funcoesHTML . "contrato_licon",$nmTile, $corcontratos);
	//if(isUsuarioAdmin()){
		$itensservico[] = array("Consumo", "s02.contrato.consumo.png", caminho_funcoesHTML . voContratoConsumoItem::getNmTabela(),$nmTile, $corcontratos);
	//}
	$servicos[] = array("CONTRATOS", $itensservico);
	
	$itensservico=null;
	$itensservico[] = array("Demandas", "s03.demanda.png", caminho_funcoesHTML . "demanda", $nmTileLArgo, $cordemanda);
	$itensservico[] = array("PAAP", "s05.paap.png", caminho_funcoesHTML . "pa", $nmTile, $cordemanda);
	$itensservico[] = array("Penalidades", "s05.penalidade.png", caminho_funcoesHTML . "pa_penalidade", $nmTile, $cordemanda);
	$itensservico[] = array("Proc Licitatório", "s06.proclic.png", caminho_funcoesHTML . "proc_licitatorio", $nmTileLArgo, $corpl);
	$itensservico[] = array("ARP", "s06.proclic.png", caminho_funcoesHTML . "arp", $nmTile, $corpl);
	if(isUsuarioAdmin()){
		$itensservico[] = array("ARP-Itens", "s06.proclic.png", caminho_funcoesHTML . voARPItem::getNmTabela(),$nmTile, $corpl);
	}	
	$servicos[] = array("DEMANDAS | PAAP | Proc.Licitatório", $itensservico);
	
	$itensservico=null;
	$itensservico[] = array("Compras", "S07.compras.png", caminho_funcoesHTML . voSolicCompra::getNmTabela());
	$itensservico[] = array("Painel", "s08.painel.png", "agendamento.php?".constantes::$ID_REQ_IN_ENVIAR_EMAIL . "=N");
	$servicos[] = array("Compras e PAINEL", $itensservico);
	
	if(isUsuarioAdmin()){
		$itensservico=null;		
		if(isUsuarioExcelentissimo()){			
			$itensservico[] = array("E-MAILS", "S05.alertas.png", "agendamento.php?".constantes::$ID_REQ_IN_ENVIAR_EMAIL ."=S",$nmTile, $cordemanda);
		}
		$servicos[] = array("Administrador", $itensservico);
	}
	
	return $servicos;
}

function getMenuHTML(){
	$servicos = getServicosMenu();
	$nmpastanovomenu = getPastaImagens() . "/novomenu/";
	$linhanovomenu = "<br>";
	for ($i=0; $i < sizeof($servicos); $i++){
		$linha = $servicos[$i];
	
		if(isAtributoValido($linha)){
			$grupo = $linha[0];
			$grupods = "<h><b>Serviço $grupo</b></h>";
			$linhanovomenu .= $grupods;
			$linhanovomenu .= "\n<div class='linha'>";
	
			$arrayitens = $linha[1];
			if($arrayitens != null){
				for ($k=0; $k < sizeof($arrayitens); $k++){
					$itemmenu = $arrayitens[$k];
					$dsitem = $itemmenu[0];
					$nmimagem = $itemmenu[1];
					$link = $itemmenu[2];
	
					$largo = "";
					if($itemmenu[3] != null){
						$largo = $itemmenu[3];
					}
					$cor = $itemmenu[4];
					if($cor == null){
						//$cor = $arraycores[rand(0,3)];
						$cor = "laranja";
					}
	
					$linhanovomenu .= "<a href='$link' class='linkMenu'>";
					$linhanovomenu .= "\n<div class='tile $largo $cor'>";
					//$linhanovomenu .= "\n<div class='circulo'>";
					$linhanovomenu .= getImagem($nmimagem, 50, "$dsitem", $nmpastanovomenu , true);
					$linhanovomenu .= "\n<br><span>".getTextoHTMLNegrito("$dsitem")."</span>";
					$linhanovomenu .= "\n</div>";
					$linhanovomenu .= "</a>";
				}
			}
			$linhanovomenu .= "\n</div>";
		}
	}
	
	return $linhanovomenu;
}

function validaCookieMenu() {
    if(isUsuarioAdmin()){
        $nmatributo = constantes::$COOKIE_MENU;
        $idmenuselecionado = getAtributoHTMLGETouPOST($nmatributo);
        if(isAtributoValido($idmenuselecionado)){
            //setCookieEconti($nmatributo, $idmenuselecionado, getTempoEmSegundosExpiracaoLonga(), "wordpress/UNCT/eContratosDESENV_eclipse/");
            setCookieEconti($nmatributo, $idmenuselecionado, getTempoEmSegundosExpiracaoLonga(), "/");
            //varDumpAdmin(getCookie($nmatributo));
        }
    }
}

function inicio($validarRedirecionamentoEmCasoDeErro = true) {		
	inicioComValidacaoUsuario ( false, $validarRedirecionamentoEmCasoDeErro);		
}

function inicioComValidacaoUsuario($validarPermissaoAcesso, $validarRedirecionamentoEmCasoDeErro = true) {

	setConfigExibicaoErros();	
	session_start ();	
	
	if($validarRedirecionamentoEmCasoDeErro 
			&& !isUsuarioAdmin() 
			&& excecaoSistemaEmManutencao::$FLAG_MANUTENCAO){		
		$ex = new excecaoSistemaEmManutencao();
		//$pagina = url_sistema . "funcoes/mensagemErro.php";
		
		$nmServidor = constantes::$NM_SERVIDOR;
		$pagina = "http://$nmServidor/wordpress/UNCT/eContratosDesenv_eclipse/funcoes/mensagemErro.php";
		
		tratarExcecaoHTML($ex, null, $pagina);
		//header ( "Location: $pagina?texto=" . $msg);
	}	
	
	// include_path = ".:/usr/share/pear:/home/SEU_LOGIN_DE_FTP/SEU_DIRETORIO";
	set_include_path ( dirname ( __FILE__ ) );
	
	$nomeUsuario = "Visitante";
	$idUsuario = "-1";
	// redireciona o user para o login se n tiver logado
	if (is_user_logged_in ()) {
	    $vousuarioinfo = getVOUsuarioInfoLogado();
	    
		$current_user = wp_get_current_user ();
		$nomeUsuario = $current_user->display_name;
		$idUsuario = get_current_user_id ();	
		//wp_redirect('econti.localhost');
	} else {
		if ($validarPermissaoAcesso) {
			auth_redirect ();
		}
	}
	
	validaCookieMenu();
	
	define ( 'id_user', $idUsuario );
	define ( 'vo_user', $vousuarioinfo );
	//echo $idUsuario;
	define ( 'name_user', $nomeUsuario);
	
	define ( 'anoDefault', date ( 'Y' ) );
	define ( 'dtHoje', getDataHoje () );
	define ( 'dtHojeSQL', date ( 'Y/m/d' ) );	
	
}

function getPastaFuncoes(){
	$pasta = "../";
	if(isPastaRaiz()){
		$pasta = caminho_funcoesHTML;
	}
	return $pasta;
}

function getListaFavoritos(){
	$colecao = dominioFavoritos::getColecaoGEAC();
	foreach ($colecao as $item){
		if(is_array($item)){
			$pagina = $item[0]; 
			$titulo = $item[1];
		}else{
			$vo = $item;
			//$vo = new voContratoInfo();
			$pagina = $vo->getNmTabela();
			$titulo = $vo->getTituloJSP();				
		}
		
		$titulo = getStringMinuscula($titulo);
		//$titulo = strtolower($titulo);
 
		//$titulo = mb_strtolower("CONSOLIDAÇÃO");
		//$html .= " | " . getLinkTexto($titulo, "../$pagina/index.php?funcao=" . constantes::$CD_FUNCAO_LISTAR . "&chave=" . $voContratoInfo->getValorChaveHTML(), null, true);
		$pasta = getPastaFuncoes();
		$html .= " | " . getLinkTexto($titulo, $pasta . "$pagina/index.php", null, false, true, "linkbrancofav");
	}
	
	return $html; 
}
function setTituloPagina($titulo, $mail=null) {
    return setTituloPaginaPorNivel ( $titulo, null, null, $mail);
}
function setCabecalho($titulo) {
	return setCabecalhoPorNivel ( $titulo, null );
}
function setCabecalhoEmail($titulo, $mail) {
	return setCabecalhoPorNivel ( $titulo, null , $mail);
}

/** 
 * @param voentidade $voentidade
 * @param string $tituloopcional
 * @return string
 */
function setTituloPaginaVO($voentidade, $tituloopcional=null) {
    if(!isAtributoValido($tituloopcional)){
        $tituloopcional = $voentidade::getNomeObjetoJSP();
    }
    $nmimagemlogosuperior = $voentidade->getNmImagemLogo();    
    return setTituloPaginaPorNivel($tituloopcional, null, $nmimagemlogosuperior);    
}

function setTituloPaginaPorNivel($titulo, $qtdNiveisAcimaEmSeEncontraPagina, $nmimagemlogosuperior=null, $mail=null) {
    if(!isAtributoValido($nmimagemlogosuperior)){
        $nmimagemlogosuperior = constantes::$NM_IMAGEM_LOGO_SISTEMA_LARANJA;
    }
	$pastaCSS = caminho_css;	
	
	$pastaJS = caminho_js;
	$pastaJS = subirNivelPasta ( $pastaJS, $qtdNiveisAcimaEmSeEncontraPagina );
	
	$ehMontagemPorEmail = $mail != null;
	
	if ($titulo == null) {
		$titulo = constantes::$nomeSistema . " :: " . dominioSetor::$DS_SETOR_GEAC;
	} else {
		$titulo = constantes::$nomeSistema . " : $titulo";
	}
	
	$codificacaoHTML = "\n<meta http-equiv='Content-Type' content='text/html; charset=".constantes::$CD_CODIFICACAO_PADRAO_ECONTI."'>";
	$html = $codificacaoHTML;
	$html .= "\n<TITLE>$titulo</TITLE>";	
	
	$pastaCSS = subirNivelPasta ( $pastaCSS, $qtdNiveisAcimaEmSeEncontraPagina );
	if($ehMontagemPorEmail){
	    $pastaCSS = getURLServidorSistema(). "/lib/css/";
	}
	
	$html .= "\n<LINK href='" . $pastaCSS . "econti_novo.css' rel='stylesheet' type='text/css'>\n";
	$html .= "\n<LINK href='" . $pastaCSS . "sefaz_pe.css' rel='stylesheet' type='text/css'>\n";
	$html .= "\n<LINK href='" . $pastaCSS . "econti3_all.css' rel='stylesheet' type='text/css'>\n";
	$html .= "\n<LINK href='" . $pastaCSS . "econti3_bootstrap.css' rel='stylesheet' type='text/css'>\n";
	$html .= "\n<LINK href='" . $pastaCSS . "econti3_bundle.css' rel='stylesheet' type='text/css'>\n";
	
	$pastaImagens = getPastaImagensPorNivel ( $qtdNiveisAcimaEmSeEncontraPagina );
	$html .= "<link rel='icon' href='" . $pastaImagens .  $nmimagemlogosuperior . "' type='image/x-icon'>";
			
	$html .= "\n<SCRIPT language='JavaScript' type='text/javascript' src='" . $pastaJS . "mensagens_globais.js'></SCRIPT>\n";		
	
	return $html;
}
function getPastaImagens() {
	return getPastaImagensPorNivel ( null );
}
function getPastaImagensPorNivel($qtdNiveisAcimaEmSeEncontraPagina) {
	$pastaImagens = subirNivelPasta ( caminho_imagens, $qtdNiveisAcimaEmSeEncontraPagina );
	return $pastaImagens;
}

/**
 * Olá de Recife novamente!

A informação que Locale atual para LC_TIME: bra é a chave para entender o porquê você está vendo os caracteres � (mojibake).
O Problema: bra não é UTF-8
Quando o setlocale(LC_TIME, ...) resulta em bra, isso significa que o sistema operacional 
(muito provavelmente Windows, já que bra é um nome de locale comum lá) está usando uma codificação de caracteres que não é UTF-8 para 
formatar as strings retornadas por strftime(). Geralmente, para bra no Windows, a codificação é Windows-1252 (ou CP1252), 
que é uma variação da ISO-8859-1 e não suporta todos os caracteres acentuados da mesma forma que UTF-8.
 * como o sistema operacional eh windows, ele esta retornando o formato em iso
 * dai a necessidade de converter para utf8, padrao usado pelo econti
 */
function getDataCabecalho(){
    date_default_timezone_set ( 'America/Recife' );
    // Tenta configurar o locale para Português do Brasil.
    // Em ambientes Windows, 'pt_BR' ou 'bra' geralmente resultam em uma codificação como CP1252.
    //setlocale(LC_TIME, 'pt_BR', 'bra', 'Portuguese_Brazil.1252');    
    setlocale ( LC_ALL, 'pt_BR', 'pt_BR.iso-8859-1', 'pt_BR.utf-8', 'portuguese' );
    
    //$current_locale = setlocale(LC_TIME, 0);
    //echo "Locale atual para LC_TIME: " . $current_locale . "\n\n";    
    
    // Confirma o locale ativo para debug (opcional, já sabemos que é 'bra')
    // echo "Locale atual para LC_TIME: " . setlocale(LC_TIME, 0) . "\n\n";
    
    $hour = date ( "H" );
    $minute = date ( "i" );
    $diaExtenso = strftime ( '%A, %d de %B de %Y', strtotime ( 'today' ) ) . ", " . $hour . ":" . $minute;
    
    //primeira letra maiuscula
    $diaExtenso = ucfirst($diaExtenso);
    
    // CONVERTE A STRING OBTIDA PARA UTF-8
    $diaExtenso = utf8_encode($diaExtenso);
    return $diaExtenso;
}

function setCabecalhoPorNivel($titulo, $qtdNiveisAcimaEmSeEncontraPagina, $mail = null) {
	// se precisar fazer o mesmo para pasta menu		
	$pastaMenu = subirNivelPasta ( caminho_menu, $qtdNiveisAcimaEmSeEncontraPagina );
	$nmServidor = constantes::$NM_SERVIDOR;
	$COR_FUNDO = "#003366";
		
	if ($titulo != null) {
		$titulo = " - " . $titulo;
	}
	
	$diaExtenso = "&nbsp;&nbsp;". getDataCabecalho();
	
	$ehMontagemPorEmail = $mail != null; 
	
	//$pastaImagens = getPastaImagensPorNivel( $qtdNiveisAcimaEmSeEncontraPagina );
	$pastaImagens = getEnderecoImagensMais($qtdNiveisAcimaEmSeEncontraPagina, $ehMontagemPorEmail);	
	//const pasta_imagens = $pastaImagens ;
	
	if(!$ehMontagemPorEmail){
		$imagemEntrar = "<img  title='Entrar' src='" . $pastaImagens . "botao_home_laranja.gif' width='20' height='20'>";
		$imagemSair = "<img  title='Sair' src='" . $pastaImagens . "logout.gif' width='25' height='20'>";
		$imagemWordPress = "<img  title='WORDPRESS' src='" . $pastaImagens . "w-logo-white.png' width='25' height='20'>";
		$imagemMetabase = "<img  title='Metabase' src='" . $pastaImagens . "metabase.png' width='25' height='20'>";
		$imagemQlik = "<img  title='Dashboard' src='" . $pastaImagens . "qliksense.png' width='25' height='20'>";
		
		//$imagemSefaz = "<img id=imgLogotipoSefaz src='" . $pastaImagens . "marca_sefaz.png' alt='SEFAZ-PE'>";		
	}else{		
		//$imagemSefaz = "<img src='cid:".email_sefaz::$CD_IMAGEM_SEFAZLOGO."'>";		
		;
	}
	$imagemSefaz = "<img id=imgLogotipoSefaz src='" . $pastaImagens . email_sefaz::$NM_IMAGEM_SEFAZLOGO_HTML. "' alt='SEFAZ-PE'>";
	
	$paginamenuNOVO = "index_novo.php";
	$paginamenu = "index.php";
	
	if(!isLupa()){
		$linkmenu = ", <a class='linkbranco' href='" . $pastaMenu . "$paginamenu' >Menu</a> ";
		$linkmenu .= "<a href='" . $pastaMenu . "login.php?funcao=I' >$imagemEntrar</a>
		<a href='" . $pastaMenu . "login.php?funcao=O' >$imagemSair</a>";
		
		if (isUsuarioAdmin()) {
			$linkmenu .= "<a href='http://$nmServidor/wordpress/wp-admin/' target='_blank'>$imagemWordPress</a> $linkmenuAntigo ";
			//$linkmenu .= "<a href='http://$nmServidor:3000' target='_blank'>$imagemMetabase</a>";
			//$linkQlikSenseEconti = "https://infonegocio.sefaz.pe.gov.br/sense/app/672dadec-db02-45d6-9e18-c6b1bb2d9347";
		}
		
		$linkQlikSenseEconti = $pastaMenu . "dashboard.php";
		$linkmenu .= "<a href='$linkQlikSenseEconti' target='_blank'>$imagemQlik</a>";		
	}
		
	$letreiro = exibirMensagemTemporaria();
	$vousuinfologado = getVOUsuarioInfoLogado();
	$ispaginaConfirmar = existeStringNoNomeDaPagina("confirma");
	$ispaginaERRO = existeStringNoNomeDaPagina("erro");
	$isexibirfavoritos = !isLupa() && !$ispaginaConfirmar && !$ispaginaERRO && isUsuarioVinculoSetor(dominioSetor::$CD_SETOR_GEAC, $vousuinfologado) || isUsuarioVinculoSetor(dominioSetor::$CD_SETOR_DILC, $vousuinfologado);	
	if($isexibirfavoritos){
		$favoritos = "**" . getTextoHTMLDestacado("FAVORITOS", "#E2BE8B", false) . ": " . getListaFavoritos();
	}
	
	//$logoEconti = getImagem(constantes::$NM_IMAGEM_LOGO_SISTEMA, 20);

	$arrayparam = array("#", constantes::$NM_IMAGEM_LOGO_SISTEMA);	
	$arrayparam[7] = true;
	
	$exibirLogo = getURLPaginaPHP() != constantes::$URL_PAGINA_INICIAL_SISTEMA;
	//$arrayDimensoesImagem = $array[8];
	if($exibirLogo){ 
		$logoEconti = getImagemLinkArray($arrayparam);
	}
	
	$titulosistema = "$logoEconti " . constantes::$nomeSistema;	

	if(!$ehMontagemPorEmail){
		$montagemcantosuperiordireito = name_user . $linkmenu;
		$cabecalho .= "		<TABLE id='table_conteiner' class='conteiner' cellpadding='0' cellspacing='0'>
		<TBODY>
		<TR class=headertabeladadospreto>
		<TH valign=bottom> $diaExtenso </TH>
		<TH  width=30% valign=bottom> $letreiro </TH>
		<TH  valign=bottom> $imagemSefaz</TH>		
		</TR>
		<TR>
		<TH class=headertabeladados colspan=2>&nbsp;$titulosistema $titulo $favoritos</TH>
		<TH class=headertabeladadosalinhadodireita width='1%' nowrap>&nbsp" . $montagemcantosuperiordireito . "</TH>
								";
		
	}else{
		$montagemcantosuperiordireito = "Envio automático";
		$cabecalho .= "<TABLE id='table_conteiner' class='conteiner' cellpadding='0' cellspacing='0'>
		<TBODY>
		<TR class=headertabeladadospreto>
		<TH colspan=3> $imagemSefaz $diaExtenso </TH>
		</TR>
		<TR>
		<TH class=headertabeladados colspan=2>&nbsp;$titulosistema $titulo</TH>
		<TH class=headertabeladadosalinhadodireita width='1%' nowrap>&nbsp" . $montagemcantosuperiordireito . "</TH>
								";		
	}
	
	$cabecalho .= "\n
                                </TR>
                        </TBODY>
                    </TABLE>";
	
	if(dominioTabelas::$IS_SERVIDOR_SEI_TREIN && isUsuarioAdmin()){
		$cabecalho .= getTextoHTMLDestaqueAmarelo("AMBIENTE TREINAMENTO - SEI");
	}
	
	if(excecaoSistemaEmManutencao::$FLAG_MANUTENCAO){
		$cabecalho .= getTextoHTMLDestaqueAmarelo("SISTEMA EM MANUTENÇÃO!");
	}
	// <a href='javascript:limparFormulario();' ><img title='Limpar' src='imagens/borracha.jpg' width='20' height='20'></a>
	// <a href='http:/wordpress' ><img title='Home' src='imagens/botao_home_laranja.png' width='20' height='20'></a>
	
	define ( 'cabecalho', $cabecalho );
	//retorna para a funcao setCabecalhoEmail
	return $cabecalho;
}
function complementarZerosAEsquerda($texto, $qtdfinal=3) {
	return complementarCharAEsquerda($texto, "0", $qtdfinal);
}
function complementarCharAEsquerda($texto, $char, $qtdfinal) {
	$retorno = $texto;
	if ($texto != null && $texto != "") {
		$tam = strlen ( "$texto" );
		// echo $tam. "<br>";
		if ($tam < $qtdfinal) {
			for($i = 1; $i <= ($qtdfinal - $tam); $i ++) {
				$retorno = $char . $retorno;
				// echo $retorno."<br>";
			}
		}
	}
	
	return $retorno;
}
function getVarComoStringHTML($string) {
	$retorno = "";
	if ($string != null){
		$retorno = str_ireplace("\"", "'", $string);
	}
	return $retorno;
}
function getMoeda($valorSQL, $qtCasasDecimais=2) {
	$retorno = "";
	if(is_string($valorSQL)){
		$valorSQL = floatval($valorSQL);
	}
	if ($valorSQL == 0 || $valorSQL == null){		
		$retorno = "0,".complementarCharAEsquerda("0", "0", $qtCasasDecimais);
	}else if ($valorSQL != null){
		//para o caso de precisar converter string em numero
		$retorno = number_format ( $valorSQL, $qtCasasDecimais, ',', '.' );	
	}
	return $retorno;
}
function getOrdemAtributos() {
	$varAtributos = array (
			constantes::$CD_ORDEM_CRESCENTE => "Crescente",
			constantes::$CD_ORDEM_DECRESCENTE => "Decrescente" 
	);
	return $varAtributos;
}
function incluirUsuarioDataHoraDetalhamento($voEntidade) {
	$USUARIO_BATCH = constantes::$NM_USUARIO_BATCH;
	$nmusuinclusao = $voEntidade->nmUsuarioInclusao;
	$nmusualteracao = $voEntidade->nmUsuarioUltAlteracao;
	
	if ($voEntidade->cdUsuarioInclusao == null)
		$nmusuinclusao = $USUARIO_BATCH;
	if ($voEntidade->cdUsuarioUltAlteracao == null)
		$nmusualteracao = $USUARIO_BATCH;
	
	$retorno = "";
	if ($voEntidade->dhInclusao != null) {
		$retorno .= "<TR>
		            <TH class='campoformulario' nowrap>Data Inclusão:</TH>
		            <TD class='campoformulario' width='1%'>
		            	<INPUT type='text' 
		            	       id='" . voentidade::$nmAtrDhInclusao . "' 
		            	       name='" . voentidade::$nmAtrDhInclusao . "' 
		            			value='" . getDataHoraSQLComoString ( $voEntidade->dhInclusao ) . "'
		            			class='camporeadonly' 
		            			size='20' 
		            			maxlength='10' readonly>
					</TD>
		            <TH class='campoformulario' width='1%' nowrap>Usuário Inclusão:</TH>
		            <TD class='campoformulario'>
		            	<INPUT type='text' 
		            	       id='" . voentidade::$nmAtrCdUsuarioInclusao . "' 
		            	       name='" . voentidade::$nmAtrCdUsuarioInclusao . "' 
		            			value='" . $nmusuinclusao . "'            			
		            			class='camporeadonly' 
		            			size='20' 
		            			readonly>
					</TD>            					
		        </TR>";
	}
	
	if ($voEntidade->dhUltAlteracao != null) {
		$retorno .= "<TR>
	            <TH class='campoformulario' nowrap>Data Ult.Alteração:</TH>
	            <TD class='campoformulario' width='1%'>
	            	<INPUT type='text'	            	        
	            			value='" . getDataHoraSQLComoString ( $voEntidade->dhUltAlteracao ) . "'
	            			class='camporeadonly' 
	            			size='20' 
	            			maxlength='10' readonly>
	            	<INPUT type='hidden'
	            	       id='" . voentidade::$nmAtrDhUltAlteracao . "' 
	            	       name='" . voentidade::$nmAtrDhUltAlteracao . "' 
	            			value='" . $voEntidade->dhUltAlteracao . "'>
	            					
				</TD>
	            <TH class='campoformulario' nowrap width='1%'>Usuário Ult.Alteração:</TH>
	            <TD class='campoformulario'>
	            	<INPUT type='text' 
	            	       id='" . voentidade::$nmAtrCdUsuarioUltAlteracao . "' 
	            	       name='" . voentidade::$nmAtrCdUsuarioUltAlteracao . "' 
	            			value='" . $nmusualteracao . "'            			
	            			class='camporeadonly' 
	            			size='20' 
	            			readonly>
				</TD>
			</TR>";
	}
	
	if ($voEntidade->sqHist != null) {
		$nmusuHistorico = $voEntidade->nmUsuarioOperacao;
		
		$retorno .= "\n<TR>\n" . "<TH class='textoseparadorgrupocampos' halign='left' colspan='4'>" . "<DIV class='campoformulario' id='div_tramitacao'>&nbsp;&nbsp;Dados da Operação</DIV>" . "</TH>" . "</TR>";
		
		$retorno .= "<TR>
		            <TH class='campoformulario' nowrap>Data:</TH>
		            <TD class='campoformulario'>
		            	<INPUT type='text'
		            	       id='" . voentidade::$nmAtrDhOperacao . "'
		            	       name='" . voentidade::$nmAtrDhOperacao . "'
		            			value='" . getDataHoraSQLComoString ( $voEntidade->dhOperacao ) . "'
		            			class='camporeadonly'
		            			size='20'
		            			maxlength='10' readonly>
					</TD>
		            <TH class='campoformulario' nowrap>Usuário:</TH>
		            <TD class='campoformulario'>
		            	<INPUT type='text'
		            	       id='" . voentidade::$nmAtrCdUsuarioOperacao . "'
		            	       name='" . voentidade::$nmAtrCdUsuarioOperacao . "'
		            			value='" . $nmusuHistorico . "'
		            			class='camporeadonly'
		            			size='20'
		            			readonly>
					</TD>
				</TR>";
	}
	
	// return utf8_decode($retorno);
	return $retorno;
}
function getDsEspecie($voContrato, $porExtenso = true, $omitirEspecieMater=false, $apenasMaterPorExtenso=false, $semcaracterEspecial = false) {
	$retorno = null;
	
	$cdEspecie = $voContrato->cdEspecie;
	$especie = $voContrato->especie;
	//so pega o sq especie para termo diferente do MATER
	if ($cdEspecie != dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER) {
		$sqEspecie = $voContrato->sqEspecie;
	}
	
	$isEspecieMater = $cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER;
	$omitirEspecieMater = $isEspecieMater && $omitirEspecieMater;
	$apenasMaterPorExtenso = $isEspecieMater && $apenasMaterPorExtenso;
	
	if ($especie != null || $cdEspecie != null) {
		$sep_grau = "º";
		if($semcaracterEspecial){
			$sep_grau = "";
		}
		
		if ($sqEspecie != null)
			$sqEspecie = $sqEspecie . $sep_grau;
		
		if ($cdEspecie != null) {
			//$dsEspecie = !$porExtenso?$cdEspecie:dominioEspeciesContrato::getDescricao ( $cdEspecie );			
			if(!$porExtenso){
				if($apenasMaterPorExtenso){
					$cdEspecie = vocontrato::$DS_ESPECIE_MATER;
				}
				
				if(!$omitirEspecieMater){
					$dsEspecie = $cdEspecie;
				}
			}else{
				$dsEspecie = dominioEspeciesContrato::getDescricao ( $cdEspecie );
			}
			
			$retorno = $sqEspecie . $dsEspecie;
		} else
			$retorno = $especie;
	}
	return $retorno;
}
function getBotao($idBotao, $descricao, $classe, $isSubmit, $complementoHTML) {
	$retorno = "";
	$tipo = "button";
	if ($isSubmit)
		$tipo = "submit";
	
	if ($classe == null)
		$classe = "botaofuncaop";
	
	$retorno = "<button id='$idBotao' class='$classe' type='$tipo' $complementoHTML>$descricao</button>";
	
	return $retorno;
}
function getCdLupa() {
	// vem do linkPesquisa ou do campo formulario
	$lupa = getAtributoHTMLGETouPOST(constantes::$ID_REQ_CD_LUPA);
	if (!isAtributoValidoNenhum($lupa)){
		$lupa = "N";
	}
	//echoo("eh lupa?" . $lupa);

	return $lupa;
}
function isMultiSelecao() {
	// vem do linkPesquisa ou do campo formulario
	$flag = @$_GET [constantes::$ID_REQ_MULTISELECAO];
	if ($flag == null || $flag == "") {
		$flag = @$_POST [constantes::$ID_REQ_MULTISELECAO];
	}
	return $flag == "S";
}
function isLupa() {
	$lupa = getCdLupa();
	return $lupa == "S";
}

function getBotaoValidacaoAcesso($idBotao, $descricao, $classe, $isSubmit, $imprimirNaLupa, $imprimirNaManutencao, $todosTemAcesso, $complementoHTML, $voentidade=null) {
	return getBotaoGeral ( $idBotao, $descricao, $classe, $isSubmit, $imprimirNaLupa, $imprimirNaManutencao, $todosTemAcesso, $complementoHTML, "", $voentidade);
}
function getBotaoPorFuncao($idBotao, $descricao, $classe, $isSubmit, $imprimirNaLupa, $imprimirNaManutencao, $complementoHTML, $cdFuncaoBotao, $voentidade=null) {
	return getBotaoGeral ( $idBotao, $descricao, $classe, $isSubmit, $imprimirNaLupa, $imprimirNaManutencao, false, $complementoHTML, $cdFuncaoBotao, $voentidade);
}

function getBotaoGeral($idBotao, $descricao, $classe, $isSubmit, $imprimirNaLupa, $imprimirNaManutencao, $todosTemAcesso, $complementoHTML, $cdFuncaoBotao, $voentidade=null) {
	return getBotaoGeralArray(array($idBotao, $descricao, $classe, $isSubmit, $imprimirNaLupa, $imprimirNaManutencao, $todosTemAcesso, $complementoHTML, $cdFuncaoBotao, $voentidade));
}

function getBotaoReativar($voentidade, $complementoHTML=null, $cdFuncaoBotao=null) {
	
	$idBotao="bttReativar";
	$descricao="Reativar";
	$classe=null;
	$isSubmit=false; 
	$imprimirNaLupa=false;
	$imprimirNaManutencao=true;
	$todosTemAcesso=false;
	
	$nmclass = get_class($voentidade);
	$campo = "document.frm_principal.rdb_consulta";
	
	$complementoHTML .= " onClick='javascript:reativar();' accesskey='r' ";
	
	$js ="function reativar(){
	 if (!isRadioButtonConsultaSelecionado(\"$campo\")){
	 return;
	 }	
	 var confirmacao = confirm(\"Deseja realmente reativar o termo selecionado?\");
	 if(!confirmacao){
	 return false;
	 }	
	 var nmvo = \"$nmclass\";
	 var chave = $campo.value;
	 var url = \"../reativacao.php?vo=\"+nmvo+\"&chave=\" + chave;	
	 abrirJanelaAuxiliar(url, true, false, false);
	 }";
	
	$array = array($idBotao, $descricao, $classe, $isSubmit, $imprimirNaLupa, $imprimirNaManutencao, $todosTemAcesso, $complementoHTML, $cdFuncaoBotao, $voentidade);
	$array[10]=$js;
	return getBotaoGeralArray($array);	
}

function getBotaoGeralArray($array) {	
	$idBotao=$array[0]; 
	$descricao=$array[1]; 
	$classe=$array[2]; 
	$isSubmit=$array[3]; 
	$imprimirNaLupa=$array[4]; 
	$imprimirNaManutencao=$array[5]; 
	$todosTemAcesso=$array[6]; 
	$complementoHTML=$array[7]; 
	$cdFuncaoBotao=$array[8]; 
	$voentidade=$array[9];
	$jsscriptembutido =$array[10];
		
	if($jsscriptembutido){
		$retorno .= getTagHtmlJavaScript($jsscriptembutido);
	}	
	
	$retorno .= getBotao ( $idBotao, $descricao, $classe, $isSubmit, $complementoHTML );
	
	$isLupa = isLupa ();
		
	if ($isLupa) {		
		if (! $imprimirNaLupa){
			$retorno = "";
			//echo "NAO IMPRIME CANCELAR";
		}
	} else {
		// echo "NAO EH LUPA";
		if ($imprimirNaManutencao) {
			if($voentidade != null){
				//verifica se tem funcao na lista branca pelas caracteristicas usu
				$vousuinfo = getVOUsuarioInfoLogado();
				$isfuncaolistabranca = dominioPermissaoUsuario::isFuncaoAcessoListaBranca($voentidade->getNmTabela(), $vousuinfo->inCaracteristicas);	
				
				//var_dump($vousuinfo);				
				
			}
			
			if (!$isfuncaolistabranca && !temPermissao($cdFuncaoBotao) && ! $todosTemAcesso){
				$retorno = "";
			}
		} else
			$retorno = "";
	}
	
	return $retorno;
}

/**
 * utilizado para acessar qualquer manutencao de qualquer entidade nas paginas consulta
 * ver exemplo index da demanda
 * @param string $nmbotao
 * @param string $comTD
 * @param string $htmlextra
 * @return string
 */
function getBotaoManutencao($voentidade, $nmbotao = "Manutenção", $comTD=true, $htmlextra=null) { 
	if($voentidade != null){
		if(!isAtributoValido($chaveHtml)){
			$chaveHtml = $voentidade->getValorChaveHTML();
		}
		//$voentidade = new vocontrato();
		$jsAux = "function abrirTelaManutencaoEntidade(){				
		    if (!isRadioButtonConsultaSelecionado('document.frm_principal.rdb_consulta'))
		            return;				
			\n var chaveconsulta = document.frm_principal.rdb_consulta.value;			
				\n var campohidden = getElementByIdValido(chaveconsulta);
				\n if(campohidden != null){
				\n var chaveHTML = campohidden.value;
				\n var link = \"../"
				. $voentidade->getNmTabela()
				."/index.php?"
						. constantes::$ID_REQ_PERMITE_BOTAO_GERAL_LUPA
						. "=S&funcao=" . constantes::$CD_FUNCAO_LISTAR
						. "&nmVO=" . $voentidade->getNmTabelaStatic(false)
						. "&chave=\" + chaveHTML;
						\n window.open(link, '_blank');
						\n window.close();";
						
		$jsAux  .=  "\n }else{exibirMensagem('Não há registro para manutenção.');}";//fecha o if
		$jsAux  .= "\n }"; //fecha a funcao
				 	
		$jsAux = "\n".getTagHTMLAbreJavaScript() . $jsAux
				. getTagHTMLFechaJavaScript();
		
		$abrirTD = "<TD class='totalizadortabeladadosalinhadocentro'>";
		$fecharTD = "</TD>";
		if(!$comTD){
			$abrirTD = "";
			$fecharTD = "";				
		}
											
		$html .= $jsAux . $abrirTD
						. getBotaoIncluirJanelaAuxiliarJS("bttManutencaoAux", $nmbotao, "onClick=\" javascript:abrirTelaManutencaoEntidade(); \" accesskey='m' $htmlextra", true)
				. "$fecharTD\n";
	}	
	
	return $html;
}
function getBotaoConfirmar($imprimirNaLupa=false) {
	return getBotaoValidacaoAcesso ( "bttconfirmar", "Confirmar", "botaofuncaop", true, $imprimirNaLupa, true, false, " accesskey='c'" );
}
function getBotaoCancelar($imprimirNaLupa=true) {
	return getBotaoValidacaoAcesso ( "bttcancelar", "Cancelar", "botaofuncaop", false, $imprimirNaLupa, true, true, "onClick='javascript:cancelar();' accesskey='r'" );
}
function getBotaoAlterar($imprimirNaLupa=false, $js=null, $voentidade = null) {
	if(!isAtributoValido($js)){
		$js="onClick='javascript:alterar();' accesskey='l'";		
	}
	return getBotaoPorFuncao ( "bttalterar", "Alterar", "botaofuncaop", false, $imprimirNaLupa, true, $js, constantes::$CD_FUNCAO_ALTERAR,$voentidade );
}
function getBotaoExcluir($imprimirNaLupa=false) {
	return getBotaoPorFuncao ( "bttexcluir", "Excluir", "botaofuncaop", false, $imprimirNaLupa, true, "onClick='javascript:excluir();' accesskey='x'", constantes::$CD_FUNCAO_EXCLUIR );
}
function getBotaoIncluir($imprimirNaLupa=false) { 
	// return getBotaoValidacaoAcesso ( "bttincluir", "Incluir", "botaofuncaop", false, false, true, false, "onClick='javascript:incluir();' accesskey='n'" );
	return getBotaoPorFuncao ( "bttincluir", "Incluir", "botaofuncaop", false, $imprimirNaLupa, true, "onClick='javascript:incluir();' accesskey='n'", constantes::$CD_FUNCAO_INCLUIR );
}
function getBotaoDetalhar($javaScriptComplementar = null) {
	return getBotaoValidacaoAcesso ( "bttdetalhar", "Detalhar", "botaofuncaop", false, true, true, true, "$javaScriptComplementar onClick='javascript:detalhar(false);' accesskey='d'" );
}
function getBotaoSelecionar() {
	return getBotaoValidacaoAcesso ( "bttselecionar", "Selecionar", "botaofuncaop", false, true, false, true, "onClick='javascript:selecionar();' accesskey='s'" );
}
function getBotaoFechar() {
    //varDumpAdmin(isLupa());
	return getBotaoValidacaoAcesso ( "bttfechar", "Fechar", "botaofuncaop", false, true, false, true, "onClick='javascript:window.close();' accesskey='f'" );
}

function getBotaoVoltar($descricao = "Repetir") {
    return getBotaoValidacaoAcesso ( "bttvoltar", $descricao, "botaofuncaop", false, true, false, true, "onClick='javascript:voltartela();' accesskey='v'" );
}

function getRodape() {
	$isLupa = isLupa ();
	// aqui guarda a informacao de ser o contexto de LUPA, quando ocultara alguns botoes
	$lupa = "N";
	if ($isLupa)
		$lupa = "S";
	
	$nmobjeto = constantes::$ID_REQ_CD_LUPA;
	
	$retorno = "<INPUT type='hidden' name='$nmobjeto' id='$nmobjeto' value='" . $lupa . "'>\n";
	return $retorno;
}
function getBotoesRodape($voentidade=null) { 
	//return getBotoesRodapeComRestricao ( null );
	return getBotoesRodapeComRestricao(null, false, null, $voentidade);
}
function exibeBotao($arrayBotoesARemover, $nmFuncaoBotao, $usuarioLogadoTemPermissao, $restringeBotaoSemValidarPermissao, $voentidade=null) {
	if($arrayBotoesARemover != null){
		$isFuncaoRemover = existeItemNoArray ( $nmFuncaoBotao, $arrayBotoesARemover );
	} 
	$usuPermissaoSemRestricao = $usuarioLogadoTemPermissao && ! $restringeBotaoSemValidarPermissao;
	
	$vousuinfo = getVOUsuarioInfoLogado(); 
	//$voentidade = new vocontrato();
	$isEntidadeAcessoListaBranca = $voentidade != null && dominioPermissaoUsuario::isFuncaoAcessoListaBranca($voentidade->getNmTabela(), $vousuinfo->inCaracteristicas);
	//echoo("Bom dia =>  $isEntidadeAcessoListaBranca");
	
	//return ! existeItemNoArray ( $nmFuncaoBotao, $arrayBotoesARemover ) || ($usuarioLogadoTemPermissao && ! $restringeBotaoSemValidarPermissao);
	return !$isFuncaoRemover  || $usuPermissaoSemRestricao || $isEntidadeAcessoListaBranca;
}
function getBotoesRodapeManter() {
	// o administrador pode ver todos os botoes
	//$usuarioLogadoTemPermissao = dominioPermissaoUsuario::isAdministrador ( getColecaoPermissaoUsuarioLogado () );
	$usuarioLogadoTemPermissao = dominioPermissaoUsuario::isUsuarioPermissaoIntermediaria();
	$isManutencao = true;
	$isDetalhamento = false;
	// considera que qq funcao chamado que nao sejam as funcoes basicas (alterar, excluir, incluir...) caira nessa opcao
	// marreta: verifica pelo tamanho do nome da funcao
	// um exemplo eh o metodo encaminhar chamado no encaminhamento de demanda (voDemandaTramitacao)
	$html = "";
	if (getBotaoConfirmar () != "")
		$html .= "<TD class='botaofuncao'>" . getBotaoConfirmar () . "</TD>\n";	

	 if (getBotaoCancelar () != "" && ($isDetalhamento || $isManutencao))
	 	$html .= "<TD class='botaofuncao'>" . getBotaoCancelar () . "</TD>\n";

	$html .= getRodape ();

	return $html;
}

function getBotoesRodapeComRestricao($arrayBotoesARemover, $restringeBotaoSemValidarPermissao = false, $arrayBotoesImprimirLupa=null, $voentidade=null) {	
	// o administrador pode ver todos os botoes
	//$usuarioLogadoTemPermissao = dominioPermissaoUsuario::isAdministrador ( getColecaoPermissaoUsuarioLogado () );	
	$dadosUsuLogado = getDadosUsuarioLogado();
	$idusu = $dadosUsuLogado->ID;
	$isUsuVisitante = isUsuarioVisitante($idusu);
	$usuarioLogadoTemPermissao = dominioPermissaoUsuario::isUsuarioPermissaoIntermediaria($dadosUsuLogado);
	
	// falta fazer para os outros botoes
	$temIncluir = exibeBotao ( $arrayBotoesARemover, constantes::$CD_FUNCAO_INCLUIR, $usuarioLogadoTemPermissao, $restringeBotaoSemValidarPermissao );
	$temAlterar = exibeBotao ( $arrayBotoesARemover, constantes::$CD_FUNCAO_ALTERAR, $usuarioLogadoTemPermissao, $restringeBotaoSemValidarPermissao, $voentidade);
	$temExcluir = exibeBotao ( $arrayBotoesARemover, constantes::$CD_FUNCAO_EXCLUIR, $usuarioLogadoTemPermissao, $restringeBotaoSemValidarPermissao );
	$temSelecionar = exibeBotao ( $arrayBotoesARemover, constantes::$CD_FUNCAO_SELECIONAR, $usuarioLogadoTemPermissao, $restringeBotaoSemValidarPermissao );
	//echooAdmin("teste $temSelecionar ");
	//varDumpAdmin($temIncluir);
	
	$isManutencao = false;
	$isDetalhamento = false;
	$funcao = @$_GET ["funcao"]; 
	$isFuncaoIncluir = $funcao == constantes::$CD_FUNCAO_INCLUIR;
	$isFuncaoAlterar = $funcao == constantes::$CD_FUNCAO_ALTERAR;
	
	// considera que qq funcao chamado que nao sejam as funcoes basicas (alterar, excluir, incluir...) caira nessa opcao
	// marreta: verifica pelo tamanho do nome da funcao
	// um exemplo eh o metodo encaminhar chamado no encaminhamento de demanda (voDemandaTramitacao)
	$isMetodoChamadoEspecifico = strlen ( $funcao ) > 2;
	
	//echo $funcao;
	if ($funcao == constantes::$CD_FUNCAO_DETALHAR) {
		$isDetalhamento = true;
	} else if ($funcao == constantes::$CD_FUNCAO_EXCLUIR || $isFuncaoIncluir || $funcao == constantes::$CD_FUNCAO_ALTERAR || $isMetodoChamadoEspecifico) {		
		$isManutencao = true;
	}
	
	$isBotaoPermitidoLupa = getAtributoComoBooleano(getAtributoHTMLGETouPOST(constantes::$ID_REQ_PERMITE_BOTAO_GERAL_LUPA));
	//varDumpAdmin($isBotaoPermitidoLupa);
	if($arrayBotoesImprimirLupa != null){
		$temBotaoExcluirNaLupa = in_array(constantes::$CD_FUNCAO_EXCLUIR, $arrayBotoesImprimirLupa);
		$temBotaoAlterarNaLupa = in_array(constantes::$CD_FUNCAO_ALTERAR, $arrayBotoesImprimirLupa);
	}
	
	$html = "";
	
	if (! $isManutencao && ! $isDetalhamento && getBotaoDetalhar () != "")
		$html .= "<TD class='botaofuncao'>" . getBotaoDetalhar () . "</TD>\n";
	
	$permiteIncluirNaLupa = getBotaoIncluir ($isBotaoPermitidoLupa) != "" && $temIncluir;
	$permiteAlterarNaLupa = getBotaoAlterar($isBotaoPermitidoLupa) != "" && $temAlterar && $temBotaoAlterarNaLupa;
	//varDumpAdmin($permiteIncluirNaLupa);
	
	if (!$isDetalhamento && getBotaoSelecionar () != "" && $temSelecionar && !$isManutencao){
		$html .= "<TD class='botaofuncao'>" . getBotaoSelecionar () . "</TD>\n";
				 
		//permite o botao incluir para aquelas telas que selecionam registros
		if ($permiteIncluirNaLupa && !$isFuncaoIncluir){
			$html .= "<TD class='botaofuncao'>" . getBotaoIncluir ($permiteIncluirNaLupa) . "</TD>\n";
		}
		
		if ($permiteAlterarNaLupa && !$isFuncaoAlterar){
			$html .= "<TD class='botaofuncao'>" . getBotaoAlterar ($permiteAlterarNaLupa) . "</TD>\n";
		}
		
	}
		
	if (! $isManutencao) {
		//echo "teste";
		if (! $isDetalhamento) {
			if (getBotaoIncluir () != "" && $temIncluir)
				$html .= "<TD class='botaofuncao'>" . getBotaoIncluir () . "</TD>\n";
			
				$strBotaoAlterar = getBotaoAlterar (false, null,$voentidade);
				
			if (isAtributoValido($strBotaoAlterar) && $temAlterar)
				$html .= "<TD class='botaofuncao'>$strBotaoAlterar</TD>\n";
			if (getBotaoExcluir ($temBotaoExcluirNaLupa) != "" && $temExcluir)
				$html .= "<TD class='botaofuncao'>" . getBotaoExcluir ($temBotaoExcluirNaLupa) . "</TD>\n";
		}
	} else {
		if (getBotaoConfirmar ($isBotaoPermitidoLupa) != "")
			$html .= "<TD class='botaofuncao'>" . getBotaoConfirmar ($isBotaoPermitidoLupa) . "</TD>\n";
	}

	if($isDetalhamento && $voentidade != null){		 
		//$voentidade = new vocontrato();		
		$jsAux = "function abrirTelaManutencao(){\nvar link = \"../" 
			. $voentidade->getNmTabela() 
			."/index.php?"
			. constantes::$ID_REQ_PERMITE_BOTAO_GERAL_LUPA 
			. "=S&funcao=" . constantes::$CD_FUNCAO_LISTAR 
			. "&nmVO=" . $voentidade->getNmTabelaStatic(false)
			. "&chave=" 
			. $voentidade->getValorChaveHTML()
			. "\";\n window.open(link, '_blank');\n window.close();"
			.	"\n}";				
		
		$jsAux = "\n".getTagHTMLAbreJavaScript() . $jsAux
		. getTagHTMLFechaJavaScript();				
		 
		$html .= $jsAux . "<TD class='totalizadortabeladadosalinhadocentro'>" 
			. getBotaoIncluirJanelaAuxiliarJS("bttManutencaoAux", constantes::$NM_BOTAO_MANUTENCAO, "onClick=\" javascript:abrirTelaManutencao(); \" ", true)
			. "</TD>\n";	
	}
		
	if (getBotaoCancelar ($isBotaoPermitidoLupa) != "" && ($isDetalhamento || $isManutencao))
		$html .= "<TD class='botaofuncao'>" . getBotaoCancelar ($isBotaoPermitidoLupa) . "</TD>\n";
	
	if (getBotaoFechar () != "")
		$html .= "<TD class='botaofuncao'>" . getBotaoFechar () . "</TD>\n";
	
	$html .= getRodape ();
	if($isUsuVisitante){
	    $html .= getMsgHTMLSucesso("*Logue no sistema para ter acesso à mais funções.");
	}
	
	return $html;
}
function getBotaoIncluirJanelaAuxiliarJS($nmBotao, $alias = "Abrir", $js = null, $imprimirNaLupa=false) {
	return getBotaoPorFuncao ( $nmBotao, $alias, "botaofuncaop", false, $imprimirNaLupa, true, $js, constantes::$CD_FUNCAO_INCLUIR );
}

function getBotaoIncluirJanelaAuxiliar($nmBotao, $alias, $link, $imprimirNaLupa=false) {
	if(!isAtributoValido($alias)){
		$alias = "Abrir";
	}
	return getBotaoPorFuncao ( $nmBotao, $alias, "botaofuncaop", false, $imprimirNaLupa, true, "onClick=\" javascript:abrirJanelaAuxiliar('" . $link . "',true, false, false); \" ", constantes::$CD_FUNCAO_INCLUIR );
}

function getLinkPesquisaArray($pArray) {
	$link = $pArray[0];
	$jsOpcional=$pArray[1];
	$imagem = $pArray[2];
	$comBotaoIncluir = getAtributoComoBooleano($pArray[3]);
		
	if(!isAtributoValido($imagem)){
		$imagem = "lupa.png";
	}
	
	if($comBotaoIncluir){
		$conector = "?";
		if(existeStr1NaStr2($conector, $link)){
			$conector = "&";
		}
		$link .= $conector . constantes::$ID_REQ_PERMITE_BOTAO_GERAL_LUPA . "=S&funcao=" . constantes::$CD_FUNCAO_LISTAR;
	}
	
	return getImagemLink ( "javascript:" . $jsOpcional . "abrirJanelaAuxiliar('" . $link . "',true, false, false);\" ",  $imagem);
}

function getLinkPesquisaJS($link, $jsOpcional=null, $imagem = "lupa.png", $isLinkServidorCompleto=false, $isJanelaAuxiliar=true, $pcomMsgSemContextoSessao=true) {    
    
    if(is_string($isJanelaAuxiliar)){
        $js = "getChamadaLinkJS('" . $link . "',true, '_blank');";
    }else if($isJanelaAuxiliar){
        $js = "abrirJanelaAuxiliar('" . $link . "',true, false, false, true, " . getAtributoBooleanoComoString($pcomMsgSemContextoSessao, true) .");";
    }    
    //return getImagemLink ( "javascript:" . $jsOpcional . "abrirJanelaAuxiliar('" . $link . "',true, false, false);\" ",  $imagem, 'lnkFramework', null, null, false, $isLinkServidorCompleto);
    return getImagemLink ( "javascript:" . $jsOpcional . "$js\" ",  $imagem, 'lnkFramework', null, null, false, $isLinkServidorCompleto);
}

function getLinkPesquisa($link, $imagem = "lupa.png", $isLinkServidorCompleto=false, $isJanelaAuxiliar=true, $pcomMsgSemContextoSessao=true) {
    return getLinkPesquisaJS($link, null, $imagem, $isLinkServidorCompleto, $isJanelaAuxiliar, $pcomMsgSemContextoSessao);
}

/**
 * direciona para a pagina de consulta da funcao
 * @param string $voEntidade
 * @return string
 */
function getURLConsultaVO($voEntidade, $caminhoWebCompleto=false) {
    $retorno = caminho_funcoesHTML . $voEntidade->getNmTabela();
    if($caminhoWebCompleto){
        $retorno = getCaminhoServidorFuncoes() . $voEntidade->getNmTabela();
    }    
    return $retorno;
}

function getURLPesquisaVO($voEntidade, $nmPagina=null, $caminhoWebCompleto=false) {
	$retorno = "";
	if($voEntidade != null){
		if($nmPagina == null){		    
		    $nmPagina = getNmPaginaLinkVO($voEntidade);
		}
		
		$url = getPastaFuncoes() . $voEntidade->getNmTabela();
		if($caminhoWebCompleto){
		    $url = getCaminhoServidorFuncoes() . $voEntidade->getNmTabela();
		}		
		
		$retorno = "$url/$nmPagina?funcao=" . constantes::$CD_FUNCAO_DETALHAR . "&".constantes::$ID_REQ_CD_LUPA."=S&chave=" . $voEntidade->getValorChaveHTML();
	}	
	return $retorno;	
}


/**
 * 
 * @param voentidade $voEntidade
 * @param string $nmPagina
 * @param string $imagem
 * @return string
 */
function getLinkPesquisaVO($voEntidade, $nmPagina=null, $imagem = "lupa.png", $exibirMsgRetornoDetalhesSucesso = true, $exibirMsgRetornoVOEntidadeDetalhes = false) {
	$retorno = "";
	if($voEntidade != null){
	    $isEntidadeVazia = $voEntidade->isChaveVazia();
	    if($isEntidadeVazia){
	        $retorno = $voEntidade::getTituloJSP() . getLinkPesquisa (getURLConsultaVO($voEntidade, true), $imagem, true, "_blank");
	    }else{
	        $detalhes = $voEntidade->getMensagemDadosChave($exibirMsgRetornoDetalhesSucesso, $exibirMsgRetornoVOEntidadeDetalhes);
	        //throw new excecaoAtributoInvalido(toString($voEntidade));
	        $retorno = getLinkPesquisa (getURLPesquisaVO($voEntidade,$nmPagina, true), $imagem, true) . $detalhes;  
	    }
	}
	
	return $retorno;
}

function getLinkPesquisaVOArray($pArray) {
	$voEntidade=$pArray[0];
	$nmPagina=$pArray[1];
	$imagem=$pArray[2];
	$permiteLupaGeral=$pArray[3];
	$isFuncaoListar=getAtributoComoBooleano($pArray[4]);
	$buscarPorChave=getAtributoComoBooleano($pArray[5], true);
	$jsopcionalonclicklupa = $pArray[6];
	$baseLink = $pArray[7];
	
	if(!isAtributoValido($nmPagina)){
		$nmPagina="index.php";
	}
	
	if(!isAtributoValido($imagem)){
		$imagem = "lupa.png";
	}
	
	if(!isAtributoValido($permiteLupaGeral)){
		$permiteLupaGeral = "S";
	}

	if($isFuncaoListar){
		$funcao = constantes::$CD_FUNCAO_LISTAR;
	}
	
	if($buscarPorChave){
		$chave = "&chave=" . $voEntidade->getValorChaveHTML();
	}
		 
	if(!isAtributoValido($baseLink)){
		$baseLink = "../";
	}
	
	$link =  $baseLink . $voEntidade->getNmTabela()."/$nmPagina?" . constantes::$ID_REQ_PERMITE_BOTAO_GERAL_LUPA . "=$permiteLupaGeral&funcao=$funcao" . $chave;	
	
	return getLinkPesquisaJS($link, $jsopcionalonclicklupa, $imagem);	
}	

function getLinkPesquisaVOListarFuncoes($voEntidade) {	
	$nmPagina= "detalhar.php";
	$imagem = "lupa.png";	
	$pArray = array($voEntidade, $nmPagina, $imagem, "S", isAtributoValido($voEntidade->cd), true); 
	$pArray[7] = caminho_funcoesHTML;
	return getLinkPesquisaVOArray($pArray); 
}

function getLinkPesquisaVOListar(
		$voEntidade,
		$nmPagina="index.php",
		$imagem = "lupa.png") {
	return getLinkPesquisaVOArray(array($voEntidade, $nmPagina, $imagem, "S", isAtributoValido($voEntidade->cd), true));
}

/**
 * para agilizar a funcao listar, pode pensar em usar o metodo acima getLinkPesquisaVOListar
 * @param string $voEntidade
 * @param string $nmPagina
 * @param string $imagem
 * @param string $permiteLupaGeral
 * @param string $isFuncaoListar
 * @param string $buscarPorChave
 * @return string
 */
function getLinkPesquisaVOMais(
		$voEntidade, 
		$nmPagina="index.php", 
		$imagem = "lupa.png", 
		$permiteLupaGeral="S",
		$isFuncaoListar = false, 
		$buscarPorChave=true) {
	
	return getLinkPesquisaVOArray(array($voEntidade, $nmPagina, $imagem, $permiteLupaGeral, $isFuncaoListar, $buscarPorChave));
}

function getImagemLink($href, $nmImagem, $nmLink='lnkFramework', $textomouseover=null, $legenda=null, $isJanelaAuxiliar=false, $isLinkServidorCompleto=false) {
    $array = array($href, $nmImagem, $nmLink, $textomouseover, $legenda, $isJanelaAuxiliar);
    $array[7] = $isLinkServidorCompleto;
    return getImagemLinkArray($array);
}

function getImagemLinkArray($array) {
	$href = $array[0];
	$nmImagem = $array[1];
	$nmLink=$array[2];
	if(!isAtributoValido($nmLink)){
		$nmLink='lnkFramework';
	}
	$textomouseover=$array[3];
	$legenda=$array[4];
	$isJanelaAuxiliar=$array[5];
	//$isImportarBiblitooltips =getAtributoComoBooleano($array[6], true);
	$isLinkServidorCompleto = getAtributoComoBooleano($array[7]);	
	$arrayDimensoesImagem = $array[8];
	$classImagem = $array[9];
	$comMsgJSContextoSessao = getAtributoBooleanoComoString(getAtributoComoBooleano($array[10],true), true);
	//$jscript = $array[9];
	
	if(isAtributoValido($legenda)){
		//$legenda = "<figcaption class='legenda'>$legenda</figcaption>";		
		$legenda = getLegendaInferior($legenda);
	}
	
	if(isAtributoValido($textomouseover)){
		$title = "title='$textomouseover'";		
	}
	// $pasta = pasta_imagens . "//";
	$pasta = getPastaImagens () . "//"; 
	if($isLinkServidorCompleto){
		$pasta = getEnderecoImagens(true);
	}
	
	if(is_string($isJanelaAuxiliar)){	
	    //se igual a email usa o link sem chamada JS para abrir normalmente via app de email externo, hj sem isso o link nao eh aberto pelo outlook 
	    if($isJanelaAuxiliar != "email"){
	        $href = "javascript:getChamadaLinkJS('" . $href . "',true, '_blank');";
	    }
	}else if($isJanelaAuxiliar){
		$href = "javascript:abrirJanelaAuxiliar('" . $href . "',true, false, false, true, $comMsgJSContextoSessao);";
	}
	
	$width=20;
	$height=20;
	if(!isColecaoVazia($arrayDimensoesImagem)){
		$width = $arrayDimensoesImagem[0];
		$height = $arrayDimensoesImagem[1];
	}
	
	if(!isAtributoValido($classImagem)){
	    $classImagem = "centro";
	}
		
	$html .= "<A id='$nmLink' name='$nmLink' href=\"" . $href . "\" class='linkNormal' $novaJanela>" 
			. "<img src='" . $pasta . $nmImagem . "'  width='$width' height='$height' class='$classImagem' $title>$legenda</A>";
	
	// echo $pasta;
	
	return $html;
}
function getLinkTextoSEI($texto, $href, $javascript=null, $class="linkNormal") {
	return getLinkTexto($texto, $href, $javascript, false, true, $class);
}
function getLinkTexto($texto, $href, $javascript=null, $isJanelaAuxiliar=false, $isAbrirOutraJanela=false, $class="linkNormal") {	
	return getTextoLink($texto, $href, $javascript, $isJanelaAuxiliar, $isAbrirOutraJanela, $class);
}

function getTextoLink($texto, $href, $javascript=null, $isJanelaAuxiliar=false, $isAbrirOutraJanela=false, $class="linkNormal", $textomouseover = null, $idalternativo=null) {
    if(!isAtributoValido($idalternativo)){
        $idalternativo = $texto;
    }
	//echooAdmin($href);	
	if($isAbrirOutraJanela){
		$novaJanela = " target='_blank' ";
	}
	
	if(isAtributoValido($href)){
		if($isJanelaAuxiliar){
			$href = "javascript:abrirJanelaAuxiliar('" . $href . "',true, false, false);";
		}else{
			//colocar aqui a outra funcao js que vai chamar o link e a funcao que pergunta se quer fechar a janela
			$onclicklink = "onClick=\"getChamadaLinkJS('#');\"";			
		}		
		$linktemp = "href=\"" . $href . "\"";
	}else{
		$linktemp = "href='#'";
	}
	
	if(isAtributoValido($textomouseover)){
	    $size = 300;
	    if(strlen($textomouseover) > 40){
	        $size = 400;
	    }
		$textomouseoverlink = "onMouseOver=\"toolTip('$textomouseover', $size)\" onMouseOut=\"toolTip()\"";
	}	
	
	$html = "<A id='lnkFramework$idalternativo' name='lnkFramework$idalternativo' " . $linktemp . " $novaJanela class='$class' $javascript $textomouseoverlink $onclicklink>$texto</A>";
	return $html;
}

function getNmPaginaLinkVO($voEntidade, $nmPagina=null) {
	if($nmPagina == null){
		$nmPagina = "detalhar.php";
		if($voEntidade instanceof vocontrato){
			$nmPagina = "detalharContrato.php";
		}
	}	
	return $nmPagina;	
}

function getLinkTextoVO($textolink, $voEntidade, $nmPagina=null,$isJanelaAuxiliar=false) {
	$retorno = "";
	if($voEntidade != null){
		$nmPagina = getNmPaginaLinkVO($voEntidade, $nmPagina);
		
		$retorno = getLinkTexto($textolink,
				constantes::getEnderecoServidorFuncoes() 
				. $voEntidade->getNmTabela()."/$nmPagina?funcao=" . constantes::$CD_FUNCAO_DETALHAR
				. "&".constantes::$ID_REQ_CD_LUPA."=S&chave=" . $voEntidade->getValorChaveHTML(),
				null,
				$isJanelaAuxiliar);		
	}
	return $retorno;
}

function getLinkImagemVO($voEntidade, $nmPagina=null,$nmImagem = "lupa.png", $isJanelaAuxiliar="_blank", $isLinkServidorCompleto = false) {
	$retorno = "";
	if($voEntidade != null){
		$nmPagina = getNmPaginaLinkVO($voEntidade, $nmPagina);

		$link = constantes::getEnderecoServidorFuncoes()
				. $voEntidade->getNmTabela()."/$nmPagina?funcao=" . constantes::$CD_FUNCAO_DETALHAR
				. "&".constantes::$ID_REQ_CD_LUPA."=S&chave=" . $voEntidade->getValorChaveHTML();		
				
		$arrayparam = array($link, $nmImagem, null, null, null, $isJanelaAuxiliar);
		$arrayparam[7] = $isLinkServidorCompleto; 
		$retorno = getImagemLinkArray($arrayparam);				
	}

	return $retorno;
}


function getComboColecaoGenerico($colecao, $idCampo, $nmCampo, $cdOpcaoSelecionada, $classCampo, $tagHtml=null, $isTrazerValuenoOption=true) {
	$select = new select ( $colecao );
	$retorno = $select->getHtmlCombo ( $idCampo, $nmCampo, $cdOpcaoSelecionada, true, $classCampo, $isTrazerValuenoOption, $tagHtml );
	
	return $retorno;
}
function getComponenteConsultaFiltro($temHistorico, $filtro, $comComboOrdenacao=true, $colecaoExportarExcel=null) {
	// $comboOrdenacao = $filtro->getAtributosOrdenacao();
	if($comComboOrdenacao){		
			$comboOrdenacao = $filtro->getComboOrdenacao ();
	}
	
	/*$arrayParam = array(
		$comboOrdenacao,
		$filtro->cdAtrOrdenacao,
		$filtro->cdOrdenacao,
		$filtro->TemPaginacao,
		$filtro->qtdRegistrosPorPag,
		$temHistorico,
		$filtro->cdHistorico,
		$colecaoExportarExcel,
	);*/
	
	$arrayParam = array(
			$filtro,
			$temHistorico,
			$comComboOrdenacao,
			$colecaoExportarExcel,
			null,
	);
	
	return getComponenteConsultaPaginacaoArray($arrayParam);
}

/*function getComponenteConsulta($comboOrdenacao, $cdAtrOrdenacao, $cdOrdenacao, $qtdRegistrosPorPag, $temHistorico, $cdHistorico) {
	return getComponenteConsultaPaginacao ( $comboOrdenacao, $cdAtrOrdenacao, $cdOrdenacao, true, $qtdRegistrosPorPag, $temHistorico, $cdHistorico );
}


 function getComponenteConsultaPaginacao($comboOrdenacao, 
		$cdAtrOrdenacao, 
		$cdOrdenacao, 
		$temPaginacao, 
		$qtdRegistrosPorPag, 
		$temHistorico, 
		$cdHistorico) {
	
	$arrayParam = array(
			$comboOrdenacao,
			$cdAtrOrdenacao,
			$cdOrdenacao,
			$temPaginacao,
			$qtdRegistrosPorPag,
			$temHistorico,
			$cdHistorico					
	);
	
	return getComponenteConsultaPaginacaoArray($arrayParam);
	
}*/

/*function getComponenteConsultaPaginacaoArray($arrayParam) {
	$comboOrdenacao = $arrayParam[0];
	$cdAtrOrdenacao = $arrayParam[1];
	$cdOrdenacao = $arrayParam[2];
	$temPaginacao = $arrayParam[3];
	$qtdRegistrosPorPag = $arrayParam[4];
	$temHistorico = $arrayParam[5];
	$cdHistorico = $arrayParam[6];
	$colecaoExportarExcel = $arrayParam[7];
	$complementoHTML = $arrayParam[8];
	
	return getComponenteConsultaPaginacaoArrayFiltro($arrayParam);

}*/

function getComponenteConsultaPaginacaoArray($arrayParam) {
	
	/*$comboOrdenacao = $arrayParam[0];
	 $cdAtrOrdenacao = $arrayParam[1];
	 $cdOrdenacao = $arrayParam[2];
	 $temPaginacao = $arrayParam[3];
	 $qtdRegistrosPorPag = $arrayParam[4];
	 $temHistorico = $arrayParam[5];
	 $cdHistorico = $arrayParam[6];
	 $colecaoExportarExcel = $arrayParam[7];
	 $complementoHTML = $arrayParam[8];*/
		
	$filtro = $arrayParam[0];
	$temHistorico = $arrayParam[1];
	$comComboOrdenacao = $arrayParam[2];
	$complementoHTML = $arrayParam[3];
	$complementoJsLinkExportarPlanilha = $arrayParam[4];
	$classBotaoConsultar = $arrayParam[5];	
	
	if($comComboOrdenacao){
		$comboOrdenacao = $filtro->getComboOrdenacao();
	}
	$cdAtrOrdenacao = $filtro->cdAtrOrdenacao;
	$cdOrdenacao = $filtro->cdOrdenacao;
	$temPaginacao = $filtro->TemPaginacao;
	$qtdRegistrosPorPag = $filtro->qtdRegistrosPorPag;
	$cdHistorico = $filtro->cdHistorico;	
	
	$html = "";
	
	$objetosPorPagina = new dominioQtdObjetosPagina ();
	$comboQtdRegistros = new select ( $objetosPorPagina->colecao );
	$comboOrdem = new select ( getOrdemAtributos () );
	$radioHistorico = new radiobutton ( dominioSimNao::getColecao () );
	
	if ($cdHistorico == null) {
		$cdHistorico = constantes::$CD_NAO;
	}
	
	$html = "<TR>
                    <TH class='campoformulario' width='1%'>Consulta:</TH>
                    <TD class='campoformulario' valign='bottom' colspan='3' width='90%' nowrap>\n";
	
	// var_dump($comboOrdenacao);
	if ($comboOrdenacao != null && $comboOrdenacao != "") {
		// echo $cdOrdenacao;
		$html .= "Coluna:" . $comboOrdenacao->getHtmlOpcao ( "cdAtrOrdenacao", "cdAtrOrdenacao", $cdAtrOrdenacao, false ) . " Ordem: " . $comboOrdem->getHtmlOpcao ( "cdOrdenacao", "cdOrdenacao", $cdOrdenacao, false );
	}
	
	if ($temPaginacao) {
		$html .= " Num.Registros por página: " . $comboQtdRegistros->getHtmlOpcao ( "qtdRegistrosPorPag", "qtdRegistrosPorPag", $qtdRegistrosPorPag, false );
	}
	
	if ($temHistorico)
		$html .= " &nbsp;Histórico: " . $radioHistorico->getHtmlRadio ( "cdHistorico", "cdHistorico", $cdHistorico, false, false );
	
	$classbotao = "botaoconsulta";
	if(isAtributoValido($classBotaoConsultar)){
		$classbotao = $classBotaoConsultar;
	}
	$html .= "&nbsp;<button id='localizar' class='$classbotao' type='submit'>Consultar</button>\n";
	$html .= "&nbsp;".getBorrachaTotalConsulta();
		
	if($filtro->isFiltroPlanilhaExportar()){
		//quando eh somente o nome do filtro exportar
		//$filtro = new filtroConsultarContratoConsolidacao();
		$nmFiltroExportar = $filtro->nmFiltro;
		putObjetoSessao($nmFiltroExportar, $filtro);
		$nmFiltroExportar = filtroManter::$ID_REQ_NmFiltroExportarPlanilha . "=$nmFiltroExportar";	
		
		$linktemp = "../exportarPlanilha.php?$nmFiltroExportar";		
		if(isAtributoValido($filtro->jsAlternativoExportarPlanilha)){
			$linktemp = "";
			$complementoJsLinkExportarPlanilha .= $filtro->jsAlternativoExportarPlanilha;
		}
		
		$html .= "&nbsp;". getTextoLink("exportarPlanilha", $linktemp, $complementoJsLinkExportarPlanilha, true);		
	}
	
	$html .= "$complementoHTML</TD></TR>";
	// $html .= "<imput type='hidden' id='javascript:ID_REQ_DT_HOJE' name='javascript:ID_REQ_DT_HOJE'>\n";
	
	return $html;
}

function getBorrachaTotalConsulta() {
	$html = "&nbsp;&nbsp;<a href='javascript:limparFormularioGeral();' ><img  title='Limpar' src='" . caminho_imagens . "borracha.jpg' width='20' height='20'></a>\n";
	return $html;
}

function getJSBorracha($nmCampos, $jsComplementar=null){
	$js = "";
	$tam = count ( $nmCampos );
	for($i = 0; $i < $tam; $i ++) {
		$nmCampoAtual = $nmCampos [$i];
		$jsLimpar = "limparCamposColecaoDeCamposFormulario(campos)";	
		$js .= "try{var campos = document.getElementsByName('$nmCampoAtual');$jsLimpar;}catch(ex){alert(ex.message);}";
	}
	if($jsComplementar !=null){
		$js .= $jsComplementar;
	}
	//echo $js;
	return $js; 
}
/**
 * 
 * @param string $nmCampos
 * @return string
 */
function getBorracha($nmCampos, $jsComplementar=null) {
	return getBorrachaArray(array($nmCampos, null, $jsComplementar));	
}

function getBorrachaArray($array) {
	$nmCampos = $array[0];
	$idLink =$array[1];
	$jsComplementar=$array[2];
	$semEspacoInicio = getAtributoComoBooleano($array[3]);
	
	if(isAtributoValido($idLink)){
		$idLink = " id='$idLink' ";	
	}
	
	$js = getJSBorracha($nmCampos, $jsComplementar);
	
	if(!$semEspacoInicio){
	    $html = "&nbsp;&nbsp;";
	}	
	$html .= "<a $idLink onClick=\"javascript:" . $js . "\" ><img  title='Limpar' src='" . caminho_imagens . "borracha.jpg' width='15' height='15' A style='CURSOR: POINTER'></a>\n";

	return $html;
}

function getHTMLRadioButtonConsulta($nmRadio, $idRadio, $voAtualOuChaveString, $comVerificacaoObjetoSessao = true, $isSelecionado = false) {
	return getHTMLGridConsulta ( $nmRadio, $idRadio, $voAtualOuChaveString, false, $comVerificacaoObjetoSessao, $isSelecionado);
}
function getHTMLCheckBoxConsulta($nmRadio, $idRadio, $voAtualOuChaveString, $comVerificacaoObjetoSessao = true, $isSelecionado = false) {
	return getHTMLGridConsulta ( $nmRadio, $idRadio, $voAtualOuChaveString, true, $comVerificacaoObjetoSessao, $isSelecionado);
}
function getHTMLGridConsulta($nmRadio, $idRadio, $voAtualOuChaveString, $isCheckBox, $comVerificacaoObjetoSessao = true, $isSelecionado = false) {
	//varDumpAdmin("seleciona $isSelecionado");
	
	$ID = "";
	if ($voAtualOuChaveString instanceof voentidade) {
		$ID = $voAtualOuChaveString->getNmTabela ();
		
		//so verificar a selecionar se ja nao tiver selecionado antes
		if(!$isSelecionado && $comVerificacaoObjetoSessao){
			$voSessao = getObjetoSessao ( $ID );
			$isSelecionado = $voAtualOuChaveString->isIgualChavePrimaria ( $voSessao );
		}		
		$chave = $voAtualOuChaveString->getValorChaveHTML ();
		
	} else {
		// voAtual nao existe
		// a chave eh o proprio parametro
		$chave = $voAtualOuChaveString;
	}
	//echo $chave;

	/*
	 * if($voAtual != null){
	 * $voSessao = getObjetoSessao($voAtual->getNmTabela());
	 * $isSelecionado = $voAtual->isIgualChavePrimaria($voSessao);
	 * $chave = $voAtual->getValorChaveHTML();
	 * }
	 */
	
	$checked = "";
	if ($isSelecionado)
		$checked = "checked";

		$tipoComponente = "radio";
		if ($isCheckBox) {
			$tipoComponente = "checkbox";
		}

		$retorno = "<INPUT type='$tipoComponente' id='" . $idRadio . "' name='" . $nmRadio . "' value='" . $chave . "' " . $checked . ">";
		// echo $chave;

		return $retorno;
}
function getCheckboxSelecionaTodos($idRadio, $idcomponenteaselecionar, $checked=null) {	
	$js = "onClick=\"var checkbox=getElementByIdValido('$idRadio');marcarTodosDoCombo('$idcomponenteaselecionar', checkbox!=null && checkbox.checked);\"";
	$retorno = getCheckBoxBoolean($idRadio, $idRadio, $chave, $checked, $js, "Todos");
	return $retorno;
}

function getXGridConsulta($nmRadio, $isCheckBox, $comParenteses = null) {
	if ($comParenteses == null) {
		$comParenteses = false;
	}
	$retorno = "X";
	if ($comParenteses) {
		$retorno = "(X)";
	}

	if ($isCheckBox) {
		// $js = "try{marcarTodosCheckBoxes('$nmRadio');}catch(erro){;}";
		$js = "marcarTodosCheckBoxes('$nmRadio');";
		$retorno = "<a onClick=\"javascript:" . $js . "\" A style='CURSOR: POINTER'>$retorno</a>\n";
	}

	return $retorno;
}
function getRadioButton($idRadio, $nmRadio, $chave, $checked, $complementoHTML=null) {
	if(is_bool($checked)){	
		$checked = getBooleanoComoStringHTMLChecked($checked);
	}
	
	//varDumpAdmin($chave);
	$retorno = "<INPUT type='radio' id=\"$idRadio\" name=\"$nmRadio\" value=\"$chave\" $checked $complementoHTML>";
	return $retorno;
}

function getInputFile($id, $nm, $complementoHTML) {
	$retorno = "<INPUT type='file' id='$id' name='$nm' $complementoHTML>";
	return $retorno;
}

/**
 * @deprecated
 * checkbox que recebe string pra dizer que esta checado
 * @param string $idRadio
 * @param string $nmRadio
 * @param string $chave
 * @param string $checked
 * @param string $complementoHTML
 * @return string
 */
function getCheckBox($idRadio, $nmRadio, $chave, $checked = null, $complementoHTML = null) {
	$retorno = "<INPUT type='checkbox' id='" . $idRadio . "' name='" . $nmRadio . "' value='" . $chave . "' " . $checked . " $complementoHTML>";
	return $retorno;
}

/**
 * checkbox que recebe um booleano pra dizer check
 * @param string $idRadio
 * @param string $nmRadio
 * @param string $chave
 * @param string $checked
 * @param string $complementoHTML
 * @return string
 */
function getCheckBoxBoolean($idRadio, $nmRadio, $chave, $checked = null, $complementoHTML = null, $descricao=null, $textoHTMLAnterior=null, $pLegendaAjuda=null) {
	if ($checked == null) {
		$checked = false;
	}
	if ($checked) {
		$strchecked = "checked";
	}
	
	//$jsOnclickValue = "onClick=\"javascript:if(this.checked){this.value='S';}else{this.value='N';};\"";
	
	if($pLegendaAjuda != null){
		$legendaAjuda = $pLegendaAjuda[$chave];
		if(isAtributoValido($legendaAjuda)){
			$legenda = getTextoHTMLTagMouseOver("", $legendaAjuda);
		}
	}		

	$retorno = "$textoHTMLAnterior<INPUT type='checkbox' id='" . $idRadio . "' name='" . $nmRadio . "' value='" . $chave . "' " . $strchecked . " $complementoHTML >";
	if($descricao != null){
		$retorno.= "&nbsp;$descricao";		
	}
	$retorno.= "$legenda";
	
	return $retorno; 
}

/**
 * monta um check booleano sim-nao para a opcao
 * @param string $idRadio
 * @param string $nmRadio
 * @param string $chave
 * @param string $checked
 * @param string $complementoHTML
 * @return string
 */
function getCheckBoxArray($pArray) {
	$idRadio = $pArray[0]; 
	$nmRadio = $pArray[1]; 
	$chave = $pArray[2]; 
	$checked = $pArray[3]; 
	$complementoHTML = $pArray[4];
	$descricao = $pArray[5];
	$isCheckSimNao = $pArray[6];
	$isDetalhamento = $pArray[7];
	$textoHTMLAnteriorPorItem = $pArray[8]; 
	$pLegendaAjuda = $pArray[9];
	$classCheck = $pArray[10];
	
	if(isAtributoValido($classCheck) && isAtributoValido($descricao)){
	    $jsclickcheck = "checkresp.click()";
	    //$jsclick = "onClick=\"javascript:var checkresp=getElementById('$idRadio');checkresp.checked=!checkresp.checked;\"";
	    $jsclick = "onClick=\"javascript:var checkresp=getElementById('$idRadio');$jsclickcheck;\"";
	    $descricao = "<span class='$classCheck' $jsclick> $descricao</span>";	    
	}
		
	if($isDetalhamento){
		//$complementoHTML .= " readonly ";
		$valorcheck = getAtributoBooleanoComoString($checked, true);
		$complementoHTML .= " onClick='this.checked = $valorcheck;' ";
		$idRadio = "";
		$nmRadio = "";
		//echoo("aPAGOU");
	}
	
	if(!$isCheckSimNao){
		$retorno = getCheckBoxBoolean($idRadio, $nmRadio, $chave, $checked, $complementoHTML, $descricao, $textoHTMLAnteriorPorItem, $pLegendaAjuda);
	}else{
		//por enquanto eh usado somente em consultas
		/*if($chave == ""){
			asdas ad sf
		}*/
		$arrayAtrib = explode ( CAMPO_SEPARADOR, $chave );
		$chavesimples = $arrayAtrib[0];
		$chaveSim = getIdComponenteHtmlCheckSimNao($chavesimples, constantes::$CD_SIM);
		$chaveNao = getIdComponenteHtmlCheckSimNao($chavesimples, constantes::$CD_NAO);
		
		//echoo("chavesimples $chavesimples && idRadio $idRadio");
				
		$complementoHTML .= " onClick='marcaApenasUmCheckBox(this);' ";
		$separador = "|";
		$retorno = $separador . getTextoHTMLNegrito($descricao) 
			. getCheckBoxBoolean(getIdComponenteHtmlCheckSimNao($idRadio, constantes::$CD_SIM), $nmRadio, 
					$chaveSim, $chaveSim == $chave, $complementoHTML, constantes::$DS_SIM, $textoHTMLAnteriorPorItem, $pLegendaAjuda) 
					
			. getCheckBoxBoolean(getIdComponenteHtmlCheckSimNao($idRadio, constantes::$CD_NAO), $nmRadio, 
					$chaveNao, $chaveNao == $chave, $complementoHTML, constantes::$DS_NAO, null, $pLegendaAjuda);
	}
	
	return $retorno;
}

function getIdComponenteHtmlCheckSimNao($idRadio, $tipo){
	return $idRadio . constantes::$CD_CAMPO_SEPARADOR . $tipo; 
}

function getIdPrimariaComponenteHtmlCheckBox($nmcampo, $idcampo){
	return getIdComponenteHTMLPorChave($nmcampo, $idcampo);
}

function getIdComponenteHTMLPorChave($chave, $id, $separador=null){
	if(!isAtributoValido($separador)){
		$separador = constantes::$CD_CAMPO_SEPARADOR; 
	}
	return $chave . $separador . $id;
}

function getIdBotaoHTMLPorChave($id, $chave=null, $separador=null){
    if(!isAtributoValido($chave)){
        $chave = "bt_";
    }
    return getIdComponenteHTMLPorChave($chave, $id, $separador);
}


function getInputTextData($idText, $nmText, $value=null,$class=null,$complementoHtml=null, $comcalendario=false){
	if($comcalendario){
		$retorno = getInputData($idText, $nmText, $value, $class, $complementoHtml); 
	}else{
		$retorno = getInputText($idText, $nmText, $value, $class, 10, 10, " $complementoHtml onkeyup=\"formatarCampoData(this, event, false);\"");
	}
	return $retorno;
}
	
function getInputData($idText, $nmText, $value, $class = null, $complementoHTML = null) {

	if ($class == null) {
		$class = "camponaoobrigatorio";
	}

	if($class == constantes::$CD_CLASS_CAMPO_READONLY){
		$complementoHTML .= " readonly ";
	}

	if($class == constantes::$CD_CLASS_CAMPO_OBRIGATORIO || $class == constantes::$CD_CLASS_CAMPO_OBRIGATORIO_DIREITA){
		$complementoHTML .= " required ";
	}

	$retorno .= "<INPUT type='date' pattern='(?:((?:0[1-9]|1[0-9]|2[0-9])\/(?:0[1-9]|1[0-2])|(?:30)\/(?!02)(?:0[1-9]|1[0-2])|31\/(?:0[13578]|1[02]))\/(?:19|20)[0-9]{2})'
			id='" . $idText . "' name='" . $nmText . "' value='" . $value . "' class='$class' $complementoHTML>";

	return $retorno;
}

function getInputText($idText, $nmText, $value, $class = null, $size = null, $maxlength = null, $complementoHTML = null) {
    return getInputTextGenerico(array($idText, $nmText, $value, $class, $size, $maxlength, $complementoHTML));
}
/**
 * ja tem uma funcao getInputTextArray
 * @param array $parray
 * @return string
 */
function getInputTextGenerico($parray) {
    $idText=$parray[0];
    $nmText=$parray[1];
    $value=$parray[2];
    $class=$parray[3];
    $size=$parray[4];
    $maxlength=$parray[5];
    $complementoHTML=$parray[6];
    $textoPadraoInternoSeVazio=$parray[7];
	
	if ($size == null) {
		if($value != null){
			$size = strlen($value) + 2;
		}else{
			$size = 20;
		}
	}
	
	if ($maxlength != null) {
		//$maxlength = $size;
		$maxlength = "maxlength='$maxlength'";
	}
	
	if ($class == null) {
		$class = "camponaoobrigatorio";
	}
	
	if($class == constantes::$CD_CLASS_CAMPO_READONLY){
		$complementoHTML .= " readonly ";
	}

	if($class == constantes::$CD_CLASS_CAMPO_OBRIGATORIO || $class == constantes::$CD_CLASS_CAMPO_OBRIGATORIO_DIREITA){
		$complementoHTML .= " required ";
	}
	
	if(isAtributoValido($textoPadraoInternoSeVazio)){
	    $placeholder = " placeholder='$textoPadraoInternoSeVazio' ";
	}
	
	$retorno .= "<INPUT type='text' id='" . $idText . "' name='" . $nmText . "' value='" . $value . "' class='$class' size='$size' $maxlength $placeholder $complementoHTML>";

	return $retorno;
}
function getInputHidden($idText, $nmText, $value=null, $complementoHTML = null) {
	$retorno = "<INPUT type='hidden' id='" . $idText . "' name='" . $nmText . "' value='" . $value . "' $complementoHTML>";
	return $retorno;
}

/**
 * funcao que inclui um hidden na pagina com o valor do atributo na base, para posterior comparacao
 * geralmente usada na validacao de VOs, na verificacao se tais atributos sofreram ou nao alteracao na pagina
 * @param string $idText
 * @param string $nmText
 * @param string $value
 * @param string $complementoHTML
 * @return string
 */
function getInputHiddenACompararBanco($idText, $nmText, $value, $complementoHTML = null) {
	$idText .= constantes::$DS_BANCO;
	$nmText .= constantes::$DS_BANCO;
	
	$retorno = getInputHidden($idText, $nmText, $value, $complementoHTML);
	return $retorno;
}

function getInputTextArea($idText, $nmText, $value, $class = null, $rows = null, $cols = null, $maxlength = null, $complementoHTML = null) {
    return getInputTextAreaArray(array($idText, $nmText, $value, $class, $rows, $cols, $maxlength, $complementoHTML));
}

function getInputTextAreaArray($parray) {
    $idText = $parray[0];
    $nmText = $parray[1];
    $value = $parray[2];
    $class = $parray[3];
    $rows = $parray[4];
    $cols = $parray[5];
    $maxlength = $parray[6];
    $complementoHTML = $parray[7];
    
	if ($maxlength == null) {
		$maxlength = 300;
	}
	if ($rows == null) {
		$rows = 3;
	}
	if ($cols == null) {
		$cols = 80;
	}
	if ($class == null) {
		$class = "camponaoobrigatorio";
	}
	
	if($class == constantes::$CD_CLASS_CAMPO_READONLY){
		$complementoHTML .= " readonly ";
	}
	
	$retorno = "<textarea rows='$rows' cols='$cols' id='$idText' name='$nmText' class='$class' maxlength='$maxlength' $complementoHTML>$value</textarea>";
	return $retorno;
}
function getSelectGestor() {
	$dbgestor = new dbgestor ();
	$registros = $dbgestor->consultarSelect ();
	
	$select = new select ( $registros );
}

function formatarCodigoContrato($cd, $ano, $tipo) {
	return vocontrato::getCodigoContratoFormatadoStatic($cd, $ano, $tipo);
	/*$dominioTipoContrato = new dominioTipoContrato ();
	$complemento = $dominioTipoContrato->getDescricao ( $tipo );
	return formatarCodigoAnoComplemento ( $cd, $ano, $complemento );*/
}
function formatarCodigoAnoComplemento($cd, $ano, $complemento=null) {
	return formatarCodigoAnoComplementoArgs ( $cd, $ano, null, $complemento );
}
function formatarCodigoAnoComplementoArgs($cd, $ano, $pTamanhoCodigo, $complemento, $comEspacoEmBranco=true) {
	$retorno = "";
	if ($complemento != null && $complemento != "") {
		$retorno .= $complemento . " ";
	}
	
	$tamanhoCodigo = TAMANHO_CODIGOS_SAFI;
	if ($pTamanhoCodigo != null) {
		$tamanhoCodigo = $pTamanhoCodigo;
	}
	
	$retorno .= complementarCharAEsquerda ( $cd, "0", $tamanhoCodigo ) . "/" . substr ( $ano, 2, 2 );
	if(!$comEspacoEmBranco){
		$retorno = str_replace(" ", "", $retorno);
	}
	
	return $retorno;
}
function formatarCodigoAno($cd, $ano) {
	return formatarCodigoAnoComplemento ( $cd, $ano, null );
}
function getDataHoraAtual($issql=false) {
	$data =  date ( 'd/m/Y H:i:s' );
	if($issql){
		$data =  date ( 'm/d/Y H:i:s' );
	}
	return $data;
}
function getDataHoje($issql=false) {
	$data = date ( 'd/m/Y' );
	if($issql){
		$data = date ( 'Y-m-d' );
	}
	return $data;
}

function getMesData($data, $separador="/") {
	$array = explode($separador, $data);
	return $array[1] + 0;
}

function tratarExcecaoAlertaHTML($ex) {
	return getTextoHTMLDestacado($ex->getMessage());
}

/**
 * 
 * @param Exception $ex
 * @param voentidade $vo
 * @param string $paginaErro
 * @param string $paramComplem
 */
function tratarExcecaoHTML($ex, $vo = null, $paginaErro="../mensagemErro.php", $paramComplem="") {
	if ($vo != null) {
		putObjetoSessao ( $vo->getNmTabela (), $vo );
		// a debaixo eh para a tela de msg de erro
		putObjetoSessao ( constantes::$ID_REQ_SESSAO_VO, $vo );
	}
	
	if(isAtributoValido($paramComplem) && !existeStr1NaStr2PHP("&", $paramComplem)){
	    $paramComplem = "&$paramComplem";
	}
	
	if ($ex != null) {
	    //$msgGenerica = $ex->getMessage();
		//putObjetoSessao ( excecaoGenerica::$ID_REQ_SESSAO_EX, $ex );
		$dadosExcecao = getDadosExcecao($ex);
		putObjetoSessao ( excecaoGenerica::$ID_REQ_DADOS_SESSAO_EX,  $dadosExcecao);
	}
	
	$queryComplemento = constantes::$ID_REQ_CD_LUPA . "=" . getAtributoBooleanoComoString(isLupa()).$paramComplem;
	
	//$msg = "teste";
	$paginaredirecionamento = "$paginaErro";
	//$paginaredirecionamento .= "?" . "$queryComplemento&texto=" . $msg;
	$paginaredirecionamento .= "?" . "$queryComplemento";	
	
	header ( "Location: $paginaredirecionamento", TRUE, 307 );
}
function getStrComPuloLinhaHTML($str) {
	return getStrComPuloLinhaGenerico ( $str, "<br>" );
}
function getStrComPuloLinha($str) {
	return getStrComPuloLinhaGenerico ( $str, "\n" );
}
function getStrComPuloLinhaGenerico($str, $pulo) {
	return "$str$pulo";
}
function getInputDadosHTMLCodigoAno($idAno, $idCd, $ano, $cd, $tamanhoCodigo = null, $permiteEdicao=false) {
	$class = "camporeadonlyalinhadodireita";
	$readonly = "readonly";
	if($permiteEdicao){
		$class = "camponaoobrigatorioalinhadodireita";
		$readonly = "";
	}
	if($tamanhoCodigo == null){
		$tamanhoCodigo = TAMANHO_CODIGOS;
	}
	
	$valueCd = complementarCharAEsquerda ( $cd, "0", $tamanhoCodigo );
	$valueAno = $ano;
	if($cd == constantes::$CD_OPCAO_NENHUM_INTEIRO || $ano == constantes::$CD_OPCAO_NENHUM_INTEIRO){
		$valueCd = "";
		$valueAno = "";
	}	
		
	$retorno .= "Número: <INPUT type='text' id='$idCd' name='$idCd' value='$valueCd'  class='$class' size='6' $readonly>";
	$retorno .= "Ano: <INPUT type='text' id='$idAno' name='$idAno' value='$valueAno'  class='$class' size='5' onBlur='this.value = completarNumeroComZerosEsquerda(this.value, 3);' $readonly>";
	
	return $retorno;
}

function getDetalhamentoHTMLCodigoAno($ano, $cd, $tamanhoCodigo = null) {
	if($tamanhoCodigo == null){
		$tamanhoCodigo = TAMANHO_CODIGOS;
	}
	$retorno .= "Ano: <INPUT type='text' value='$ano'  class='camporeadonly' size='5' readonly>";
	$retorno .= "Número: <INPUT type='text' value='" . complementarCharAEsquerda ( $cd, "0", $tamanhoCodigo ) . "'  class='camporeadonlyalinhadodireita' size='6' readonly>";	
	return $retorno;
}

function getDetalhamentoHTML($id, $nm, $texto, $tamanhoCodigo = null) {
	$retorno = getInputText($id, $nm, $texto, constantes::$CD_CLASS_CAMPO_READONLY, $tamanhoCodigo)."\n";
	return $retorno;
}

function getEntradaDadosCdAno($cd, $ano, $pNmCampoCd, $pNmCampoAno, $arrayCssClass, $arrayComplementoHTML) {
	$selectExercicio = new selectExercicio ();
	$cssCd = $arrayCssClass [0];
	$cssAno = $arrayCssClass [1];

	$htmlCd = $arrayComplementoHTML [0];
	$htmlAno = $arrayComplementoHTML [1];

	echo "Núm: <INPUT type='text' onkeyup='validarCampoNumericoPositivo(this)' id='" . $pNmCampoCd . "' name='" . $pNmCampoCd . "'  value='" . complementarCharAEsquerda ( $cd, "0", TAMANHO_CODIGOS_SAFI ) . "'  class='" . $cssCd . "' size='5' maxlength='5'  " . $htmlCd . ">";
	echo "&nbsp;Ano: " . $selectExercicio->getHtmlCombo ( $pNmCampoAno, $pNmCampoAno, $ano, true, $cssAno, false, $htmlAno );
}

function getJSColecaoComoVariavel($colecao, $nmVariavelJS, $isChaveString=false, $isValorString=true){
	return getColecaoComoVariavelJS($colecao, $nmVariavelJS, $isChaveString, $isValorString);
}
function getColecaoComoVariavelJS($colecao, $nmVariavelJS, $isChaveString=false, $isValorString=true){
	if(!isColecaoVazia($colecao)){		
		$jsvarColecao = "var $nmVariavelJS = new Array();\n";
		$chaves = array_keys($colecao);
		
		for ($i=0; $i<count($colecao);$i++){
			$chave = $chaves[$i];
			$valor = $colecao[$chave];
			if($isChaveString){
				$chave = "'$chave'";
			}
			
			//varDumpAdmin($valor);
			
			if($isValorString){
				$valor = "'$valor'";
			}else if(is_array($valor)){
				$nmvarTemp = $nmVariavelJS . "_$i";
				$jstemp = "\n" . getColecaoComoVariavelJS($valor, $nmvarTemp);
				$jsvarColecao .=  $jstemp;
				$valor = $nmvarTemp;
			}				
			
			$jsvarColecao .=  $nmVariavelJS."[$chave]=$valor;\n";			
		}
	}
	return 	$jsvarColecao;
}

function phpParaJs($colecao, $forcarNumerico = false) {
    // Flags básicas de segurança
    $flags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
    
    if ($forcarNumerico) {
        // Converte strings numéricas (ex: "42") em números reais (ex: 42)
        $flags |= JSON_NUMERIC_CHECK;
    }
    
    return json_encode($colecao, $flags);
}

function getColecaoComoDadoJS($colecao, $forcarString =true, $retornarNuloSeListaVazia = false) {
    $colecaoretorno = array_merge(array(), $colecao);
    if($forcarString){
        $colecaoretorno = array_map('strval', $colecaoretorno);        
    }
    // Flags básicas de segurança
    $flags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
    
    if (!$forcarString) {
        // Converte strings numéricas (ex: "42") em números reais (ex: 42)
        $flags |= JSON_NUMERIC_CHECK;
    }
    
    $retorno = "new Array()";
    if($retornarNuloSeListaVazia){
        $retorno = "null";
    }    
    if(!isColecaoSemQualquerValor($colecaoretorno)){
        // Converte a coleção PHP para JSON com segurança
        $retorno = json_encode($colecaoretorno, $flags);
    }
    return $retorno;
}

function getHTMLTextoObjetoNaoEncontrato(){
	return "<INPUT type='text' class='camporeadonly' size=30 readonly value='NÃO ENCONTRADO'>\n";
}

function getCampoDadosVOAnoCd($vo, $arrayParametroXNmAtributo, $nmClass = "camponaoobrigatorio", $arrayComplementoHTML=null) {
	if($arrayParametroXNmAtributo == null)
		throw new excecaoGenerica("Atributo de parâmetros de códigos vazio.");

		$required = "";
		if ($nmClass == constantes::$CD_CLASS_CAMPO_OBRIGATORIO) {
			$required = "required";
		}
		
		$arrayCssClass = array (
				$nmClass,
				$nmClass,
		);
		$arrayComplementoHTML = array (
				" $required $arrayComplementoHTML[0] ",
				" $required $arrayComplementoHTML[1] ",
		);

		$chaves = array_keys($arrayParametroXNmAtributo);
		$atribCd = $chaves[0];
		$atribAno = $chaves[1];
		if ($vo != null) {
			$cd = $vo->$atribCd;
			$ano = $vo->$atribAno;
		}

		$selectExercicio = new selectExercicio ();

		$cssCd = $arrayCssClass [0];
		$cssAno = $arrayCssClass [1];

		$htmlCd = $arrayComplementoHTML [0];
		$htmlAno = $arrayComplementoHTML [1];

		$pNmCampoCd = $arrayParametroXNmAtributo[$atribCd];
		$pNmCampoAno = $arrayParametroXNmAtributo[$atribAno];

		$pIDCampoCd = $pNmCampoCd;
		$pIDCampoAno = $pNmCampoAno;
		//$strCamposALimparSeparador = $pIDCampoCd . "*" . $pIDCampoAno;
		?>
	Núm:
<INPUT type="text" onkeyup="validarCampoNumericoPositivo(this)"
	id="<?=$pIDCampoCd?>" name="<?=$pNmCampoCd?>"
	value="<?php echo(complementarCharAEsquerda($cd, "0", TAMANHO_CODIGOS_SAFI));?>"
	class="<?=$cssCd?>" size="5" maxlength="5" <?=$htmlCd?>>
<?php
	echo "Ano: " . $selectExercicio->getHtmlCombo ( $pIDCampoAno, $pNmCampoAno, $ano, true, $cssAno, false, $htmlAno );	
}

/**
 * exibe detalhamento das informacoes relevantes do VO e grava a chave no hidden
 * Recebe o array no seguinte formato 
 * 	$arrayParametroXNmAtributo = 
    array ("cd" => VO::$nmAtrCd,
			"ano" => VO::$nmAtrAno
			...
	);
 * @param string $vo
 * @param string $arrayParametroXNmAtributo
 * @param string $temLupa
 * @throws excecaoGenerica
 */
function getCampoDetalhamentoVOChave($vo,$arrayParametroXNmAtributo,$temLupa=true) {
	if($arrayParametroXNmAtributo == null)
		throw new excecaoGenerica("Atributo de parâmetros de códigos vazio.");
				
		$arrayAtributosChave = array_keys($arrayParametroXNmAtributo);
		for ($i=0;$i<sizeof($arrayParametroXNmAtributo);$i++){
			$item = $arrayParametroXNmAtributo[$i];
			
			$nmAtributoVO = $arrayAtributosChave[$i];
			$nmAtributoStaticVO = $arrayParametroXNmAtributo[$nmAtributoVO];
			
			echo getInputHidden($nmAtributoStaticVO, $nmAtributoStaticVO, $vo->$nmAtributoVO);
			
			//considera que o codigo eh o primeiro da lista e ano o segundo
			if($i == 0){
				$codigo = $nmAtributoVO;
			}else if($i == 1){
				$ano = $nmAtributoVO;
			}else{
				$complemento.= $vo->$nmAtributoVO.".";
			}				
		}
		//$complemento = removerUltimaString(".", $complemento);
		$cdStr = formatarCodigoAnoComplementoArgs ( $vo->$codigo,$vo->$ano, TAMANHO_CODIGOS, $complemento, false);
	?>
		
	<INPUT type="text" value="<?php echo($cdStr);?>" class="camporeadonlyalinhadodireita" size="<?=strlen($cdStr)+1?>" readonly>	
	<?php	
	if ($temLupa) {
		$chave = $vo->getValorChaveHTML();
		echo getLinkPesquisa ( "../".$vo->getNmTabela()."/detalhar.php?funcao=" . constantes::$CD_FUNCAO_DETALHAR . "&chave=" . $chave );
	}
	
}

function getCampoDadosVOAnoCdDetalhamento($vo,$arrayParametroXNmAtributo,$temLupa=true) {
	if($arrayParametroXNmAtributo == null)
		throw new excecaoGenerica("Atributo de parâmetros de códigos vazio.");	

		$chaves = array_keys($arrayParametroXNmAtributo);
		$atribCd = $chaves[0];
		$atribAno = $chaves[1];
		if ($vo != null) {
			$cd = $vo->$atribCd;
			$ano = $vo->$atribAno;
		}else{
			$semvalor = true;
		}
		
		$cdStr = formatarCodigoAnoComplemento ( $cd, $ano, "");
		// $voContrato = new vocontrato();
		$chave = $vo->getValorChaveHTML ();
		
		$pNmCampoCd = $arrayParametroXNmAtributo[$atribCd];
		$pNmCampoAno = $arrayParametroXNmAtributo[$atribAno];
		
		?>
	<INPUT type="hidden" id="<?=$pNmCampoCd?>"
		name="<?=$pNmCampoCd?>"
		value="<?=$cd?>">
	<INPUT type="hidden" id="<?=$pNmCampoAno?>"
		name="<?=$pNmCampoAno?>"
		value="<?=$ano?>">
		
	<INPUT type="text" value="<?php echo($cdStr);?>" class="camporeadonlyalinhadodireita" size="<?=strlen($cdStr)+1?>" readonly>	
	<?php
	
	//$vo = new voPA();
	if ($temLupa && !$semvalor) {
		echo getLinkPesquisa ( "../".$vo->getNmTabela()."/detalhar.php?funcao=" . constantes::$CD_FUNCAO_DETALHAR . "&chave=" . $chave );
	}
	
}

function getAtributoComoBooleano($param, $padraoSeNULL=false) {
	//echoo($param);
	$retorno = false;
	if(!is_null($param)){
		if(is_bool($param)){	
			$retorno = $param;
		}else if ($param == constantes::$CD_SIM || $param == 1 || $param=="true") {
			$retorno = true;
		}
	}else{
		$retorno = $padraoSeNULL;
	}
	//echoo($retorno);
	return $retorno;
}

function getAtributoBooleanoComoString($param, $trazerStringBooleana = false) {
	$retorno = constantes::$CD_NAO;
	if($trazerStringBooleana){
		$retorno = "false";
	}
	if ($param != null && $param) {
		$retorno = constantes::$CD_SIM;
		
		if($trazerStringBooleana){
			$retorno = "true";
		}		
	}	
	return $retorno;
}

function getCampoRequest($nmCampo, $setarNulo=false) {
	$retorno = null;
	$retorno = @$_POST[$nmCampo];
	if($retorno == null && $setarNulo){
		$retorno = constantes::$CD_CAMPO_NULO;
	}
	return $retorno;
}

/**
 * serve para retornar a pagina de consulta sem acionar o filtro quando nao solicitado
 * @return number
 */
function getLinkRetornoConsulta($nmpagina="index.php"){
	/*$inConsultaHTML = getInConsultarHTMLString();
	$complem = constantes::$ID_REQ_CD_LUPA . "=" . getAtributoBooleanoComoString(isLupa());	
	$retorno = "index.php?consultar=$inConsultaHTML&$complem";*/
	
	$parametros = getParametrosSubmitRetorno();
	$retorno = "$nmpagina?$parametros";
	
	return $retorno;
}

function getParametrosSubmitRetorno(){
	
	$complem = constantes::$ID_REQ_CD_LUPA . "=" . getAtributoBooleanoComoString(isLupa());
	
	$idAtributo = constantes::$ID_REQ_PERMITE_BOTAO_GERAL_LUPA;
	$inPermiteBotaoGeralLupa = getAtributoHTMLGETouPOST($idAtributo);
	if($inPermiteBotaoGeralLupa != null){
		$complem .= "&$idAtributo=$inPermiteBotaoGeralLupa";
	}
	
	$inConsultaHTML = getInConsultarHTMLString();
	$retorno = "consultar=$inConsultaHTML&$complem";
	
	return $retorno;
}

/**
 * funcao chamada na pagina index da entidade
 * @param string $paginamanter
 * @param string $funcao
 * @return string
 */
function getLinkManter($paginamanter, $funcao=null){
	
	$complem = getParametrosSubmitRetorno();
	if($funcao != null){
		$complem .= "&funcao=$funcao";
	}	
	
	$retorno = "$paginamanter?$complem";

	return $retorno;
}

function getInConsultarHTMLString(){
	return getAtributoBooleanoComoString(filtroManter::isConsultarHTML());
}

function getTagHTMLAbreJavaScript($id=null){
    if(isAtributoValido($id)){
        $id = "id=$id";
    }
	return "<SCRIPT language='JavaScript' type='text/javascript' $id>";
}

function getTagHTMLFechaJavaScript(){
	return "</SCRIPT>";
}

function getTagHTMLAbreDIV($nmDiv){
	return "<div id='$nmDiv'>";
}

function getTagHTMLFechaDIV(){
	return "</div>";
}

function getTagDivHTML($nmDiv,$htmlComplementar=null, $conteudo=null){
    return getTagHTMLDIV($nmDiv,$conteudo);
}
function getTagHTMLDIV($nmDiv, $htmlComplementar=null, $conteudo=null){
	return "<div id='$nmDiv' $htmlComplementar>$conteudo</div>";	
}
function getTagHtmlJavaScript($script, $id=null){
    return getTagHTMLAbreJavaScript($id) . "\n" . $script . "\n". getTagHTMLFechaJavaScript();
}

function getTagHTMLAbreFormulario($inConsulta=null){
	return "\n<FORM name='frm_principal' method='post' action='index.php?consultar=$inConsulta'>\n";
}

function getTagHTMLFechaFormulario(){
	return "\n</FORM>\n";
}

function getNmFuncaoDetalharJSPorVO($vo){
	return "detalhar" . $vo->getNmTabela();	
}

function getFuncaoJSDetalharEmailPorVO($vo){
	$nmServidor = constantes::$NM_SERVIDOR;
	$caminhoPagina = "http://$nmServidor/wordpress/UNCT/eContratosDESENV_eclipse/funcoes/" . $vo->getNmTabela() . "/";
	$nmFuncaoJS = getNmFuncaoDetalharJSPorVO($vo);
	return	getFuncaoJSDetalhar($caminhoPagina, true, $nmFuncaoJS);
}

function getFuncaoJSDetalhar($caminhoPagina=null, $isNovaGuia=false, $nmFuncaoJS = "detalhar", $nmPaginaDetalhar="detalhar.php"){
	$retorno = "";
	$isConsultaHML = getInConsultarHTMLString();
	
	$retorno = "\nfunction $nmFuncaoJS(isExcluir) {\n
					var funcao ='';\n
					var chave ='';\n
					var lupa ='';\n
					if(isExcluir == null || !isExcluir){\n
						funcao = '".constantes::$CD_FUNCAO_DETALHAR. "';\n
					}else{\n
						funcao = '".constantes::$CD_FUNCAO_EXCLUIR."';\n
					}\n			
					if (!isRadioButtonConsultaSelecionado('document.frm_principal.rdb_consulta'))\n
							return;\n
			
						chave = document.frm_principal.rdb_consulta.value;\n

						try{\n
							lupa = document.frm_principal.lupa.value;\n
                            if(!isAtributoValido(lupa)){\n
                                var lupaarray = getElementoPorNome('lupa');\n
                                lupa = lupaarray[0].value;\n;
                            }
						}catch(ex){\n
							lupa = 'N';\n
						}\n";
		$link= "'".$caminhoPagina . $nmPaginaDetalhar . "?consultar=$isConsultaHML&funcao=' + funcao + '&chave=' + chave + '&lupa='+ lupa";
		//$retorno.= "location.href=$link;\n";
		$novaGuia="'_blank'";
		if(!$isNovaGuia){
			$novaGuia="'_self'";
		}
		$retorno.= "window.open($link, $novaGuia);\n";
		$retorno.= "}";
	
	/*$retorno = "function detalhar(isExcluir) {\n
	 alert('funcionou');}";*/	
				
	return $retorno;	
}

/**
 * deve ser chamado na tab TR ou TD ou TH
 * @param string $texto
 * @param string $tag
 * @param string $comImagemInterrogacao
 * @return string
 */
function getJSTextoHTMLTabelaTagMouseOver($texto){	
	$texto = str_replace("\"", "", $texto);
	$texto = str_replace("<br>", "", $texto);
	$texto = str_replace("\r", "", $texto);
	$texto = str_replace("\n", "", $texto);
	//$texto = str_replace("'", "", $texto);
	//metodo da bbiblio js	
	$retorno = "onMouseOver=\"try{toolTip('$texto');}catch(ex){toolTip('Erro de exibição');}\" onMouseOut=\"toolTip()\"";	
	return $retorno;
}

function getTextoHTMLMouseOverTag($texto, $tag, $comImagemInterrogacao = true){
	return getTextoHTMLTagMouseOver($texto, $tag, $comImagemInterrogacao);	
}

function getTextoHTMLTagMouseOver($texto, $tag, $comImagemInterrogacao = true){
	
	if($comImagemInterrogacao){
		$imagem = getImagem("ajuda.gif", 15, $tag);
	}
	
	$retorno = "<abbr title='$tag'>$texto$imagem</abbr>";
	
	
	return $retorno;
}

function getImagem($nmImagem, $tam=15, $titulo=null, $pasta=null, $fatorDimensao=null, $link=null){
	$temfatordimensao = isAtributoValido($fatorDimensao);
	
	if(!isAtributoValido($pasta)){
		//$pasta = pasta_imagens;
		$pasta = getPastaImagens();
	}else{		
		if(!$temfatordimensao){
			$tam = "";			
		}else{
			$dimensao = "width='$tam' height='auto'";
		}
	}
	
	if(!$temfatordimensao){
		$dimensao = "width='$tam' height='$tam'";
	}
	
	$retorno = "<img  title='$titulo' src='$pasta" . "$nmImagem' $dimensao>";
	if(isAtributoValido($link)){
		$nmLink = "teste" . rand();
		$retorno = "<A id='$nmLink' name='$nmLink' " . "href=\"" . $link . "\"" . " class='linkNormal'>$retorno</A>";
	}
	
	return $retorno;
}

function getTextoHTMLDestaqueAmarelo($texto, $cor="black"){
	return getTextoHTMLDestacado($texto, $cor, true, "amarelo");	
}

function getTextoHTMLDestacado($texto, $cor="red", $sublinhado = true, $cordefundo=null){
    if(isAtributoValido($texto)){
        $retorno = $texto;
        
        if($sublinhado){
            $retorno = "<u>$retorno</u>";
        }
        
        if($cor != constantes::$CD_OPCAO_SEM_COR){
            $retorno = "<font color='$cor'><b>$retorno</b></font>";
        }
        
        if($cordefundo != null){
            $retorno = "<mark>$retorno</mark>";
        }
    }	
		
	return $retorno;
}
function getTextoHTMLSublinhado($texto){
	return "<u>$texto</u>";
}
function getTextoHTMLNegrito($texto, $sublinhado=false){
	$texto = "<b>$texto</b>";
	if($sublinhado){
		$texto = getTextoHTMLSublinhado($texto);
	}
	return $texto;
}
function getTextoHTMLItalico($texto){
	return "<i>$texto</i>";
}
function getTextoHTMLFonteParametros($texto, $size=12){
	return "<font size='$size'>$texto</font>";
}

function copiarTextoAreaTransferencia($texto, $nmInputTextoTransf=null){
	
	if(!isAtributoValido($nmInputTextoTransf)){
		//$nmInputTextoTransf = constantes::$ID_INPUT_AREA_TRANSFERENCIA;
		$nmInputTextoTransf = "textotransf_$texto";
	}
	
	$html .= getInputHidden($nmInputTextoTransf, $nmInputTextoTransf, $texto);

	$arraylinkcopiarNMfisico = array("javascript:copyToClipBoard('$nmInputTextoTransf');\""
			, "copiar.png"
			, null
			, "Copiar"
			, null
			, false);
		$arraylinkcopiarNMfisico[8] = array(10,15);
	$linkcopiar = getImagemLinkArray ($arraylinkcopiarNMfisico);
		
	$html .= $linkcopiar;

	return $html;
}  

function copiarTextoAreaTransferenciaAlternativo($texto) {
    // Escapa a string para segurança contra XSS e quebras de sintaxe no JS
    //$textoSeguro = htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
    //$textoJson = json_encode($texto);
    
    // Cria o link HTML com o evento onclick chamando a API do Clipboard
    //echo "<a href='#' onclick='navigator.clipboard.writeText($textoJson); alert(\"Copiado: " . $textoSeguro . "\"); return false;'>{$textoSeguro}</a>";
    
    $funcaojs = getFuncaoJSexecutarOperacao("copiarStringParaAreaTransferencia('$texto')");
    $arraylinkcopiarNMfisico = array("javascript:$funcaojs;"
            , "copiar.doc.png"
            , null
            , "Copiar"
            , null
            , false);
    $arraylinkcopiarNMfisico[8] = array(15,15);
    $linkcopiar = getImagemLinkArray ($arraylinkcopiarNMfisico);
    
    $html .= $linkcopiar;
    
    return $html;
    
}

function getDivHtmlAreaTransferencia($dsBotao, $idInputOrigem, $jsBotao=null, $nmDiv=null, $nmInputTextoTransf=null, $comimagemlink = false, $valorInputOpcionalACopiar=null){
    
    //prioriza o valorinputaadicionar pq se ele for passado, eh pra gerar o input hidden que sera copiado
    if(isAtributoValido($valorInputOpcionalACopiar)){
        $stringIdram = "_" . gerarStringRandomicaUnica(16);
        //cria um input de mesmo id com o valor a copiar
        $idInputOrigem = $valorInputOpcionalACopiar .  $stringIdram;     
        $html .= getInputHidden($idInputOrigem, $idInputOrigem, $valorInputOpcionalACopiar);
    }        
		
    $constTextoTransferir = "textotransf_";
	if(!isAtributoValido($nmDiv)){
		//$nmDiv = constantes::$ID_DIV_AREA_TRANSFERENCIA;
		$nmDiv = "div_$idInputOrigem";
	}
	
	if(!isAtributoValido($nmInputTextoTransf)){
		//$nmInputTextoTransf = constantes::$ID_INPUT_AREA_TRANSFERENCIA;
	    $nmInputTextoTransf = $constTextoTransferir . $idInputOrigem;
	}
		
	
	if(!$comimagemlink){
		if($jsBotao == null){
			$jsBotao = "onClick=\"var campo=document.getElementById('$idInputOrigem'); if(campo != null && isAtributoValido(campo.value)){copiarParaAreaTransferencia('$idInputOrigem','$nmDiv','$nmInputTextoTransf');}\"";
		}	
		$botao = getBotaoValidacaoAcesso(getIdBotaoHTMLPorChave($idInputOrigem), $dsBotao, null, false, true, true, true, $jsBotao); 
	}else{
		$arraylinkcopiarNMfisico = array("javascript:copiarParaAreaTransferencia('$idInputOrigem','$nmDiv','$nmInputTextoTransf');\""
				, "copiar.doc.png"
				, null
				, "Copiar"
				, null
				, false);
		$arraylinkcopiarNMfisico[8] = array(15,15);
		$linkcopiar = getImagemLinkArray ($arraylinkcopiarNMfisico);
		
		$botao = $linkcopiar;		
	}
	
	$conteudoDiv = getInputTextArea($nmInputTextoTransf, $nmInputTextoTransf, "");
	//varDumpAdmin($conteudoDiv);
	$html .= getDivHtmlExpansivel($nmDiv, $conteudoDiv, false, 'campoformulario', "black", false); 
	$html .= $botao;
	
	return $html;
}

function getDivHtmlExpansivel($nmDiv, $conteudoDiv=null, $visivel=false, $class = 'campoformulario', $corTexto="red", $comImagem=true){	
	//biblioteca_funcoes_principal.js
	$ocultar = "true";
	if($visivel){
		$ocultar = "false";
	}
	//$strjscolecao = "document.getElementsByName('$nmDiv')";
	$strjscolecao = "document.getElementById('$nmDiv')";
	$esconderjs = "$strjscolecao.style.display==''";
		
	$scriptOnClick = "esconderDiv($strjscolecao, null, $esconderjs);";
	$scriptOnClick = getHTMLJSTagTryCatch($scriptOnClick);
	$pastaimagens = getPastaImagens();	
	$imagem = "<img  title='Expandir' src='" . $pastaimagens . "sinal_mais.gif' width='15' height='15'>";
	if($comImagem){
		$link = "<a href=\"javascript:$scriptOnClick\" >$imagem</a>\n";
	}
	//$html = "$imagem<DIV class='$class' id='$nmDiv' name='$nmDiv' onLoad='ocultarElemento('$nmDiv')'>$conteudoDiv</DIV>";
	$html = "$link\n<DIV class='$class' id='$nmDiv' name='$nmDiv'>\n". getTextoHTMLDestacado($conteudoDiv, $corTexto, false)  . "\n</DIV>\n";
	
	$scriptOnLoad = "esconderDiv($strjscolecao, null, $ocultar);";
	$scriptOnLoad = getHTMLJSTagTryCatch($scriptOnLoad); 
	$html .= getTagHtmlJavaScript($scriptOnLoad);
	return $html;
}

/**
 * permite esconder filtros pouco usados nas telas
 * @param string $pArray
 * @return string
 */
function getTagHTMlAbreLDivFiltroExpansivel($pArrayParam){
	$filtro = $pArrayParam[0];
	$nmDIV = $pArrayParam[1];
	$titulo = $pArrayParam[2];
	
	if($nmDIV == null){
		$nmDIV = filtroManter::$NM_DIV_FILTRO_EXPANSIVEL;
	}
	if($titulo == null){
		$titulo = getTextoHTMLNegrito("Expandir/Esconder.Filtro.EXTRA");
	}
	
	$inFiltroOculto = $filtro->inFiltroOculto;
	if(!isAtributoValido($inFiltroOculto)){
		$inFiltroOculto = getAtributoBooleanoComoString(filtroManter::$IN_FILTRO_OCULTO_PADRAO);
	}
	
	$visivel = !getAtributoComoBooleano($inFiltroOculto);

	$pArray= array($nmDIV, "",
			$titulo
			,$visivel , null, null, true);
	
	$html .= getDivHtmlExpansivelArray($pArray);	
	$html .= getTagHTMLAbreTabela();		
	$html .= getInputHidden(filtroManter::$nmAtrInFiltroOculto, filtroManter::$nmAtrInFiltroOculto, $inFiltroOculto);
	return  $html ;
}

/**
 * @deprecated
 * CONFIRMAR QUE O HTML EH DE FECHAR TABELA...E NAO DE FECHAR DIV
 * USAR O getTagHTMlFechaDivFiltroExpansivelMais
 * @return string
 */
function getTagHTMlFechaDivFiltroExpansivel(){
	$html .= getTagHTMLFechaTabela();
	return  $html ;
}

function getTagHTMlFechaDivFiltroExpansivelMais(){
    $html .= getTagHTMLFechaTabela();
    $html .= getTagHTMLFechaDIV();    
    return  $html ;
}

function setarInFiltroOculto(){
	$isFiltroOcultoPadrao = filtroManter::$IN_FILTRO_OCULTO_PADRAO;
	$inFiltroOcultoPAdrao = getAtributoBooleanoComoString($isFiltroOcultoPadrao);
	$inNOTFiltroOcultoPAdrao = getAtributoBooleanoComoString(!$isFiltroOcultoPadrao);
	
	$nmCampoFiltroOculto = filtroManter::$nmAtrInFiltroOculto;
	
	$html .= "try{var inFiltroOculto = document.getElementById('$nmCampoFiltroOculto').value;";
	$html .= "if(inFiltroOculto == '$inFiltroOcultoPAdrao'){inFiltroOculto='$inNOTFiltroOcultoPAdrao';}else{inFiltroOculto='$inFiltroOcultoPAdrao';}";
	$html .= "document.getElementById('$nmCampoFiltroOculto').value=inFiltroOculto;";
	$html .= "}catch(ex){;};";
	
	return $html;
}

function getDivHtmlExpansivelArray($pArray){
	$nmDiv = $pArray[0];
	$conteudoDiv = $pArray[1];
	$titulo = $pArray[2];
	$visivel = $pArray[3];
	$class = $pArray[4];
	$corTexto = $pArray[5];
	$semTagDIVFinal = $pArray[6];
	
	if($class == null){
		$class = 'campoformulario';
	}
	
	if($corTexto == null){
		$corTexto="black";
	}
						
	//biblioteca_funcoes_principal.js
	$scriptOnLoad = "esconderDiv(document.getElementById('$nmDiv'), null, true);";
	$scriptOnClick = setarInFiltroOculto() . ";esconderDiv(document.getElementById('$nmDiv'), null, document.getElementById('$nmDiv').style.display=='');";
	$pastaimagens = getEnderecoImagens(true); 
 
	$imagem = "<img  title='Entrar' src='" . $pastaimagens . "sinal_mais.gif' width='15' height='15'>";	
	$link = "<a href=\"javascript:$scriptOnClick\" >$imagem</a>";
	//$html = "$imagem<DIV class='$class' id='$nmDiv' name='$nmDiv' onLoad='ocultarElemento('$nmDiv')'>$conteudoDiv</DIV>";
	$html = "$titulo $link<DIV class='$class' id='$nmDiv' name='$nmDiv'>$conteudoDiv";
	if($semTagDIVFinal === false){
		$html .= "</DIV>";
	}
	if($visivel !== true){
		$html .= getTagHtmlJavaScript($scriptOnLoad);
	}
	return $html;
}

/**
 * recupera um atributo com o valor a comparar entre aquele inserido pelo usuario e o que esta na base de dados
 * @param string $nmAtributo
 * @return string
 */
function getAtributoTelaACompararBanco($nmAtributo){
	$nmAtributo .= constantes::$DS_BANCO;
	return $_POST[$nmAtributo];
}

/**
 * retorna varios inputs hidden
 * @param string $pArray
 */
function getInputHiddenPorArrayNomeAlternativo($pArray){
	foreach ($pArray as $id => $valor){
		$id = voentidade::getNomeAtributoAlternativo($id);
		$retorno .= "\n".getInputHidden($id, $id, $valor);		
	}
	return $retorno;
}

/**
 * monta variavel hash pra ser usada no java script
 * @param string $pArray
 * @return string
 */
function montarHashNomeAlternativo($pArrayAtributos, $nmVariavelJS,$isChaveString=false, $isValorString=true){
	foreach ($pArrayAtributos as $atributo){
		$arrayCompleto[$atributo] = voentidade::getNomeAtributoAlternativo($atributo);
	}

	$retorno = getColecaoComoVariavelJS($arrayCompleto, $nmVariavelJS,$isChaveString,$isValorString);
	return $retorno;
}

function montarHashJS($pArrayAtributos, $nmVariavelJS,$isChaveString=false, $isValorString=true){ 
	$retorno = getColecaoComoVariavelJS($pArrayAtributos, $nmVariavelJS,$isChaveString,$isValorString);
	return $retorno;
}

function getInputCampoCheckResponsabilidade($pArrayCamposResponsabilidade, $nmVariavelJS="varJSCamposResponsabilidade", $isChaveString=false, $isValorString=true){
	$nmCheckBox = constantes::$ID_REQ_CHECK_RESPONSABILIDADE;

	$onClickCheck="validaFormRequiredCheckBox(this, $nmVariavelJS);";
	$onClick="validaFormRequiredCheckBox(checkresp, $nmVariavelJS);";
		        
	$retorno = "\n<SCRIPT language='JavaScript' type='text/javascript'>\n";
	$retorno .= getColecaoComoVariavelJS($pArrayCamposResponsabilidade, $nmVariavelJS, $isChaveString, $isValorString); 
	$retorno .= "\n</SCRIPT>";
	$dsresponsa = voMensageria::$DS_RESPONSABILIDADE_CAMPO_OBR;
	//if(isUsuarioAdmin()){
	    $classcores = "destaque-borda-arredondada";//getCorClassDestaqueBordaRedonda("_azul");
	    $jsclick = "onClick=\"javascript:var checkresp=getElementById('$nmCheckBox');checkresp.checked=!checkresp.checked;$onClick\"";
	    $dsresponsa = "<span class='$classcores' $jsclick> $dsresponsa</span>";	    
	//}
	
	$retorno .= "\n<INPUT type='checkbox' id='$nmCheckBox' name='$nmCheckBox' value='' onClick='$onClickCheck'>"
	   . "&nbsp;$dsresponsa";	
	return $retorno;
}

function getInputCampoCheckBox($idCheckBox, $nmCheckBox, $value, $opcaoSelecionada, $descricao=null, $js=null){
	$isChecked = $value == $opcaoSelecionada;
	if($isChecked){
		$checkedstr = "checked";
	}
	$retorno .= "\n<INPUT type='checkbox' id='$idCheckBox' name='$nmCheckBox' value='$value' $checkedstr $js>&nbsp;$descricao";
	return $retorno;
}

function getFuncaoOperacaoHTMLGETPOST(){
	$funcao = @$_GET ["funcao"];
	if(!isAtributoValido($funcao)){
		$funcao = @$_POST ["funcao"];
	}
	return $funcao;
}

function getFuncaoOperacaoHTML(){
	$funcao = @$_GET ["funcao"];
	return $funcao;
}

function getMsgPlaceHolder($msg){
	return "placeholder=\"$msg\"";
}

function getMsgPadraoInputText($complemento=null){
	return getMsgPlaceHolder("Para mais de um registro, separar por ';'. $complemento");
}

function getTagHTMLAbreTabela(){
	return "    <TABLE id='table_filtro' class='filtro' cellpadding='0' cellspacing='0'>
        <TBODY>
				";
}
function getTagHTMLFechaTabela(){
	return "       </TBODY>
	  </TABLE>";
}

function redirecionarPagina($pagina, $NAOlevantarexcecao=false, $vo=null){
	try{		
		header("Location: $pagina",TRUE,307);
	}catch(Exception $ex){
	    if(!$NAOlevantarexcecao){
	        throw $ex;
	    }
		tratarExcecaoHTML($ex, $vo);
	}		
}

/**
 * 
 * @param voentidade $vo
 * @param string $parametrosAlternativos
 */
function redirecionarConfirmarVO($vo, $parametrosAlternativos=null){
    $pegarDadosFormulario = !isAtributoValido($parametrosAlternativos);
        
	try{
        //valida o tamanho do POST
	    validarTamanhoFormPost();	    
	    
	    if($pegarDadosFormulario){
		  $vo->getDadosFormulario();
		  $funcaoPost = @$_POST["funcao"];
	    }else{
	        $temfuncao = existeStr1NaStr2("funcao", $parametrosAlternativos);
	        $parametros .= "&$parametrosAlternativos";	        
	    }
		
		putObjetoSessao("vo", $vo);	
		$complemento = getParametrosSubmitRetorno();
		if(isAtributoValido($complemento)){
			$parametros .= "&$complemento";
		}
	
		if(!isAtributoValido($funcaoPost)){
		    //tenta pegar do parametro
		    if(!$temfuncao){
		        //so permite pegar funcao do GET senao tiver no POST e nem em parametrosalternativos
		        $funcao = @$_GET["funcao"];		        
		    }
		    
			if($funcao == constantes::$CD_FUNCAO_EXCLUIR_VARIOS){
				$chaves = @$_GET["chave"];
				$parametros .= "&funcao=$funcao&chaves=$chaves";
				//consultar vai igual a S porque pra excluir, eh preciso consultar antes
				$parametros .= "&consultar=S";
			}
		}
					
		redirecionarPagina("../confirmar.php?class=".$vo->getNmClassProcesso() . $parametros); 
		//header("Location: ../confirmar.php?class=".$vo->getNmClassProcesso() . $parametros,TRUE,307);
	}catch(Exception $ex){
		tratarExcecaoHTML($ex, $vo);
	}	
}

function getFuncaoFormSubmit($nmPagina = "confirmar.php"){
	$complemento = getParametrosSubmitRetorno();
	$separador = "?";
	$existeParametrosPre = existeStr1NaStr2("?", $nmPagina);
	if($existeParametrosPre){
	    $separador = "&";
	}
	return "$nmPagina".$separador.$complemento;
}

function getAtributoHTMLGETouPOST($nmAtributo) {
	$param = @$_GET [$nmAtributo];
	if (!isAtributoValido($param)) {
		$param = @$_POST [$nmAtributo];
	}
	
	//echoo("$nmAtributo tem valor $param");
	return $param;
}

function inserirInputsFormConsultar($numTotalRegistros, $isFuncaoListar=false){
	/*foreach ($pArrayBiDimensional as $id => $valor){
	 $html .= getInputHidden($id, $id, $valor);
	 }*/    
	
	$idutilizarSessao ="utilizarSessao";
	$idnumTotalRegistros ="numTotalRegistros";
	$idconsultar =filtroManter::$nmAtrCdConsultar;//"consultar";
	$funcao ="funcao";
	$funcao_listar ="funcao_listar";
	$idLupa = constantes::$ID_REQ_CD_LUPA;
	
	$vlfuncao = getAtributoHTMLGETouPOST($funcao);	
	
	$html .= getInputHidden($idutilizarSessao, $idutilizarSessao, "N"). "\n";
	$html .= getInputHidden($idnumTotalRegistros, $idnumTotalRegistros, $numTotalRegistros). "\n";
	$html .= getInputHidden($idconsultar, $idconsultar, "N"). "\n";
	//$html .= getInputHidden($funcao, $funcao, $vlfuncao). "\n";
	
	$idPermiteBotaoGeralLupa = constantes::$ID_REQ_PERMITE_BOTAO_GERAL_LUPA;
	$html .= getInputHidden($idPermiteBotaoGeralLupa, $idPermiteBotaoGeralLupa, getAtributoHTMLGETouPOST($idPermiteBotaoGeralLupa)). "\n";
	
	$vo_id = constantes::$ID_REQ_VO_ID;
	$html .= getInputHidden($vo_id, $vo_id, getAtributoHTMLGETouPOST($vo_id)). "\n";
	$html .= getInputHidden($funcao_listar, $funcao_listar, getAtributoBooleanoComoString($isFuncaoListar)). "\n";
	$html .= getInputHidden($idLupa, $idLupa, getAtributoHTMLGETouPOST($idLupa)) . "\n";

	echo $html;
}

//$funcao = @$_GET["funcao"];

function inserirInputsFormManter(){
	/*foreach ($pArrayBiDimensional as $id => $valor){
		$html .= getInputHidden($id, $id, $valor);
	}*/
	$idfuncao = "funcao";
	$idPermiteBotaoGeralLupa = constantes::$ID_REQ_PERMITE_BOTAO_GERAL_LUPA;
	$idLupa = constantes::$ID_REQ_CD_LUPA;
	
	$html .= getInputHidden($idfuncao, $idfuncao, getAtributoHTMLGETouPOST($idfuncao)) . "\n";	
	$html .= getInputHidden($idPermiteBotaoGeralLupa, $idPermiteBotaoGeralLupa, getAtributoHTMLGETouPOST($idPermiteBotaoGeralLupa)). "\n";
	$html .= getInputHidden($idLupa, $idLupa, getAtributoHTMLGETouPOST($idLupa)) . "\n";
	
	//varDumpAdmin(getAtributoHTMLGETouPOST($idLupa));
	
	echo $html;
}

function inserirInputsFormDetalhar($vo){
	//$vo = new voARP();
	inserirInputsFormManter();
	$html .= getInputHidden(voentidade::$nmAtrSqHist, voentidade::$nmAtrSqHist, $vo->sqHist) . "\n";
	echo $html;
}

/**
 * usada para transformar um boolean php em expressao booleana JS
 * @param string $boolean
 * @return string
 */
function getExpressaoBooleanJS($boolean, $validarComTRUE=true, $aspasDuplas=false){
	$aspasSimples = !$aspasDuplas;
	$result = getVarComoString(constantes::$CD_SIM, $aspasSimples);
	if(!$validarComTRUE){
		$result = getVarComoString(constantes::$CD_NAO, $aspasSimples);
	}
	return getVarComoString(getAtributoBooleanoComoString($boolean), $aspasSimples) . "==$result";
}

function getJSExpressaoBoolean($boolean, $validarComTRUE=true, $aspasDuplas=false){
    return getExpressaoBooleanJS($boolean, $validarComTRUE, $aspasDuplas);
}

function getLinkSistema(){
	$nmServer = constantes::$NM_SERVIDOR;
	return  "http://$nmServer/wordpress/UNCT/eContratosDESENV_eclipse/index.php";	
}

function getLinkMensageriaJanela($sqmsg){
	return getLinkTexto("Link.Mensageria", 
			constantes::getEnderecoServidorFuncoes() . voMensageria::getNmTabela()."/detalhar.php?funcao=" . constantes::$CD_FUNCAO_DETALHAR . "&chave=$sqmsg");
}


function exibirMensagemErroAjaxHtml($ex, $voEntidade=null) {
	$msg = "ERRO";
	if($voEntidade != null){
		$msgCampo = " - VERIFIQUE o ".$voEntidade->getTituloJSP();
	}
	$msg .= $msgCampo;
	$ajuda = getTextoHTMLTagMouseOver("Ajuda", $ex->getMessage());
	$retorno = "<INPUT type='text' class='camporeadonly' size=50 readonly value='$msg'>$ajuda";
		
	return $retorno;
}

function getDescricaoModalidadePL($cd,$tpContrato=null){
	if($tpContrato == dominioTipoContrato::$CD_TIPO_PROFISCO){
		$tpcomplemento = dominioTipoContrato::$DS_CONTRATO_EFISCO_PROFISCO."-";
	}
	return $tpcomplemento.dominioModalidadeProcLicitatorio::getDescricao($cd);
}
function getNumeroFormatado3Digitos($cd){
	return complementarCharAEsquerda($cd, "0", 3);
}
function getDescricaoEspecieContrato($chave){
	return dominioEspeciesContrato::getDescricao($chave);
}

/**
 * $arrayBidimensionalLinhaXCelula é array (linhas) de array (celulas)
 * @param string $arrayBidimensionalLinhaXCelula
 * @param number $cellpadding
 * @param string $valign
 * @return string
 */
function getHTMLTABLE($arrayBidimensionalLinhaXCelula, $cellpadding=0, $valign="middle", $halign="left", $nowrap=false){
    if($nowrap){
        $nowrap = "nowrap";
    }
	$html = 
	"<TABLE cellpadding=$cellpadding cellspacing=$cellpadding align=$halign>";
	
	foreach ($arrayBidimensionalLinhaXCelula as $linha){
		$html .= "\n<TR>";
		foreach ($linha as $celula){
			$html .= "\n<TD valign=$valign align=$halign $nowrap>$celula\n</TD>";
		}
		$html .= "\n</TR>";
	}	
		
	$html .= "\n</TABLE>";
	
	return $html;	
}

function exibirLetreiro($texto){
	//return "<marquee>$texto</marquee>";
	//if(isUsuarioAdmin())
	   //return "<div class='marquee-container'><span class='marquee-text'>$texto</span></div>";	   
	return "<div class='div-rotativa'><span class='texto-rotativo'>$texto</span></div>";
}

function getMSGComunicacaoSEI(){
    $msg = null;
    $validar = existeStr1NaStr2("/eContratosDESENV_eclipse/index.php", getURLPaginaPHP());
    if($validar){
        try{            
            getObjetoComunicacaoSEI();
        }catch (excecaoServicoSEIIndisponivel $ex){
            $msg .= "Falha na integração com o SEI. Favor aguardar restabelecimento.";        
        }catch (excecaoGenerica $ex){
            $msg .= $ex->getMsgEconti();
        }catch (Exception $ex){
            ;
        }
    }
    
    return $msg;    
}

function exibirMensagemTemporaria(){
    $msg = null;
	if(voMensageria::$ATIVADO_LETREIRO){
	    
	   $msg = getMSGComunicacaoSEI();	   
	   $temerroSEI = isAtributoValido($msg);
	    
		$vousu = getVOUsuarioInfoLogado();
		//$vousu = new voUsuarioInfo();
		$iseduardo = ($vousu->id + 0) == 19; 
		//if($iseduardo && isUsuarioVinculoSetor(dominioSetor::$CD_SETOR_GEAC,$vousu)){
		if(isUsuarioVinculoSetor(dominioSetor::$CD_SETOR_GEAC,$vousu)){
			//$msg .= voMensageria::$MSG_TEMPORARIA_LETREIRO;
		    if($temerroSEI){
		     $msg = "Mensagem AUTOMÁTICA exibida apenas no MENU inicial: $msg";
			 $retorno = exibirLetreiro("<b>".constantes::$nomeSistema." informa: $msg</b>");
		    }else{
		        if(voMensageria::$ATIVADO_LETREIRO){
		            $msg  = voMensageria::$MSG_TEMPORARIA_LETREIRO;
		            $retorno = exibirLetreiro("<b>".constantes::$nomeSistema." informa: $msg</b>");
		        }
		    }
		}
	}
	return $retorno;
}

function getIdTelaCampoHiddenComCheckBox($idcampobase){
    return $idcampobase . "_tela";
}

/**
 * Para uso com o campo comnenhum
 * @param array $array
 * @return string
 */
function getInputTextArray($array){
	$idCd = $array[0];
	$nmCd = $array[1];
	$valueCD = $array[2];
	$class = $array[3];
	$tam = $array[4];
	$tammax = $array[5];
	$comCampoOpcaoNenhumCheckBox = getAtributoComoBooleano($array[6]);
	$isdetalhamento= getAtributoComoBooleano($array[7]);
	$js = $array[8];
		
	$isopnNenhum = $valueCD == constantes::$CD_OPCAO_NENHUM || $valueCD == constantes::$CD_OPCAO_NENHUM_INTEIRO;
	if(!isAtributoValido($class)){
		$class = constantes::$CD_CLASS_CAMPO_NAO_OBRIGATORIO;
	}
	
	$valueCDTela = $valueCD;
	if($isopnNenhum){
	    $class = constantes::$CD_CLASS_CAMPO_READONLY;
	    $valueCDTela = constantes::$DS_OPCAO_NENHUM;;
	}	
		
	if($isdetalhamento){
	    if(!isAtributoValido($tam)){
	        $tam = strlen($valueCD);
	    }
	    $retorno = getDetalhamentoHTML("", "", $valueCDTela, $tam);
	    $retorno .= getInputHidden($idCd, $nmCd, $valueCD);				
	}else{
		if($comCampoOpcaoNenhumCheckBox){
			$nmCamposDocApagar = array(
					$idCd,
			);
			
			$dsnenhum = constantes::$DS_OPCAO_NENHUM;
			$cdnenhum = constantes::$CD_OPCAO_NENHUM;
			$idCheck = select::getIDCheckExceto($idCd);
			$jscheck = "var campoCheck = getElementByIdValido('$idCheck');
				var campoText = getElementByIdValido('$idCd');
				var habilitartemp = !campoCheck.checked;
				habilitarCampoElementoMais(campoText, habilitartemp, true, true);
				if(!habilitartemp){	
					campoText.value='$dsnenhum';
				}";
								
			$idCdTela = getIdTelaCampoHiddenComCheckBox($idCd);
			$nmCdTela = getIdTelaCampoHiddenComCheckBox($nmCd);
			$campotelajs = getCampoManipuladorJSTela($idCdTela);
			$campohiddenjs = getCampoManipuladorJSTela($idCd);
			$campoCheckTelajs = getCampoManipuladorJSTela($idCheck);
			
			//function habilitarCampoComMudancaClasse(idCampoTexto, idCheckbox, pvalorOriginal=null, pManterVazioAposSelecionado=false, pvlOpcionalSeChecado=null) {
			
			$jscheck = "habilitarCampoComMudancaClasse('$idCdTela', '$idCheck','$valueCD', true, '$dsnenhum');
                var vlnegativo='$cdnenhum'; 
                if(!$campoCheckTelajs.checked){vlnegativo=$campotelajs". ".value;}$campohiddenjs" 
	               . ".value=vlnegativo;";
			
			$jsapagar = getJSBorracha($nmCamposDocApagar, $jscheck);
			/*if($valueCD == $cdnenhum){
			    $valueCDTela = $dsnenhum;
			}*/
			//varDumpAdmin($jsapagar);
			$checkhtml = getInputCampoCheckBox($idCheck, $idCheck,$cdnenhum, $valueCD, $dsnenhum, "onClick=\"javascript:$jsapagar;\"");			
			$retorno = getInputText($idCdTela, $nmCdTela, $valueCDTela, $class, $tam, $tammax, $js . " onKeyUp=\"$campohiddenjs.value=this.value\"") . $checkhtml;
			$retorno .= getInputHidden($idCd, $nmCd, $valueCD);
		}else{
		    $retorno = getInputText($idCd, $nmCd, $valueCD, $class, $tam, $tammax, $js);
		}
	}
	
	return $retorno;
}

function getCampoManipuladorJSTela($idCd){    
    return "getElementById('$idCd')";    
}

function getInputTextCodigoDescricao($array){
	$voentidade = $array[0];
	$idCd = $array[1];
	$idDS = $array[2];
	$valueCD = $array[3];
	$valueDS = $array[4];
	$titulo = $array[5];
	$comCampoOpcaoNenhumCheckBox = getAtributoComoBooleano($array[6]);
	$isdetalhamento= getAtributoComoBooleano($array[7]);
	$jsOpcional = $array[8];
	
	//$voentidade = new vogestor();
	$cd = $valueCD;
	if($valueCD ==constantes::$CD_OPCAO_NENHUM_INTEIRO){
		//pq ai vai o valor no check
		$cd = null;
	}
	$retorno = "Cd.:" . getInputText($idCd, $idCd, complementarZerosAEsquerda($cd), constantes::$CD_CLASS_CAMPO_READONLY, 5)
	. "Descrição:" . getInputText($idDS, $idDS, $valueDS, constantes::$CD_CLASS_CAMPO_READONLY);
	 
	$idCheck = select::getIDCheckExceto($idCd);
	if(!$isdetalhamento){
		$retorno .= getLinkPesquisaJS("../" . $voentidade->getNmTabela(), $jsOpcional);
		$nmCamposDocApagar = array(
				$idCd,
				$idDS,
		);
		if($comCampoOpcaoNenhumCheckBox){			
			//$idCheck = dominio::getch$nmCampoOpcaoNenhumCheckBox;
			//$jscheck = "var campoCheck = getElementByIdValido('$idCheck');campoCheck.checked=true;";
			$jsapagar = getJSBorracha($nmCamposDocApagar, $jscheck);			
			$retorno .= getInputCampoCheckBox($idCheck, $idCheck, constantes::$CD_OPCAO_NENHUM_INTEIRO, $valueCD, "Nenhum", "onClick=\"javascript:$jsapagar;\"");
			
			//getCheckBoxBoolean($idRadio, $nmRadio, $chave, $checked = null, $complementoHTML = null, $descricao=null, $textoHTMLAnterior=null);
		}
	}else{
		if($valueCD == constantes::$CD_OPCAO_NENHUM_INTEIRO){
			$retorno = getInputCampoCheckBox($idCheck, $idCheck, constantes::$CD_OPCAO_NENHUM_INTEIRO, $valueCD, "Nenhum", "disabled");
		}else if(is_null($valueCD)){
			$retorno = getDetalhamentoHTML($idCheck, $idCheck, constantes::$DS_OPCAO_NENHUM);
		}
	}
	
	$retorno = " $titulo: ". $retorno;
	return $retorno;
	
}

function inserirInputDHUltAlteracaoEntidade($voentidade){
	$nminput = voentidade::getNmAtributoSQLDHUltimaAlteracaoEntidade($voentidade);
	$html .= getInputHidden($nminput, $nminput, $voentidade->dhUltAlteracao). "\n";
	echo $html;
}

function existeStringNoNomeDaPagina($str){
	$nmPaginaChamada = $_SERVER['PHP_SELF'];
	return existeStr1NaStr2($str, $nmPaginaChamada);	
}

function formatarTextoHTML($texto, $retirarDuploPulo=true){
	$texto = str_replace("\n", "<br>", $texto);
	//varDumpAdmin($texto);
	if($retirarDuploPulo){
		$texto = str_replace("<br><br>", "<br>", $texto);
	}
	
	return $texto;	
}

function getLegendaInferior($legenda, $class="legenda"){
	return "<figcaption class='$class'>$legenda</figcaption>";
}

function getMSGOrientacaoHTML($msg){
	return getTextoHTMLDestacado($msg, "red", false, "yellow");
}

function getIdCampoBase($nmcampo){
	return $nmcampo . "_base"; 
}

function getParametroPermiteBotaoGeralLupa(){
	return constantes::$ID_REQ_PERMITE_BOTAO_GERAL_LUPA . "=S";
}

function getIdRadioTpPrazoContrato($pNmCampoDtInicio, $separador="_"){
	return getIdComponenteHTMLPorChave($pNmCampoDtInicio, "idprazo",$separador);
}

function getBooleanoComoStringHTMLChecked($boo){
	$retorno = "";
	if($boo){
		$retorno = "checked";
	}
	return $retorno;
}

/**
 * componente recebe datahtml
 * @param string $array
 */
function getComponenteHTMLPeriodoDiasMesesAnos($array){
	$pNmCampoDtInicioAux = $array[0];
	$pNmCampoDtFimAux = $array[1];
	$pNmCampoRadio = $array[2];
	$pNmCampoVlPrazo = $array[3];
	
	$voContrato = $array[4];
	$pJsComplementarData = $array[5];
	$pJsComplementarRadio = $array[6];
	$pJsComplementarPrazo = $array[7];
	$pNmCampoDtInicioVigencia = $array[8];
	$pNmCampoDtFimVigencia = $array[9];		
	if(isAtributoValido($pNmCampoDtInicioVigencia)){
	    $pNmCampoDtInicioVigencia = getVarComoString($pNmCampoDtInicioVigencia);
	}else{
	    $pNmCampoDtInicioVigencia = 'null';
	}
	if(isAtributoValido($pNmCampoDtFimVigencia)){
	    $pNmCampoDtFimVigencia = getVarComoString($pNmCampoDtFimVigencia);
	}else{
	    $pNmCampoDtFimVigencia = 'null';
	}
	
	if(!isContratoValido($voContrato)){
		$voContrato = new vocontrato();
	}
	
	$pvlCampoDtInicio = $voContrato->dtVigenciaInicialSQL;
	$pvlCampoDtFim = $voContrato->dtVigenciaFinalSQL;
	$pvlCampoRadio = $voContrato->tpContagemPrazo;
	$numPrazo = intval($voContrato->numPrazo);
	if($numPrazo == 0){
	    $pArrayPrazo[] = $pvlCampoDtInicio;
	    $pArrayPrazo[] = $pvlCampoDtFim;
	    $pArrayPrazo[] = false;
	    $pArrayPrazo[] = false;	 
	    $numPrazo = getQtdMesesEntreDatasArray($pArrayPrazo);
	}
	$pvlCampoPrazo = complementarZerosAEsquerda($numPrazo,3);	
	
	$separador = "_";
	
	//$pNmCampoVlPrazo = getIdComponenteHTMLPorChave($pNmCampoDtInicio, "vlprazo",$separador);
	
	$nmclass = "camponaoobrigatorio";
	$jsFormataPeriodoDatasPorPrazo = "formataCampoPeriodoDatasPorPrazo(this, '$pNmCampoDtInicioAux', '$pNmCampoDtFimAux', '$pNmCampoVlPrazo', '$pNmCampoRadio' ,$pNmCampoDtInicioVigencia , $pNmCampoDtFimVigencia)";
	
	$nmcampoDtInicioContrato = vocontrato::$nmAtrDtVigenciaInicialContrato;
	$nmcampoDtFimContrato = vocontrato::$nmAtrDtVigenciaFinalContrato;
	
	$jsData1 = $jsData2 = "onChange=\"$jsFormataPeriodoDatasPorPrazo ;";
	$jsData1 .= getJSCopiaDadosCampo1ParaCampo2($nmcampoDtInicioContrato) . ";\"";
	$jsData2 .= getJSCopiaDadosCampo1ParaCampo2($nmcampoDtFimContrato, "this", true, false ) . ";\"";	
	
	$htmlData .= getInputTextData($pNmCampoDtInicioAux, $pNmCampoDtInicioAux, $pvlCampoDtInicio, $nmclass, $jsData1 . $pJsComplementarData, true);
	$htmlData .= " a " . getInputTextData($pNmCampoDtFimAux, $pNmCampoDtFimAux, $pvlCampoDtFim, $nmclass, $jsData2 . $pJsComplementarData, true);
		
	$jscamponumerico = "onKeyUp=\"validarCampoNumericoPositivoAux(this);\"";

	$jscomplementarVlprazo = getJSCopiaDadosCampo1ParaCampo2($nmcampoDtFimContrato, "getElementByIdValido('$pNmCampoDtFimAux')", true, false);
	
	$jsonblur = "onBlur=\"if(isAtributoValido(this.value)){this.value=completarNumeroComZerosEsquerda(this.value, 3);}$jsFormataPeriodoDatasPorPrazo;$jscomplementarVlprazo;\"";	
	$htmlPrazo = getInputText($pNmCampoVlPrazo, $pNmCampoVlPrazo, $pvlCampoPrazo, $nmclass, 3, 3, "$jscamponumerico $jsonblur $jsonChange $pJsComplementarPrazo");
	
	
	$vlDia = dominioTipoContagemPrazo::$CD_DIA;
	$vlMes = dominioTipoContagemPrazo::$CD_MES;
	$vlano = dominioTipoContagemPrazo::$CD_ANO;
	
	$jsRadio = "onClick=\"$jsFormataPeriodoDatasPorPrazo;$jscomplementarVlprazo;\"";
	$htmlradio .= getTextoHTMLNegrito("Em ");
	
	$htmlradio .= getRadioButton($pNmCampoRadio, $pNmCampoRadio, $vlDia, $pvlCampoRadio == $vlDia, $jsRadio) . "Dias "; 
	$htmlradio .= getRadioButton($pNmCampoRadio, $pNmCampoRadio, $vlMes, $pvlCampoRadio == $vlMes, $jsRadio) . "Meses ";
	$htmlradio .= getRadioButton($pNmCampoRadio, $pNmCampoRadio, $vlano, $pvlCampoRadio == $vlano, $jsRadio) . "Anos ";
		
	$htmlradio .= $htmlData;
	$htmlradio .= getTextoHTMLNegrito(" Prazo $htmlPrazo");
	$html .= $htmlradio; 
						
	$nmCampos = array($pNmCampoDtFimAux,$pNmCampoVlPrazo);
	$jsborracha = getJSTagTryCatch("getElementByIdValido('$pNmCampoDtInicioAux').value = converterDataHTMLtoSQL(getElementByIdValido($pNmCampoDtInicioVigencia).value, '-',false);");
	
	$html .= getBorrachaArray(array($nmCampos, null, $jsborracha));
	
	return $html;
}

function getComponenteHTMLPeriodoDiasMesesAnosDetalhamento($array){
	$pNmCampoDtInicio = $array[0];
	$pNmCampoDtFim = $array[1];
	$pNmCampoRadio = $array[2];
	$pNmCampoVlPrazo = $array[3];

	$voContrato = $array[4];
	$pJsComplementarData = $array[5];
	$pJsComplementarRadio = $array[6];
	$pJsComplementarPrazo = $array[7];

	if(!isContratoValido($voContrato)){
		$voContrato = new vocontrato();
	}

	//varDumpAdmin($voContrato);
	
	$pvlCampoRadio = $voContrato->tpContagemPrazo;
	$pvlCampoPrazo = complementarZerosAEsquerda(intval($voContrato->numPrazo),3);

	$nmclass = "camporeadonly";

	$htmlPrazo = getInputText($pNmCampoVlPrazo, $pNmCampoVlPrazo, $pvlCampoPrazo, $nmclass, 3, 3, " $pJsComplementarPrazo");

	$htmlradio .= getTextoHTMLNegrito("Em");
	$htmlradio .= dominioTipoContagemPrazo::getHtmlDetalhamentoRadio($pNmCampoRadio, $pNmCampoRadio, $pvlCampoRadio);
	//$htmlradio .= $htmlData;
	$htmlradio .= getTextoHTMLNegrito("|Prazo $htmlPrazo");
	$html .= $htmlradio;
		
	return $html;
}

function getJSCopiaDadosCampo1ParaCampo2($pNmCampo2, $pCampoJS1="this", $isCopiaInputDatePraText=true, $copiarSeVazio=true){    
    $isCopiaInputDatePraTextstr = getAtributoBooleanoComoString($isCopiaInputDatePraText, true);
    $copiarSeVazioStr = getAtributoBooleanoComoString($copiarSeVazio, true);
	return "copiaDadosCampo1ParaCampo2('$pNmCampo2', $pCampoJS1, $isCopiaInputDatePraTextstr, $copiarSeVazioStr)";
}

function getJSTagTryCatch($blocotry, $blococatch=";"){
	return "try{" . $blocotry . "}catch(ex){" . $blococatch . "}";
}

/**
 * recupera depois de inserido com $_COOKIE[nome_cookie]
 * @param string $name
 * @param string $value
 * @param number $expires
 * @param string $path
 * @param string $domain
 * @param boolean $secure
 * @param boolean $httponly
 */
function setCookieEconti(
    $name, 
    $value, 
    $expires = 0, 
    $path = "", 
    $domain = "", 
    $secure = false, 
    $httponly = false){
    //setcookie(string $name, string $value = "", int $expires = 0, string $path = "", string $domain = "", bool $secure = false, bool $httponly = false): bool
    
    setcookie($name, $value, $expires, $path, $domain, $secure,$httponly);
}

function getCookie($name){        
    return $_COOKIE[$name];
} 

function getMensagemConfirmacaoEconti($msg="Deseja continuar?", $opcaoSIM="Sim", $opcaoNAO = "Não",$comBotaoTeste=false){
    $nmfuncao = "mostrarConfirm";
    $htmlbotaoteste = "";
    if($comBotaoTeste){
        $htmlbotaoteste = "<button onclick='$nmfuncao()'>Mostrar Confirmação</button>";
    }
    $html = "
    <!DOCTYPE html>
    <html>
    <head>
    <title>Confirmação Personalizada</title>
    <style>
    #dialogo {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background-color: white;
        padding: 20px;
        border: 1px solid black;
        box-shadow: 2px 2px 5px rgba(0, 0, 0, 0.3);
        display: none;
    }
    </style>
    </head>
    <body>
    $htmlbotaoteste
    <div id='dialogo'>
    <p>$msg</p>
    <button id='botaoSim'>Sim</button>
    <button id='botaoNao'>Não</button>
    </div>
    <script>
    const dialogo = document.getElementById('dialogo');
    const botaoSim = document.getElementById('botaoSim');
    const botaoNao = document.getElementById('botaoNao');
    
    function $nmfuncao() {
        dialogo.style.display = 'block';
        
        botaoSim.onclick = function() {
            //alert('Sim clicado!');
            dialogo.style.display = 'none';
            return true; 
        };
        
        botaoNao.onclick = function() {
            //alert('Não clicado!');
            dialogo.style.display = 'none';
            return false;
        };
    }
    </script>
    
    </body>
    </html>";
    return $html;
}

function getCorClassDestaqueBordaRedonda($cor=null){
    return dominioTipoDemandaContrato::$class_destaque_borda_redonda . $cor;
}

function getHTMLTextoSpan($texto, $cor=null){
    $class = dominioTipoDemandaContrato::$class_destaque_borda_redonda . $cor;
    $retorno = "<span class='$class'>$texto</span>";
    return $retorno;
}

function getHTMLTextoSpanCaixa($texto){
    $retorno = "<span class='destaque-caixa'>$texto</span>";
    return $retorno;
}

function getJSLinhaSelecionarRegistro($voAtual, $nmradio = "rdb_consulta", $comIdTR = false, $vlChaveOpcional=null){
    //bibli.principal
    //formato funcao callback equivale a uma funcao dentro da outra
    //realizarOperacao(() => somar(20, 8));    
    $chaveregistro = $voAtual->getValorChaveHTML ();
    if(isAtributoValido($vlChaveOpcional)){
        $chaveregistro = $vlChaveOpcional;
    }    
    
    //$jsselectLinha = "selecionarRadio('$nmradio', '$chaveregistro')";
    //$jsselectLinha = "realizarOperacao(() => selecionarRadio('$nmradio', '$chaveregistro'))";    
    if($comIdTR){
        $idTR = "TR_$chaveregistro";
        $idTRparametrofuncao = ",'$idTR'";
        $idTRlinha = " id='$idTR' ";
    }
    
    $jsselectLinhaOpcao1 = "selecionarRadioOuCheckBox('$nmradio', '$chaveregistro' $idTRparametrofuncao);";
    $jsselectLinhaOpcao2 = "realizarOperacao(() => selecionarRadio('$nmradio', '$chaveregistro'));";
        
    $trycatch = "try{" . $jsselectLinhaOpcao1 . "}catch(ex){" . $jsselectLinhaOpcao2 . "}";
    
    $jsselectLinha = $idTRlinha . "onClick=\"$trycatch\"";
    return $jsselectLinha;
}

function getHTMLTagToolTipMouseOver($textomouseover){
    $size = 300;
    if(strlen($textomouseover) > 40){
        $size = 400;
    }
    $textomouseoverlink = "onMouseOver=\"toolTip('$textomouseover', $size)\" onMouseOut=\"toolTip()\"";
    return $textomouseoverlink ;
}

function getHTMLSpan($descricao, $js=null, $classcores="destaque-borda-arredondada_azul", $idalternativo=null, $textomouseover = null){    
    if(isAtributoValido($textomouseover)){
        $textomouseoverlink = getHTMLTagToolTipMouseOver($textomouseover);
    }    
    return "<span class='$classcores' $js $textomouseoverlink>$descricao</span>";
}

function getJSRedirecionarURL($url){
    return "window.location.replace('$url');";
}

function isPRTSEI($numPRT){
    return voDemanda::isPRTSEI($numPRT);
}

function getHTMLAbreTRConsulta($voAtual, $isRadio=true, $classtr = "dados"){
    return getHTMLTRAbreConsulta($voAtual, $isRadio, $classtr);
}
function getHTMLTRAbreConsulta($voAtual, $isRadio=true, $classtr = "dados", $complementohtml = null){
    return "<TR class=$classtr " . getJSLinhaSelecionarRegistro($voAtual, "rdb_consulta", true). " $complementohtml >";
}

function getHTMLJSTagTryCatch($jsselectLinhaTRY, $jsselectLinhaCatch=";"){
    return "try{" . $jsselectLinhaTRY . "}catch(ex){" . $jsselectLinhaCatch . "}";
}

function getHTMLLinhaTituloSeparacao($titulo, $classlinha="textoseparadorgrupocampos", $htmlcomplementar=null){
    $html = "<TR>
    <TD class='$classlinha' halign='left' $htmlcomplementar>
    <DIV >&nbsp;$titulo</DIV>
	</TD>
	</TR>";
	return $html;	
}

function getHTMLLinhaTituloSeparacaoColecao($titulo, $fatoratual, $fatorcomparacao, $classlinha=null, $htmlcomplementar=null){
    if($fatoratual != $fatorcomparacao){
        $html = getHTMLLinhaTituloSeparacao($titulo, $classlinha, $htmlcomplementar);
    }
    return $html;
}

function getMsgHTMLSucesso($texto, $cordefundo="yellow"){
    return getTextoHTMLDestacado($texto, "blue", false, $cordefundo);    
}

function getMsgHTMLErro($texto, $cordefundo="yellow"){
    return getTextoHTMLDestacado($texto, "red", true, $cordefundo);
}

function exibirTextoHTMLFormatado($texto){
    return nl2br(htmlspecialchars($texto));
}

function getTextoHTMLEmMoldura($texto, $bckgroundcolor="#e8f5e9"){
    return "<div class='moldura-texto' style='background-color: $bckgroundcolor;'>" . exibirTextoHTMLFormatado($texto) ."</div>";
}
function getHTMLCampoLabel($id, $label){
    return getCampoHTMLLabel($id, $label);
}

function getCampoHTMLLabel($id, $label){
    return "<label id='$id'>$label</label>";
}

function validarTamanhoFormPost() {
    // 1. Verifica se é uma requisição POST
    if ($_SERVER['REQUEST_METHOD'] == 'POST' &&
    empty($_POST) &&
    $_SERVER['CONTENT_LENGTH'] > 0) {
        
        // 2. Compara o tamanho da requisição com o post_max_size do php.ini
        $postMax = ini_get('post_max_size');
        
        // Converte o valor do php.ini (ex: 8M) para bytes
        $limit = parseSize($postMax);
        
        if ($_SERVER['CONTENT_LENGTH'] > $limit) {
            throw new excecaoGenerica(
                    "O tamanho do formulário excede o limite de {$postMax} definido pelo sistema."
            );
            //"O tamanho do POST excede o limite de {$postMax} definido pelo sistemano php.ini."
        }
    }
    
    // 3. Verificação específica para upload de arquivos (upload_max_filesize)
    if (isset($_FILES)) {
        foreach ($_FILES as $file) {
            if ($file['error'] === UPLOAD_ERR_INI_SIZE) {
                throw new excecaoGenerica("Um arquivo enviado excede o limite definido pelo sistema.");
            }
            //throw new excecaoGenerica("Um arquivo enviado excede o limite definido($upload_max_filesize) pelo sistema.");
        }
    }
}

// Função auxiliar para converter "8M", "1G" para bytes
function parseSize($size) {
    $unit = preg_replace('/[^bkmgtpezy]/i', '', $size);
    $size = preg_replace('/[^0-9\.]/', '', $size);
    if ($unit) {
        return round($size * pow(1024, stripos('bkmgtpezy', $unit[0])));
    }
    return round($size);
}

function getFuncaoJSexecutarOperacao($funcaojs){
    return "realizarOperacao(() => $funcaojs);";
}