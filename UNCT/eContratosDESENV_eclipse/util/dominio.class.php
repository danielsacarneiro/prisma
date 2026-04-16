<?php
include_once (caminho_util . "multiplosConstrutores.php");
class dominio extends multiplosConstrutores {
    public static $DS_OPCAO_SEPARADOR = "----------------";
    public static $CD_OPCAO_SEPARADOR = "-";
	public $colecao;	
	
	// ...............................................................
	// Construtor
	// herda do pai
	
	function __construct0 () {
		$this->colecao = static::getColecao();
	}
	
	function __construct1 ($colecao) {
		$this->colecao = $colecao;
	}	
	
	// ...............................................................
	// Funcoes ( Propriedades e metodos da classe )
	static function getDescricao($chave) {
		return self::getDescricaoMais($chave, false);
	}
	static function getDescricaoMais($chave, $comopcaonenhuminteiro = false) {
		$colecao = static::getColecao ();
		if($comopcaonenhuminteiro){
			$colecao[constantes::$CD_OPCAO_NENHUM_INTEIRO] = constantes::$DS_OPCAO_NENHUM;
		}
		//return self::getDescricaoStatic ( $chave, $this->colecao );
		return self::getDescricaoStatic ( $chave, $colecao );
	}
		
	/**
	 *
	 * @param string $chave        	
	 * @deprecated
	 *
	 */
	static function getDescricaoStaticTeste($chave) {
		return static::getDescricaoStatic ( $chave );
	}
	
	static function getDescricaoStatic($chave, $colecao = null, $isDescricaoMaiuscula=false) {
		$retorno = $chave;
		if ($colecao == null) {
			$colecao = static::getColecao ();			
		}
		if ($colecao != null) {
			$totalResultado = count ( $colecao );
			$chaves = array_keys ( $colecao );
			
			// echo "chave selecionada: ". $chave. "<br>";
			
			for($i = 0; $i < $totalResultado; $i ++) {
				$cd = $chaves [$i];
				// echo "chave: ". $cd . "<br>";
				
				if ($cd == $chave) {
					$retorno = $colecao [$cd];
					break;
				}
			}
		}
		
		if($isDescricaoMaiuscula){
			$retorno = strtoupper($retorno);
		}
		
		return $retorno;
	}
	
	static function getDescricaoChaveArrayOuComSeparador($chave, $colecao = null, $isDescricaoMaiuscula=false, $unicalinha=false, $umporlinha=false, $pColecaoCoresPorItem=null) {
		$tamMaximo = 15;
		if(is_array($chave)){
			$chaveTemp = getArrayComoStringCampoSeparador($chave);
		}else{
			$chaveTemp = $chave;
		}
		
		$chaveTemp = explode(constantes::$CD_CAMPO_SEPARADOR, $chaveTemp);		
		$tam = sizeof($chaveTemp);
		$retorno = "";
		$strSeparador = ".";
		
		//varDumpAdmin($chaveTemp);
		if($tam > 1){
			foreach ($chaveTemp as $item){
				//if($umporlinha || (!$unicalinha && strlen($retorno . $strSeparador .$item) >= $tamMaximo)){
				if($umporlinha || (!$unicalinha && strlen($retorno) >= $tamMaximo)){
					$strSeparador = "<br>";
					//echoo(strlen($retorno));
				}	
				
				//varDumpAdmin($item);
				if($item != constantes::$CD_OPCAO_NENHUM){
					$descricao = static::getDescricaoStatic($item, $colecao, $isDescricaoMaiuscula);
				}else{
					$descricao = constantes::$DS_OPCAO_NENHUM;
				}
				
				if(!isColecaoVazia($pColecaoCoresPorItem)){				   
					$classcores = $pColecaoCoresPorItem[$item];
					$isimagem = existeStr1NaStr2PHP(".png", $classcores);
					$descricao = "<span class='$classcores'>$descricao</span>";
					if($isimagem){
					    $strSeparador = "";
					    $descricao = $classcores;
					}					
				}
				
				$retorno .= $descricao . $strSeparador;			
				
			}
				
			$retorno = removerUltimaString($strSeparador, $retorno);
				
		}else{
			$item = $chaveTemp[0];
			if($item != constantes::$CD_OPCAO_NENHUM){
				$descricao = static::getDescricaoStatic($item, $colecao, $isDescricaoMaiuscula);
			}else{
				$descricao = constantes::$DS_OPCAO_NENHUM;
			}
			
			if(!isColecaoVazia($pColecaoCoresPorItem)){
				$classcores = $pColecaoCoresPorItem[$item];
				$descricao = "<span class='$classcores'>$descricao</span>";
				$isimagem = existeStr1NaStr2PHP(".png", $classcores);
				if($isimagem){
				    $strSeparador = "";
				    $descricao = $classcores;
				}				
			}
				
			$retorno = $descricao;
		}
	
		return $retorno;
	}
	
	/**
	 * 
	 * @param string $colecaochave
	 * @param string $isDescricaoMaiuscula
	 * @return string
	 */
	static function getDescricaoColecaoChave($colecaochave, $isDescricaoMaiuscula=false, $pColecaoDominioOpcional=null, $unicalinha=false, $umporlinha=false, $pColecaoCoresPorItem=null) {
		return static::getDescricaoChaveArrayOuComSeparador($colecaochave, $pColecaoDominioOpcional, $isDescricaoMaiuscula, $unicalinha, $umporlinha, $pColecaoCoresPorItem);
	}
	
	//$colecao tem que ser ou string separada por CAMPO_SEPARADOR
	//ou colecao do tipo dominio
	static function existeItemArrayOuStrCampoSeparador($chave, $colecao, $isArrayUnidimensional = false) {
		$retorno = false;
		if($colecao==null){
			return false;
		}
		//var_dump($colecao);
		if(!is_array($colecao)){
			//echooAdmin("aqui1");
			$colecao = voentidade::getStringCampoSeparadorComoArray($colecao);
			$retorno = in_array($chave, $colecao);
		}else{
			//echooAdmin("aqui2");
			if($isArrayUnidimensional){
				$retorno = in_array($chave, $colecao);
			}else{
				$retorno = array_key_exists($chave, $colecao);
			}
		}		
		
		return $retorno;
	}

	static function existeApenasUMItemArrayOuStrCampoSeparador($chave, $colecao, $isArrayUnidimensional = false) {
	    $retorno = false;
	    if($colecao==null){
	        return false;
	    }
	    //var_dump($colecao);
	    if(!is_array($colecao)){
	        $colecao = voentidade::getStringCampoSeparadorComoArray($colecao);
	    }
	    
	    //echooAdmin("aqui2");
	    if($isArrayUnidimensional){
	        $retorno = in_array($chave, $colecao);
	     }else{
	       $retorno = array_key_exists($chave, $colecao);
	    }	    
	    
	    $retorno = $retorno && sizeof($colecao) == 1;
	    return $retorno;
	}
	
	/**
	 * verifica se existe qualquer item em $chaveColecao UNIDIMENSIONAL dentro de $arrayOuStringSeparador (que pode ser array ou string com camposeparador)
	 * @param string $chaveColecao
	 * @param string $arrayOuStringSeparador
	 * @param string $isChaveStringNumeroComZeroAEsquerda
	 * @return boolean
	 */
	static function existePeloMenosUmaChaveColecaoNoArrayOuStrSeparador($chaveColecao, $arrayOuStringSeparador, $isChaveStringNumeroComZeroAEsquerda=false) {
		return static::getNumChavesColecaoNoArrayOuStrSeparador($chaveColecao, $arrayOuStringSeparador, $isChaveStringNumeroComZeroAEsquerda) > 0;
	}
	
	/**
	 * indica quantas chaves dentro do array ou string separador existem para uma determinada colecao UNIDIMENSIONAL
	 * @param string $chaveColecao
	 * @param string $arrayOuStringSeparador
	 * @param string $isChaveStringNumeroComZeroAEsquerda
	 * @return boolean
	 */
	static function getNumChavesColecaoNoArrayOuStrSeparador($chaveColecao, $arrayOuStringSeparador, $isChaveStringNumeroComZeroAEsquerda=false) {
		$retorno = false;
		$chaveColecaoTemp = $chaveColecao;
		/*if(!is_array($chaveColecao)){
			$chaveColecaoTemp = array($chaveColecao);
		}*/
		
		if(!is_array($arrayOuStringSeparador)){
			$arrayOuStringSeparador = voentidade::getStringCampoSeparadorComoArray($arrayOuStringSeparador);
		}
		
		$count = 0;
		foreach ($chaveColecaoTemp as $chave){
			if($isChaveStringNumeroComZeroAEsquerda){
				$tam = strlen($arrayOuStringSeparador[0]);
				$chave = complementarCharAEsquerda($chave, "0", $tam);
			}
			$retorno = in_array($chave, $arrayOuStringSeparador);
			//echoo("$chave|$arrayOuStringSeparador[0]");
			if($retorno){
				$count++;
			}
		}
					
		return $count;
	}
	
	static function existeItem($chave, $colecao=null) {
		if($colecao==null){
			$colecao = static::getColecao();
		}		
		return array_key_exists($chave, $colecao);		
	}
	static function removeElementoStatic($chave, $colecao) {
		$retorno = array ();
		if ($colecao != null) {
			$totalResultado = count ( $colecao );
			$chaves = array_keys ( $colecao );
			
			// echo "chave selecionada: ". $chave. "<br>";
			
			for($i = 0; $i < $totalResultado; $i ++) {
				$cd = $chaves [$i];
				if ($cd != $chave) {
					// echo "chave$i: ". $cd . "<br>";
					$array2 = array (
							$cd => $colecao [$cd] 
					);
					$retorno = putElementoArray2NoArray1ComChaves ( $retorno, $array2 );
				}
			}
		}
		
		return $retorno;
	}
	static function getColecaoComElementosARemover($chaveARemover, $colecao = null) {
		// usado para o caso de um dominio que tenha a colecao chamar sem o 2 argumento
		if ($colecao == null) {
			$colecao = static::getColecao ();
		}
		
		// var_dump($colecao);
		$retorno = $colecao;
		if ($chaveARemover != null) {
			
			if (! is_array ( $chaveARemover )) {
				
				$retorno = self::removeElementoStatic ( $chaveARemover, $colecao );
			} else {
				
				foreach ( $chaveARemover as $chave ) {
					
					$retorno = self::removeElementoStatic ( $chave, $retorno );
				}
			}
			// echo "remove";
		}
		return $retorno;
	}
	
	static function getColecaoApenasComElementos($chaves, $colecao = null) {
		// usado para o caso de um dominio que tenha a colecao chamar sem o 2 argumento
		if ($colecao == null) {
			$colecao = static::getColecao ();
		}
	
		// var_dump($colecao);
		$retorno = $colecao;
		if ($chaves != null) {
				
			foreach ( array_keys ( $colecao ) as $chave ) {
	
				if (! in_array ( $chave, $chaves )) {
					$retorno = self::removeElementoStatic ( $chave, $retorno );
				}
			}
				
			// echo "remove";
		}
		return $retorno;
	}
	
	function getArrayHTMLChaves($nmVariavelHtml) {
		$retorno = getStrComPuloLinha ( "$nmVariavelHtml = new Array();" );
		$colecao = $this->colecao;
		if ($colecao != null) {
			$totalResultado = count ( $colecao );
			$chaves = array_keys ( $colecao );
			
			for($i = 0; $i < $totalResultado; $i ++) {
				$cd = $chaves [$i];
				$retorno .= getStrComPuloLinha ( $nmVariavelHtml . "[" . $i . "] = '$cd';" );
			}
		}
		
		return $retorno;
	}
	
	static function getHtmlDetalhamento($id, $nm, $opcaoSelecionada, $isTrazerValuenoOption=false, $colecaoAlternativa=null, $textoSeNulo=null) {
		$html = "";
		$value = self::getDescricaoStatic($opcaoSelecionada, $colecaoAlternativa);
		if($isTrazerValuenoOption){
			$value = select::getDescricaoComValueNoOption($opcaoSelecionada, $value);
		}
		if($value == null || $value == ""){
			$value = " ";	
			
			if($textoSeNulo != null){
				$value = $textoSeNulo;
			}
		}
		
		$html = getInputText($id, $nm, $value, constantes::$CD_CLASS_CAMPO_READONLY)."\n";
		return $html;
	}
	
	static function getHtmlDetalhamentoRadio($id, $nm, $opcaoSelecionada, $colecaoAlternativa=null) {
		$html = "";

		if($colecaoAlternativa == null){
			$colecaoAlternativa = static::getColecao();
		}	
		
		//echo $opcaoSelecionada;
		
		if($opcaoSelecionada != null){
			$ds = self::getDescricaoStatic($opcaoSelecionada, $colecaoAlternativa);
		}else{
			$ds = constantes::$DS_OPCAO_NAO_INFORMADO;
		}
		return radiobutton::getHTMLRadioButtonStatic($id, $nm, $opcaoSelecionada, getTextoHTMLNegrito($ds), true);
	}
	
	/**
	 * o parametro $usarIdCodificado transforma o id, que geralmente eh usado somente como codigo (que pode se repetir), em um id unico
	 * conjugado com o $nm: esse uso impede que varios componentes htmls, de tipos diferentes, mas de mesmo codigo (e, portanto, mesmo id), 
	 * entrem em conflito
	 * 
	 * parametro $usarIdCodificado cria um codigo para chaves de dominios diferentes, mas que podem ter valores iguais
	 * por ex.: dominio01 = (01 => 'daniel') e dominio02 = (01=>'alice') . Usados no HTML contendo o id como chave, serao sobrescritos, 
	 * causando problemas no request e nas validacoes html
	 * @param string $nm
	 * @param string $opcaoSelecionada
	 * @param number $qtdItensPorColuna
	 * @param string $usarIdCodificado
	 * @return string
	 */
	static function getHtmlChecksBoxDetalhamento($nm, $opcaoSelecionada, $qtdItensPorColuna=4, $usarIdCodificado=false, $colecaoAlternativa=null, $comOpcaoNenhum=false, $legenda=null) {
		if(!is_array($opcaoSelecionada)){
			$opcaoSelecionada = getStringCampoSeparadorComoArray($opcaoSelecionada);
		}
		
		if(isAtributoValido($colecaoAlternativa) && !is_array($colecaoAlternativa)){
			//para o caso de ser um parametro especifico para buscar a colecao correta dentro do metodo getHtmlChecksBoxArray
			$colecao = $colecaoAlternativa;
		}else{
			$colecao = static::getColecaoApenasComElementos($opcaoSelecionada, $colecaoAlternativa);
		} 
		
		//return static::getHtmlChecksBox($nm, $opcaoSelecionada, $colecao, $qtdItensPorColuna, false, null, false, " disabled ");
		
		$pArray = array(
				$nm,
				$opcaoSelecionada,
				$colecao,
				$qtdItensPorColuna,
				false,
				null,
				false,
				"",
				null,
				null,
				null,
				$usarIdCodificado,
				$comOpcaoNenhum,
				false,
				true,
				);
		$pArray[19]=$legenda;		
		return static::getHtmlChecksBoxArray($pArray);
	}

	static function getHtmlChecksBox($nm, $opcaoSelecionada, $colecao=null, $qtdItensPorColuna=4, 
			$comOpcaoMarcarTodos=false, $javascriptadicional=null, $comBorracha = false, $htmlAdicional = null) {
				$pArray = array(
				$nm,
				$opcaoSelecionada,
				$colecao,
				$qtdItensPorColuna,
				$comOpcaoMarcarTodos,
				$javascriptadicional,
				$comBorracha,
				$htmlAdicional,				
		);
		
		return static::getHtmlChecksBoxArray($pArray);
	}
	
	/**
	 * $pLegendaAjuda eh array com chave igual a chave do check
	 * @param array $pArray
	 * @return string
	 */
	static function getHtmlChecksBoxArray($pArray) {
		$nm = $pArray[0];
		$opcaoSelecionada = $pArray[1]; 
		$colecao = $pArray[2];
		$qtdItensPorColuna = $pArray[3];
		if(!isAtributoValido($qtdItensPorColuna)){
		    $qtdItensPorColuna = 1;
		}
		$comOpcaoMarcarTodos = $pArray[4];
		$javascriptadicional = $pArray[5];
		$comBorracha = $pArray[6];
		$htmlAdicional = $pArray[7];
		
		$comComboOR_And = $pArray[8]==null?false:$pArray[8];
		$nmComboOr_And = $pArray[9];
		$cdOpcaoSelecionadaComboOr_And = $pArray[10];
				
		$usarIdCodificado = $pArray[11];
		$comOpcaoNenhum = $pArray[12];
		$comOpcaoSimNao = $pArray[13];
		$isDetalhamento = $pArray[14];
		$nmCampoHiddenAlteracaoAComparar = $pArray[15];
		$comOpcaoExceto = $pArray[16];
		$pColecaoConteudoHTMLPorItem = $pArray[17];
		$pColecaoCoresPorItem = $pArray[18];
		$pLegenda = $pArray[19];
		$pLegendaAjuda = $pArray[20];
		$marcarNenhumAoSelecionarTodos = getAtributoComoBooleano($pArray[21]);
		$pColecaoItemDisabled = $pArray[22];
		
		$existeCampoHiddenAlteracaoAComparar = $nmCampoHiddenAlteracaoAComparar != null;
				
		if($isDetalhamento == null){
			$isDetalhamento = false;
		}
		
		if($usarIdCodificado == null){
			$usarIdCodificado = false;
		}
		//a ordem eh importante porque o 'simnao' influencia no 'nenhum'
		if($comOpcaoSimNao == null){
			$comOpcaoSimNao = false;
		}			
		if($comOpcaoNenhum == null){
			$comOpcaoNenhum = false;
		}
		$comOpcaoNenhum = $comOpcaoNenhum && !$comOpcaoSimNao;
		$comOpcaoMarcarTodos = $comOpcaoMarcarTodos && !$comOpcaoSimNao;
		
		/*if($colecao==null){
			$colecao = static::getColecao ();
		}*/
				
		if($colecao==null){
			$colecao = static::getColecao ();
		}else if(!is_array($colecao) && isAtributoValido($colecao)){
			//se nao eh array, presume-se que eh o argumento solicitado pelo metodo getcolecao
			$colecao = static::getColecao ($colecao);
		}
				
		//var_dump($colecao);
		
		if($comOpcaoNenhum || existeItemNoArrayOuString(constantes::$CD_OPCAO_NENHUM, $opcaoSelecionada)){
			$array2 = array (
					constantes::$CD_OPCAO_NENHUM => constantes::$DS_OPCAO_NENHUM,
			);
			$colecao = putElementoArray2NoArray1ComChaves ( $colecao, $array2);				
		}
		
		if($comOpcaoExceto){
			//echo "TESTE $nm";
			$array3 = array (constantes::$CD_OPCAO_EXCETO => getTextoHTMLSublinhado(constantes::$DS_OPCAO_EXCETO));
			$colecao = putElementoArray2NoArray1ComChaves ( $colecao, $array3);
		}
		
		if($javascriptadicional != null){
			$javascript = " onClick=\"$javascriptadicional\" ";
		}
		
		//varDumpAdmin($colecao);
		$colecaoChave = array_keys($colecao);		
		
		$conector = "<br>";	
		
		$html = "";
		$html.="<TABLE cellpadding='0' cellspacing='0'>";
		$html.="\n<TBODY>";
		$html.="\n<TR>";
		if(isAtributoValido($pLegenda)){
			$html.="\n<TD>";
			$html .= getTextoHTMLNegrito($pLegenda) . ": ";
			$html.="\n</TD>";
		}
		
		if($comOpcaoMarcarTodos){
		    $paramstringbool = getAtributoBooleanoComoString($marcarNenhumAoSelecionarTodos,true);
			$html.="\n<TD>";
			$html .= getTextoLink("Todos", "javascript:if(!document.getElementsByName('$nm')[0].disabled){marcarTodosCheckBoxes('$nm', $paramstringbool);$javascriptadicional;}");
			$html.="\n</TD>";
		}
		
		$i=1;
		//$strABRETD = "<TD valign='top' nowrap>";
		$strABRETD = "<TD nowrap>";
		$html.="\n$strABRETD";
		$novaTD = false;
		
		//se $comOpcaoSimNao, a opcaoselecionada deve permanecer como array pra possibilitar achar o campo checked
		if(!$comOpcaoSimNao && is_array($opcaoSelecionada)){
			$opcaoSelecionada = getArrayComoStringCampoSeparador($opcaoSelecionada);
		}
		
		$isNenhumItemSelecionado = true;
		//var_dump($colecaoChave);
		
		//cria a funcao js para clicar o cb
		if(!isColecaoVazia($pColecaoCoresPorItem)){
		    $colecaoimagens = static::getColecaoImagens();
		    //$jsclick = "onClick=\"javascript:getElementById('$id').checked=!getElementById('$id').checked;\"";
		    $nmFuncaoClickCB = "myFunctionClickLabelCb";
		    $funcaoJsClickCB = getTagHtmlJavaScript("function $nmFuncaoClickCB(pCheckBoxId){\nconst cb=getElementByIdValido(pCheckBoxId);\nif(cb!=null){cb.click();}else{alert('Ck '+pCheckBoxId+' não encontrado!');}}\n");
		    $html .= $funcaoJsClickCB;
		}
		
		foreach ($colecaoChave as $chave){							
			if($novaTD){
				$conectorAntes = "</TD>\n$strABRETD\n";
			}else{
				$conectorAntes = "";
			}
			$novaTD = $i%$qtdItensPorColuna==0;
			
			$id = $usarIdCodificado?$nm . constantes::$CD_CAMPO_SEPARADOR. $chave :$chave;
			$descricao = static::getDescricaoStatic($chave,$colecao);
			if(!isColecaoVazia($pColecaoCoresPorItem)){
				$classcores = $pColecaoCoresPorItem[$chave];
				$imagemitem = "";
				if($colecaoimagens != null){
				    $imagemitem = $colecaoimagens[$chave];
				}
				//$jsclick = "onClick=\"javascript:getElementById('$id').checked=!getElementById('$id').checked;\""; 
				
				$jsclick = "onClick=\"$nmFuncaoClickCB('$id')\"";
				$descricao = "<span class='$classcores' $jsclick>$descricao$imagemitem</span>"; 
			}
			if(!$comOpcaoSimNao){
				//sem o simnao, a validacao segue o rito normal
				$checked = stripos($opcaoSelecionada, "$chave", 0) !== false;
			}else if($opcaoSelecionada != null){
				// o checked aqui nao vai fazer efeito algum
				//ja que outros checks sao criados, com validacoes diferentes para o simnao
				//que sao feitas internamente no metodo abaixo getCheckBoxArray
				$chave = static::getChaveCheckSimNao($chave, $opcaoSelecionada);
				//echoo("chave $chave");
			}
			
			//para o caso de exibir pelo menos um item selecionado
			if($checked){
				$isNenhumItemSelecionado = false;
			}
			
			//var_dump($chave);
			//echoo("chave:$chave & selecao: $opcaoSelecionada");
					
			$disabled = "";
			if ($pColecaoItemDisabled == null && method_exists ( static::class, "getColecaoItemHTMLDisabled" )) {
			    $pColecaoItemDisabled = static::getColecaoItemHTMLDisabled();
			}			
			if(!isColecaoVazia($pColecaoItemDisabled) && in_array($chave, $pColecaoItemDisabled)){
			    $disabled = " disabled";
			}			
			
			if($pColecaoConteudoHTMLPorItem == null){
			    //tenta achar da propria classe dominio
			    if (method_exists ( static::class, "getColecaoTextoHTMLAnteriorPorItem" )) {
			        $pColecaoConteudoHTMLPorItem = static::getColecaoTextoHTMLAnteriorPorItem();
			    }
			}			
			
			if($pColecaoConteudoHTMLPorItem != null){
				$textoHTMLAnteriorPorItem = $pColecaoConteudoHTMLPorItem[$chave];  
			}
			$arrayCheck = array($id, $nm, $chave, $checked, "$javascript $htmlAdicional" . $disabled, $descricao ,$comOpcaoSimNao, $isDetalhamento, $textoHTMLAnteriorPorItem);
			$arrayCheck[9] = $pLegendaAjuda;
			//varDumpAdmin($pLegendaAjuda);
			if(!$isDetalhamento || ($isDetalhamento && $checked)){
				$html .= "\n".$conectorAntes 
					. "|". getCheckBoxArray($arrayCheck)
					. "<br>";
			}
			
			$i++;
		}		

		//para o caso de ser detalhamento e nao haver nenhum selecionado
		if($isDetalhamento && $isNenhumItemSelecionado){
			$html .= constantes::$DS_OPCAO_NAO_SEAPLICA;
			;
		}else{
			//artificio usado para tirar o ultimo <br>
			$html = removerUltimaString("<br>",$html);				
		}
		
		if($comBorracha){
			$nmCamposDoc = array(
					$nm,
			);				
			$borracha = getBorracha($nmCamposDoc, "");
		}
		
		if($comComboOR_And){
			require_once (caminho_util . "/selectOR_AND.php");
			$comboOuE = new selectOR_AND();			
			$comboOR_AND = $comboOuE->getHtmlSelect($nmComboOr_And,$nmComboOr_And, $cdOpcaoSelecionadaComboOr_And, false, "camponaoobrigatorio", false);
		}
		
		$html.="$borracha $comboOR_AND";
		//cria o label para animacao quando acionado o foco
		
		$html .= getHTMLCampoLabel(static::getIdLabelCheck($nm), "   ");		
		
		$html.="\n</TD>";
		$html.="\n</TR>";
		$html.="\n</TBODY>";
		$html.="\n</TABLE>";
		
		if($existeCampoHiddenAlteracaoAComparar){
			$html.= getInputHidden($nmCampoHiddenAlteracaoAComparar, $nmCampoHiddenAlteracaoAComparar, $opcaoSelecionada);
		}
		
		return $html;
	}
	
	static function getIdLabelCheck($idCampoCheck){
	    $idCampoCheck = str_replace("[]", "", $idCampoCheck);
	    return $idCampoCheck . "_label";
	}
	/**
	 * Retorna chave formatada a ser utilizada no checkboxsimnao
	 * @param string $chave
	 * @param string $colecaoSelecionada
	 * @return string
	 */
	static function getChaveCheckSimNaoHtml($cd, $simnao="N"){
		return $cd . constantes::$CD_CAMPO_SEPARADOR . $simnao;
	}
	
	static function getChaveComIdentificador($chave, $id){
	    return $id . constantes::$CD_CAMPO_SEPARADOR . $chave;
	}
	
	
	/**
	 * permite ao html reconhecer a existencia dos checks simnao e seleciona-los corretamente
	 * @param string $colecaoDominio
	 * @return string
	 */
	static function getChaveCheckSimNao($chave, $colecaoSelecionada){
		$retorno = $chave;
		if(!isColecaoVazia($colecaoSelecionada)){			
			foreach ($colecaoSelecionada as $item){
				$arrayAtrib = explode ( CAMPO_SEPARADOR, $item );
				$chaveAtual = $arrayAtrib[0];
				if($chaveAtual == $chave){
					$retorno = $item;
					break;
				}				
			}			
		}		
		return $retorno;
	}
	
	static function getValorChaveCheckSimNao($chave){
		$array = explode(CAMPO_SEPARADOR, $chave);
		return $array[1];
	}
	
	/**
	 * retorna o selecionado (S ou N) de um checkSimOUNao de um array do formulario
	 * @param string $chave
	 * @param string $colecaoarray
	 * @param string $trazerNOT
	 * @return string|mixed
	 */
	static function getValorChaveCheckSimNaoDeColecao($chave, $colecaoarray, $trazerNOT = false){
		$retorno = null;
		$chavetemp = dominio::getChaveCheckSimNao($chave, $colecaoarray);
		$indicador = dominio::getValorChaveCheckSimNao($chavetemp);
	
		$retorno = $indicador;
		if($trazerNOT){
			if($indicador == "N"){
				$retorno = "NOT";
			}else{
				$retorno = "";
			}
		}
	
		return $retorno;
	}
	
	
	static function getColecaoComDescricao($colecaoChaveSemDescricao) {
		
		$array1 = array();
		foreach ($colecaoChaveSemDescricao as $chave){
			$array2 = array($chave => self::getDescricaoStatic($chave));
			$array1 = putElementoArray2NoArray1ComChaves($array1, $array2);	
		}
	
		return $array1;
	}
	
	static function getColecaoConsulta() {	
		return static::getColecao();
	}	
	
	static function getColecaoSimplesChaves(){
		return array_keys(static::getColecao());
	}
	
	static function getColecaoSimplesApenasDescricao($colecao=null) {
		if($colecao == null){
			$colecao = static::getColecaoConsulta();
		}
		
		$chaves = array_keys($colecao);
		foreach ($chaves as $chave){
			$retorno[] = self::getDescricao($chave);
		}
	
		return $retorno;
	}
	
	/**
	 * busca encontrar uma chave em $string (com separador ou nao), determinada pela ordem em que aparece em $colecao 
	 * @param string $string
	 * @param string $colecao
	 * @return mixed
	 */
	static function getChaveDeUmaStringPorExtenso($string, $colecao=null) {
		if($colecao == null){
			$colecao = static::getColecaoConsulta();
		}
		
		$tamanho = count ( $colecao );
		// echo $tamanho . "<br>";
		// var_dump($colecao) . "<br>";
		$chaves = array_keys ( $colecao );
		// echo "<br>especie:$string";		
		for($i = 0; $i < $tamanho; $i ++) {
			$chave = $chaves [$i];
			$especie = $colecao [$chave];	
			//$mystring = utf8_encode ( $especie );
			$mystring = $especie;
			
			$mystringalternativo = str_replace("-", "", $mystring);
			$mystringalternativo = str_replace(".", "", $mystringalternativo);
			$mystringalternativo = str_replace(" ", "", $mystringalternativo);
				
			// $mystring = $especie;
			// echo "<br>$mystring X $string";	
			// verifica se eh o tipo da especie em questao
			//tenta tambem buscar descricao da comissao sem espacos, pontos ou tracos
			if (existeStr1NaStr2ComSeparador ( $string, $mystring, false ) || existeStr1NaStr2ComSeparador ( $string, $mystringalternativo, false )) {
				$retorno = $chave;
				break;
			}
		}
	
		if ($retorno != null) {
			if(dbcontrato::$FLAG_PRINTAR_LOG_IMPORTACAO){
				echo "<br>EXISTE $string<br>";
			}
		} else {
			if(dbcontrato::$FLAG_PRINTAR_LOG_IMPORTACAO){
				echo "<br>NAO EXISTE $string <br>";
			}
		}
		return $retorno;
	}
	
	static function getChaveDeUmaStringPorColecaoSimples($string, $colecao) {
		$tamanho = count ( $colecao );
	
		for($i = 0; $i < $tamanho; $i ++) {
			$especie = $colecao [$i];
			//$mystring = utf8_encode ( $especie );
			$mystring = $especie ;
			// $mystring = $especie;
			// echo "<br>$mystring X $string";
	
			// verifica se eh o tipo da especie em questao
			if (existeStr1NaStr2($mystring, $string)) {
				$retorno = $especie;
				break;
			}
		}
	
		if ($retorno != null) {
			if(dbcontrato::$FLAG_PRINTAR_LOG_IMPORTACAO){
				echo "<br>EXISTE $string SIMPLES <br>";
			}
		} else {
			if(dbcontrato::$FLAG_PRINTAR_LOG_IMPORTACAO){
				echo "<br>NAO EXISTE $string SIMPLES <br>";
			}
		}
		return $retorno;
	}
	
	
	static function getColecaoCdsSeparadorHTML($nmCampoHTMLOpcional = null, $colecao = null) {
		return static::getColecaoCdsSeparador(",", "\"", $colecao, $nmCampoHTMLOpcional);
	}
	/**
	 * retorna uma string no formato de colecao separada por separador e por aspas
	 * @param string $separador
	 * @param string $aspas
	 * @param string $colecao
	 * @return string|mixed
	 */
	static function getColecaoCdsSeparador($separador = ",", $aspas = "\"", $colecao = null, $nmCampoHTMLOpcional = null, $isArrayUnidimensional=false) {
		if($colecao == null){
			$colecao = static::getColecao();
		}
		
		$tamanho = count ( $colecao );
		foreach($colecao as $chave => $descricao) {
			if($isArrayUnidimensional){
				$chave = $descricao;
			}
			
			if(isAtributoValido($nmCampoHTMLOpcional)){
				//$chave = $nmCampoHTMLOpcional . constantes::$CD_CAMPO_SEPARADOR . $chave;
			    $chave = static::getChaveComIdentificador($chave, $nmCampoHTMLOpcional);
			}
			
			$retorno .= $aspas. $chave . $aspas . $separador;
		}
	
		if ($retorno != null) {
			$retorno = removerUltimaString($separador, $retorno);
		} 
		return $retorno;
	}
	
	static function getColecaoCdsComoArray($colecao = null, $identificadorOpcional = null, $isArrayUnidimensional=false) {
	    if($colecao == null){
	        $colecao = static::getColecao();
	    }	    
	    foreach($colecao as $chave => $descricao) {
	        if($isArrayUnidimensional){
	            $chave = $descricao;
	        }
	        
	        if(isAtributoValido($identificadorOpcional)){
	            //$chave = $nmCampoHTMLOpcional . constantes::$CD_CAMPO_SEPARADOR . $chave;
	            $chave = static::getChaveComIdentificador($chave, $identificadorOpcional);
	        }
	        
	        $retorno[] = $chave;
	    }
	    return $retorno;
	}
	
	
	function getColecaocomDescricaoSequenciada($colecao = null){
		if($colecao == null){
			$colecao = static::getColecao();			
		}
		
		$i = 1;
		foreach($colecao as $chave => $descricao) {
			$retorno[$chave] = "($i)$descricao";
			$i++;
		}		
		
		return $retorno;		
	}
	
	/**
	 * retorna as chaves de uma colecao como uma string com campo separador
	 * @param string $colecao
	 * @param string $limitador
	 * @return string|mixed
	 */
	static function getColecaoChavesComoStringSeparador($colecao=null, $limitador="'"){
		if($colecao == null){
			$colecao = static::getColecao();
		}
		
		return static::getColecaoCdsSeparador(constantes::$CD_CAMPO_SEPARADOR, $limitador, $colecao);		
	}	
	
	/*
	 * function ordenaSetor( $a, $b ) {
	 * if ( $a['pontos'] == $b['pontos'] ) {
	 * return 0;
	 * }
	 * return ( $a['pontos'] < $b['pontos'] ) ? -1 : 1;
	 * }
	 * $ranking = array(
	 * 0 => array( 'nome' => 'Davi', 'pontos' => 2 ),
	 * 1 => array( 'nome' => 'Letícia', 'pontos' => 4 ),
	 * 2 => array( 'nome' => 'Francisco', 'pontos' => 1 ),
	 * 3 => array( 'nome' => 'Cecília', 'pontos' => 3 ),
	 * )
	 * usort( $ranking, 'ordenaPontos' );
	 */
	
	static function existeItemColecaoUnidimensional($item, $colecaoUnidimensional){
		return in_array($item, $colecaoUnidimensional);
	}
	
	/**
	 * para a necessidade de alterar o metodo de chaves da classe dominio
	 * @param string $chave
	 */
	static function getStringCampoSeparadorComoArray($chave, $campoSeparador = CAMPO_SEPARADOR) {
		$array = explode ( $campoSeparador, $chave );
		return $array;		
	}
	
	static function getColecaoConsultaMais($array=null) {
		$comNenhum = getAtributoComoBooleano($array[0]);
		$comTem = getAtributoComoBooleano($array[1]);
		$colecao=$array[2];
		
		if($colecao == null){
			$colecao = static::getColecaoConsulta();
		}		 
		
		if($comNenhum){
			$aux[constantes::$CD_OPCAO_NENHUM] = constantes::$DS_OPCAO_NENHUM;			
		}
		if($comTem){
			$aux[constantes::$CD_OPCAO_TEM] = constantes::$DS_OPCAO_TEM;
		}
		
		if(!isColecaoVazia($aux)){			
			$colecao = putElementoArray2NoArray1ComChaves ( $aux, $colecao);
		}				
		return $colecao;
	}
	
	static function getComboSelect($colecaoopcional=null){
	    if($colecaoopcional == null){
	        $colecaoopcional = static::getColecao();
	    }	    
	    $combo = new select($colecaoopcional);
	    return $combo;
	}
	
	static function getDsOpcaoSeparador($descricao, $tammaximo=15){
	    $tamdescricao = strlen($descricao);
	    if($tamdescricao >= $tammaximo){
	        $retorno = $descricao;
	    }else{
	        $diferenca = $tammaximo - $tamdescricao;
	        $str = complementarCharAEsquerda("-", "-", intval($diferenca/2));
	        $retorno = $str . $descricao . $str;
	    }
	    return $retorno;
	}
	
	static function incluirItemArrayOuString($item, $arrayOuString, $retornarcomostring=false, $separador="*"){
	    $retorno = $arrayOuString;
	    if(is_array($arrayOuString)){	        
	        $retorno[] = $item;	        
	        if($retornarcomostring){
	            $retorno = implode($separador, $retorno);
	        }
	    }else{
	        if(!isAtributoValido($arrayOuString)){
	            $separador = "";
	        }
	        $retorno = $arrayOuString . $separador . $item;
	    }	
	    
	    return $retorno;
	}
	
	static function getColecaoImagens(){
	    return null;	    
	}
}
?>