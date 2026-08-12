<?php
include_once (caminho_util . "dominio.class.php");
include_once (caminho_util . "constantes.class.php");

class dominioDispensaLicitacao extends dominio {
	
	//determinados pelo https://www.planalto.gov.br/CCIVIL_03/////_Ato2023-2026/2023/Decreto/D11871.htm
	static $VL_DISPENSA_OBRAS = 119812.02;
	static $VL_DISPENSA_COMUM = 59906.02;
	
	static $CD_ART24_IV = 1;	
	static $CD_ART75_VIII_NLC = 2;
	static $CD_ART24_X = 3;
	static $CD_ART25_caput = 4;
	static $CD_ART24_VIII = 5;
	static $CD_ART24_XIII = 6;
	static $CD_ART75_IouII_NLC = 7;
	
	static $CD_ART24_I = 8;
	static $CD_ART24_II = 9;
	
	static $CD_ART75_III_NLC = 10;
	static $CD_ART74 = 11;
	static $CD_ART75_XV = 12;
	static $CD_ART79_Credenciamento_NLC = 13;
	static $CD_ART75_IX = 14;
	
	static $CD_OUTROS = 99;
	
	static $DS_ART24_IV = "Art.24_IV.Lei8666/93-EMERGENCIAL";
	static $DS_ART24_X = "Art.24_X.Lei8666/93-IMOVEL";
	static $DS_ART24_VIII = "Art.24_VIII.Lei8666/93";
	static $DS_ART75_VIII_NLC = "Art.75,VIII.Lei14133/21-EMERGENCIAL";
	static $DS_ART75_IouII_NLC = "Art.75,I*II.Lei14133/21-VALOR";
	static $DS_ART75_III = "Art.75,III.Lei14133/21-DESERTA";
	static $DS_ART25_caput = "Art.25-Lei8666/93-Inexigível/Inviável";
	static $DS_ART24_XIII = "Art.24_XIII.Lei8666/93";
	static $DS_OUTROS = "Outros";
	
	static $DS_ART24_I = "Art.24_I.Lei8666/93";
	static $DS_ART24_II = "Art.24_II.Lei8666/93";
	static $DS_ART74 = "Art.74-Lei14133/21-Inexigível/Inviável";
	static $DS_ART75_XV = "Art.75_XV.Lei14.133/21";
	static $DS_ART75_IX = "Art.75_IX.Lei14.133/21";
	static $DS_ART79_Credenciamento_NLC = "Art.79.Lei 14.133/21-Orgaos.Adm.Publica";	
	
	static function getColecao() {
		$array1 = static::getColecaoDispensaValor();
		$array2 = static::getColecaoDispensaEmergencial();
		$array3 = static::getColecaoSemCompeticao();
		
		$array2 = array_merge_keys($array1, $array2);
		$retorno = array_merge_keys($array2, $array3);
		//$retorno[static::$CD_ART75_IouII_NLC] = self::$DS_ART75_IouII_NLC;
		$retorno[static::$CD_ART74] = self::$DS_ART74;
		$retorno[static::$CD_ART75_IX] = self::$DS_ART75_IX;
		//$retorno[static::$CD_OUTROS] = self::$DS_OUTROS;
		
		//varDumpAdmin($retorno);
		asort($retorno);
		//varDumpAdmin($retorno);

		return $retorno;
	}
	
	static function getColecaoSemCompeticao() {
		$retorno = array (
				static::$CD_ART24_VIII => self::$DS_ART24_VIII,
		        static::$CD_ART24_X => self::$DS_ART24_X,
				static::$CD_ART24_XIII => self::$DS_ART24_XIII,
				static::$CD_ART25_caput => self::$DS_ART25_caput,
				static::$CD_ART75_III_NLC => self::$DS_ART75_III,
		        static::$CD_ART75_XV => self::$DS_ART75_XV,
		        static::$CD_ART79_Credenciamento_NLC => self::$DS_ART79_Credenciamento_NLC,
		);	
		return $retorno;
	}
	
	static function getColecaoDispensaEmergencial() {
		$retorno = array (
				static::$CD_ART24_IV => self::$DS_ART24_IV,
				static::$CD_ART75_VIII_NLC => self::$DS_ART75_VIII_NLC,
		);
	
		return $retorno;
	}
	
	static function getColecaoDispensaValor() {
		$retorno = array (
				static::$CD_ART24_I => static::$DS_ART24_I,
				static::$CD_ART24_II => static::$DS_ART24_II,
				static::$CD_ART75_IouII_NLC => static::$DS_ART75_IouII_NLC,
		        static::$CD_ART75_IX => static::$DS_ART75_IX,
		);
	
		return $retorno;
	}
	
	static function getValorLimiteDispensa($cdclassificacao, $levantaexcecao = true) {
		if(!isAtributoValido($cdclassificacao)){
			if($levantaexcecao){
				throw new excecaoAtributoObrigatorio("A classificação do contrato é obrigatória para definição do valor limite de dispensa.");
			}else{
				return 0;
			}
		}
		
		$vlDispensa = dominioDispensaLicitacao::$VL_DISPENSA_COMUM;
		if(in_array($cdclassificacao, dominioClassificacaoContrato::getColecaoValorLimiteEspecificoLicitacoes())){
			$vlDispensa = dominioDispensaLicitacao::$VL_DISPENSA_OBRAS;
		}		
		
		return $vlDispensa;
	}	
}
