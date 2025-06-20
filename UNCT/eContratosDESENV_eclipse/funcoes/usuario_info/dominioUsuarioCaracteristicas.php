<?php
include_once(caminho_util."dominio.class.php");

  Class dominioUsuarioCaracteristicas extends dominio{
  	
  	static $DATA_BASE_DISTRIBUICAO = "01/06/2023";
  	
  	static $CD_CHEFE = "C";
  	static $CD_ATJA = "A";
  	static $CD_ASSESSOR_GEAC = "G";
  	static $CD_ADMINISTRATIVO = "D";
  	static $CD_AUTORIZACAO_NIVEL1 = "1";
  	static $CD_DISTRIBUICAO_DEMANDA = "02";
  	static $CD_PREGOEIRO = "03";
  	static $CD_REVISAO_DEMANDA = "04";
  	static $CD_DISTRIBUICAO_DEMANDA_APOST = "05";
  	static $CD_AUTORIDADE_ASSINANTE = "06";
  	//por enqt so permite alterar msg
  	static $CD_EXTERNO = "E";
  	 
  	static $DS_CHEFE = "Chefe";
  	static $DS_ATJA = "Juridico";
  	static $DS_ASSESSOR_GEAC = "Assessor.GEAC";
  	static $DS_AUTORIZACAO_NIVEL1 = "Supervisor";
  	static $DS_ADMINISTRATIVO = "Lista.Apoio";
  	static $DS_DISTRIBUICAO_DEMANDA = "Lista.Distribuição";
  	static $DS_DISTRIBUICAO_DEMANDA_APOST = "Lista.GEAC_APOST";
  	static $DS_REVISAO_DEMANDA = "Lista.Revisao";
  	static $DS_PREGOEIRO = "Pregoeiro";
  	static $DS_EXTERNO = "Externo";
  	static $DS_AUTORIDADE_ASSINANTE = "Autoridade";
  	
// ...............................................................
// Construtor
	function __construct () {        
		$this->colecao = self::getColecao();
	}	
// ...............................................................
// FunÃ§Ãµes ( Propriedades e mÃ©todos da classe )

	static function getColecao(){
		return array(
		        static::$CD_AUTORIDADE_ASSINANTE => static::$DS_AUTORIDADE_ASSINANTE,
		        static::$CD_CHEFE => static::$DS_CHEFE,
				static::$CD_ATJA => static::$DS_ATJA,
				static::$CD_ASSESSOR_GEAC => static::$DS_ASSESSOR_GEAC,
				static::$CD_AUTORIZACAO_NIVEL1 => static::$DS_AUTORIZACAO_NIVEL1,
				static::$CD_DISTRIBUICAO_DEMANDA => static::$DS_DISTRIBUICAO_DEMANDA,
				static::$CD_DISTRIBUICAO_DEMANDA_APOST => static::$DS_DISTRIBUICAO_DEMANDA_APOST,
				static::$CD_REVISAO_DEMANDA => static::$DS_REVISAO_DEMANDA,
				static::$CD_ADMINISTRATIVO => static::$DS_ADMINISTRATIVO,
				static::$CD_PREGOEIRO => static::$DS_PREGOEIRO,
				static::$CD_EXTERNO => static::$DS_EXTERNO,
		);
	}
			
	static function getColecaoAutoridadeDemanda(){
		return array(
				static::$CD_CHEFE => static::$DS_CHEFE,
				static::$CD_ATJA => static::$DS_ATJA,
				static::$CD_ASSESSOR_GEAC => static::$DS_ASSESSOR_GEAC,
				static::$CD_AUTORIZACAO_NIVEL1 => static::$DS_AUTORIZACAO_NIVEL1,
				static::$CD_PREGOEIRO => static::$DS_PREGOEIRO,
		);		
	}
	
	static function getColecaoPermiteCriarOrgaoDemandante(){
		return array(
				static::$CD_CHEFE,
				static::$CD_ASSESSOR_GEAC,
				static::$CD_PREGOEIRO,
		);
	}
	
	/**
	 * define o tipo de usuario distribuicao por tipo de demanda
	 * @param string $idFila
	 * @return string[]|string[][]|NULL[][]
	 */
	static function getColecaoTipoUsuario($idFila=null){
		$retorno = array(
				vodemanda::$nmAtrCdPessoaRespRevisor => static::$CD_REVISAO_DEMANDA,
				vodemanda::$nmAtrCdPessoaRespApoio => static::$CD_ADMINISTRATIVO,
				vodemanda::$nmAtrCdPessoaRespATJA => array(static::$CD_ATJA,static::$CD_DISTRIBUICAO_DEMANDA),
				voProcLicitatorio::$nmAtrCdPregoeiro => static::$CD_PREGOEIRO,
		); 
		
		if($idFila == dominioFilaUsuarioDistribuicao::$CD_AP){
			$retorno[vodemanda::$nmAtrCdPessoaRespUNCT] = array(static::$CD_ADMINISTRATIVO);
		/*}else if($idFila == dominioFilaUsuarioDistribuicao::$CD_REAJUSTE){
			$retorno[vodemanda::$nmAtrCdPessoaRespUNCT] = array(static::$CD_ASSESSOR_GEAC, static::$CD_DISTRIBUICAO_DEMANDA_APOST);*/
		}else{
			$retorno[vodemanda::$nmAtrCdPessoaRespUNCT] = array(static::$CD_ASSESSOR_GEAC,static::$CD_DISTRIBUICAO_DEMANDA);
		}
		return $retorno; 
	}
	
	
	/**
	 * funcao para liberar servicos para caracteristicas especifica de usuario
	 * @param string $incarac
	 * para cada caracteristica havera uma colecao de funcao para a qual se permite acesso
	 * @return string[]
	 */
	static function getListaBrancaFuncaoAcesso($incarac){
		return array(static::$CD_EXTERNO => array(voMensageria::getNmTabela()));		
	}	
		
  }
?>