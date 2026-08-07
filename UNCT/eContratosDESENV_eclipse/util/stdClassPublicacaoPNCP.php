<?php
include_once(caminho_lib."voentidade.php");
include_once (caminho_util."bibliotecaFuncoesPrincipal.php");

class stdClassPublicacaoPNCP extends stdClassManterSistemasExternos{
    static $nmSTD = "stdClassPublicacaoPNCP";
    
    function __construct($ret){
        parent::__construct($ret);
        $this->funcao = constantes::$CD_FUNCAO_PUBLICAR_PNCP;
    }
}

class stdClassPublicacaoContratacaoPNCP extends stdClassPublicacaoPNCP{
    static $nmSTD = "stdClassPublicacaoContratacaoPNCP";
    
    public $numeroControlePNCP;
    public $numeroCompra;
    public $anoCompra;
    public $processo;
    public $tipoInstrumentoConvocatorioId;
    public $modalidadeId;   
    public $modoDisputaId;
    public $situacaoCompraId;
    public $objetoCompra;
    public $srp;                
}

//para varias ATAS de uma contratacao
class stdClassPublicacaoARPDadosPNCP extends stdClassPublicacaoPNCP{
    static $nmSTD = "stdClassPublicacaoARPDadosPNCP";
    
    //quando proveniente de consulta para ARP
    private $data;
    public $totalRegistros;
    public $colecaoARP;
    function __construct($ret){
        parent::__construct($ret);
        $this->colecaoARP = $this->data;
    }    
    
}

//para 1 ATA apenas
class stdClassPublicacaoARPPNCP extends stdClassPublicacaoARPDadosPNCP{
    static $nmSTD = "stdClassPublicacaoARPPNCP";
    
    public $numeroAtaRegistroPreco;
    public $sequencialAta;        
}

class stdClassManterContratacaoPNCP extends stdClassPublicacaoContratacaoPNCP{
    static $nmSTD = "stdClassManterContratacaoPNCP";
    
    public $codigoUnidadeCompradora;
    public $tipoInstrumentoConvocatorioId;
    public $numeroProcesso;
    public $objetoCompra;
    public $informacaoComplementar;
    public $srp;
    public $dataAberturaProposta;
    public $dataEncerramentoProposta;
    public $amparoLegalId;
    public $linkSistemaOrigem;
    public $linkProcessoEletronico;
    public $justificativaPresencial;
    public $fontesOrcamentarias;    
    
    public $itensCompra;  
    
    public function getItemPorId($iditem, $idlote=1){
        $itens = $this->itensCompra;
        foreach ($itens as $item){
            if($item->numeroItem == $iditem){
                return $item;
            }            
        }
        return false;
    }
                
    /**     
     * @param voContratoInfo $vocontratoinfo
     * @param stdClassConsultaProcessoContratacaoTCE $stdTCE 
     * @return stdClassManterContratacaoPNCP
     */
    function atualizaStdClassPNCP($stdTCE){
        $vocontratoinfo = new voContratoInfo();
        $vocontratoinfo->getDadosBanco($stdTCE->registro);                
        $vopl = $vocontratoinfo->vopl;
        
        $this->funcao = constantes::$CD_FUNCAO_PUBLICAR_PNCP;        
        $this->registro = $stdTCE->registro;
        $cnpj = $this->cnpj = $stdTCE->cnpj;
        $stClassAcesso = acessoPNCP::getStdClassAcesso(acessoSistemasExternos::getFontePorCNPJ($cnpj));
        $this->codigoUnidadeCompradora = $stClassAcesso->idUnidadeCompradora;
                
        if(!isAtributoValido($vopl->dtAbertura)){
            throw new excecaoGenerica("Erro ao consultar Data Abertura Proposta da contratação.", 0, null, $vopl);
        }
        $this->dataAberturaProposta = formatarDataHoraPNCP($vopl->dtAbertura);
        $this->dataEncerramentoProposta = formatarDataHoraPNCP($vopl->dhEncerramento);
                
        $cdModalidadePL = $vopl->cdModalidade;
        //conversao da modalidade econti para o PNCP        
        $modalidadeId = $vopl->idModalidadePNCP; 
        $criteriojulgamentoId = $vopl->idCriterioJulgamentoPNCP; 
        
        if(!isAtributoValido($modalidadeId)){
            $modalidadeId = $stdTCE->modalidadeId;
        }
        
        //$this->modalidadeId = 6;
        $this->modalidadeId = $modalidadeId;
        $this->modoDisputaId = dominioModoDisputaPNCP::$CD_NAO_SE_APLICA;
        
        $idfundLegal = $stdTCE->fundamentacaoLegalId;
        if(!isAtributoValido($idfundLegal)){
            $idfundLegal = $vopl->idFundamentoLegal;
        }
        //$idfundLegal = 1;
        if(!isAtributoValido($idfundLegal)){
            throw new excecaoGenerica("Erro ao consultar Fundamentação legal da contratação.", 0, null, $vopl);
        }
        
        $this->amparoLegalId = $idfundLegal;
        $this->tipoInstrumentoConvocatorioId = dominioInstrumentoConvocatorioPNCP::getIdInstrumentoConvocatorioPNCPPorModalidade($cdModalidadePL);
        //$this->tipoInstrumentoConvocatorioId = dominioInstrumentoConvocatorioPNCP::$CD_EDITAL;
                
        $this->numeroCompra = $stdTCE->numero;
        $this->anoCompra = $stdTCE->ano;
        //$this->numeroProcesso = $vocontratoinfo->formatarCodigoAnoComplemento($vopl->cd, $vopl->ano, dominioModalidadeProcLicitatorio::getDescricao($vopl->cdModalidade));
        $this->numeroProcesso = $vocontratoinfo->procLicitatorio; //($vopl->cd, $vopl->ano, dominioModalidadeProcLicitatorio::getDescricao($vopl->cdModalidade));
        $this->objetoCompra = $stdTCE->objetoConformeEdital;
        $arraytemp = isARPValida($vocontratoinfo->voarp);
        $temATA = $arraytemp[0];
        $this->srp = $temATA;
        if($temATA){
            throw new excecaoGenerica("ATENÇÃO AO IMPACTO que uma contratação SRP gera no PNCP.<br>Valide com a gestão essa informação e repita a operação.", 0, null, $vocontratoinfo);
        }
        //throw new excecaoGenerica("CALMA VALIDAR ANTES se tratar de SRP : " . toString($this->srp), 0, null, $vocontratoinfo);
        
        $arrayErro = $arraytemp[1];
        if(!isColecaoVazia($arrayErro)){
            throw new excecaoGenerica("Erro ao consultar dados ARP: " . toString($arrayErro), 0, null, $vocontratoinfo);
        }
        //pega do econti
        
        $lotes = $stdTCE->stdClassResultadoContratacao->lotes;
        if(isColecaoVazia($lotes)){
            throw new excecaoGenerica("Não encontrados lotes na contratação TCE: " . toString($arrayErro), 0, null, $vocontratoinfo);
        }
        
        /**
         * ATENCAO AQUI PRA CORRIGIR O CRITERIOJULGAMENTO DO ITEM
         * @var stdClassConformidade $stdconsulta
         */
        /*$stdconsulta = new stdClassConformidade(null);
        $stdconsulta->modalidadeId = $this->modalidadeId;
        $modalideCriterioJultamento = consultarConformidadeModalidadeCriterioJulgamento($stdconsulta);
        //pega o primeiro item considerando que as info buscadas sao iguais em todos
        $stdconsulta = $modalideCriterioJultamento[0]; */      
                
        foreach ($lotes as $stdClassLote){
            $itens = $stdClassLote->itens;
            if(isColecaoSemQualquerValor($itens)){
                throw new excecaoGenerica("Não encontrados itens para o lote '".$stdClassLote->id."' na contratação TCE: " . toString($arrayErro), 0, null, $vocontratoinfo);
            }
            foreach ($itens as $stdClassItem){
                $stdItemPNCP = new stdClassItemPNCP($stdClassItem);
                $stdItemPNCP->criterioJulgamentoId = $criteriojulgamentoId;
                $this->itensCompra[] = $stdItemPNCP;
            }
        }
        
        //varDumpAdmin($this->tipoInstrumentoConvocatorioId . " " . $this->modalidadeId . " " . $this->amparoLegalId);
        
        //$this->itensCompra = array($stdItemPNCP);
                        
        /*if(acessoPNCP::isServidorProducao()){
            throw new excecaoErroPublicacaoSistemasExternos($this->funcao, "REVISE OS VALORES INCLUIDOS ESTATICAMENTE");
        }*/
    }
}

class stdClassItemPNCP extends stdClassPublicacaoPNCP{
    static $nmSTD = "stdClassItemPNCP";
    
    public $numeroItem;
    public $materialOuServico;
    public $criterioJulgamentoId = 7;
    public $tipoBeneficioId;
    public $incentivoProdutivoBasico=false;
    public $quantidade;
    public $descricao;
    public $unidadeMedida;
    public $orcamentoSigiloso=false;
    public $valorUnitarioEstimado;
    public $valorTotal;
    public $itemCategoriaId;
    public $aplicabilidadeMargemPreferenciaNormal = false;
    public $aplicabilidadeMargemPreferenciaAdicional = false;
    public $catalogoId;
    public $categoriaItemCatalogoId;
    public $catalogoCodigoItem;
    public $informacaoComplementar;
    
    public stdClassItemPNCPResultado $stdClassResultado;
    
    function __construct($ret) {
        parent::__construct($ret);
        $this->atualizaStdClassPNCP($ret);
        $this->stdClassResultado = new stdClassItemPNCPResultado($ret);
    }    
    
    /**
     * 
     * @param stdClassItemResultadoContratacaoTCE $stdTCE
     */
    function atualizaStdClassPNCP($stdTCE){
        $this->numeroItem = $stdTCE->numero;
        $this->materialOuServico = $stdTCE->materialServico;        
        $this->tipoBeneficioId = $stdTCE->tipoBeneficio;
        $this->quantidade = $stdTCE->quantidade;
        $this->descricao = $stdTCE->descricaoItem;
        $this->unidadeMedida = $stdTCE->unidadeMedida;
        $this->valorUnitarioEstimado = $stdTCE->valorUnitario;
        $this->valorTotal = $stdTCE->valorTotal;
        //catalogo comentado pois ocorria erro no PNCP
        //$this->catalogoCodigoItem = $stdTCE->codigoReferencia;
        $this->informacaoComplementar = "Item importado do Remessa TCE";        
    }    
}

class stdClassItemPNCPResultado extends stdClassPublicacaoPNCP{
    static $nmSTD = "stdClassItemPNCPResultado";
    
    public int $quantidadeHomologada;
    public float $valorUnitarioHomologado;
    public float $valorTotalHomologado;
    public ?int $percentualDesconto = null;
    public string $tipoPessoaId;
    public string $niFornecedor; // Tipado como string para preservar CNPJ/CPF com zeros à esquerda
    public string $nomeRazaoSocialFornecedor;
    public int $porteFornecedorId;
    public int $naturezaJuridicaId;
    public string $codigoPais;
    public bool $indicadorSubcontratacao;
    public int $ordemClassificacaoSrp;
    public string $dataResultado;
    public bool $aplicacaoMargemPreferencia;
    public int $amparoLegalMargemPreferenciaId;
    public string $paisOrigemProdutoServicoId;
    public bool $aplicacaoBeneficioMeEpp;
    public bool $aplicacaoCriterioDesempate;
    public int $amparoLegalCriterioDesempateId;
    public string $simboloMoedaEstrangeira;
    public string $dataCotacaoMoedaEstrangeira;
    public string $timezoneCotacaoMoedaEstrangeira;
    public float $valorNominalMoedaEstrangeira;
    
    function __construct($ret) {
        parent::__construct($ret);
        $this->atualizaStdClassPNCP($ret);
    }
    
    /**
     *
     * @param stdClassItemResultadoContratacaoTCE $stdTCE
     */
    function atualizaStdClassPNCP($stdTCE){
        $this->quantidadeHomologada = $stdTCE->quantidadeHomologada;
        $this->valorUnitarioHomologado = $stdTCE->valorUnitarioHomologado;
        $this->valorTotalHomologado = $stdTCE->valorTotalHomologado;
        $this->percentualDesconto = $stdTCE->percentualHomologado;
        $this->tipoPessoaId = $stdTCE->tipoPessoa;
        $this->niFornecedor = $stdTCE->niFornecedor;
        //$this->nomeRazaoSocialFornecedor = $stdTCE->foiFornecedor;
    }
}

class stdClassConformidade extends stdClassArray{
    public $tipoInstrumentoConvocatorioId;
    public $modalidadeId;
    public $amparoLegalId;
    public $criterioJulgamentoId;
    
    public $amparoLegal;
    public $modalidade;
    public $tipoInstrumentoConvocatorio;
    public $criterioJulgamento;
    
    function __construct($ret) {
        parent::__construct($ret);
        $this->amparoLegal = new stdClassArray($this->amparoLegal);
        $modalidade = $this->modalidade;
        if($modalidade == null){
            //modalidade de contratacao vem quando a conformidade eh de modalidade x criterio julgamento
            $modalidade = $this->modalidadeContratacao;
        }
        
        $this->modalidade = new stdClassArray($modalidade);
        $this->tipoInstrumentoConvocatorio = new stdClassArray($this->tipoInstrumentoConvocatorio);
        $this->criterioJulgamento = new stdClassArray($this->criterioJulgamento);
    }    
}



?>