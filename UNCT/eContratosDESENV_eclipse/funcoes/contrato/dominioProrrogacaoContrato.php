<?php
include_once(caminho_util."dominio.class.php");

Class dominioProrrogacaoContrato extends dominio{
	
	static $CD_IMPRORROGAVEL = 1;
	static $CD_ART57_II = 2;
	static $CD_ART57_PAR_1 = 3;
	static $CD_ART57_IV = 4;
	static $CD_ART57_V = 5;
	static $CD_COVID = 6;
	static $CD_ART57_I_PPA= 7;
	static $CD_NOVA_LEI_LICITACOES = 8;
	static $CD_NOVA_LEI_LICITACOES_SERV_CONTINUOS = 9;	
	static $CD_IMPRORROGAVEL_NLC = 10;
	static $CD_NOVA_LEI_LICITACOES_SERV_CONTINUOS_ART107 = 11;
	static $CD_NOVA_LEI_LICITACOES_ESCOPO_ART111 = 12;
	static $CD_BID = 13;
	static $CD_NOVA_LEINLC_PRAZO_INDETERMINADO = 14;
	
	static $CD_NAO_SEAPLICA = 99;
	
	static $DS_ART57_II = "Art.57,II-serv.contínuos em geral";

	// https://www.zenite.blog.br/nos-contratos-de-locacao-de-equipamentos-com-fornecimento-de-insumos-o-prazo-e-a-possibilidade-de-prorrogacao-devem-ser-fundamentados-no-art-57-inc-ii-ou-no-inc-iv/
	static $DS_ART57_IV = "Art.57,IV-Aluguel.equipamentos|util.softwares";
	static $DS_ART57_V = "Art.57,V-Emergências/segurança nacional";
	static $DS_ART57_PAR_1 = "Art.57,§1-Justificadas";
	static $DS_NAO_SEAPLICA = "Outros...";
		
	static $DS_COVID = "LC.425/2020-Covid.PrazoIndeterminado(Lei.8666/93)";
	static $DS_ART57_I_PPA = "Art.57,I - PPA";
	static $DS_NOVA_LEI_LICITACOES = "NLLC (art. 105)-Geral";
	static $DS_NOVA_LEI_LICITACOES_SERV_CONTINUOS = "NLLC (art. 106)-Serv.Contínuos (5anos)";
	static $DS_NOVA_LEI_LICITACOES_SERV_CONTINUOS_ART107 = "NLLC (art. 107)-Serv.Contínuos(10anos)";
	static $DS_IMPRORROGAVEL = "Lei.8666/93(Não.Prorrog.)";
	static $DS_IMPRORROGAVEL_NLC = "NLLC(Não.Prorrog.)";
	static $DS_NOVA_LEI_LICITACOES_ESCOPO_ART111 = "NLLC (art. 111)-Escopo";
	static $DS_NOVA_LEINLC_PRAZO_INDETERMINADO = "NLLC (art. 109)-Prazo indeterminado/Monopólio";
	
	// ...............................................................
	// Construtor
	// ...............................................................
	// FunÃ§Ãµes ( Propriedades e mÃ©todos da classe )

	static function getColecao(){
		return array(				
				self::$CD_IMPRORROGAVEL => self::$DS_IMPRORROGAVEL,
				self::$CD_ART57_I_PPA => self::$DS_ART57_I_PPA,
				self::$CD_ART57_II => self::$DS_ART57_II,
				self::$CD_ART57_IV => self::$DS_ART57_IV,
				self::$CD_ART57_V => self::$DS_ART57_V,
				self::$CD_ART57_PAR_1 => self::$DS_ART57_PAR_1,
				self::$CD_COVID => self::$DS_COVID,
				self::$CD_NOVA_LEI_LICITACOES => self::$DS_NOVA_LEI_LICITACOES,
				self::$CD_NOVA_LEI_LICITACOES_SERV_CONTINUOS => self::$DS_NOVA_LEI_LICITACOES_SERV_CONTINUOS,
				self::$CD_NOVA_LEI_LICITACOES_SERV_CONTINUOS_ART107 => self::$DS_NOVA_LEI_LICITACOES_SERV_CONTINUOS_ART107,
				self::$CD_NOVA_LEI_LICITACOES_ESCOPO_ART111 => self::$DS_NOVA_LEI_LICITACOES_ESCOPO_ART111,
		        self::$CD_NOVA_LEINLC_PRAZO_INDETERMINADO => self::$DS_NOVA_LEINLC_PRAZO_INDETERMINADO,
		        self::$CD_IMPRORROGAVEL_NLC => self::$DS_IMPRORROGAVEL_NLC,
		        self::$CD_BID => dominioLeiRegramentoPL::$DS_LEI_BID_BIRD,
				//self::$CD_NAO_SEAPLICA  => self::$DS_NAO_SEAPLICA,
		);
	}

	static function getColecaoFundamentacaoServicoContinuo(){
		return array(
				self::$CD_ART57_II, 
				self::$CD_ART57_IV, 
				self::$CD_ART57_V,
				self::$CD_NOVA_LEI_LICITACOES_SERV_CONTINUOS,
				self::$CD_NOVA_LEI_LICITACOES_SERV_CONTINUOS_ART107,
		);
	}
	
	static function getColecaoFundamentacaoEscopo(){
		return array(
				self::$CD_ART57_I_PPA => self::$DS_ART57_I_PPA,
				self::$CD_ART57_PAR_1 => self::$DS_ART57_PAR_1,
				self::$CD_NOVA_LEI_LICITACOES_ESCOPO_ART111 => self::$DS_NOVA_LEI_LICITACOES_ESCOPO_ART111,
		        self::$CD_BID => dominioLeiRegramentoPL::$DS_LEI_BID_BIRD,
		);
	}
	
	static function getColecaoExibirAlertaSeProrrog(){
		//$retorno = array_keys(static::getColecaoFundamentacaoEscopo());
		$retorno[] = static::$CD_IMPRORROGAVEL;
		return $retorno;
	}
	
	
	/**
	 * serve apenas para o filtro consolidacao
	 * @return string[]
	 */
	static function getColecaoPermiteProrrogacaoSQL(){
		return array(
				self::$CD_ART57_I_PPA => self::$DS_ART57_I_PPA,
				//self::$CD_ART57_PAR_1 => self::$DS_ART57_PAR_1,
				self::$CD_NAO_SEAPLICA => self::$DS_NAO_SEAPLICA,
		);
	}
	
	
	/**
	 * serve apenas para o filtro consolidacao
	 * @return string[]
	 */
	static function getColecaoValidacaoSQL(){
		/*return array(
				self::$CD_ART57_II => self::$DS_ART57_II,
				self::$CD_ART57_IV => self::$DS_ART57_IV,
				self::$CD_ART57_V => self::$DS_ART57_V,
		);*/
		
		return static::getColecaoFundamentacaoServicoContinuo();
	}
	
	static function getColecaoPermiteDtFimVigenciaNula(){
		$retorno = static::getColecaoNovaLeiLicitacoes(false);
		$retorno[] = static::$CD_COVID;
		
		return $retorno;
	}
	
	static function getColecaoNovaLeiLicitacoes($comOpcaoImprorrog=true){
		$retorno = array(
				self::$CD_NOVA_LEI_LICITACOES,
				self::$CD_NOVA_LEI_LICITACOES_SERV_CONTINUOS,
				self::$CD_NOVA_LEI_LICITACOES_SERV_CONTINUOS_ART107,
		        self::$CD_NOVA_LEINLC_PRAZO_INDETERMINADO,
		        self::$CD_NOVA_LEI_LICITACOES_ESCOPO_ART111,
		);
		
		if($comOpcaoImprorrog){
			$retorno[] = self::$CD_IMPRORROGAVEL_NLC;
		}
		
		return $retorno;
	}
	
	static function getPrazoProrrogacao($cd){
		$colecao = static::getColecaoPrazoLegalContratos();
		foreach ($colecao as $ano => $array){
			if(in_array($cd, $array)){
				$retorno = $ano;
			}			
		}

		/*if($cd == static::$CD_ART57_II || $cd == static::$CD_NOVA_LEI_LICITACOES_SERV_CONTINUOS)
			$retorno = 5;
		else if($cd == static::$CD_ART57_IV)
			$retorno = 4;
		else if($cd == static::$CD_ART57_V || $cd == static::$CD_NOVA_LEI_LICITACOES_SERV_CONTINUOS_ART107)
				$retorno = 10;*/
				
		return $retorno;
	}
	
	static function getColecaoPrazoLegalContratos(){
		return array(
				4 => array(self::$CD_ART57_IV),
				5 => array(self::$CD_ART57_II, self::$CD_NOVA_LEI_LICITACOES_SERV_CONTINUOS),
				10 => array(self::$CD_ART57_V, self::$CD_NOVA_LEI_LICITACOES_SERV_CONTINUOS_ART107),
		);		
	}	
			
}
?>