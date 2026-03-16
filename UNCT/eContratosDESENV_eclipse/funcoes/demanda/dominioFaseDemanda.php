<?php
include_once (caminho_util . "dominio.class.php");
include_once (caminho_util . "constantes.class.php");

class dominioFaseDemanda extends dominio {
	static $CD_VISTO_JURIDICO = "01";
	static $CD_VISTO_JURIDICO_CONDICIONADO = "10";
	static $CD_REVISAO_UNCT = "02";
	static $CD_ASSINADO_FISICO = "03";
	static $CD_GARANTIA_PRESTADA = "04";
	static $CD_VISTO_SAD = "05";
	static $CD_VISTO_PGE = "06";
	static $CD_ASSINADO_DIGITAL = "07";
	static $CD_ASSINADO_SEI = "08";
	static $CD_REGISTRADO = "09";
	static $CD_TRIAGEM = "11";
	static $CD_GARANTIA_NAO_PRESTADA = "12";
		
	static $DS_VISTO_JURIDICO = "Visado";
	static $DS_VISTO_JURIDICO_CONDICIONADO = "Visado.Condicionado";
	static $DS_REVISAO_UNCT = "Revisado";
	static $DS_ASSINADO_FISICO = "Físico";
	static $DS_GARANTIA_PRESTADA = "Sim";
	static $DS_GARANTIA_NAO_PRESTADA = "Não";
	static $DS_VISTO_SAD = "SAD";
	static $DS_VISTO_PGE = "PGE";
	static $DS_ASSINADO_DIGITAL = "Cert.Digital";
	static $DS_ASSINADO_SEI = "SEI";
	static $DS_REGISTRADO = "Registrado";
	static $DS_TRIAGEM = "Triagem";
	
	//usados somente pra consultas
	static $CD_PUBLICADO = "PUBLICADO";	
	static $DS_PUBLICADO = "Publicado";
	static $CD_ASSINADO = "ASSINADO";
	static $DS_ASSINADO = "Assinado";
	static $CD_TEM_EMPENHO = "TEM.EMPENHO";
	static $DS_TEM_EMPENHO = "Tem.Empenho";
	
	static $CD_SEM_EMPENHO = "SEM.Empenho";
	
	static $CD_PEINTEGRADO = "PEINTEGRADO";
	static $DS_PEINTEGRADO = "PEIntegrado";
	static $CD_PNCP = "Pl.PNCP";
	static $CD_PNCP_Contrato = "Contrato.PNCP";
	static $CD_REMESSA_TCE = "Remessa.TCE";
	
	static function getColecaoConsulta($tpDemanda = null) {
		$array1 = self::getColecao($tpDemanda);
		$array2 = array (
				constantes::$CD_OPCAO_NENHUM => constantes::$DS_OPCAO_NENHUM,
		);
		$retorno = putElementoArray2NoArray1ComChaves ( $array1, $array2);
		
		return $retorno;
	}
	
	static function getColecaoFaseTpDemandaContrato() {
		$retorno = array (
				static::$CD_TRIAGEM => static::$DS_TRIAGEM,
				static::$CD_REVISAO_UNCT=> static::$DS_REVISAO_UNCT,
				static::$CD_VISTO_JURIDICO => static::$DS_VISTO_JURIDICO,
				static::$CD_VISTO_JURIDICO_CONDICIONADO => static::$DS_VISTO_JURIDICO_CONDICIONADO,
				static::$CD_ASSINADO_FISICO => static::$DS_ASSINADO_FISICO,
				static::$CD_ASSINADO_DIGITAL => static::$DS_ASSINADO_DIGITAL,
				static::$CD_ASSINADO_SEI => static::$DS_ASSINADO_SEI,
				static::$CD_GARANTIA_PRESTADA => static::$DS_GARANTIA_PRESTADA,
		        static::$CD_GARANTIA_NAO_PRESTADA => static::$DS_GARANTIA_NAO_PRESTADA,
				static::$CD_VISTO_SAD => static::$DS_VISTO_SAD,
				static::$CD_VISTO_PGE => static::$DS_VISTO_PGE,
				static::$CD_REGISTRADO => static::$DS_REGISTRADO,
		);
		
		return $retorno;		
	}
	
	static function getColecao($tpDemanda = null) {		
		if(dominioTipoDemanda::$CD_TIPO_DEMANDA_SOLIC_COMPRA == $tpDemanda){		
			$retorno = dominioTipoSolicCompra::getColecao();
		}else{
			$retorno = static::getColecaoFaseTpDemandaContrato();
		}
		
		return $retorno;
	}

	/**
	 * usado para fases retiradas da planilha
	 */
	static function getColecaoFaseContrato() {
		$retorno = array (
		        static::$CD_SEM_EMPENHO => self::$CD_SEM_EMPENHO,
				static::$CD_ASSINADO => self::$DS_ASSINADO,
				static::$CD_PUBLICADO => self::$DS_PUBLICADO,
				static::$CD_PEINTEGRADO => self::$DS_PEINTEGRADO,
		    static::$CD_PNCP => static::$CD_PNCP,
		    static::$CD_PNCP_Contrato => static::$CD_PNCP_Contrato,
		        static::$CD_REMESSA_TCE => static::$CD_REMESSA_TCE,  
		);	
		return $retorno;
	}
	
	
	static function getColecaoFaseVistoJuridico() {
		$retorno = array (
				static::$CD_VISTO_JURIDICO,
				static::$CD_VISTO_JURIDICO_CONDICIONADO,
		);
		return $retorno;
	}
	
	static function getColecaoFaseExcludenteVistoJuridico() {
		return static::getColecaoFaseVistoJuridico();
	}
	
	static function getColecaoFaseGarantia() {
	    $retorno = array (
	        static::$CD_GARANTIA_PRESTADA,
	        static::$CD_GARANTIA_NAO_PRESTADA,
	    );
	    return $retorno;	    
	}
	
	static function getColecaoFaseContratoAssinado() {
		$retorno = array (
				static::$CD_ASSINADO_FISICO,
				static::$CD_ASSINADO_DIGITAL,
				static::$CD_ASSINADO_SEI,
		);
	
		return $retorno;
	}
	
	static function getColecaoTextoHTMLAnteriorPorItem() {
		$retorno = array (
				static::$CD_VISTO_JURIDICO => getTextoHTMLNegrito(dominioSetor::$DS_SETOR_ATJA.":"),
				static::$CD_ASSINADO_FISICO => getTextoHTMLNegrito(" Assinatura:"),
				static::$CD_VISTO_SAD => getTextoHTMLNegrito(" Visto:"),
		      static::$CD_GARANTIA_PRESTADA => getTextoHTMLNegrito(" Garantia:"),
		);
	
		return $retorno;
	}
	
	/**
	 * metodo que indica as caracteristicas do usuario que possuem permissao para alterar as opcoes indicadas do dominio
	 * geralmente utilizada para a funcao java script isCheckBoxPermiteAlteracao que esta em encaminhar.novo.php
	 * @return array
	 */
	static function getColecaoPermissaoCaracteristicasUsuario() {
		$vistojuridico = getArrayComoStringCampoSeparador(array_keys(dominioUsuarioCaracteristicas::getColecao()));
		$retorno = array (
				static::$CD_REVISAO_UNCT => getArrayComoStringCampoSeparador(array(dominioUsuarioCaracteristicas::$CD_CHEFE, dominioUsuarioCaracteristicas::$CD_ASSESSOR_GEAC)),
				static::$CD_VISTO_JURIDICO => $vistojuridico,
				static::$CD_VISTO_JURIDICO_CONDICIONADO => $vistojuridico,
		);
	
		return $retorno;
	}
	
	/**
	 * complementa o metodo chamado na classe pai
	 * @param array $arrayFaseCheck
	 * @return string
	 */
	static function getHtmlChecksBoxArray($arrayFaseCheck, $desativarExcludentes= false){
		$nmCampoFaseHtml = $arrayFaseCheck[0];
		$javascriptadicional = $arrayFaseCheck[5];
		
		if(!$desativarExcludentes){
			$varIdsExcludentesFase = "varIdsExcludentesFase";
			$varHTMLJSFase .= getColecaoComoVariavelJS(dominioFaseDemanda::getColecaoFaseContratoAssinado(),
					$varIdsExcludentesFase);		 
			$varIdsExcludentesFaseVisto = "varIdsExcludentesFaseVisto";
			$varHTMLJSFase .= getColecaoComoVariavelJS(dominioFaseDemanda::getColecaoFaseExcludenteVistoJuridico(),
					$varIdsExcludentesFaseVisto);
			
			$varIdsExcludentesFaseGarantia = "varIdsExcludentesFaseGarantia";
			$varHTMLJSFase .= getColecaoComoVariavelJS(dominioFaseDemanda::getColecaoFaseGarantia(),
			    $varIdsExcludentesFaseGarantia);			
			
			$jsIdsExcludentesFase = "marcarCheckBoxesExcludentesPorColecao(this,'".$nmCampoFaseHtml."',$varIdsExcludentesFase);";
			$jsIdsExcludentesFase .= "marcarCheckBoxesExcludentesPorColecao(this,'".$nmCampoFaseHtml."',$varIdsExcludentesFaseVisto);";
			$jsIdsExcludentesFase .= "marcarCheckBoxesExcludentesPorColecao(this,'".$nmCampoFaseHtml."',$varIdsExcludentesFaseGarantia);";
		}
		 
		$varCamposPermiteAlteracao = "varJSCamposCaracteristicasPermitidos";
		$varHTMLJSFase .= getColecaoComoVariavelJS(dominioFaseDemanda::getColecaoPermissaoCaracteristicasUsuario(),
				$varCamposPermiteAlteracao, true);
		$retorno =  getTagHtmlJavaScript($varHTMLJSFase);	
				
		$pPropriedadeValorCondicao = getVarComoString(getCaracteristicasUsuarioLogado());
		$jsOnClickAdicional = "isCheckBoxPermiteAlteracao(this, $pPropriedadeValorCondicao, $varCamposPermiteAlteracao);$jsIdsExcludentesFase";
		
		$javascriptadicional = $jsOnClickAdicional . $javascriptadicional;
		
		$arrayFaseCheck[5] = $javascriptadicional;		
	 	$arrayFaseCheck[17] = dominioFaseDemanda::getColecaoTextoHTMLAnteriorPorItem();
	 	
	 	$retorno .= parent::getHtmlChecksBoxArray($arrayFaseCheck);
	 	return $retorno;
	}
	
	static function getColecaoTpDemandaComFase() {
		$retorno = array (
				dominioTipoDemanda::$CD_TIPO_DEMANDA_CONTRATO,
				dominioTipoDemanda::$CD_TIPO_DEMANDA_ARP,
		        dominioTipoDemanda::$CD_TIPO_DEMANDA_TAC
		);	
		return $retorno;
	}
	
	static function isTpDemandaComFase($tipo) {
		return in_array($tipo, static::getColecaoTpDemandaComFase());
	}	
	
}
