<?php
include_once(caminho_util."dominio.class.php");

Class dominioClassificacaoContrato extends dominio{
    /*
     (código = 1) Cessão
     (código = 2) Compras
     (código = 3) Informática (TIC)
     (código = 4) Internacional
     (código = 5) Locação Imóveis
     (código = 6) Mão de Obra
     (código = 7) Obras
     (código = 8) Serviços
     (código = 9) Serviços de Engenharia
     (código = 10) Serviços de Saúde
     (código = 11) Alienação de bens móveis/imóveis
     */
    
	/* ANTES PNCP
    static $CD_SERVICOS = 1;	
	static $CD_FORNECIMENTO_AQUISICAO = 2;
	static $CD_MAO_OBRA = 3;
	static $CD_LOCACAO_IMOVEL = 4;
	static $CD_LOCACAO_VEICULO = 5;
	static $CD_SERV_REFORMA_EDIFICIO = 6;
	static $CD_SERVICOS_ENGENHARIA = 7;
	static $CD_SERVICOS_MANUTENCAO_VEICULOS = 8;
	*/
    
    
    /* ACRESCIDOS
    (código = 1) Cessão
    (código = 3) Informática (TIC)
    (código = 4) Internacional
    (código = 10) Serviços de Saúde
    (código = 11) Alienação de bens móveis/imóveis*/
	
	
    static $CD_CESSAO = 1;
    static $CD_FORNECIMENTO_AQUISICAO = 2;
    static $CD_INFORMATICA = 3;
    static $CD_INTERNACIONAL = 4;
	static $CD_LOCACAO_IMOVEL = 5;
	static $CD_MAO_OBRA = 6;
	static $CD_SERV_REFORMA_EDIFICIO = 7;
	static $CD_SERVICOS = 8;
	static $CD_SERVICOS_ENGENHARIA = 9;
	static $CD_SAUDE = 10;
	static $CD_ALIENACAO = 11;
	static $CD_LOCACAO_VEICULO = 12;
	static $CD_SERVICOS_MANUTENCAO_VEICULOS = 13;	
	
	static $CD_A_CLASSIFICAR = 99;

	static $DS_SERVICOS = 'Serviços';
	static $DS_SERVICOS_ENGENHARIA = 'Serviços.Eng.';
	static $DS_FORNECIMENTO_AQUISICAO = "Fornec./Aquisição";
	static $DS_MAO_OBRA = "Terc. Mão de Obra";
	static $DS_LOCACAO_IMOVEL = "Locação imóvel";
	static $DS_LOCACAO_VEICULO = "Locação veículo";
	static $DS_SERV_REFORMA_EDIFICIO = "Reforma/Obra/Equip.";
	static $DS_SERVICOS_MANUTENCAO_VEICULOS = "Man.Veículos";
	
	static $DS_A_CLASSIFICAR = "*A classificar*";
	
	// ...............................................................
	// Construtor
	function __construct () {
		$this->colecao = self::getColecao();
	}
	// ...............................................................
	// FunÃ§Ãµes ( Propriedades e mÃ©todos da classe )

	static function getColecaoComDescricaoTodos(){
	    $retorno = static::getColecao();
	    $retorno = array_merge_keys($retorno, array(
	            constantes::$CD_OPCAO_TODOS => "Contratos em GERAL",
	            
	    ));
	    
	    return $retorno;	    
	}
	
	static function getColecaoComumRemessaTCE(){
	    return array(
	            self::$CD_CESSAO => "Cessão",
	            self::$CD_FORNECIMENTO_AQUISICAO => self::$DS_FORNECIMENTO_AQUISICAO,
	            self::$CD_INFORMATICA => "Informática(TIC)",
	            self::$CD_INTERNACIONAL => "Internacional",
	            self::$CD_LOCACAO_IMOVEL => self::$DS_LOCACAO_IMOVEL,
	            self::$CD_MAO_OBRA => self::$DS_MAO_OBRA,
	            self::$CD_SERV_REFORMA_EDIFICIO => self::$DS_SERV_REFORMA_EDIFICIO,
	            self::$CD_SERVICOS => self::$DS_SERVICOS,
	            self::$CD_SERVICOS_ENGENHARIA => self::$DS_SERVICOS_ENGENHARIA,
	            self::$CD_SAUDE => "Serv.Saúde",
	    );
	}
	
	static function getColecao(){
	    $retorno = static::getColecaoComumRemessaTCE();
	    $retorno = array_merge_keys($retorno, array(				
		    self::$CD_ALIENACAO => "Alienação de bens",
		    self::$CD_LOCACAO_VEICULO => self::$DS_LOCACAO_VEICULO,
		    self::$CD_SERVICOS_MANUTENCAO_VEICULOS => self::$DS_SERVICOS_MANUTENCAO_VEICULOS,
		    self::$CD_A_CLASSIFICAR => self::$DS_A_CLASSIFICAR,
		    
		));
	    
	    return $retorno;
	}

	static function isClassificaoMaoDeObra($opcao){
		return self::$CD_MAO_OBRA == $opcao;
	}
	
	/**
	 * define a classificacao do contrato que incidirá no art 75 , I NLC
	 * @return string[]
	 */
	static function getColecaoValorLimiteEspecificoLicitacoes(){
		return array(
				self::$CD_SERVICOS_MANUTENCAO_VEICULOS,
				self::$CD_SERV_REFORMA_EDIFICIO,
				self::$CD_SERVICOS_ENGENHARIA,
		);
	}
	
}

?>