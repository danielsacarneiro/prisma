<?php
include_once (caminho_util . "dominio.class.php");
include_once (caminho_util . "constantes.class.php");

class dominioTipoDemandaContrato extends dominio {
	/*static $CD_TIPO_PRORROGACAO = "PR";
	static $CD_TIPO_REAJUSTE = "RE";
	static $CD_TIPO_MODIFICACAO = "MO";
	static $CD_TIPO_OUTROS = "99";*/
	//O NUMERO 1 ERA O ANTIGO TIPO = CONTRATO
	static $class_cor_reajuste_apost = "dadosdestacadoreajuste_apost";
	static $class_cor_reajuste = "dadosdestacadoreajuste";	
	static $class_cor_mater = "dadosdestacadomater";	
	static $class_cor_acrescimo = "dadosdestacadoacrescimo";
	
	static $class_destaque_borda_redonda = "destaque-borda-arredondada";	
		
	static $CD_TIPO_DEMANDA_CONTRATO = "01";
	static $CD_TIPO_ACRESCIMO = "03";
	static $CD_TIPO_SUPRESSAO = "04";
	static $CD_TIPO_REAJUSTE = "05";
	static $CD_TIPO_MATER = "06";
	static $CD_TIPO_ALTERACAO_VIGENCIA = "07";
	static $CD_TIPO_PRORROGACAO = "08";
	static $CD_TIPO_APOSTILAMENTO = "10";
	static $CD_TIPO_REEQUILIBRIO = "11";
	static $CD_TIPO_REVISAO = "12";
	static $CD_TIPO_MODIFICACAO_LOTE = "13";
	static $CD_TIPO_GESTOR_FISCAL = "14";

	static $CD_TIPO_CONVALIDADO = "97";
	static $CD_NAO_VALIDA_DATA = "98";
	static $CD_TIPO_OUTROS = "99";
	
	static $DS_TIPO_ACRESCIMO = "Acréscimo";
	static $DS_TIPO_SUPRESSAO = "Supressão";
	static $DS_TIPO_REAJUSTE = "Reajuste";
	static $DS_TIPO_MATER = "Mater";
	static $DS_TIPO_PRORROGACAO = "Prorrogação";
	static $DS_TIPO_APOSTILAMENTO = "Apostilamento";
	static $DS_TIPO_REEQUILIBRIO = "Reequilíbrio";
	static $DS_TIPO_REVISAO = "Revisão";
	static $DS_TIPO_ALTERACAO_VIGENCIA = "Mod.Vigência";
	static $DS_TIPO_MODIFICACAO_LOTE = "Mod.Lotes";
	static $DS_TIPO_GESTOR_FISCAL = "Gestor/Fiscal";

	static $DS_TIPO_CONVALIDADO = "Convalidado";
	static $DS_NAO_VALIDA_DATA = "Nao.Valida.Data";
	static $DS_TIPO_OUTROS = "Outros";

	static function getColecaoConsulta() {
		$array1 = static::getColecao();
		$array2 = array (
				constantes::$CD_OPCAO_NENHUM => constantes::$DS_OPCAO_NENHUM,
				//constantes::$CD_OPCAO_EXCETO => constantes::$DS_OPCAO_EXCETO,
		);
		$retorno = putElementoArray2NoArray1ComChaves ( $array1, $array2);
		
		return $retorno;
	}
	
	static function getColecaoAntiga() {
		$array1 = static::getColecao();
		$array2 = array (
				static::$CD_TIPO_APOSTILAMENTO => static::$DS_TIPO_APOSTILAMENTO,
		);
		$retorno = putElementoArray2NoArray1ComChaves ( $array1, $array2);
	
		return $retorno;
	}
	
	static function getColecao() {		
		$retorno = array (
				static::$CD_TIPO_MATER=> self::$DS_TIPO_MATER,
				static::$CD_TIPO_PRORROGACAO => self::$DS_TIPO_PRORROGACAO,
				static::$CD_TIPO_ALTERACAO_VIGENCIA => self::$DS_TIPO_ALTERACAO_VIGENCIA,
				static::$CD_TIPO_REAJUSTE => self::$DS_TIPO_REAJUSTE,
				static::$CD_TIPO_REEQUILIBRIO => self::$DS_TIPO_REEQUILIBRIO,
				static::$CD_TIPO_REVISAO => self::$DS_TIPO_REVISAO,
				static::$CD_TIPO_ACRESCIMO => self::$DS_TIPO_ACRESCIMO,
				static::$CD_TIPO_SUPRESSAO => self::$DS_TIPO_SUPRESSAO,
				static::$CD_TIPO_MODIFICACAO_LOTE => self::$DS_TIPO_MODIFICACAO_LOTE,
				static::$CD_TIPO_GESTOR_FISCAL => self::$DS_TIPO_GESTOR_FISCAL,
				static::$CD_TIPO_OUTROS => self::$DS_TIPO_OUTROS,
		);
		
		//$retorno = dominioCaracteristicasContrato::getColecaoCaracteristicasContrato();
					
		return $retorno;
	}
	
	static function getColecaoAlteraVigencia($semProrrog=false, $semMater=true, $isEscopo=false) {
		if(!$semProrrog){
			$retorno[static::$CD_TIPO_PRORROGACAO] = static::$DS_TIPO_PRORROGACAO;
		}
		
		if(!$isEscopo){
			$retorno[static::$CD_TIPO_ALTERACAO_VIGENCIA] = static::$DS_TIPO_ALTERACAO_VIGENCIA;
		}
		
		if(!$semMater){
			$retorno[static::$CD_TIPO_MATER] = static::$DS_TIPO_MATER;
		}
	
		return $retorno;
	}
	
	/**
	 * sao os itens que sao acrescidos as caracteristicas dos termos de contrato
	 * @return NULL[]
	 */
	static function getColecaoExtraTermos($semProrrog=false,$semMater=true) {		
		$retorno = static::getColecaoAlteraVigencia($semProrrog,$semMater);		

		$retorno[static::$CD_TIPO_MODIFICACAO_LOTE] = static::$DS_TIPO_MODIFICACAO_LOTE;
		$retorno[static::$CD_TIPO_GESTOR_FISCAL] = static::$DS_TIPO_GESTOR_FISCAL;
		
		$retorno[static::$CD_TIPO_CONVALIDADO] = static::$DS_TIPO_CONVALIDADO;
		$retorno[static::$CD_NAO_VALIDA_DATA] = static::$DS_NAO_VALIDA_DATA;		
		
		return $retorno;
	}
	
	static function getColecaoCaracteristicasContrato($semMater=true) {
				 
		$array2 = static::getColecaoAlteraValorContrato();
		$array3 = static::getColecaoExtraTermos(false, $semMater);
		
		//o array_merge da erro nao detectado
		$retorno = array_merge_keys($array2, $array3);
		//var_dump($retorno);
	
		return $retorno;
	}
	
	static function getColecaoDemandaContratoInclusaoPNCP($isEscopo=false) {
	    return array_keys(static::getColecaoDemandaContratoExecucaoObrigatorio(false, $isEscopo, false)); 
	}
	
	static function getColecaoDemandaContratoExecucaoObrigatorioSemProrrog($isEscopo=false) {
		return static::getColecaoDemandaContratoExecucaoObrigatorio(true, $isEscopo);
	}	
	
	static function getColecaoDemandaContratoExecucaoObrigatorio($semProrrog=false, $isEscopo=false, $semMater=true) {
		$array1 = static::getColecaoAlteraValorContrato();
	
		/*$array2 = array (
				static::$CD_TIPO_PRORROGACAO => static::$DS_TIPO_PRORROGACAO,
				static::$CD_TIPO_ALTERACAO_VIGENCIA => static::$DS_TIPO_ALTERACAO_VIGENCIA,
		);*/
		
		$array2 = static::getColecaoAlteraVigencia($semProrrog, $semMater, $isEscopo);  
	
		//o array_merge da erro nao detectado
		$retorno = array_merge_keys($array1, $array2);
		
		$retorno[static::$CD_TIPO_MODIFICACAO_LOTE] = self::$DS_TIPO_MODIFICACAO_LOTE;
		//var_dump($temp);
	
		return $retorno;
	}
		
	static function getColecaoReducaoDespesa() {
		$retorno = array (
				static::$CD_TIPO_SUPRESSAO => static::$DS_TIPO_SUPRESSAO,
				static::$CD_TIPO_REVISAO => static::$DS_TIPO_REVISAO,
		);	
		return $retorno;
	}
	
	static function getColecaoAumentoDespesa() {
		$array1 = static::getColecaoReajustamento();
	
		$array2 = array (
				static::$CD_TIPO_ACRESCIMO => static::$DS_TIPO_ACRESCIMO,
		);
	
		//o array_merge da erro nao detectado
		$retorno = array_merge_keys($array1, $array2);
		//var_dump($temp);
	
		return $retorno;
	}
		
	static function getColecaoPermiteAlterarValorContrato() {
	    return array_keys(static::getColecaoAlteraValorContrato(true));
	}
	
	static function getColecaoAlteraValorContrato($comodVigencia=false) { 
		$array1 = static::getColecaoAlteraVLUnitario();
		$array2 = static::getColecaoAlteraQuantidade();
		
		/*$array1 = static::getColecaoAumentoDespesa();
				
		$array2 = array (
				static::$CD_TIPO_SUPRESSAO => static::$DS_TIPO_SUPRESSAO,
				static::$CD_TIPO_REVISAO => static::$DS_TIPO_REVISAO,
				//static::$CD_TIPO_OUTROS => static::$DS_TIPO_OUTROS, //O OUTROS FUNCIONA COMO QQ MODIFICACAO QUE O CONTRATO SOFRER. eX. modificacao de vigencia
		);*/
		
		//o array_merge da erro nao detectado
		$retorno = array_merge_keys($array1, $array2);
		if($comodVigencia){
		    $retorno [static::$CD_TIPO_ALTERACAO_VIGENCIA] = static::$DS_TIPO_ALTERACAO_VIGENCIA;
		}
		//var_dump($temp);				
		
		return $retorno;		
	}
	
	/**
	 * colecao de tipos de demandas que permitem o mesmo termo ainda que pra varias demandas abertas
	 * @return string[]
	 */
	static function getColecaoPermiteVariasDemandasMesmoTermo() {
		$retorno = static::getColecaoAlteraVLUnitario();
		$retorno[static::$CD_TIPO_OUTROS] = static::$DS_TIPO_OUTROS;
		return $retorno;		
	}
	
	static function getColecaoAlteraVLUnitario() {
		$array1 = static::getColecaoReajustamento();
		$array2 = array (
				static::$CD_TIPO_REVISAO => static::$DS_TIPO_REVISAO,
		);
		$retorno = array_merge_keys($array1, $array2);
		
		return $retorno;
	}	
	
	static function getColecaoAlteraQuantidade() {
		$retorno = array (
				static::$CD_TIPO_ACRESCIMO => static::$DS_TIPO_ACRESCIMO,
				static::$CD_TIPO_SUPRESSAO => static::$DS_TIPO_SUPRESSAO,
		);
	
		return $retorno;
	}
	
	static function getColecaoReajustamento() {
		$retorno = array (
				static::$CD_TIPO_REAJUSTE => static::$DS_TIPO_REAJUSTE,
				static::$CD_TIPO_REEQUILIBRIO => static::$DS_TIPO_REEQUILIBRIO,
		);
	
		return $retorno;
	}
	
	static function getColecaolegado() {
		$array1 = static::getColecao();
		$array2 = array (
				dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER => dominioEspeciesContrato::$DS_ESPECIE_CONTRATO_MATER,
				dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_APOSTILAMENTO => dominioEspeciesContrato::$DS_ESPECIE_CONTRATO_APOSTILAMENTO,
		);
		$retorno = array_merge_keys($array1, $array2);
				
		return $retorno;
	}
	
	/**
	 * metodo que indica as caracteristicas do usuario que possuem permissao para alterar as opcoes indicadas do dominio
	 * geralmente utilizada para a funcao java script isCheckBoxPermiteAlteracao que esta em encaminhar.novo.php
	 * @return string[]|string[]
	 */
	static function getColecaoPermissaoCaracteristicasUsuario() {
	    $colecaoNaoValidaData = array(dominioUsuarioCaracteristicas::$CD_CHEFE, dominioUsuarioCaracteristicas::$CD_ASSESSOR_GEAC, dominioUsuarioCaracteristicas::$CD_AUTORIZACAO_NIVEL1);
		$retorno = array (
				static::$CD_NAO_VALIDA_DATA => getArrayComoStringCampoSeparador($colecaoNaoValidaData),
		);
	
		return $retorno;
	}
		
	static function getColecaoGarantiaObrigatoria($isEscopo=false) {
	    $array1 = static::getColecaoAumentoDespesa();	    	    
	    //o array_merge da erro nao detectado
	    $retorno = array_merge_keys($array1, static::getColecaoAlteraVigencia(false, false, $isEscopo));
	    	    
	    return $retorno;
	}
	
	
	/**
	 * usado para retornar os contratos que venvcem em breve no relatorio diario
	 * @return string[]
	 */
	static function getColecaoConsultaContratosAVencer() {
		$retorno = array (
				static::$CD_TIPO_MATER,
				static::$CD_TIPO_PRORROGACAO,
				static::$CD_TIPO_ACRESCIMO,
				static::$CD_TIPO_SUPRESSAO,
		);
	
		return $retorno;
	}
	
	/**
	 * colecao que permite incluir tipo demanda contrato MATER
	 */
	static function getColecaoDemandaMATERPermitida (){
		$arrayPossivelMater = array_keys(dominioTipoDemandaContrato::getColecaoReajustamento());
		$arrayPossivelMater[] = dominioTipoDemandaContrato::$CD_TIPO_MATER;
		
		return $arrayPossivelMater;		
	}
	
	static function getColecaoCores(){
	    foreach (array_keys(static::getColecaoAlteraVLUnitario()) as $item){
	        //$retorno[$item] = static::$class_cor_reajuste;
	        $retorno[$item] = getCorClassDestaqueBordaRedonda("_azul");
	    }
	    
	    foreach (array_keys(static::getColecaoAlteraVigencia(FALSE,FALSE)) as $item){
	        //$retorno[$item] = static::$class_cor_mater;
	        $retorno[$item] = getCorClassDestaqueBordaRedonda("_vermelho");
	    }
	    
	    foreach (array_keys(static::getColecaoAlteraQuantidade()) as $item){
	        //$retorno[$item] = static::$class_cor_acrescimo;
	        $retorno[$item] = getCorClassDestaqueBordaRedonda("_verde");
	    }
	    
	    return $retorno;
	}
	
	static function getColecaoImagens($tam=17){
		foreach (array_keys(static::getColecaoAlteraVLUnitario()) as $item){
		    $retorno[$item] = getImagem("ico_reajuste.png", $tam, static::getDescricao($item));
		}
				
		foreach (array_keys(static::getColecaoAlteraVigencia(FALSE,FALSE)) as $item){
		    if($item == static::$CD_TIPO_MATER){
		        $retorno[$item] = getImagem("ico_mater.png", $tam, static::getDescricao($item));
		    }else{
		        $retorno[$item] = getImagem("ico_prazo.png", $tam, static::getDescricao($item));
		    }
		}
		
		foreach (array_keys(static::getColecaoAlteraQuantidade()) as $item){
		    $retorno[$item] = getImagem("ico_qtd.png", $tam, static::getDescricao($item));
		}
		
		return $retorno;
	}
}
