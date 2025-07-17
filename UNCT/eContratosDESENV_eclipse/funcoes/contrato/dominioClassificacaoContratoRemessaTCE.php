<?php
include_once(caminho_funcoes. "contrato/dominioClassificacaoContrato.php");

Class dominioClassificacaoContratoRemessaTCE extends dominioClassificacaoContrato{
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
	
}
?>