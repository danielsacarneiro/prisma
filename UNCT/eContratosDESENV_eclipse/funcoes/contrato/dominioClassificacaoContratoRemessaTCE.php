<?php
include_once(caminho_funcoes. "contrato/dominioClassificacaoContrato.php");

class dominioClassificacaoContratoRemessaTCE extends dominioClassificacaoContrato{
    /**
     * em https://docs.google.com/document/d/1wCuG8z2BVKxE9o15ClbT03YtsKAbsJeVQgxPanlgWLc/edit?tab=t.0 pagina 7
     
    (id=11) Serviços de Publicidade
    (id=12) Serviços de Comunicação Interna
    (id=13) Serviços de startup - solução inovadora de problemas da administração pública
    (id=14) Alienação de bens móveis/imóveis
    (id=15) Implementação de ônus real a bens públicos
    (id=16) Fornecimento de produto, processo ou solução resultante de Contrato Público de Solução Inovadora
    (id=17) Concessão
    (id=18) Permissão
    (id=19) Patrocínio
    (id=20) Cofinanciamento
    (id=21) Doação de bens móveis/imóveis
    (id=22) Captação de recursos
    (id=23) Transferências - Fundo a Fundo
    (id=24) Empréstimo/Financiamento
    */    
    
    static function getIdNatureza($vocontratoinfo, $levantarExcecao=true) {
        $valida = static::validarChave($vocontratoinfo->cdClassificacao, $levantarExcecao);
        $retorno = intval($vocontratoinfo->cdClassificacao);
        /*if(isConvenioEAFins($vocontratoinfo)){
            $retorno = intval($vocontratoinfo->cdClassificacao);
        }*/
        return $retorno;
    }
    
    static function validarChave($chave, $levantarExcecao=true) {
        $retorno = parent::getDescricaoStatic($chave);
        if($retorno == $chave){
            if($levantarExcecao)
                throw new excecaoGenerica("Chave '$chave' não encontrada para o domínio " . getVarComoString(static::class));
            
            return false;
        }
        return true;
    }
    
    static function getDescricaoStatic($chave, $colecao = null, $isDescricaoMaiuscula=false) {
        $retorno = parent::getDescricaoStatic($chave, $colecao, $isDescricaoMaiuscula);
        if($retorno == $chave){
            throw new excecaoGenerica("Chave '$chave' não encontrada para o domínio " . getVarComoString(static::class));
        }
        return $retorno;
    }
    
    static function getColecao(){
        $retorno = parent::getColecaoComumRemessaTCE();
        $retorno = array_merge_keys($retorno, array(
                self::$CD_ALIENACAO => "Alienação de bens",
                self::$CD_LOCACAO_VEICULO => self::$DS_LOCACAO_VEICULO,
                self::$CD_SERVICOS_MANUTENCAO_VEICULOS => self::$DS_SERVICOS_MANUTENCAO_VEICULOS,
                self::$CD_A_CLASSIFICAR => self::$DS_A_CLASSIFICAR,
                
        ));
        
        return $retorno;
    }
    
    /**
     * indica os codigos que tem classificacao especifica para o objeto segundo o remessa TCE
     * @return string[]
     */
    static function getColecaoClassificacaoObjeto(){
        $retorno = array(
                self::$CD_SERV_REFORMA_EDIFICIO => self::$DS_SERV_REFORMA_EDIFICIO ,
                self::$CD_SERVICOS_ENGENHARIA => self::$DS_SERVICOS_ENGENHARIA ,
        );
        return $retorno;
    }
    
}

/**
 * valores definidos pelo remessa TCE
 * @author daniel.ribeiro
  */
class dominioClassificacaoObjetoObras_Engenharia extends dominioClassificacaoContratoRemessaTCE{
    /*
     Classificação do Objeto     
     Aplicável apenas para Naturezas do Objeto “(id=7) Obras” e “(id=9) Serviços de Engenharia”     
     Apenas para Natureza do Objeto “(id=7) Obras”:
     (id=1) Edificações
     (id=2) Urbanização
     (id=3) Saneamento
     (id=4) Rodovia
     (id=5) Limpeza Urbana
     (id=6) Abastecimento D'água
     (id=7) Eletrificação
     (id=8) Aeroportos
     (id=9) Portos
     (id=10) Mobilidade Urbana
     (id=11) Outros
     
     Apenas para Natureza do Objeto “(id=9) Serviços de Engenharia”:
     (id=12) Fiscalização
     (id=13) Projetos
     (id=14) Estudos/Levantamentos
     (id=15) Outros
     */
    static $CD_EDIFICACOES=1;
    static $CD_URBANIZACAO=2;
    static $CD_SANEAMENTO=3;
    static $CD_RODOVIA=4;
    static $CD_LIMPEZAURBANA=5;
    static $CD_ABASTECIMENTODAGUA=6;
    static $CD_ELETRIFICACAO=7;
    static $CD_AEROPORTOS=8;
    static $CD_PORTOS=9;
    static $CD_MOBILIDADEURBANA=10;
    static $CD_OUTROS_OBRA=11;
    
    static $CD_FISCALIZACAO=12;
    static $CD_PROJETOS=13;
    static $CD_ESTUDOS_LEVANTAMENTOS=14;
    static $CD_OUTROS_ENGENHARIA=15;

    static $DS_EDIFICACOES="Edificações";
    static $DS_URBANIZACAO="Urbanização";
    static $DS_SANEAMENTO="Saneamento";
    static $DS_RODOVIA="Rodovia";
    static $DS_LIMPEZAURBANA="Limpeza.Urbana";
    static $DS_ABASTECIMENTODAGUA="Abastecimento";
    static $DS_ELETRIFICACAO="Eletrificação";
    static $DS_AEROPORTOS="Aeroportos";
    static $DS_PORTOS="Portos";
    static $DS_MOBILIDADEURBANA="Mobilidade.Urbana";
    static $DS_OUTROS_OBRA="Outros.Obras";
    static $DS_FISCALIZACAO="Fiscalização";
    static $DS_PROJETOS="Projetos";
    static $DS_ESTUDOS_LEVANTAMENTOS="Estudos|Levantamentos";
    static $DS_OUTROS_ENGENHARIA="Outros.Engenharia";
    
    // ...............................................................
    // Construtor
    function __construct () {
        $this->colecao = self::getColecao();
    }
        // ...............................................................
        // funcoes ( Propriedades e metodos da classe )
    static function getColecaoObjetoObras() {
        return array (
                static::$CD_EDIFICACOES => static::$DS_EDIFICACOES,
                static::$CD_URBANIZACAO => static::$DS_URBANIZACAO,
                static::$CD_SANEAMENTO => static::$DS_SANEAMENTO,
                static::$CD_RODOVIA => static::$DS_RODOVIA,
                static::$CD_LIMPEZAURBANA => static::$DS_LIMPEZAURBANA,
                static::$CD_ABASTECIMENTODAGUA => static::$DS_ABASTECIMENTODAGUA,
                static::$CD_ELETRIFICACAO => static::$DS_ELETRIFICACAO,
                static::$CD_AEROPORTOS => static::$DS_AEROPORTOS,
                static::$CD_PORTOS => static::$DS_PORTOS,
                static::$CD_MOBILIDADEURBANA => static::$DS_MOBILIDADEURBANA,
                static::$CD_OUTROS_OBRA => static::$DS_OUTROS_OBRA
        );
    }
    static function getColecaoObjetoEngenharia() {
        return array (
                static::$CD_FISCALIZACAO => static::$DS_FISCALIZACAO,
                static::$CD_PROJETOS => static::$DS_PROJETOS,
                static::$CD_ESTUDOS_LEVANTAMENTOS => static::$DS_ESTUDOS_LEVANTAMENTOS,
                static::$CD_OUTROS_ENGENHARIA => static::$DS_OUTROS_ENGENHARIA
        );
    }
    
    static function getColecao(){
        $engenharia = parent::$DS_SERVICOS_ENGENHARIA;
        $obras = parent::$DS_SERV_REFORMA_EDIFICIO;
        $retorno = array_merge_keys(
                array($obras => static::getDsOpcaoSeparador(strtoupper($obras)))
                , static::getColecaoObjetoObras()
                ,array($engenharia => static::getDsOpcaoSeparador(strtoupper($engenharia)))                
                ,static::getColecaoObjetoEngenharia()
                );
       
        return $retorno;
    }
    
    static function getColecaoPorClassificacao($class){
        $retorno = null;
        if($class == static::$CD_SERV_REFORMA_EDIFICIO){
            $retorno = static::getColecaoObjetoObras();
        }elseif($class == static::$CD_SERVICOS_ENGENHARIA){
            $retorno = static::getColecaoObjetoEngenharia();
        }
        return $retorno;
    }
    
    
    static function getColecaoOpcaoDesabilitadas(){
       $retorno = array_values(static::getColecaoClassificacaoObjeto());        
        return $retorno;
    }
    
}
?>