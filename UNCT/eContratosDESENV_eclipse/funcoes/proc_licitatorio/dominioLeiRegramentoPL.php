<?php
include_once(caminho_util."dominio.class.php");

Class dominioLeiRegramentoPL extends dominio{
    /** REMESSA TCE
(id=1) Lei Federal nº 8.666/1993
(id=2) Lei Federal nº 14.133/2021
(id=3) Lei Federal nº 13.019/2014 (OSC)
(id=4) Lei Federal nº 8987/1995 (Concessão e Permissão de Serviço Público)
(id=5) Lei Federal nº 9.637/1998 (OS)
(id=6) Lei Federal nº 9.790/1999 (OSCIP)
(id=7) Lei Federal nº 10.520/2002 (Pregão)
(id=8) Lei Federal nº 11.079/2004 (PPP)
(id=9) Lei Federal nº 12.232/2010 (Serviço de Publicidade e de Comunicação Interna)
(id=10) Lei Federal nº 12.462/2011 (RDC)
(id=11) Lei Federal nº 13.303/2016 (Estatais)
(id=12) Lei Federal nº 13.979/2020 (Covid-19)
(id=13) Lei Complementar Federal nº 182/2021 (Startups)
(id=14) Lei Estadual nº 15.210/2013 (OSS)
(id=100) BID/BIRD

    //conforme https://docs.google.com/document/d/1wCuG8z2BVKxE9o15ClbT03YtsKAbsJeVQgxPanlgWLc/edit?tab=t.0 
    //pagina 5

*/    
    //USAVEIS DO REMESSA TCE
    static $CD_LEI_8666 = 1;
    static $CD_LEI_14133 = 2;
    static $CD_LEI_PREGAO = 7;
    static $CD_LEI_COVID = 12;
    static $CD_LEI_BID_BIRD = 100;    
    
    static $DS_LEI_8666 = "Lei.8666/93";
    static $DS_LEI_14133 = "Lei.14133/21-NLLC";
    static $DS_LEI_PREGAO = "Lei.10520/02-Pregão";
    static $DS_LEI_COVID = "Lei.13979/20-Covid";
    static $DS_LEI_BID_BIRD = "Regra.BID/BIRD";    
    
    // ...............................................................
    // Construtor
    // ...............................................................
    // Funcoes ( Propriedades e metodos da classe )
    
    static function getColecao(){
        return array(
                //self::$CD_LEI_PREGAO => self::$DS_LEI_PREGAO,
                self::$CD_LEI_COVID => self::$DS_LEI_COVID,
                self::$CD_LEI_BID_BIRD => self::$DS_LEI_BID_BIRD,
                self::$CD_LEI_8666  => static::$DS_LEI_8666,
                self::$CD_LEI_14133 => static::$DS_LEI_14133,
        );
    }
    
    static function validarRegramentoArtigoProrrogacao($cdRegramento, $cdProrrog, $levantarexcecao = true){
        $retorno = true;
        $isNLLC = $cdRegramento == static::$CD_LEI_14133;
        $colecaoNLLC = dominioProrrogacaoContrato::getColecaoNovaLeiLicitacoes();        
        if(isAtributoValido($cdProrrog)){
            if($isNLLC){
                $retorno = in_array($cdProrrog, $colecaoNLLC);
            }else{
                $retorno = !in_array($cdProrrog, $colecaoNLLC);
            }
            $erro = !$retorno;
           
            if($erro && $levantarexcecao){
                $dsregramento = static::getDescricao($cdRegramento);
                $dsprorrog = dominioProrrogacaoContrato::getDescricao($cdProrrog);
                throw new excecaoAtributoInvalido("Dispositivo da prorrogação '$dsprorrog' não condiz com o regramento '$dsregramento' informado ao contrato.");
            }            
        }
        return $retorno;
    }
    
    /**
     * 
     * @param vocontrato $vocontrato
     * @return string[]
     */
    static function getColecaoFundamentacaoLegal($vocontrato){
        $isMater = isMaterContrato($vocontrato);
        if($isMater){
            $retorno = array(
                    self::$CD_LEI_14133 => "Art. 92, " . self::$DS_LEI_14133,
            );            
        }else{
            $retorno = array(
                    self::$CD_LEI_14133 => "Art. 124, " . self::$DS_LEI_14133,
            );
        }
        $retorno[self::$CD_LEI_BID_BIRD] = "Art. 1º, §3º, " . self::$DS_LEI_14133;
        return $retorno;
    }
    
    /**
     * 
     * @param voContratoInfo $vocontratoinfo
     * @return string[]
     */
    static function getFundamentacaoLegal($vocontratoinfo){
        $array = static::getColecaoFundamentacaoLegal($vocontratoinfo);
        return $array[$vocontratoinfo->cdRegramentoPL];
    }
    
}
