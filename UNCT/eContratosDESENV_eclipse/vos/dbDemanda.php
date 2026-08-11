<?php
include_once (caminho_lib . "dbprocesso.obj.php");
include_once (caminho_funcoes . "registro_livro/biblioteca_htmlRegistro.php");
include_once ("vocontrato.php");
include_once ("voMensageria.php");

class dbDemanda extends dbprocesso {
    static $FLAG_PRINTAR_SQL = false;
    static $FATOR_CORRECAO_ASSESSOR = "1.4";
    
    function consultarPorChaveTelaColecaoContrato($vo, $isHistorico=false) {
        return $this->consultarPorChaveTelaColecaoContratoRegistro($vo, $isHistorico)[0];
    }
    
    /**
     *
     * @param voDemanda $vo
     * @param boolean $isHistorico
     * @return void[]|string[]|array[]
     */
    function consultarPorChaveTelaColecaoContratoRegistro($vo, $isHistorico) {
        try {
            $registro = $this->consultarPorChaveTelaJoinContrato ( $vo, $isHistorico, true );
            $vo->getDadosBanco ( $registro );
        } catch ( excecaoMaisDeUmRegistroRetornado $ex ) {
            $colecao = $this->consultarPorChaveTelaJoinContrato ( $vo, $isHistorico, false );
            // pega os dados do vo que vao ser iguais para qualquer registro.
            $registro = $colecao [0];
            $vo->getDadosBanco ( $registro );
            $colecaoContrato = $this->consultarDemandaContrato ( $vo );
            $vo->setColecaoContratoRegistroBanco ( $colecaoContrato );
            
            $registro [voDemanda::$ID_REQ_ColecaoContrato] = $colecaoContrato;
        }
        
        return array (
                $vo,
                $registro
        );
    }
    function consultarPorChaveTelaJoinContrato($vo, $isHistorico, $isConsultaPorChave, $isTrazerMaisDadosContrato = false) {
        //static::$FLAG_PRINTAR_SQL = true;
        $nmTabela = $vo->getNmTabelaEntidade ( $isHistorico );
        $nmTabelaContrato = vocontrato::getNmTabelaStatic ( false );
        $nmTabelaDemandaContrato = voDemandaContrato::getNmTabelaStatic ( false );
        $nmTabelaDemandaProcLic = voDemandaPL::getNmTabelaStatic ( false );
        $nmTabelaDemandaSolicCompra = voDemandaSolicCompra::getNmTabelaStatic ( false );
        $nmTabelaSolicCompra = voSolicCompra::getNmTabelaStatic ( false );
        $nmTabelaProcLic = voProcLicitatorio::getNmTabelaStatic ( false );
        $nmTabelaPA = voPA::getNmTabelaStatic ( false );
        $nmTabelaPessoa = vopessoa::getNmTabelaStatic ( false );
        $nmTabelaTramitacao = voDemandaTramitacao::getNmTabela ();
        $nmTabelaContratoInfo = voContratoInfo::getNmTabelaStatic ( false );
        $nmTabelaPessoaGestor = filtroManterContratoInfo::$NmTabelaPessoaGestor;
        // $nmTabelaPAAP = voPA::getNmTabelaStatic ( false );
        $nmTabelaContratadaPAAP = filtroManterDemanda::$NM_TABELA_CONTRATADA_PAAP;
        $nmTabelaNumContratoEmpenho = filtroManterContrato::$NM_TAB_CONTRATO_EMPENHO;
        $nmColContratoEmpenho = vocontrato::$nmAtrNumEmpenhoContrato;
        
        $arrayatribempenhos [] = filtroManterContratoEmpenho::$NmColVlEmpenhos;
        $arrayatribempenhos [] = $nmColContratoEmpenho;
        
        $arrayColunasRetornadas = array (
                $nmTabela . ".*",
                $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrAnoContrato,
                $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrTipoContrato,
                $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrCdContrato,
                $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrCdEspecieContrato,
                $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrSqEspecieContrato,
                $nmTabelaContrato . "." . vocontrato::$nmAtrSqContrato,
                $nmTabelaContrato . "." . vocontrato::$nmAtrDtAssinaturaContrato,
                $nmTabelaContrato . "." . vocontrato::$nmAtrVlMensalContrato,
                $nmTabelaContrato . "." . vocontrato::$nmAtrVlGlobalContrato,
                $nmTabelaContrato . "." . vocontrato::$nmAtrDtVigenciaInicialContrato,
                $nmTabelaContrato . "." . vocontrato::$nmAtrDtVigenciaFinalContrato,
                $nmTabelaContrato . "." . vocontrato::$nmAtrInCaracteristicas,
                $nmTabelaContrato . "." . vocontrato::$nmAtrProcessoLicContrato,
                $nmTabelaContrato . "." . vocontrato::$nmAtrCdModalidadeProcessoLicContrato,
                $nmTabelaContrato . "." . vocontrato::$nmAtrInPGEModeloPadrao,
                $nmTabelaContrato . "." . vocontrato::$nmAtrCdPessoaContratada,
                $nmTabelaContrato . "." . vocontrato::$nmAtrIdRemessaTCE,
                getSQLCOALESCE ( $arrayatribempenhos, $nmColContratoEmpenho ),
                $nmTabelaContratoInfo . "." . voContratoInfo::$nmAtrInTemGarantia,
                $nmTabelaContratoInfo . "." . voContratoInfo::$nmAtrCdRegramentoPL,
                $nmTabelaPessoa . "." . vopessoa::$nmAtrDoc,
                
                $nmTabelaSolicCompra . "." . voSolicCompra::$nmAtrCd,
                $nmTabelaSolicCompra . "." . voSolicCompra::$nmAtrAno,
                $nmTabelaSolicCompra . "." . voSolicCompra::$nmAtrUG,
                $nmTabelaSolicCompra . "." . voSolicCompra::$nmAtrTipo,
                $nmTabelaSolicCompra . "." . voSolicCompra::$nmAtrObjeto,
                
                getSQLCOALESCE ( array (
                        $nmTabelaDemandaProcLic . "." . voDemandaPL::$nmAtrCdProcLic,
                        vocontrato::$nmAtrCdProcessoLicContrato
                ), voProcLicitatorio::$nmAtrCd ),
                getSQLCOALESCE ( array (
                        $nmTabelaDemandaProcLic . "." . voDemandaPL::$nmAtrAnoProcLic,
                        vocontrato::$nmAtrAnoProcessoLicContrato
                ), voProcLicitatorio::$nmAtrAno ),
                getSQLCOALESCE ( array (
                        $nmTabelaDemandaProcLic . "." . voDemandaPL::$nmAtrCdModalidadeProcLic,
                        vocontrato::$nmAtrCdModalidadeProcessoLicContrato
                ), voProcLicitatorio::$nmAtrCdModalidade ),
                /*$nmTabelaDemandaProcLic . "." . voProcLicitatorio::$nmAtrCd,
                 $nmTabelaDemandaProcLic . "." . voProcLicitatorio::$nmAtrAno,
                 $nmTabelaDemandaProcLic . "." . voProcLicitatorio::$nmAtrCdModalidade,*/
                $nmTabelaProcLic . "." . voProcLicitatorio::$nmAtrNumModalidade,
                $nmTabelaProcLic . "." . voProcLicitatorio::$nmAtrObjeto,
                $nmTabelaProcLic . "." . voProcLicitatorio::$nmAtrCdPregoeiro,
                $nmTabelaProcLic . "." . voProcLicitatorio::$nmAtrCdCPL,
                getSQLNmContratada ( true, true, vocontrato::$nmAtrContratadaContrato ),
                static::getSQLAtributoCdSetorAtualDemanda($nmTabela, $nmTabelaTramitacao),
                getSQLCASEIsNULL(filtroManterGestor::$NmColEmailOrgaoPai
                        , "$nmTabelaPessoaGestor." . vopessoa::$nmAtrEmail
                        , getSQLConcatenar("$nmTabelaPessoaGestor." . vopessoa::$nmAtrEmail
                                ,filtroManterGestor::$NmColEmailOrgaoPai
                                , ";"), filtroManterContratoInfo::$NmColEmailGestor)
                
        );
        
        $pArrayColunasExtrasNmContratada = array (
                "$nmTabelaContratadaPAAP." . vopessoa::$nmAtrNome
        );
        $arrayColunasRetornadas [] = getSQLNmContratadaArray ( $pArrayColunasExtrasNmContratada );
        
        if ($isTrazerMaisDadosContrato) {
            $arrayColunasRetornadas [] = $nmTabelaContrato . "." . vocontrato::$nmAtrObjetoContrato;
        }
        
        $atributosGroup = voDemandaTramitacao::$nmAtrCd . "," . voDemandaTramitacao::$nmAtrAno;
        // o proximo join eh p pegar a ultima tramitacao apenas, se houver
        $queryJoin = "";
        $queryJoin .= "\n LEFT JOIN (";
        $queryJoin .= " SELECT MAX(" . voDemandaTramitacao::$nmAtrSq . ") AS " . voDemandaTramitacao::$nmAtrSq . "," . $atributosGroup . " FROM " . $nmTabelaTramitacao . " GROUP BY " . $atributosGroup;
        $queryJoin .= ") TABELA_MAX";
        $queryJoin .= "\n ON " . $nmTabela . "." . voDemandaTramitacao::$nmAtrAno . " = TABELA_MAX." . voDemandaTramitacao::$nmAtrAno;
        $queryJoin .= "\n AND " . $nmTabela . "." . voDemandaTramitacao::$nmAtrCd . " = TABELA_MAX." . voDemandaTramitacao::$nmAtrCd;
        
        $queryJoin .= "\n LEFT JOIN " . $nmTabelaTramitacao;
        $queryJoin .= "\n ON " . $nmTabela . "." . voDemanda::$nmAtrAno . " = " . $nmTabelaTramitacao . "." . voDemandaTramitacao::$nmAtrAno;
        $queryJoin .= "\n AND " . $nmTabela . "." . voDemanda::$nmAtrCd . " = " . $nmTabelaTramitacao . "." . voDemandaTramitacao::$nmAtrCd;
        $queryJoin .= "\n AND " . "TABELA_MAX." . voDemandaTramitacao::$nmAtrSq . " = " . $nmTabelaTramitacao . "." . voDemandaTramitacao::$nmAtrSq;
        
        $queryJoin .= "\n LEFT JOIN " . $nmTabelaDemandaContrato;
        $queryJoin .= "\n ON ";
        $queryJoin .= $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrAnoDemanda . "=" . $nmTabela . "." . voDemanda::$nmAtrAno;
        $queryJoin .= "\n AND " . $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrCdDemanda . "=" . $nmTabela . "." . voDemanda::$nmAtrCd;
        
        $queryJoin .= "\n LEFT JOIN " . $nmTabelaContrato;
        $queryJoin .= "\n ON ";
        $queryJoin .= $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrAnoContrato . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrAnoContrato;
        $queryJoin .= "\n AND ";
        $queryJoin .= $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrTipoContrato . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrTipoContrato;
        $queryJoin .= "\n AND ";
        $queryJoin .= $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrCdContrato . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrCdContrato;
        $queryJoin .= "\n AND ";
        $queryJoin .= $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrCdEspecieContrato . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrCdEspecieContrato;
        $queryJoin .= "\n AND ";
        $queryJoin .= $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrSqEspecieContrato . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrSqEspecieContrato;
        $queryJoin .= "\n AND ";
        $queryJoin .= "$nmTabelaContrato." . vocontrato::$nmAtrInDesativado . "= 'N'";
        
        $queryJoin .= "\n LEFT JOIN " . $nmTabelaContratoInfo;
        $queryJoin .= "\n ON ";
        $queryJoin .= $nmTabelaContratoInfo . "." . voDemandaContrato::$nmAtrAnoContrato . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrAnoContrato;
        $queryJoin .= "\n AND ";
        $queryJoin .= $nmTabelaContratoInfo . "." . voDemandaContrato::$nmAtrTipoContrato . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrTipoContrato;
        $queryJoin .= "\n AND ";
        $queryJoin .= $nmTabelaContratoInfo . "." . voDemandaContrato::$nmAtrCdContrato . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrCdContrato;
        $queryJoin .= "\n AND ";
        $queryJoin .= $nmTabelaContratoInfo . "." . voDemandaContrato::$nmAtrInDesativado . "= 'N'";
        
        $queryJoin .= dbContratoEmpenho::getSQLJoinTabelaContratoComEmpenho ( $nmTabelaContrato, $nmTabelaNumContratoEmpenho );
        
        $queryJoin .= "\n LEFT JOIN " . $nmTabelaDemandaProcLic;
        $queryJoin .= "\n ON ";
        $queryJoin .= $nmTabelaDemandaProcLic . "." . voDemandaPL::$nmAtrAnoDemanda . "=" . $nmTabela . "." . voDemanda::$nmAtrAno;
        $queryJoin .= "\n AND " . $nmTabelaDemandaProcLic . "." . voDemandaPL::$nmAtrCdDemanda . "=" . $nmTabela . "." . voDemanda::$nmAtrCd;
        
        $queryJoin .= "\n LEFT JOIN " . $nmTabelaProcLic;
        $queryJoin .= "\n ON ";
        $queryJoin .= $nmTabelaDemandaProcLic . "." . voDemandaPL::$nmAtrAnoProcLic . "=" . $nmTabelaProcLic . "." . voProcLicitatorio::$nmAtrAno;
        $queryJoin .= "\n AND " . $nmTabelaDemandaProcLic . "." . voDemandaPL::$nmAtrCdProcLic . "=" . $nmTabelaProcLic . "." . voProcLicitatorio::$nmAtrCd;
        $queryJoin .= "\n AND " . $nmTabelaDemandaProcLic . "." . voDemandaPL::$nmAtrCdModalidadeProcLic . "=" . $nmTabelaProcLic . "." . voProcLicitatorio::$nmAtrCdModalidade;
        $queryJoin .= "\n AND " . $nmTabelaDemandaProcLic . "." . voDemandaPL::$nmAtrCdCPL . "=" . $nmTabelaProcLic . "." . voProcLicitatorio::$nmAtrCdCPL;
        
        // SOLIC COMPRA
        $queryJoin .= "\n LEFT JOIN " . $nmTabelaDemandaSolicCompra;
        $queryJoin .= "\n ON ";
        $queryJoin .= $nmTabelaDemandaSolicCompra . "." . voDemandaSolicCompra::$nmAtrAnoDemanda . "=" . $nmTabela . "." . voDemanda::$nmAtrAno;
        $queryJoin .= "\n AND " . $nmTabelaDemandaSolicCompra . "." . voDemandaSolicCompra::$nmAtrCdDemanda . "=" . $nmTabela . "." . voDemanda::$nmAtrCd;
        
        $queryJoin .= "\n LEFT JOIN " . $nmTabelaSolicCompra;
        $queryJoin .= "\n ON ";
        $queryJoin .= $nmTabelaDemandaSolicCompra . "." . voDemandaSolicCompra::$nmAtrAnoSolicCompra . "=" . $nmTabelaSolicCompra . "." . voSolicCompra::$nmAtrAno;
        $queryJoin .= "\n AND " . $nmTabelaDemandaSolicCompra . "." . voDemandaSolicCompra::$nmAtrCdSolicCompra . "=" . $nmTabelaSolicCompra . "." . voSolicCompra::$nmAtrCd;
        // $queryJoin .= "\n AND " . $nmTabelaDemandaSolicCompra . "." . voDemandaSolicCompra::$nmAtrInDesativado . "='N'";
        
        $queryJoin .= "\n LEFT JOIN " . $nmTabelaPA;
        $queryJoin .= "\n ON ";
        $queryJoin .= $nmTabelaPA . "." . voPA::$nmAtrAnoDemanda . "=" . $nmTabela . "." . voDemanda::$nmAtrAno;
        $queryJoin .= "\n AND " . $nmTabelaPA . "." . voPA::$nmAtrCdDemanda . "=" . $nmTabela . "." . voDemanda::$nmAtrCd;
        
        // o join com group by é para o caso de haver 2 ou mais empresas para o mesmo doc (O QUE NAO PODE ACONTECER)
        $groupbyPessoaPAAPDOC = vopessoa::$nmAtrDoc;
        $queryJoin .= "\n LEFT JOIN (select * from $nmTabelaPessoa group by $groupbyPessoaPAAPDOC) $nmTabelaContratadaPAAP ";
        $queryJoin .= "\n ON ";
        $queryJoin .= $nmTabelaContratadaPAAP . "." . vopessoa::$nmAtrDoc . "=" . $nmTabelaPA . "." . voPA::$nmAtrNumDocImputada;
        $queryJoin .= "\n AND ";
        $queryJoin .= $nmTabelaContratadaPAAP . "." . vopessoa::$nmAtrInDesativado . "= 'N'";
        
        $queryJoin .= "\n LEFT JOIN " . $nmTabelaPessoa;
        $queryJoin .= "\n ON ";
        $queryJoin .= $nmTabelaPessoa . "." . vopessoa::$nmAtrCd . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrCdPessoaContratada;
        
        $queryJoin .= dbContratoInfo::getJoinTabelaPessoaGestao($nmTabelaContratoInfo, $nmTabelaPessoaGestor, voContratoInfo::$nmAtrCdPessoaGestor);
        
        /*
         * $queryJoin .= "\n LEFT JOIN " . $nmTabelaPAAP;
         * $queryJoin .= "\n ON ";
         * $queryJoin .= $nmTabelaPAAP . "." . voPA::$nmAtrCdDemanda. "=" . $nmTabela . "." . voDemanda::$nmAtrCd;
         * $queryJoin .= "\n AND ";
         * $queryJoin .= $nmTabelaPAAP . "." . voPA::$nmAtrAnoDemanda . "=" . $nmTabela . "." . voDemanda::$nmAtrAno;
         */
        
        $colecao = $this->consultarPorChaveMontandoQuery ( $vo, $arrayColunasRetornadas, $queryJoin, $isHistorico, $isConsultaPorChave );
        return $colecao;
    }
    
    /**
     * para metodo exportarplanilha
     *
     * @param filtroManterDemanda $filtro
     * @return void|string
     */
    function consultarTelaConsultaFiltro($filtro) { 
        //static::$FLAG_PRINTAR_SQL = true;
        return $this->consultarTelaConsulta ( new voDemanda (), $filtro );
    }
    
    /**
     *
     * @param filtroManter|filtroManterDemanda $filtro
     * @return void|string|array
     */
    function consultarDemandasAReceber($filtro) {
        //static::$FLAG_PRINTAR_SQL = true;
        
        $nmTabelaWPUsersUNCT = filtroManterDemanda::$NM_TABELA_USUARIO_UNCT;
        $vo = $filtro->voPrincipal;
        if( $vo == null){
            $vo = new voDemanda();
            $filtro->voPrincipal = $vo;
        }
        $isHistorico = ("S" == $filtro->cdHistorico);
        $nmTabela = $vo->getNmTabelaEntidade($isHistorico);
        $nmTabelaDemandaContrato = voDemandaContrato::getNmTabela();
        $nmTabelaContrato = vocontrato::getNmTabela();
        $nmTabelaTramitacao = voDemandaTramitacao::getNmTabela();
        $nmTabelaMAXTramitacao = "nmTabelaMAXTramitacao";
        
        $arrayColunasRetornadas = array (
                "COUNT(*) AS " . filtroManterDemanda::$NmColQtdDemandas,
                static::getSQLAtributoCdSetorAtualDemanda($nmTabela, $nmTabelaTramitacao),
                "$nmTabela.*",
                "$nmTabelaDemandaContrato.*",
                "$nmTabelaContrato." . vocontrato::$nmAtrInCaracteristicas,
                "$nmTabelaWPUsersUNCT." . vousuario::$nmAtrName . " AS " . filtroManterDemanda::$NM_COL_NOME_RESP_UNCT,
        );
        
        $atributosGroup = voDemandaTramitacao::$nmAtrCd . "," . voDemandaTramitacao::$nmAtrAno;
        // o proximo join eh p pegar a ultima tramitacao apenas, se houver
        $queryJoin = "";
        $queryJoin .= "\n LEFT JOIN (";
        $queryJoin .= " SELECT MAX(" . voDemandaTramitacao::$nmAtrSq . ") AS " . voDemandaTramitacao::$nmAtrSq . "," . $atributosGroup . " FROM " . $nmTabelaTramitacao . " GROUP BY " . $atributosGroup;
        $queryJoin .= ") $nmTabelaMAXTramitacao";
        $queryJoin .= "\n ON " . $nmTabela . "." . voDemandaTramitacao::$nmAtrAno . " = $nmTabelaMAXTramitacao." . voDemandaTramitacao::$nmAtrAno;
        $queryJoin .= "\n AND " . $nmTabela . "." . voDemandaTramitacao::$nmAtrCd . " = $nmTabelaMAXTramitacao." . voDemandaTramitacao::$nmAtrCd;
        
        // agora pega dos dados da ultima tramitacao, se houver
        $queryJoin .= "\n LEFT JOIN ";
        $queryJoin .= $nmTabelaTramitacao;
        $queryJoin .= "\n ON " . $nmTabelaTramitacao . "." . voDemandaTramitacao::$nmAtrAno . " = $nmTabelaMAXTramitacao." . voDemandaTramitacao::$nmAtrAno;
        $queryJoin .= "\n AND " . $nmTabelaTramitacao . "." . voDemandaTramitacao::$nmAtrCd . " = $nmTabelaMAXTramitacao." . voDemandaTramitacao::$nmAtrCd;
        $queryJoin .= "\n AND " . $nmTabelaTramitacao . "." . voDemandaTramitacao::$nmAtrSq . " = $nmTabelaMAXTramitacao." . voDemandaTramitacao::$nmAtrSq;
        
        $queryJoin .= "\n LEFT JOIN ";
        $queryJoin .= $nmTabelaDemandaContrato;
        $queryJoin .= "\n ON " . $nmTabela . "." . voDemanda::$nmAtrAno . " = " . $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrAnoDemanda;
        $queryJoin .= "\n AND " . $nmTabela . "." . voDemanda::$nmAtrCd . " = " . $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrCdDemanda;
        
        $queryJoin .= "\n LEFT JOIN ";
        $queryJoin .= $nmTabelaContrato;
        $queryJoin .= "\n ON " . $nmTabelaContrato . "." . vocontrato::$nmAtrAnoContrato . " = " . $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrAnoContrato;
        $queryJoin .= "\n AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrCdContrato . " = " . $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrCdContrato;
        $queryJoin .= "\n AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrTipoContrato . " = " . $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrTipoContrato;
        $queryJoin .= "\n AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrCdEspecieContrato . " = " . $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrCdEspecieContrato;
        $queryJoin .= "\n AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrSqEspecieContrato . " = " . $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrSqEspecieContrato;
        $queryJoin .= "\n AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrInDesativado . " = 'N'";
        
        // pega o usuario responsavel da UNCT
        $tabelaUsuario = dbUsuarioInfo::getSelectUsuarioInfo ();
        $queryJoin .= "\n LEFT JOIN ($tabelaUsuario) $nmTabelaWPUsersUNCT ";
        $queryJoin .= "\n ON ";
        $queryJoin .= $nmTabela . "." . voDemanda::$nmAtrCdPessoaRespUNCT . "=" . $nmTabelaWPUsersUNCT . "." . vousuario::$nmAtrID;
        
        
        $filtro->groupby = voDemanda::$nmAtrProtocolo;
        
        
        return parent::consultarMontandoQueryTelaConsulta ( $vo, $filtro, $arrayColunasRetornadas, $queryJoin );
    }
    
    /**
     * consulta da tela de demanda
     *
     * {@inheritdoc}
     *
     * @see dbprocesso::consultarTelaConsulta()
     */
    function consultarTelaConsulta($vo, $filtro, $ignorar=null) {
        //static::$FLAG_PRINTAR_SQL = true;
        $isHistorico = $filtro->isHistorico;
        $nmTabela = $vo->getNmTabelaEntidade ( $isHistorico );
        $nmTabelaTramitacao = voDemandaTramitacao::getNmTabela ();
        $nmTabelaMAXTramitacao = "TABELA_TRAM_MAX";
        $nmTabelaDemandaContrato = voDemandaContrato::getNmTabela ();
        $nmTabelaDadosContratoDemanda = filtroManterDemanda::$NM_TABELA_DADOS_CONTRATO_DEMANDA;
        $nmTabelaDemandaProcLic = voDemandaPL::getNmTabelaStatic ( false );
        $nmTabelaProcLic = voProcLicitatorio::getNmTabelaStatic ( false );
        $nmTabelaContrato = vocontrato::getNmTabelaStatic ( false );
        $nmTabelaDADOSContratoATUAL = filtroManterDemanda::$NM_TABELA_DADOS_CONTRATO_ATUAL;
        $nmTabelaContratoInfo = voContratoInfo::getNmTabelaStatic ( false );
        
        $nmTabelaPessoaContrato = $nmTabelaPessoa = vopessoa::getNmTabelaStatic ( false );
        $nmTabelaPA = voPA::getNmTabelaStatic ( false );
        $nmTabelaSolicCompra = voSolicCompra::getNmTabela ();
        $nmTabelaDemandaSolicCompra = voDemandaSolicCompra::getNmTabela ();
        $nmTabelaContratadaPAAP = filtroManterDemanda::$NM_TABELA_CONTRATADA_PAAP;
        $nmTabelaARP = voARP::getNmTabelaStatic ( false );
        
        $cdSetorAtual = $filtro->vodemanda->cdSetorDestino;
        $isSetorAtualSelecionado = $filtro->isSetorAtualSelecionado ();
        $nmTabelaMINDestinoTramitacao = "TABELA_MIN_TRAMDESTINO";
        $nmTabelaDestinoTramitacao = "TABELA_DESTINO_TRAM";
        $nmTabelaWPUsersUNCT = filtroManterDemanda::$NM_TABELA_USUARIO_UNCT;
        $nmTabelaWPUsersRevisor = filtroManterDemanda::$NM_TABELA_USUARIO_REVISOR;
        $nmTabelaWPUsersApoio = filtroManterDemanda::$NM_TABELA_USUARIO_APOIO;
        $nmTabelaWPUsersMAXTramitacao = filtroManterDemanda::$NM_TABELA_USUARIO_MAXTRAMITACAO;
        
        // pega o usuario responsavel da UNCT
        $tabelaUsuario = dbUsuarioInfo::getSelectUsuarioInfo ();        
        
        $colunaUsuHistorico = "";
        
        if ($isHistorico) {
            $colunaUsuHistorico = static::$nmTabelaUsuarioOperacao . "." . vousuario::$nmAtrName . "  AS " . voDemanda::$nmAtrNmUsuarioOperacao;
        }
        
        // para nao dar pau caso seja des-selecionado
        if ($isSetorAtualSelecionado) {
            $colunaDtReferenciaSetorAtual = "$nmTabelaDestinoTramitacao." . voDemandaTramitacao::$nmAtrDtReferencia . "  AS " . filtroManterDemanda::$NmColDtReferenciaSetorAtual;
        } else if ($filtro->cdAtrOrdenacao == filtroManterDemanda::$NmColDtReferenciaSetorAtual) {
            $filtro->cdAtrOrdenacao = "";
        }
        $dhUltimaMov = filtroConsultarDemandaGestao::getSQLDataUltimaMovimentacao ( $nmTabelaTramitacao, $nmTabela );
        $dtreferencia = filtroConsultarDemandaGestao::getSQLDataBaseTempoVida ( $nmTabela );
        
        // mostra a data do contrato da demanda que venceu ou vencera
        $atributoDataLimiteDemandaContratoAVencer = filtroManterDemanda::getNmAtributosDataACompararDemandasContratoAVencer ();
        $atributoDataLimiteDemandaContratoAVencer = getSQLCOALESCE ( $atributoDataLimiteDemandaContratoAVencer, filtroManterDemanda::$NmColDtLimiteContratoAVencer );
        
        // primeiro tenta o inicio de vigencia do termo da demanda
        // se for nulo, pega o fim de vigencia do termo mais atual
        $arrayDataVigenciaDemanda [] = "$nmTabelaDadosContratoDemanda." . vocontrato::$nmAtrDtVigenciaInicialContrato;
        $arrayDataVigenciaDemanda [] = "$nmTabelaContrato." . vocontrato::$nmAtrDtVigenciaFinalContrato;
        $nmAtributoDtVigenciaDemanda = getSQLCOALESCE ( $arrayDataVigenciaDemanda, filtroManterDemanda::$NmColDtVigenciaReferenciaContratoDemanda );
        
        $arrayAtributossetordestino [] = "$nmTabelaTramitacao." . voDemandaTramitacao::$nmAtrCdSetorDestino;
        $arrayAtributossetordestino [] = "$nmTabela." . voDemanda::$nmAtrCdSetor;
        $nmAtributoSetorDestino = getSQLCOALESCE ( $arrayAtributossetordestino );
        
        $arrayColunasRetornadas = array (
                $nmTabela . ".*",
                "COUNT(*)  AS " . filtroManterDemanda::$NmColQtdContratos,
                static::$nmTabelaUsuarioInclusao . "." . vousuario::$nmAtrName . "  AS " . voDemanda::$nmAtrNmUsuarioInclusao,
                $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrAnoContrato,
                $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrTipoContrato,
                $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrCdContrato,
                $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrCdEspecieContrato,
                $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrSqEspecieContrato,
                $nmTabelaDadosContratoDemanda . "." . vocontrato::$nmAtrDtAssinaturaContrato,
                $nmTabelaContrato . "." . vocontrato::$nmAtrDtVigenciaInicialContrato,
                $nmTabelaContrato . "." . vocontrato::$nmAtrDtVigenciaFinalContrato,
                $nmTabelaContrato . "." . vocontrato::$nmAtrSqContrato,
                //$nmTabelaContrato . "." . vocontrato::$nmAtrCdPessoaContratada,
                $nmTabelaDadosContratoDemanda . "." . vocontrato::$nmAtrCdPessoaContratada,
                
                $nmAtributoDtVigenciaDemanda,
                
                $nmTabelaDadosContratoDemanda . "." . vocontrato::$nmAtrDhUltAlteracao,
                $nmTabelaDadosContratoDemanda . "." . vocontrato::$nmAtrNumEmpenhoContrato,
                $nmTabelaDadosContratoDemanda . "." . vocontrato::$nmAtrObjetoContrato,
                $nmTabelaDadosContratoDemanda . "." . vocontrato::$nmAtrVlGlobalContrato,
                $nmTabelaDadosContratoDemanda . "." . vocontrato::$nmAtrInCaracteristicas,
                //$nmTabelaDadosContratoDemanda . "." . voDocumento::$nmAtrCdDocSEI,
                
                $atributoDataLimiteDemandaContratoAVencer,
                $nmTabelaDemandaProcLic . "." . voDemandaPL::$nmAtrCdProcLic,
                $nmTabelaDemandaProcLic . "." . voDemandaPL::$nmAtrAnoProcLic,
                $nmTabelaDemandaProcLic . "." . voDemandaPL::$nmAtrCdModalidadeProcLic,
                $nmTabelaProcLic . "." . voProcLicitatorio::$nmAtrCdCPL,
                "$nmAtributoSetorDestino AS " . voDemandaTramitacao::$nmAtrCdSetorDestino,
                "$nmAtributoSetorDestino AS " . voDemandaTramitacao::$nmAtrCdSetorAtual,
                " $dhUltimaMov AS " . filtroManterDemanda::$NmColDhUltimaMovimentacao,
                $colunaUsuHistorico,
                $colunaDtReferenciaSetorAtual,
                filtroConsultarDemandaGestao::getSQLNuTempoUltimaTram ( $nmTabelaTramitacao, $nmTabela ) . " AS " . filtroManterDemanda::$NmColNuTempoUltimaTram,
                filtroConsultarDemandaGestao::getSQLNuTempoVida ( $nmTabela, $nmTabelaTramitacao ) . " AS " . filtroManterDemanda::$NmColNuTempoVida,
                
                "$nmTabelaSolicCompra." . voSolicCompra::$nmAtrCd,
                "$nmTabelaSolicCompra." . voSolicCompra::$nmAtrAno,
                "$nmTabelaSolicCompra." . voSolicCompra::$nmAtrUG,
                "$nmTabelaSolicCompra." . voSolicCompra::$nmAtrTipo,
                
                "$nmTabelaWPUsersUNCT." . vousuario::$nmAtrName . " AS " . filtroManterDemanda::$NM_COL_NOME_RESP_UNCT,
                "$nmTabelaWPUsersRevisor." . vousuario::$nmAtrName . " AS " . filtroManterDemanda::$NM_COL_NOME_REVISOR,
                "$nmTabelaWPUsersApoio." . vousuario::$nmAtrName . " AS " . filtroManterDemanda::$NM_COL_NOME_APOIO,
                getSQLConcatenar(getSQLConcatenar("UPPER($nmTabelaWPUsersMAXTramitacao.".vousuario::$nmAtrName.")", "': '"), "$nmTabelaTramitacao.".voDemandaTramitacao::$nmAtrTexto) . " AS " . filtroManterDemanda::$NmColULTIMO_DESPACHO,
                //"$nmTabelaTramitacao." . voDemandaTramitacao::$nmAtrTexto . " AS " . filtroManterDemanda::$NmColULTIMO_DESPACHO,
                
                voContratoInfo::$nmAtrCdRegramentoPL
        );
        
        $pArrayColunasExtrasNmContratada = array (
                "$nmTabelaContratadaPAAP." . vopessoa::$nmAtrNome
        );
        $arrayColunasRetornadas [] = getSQLNmContratadaArray ( $pArrayColunasExtrasNmContratada );
        
        // $filtro = new filtroManterDemanda();
        if (isAtributoValido ( $filtro->qtDiasLimiteAssinaturaPrazoProposta )) {
            $arrayColunasRetornadas [] = voContratoInfo::$nmAtrDtLimiteContratacao;
        }
        
        $atributosGroup = voDemandaTramitacao::$nmAtrCd . "," . voDemandaTramitacao::$nmAtrAno;
        
        // o proximo join eh p pegar a ultima tramitacao apenas, se houver
        $queryJoin = "";
        $queryJoin .= "\n LEFT JOIN (";
        $queryJoin .= " SELECT MAX(" . voDemandaTramitacao::$nmAtrSq . ") AS " . voDemandaTramitacao::$nmAtrSq . "," . $atributosGroup . " FROM " . $nmTabelaTramitacao . " GROUP BY " . $atributosGroup;
        $queryJoin .= ") $nmTabelaMAXTramitacao";
        $queryJoin .= "\n ON " . $nmTabela . "." . voDemandaTramitacao::$nmAtrAno . " = $nmTabelaMAXTramitacao." . voDemandaTramitacao::$nmAtrAno;
        $queryJoin .= "\n AND " . $nmTabela . "." . voDemandaTramitacao::$nmAtrCd . " = $nmTabelaMAXTramitacao." . voDemandaTramitacao::$nmAtrCd;
        
        // agora pega dos dados da ultima tramitacao, se houver
        $queryJoin .= "\n LEFT JOIN ";
        $queryJoin .= $nmTabelaTramitacao;
        $queryJoin .= "\n ON " . $nmTabelaTramitacao . "." . voDemandaTramitacao::$nmAtrAno . " = $nmTabelaMAXTramitacao." . voDemandaTramitacao::$nmAtrAno;
        $queryJoin .= "\n AND " . $nmTabelaTramitacao . "." . voDemandaTramitacao::$nmAtrCd . " = $nmTabelaMAXTramitacao." . voDemandaTramitacao::$nmAtrCd;
        $queryJoin .= "\n AND " . $nmTabelaTramitacao . "." . voDemandaTramitacao::$nmAtrSq . " = $nmTabelaMAXTramitacao." . voDemandaTramitacao::$nmAtrSq;
        
        $queryJoin .= "\n LEFT JOIN ($tabelaUsuario) $nmTabelaWPUsersMAXTramitacao ";
        $queryJoin .= "\n ON ";
        $queryJoin .= $nmTabelaTramitacao . "." . voDemandaTramitacao::$nmAtrCdUsuarioInclusao . "=" . $nmTabelaWPUsersMAXTramitacao . "." . vousuario::$nmAtrID;        
        
        $queryJoin .= "\n LEFT JOIN ";
        $queryJoin .= $nmTabelaDemandaContrato;
        $queryJoin .= "\n ON " . $nmTabela . "." . voDemanda::$nmAtrAno . " = " . $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrAnoDemanda;
        $queryJoin .= "\n AND " . $nmTabela . "." . voDemanda::$nmAtrCd . " = " . $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrCdDemanda;
        
        // o proximo join eh p pegar os dados do contrato relacionado a demanda
        $queryJoin .= "\n LEFT JOIN $nmTabelaContrato $nmTabelaDadosContratoDemanda ";
        $queryJoin .= "\n ON ";
        $queryJoin .= $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrAnoContrato . "=" . $nmTabelaDadosContratoDemanda . "." . vocontrato::$nmAtrAnoContrato;
        $queryJoin .= "\n AND ";
        $queryJoin .= $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrTipoContrato . "=" . $nmTabelaDadosContratoDemanda . "." . vocontrato::$nmAtrTipoContrato;
        $queryJoin .= "\n AND ";
        $queryJoin .= $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrCdContrato . "=" . $nmTabelaDadosContratoDemanda . "." . vocontrato::$nmAtrCdContrato;
        $queryJoin .= "\n AND ";
        $queryJoin .= $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrCdEspecieContrato . "=" . $nmTabelaDadosContratoDemanda . "." . vocontrato::$nmAtrCdEspecieContrato;
        $queryJoin .= "\n AND ";
        $queryJoin .= $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrSqEspecieContrato . "=" . $nmTabelaDadosContratoDemanda . "." . vocontrato::$nmAtrSqEspecieContrato;
        $queryJoin .= " AND $nmTabelaDadosContratoDemanda." . vocontrato::$nmAtrInDesativado . "='N'";
        //}
        
        // agora pega dos dados do MAX contrato
        // o proximo join eh p pegar o registro de contrato mais atual na planilha
        // faz o join apenas com os contratos de maximo sequencial (mais atual) e assinados
        $especiesinternas = getSQLStringFormatadaColecaoIN ( dominioEspeciesContrato::getColecaoTermosQuePodemAlterarVigencia (), true );
        $nmTabelaMAXContratoTEMP = $nmTabelaDADOSContratoATUAL;
        // "NM_TAB_MAX_CONTRATO_TEMP";
        $nmatribCdEspecieQueryInterna = vocontrato::$nmAtrCdEspecieContrato;
        $queryInternaContratoTAPermitido = "$nmatribCdEspecieQueryInterna IN ($especiesinternas)";
        // traz somente os assinados, salvo se for MATER, que ai traz de todo jeito
        $queryInternaContratoTAPermitido .= " AND (" . vocontrato::$nmAtrDtAssinaturaContrato . " IS NOT NULL OR " . vocontrato::$nmAtrCdEspecieContrato . "=" . getVarComoString ( dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER ) . ")";
        $arraycontratoatual = array (
                $nmTabelaDemandaContrato,
                $nmTabelaMAXContratoTEMP,
                " LEFT JOIN ",
                $queryInternaContratoTAPermitido,
                false,
                false,
                false
        );
        $sqlJoinTabelaContratoAtual = dbContratoEventoItem::getQueryContratoTermoAtualArray ( $arraycontratoatual );
        
        $queryJoin .= $sqlJoinTabelaContratoAtual;
        
        $queryJoin .= "\n LEFT JOIN $nmTabelaContrato  ";
        $queryJoin .= "\n ON ";
        $queryJoin .= $nmTabelaContrato . "." . vocontrato::$nmAtrSqContrato . "=" . $nmTabelaMAXContratoTEMP . "." . vocontrato::$nmAtrSqContrato;
        $queryJoin .= "\n AND ";
        $queryJoin .= $nmTabelaContrato . "." . vocontrato::$nmAtrInDesativado . "='N'";
        
        
        $queryJoin .= "\n LEFT JOIN " . $nmTabelaContratoInfo;
        $queryJoin .= "\n ON ";
        $queryJoin .= $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrAnoContrato . "=" . $nmTabelaContratoInfo . "." . voContratoInfo::$nmAtrAnoContrato;
        $queryJoin .= "\n AND ";
        $queryJoin .= $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrTipoContrato . "=" . $nmTabelaContratoInfo . "." . voContratoInfo::$nmAtrTipoContrato;
        $queryJoin .= "\n AND ";
        $queryJoin .= $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrCdContrato . "=" . $nmTabelaContratoInfo . "." . voContratoInfo::$nmAtrCdContrato;
        $queryJoin .= "\n AND ";
        $queryJoin .= "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrInDesativado . "='N'";
        
        $queryJoin .= "\n LEFT JOIN " . $nmTabelaARP;
        $queryJoin .= "\n ON ";
        $queryJoin .= "$nmTabelaContratoInfo." . voARP::$nmAtrAno . "=$nmTabelaARP.". voARP::$nmAtrAno;
        $queryJoin .= "\n AND ";
        $queryJoin .= "$nmTabelaContratoInfo." . voARP::$nmAtrCd . "=$nmTabelaARP.". voARP::$nmAtrCd;
        $queryJoin .= "\n AND ";
        $queryJoin .= "$nmTabelaContratoInfo." . voARP::$nmAtrCdOrgaoGestor . "=$nmTabelaARP.". voARP::$nmAtrCdOrgaoGestor;
        $queryJoin .= "\n AND ";
        $queryJoin .= "$nmTabelaARP." . voARP::$nmAtrInDesativado . "='N'";
        
        $queryJoin .= "\n LEFT JOIN " . $nmTabelaPessoaContrato;
        $queryJoin .= "\n ON ";
        $queryJoin .= $nmTabelaPessoaContrato . "." . vopessoa::$nmAtrCd . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrCdPessoaContratada;
        $queryJoin .= " AND $nmTabelaPessoaContrato." . vopessoa::$nmAtrInDesativado . "='N'";
        
        $queryJoin .= "\n LEFT JOIN " . $nmTabelaDemandaProcLic;
        $queryJoin .= "\n ON ";
        $queryJoin .= $nmTabelaDemandaProcLic . "." . voDemandaPL::$nmAtrAnoDemanda . "=" . $nmTabela . "." . voDemanda::$nmAtrAno;
        $queryJoin .= "\n AND " . $nmTabelaDemandaProcLic . "." . voDemandaPL::$nmAtrCdDemanda . "=" . $nmTabela . "." . voDemanda::$nmAtrCd;
        // $queryJoin .= "\n AND $nmTabela." . voDemanda::$nmAtrInDesativadoCd;
        
        $queryJoin .= "\n LEFT JOIN " . $nmTabelaProcLic;
        $queryJoin .= "\n ON ";
        $queryJoin .= $nmTabelaDemandaProcLic . "." . voDemandaPL::$nmAtrAnoProcLic . "=" . $nmTabelaProcLic . "." . voProcLicitatorio::$nmAtrAno;
        $queryJoin .= "\n AND " . $nmTabelaDemandaProcLic . "." . voDemandaPL::$nmAtrCdProcLic . "=" . $nmTabelaProcLic . "." . voProcLicitatorio::$nmAtrCd;
        $queryJoin .= "\n AND " . $nmTabelaDemandaProcLic . "." . voDemandaPL::$nmAtrCdModalidadeProcLic . "=" . $nmTabelaProcLic . "." . voProcLicitatorio::$nmAtrCdModalidade;
        $queryJoin .= "\n AND " . $nmTabelaDemandaProcLic . "." . voDemandaPL::$nmAtrCdCPL . "=" . $nmTabelaProcLic . "." . voProcLicitatorio::$nmAtrCdCPL;        
        
        $queryJoin .= "\n LEFT JOIN " . $nmTabelaPA;
        $queryJoin .= "\n ON ";
        $queryJoin .= $nmTabelaPA . "." . voPA::$nmAtrAnoDemanda . "=" . $nmTabela . "." . voDemanda::$nmAtrAno;
        $queryJoin .= "\n AND " . $nmTabelaPA . "." . voPA::$nmAtrCdDemanda . "=" . $nmTabela . "." . voDemanda::$nmAtrCd;
        
        $queryJoin .= "\n LEFT JOIN $nmTabelaPessoa $nmTabelaContratadaPAAP ";
        $queryJoin .= "\n ON ";
        $queryJoin .= $nmTabelaContratadaPAAP . "." . vopessoa::$nmAtrDoc . "=" . $nmTabelaPA . "." . voPA::$nmAtrNumDocImputada;
        $queryJoin .= "\n AND ";
        $queryJoin .= $nmTabelaContratadaPAAP . "." . vopessoa::$nmAtrInDesativado . "= 'N'";
        
        $queryJoin .= "\n LEFT JOIN " . $nmTabelaDemandaSolicCompra;
        $queryJoin .= "\n ON ";
        $queryJoin .= $nmTabelaDemandaSolicCompra . "." . voDemandaSolicCompra::$nmAtrAnoDemanda . "=" . $nmTabela . "." . voDemanda::$nmAtrAno;
        $queryJoin .= "\n AND " . $nmTabelaDemandaSolicCompra . "." . voDemandaSolicCompra::$nmAtrCdDemanda . "=" . $nmTabela . "." . voDemanda::$nmAtrCd;
        
        $queryJoin .= "\n LEFT JOIN " . $nmTabelaSolicCompra;
        $queryJoin .= "\n ON ";
        $queryJoin .= $nmTabelaDemandaSolicCompra . "." . voDemandaSolicCompra::$nmAtrAnoSolicCompra . "=" . $nmTabelaSolicCompra . "." . voSolicCompra::$nmAtrAno;
        $queryJoin .= "\n AND " . $nmTabelaDemandaSolicCompra . "." . voDemandaSolicCompra::$nmAtrCdSolicCompra . "=" . $nmTabelaSolicCompra . "." . voSolicCompra::$nmAtrCd;
        $queryJoin .= "\n AND $nmTabelaSolicCompra." . voSolicCompra::$nmAtrInDesativado . "='N'";
        
        $queryJoin .= "\n LEFT JOIN ($tabelaUsuario) $nmTabelaWPUsersUNCT ";
        $queryJoin .= "\n ON ";
        $queryJoin .= $nmTabela . "." . voDemanda::$nmAtrCdPessoaRespUNCT . "=" . $nmTabelaWPUsersUNCT . "." . vousuario::$nmAtrID;
        
        $queryJoin .= "\n LEFT JOIN ($tabelaUsuario) $nmTabelaWPUsersRevisor ";
        $queryJoin .= "\n ON ";
        $queryJoin .= $nmTabela . "." . voDemanda::$nmAtrCdPessoaRespRevisor . "=" . $nmTabelaWPUsersRevisor . "." . vousuario::$nmAtrID;
        
        $queryJoin .= "\n LEFT JOIN ($tabelaUsuario) $nmTabelaWPUsersApoio ";
        $queryJoin .= "\n ON ";
        $queryJoin .= $nmTabela . "." . voDemanda::$nmAtrCdPessoaRespApoio . "=" . $nmTabelaWPUsersApoio . "." . vousuario::$nmAtrID;
        
        // Para o caso de se desejar ordenar pela primeira vez que foi encaminhada ao setor atual selecionado pelo usuario
        if ($isSetorAtualSelecionado) {
            $compararSetorAtual = "= $cdSetorAtual";
            if (is_array ( $cdSetorAtual )) {
                $compararSetorAtual = " IN (" . getSQLStringFormatadaColecaoIN ( $cdSetorAtual ) . ")";
            }
            // echo "tem";
            $queryJoin .= "\n LEFT JOIN (";
            $queryJoin .= " SELECT MIN(" . voDemandaTramitacao::$nmAtrSq . ") AS " . voDemandaTramitacao::$nmAtrSq . "," . $atributosGroup . " FROM " . $nmTabelaTramitacao . " WHERE " . voDemandaTramitacao::$nmAtrCdSetorDestino . " $compararSetorAtual GROUP BY " . $atributosGroup;
            $queryJoin .= ") $nmTabelaMINDestinoTramitacao ";
            $queryJoin .= "\n ON " . $nmTabela . "." . voDemandaTramitacao::$nmAtrAno . " = $nmTabelaMINDestinoTramitacao." . voDemandaTramitacao::$nmAtrAno;
            $queryJoin .= "\n AND " . $nmTabela . "." . voDemandaTramitacao::$nmAtrCd . " = $nmTabelaMINDestinoTramitacao." . voDemandaTramitacao::$nmAtrCd;
            
            // agora pega dos dados da ultima tramitacao, se houver
            $queryJoin .= "\n LEFT JOIN ";
            $queryJoin .= "$nmTabelaTramitacao $nmTabelaDestinoTramitacao";
            $queryJoin .= "\n ON " . $nmTabelaDestinoTramitacao . "." . voDemandaTramitacao::$nmAtrAno . " = $nmTabelaMINDestinoTramitacao." . voDemandaTramitacao::$nmAtrAno;
            $queryJoin .= "\n AND " . $nmTabelaDestinoTramitacao . "." . voDemandaTramitacao::$nmAtrCd . " = $nmTabelaMINDestinoTramitacao." . voDemandaTramitacao::$nmAtrCd;
            $queryJoin .= "\n AND " . $nmTabelaDestinoTramitacao . "." . voDemandaTramitacao::$nmAtrSq . " = $nmTabelaMINDestinoTramitacao." . voDemandaTramitacao::$nmAtrSq;
        }
        
        $arrayGroupby = array (
                $nmTabela . "." . voDemanda::$nmAtrAno,
                $nmTabela . "." . voDemanda::$nmAtrCd
        );
        
        if ($isHistorico) {
            $arrayGroupby [] = voentidade::$nmAtrSqHist;
        }
        
        $filtro->groupby = $arrayGroupby;
        
        return parent::consultarMontandoQueryTelaConsulta ( $vo, $filtro, $arrayColunasRetornadas, $queryJoin );
    }
    
    /**
     * consulta da tela de demanda rendimento
     *
     * {@inheritdoc}
     *
     */
    function consultarTelaConsultaRendimentoDemanda($filtro) {
        $voPrincipal = new voDemandaTramitacao ();
        $nmTabela = $voPrincipal->getNmTabela ();
        $nmTabelaDemanda = voDemanda::getNmTabelaStatic ( false );
        $nmTabelaDemandaContrato = voDemandaContrato::getNmTabelaStatic ( false );
        $nmTabelaDemandaPL = voDemandaPL::getNmTabelaStatic ( false );
        $nmTabelaPL = voProcLicitatorio::getNmTabelaStatic ( false );
        $nmTabelaContrato = vocontrato::getNmTabelaStatic ( false );
        
        if ($filtro->groupby == null) {
            $filtro->groupby = voDemandaTramitacao::$nmAtrCdSetor;
        }
        
        $mes = "MONTH(" . voDemandaTramitacao::$nmAtrDtReferencia . ")";
        $mesColuna = $mes . " AS " . voDemanda::$nmAtrDtReferencia;
        $arrayColunasRetornadasEntrada = array (
                voDemanda::$nmAtrTipo,
                voDemandaTramitacao::$nmAtrCdSetorDestino . " AS " . vodemanda::$nmAtrCdSetor,
                $mesColuna,
                "1 AS " . filtroConsultarDemandaRendimento::$NmColNuEntradas,
                "0 AS " . filtroConsultarDemandaRendimento::$NmColNuSaidas,
                "0 AS " . filtroConsultarDemandaRendimento::$NmColNumTotalDemandas
        );
        
        $arrayColunasRetornadasSaida = array (
                voDemanda::$nmAtrTipo,
                voDemandaTramitacao::$nmAtrCdSetorOrigem . " AS " . vodemanda::$nmAtrCdSetor,
                $mesColuna,
                "0 AS " . filtroConsultarDemandaRendimento::$NmColNuEntradas,
                "1 AS " . filtroConsultarDemandaRendimento::$NmColNuSaidas,
                "0 AS " . filtroConsultarDemandaRendimento::$NmColNumTotalDemandas
        );
        
        $arrayColunasRetornadasNuDemandas = array (
                voDemanda::$nmAtrTipo,
                "$nmTabela." . voDemandaTramitacao::$nmAtrCdSetorDestino . " AS " . vodemanda::$nmAtrCdSetor,
                $mesColuna,
                "0 AS " . filtroConsultarDemandaRendimento::$NmColNuEntradas,
                "0 AS " . filtroConsultarDemandaRendimento::$NmColNuSaidas,
                "1 AS " . filtroConsultarDemandaRendimento::$NmColNumTotalDemandas
        );
        
        $isTpContratoSelecionado = $filtro->vocontrato->tipo != null && $filtro->vocontrato->tipo != "";
        $iscdCPLSelecionado = $filtro->voproclic->cdCPL != null && $filtro->voproclic->cdCPL != "";
        $isInORAND_AND = $filtro->inOR_AND == constantes::$CD_OPCAO_AND;
        // echo "andor $isInORAND_AND" . $filtro->inOR_AND;
        
        // se o AND foi acionado, toda a consulta vai ser dar pela tabela de contrato
        /*
         * if($isInORAND_AND && ($isTpContratoSelecionado||$iscdCPLSelecionado)){
         * $joinDemandaContrato .= "\n LEFT JOIN " . $nmTabelaDemandaContrato;
         * $joinDemandaContrato .= "\n ON ";
         * $joinDemandaContrato .= "$nmTabelaDemanda." . voDemanda::$nmAtrAno . "=$nmTabelaDemandaContrato." . voDemandaContrato::$nmAtrAnoDemanda;
         * $joinDemandaContrato .= "\n AND $nmTabelaDemanda." . voDemanda::$nmAtrCd . "=$nmTabelaDemandaContrato." . voDemandaContrato::$nmAtrCdDemanda;
         * $joinDemandaContrato .= "\n LEFT JOIN " . $nmTabelaContrato;
         * $joinDemandaContrato .= "\n ON ";
         * $joinDemandaContrato .= "$nmTabelaDemandaContrato." . voDemandaContrato::$nmAtrAnoContrato . "=$nmTabelaContrato." . vocontrato::$nmAtrAnoContrato;
         * $joinDemandaContrato .= "\n AND ";
         * $joinDemandaContrato .= "$nmTabelaDemandaContrato." . voDemandaContrato::$nmAtrCdContrato . "=$nmTabelaContrato." . vocontrato::$nmAtrCdContrato;
         * $joinDemandaContrato .= "\n AND ";
         * $joinDemandaContrato .= "$nmTabelaDemandaContrato." . voDemandaContrato::$nmAtrTipoContrato . "=$nmTabelaContrato." . vocontrato::$nmAtrTipoContrato;
         * $joinDemandaContrato .= "\n AND ";
         * $joinDemandaContrato .= "$nmTabelaDemandaContrato." . voDemandaContrato::$nmAtrCdEspecieContrato . "=$nmTabelaContrato." . vocontrato::$nmAtrCdEspecieContrato;
         * $joinDemandaContrato .= "\n AND ";
         * $joinDemandaContrato .= "$nmTabelaDemandaContrato." . voDemandaContrato::$nmAtrSqEspecieContrato . "=$nmTabelaContrato." . vocontrato::$nmAtrSqEspecieContrato;
         * }else{
         */
        if ($isTpContratoSelecionado) {
            $joinDemandaContrato .= "\n LEFT JOIN " . $nmTabelaDemandaContrato;
            $joinDemandaContrato .= "\n ON ";
            $joinDemandaContrato .= "$nmTabelaDemanda." . voDemanda::$nmAtrAno . "=$nmTabelaDemandaContrato." . voDemandaContrato::$nmAtrAnoDemanda;
            $joinDemandaContrato .= "\n AND $nmTabelaDemanda." . voDemanda::$nmAtrCd . "=$nmTabelaDemandaContrato." . voDemandaContrato::$nmAtrCdDemanda;
        }
        
        if ($iscdCPLSelecionado) {
            $joinDemandaPL .= "\n LEFT JOIN " . $nmTabelaDemandaPL;
            $joinDemandaPL .= "\n ON ";
            $joinDemandaPL .= "$nmTabelaDemanda." . voDemanda::$nmAtrAno . "=$nmTabelaDemandaPL." . voDemandaPL::$nmAtrAnoDemanda;
            $joinDemandaPL .= "\n AND $nmTabelaDemanda." . voDemanda::$nmAtrCd . "=$nmTabelaDemandaPL." . voDemandaPL::$nmAtrCdDemanda;
            $joinDemandaPL .= "\n LEFT JOIN " . $nmTabelaPL;
            $joinDemandaPL .= "\n ON ";
            $joinDemandaPL .= "$nmTabelaPL." . voProcLicitatorio::$nmAtrAno . "=$nmTabelaDemandaPL." . voDemandaPL::$nmAtrAnoProcLic;
            $joinDemandaPL .= "\n AND $nmTabelaPL." . voProcLicitatorio::$nmAtrCd . "=$nmTabelaDemandaPL." . voDemandaPL::$nmAtrCdProcLic;
            $joinDemandaPL .= "\n AND $nmTabelaPL." . voProcLicitatorio::$nmAtrCdModalidade . "=$nmTabelaDemandaPL." . voDemandaPL::$nmAtrCdModalidadeProcLic;
            $joinDemandaPL .= "\n AND $nmTabelaPL." . voProcLicitatorio::$nmAtrCdCPL . "=$nmTabelaDemandaPL." . voDemandaPL::$nmAtrCdCPL;
        }
        
        // }
        
        $joinComum .= "\n INNER JOIN " . $nmTabelaDemanda;
        $joinComum .= "\n ON ";
        $joinComum .= $nmTabelaDemanda . "." . voDemanda::$nmAtrAno . "=" . $nmTabela . "." . voDemandaTramitacao::$nmAtrAno;
        $joinComum .= "\n AND " . $nmTabelaDemanda . "." . voDemanda::$nmAtrCd . "=" . $nmTabela . "." . voDemandaTramitacao::$nmAtrCd;
        $joinComum .= $joinDemandaContrato;
        $joinComum .= $joinDemandaPL;
        
        $queryEntrada = "SELECT ";
        $queryEntrada .= getSQLStringFormatadaColecaoIN ( $arrayColunasRetornadasEntrada );
        $queryEntrada .= " FROM $nmTabela ";
        $queryEntrada .= $joinComum;
        $queryEntrada .= filtroManter::$CD_CAMPO_SUBSTITUICAO;
        
        $querySaida = "SELECT ";
        $querySaida .= getSQLStringFormatadaColecaoIN ( $arrayColunasRetornadasSaida );
        $querySaida .= " FROM $nmTabela ";
        $querySaida .= $joinComum;
        $querySaida .= filtroManter::$CD_CAMPO_SUBSTITUICAO;
        
        $atributosGroup = voDemandaTramitacao::$nmAtrCd . "," . voDemandaTramitacao::$nmAtrAno . "," . voDemandaTramitacao::$nmAtrCdSetorDestino;
        $nmatrsqtram = voDemandaTramitacao::$nmAtrSq;
        $nmTabDemandaMinPorSetor = filtroConsultarDemandaRendimento::$NmTabelaTramitacaoMininaPorSetor;
        $queryNumDemandas = "SELECT ";
        $queryNumDemandas .= getSQLStringFormatadaColecaoIN ( $arrayColunasRetornadasNuDemandas );
        $queryNumDemandas .= " FROM $nmTabelaDemanda ";
        $queryNumDemandas .= $joinDemandaContrato;
        $queryNumDemandas .= $joinDemandaPL;
        $queryNumDemandas .= "\n INNER JOIN (SELECT MIN($nmatrsqtram) AS $nmatrsqtram,$atributosGroup FROM $nmTabela group by $atributosGroup) $nmTabDemandaMinPorSetor";
        $queryNumDemandas .= "\n ON ";
        $queryNumDemandas .= "$nmTabelaDemanda." . voDemanda::$nmAtrAno . "=$nmTabDemandaMinPorSetor." . voDemandaTramitacao::$nmAtrAno;
        $queryNumDemandas .= "\n AND $nmTabelaDemanda." . voDemanda::$nmAtrCd . "=$nmTabDemandaMinPorSetor." . voDemandaTramitacao::$nmAtrCd;
        $queryNumDemandas .= "\n INNER JOIN " . $nmTabela;
        $queryNumDemandas .= "\n ON ";
        $queryNumDemandas .= "$nmTabela." . voDemandaTramitacao::$nmAtrAno . "=$nmTabDemandaMinPorSetor." . voDemandaTramitacao::$nmAtrAno;
        $queryNumDemandas .= "\n AND $nmTabela." . voDemandaTramitacao::$nmAtrCd . "=$nmTabDemandaMinPorSetor." . voDemandaTramitacao::$nmAtrCd;
        $queryNumDemandas .= "\n AND $nmTabela." . voDemandaTramitacao::$nmAtrSq . "=$nmTabDemandaMinPorSetor." . voDemandaTramitacao::$nmAtrSq;
        
        $queryNumDemandas .= filtroManter::$CD_CAMPO_SUBSTITUICAO;
        
        $numSaidas = "SUM(" . filtroConsultarDemandaRendimento::$NmTabelaRendimento . "." . filtroConsultarDemandaRendimento::$NmColNuSaidas . ") AS ";
        $numSaidas .= filtroConsultarDemandaRendimento::$NmColNuSaidas;
        $numEntradas = "SUM(" . filtroConsultarDemandaRendimento::$NmTabelaRendimento . "." . filtroConsultarDemandaRendimento::$NmColNuEntradas . ") AS ";
        $numEntradas .= filtroConsultarDemandaRendimento::$NmColNuEntradas;
        $numDemandas = "SUM(" . filtroConsultarDemandaRendimento::$NmTabelaRendimento . "." . filtroConsultarDemandaRendimento::$NmColNumTotalDemandas . ") AS ";
        $numDemandas .= filtroConsultarDemandaRendimento::$NmColNumTotalDemandas;
        
        $arrayColunasRetornadas = array (
                vodemanda::$nmAtrCdSetor,
                vodemanda::$nmAtrDtReferencia,
                $numEntradas,
                $numSaidas,
                $numDemandas
        );
        
        $query = " SELECT ";
        $query .= getSQLStringFormatadaColecaoIN ( $arrayColunasRetornadas );
        $query .= " FROM ($queryEntrada UNION ALL $querySaida UNION ALL $queryNumDemandas) " . filtroConsultarDemandaRendimento::$NmTabelaRendimento;
        $query .= filtroConsultarDemandaRendimento::$CD_CAMPO_SUBSTITUICAO_PRINCIPAL;
        $query .= " GROUP BY " . $filtro->groupby;
        
        $filtroPrincipal = "";
        if ($filtro->vodemanda->cdSetor != null) {
            $filtroPrincipal = voDemanda::$nmAtrCdSetor . "=" . $filtro->vodemanda->cdSetor;
        }
        $arraySubstituicao = array (
                filtroManter::$CD_CAMPO_SUBSTITUICAO => $filtro->getSQLFiltroPreenchido (),
                filtroConsultarDemandaRendimento::$CD_CAMPO_SUBSTITUICAO_PRINCIPAL => $filtroPrincipal
        )
        ;
        
        $filtro->sqlFiltrosASubstituir = $arraySubstituicao;
        
        if ($filtro->cdAtrOrdenacao != null) {
            $query .= " ORDER BY " . $filtro->cdAtrOrdenacao . " " . $filtro->cdOrdenacao;
        }
        // $query .= " ORDER BY " . voDemanda::$nmAtrDtReferencia;
        
        $retorno = parent::consultarFiltroPorSubstituicao ( $filtro, $query );
        
        return $retorno;
    }
    
    /**
     * consulta da tela de demanda gestao
     *
     * {@inheritdoc}
     *
     */
    function consultarTelaConsultaGestaoDemanda($filtro) {
        $nmTabelaDemanda = voDemanda::getNmTabelaStatic ( false );
        $dtDemandaTramEntrada = "$nmTabelaDemanda." . voDemanda::$nmAtrDtReferencia;
        $numDemandas = "COUNT(*)";
        
        $arrayColunasRetornadas = array (
                "$nmTabelaDemanda." . voDemanda::$nmAtrTipo,
                $dtDemandaTramEntrada,
                "$numDemandas  AS " . filtroConsultarDemandaGestao::$NmColNumTotalDemandas,
                "SUM(" . filtroConsultarDemandaGestao::getSQLNuTempoVida ( $nmTabelaDemanda ) . ")/$numDemandas AS " . filtroConsultarDemandaGestao::$NmColNumTempoVidaMedio
        );
        
        /*
         * $queryJoin .= "\n INNER JOIN " . $nmTabelaDemanda;
         * $queryJoin .= "\n ON ";
         * $queryJoin .= $nmTabelaDemanda . "." . voDemanda::$nmAtrAno . "=" . $nmTabelaDemTram . "." . voDemandaTramitacao::$nmAtrAno;
         * $queryJoin .= "\n AND " . $nmTabelaDemanda . "." . voDemanda::$nmAtrCd . "=" . $nmTabelaDemTram . "." . voDemandaTramitacao::$nmAtrCd;
         *
         * $queryJoin .= "\n INNER JOIN " . $nmTabelaUsuario;
         * $queryJoin .= "\n ON ";
         * $queryJoin .= $nmTabelaUsuario . "." . vousuario::$nmAtrID . "=" . $nmTabelaDemTram . "." . voDemanda::$nmAtrCdUsuarioInclusao;
         */
        
        $arrayGroupby = array (
                $nmTabelaDemanda . "." . voDemanda::$nmAtrTipo
        );
        
        $filtro->groupby = $arrayGroupby;
        
        $retorno = parent::consultarMontandoQueryTelaConsulta ( new voDemanda (), $filtro, $arrayColunasRetornadas, $queryJoin );
        // return parent::consultarFiltro ( $filtro, $querySelect, $queryFrom, false );
        // echo $filtro->getSQLFiltro();
        
        return $retorno;
    }
    
    /**
     * consulta da tela de detalhar demanda gestao
     *
     * {@inheritdoc}
     *
     */
    function consultarTelaGestaoDemandaDetalhePorTipo($filtro) {
        $nmTabelaDemanda = voDemanda::getNmTabelaStatic ( false );
        $nmTabelaTramitacao = voDemandaTramitacao::getNmTabelaStatic ( false );
        $nmTabelaPrazoPorSetor = filtroConsultarDemandaGestao::$NmTabelaDemandaPrazoPorSetor;
        
        $arrayAtributosSetorDestino = array (
                "$nmTabelaTramitacao." . voDemandaTramitacao::$nmAtrCdSetorDestino,
                "$nmTabelaDemanda." . voDemanda::$nmAtrCdSetor
        );
        $cdSetorDestino = getSQLCOALESCE ( $arrayAtributosSetorDestino );
        $somaTotalDemandas = "SUM(" . filtroConsultarDemandaGestao::$NmColNumTotalDemandas . ")";
        
        $queryJoin .= "SELECT " . voDemandaTramitacao::$nmAtrCdSetorDestino;
        $queryJoin .= ",$somaTotalDemandas AS " . filtroConsultarDemandaGestao::$NmColNumTotalDemandas;
        $queryJoin .= ",SUM(" . filtroConsultarDemandaGestao::$NmColNuTempoVida . ") AS " . filtroConsultarDemandaGestao::$NmColNuTempoVida;
        $queryJoin .= ",SUM(" . filtroConsultarDemandaGestao::$NmColNuTempoVida . ")/$somaTotalDemandas AS " . filtroConsultarDemandaGestao::$NmColNumTempoVidaMedio;
        $queryJoin .= ",SUM(" . filtroConsultarDemandaGestao::$NmColInSetorAtualDemanda . ") AS " . filtroConsultarDemandaGestao::$NmColNumTotalDemandasNoSetor;
        $queryJoin .= " FROM ";
        
        $queryJoin .= "(SELECT ";
        $queryJoin .= "$cdSetorDestino AS " . voDemandaTramitacao::$nmAtrCdSetorDestino;
        $queryJoin .= "," . getSQLCASE ( $cdSetorDestino, "TAB_TEMP." . voDemandaTramitacao::$nmAtrCdSetorDestino, "1", "0" ) . " AS " . filtroConsultarDemandaGestao::$NmColInSetorAtualDemanda;
        $queryJoin .= ",1  AS " . filtroConsultarDemandaGestao::$NmColNumTotalDemandas; // cada linha representa uma demanda, dai o numero 1 para contar ao final o total de demandas por setor
        $queryJoin .= ",$nmTabelaPrazoPorSetor." . filtroConsultarDemandaGestao::$NmColNuTempoVida;
        $queryJoin .= " FROM $nmTabelaDemanda ";
        // agora pega dos dados da ultima tramitacao, se houver
        $queryJoin .= "\n LEFT JOIN ";
        $queryJoin .= $nmTabelaTramitacao;
        $queryJoin .= "\n ON " . $nmTabelaTramitacao . "." . voDemandaTramitacao::$nmAtrAno . " = $nmTabelaDemanda." . voDemandaTramitacao::$nmAtrAno;
        $queryJoin .= "\n AND " . $nmTabelaTramitacao . "." . voDemandaTramitacao::$nmAtrCd . " = $nmTabelaDemanda." . voDemandaTramitacao::$nmAtrCd;
        
        $atributosGroup = voDemandaTramitacao::$nmAtrCd . "," . voDemandaTramitacao::$nmAtrAno;
        // o proximo join eh p pegar a ultima tramitacao apenas, se houver, PARA SABER EM QUE SETOR ESTA A DEMANDA
        $queryJoin .= "\n LEFT JOIN (";
        $queryJoin .= " SELECT MAX(" . voDemandaTramitacao::$nmAtrSq . ") AS " . voDemandaTramitacao::$nmAtrSq . "," . $atributosGroup . " FROM " . $nmTabelaTramitacao . " GROUP BY " . $atributosGroup;
        $queryJoin .= ") TABELA_MAX";
        $queryJoin .= "\n ON " . $nmTabelaDemanda . "." . voDemanda::$nmAtrAno . " = TABELA_MAX." . voDemandaTramitacao::$nmAtrAno;
        $queryJoin .= "\n AND " . $nmTabelaDemanda . "." . voDemanda::$nmAtrCd . " = TABELA_MAX." . voDemandaTramitacao::$nmAtrCd;
        $queryJoin .= "\n LEFT JOIN  $nmTabelaTramitacao TAB_TEMP";
        $queryJoin .= "\n ON TABELA_MAX." . voDemandaTramitacao::$nmAtrAno . " = TAB_TEMP." . voDemandaTramitacao::$nmAtrAno;
        $queryJoin .= "\n AND TABELA_MAX." . voDemandaTramitacao::$nmAtrCd . " = TAB_TEMP." . voDemandaTramitacao::$nmAtrCd;
        $queryJoin .= "\n AND TABELA_MAX." . voDemandaTramitacao::$nmAtrSq . " = TAB_TEMP." . voDemandaTramitacao::$nmAtrSq;
        
        // para recuperar os dias por setor
        $dtDemandaTramSaida = filtroConsultarDemandaGestao::getSQLDtDemandaTramitacaoSaida ( $nmTabelaTramitacao, $nmTabelaDemanda );
        $dtDemandaTramEntrada = "$nmTabelaTramitacao." . voDemandaTramitacao::$nmAtrDtReferencia;
        
        $arrayGroupbyAliasTemp = array (
                voDemandaTramitacao::$nmAtrCdSetorDestino,
                voDemanda::$nmAtrAno,
                voDemanda::$nmAtrCd
        );
        $nmAtributosGroupByAliasTemp = getSQLStringFormatadaColecaoIN ( $arrayGroupbyAliasTemp );
        
        $queryJoin .= " LEFT JOIN (";
        $queryJoin .= " SELECT $nmAtributosGroupByAliasTemp, SUM(" . filtroConsultarDemandaGestao::$NmColNuTempoVida . ") AS " . filtroConsultarDemandaGestao::$NmColNuTempoVida . " FROM ";
        $queryJoin .= "(SELECT ";
        $queryJoin .= $nmTabelaTramitacao . ".*";
        $queryJoin .= ", " . getDataSQLDiferencaDias ( $dtDemandaTramEntrada, $dtDemandaTramSaida ) . " AS " . filtroConsultarDemandaGestao::$NmColNuTempoVida;
        $queryJoin .= " FROM " . $nmTabelaTramitacao;
        $queryJoin .= "\n INNER JOIN " . $nmTabelaDemanda;
        $queryJoin .= "\n ON ";
        $queryJoin .= $nmTabelaDemanda . "." . voDemanda::$nmAtrAno . "=" . $nmTabelaTramitacao . "." . voDemandaTramitacao::$nmAtrAno;
        $queryJoin .= "\n AND " . $nmTabelaDemanda . "." . voDemanda::$nmAtrCd . "=" . $nmTabelaTramitacao . "." . voDemandaTramitacao::$nmAtrCd;
        
        $queryJoin .= filtroManter::$CD_CAMPO_SUBSTITUICAO;
        
        $queryJoin .= ") ALIAS_TEMP GROUP BY " . $nmAtributosGroupByAliasTemp;
        $queryJoin .= ") $nmTabelaPrazoPorSetor ";
        $queryJoin .= "\n ON ";
        $queryJoin .= $nmTabelaPrazoPorSetor . "." . voDemandaTramitacao::$nmAtrCdSetorDestino . "=" . $nmTabelaTramitacao . "." . voDemandaTramitacao::$nmAtrCdSetorDestino;
        $queryJoin .= "\n AND ";
        $queryJoin .= $nmTabelaPrazoPorSetor . "." . voDemanda::$nmAtrAno . "=" . $nmTabelaDemanda . "." . voDemanda::$nmAtrAno;
        $queryJoin .= "\n AND ";
        $queryJoin .= $nmTabelaPrazoPorSetor . "." . voDemanda::$nmAtrCd . "=" . $nmTabelaDemanda . "." . voDemanda::$nmAtrCd;
        
        $queryJoin .= filtroManter::$CD_CAMPO_SUBSTITUICAO;
        
        $queryJoin .= " GROUP BY $cdSetorDestino" . ",$nmTabelaDemanda." . vodemanda::$nmAtrAno . ",$nmTabelaDemanda." . vodemanda::$nmAtrCd;
        $queryJoin .= ") ALIAS_TEMP_2 ";
        
        $queryJoin .= " GROUP BY " . voDemandaTramitacao::$nmAtrCdSetorDestino;
        
        $queryJoin .= " ORDER BY " . filtroConsultarDemandaGestao::$NmColNumTotalDemandas . " DESC";
        
        $arraySubstituicao = array (
                filtroManter::$CD_CAMPO_SUBSTITUICAO => $filtro->getSQLFiltroPreenchido ()
        );
        
        $filtro->inDesativado = constantes::$CD_NAO;
        $filtro->sqlFiltrosASubstituir = $arraySubstituicao;
        
        $retorno = parent::consultarFiltroPorSubstituicao ( $filtro, $queryJoin );
        
        // $retorno = parent::consultarMontandoQueryTelaConsulta ( new voDemanda(), $filtro, $arrayColunasRetornadas, $queryJoin );
        
        return $retorno;
    }
    
    /**
     * consulta demanda tramitacao simples
     *
     * @return string
     */
    function consultarDemandaTramitacao($vo) {
        $nmTabela = voDemandaTramitacao::getNmTabelaStatic ( false );
        $nmTabelaDemanda = voDemanda::getNmTabelaStatic ( false );
        $nmTabelaDemandaTramDoc = voDemandaTramDoc::getNmTabelaStatic ( false );
        $nmTabelaDocumento = voDocumento::getNmTabelaStatic ( false );
        
        $nmTabelaDemandaContrato = voDemandaContrato::getNmTabelaStatic ( false );
        
        $nmTabelaUsuario = vousuario::getNmTabela ();
        
        $querySelect = "SELECT ";
        $querySelect .= $nmTabela . ".*,";
        $querySelect .= $nmTabelaDocumento . ".*";
        $querySelect .= "," . $nmTabelaUsuario . "." . vousuario::$nmAtrName;
        $querySelect .= "  AS " . voDemanda::$nmAtrNmUsuarioInclusao;
        $queryFrom = " FROM " . $nmTabela;
        
        $queryFrom .= "\n INNER JOIN " . $nmTabelaDemanda;
        $queryFrom .= "\n ON ";
        $queryFrom .= $nmTabelaDemanda . "." . voDemanda::$nmAtrAno . "=" . $nmTabela . "." . voDemandaTramitacao::$nmAtrAno;
        $queryFrom .= "\n AND " . $nmTabelaDemanda . "." . voDemanda::$nmAtrCd . "=" . $nmTabela . "." . voDemandaTramitacao::$nmAtrCd;
        
        $queryFrom .= "\n INNER JOIN " . $nmTabelaUsuario;
        $queryFrom .= "\n ON ";
        $queryFrom .= $nmTabelaUsuario . "." . vousuario::$nmAtrID . "=" . $nmTabela . "." . voDemanda::$nmAtrCdUsuarioInclusao;
        
        $queryFrom .= "\n LEFT JOIN " . $nmTabelaDemandaTramDoc;
        $queryFrom .= "\n ON ";
        $queryFrom .= $nmTabelaDemandaTramDoc . "." . voDemandaTramDoc::$nmAtrAnoDemanda . "=" . $nmTabela . "." . voDemandaTramitacao::$nmAtrAno;
        $queryFrom .= "\n AND " . $nmTabelaDemandaTramDoc . "." . voDemandaTramDoc::$nmAtrCdDemanda . "=" . $nmTabela . "." . voDemandaTramitacao::$nmAtrCd;
        $queryFrom .= "\n AND " . $nmTabelaDemandaTramDoc . "." . voDemandaTramDoc::$nmAtrSqDemandaTram . "=" . $nmTabela . "." . voDemandaTramitacao::$nmAtrSq;
        
        $queryFrom .= "\n LEFT JOIN " . $nmTabelaDocumento;
        $queryFrom .= "\n ON ";
        $queryFrom .= $nmTabelaDemandaTramDoc . "." . voDemandaTramDoc::$nmAtrAnoDoc . "=" . $nmTabelaDocumento . "." . voDocumento::$nmAtrAno;
        $queryFrom .= "\n AND " . $nmTabelaDemandaTramDoc . "." . voDemandaTramDoc::$nmAtrCdSetorDoc . "=" . $nmTabelaDocumento . "." . voDocumento::$nmAtrCdSetor;
        $queryFrom .= "\n AND " . $nmTabelaDemandaTramDoc . "." . voDemandaTramDoc::$nmAtrTpDoc . "=" . $nmTabelaDocumento . "." . voDocumento::$nmAtrTp;
        $queryFrom .= "\n AND " . $nmTabelaDemandaTramDoc . "." . voDemandaTramDoc::$nmAtrSqDoc . "=" . $nmTabelaDocumento . "." . voDocumento::$nmAtrSq;
        
        $filtro = new filtroManterDemanda ( false );
        // $vo = new voContratoInfo();
        // vo eh vodemanda
        $filtro->vodemanda->cd = $vo->cd;
        $filtro->vodemanda->ano = $vo->ano;
        
        $filtro->TemPaginacao = false;
        $ordenacao = "$nmTabela." . voDemandaTramitacao::$nmAtrSq . " DESC";
        $ordenacao .= ",$nmTabela." . voDemandaTramitacao::$nmAtrDhInclusao . " DESC";
        $filtro->cdAtrOrdenacao = $ordenacao;
        
        /*
         * $filtro->cdAtrOrdenacao = "$nmTabela.".voDemandaTramitacao::$nmAtrDhInclusao;
         * $filtro->cdOrdenacao = constantes::$CD_ORDEM_DECRESCENTE;
         */
        // echo $vo->texto;
        
        return parent::consultarFiltro ( $filtro, $querySelect, $queryFrom, false );
    }
    
    /**
     * consulta demanda tramitacao gestao
     *
     * @return string
     */
    function consultarDemandaGestaoTramitacao($vo) {
        $nmTabela = voDemandaTramitacao::getNmTabelaStatic ( false );
        $nmTabelaDemanda = voDemanda::getNmTabelaStatic ( false );
        $nmTabelaDemandaContadorTram = "NM_TAB_DEMANDA_CONTADOR_TRAM";
        $nmTabelaDemandaContrato = voDemandaContrato::getNmTabelaStatic ( false );
        $nmTabelaUsuario = vousuario::getNmTabela ();
        
        /*
         * $dtDemandaTramSaida = filtroConsultarDemandaGestao::getSQLDtDemandaTramitacaoSaida($nmTabela, $nmTabelaDemanda);
         * $dtDemandaTramEntrada = "$nmTabela." . voDemandaTramitacao::$nmAtrDtReferencia;
         */
        
        $nmAtributoCountDemanda = "NM_COL_COUNT_DEMANDA";
        $colecaoINSituacaoFechada = getSQLStringFormatadaColecaoIN ( array_keys ( dominioSituacaoDemanda::getColecaoFechada () ) );
        $dtDemandaTramSaida = "$nmTabela." . voDemandaTramitacao::$nmAtrDtReferencia;
        $dtDemandaTramSaida = getSQLCASEBooleano ( "$nmAtributoCountDemanda > 1", $dtDemandaTramSaida, getSQLCASEBooleano ( "$nmTabelaDemandaContadorTram." . voDemanda::$nmAtrSituacao . " IN ($colecaoINSituacaoFechada)", $dtDemandaTramSaida, "DATE(NOW())" ) );
        $dtDemandaTramEntrada = filtroConsultarDemandaGestao::getSQLDtDemandaTramitacaoEntrada ( $nmTabela, $nmTabelaDemanda );
        
        $querySelect = "SELECT ";
        $querySelect .= $nmTabela . ".*";
        $querySelect .= ", $dtDemandaTramEntrada AS " . filtroConsultarDemandaGestao::$NmColDtReferenciaEntrada;
        $querySelect .= ", $dtDemandaTramSaida AS " . filtroConsultarDemandaGestao::$NmColDtReferenciaSaida;
        $querySelect .= ", " . getDataSQLDiferencaDias ( $dtDemandaTramEntrada, $dtDemandaTramSaida ) . " AS " . filtroConsultarDemandaGestao::$NmColNuTempoVida;
        $querySelect .= "," . $nmTabelaUsuario . "." . vousuario::$nmAtrName;
        $querySelect .= "  AS " . voDemanda::$nmAtrNmUsuarioInclusao;
        $queryFrom = " FROM " . $nmTabela;
        
        $queryFromTemp .= "\n INNER JOIN " . $nmTabelaDemanda;
        $queryFromTemp .= "\n ON ";
        $queryFromTemp .= $nmTabelaDemanda . "." . voDemanda::$nmAtrAno . "=" . $nmTabela . "." . voDemandaTramitacao::$nmAtrAno;
        $queryFromTemp .= "\n AND " . $nmTabelaDemanda . "." . voDemanda::$nmAtrCd . "=" . $nmTabela . "." . voDemandaTramitacao::$nmAtrCd;
        
        $queryFrom .= $queryFromTemp;
        
        $groupinterno = "$nmTabela." . voDemanda::$nmAtrAno . "," . "$nmTabela." . voDemanda::$nmAtrCd . "," . "$nmTabelaDemanda." . voDemanda::$nmAtrSituacao;
        $subSelect = "(SELECT COUNT(*) AS $nmAtributoCountDemanda, $groupinterno FROM $nmTabela $queryFromTemp group by $groupinterno)";
        $queryFrom .= "\n INNER JOIN $subSelect $nmTabelaDemandaContadorTram ";
        $queryFrom .= "\n ON ";
        $queryFrom .= $nmTabelaDemandaContadorTram . "." . voDemanda::$nmAtrAno . "=" . $nmTabela . "." . voDemandaTramitacao::$nmAtrAno;
        $queryFrom .= "\n AND " . $nmTabelaDemandaContadorTram . "." . voDemanda::$nmAtrCd . "=" . $nmTabela . "." . voDemandaTramitacao::$nmAtrCd;
        
        $queryFrom .= "\n INNER JOIN " . $nmTabelaUsuario;
        $queryFrom .= "\n ON ";
        $queryFrom .= $nmTabelaUsuario . "." . vousuario::$nmAtrID . "=" . $nmTabela . "." . voDemanda::$nmAtrCdUsuarioInclusao;
        
        $filtro = new filtroConsultarDemandaGestao ( false );
        // $vo = new voContratoInfo();
        // vo eh vodemanda
        $filtro->vodemanda->cd = $vo->cd;
        $filtro->vodemanda->ano = $vo->ano;
        
        $filtro->TemPaginacao = false;
        $filtro->cdAtrOrdenacao = "$nmTabela." . voDemandaTramitacao::$nmAtrDhInclusao;
        $filtro->cdOrdenacao = constantes::$CD_ORDEM_DECRESCENTE;
        // echo $vo->texto;
        
        return parent::consultarFiltro ( $filtro, $querySelect, $queryFrom, false );
    }
    function consultarDadosDemanda($vo) {
        $isHistorico = $vo->isHistorico ();
        
        $nmTabelaDemanda = voDemanda::getNmTabelaStatic ( $isHistorico );
        $nmTabelaDemandaContrato = voDemandaContrato::getNmTabelaStatic ( false );
        $nmTabelaContrato = vocontrato::getNmTabelaStatic ( false );
        $nmTabelaPessoaContrato = vopessoa::getNmTabelaStatic ( false );
        $nmTabelaPAAP = voPA::getNmTabelaStatic ( false );
        // $nmTabelaPL = voProcLicitatorio::getNmTabelaStatic ( false );
        
        $querySelect = "SELECT ";
        $querySelect .= $nmTabelaDemanda . ".*,";
        $querySelect .= $nmTabelaDemandaContrato . ".*,";
        $querySelect .= "$nmTabelaPAAP." . voPA::$nmAtrAnoPA . ",$nmTabelaPAAP." . voPA::$nmAtrCdPA;
        $queryFrom = " FROM " . $nmTabelaDemanda;
        
        $queryFrom .= "\n LEFT JOIN ";
        $queryFrom .= $nmTabelaDemandaContrato;
        $queryFrom .= "\n ON " . $nmTabelaDemanda . "." . voDemanda::$nmAtrAno . " = " . $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrAnoDemanda;
        $queryFrom .= "\n AND " . $nmTabelaDemanda . "." . voDemanda::$nmAtrCd . " = " . $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrCdDemanda;
        
        $queryFrom .= "\n LEFT JOIN " . $nmTabelaContrato;
        $queryFrom .= "\n ON ";
        $queryFrom .= $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrAnoContrato . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrAnoContrato;
        $queryFrom .= "\n AND ";
        $queryFrom .= $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrTipoContrato . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrTipoContrato;
        $queryFrom .= "\n AND ";
        $queryFrom .= $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrCdContrato . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrCdContrato;
        $queryFrom .= "\n AND ";
        $queryFrom .= $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrCdEspecieContrato . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrCdEspecieContrato;
        $queryFrom .= "\n AND ";
        $queryFrom .= $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrSqEspecieContrato . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrSqEspecieContrato;
        $queryFrom .= "\n AND ";
        $queryFrom .= "$nmTabelaContrato." . vocontrato::$nmAtrInDesativado . "= 'N'";
        
        $queryFrom .= "\n LEFT JOIN " . $nmTabelaPessoaContrato;
        $queryFrom .= "\n ON ";
        $queryFrom .= $nmTabelaPessoaContrato . "." . vopessoa::$nmAtrCd . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrCdPessoaContratada;
        $queryFrom .= "\n AND ";
        $queryFrom .= $nmTabelaPessoaContrato . "." . vopessoa::$nmAtrInDesativado . "= 'N'";
        
        $queryFrom .= "\n LEFT JOIN " . $nmTabelaPAAP;
        $queryFrom .= "\n ON " . $nmTabelaDemanda . "." . voDemanda::$nmAtrCd . "=" . $nmTabelaPAAP . "." . voPA::$nmAtrCdDemanda;
        $queryFrom .= "\n AND " . $nmTabelaDemanda . "." . voDemanda::$nmAtrAno . "=" . $nmTabelaPAAP . "." . voPA::$nmAtrAnoDemanda;
        
        $filtro = new filtroManterDemanda ( false );
        // var_dump($vo);
        $filtro->vodemanda->cd = $vo->cd;
        $filtro->vodemanda->ano = $vo->ano;
        $filtro->vodemanda->sqHist = $vo->sqHist;
        $filtro->TemPaginacao = false;
        $filtro->isHistorico = $isHistorico;
        
        return parent::consultarFiltro ( $filtro, $querySelect, $queryFrom, false );
    }
    function consultarDemandaContrato($vo) {
        $isHistorico = $vo->isHistorico ();
        
        $nmTabelaDemanda = voDemanda::getNmTabelaStatic ( $isHistorico );
        $nmTabelaDemandaContrato = voDemandaContrato::getNmTabelaStatic ( false );
        $nmTabelaContrato = vocontrato::getNmTabelaStatic ( false );
        $nmTabelaPessoaContrato = vopessoa::getNmTabelaStatic ( false );
        
        $querySelect = "SELECT ";
        $querySelect .= $nmTabelaDemanda . ".*,";
        $querySelect .= $nmTabelaDemandaContrato . ".*";
        $queryFrom = " FROM " . $nmTabelaDemanda;
        
        $queryFrom .= "\n INNER JOIN ";
        $queryFrom .= $nmTabelaDemandaContrato;
        $queryFrom .= "\n ON " . $nmTabelaDemanda . "." . voDemanda::$nmAtrAno . " = " . $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrAnoDemanda;
        $queryFrom .= "\n AND " . $nmTabelaDemanda . "." . voDemanda::$nmAtrCd . " = " . $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrCdDemanda;
        
        $queryFrom .= "\n LEFT JOIN " . $nmTabelaContrato;
        $queryFrom .= "\n ON ";
        $queryFrom .= $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrAnoContrato . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrAnoContrato;
        $queryFrom .= "\n AND ";
        $queryFrom .= $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrTipoContrato . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrTipoContrato;
        $queryFrom .= "\n AND ";
        $queryFrom .= $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrCdContrato . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrCdContrato;
        $queryFrom .= "\n AND ";
        $queryFrom .= $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrCdEspecieContrato . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrCdEspecieContrato;
        $queryFrom .= "\n AND ";
        $queryFrom .= $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrSqEspecieContrato . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrSqEspecieContrato;
        /*
         * $queryJoin .= "\n AND ";
         * $queryJoin .= $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrCdEspecieContrato . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrCdEspecieContrato;
         * $queryJoin .= "\n AND ";
         * $queryJoin .= $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrSqEspecieContrato . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrSqEspecieContrato;
         */
        
        $queryFrom .= "\n LEFT JOIN " . $nmTabelaPessoaContrato;
        $queryFrom .= "\n ON ";
        $queryFrom .= $nmTabelaPessoaContrato . "." . vopessoa::$nmAtrCd . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrCdPessoaContratada;
        
        $filtro = new filtroManterDemanda ( false );
        // var_dump($vo);
        $filtro->vodemanda->cd = $vo->cd;
        $filtro->vodemanda->ano = $vo->ano;
        $filtro->vodemanda->sqHist = $vo->sqHist;
        $filtro->TemPaginacao = false;
        $filtro->isHistorico = $isHistorico;
        
        return parent::consultarFiltro ( $filtro, $querySelect, $queryFrom, false );
    }
    function consultarUsuarioDaDemandaPorTipo($filtro, $cdResponsavelDemanda = null, $tpUsuario = null) {
        // static::$FLAG_PRINTAR_SQL = true;
        if (! isAtributoValido ( $tpUsuario )) {
            $tpUsuario = voDemanda::$nmAtrCdPessoaRespRevisor;
        }
        
        $incaracteristicas = dominioUsuarioCaracteristicas::getDescricaoStatic ( $tpUsuario, dominioUsuarioCaracteristicas::getColecaoTipoUsuario () );
        
        $nmTabelaDemanda = voDemanda::getNmTabelaStatic ( false );
        $nmTabelaWPUsers = vousuario::getNmTabela ();
        $nmTabelaUsuarioInfo = voUsuarioInfo::getNmTabela ();
        $nmTabelaMeDiaDiasDemanda = "TABELA_DIAS_RESP_EM_ACAO";
        $nmAtributoDiasEmAcao = "nmAtributoDiasEmAcao";
        
        $nmTabelaUsuariosFinal = "nmTabelaUsuariosFinal";
        // $nmTabelaUsuarioInfo = voUsuarioInfo::getNmTabela();
        
        $arrayColunasRetornadasParaSomar = array (
                "SUM(NUMERO) AS " . filtroConsultarDemandaGestao::$NmColNumTotalDemandas,
                vousuario::$nmAtrName,
                vousuario::$nmAtrID
        );
        
        $colunasRetorno = getSQLStringFormatadaColecaoIN ( $arrayColunasRetornadasParaSomar );
        $queryusuarios .= "SELECT $nmTabelaWPUsers.* FROM $nmTabelaWPUsers INNER JOIN $nmTabelaUsuarioInfo
				ON $nmTabelaWPUsers." . vousuario::$nmAtrID . "=" . "$nmTabelaUsuarioInfo." . vousuario::$nmAtrID . " WHERE " . getSQLBuscarStringCampoSeparador ( $incaracteristicas, voUsuarioInfo::$nmAtrInCaracteristicas );
        
        if (isAtributoValido ( $cdResponsavelDemanda )) {
            $queryusuarios .= " AND $nmTabelaWPUsers." . vousuario::$nmAtrID . " <> $cdResponsavelDemanda ";
        }
        
        $numerodemanda = getSQLCASEBooleano ( voDemanda::$nmAtrAno . " IS NOT NULL ", 1, 0 ) . " AS NUMERO ";
        $queryJoin .= "SELECT $numerodemanda,$nmTabelaUsuariosFinal.* FROM ($queryusuarios) $nmTabelaUsuariosFinal ";
        $queryJoin .= "\n LEFT JOIN $nmTabelaDemanda ";
        $queryJoin .= "\n ON ";
        $queryJoin .= "$nmTabelaDemanda." . $tpUsuario . "=" . $nmTabelaUsuariosFinal . "." . vousuario::$nmAtrID;
        $queryJoin .= " AND $nmTabelaDemanda." . voDemanda::$nmAtrInDesativado . "='N'";
        
        $queryJoin = "SELECT $colunasRetorno FROM ($queryJoin) TAB_TESTE";
        
        // aqui sera substituido pelo filtro
        /*
         * $queryJoin .= filtroManter::$CD_CAMPO_SUBSTITUICAO;
         *
         * $arraySubstituicao = array(
         * filtroManter::$CD_CAMPO_SUBSTITUICAO => $filtro->getSQLFiltroPreenchido(),
         * );
         * $filtro->sqlFiltrosASubstituir = $arraySubstituicao;
         */
        
        $queryJoin .= " GROUP BY " . voUsuarioInfo::$nmAtrID;
        $filtro->cdAtrOrdenacao = filtroConsultarDemandaGestao::$NmColNumTotalDemandas . " ASC," . vousuario::$nmAtrName . " DESC ";
        
        if ($filtro->cdAtrOrdenacao != null) {
            $queryJoin .= " ORDER BY " . $filtro->cdAtrOrdenacao . " " . $filtro->cdOrdenacao;
        }
        
        // echo $query;
        $retorno = parent::consultarFiltroPorSubstituicao ( $filtro, $queryJoin );
        return $retorno;
    }
    
    /**
     * consulta do proximo responsavel em demandas
     *
     * @return string
     */
    function consultarProximoUsuarioDemanda($filtro, $cdResponsavelDemanda = null, $nmAtributoUsuDemanda = null, $cdSetorVinculado = null) {
        //static::$FLAG_PRINTAR_SQL = true;
        if (! isAtributoValido ( $nmAtributoUsuDemanda )) {
            $nmAtributoUsuDemanda = voDemanda::$nmAtrCdPessoaRespRevisor;
        }
        
        // $incaracteristicas = dominioUsuarioCaracteristicas::getDescricaoStatic($nmAtributoUsuDemanda,dominioUsuarioCaracteristicas::getColecaoTipoUsuario());
        $array = dominioUsuarioCaracteristicas::getColecaoTipoUsuario ( dominioFilaUsuarioDistribuicao::getCdFilaDistribuicao ( $filtro->vodemanda ) );
        $incaracteristicas =  $array[$nmAtributoUsuDemanda];
        /*
         * if(filaapost){
         * $incaracteristicas[] = apoio;
         * }
         */
        $sqlDemandaAlternativo = dominioFilaUsuarioDistribuicao::getSQLTabelaDemanda ( $filtro->vodemanda );
        // varDumpAdmin($sqlDemandaAlternativo);
        $filtro->sqlDemandaAlternativo = $sqlDemandaAlternativo;
        
        $nmTabelaDemanda = voDemanda::getNmTabelaStatic ( false );
        $nmTabelaWPUsers = vousuario::getNmTabela ();
        $nmTabelaUsuarioInfo = voUsuarioInfo::getNmTabela ();
        
        $nmTabelaUsuariosFinal = "nmTabelaUsuariosFinal";
        $nmTabelaNumDemandas = "nmTabelaNumDemandas";
        $numero = filtroConsultarDemandaGestao::$NmColNumTotalDemandas;
        
        // permite incluir o apoio como resp
        /*
         * $isAPOST = dominioFilaUsuarioDistribuicao::getCdFilaDistribuicao($filtro->vodemanda) == dominioFilaUsuarioDistribuicao::$CD_AP;
         * if($isAPOST){
         * $where_comp_carac = " OR " . getSQLBuscarStringCampoSeparador(dominioUsuarioCaracteristicas::$CD_ADMINISTRATIVO, voUsuarioInfo::$nmAtrInCaracteristicas);
         * }
         */
        // selecao usu apoio permite ser o mesmo resp
        $isusuapoio = $nmAtributoUsuDemanda == voDemanda::$nmAtrCdPessoaRespApoio;
        if (! $isusuapoio && isAtributoValido ( $cdResponsavelDemanda )) {
            $where_comp = " AND $nmTabelaWPUsers." . vousuario::$nmAtrID . " <> $cdResponsavelDemanda ";
        }
        if (isAtributoValido ( $cdSetorVinculado )) {
            $where_comp .= " AND $nmTabelaUsuarioInfo." . voUsuarioInfo::$nmAtrCdSetorVinculo . " = $cdSetorVinculado ";
        }
        
        $queryusuarios .= static::getSQLTabelaUsuarios ( $nmTabelaWPUsers, $nmTabelaUsuarioInfo, "$nmTabelaWPUsers.*,
				$nmTabelaUsuarioInfo." . voUsuarioInfo::$nmAtrInCaracteristicas, $incaracteristicas, $where_comp, "AND", $where_comp_carac );
        
        $nmTabelaContratoDemanda = voDemandaContrato::getNmTabelaStatic ( false );
        $numerodemanda = getSQLCASEBooleano ( "$nmTabelaDemanda." . voDemanda::$nmAtrAno . " IS NOT NULL ", 1, 0 );
        $queryDemanda .= "SELECT $numerodemanda AS $numero,$nmAtributoUsuDemanda FROM $nmTabelaDemanda";
        $queryDemanda .= "\n LEFT JOIN $nmTabelaContratoDemanda ";
        $queryDemanda .= "\n ON ";
        $queryDemanda .= "$nmTabelaDemanda." . voDemandaContrato::$nmAtrAnoDemanda . "=" . $nmTabelaContratoDemanda . "." . voDemandaContrato::$nmAtrAnoDemanda;
        $queryDemanda .= "\n AND ";
        $queryDemanda .= "$nmTabelaDemanda." . voDemandaContrato::$nmAtrCdDemanda . "=" . $nmTabelaContratoDemanda . "." . voDemandaContrato::$nmAtrCdDemanda;
        $queryDemanda .= " AND $nmTabelaDemanda." . voDemanda::$nmAtrInDesativado . "='N'\n";
        // aqui sera substituido pelo filtro
        $queryDemanda .= filtroManter::$CD_CAMPO_SUBSTITUICAO;
        $queryDemanda = "SELECT SUM($numero) AS $numero,$nmAtributoUsuDemanda FROM ($queryDemanda) TAB1 GROUP BY $nmAtributoUsuDemanda";
        
        $ID_USU = vousuario::$nmAtrID;
        $dadosUsuario [] = vousuario::$nmAtrName;
        $dadosUsuario [] = $ID_USU;
        $arrayAtributos [] = $numero;
        $arrayAtributos [] = 0;
        $arrayColunasRetornadasParaSomar [] = getSQLCOALESCE ( $arrayAtributos );
        $arrayColunasRetornadasParaSomar = array_merge ( $arrayColunasRetornadasParaSomar, $dadosUsuario );
        $colunasRetorno = getSQLStringFormatadaColecaoIN ( $arrayColunasRetornadasParaSomar );
        
        $atribFator = getSQLCOALESCE(array("fator",0), "fator");
        $groupby = " GROUP BY $ID_USU";
        $queryJoin .= "SELECT $atribFator, $colunasRetorno FROM ($queryusuarios) $nmTabelaUsuariosFinal ";
        $queryJoin .= "LEFT JOIN ($queryDemanda) $nmTabelaNumDemandas ";
        $queryJoin .= "\n ON $nmTabelaUsuariosFinal.$ID_USU =  $nmTabelaNumDemandas.$nmAtributoUsuDemanda ";
        
        /***** SCRIPT FATOR POR USUARIO***************/
        //query de correcao de fator para os usuarios que fecham mais demandas
        $filtrogeral = $filtro->getSQLFiltroPreenchido ();
        $filtrogeral = filtroManter::removeSQLFiltroPorAtributo($filtrogeral, voDemanda::$nmAtrSituacao);
        //varDumpAdmin($filtrogeral);
        $queryCorrecaoFator = dbUsuarioInfo::getSQLCorrecaoFatorUsuario($filtrogeral);
        $nmtabFATOR = "TAB_FATOR";
        $queryJoin .= "LEFT JOIN ($queryCorrecaoFator) $nmtabFATOR ";
        $queryJoin .= "\n ON $nmTabelaUsuariosFinal.$ID_USU = $nmtabFATOR.id_resp ";
        /********************/
        
        $queryJoin .= " $groupby ";
        
        $filtro->cdAtrOrdenacao = "fator ASC, $numero ASC," . vousuario::$nmAtrName . " DESC ";
        if ($filtro->cdAtrOrdenacao != null) {
            $queryJoin .= " ORDER BY " . $filtro->cdAtrOrdenacao . " " . $filtro->cdOrdenacao;
        }
        $arraySubstituicao = array (
                filtroManter::$CD_CAMPO_SUBSTITUICAO => $filtro->getSQLFiltroPreenchido ()
        );
        //varDumpAdmin($arraySubstituicao);
        $filtro->sqlFiltrosASubstituir = $arraySubstituicao;
        
        //varDumpAdmin($queryJoin);
        $retorno = parent::consultarFiltroPorSubstituicao ( $filtro, $queryJoin );
        return $retorno;
    }
    
    /**
     * tabela recupera os dados dos usuarios
     *
     * @param string $atributos_retorno
     * @param string $incaracteristicas
     * @return string
     */
    static function getSQLTabelaUsuarios($nmTabelaWPUsers, $nmTabelaUsuarioInfo, $atributos_retorno, $incaracteristicas, $where_comple = null, $operador_carac = "AND", $sqlComplementoWHERECaracteristicas = null) {
        $sqlWhereCaracteristicas = getSQLBuscarStringCampoSeparador ( $incaracteristicas, voUsuarioInfo::$nmAtrInCaracteristicas, $operador_carac );
        if (isAtributoValido ( $sqlComplementoWHERECaracteristicas )) {
            $sqlWhereCaracteristicas = "($sqlWhereCaracteristicas $sqlComplementoWHERECaracteristicas)";
        }
        
        $queryusuarios .= "SELECT $atributos_retorno FROM $nmTabelaWPUsers INNER JOIN $nmTabelaUsuarioInfo
		ON $nmTabelaWPUsers." . vousuario::$nmAtrID . "=" . "$nmTabelaUsuarioInfo." . vousuario::$nmAtrID . " WHERE $sqlWhereCaracteristicas " . $where_comple;
        
        // varDumpAdmin($queryusuarios);
        return $queryusuarios;
    }
    function consultarTelaConsultaDemandaUsuario($filtro) {
        //static::$FLAG_PRINTAR_SQL = true;
        $nmTabelaDemanda = voDemanda::getNmTabelaStatic ( false );
        $nmTabelaWPUsers = vousuario::getNmTabela ();
        $nmTabelaUsuarioInfo = voUsuarioInfo::getNmTabela ();
        
        $numDemandas = "COUNT(*)";
        $arrayColunasRetornadas = array (
                "$nmTabelaWPUsers." . vousuario::$nmAtrName,
                "$nmTabelaWPUsers." . vousuario::$nmAtrID,
                "$numDemandas  AS " . filtroConsultarDemandaGestao::$NmColNumTotalDemandas
        );
        
        $arrayGroupby = array (
                $nmTabelaDemanda . "." . voDemanda::$nmAtrCdPessoaRespUNCT
        );
        
        // pega o usuario responsavel da UNCT
        $queryJoin .= "\n LEFT JOIN $nmTabelaWPUsers ";
        $queryJoin .= "\n ON ";
        $queryJoin .= $nmTabelaDemanda . "." . voDemanda::$nmAtrCdPessoaRespUNCT . "=" . $nmTabelaWPUsers . "." . vousuario::$nmAtrID;
        
        $queryJoin .= "\n LEFT JOIN $nmTabelaUsuarioInfo ";
        $queryJoin .= "\n ON ";
        $queryJoin .= $nmTabelaUsuarioInfo . "." . voUsuarioInfo::$nmAtrID . "=" . $nmTabelaWPUsers . "." . vousuario::$nmAtrID;
        $queryJoin .= "\n AND ";
        $queryJoin .= $nmTabelaUsuarioInfo . "." . voUsuarioInfo::$nmAtrInDesativado . "='N'";
        
        $filtro->groupby = $arrayGroupby;
        
        $retorno = parent::consultarMontandoQueryTelaConsulta ( new voDemanda (), $filtro, $arrayColunasRetornadas, $queryJoin );
        return $retorno;
    }
    function consultarPAAPDemanda($vo, $validarUnicoPAAP = true) {
        // $vo = new voDemanda();
        $voPA = null;
        $filtro = new filtroManterPA ( false );
        $filtro->anoDemanda = $vo->ano;
        $filtro->cdDemanda = $vo->cd;
        $dbpa = new dbPA ();
        $colecao = $dbpa->consultarPAAP ( new voPA (), $filtro );
        // var_dump($filtro);
        if (! isColecaoVazia ( $colecao )) {
            if (count ( $colecao ) > 1 && $validarUnicoPAAP) {
                throw new excecaoMaisDeUmRegistroRetornado ( "A consulta de PAAP trouxe mais de um registro para esta demanda." );
            }
            
            $registro = $colecao [0];
            $voPA = new voPA ();
            $voPA->getDadosBancoPorChave ( $registro );
        }
        
        return $voPA;
    }
    
    function isExclusaoPermitida($vo, $textoFuncao, $naoValidar = false) {
        // verifica se o setor atual eh igual ao setor de origem
        $filtro = new filtroManterDemanda ( false );
        $filtro->vodemanda = new voDemanda ();
        $filtro->vodemanda->cd = $vo->cd;
        $filtro->vodemanda->ano = $vo->ano;
        
        $colecao = $this->consultarTelaConsulta ( $vo, $filtro );
        $retorno = false;
        if (! isColecaoVazia ( $colecao )) {
            
            $vocontratoDemanda = $vo->getContrato ();
            // varDumpAdmin($vocontratoDemanda);
            if ($vocontratoDemanda != null) {
                $vocontratoDemanda = getVOContratoDemandaPorChave ( $vo, false );
            }
            
            $voevento = new voContratoEvento ();
            if ($vocontratoDemanda != null) {
                $isMater = $vocontratoDemanda->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER;
                $voevento->vocontrato = clone $vocontratoDemanda;
                $colecaEventos = getColecaoContratoEvento ( $voevento, true, null, "0,01" );
                // considerando que o MATER eh o unico termo que permite mais de uma demanda, a exclusao da demanda sera feita a criterio do analista
                if (! $isMater) {
                    if (! isColecaoVazia ( $colecaEventos )) {
                        throw new excecaoGenerica ( "Remova o termo relacionado na funcao '" . voContratoEvento::getTituloJSP () . "', dado seu arquivamento.|" . $vocontratoDemanda->getCodigoContratoFormatado ( true ) );
                    }
                    //manda excluir se tiver assinado
                    if ($vocontratoDemanda->inDesativado == 'N' && isAtributoValido($vocontratoDemanda->dtAssinaturaSQL)) {
                        throw new excecaoGenerica ( "Remova a data de assinatura ou o termo relacionado na funcao '" . vocontrato::getTituloJSP () . "', dado seu arquivamento.|" . $vocontratoDemanda->getCodigoContratoFormatado ( true )
                                , 0
                                , null
                                ,$vocontratoDemanda );
                    }
                }
            }
            
            //$vousuinfo = new voUsuarioInfo();
            $vousuinfo = getVOUsuarioInfoLogado();
            $retorno = $vousuinfo->cdSetorVinculo == dominioSetor::$CD_SETOR_GEAC;
            if (! $retorno) {
                throw new excecaoGenerica("Usuário não tem permissão para a operação.");
            }
            
        } else {
            throw new excecaoGenerica ( "Demanda não encontrada. Verifique com o " . voMensageria::$EXCELENTISSIMO_SR_DOUTOR );
        } // else echo "COLECAO VAZIA";
        
        return $retorno;
    }
    
    static function validarDadosDemanda($voDemanda) {
        /*$array = $voDemanda->getValoresAtributosObrigatorios ();
         static::validarDadosEntidadeArray ( $array );*/
        $voDemanda->validarDadosEntidadeInstancia();
    }
    
    /**
     *
     * @param vocontrato $voContrato
     * @param voContratoInfo $vocontratoInfo
     * @param voDemanda $vodemanda
     */
    static function validarDadosContrato($voContrato, $vocontratoInfo=null, &$vodemanda = null, $voContratoMATER=null) {
        if($voContrato != null){
            //varDumpAdmin($vocontratoInfo);
            //$voContrato = new vocontrato();
            $array = $voContrato->getValoresAtributosObrigatorios ( $vocontratoInfo, $vodemanda );
            // var_dump($array);
            //static::validarDadosEntidadeArray ( $array );
            //aqui valida retornando o link para a entidade!
            $voContrato->validarDadosEntidadeInstancia($array);
            
            validarEmpenhosContrato ( $voContrato );
            // throw new excecaoAlteracaoEspecificaInvalida("CAAAAAAAAAAAALMA");
            
            $isAdesaoSAD = $voContrato->tipo == dominioTipoContrato::$CD_TIPO_ADESAO_SAD;
            $isconvenio = in_array ( $voContrato->tipo, dominioTipoContrato::getColecaoConvenios () );
            $inCaracteristicas = $voContrato->inCaracteristicas;
            if(!isAtributoValido($inCaracteristicas)){
                throw new excecaoAtributoObrigatorio("As características do termo são de informação obrigatória!", null, $voContrato);
            }
            
            $isTAC = isTAC($voContrato);
            $cdEspecie = $voContrato->cdEspecie;

            $arrayCadastroLicon = isInclusaoSistemasExternosValidaArray($voContrato, $vocontratoInfo);
            $isEspecieCadastrarLicon = $arrayCadastroLicon[0];
            $isCadastroSistemasExternosValido = $arrayCadastroLicon[1];                        
            
            //conforme art 14 RESOLUÇÃO tricunal de contas pe TC Nº 231, DE 27 DE MARÇO DE 2024
            //$vocontratoInfo = new voContratoInfo();
            if($vocontratoInfo != null){
                $isDispensaValorCadastroRemessaTCE = $vocontratoInfo->vopl->cdDispensaArtigo == dominioDispensaLicitacao::$CD_ART75_IouII_NLC;
            }
            
            $iscadastrarlicon = ! $isAdesaoSAD &&  $isEspecieCadastrarLicon && $voContrato->anoContrato >= 2013;
            
            //$voContrato = new vocontrato();
            if($vodemanda != null){
                //$vodemanda = new voDemanda();
                if($isAdesaoSAD){
                    $dstipo = dominioTipoContrato::getDescricao($voContrato->tipo);
                    $vodemanda->acrescentarMsgComplementarRetornoTela("Termo '$dstipo' prescinde de cadastro no Remessa TCE.");
                }
            }
            
            $temRemessaTCE = isAtributoValido($voContrato->idRemessaTCE);
            if(!$temRemessaTCE){
                if ($iscadastrarlicon && !$isCadastroSistemasExternosValido){
                    $volicon = new voContratoLicon ();
                    throw new excecaoGenerica ( "Fechamento não permitido: regularize o cadastro na função '" . $volicon->getTituloJSPComLinkPesquisa() . "'." );
                }
            }else{
                //varDumpAdmin($voContratoMATER);
                validaEstagioContratoTCE($voContratoMATER, dominioEstagioRemessaTCE::getColecaoEstagioRemessaValida());
            }
            
            $isProgramaIntegridadeObrigatorio = isContratoProgramaIntegridadeObrigatorio($voContrato, $vocontratoInfo);
            if($isProgramaIntegridadeObrigatorio && $iscadastrarlicon){
                $existeDocPlanoIntegridade = getDocumentoContrato ( $voContrato, dominioTpDocumento::$CD_TP_DOC_PLANO_INTEGRIDADE) != null;
                if (!$existeDocPlanoIntegridade) {
                    throw new excecaoAtributoObrigatorio ( "Plano de Integridade obrigatório: inclua o documento/evidência '" . dominioTpDocumento::$DS_TP_DOC_PLANO_INTEGRIDADE . "' na demanda.", null, $vodemanda );
                }
            }
        }else{
            throw new excecaoAtributoObrigatorio("Contrato obrigatório para análise dos dados.");
        }
    }
    
    static function validarDadosContratada($voDemanda, $vocontratoDemanda) {
        $vopessoa = getVOPessoaContratadaContrato ( $vocontratoDemanda );
        
        voentidade::validarDadosEntidadeVO ( $vopessoa );
        
        $isCaracteristicaInvalida = ! isContratadaAssinaPeloSEI ( $vopessoa );
        $isAdesaoSAD = $vocontratoDemanda->tipo == dominioTipoContrato::$CD_TIPO_ADESAO_SAD;
        $validaAssinaturaSEI = ! $isAdesaoSAD;
        
        $isTermoAssinadoSEI = $validaAssinaturaSEI && existePeloMenosUmItemNoArrayOuString ( dominioFaseDemanda::$CD_ASSINADO_SEI, $voDemanda->fase );
        $isApostilamento = $vocontratoDemanda->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_APOSTILAMENTO;
        // $vocontratoDemanda = new vocontrato();
        $isConvenio = in_array ( $vocontratoDemanda->tipo, dominioTipoContrato::getColecaoConvenios () );
        
        $obs = $vopessoa->obs;
        $obs = strtoupper ( str_replace ( " ", "", $obs ) );
        $msgIncidente = strtoupper ( str_replace ( " ", "", vopessoa::$MSG_INCIDENTE_PADRAO ) );
        $isIncidenteDispensado = existeStr1NaStr2 ( strtoupper ( constantes::$DS_OPCAO_NAO_INFORMADO ), $obs );
        $isNumIncidenteCadastroInformado = existeStr1NaStr2 ( $msgIncidente, $obs ) && ! $isIncidenteDispensado;
        
        if ($isTermoAssinadoSEI && (($isCaracteristicaInvalida && ! $isApostilamento) || ! $isNumIncidenteCadastroInformado)) {
            if (! $isNumIncidenteCadastroInformado) {
                $msgcomplementar = "Fechamento não permitido: preencha os campos da contratada que se referem aos dados de assinatura no SEI.";
                $msgcomplementar .= "<br>Na mesma tela, se certifique de preencher o número do incidente que originou o cadastro do fornecedor externo no SEI no campo 'observações'.";
            }
            throw new excecaoGenerica ($msgcomplementar, 0, null, $vopessoa);
        }
        
        if (! $isConvenio && ! $isAdesaoSAD) {
            $vopessoa->validaRepresentante ();
        }
    }
    
    /**
     *
     * @param vodemanda $vo
     * @param voContratoInfo $vocontratoInfo
     * @param vocontrato $voContratoDemandaAtualizado eh o contrato atualizado que vem da tela
     * @return array
     */
    function validarGenerico(&$vo, ?voContratoInfo &$vocontratoInfo = null, &$voContratoDemandaAtualizado = null) {
        // $vo = new voDemandaTramitacao();
        $vocontrato = $vo->getContrato ();
        
        $tipoDemanda = $vo->tipo;
        $tpDemandaContrato = $vo->tpDemandaContrato;
        $isDemandaTpContrato = $tipoDemanda == dominioTipoDemanda::$CD_TIPO_DEMANDA_CONTRATO;
        
        $isDemandaContratoObrigatorio = dominioTipoDemanda::isDemandaContratoObrigatorio($vo);
        
        $isTipoDemandaMinuta = $tipoDemanda == dominioTipoDemanda::$CD_TIPO_DEMANDA_MINUTA;
        $isDemandaTACSemContrato = $tipoDemanda == dominioTipoDemanda::$CD_TIPO_DEMANDA_TAC;
        $temcontrato = isContratoValido ( $vocontrato );
        
        $isTAC = isTAC($vocontrato) || $tipoDemanda == dominioTipoDemanda::$CD_TIPO_DEMANDA_TAC;
        
        //throw new excecaoGenerica("caaaaaaaaaaalma " . $vo->cdPessoaRespUNCT);
        if($temcontrato){
            $cdEspecie = $vocontrato->cdEspecie;
            $tipoContrato = $vocontrato->tipo;
            $isTpTermoTAC = $tipoContrato == dominioTipoContrato::$CD_TIPO_TAC;
        }
        
        if ($isDemandaTpContrato || $temcontrato) {
            $dbcontrato = new dbcontrato();
            $dbcontratoinfo = new dbContratoInfo();
            $dbcontrato->copiarConexao($this);
            $dbcontratoinfo->copiarConexao($this);
            
            // usa a conexao do dbdemanda porque o contrato pode ter sofrido alteracao
            // como ocorre quando a funcao dbdemandatramitacao->atualizarDemandaPublicacao eh chamada
            try{
                if($temcontrato){
                    $vocontratoclone = clone $vocontrato;
                }
                $vocontratopk = $dbcontrato->consultarPorChaveVO($vocontratoclone);
            }catch (Exception){
                $vo->acrescentarMsgComplementarRetornoTela("Não esqueça de cadastrar o termo!");
            }
            
            if($temcontrato && ($vocontratoInfo == null || !$vocontratoInfo->isContratoValido())){
                try{
                    //$vocontratoInfo = $dbcontratoinfo->consultarPorChaveVO(clone $vocontrato->getVOContratoInfo());
                    //trocou a consulta por chave pela da tela de detalhamento, pra trazer mais dados
                    //$dbcontratoinfo::$FLAG_PRINTAR_SQL = true;
                    $registroinfo = $dbcontratoinfo->consultarPorChaveTela(clone $vocontrato->getVOContratoInfo(), false);
                    //$dbcontratoinfo::$FLAG_PRINTAR_SQL = false;
                    $vocontratoInfo = new voContratoInfo();
                    $vocontratoInfo->getDadosBanco($registroinfo);
                }catch (Exception){
                    $vo->acrescentarMsgComplementarRetornoTela("Não esqueça de cadastrar as info.gerais!");
                }
            }
            
            $isProrrog = isAtributoValido ( $tpDemandaContrato ) && existeItemNoArrayOuString ( dominioTipoDemandaContrato::$CD_TIPO_PRORROGACAO, $tpDemandaContrato );
            
            $isDemandaReajuste = isAtributoValido ( $tpDemandaContrato ) && existePeloMenosUmItemNoArrayOuString(array_keys(dominioTipoDemandaContrato::getColecaoAlteraVLUnitario()), $tpDemandaContrato);
            $isDemandaMater = isAtributoValido ( $tpDemandaContrato ) && existePeloMenosUmItemNoArrayOuString(dominioTipoDemandaContrato::$CD_TIPO_MATER, $tpDemandaContrato);
            $isTermoMater = isMaterContrato($vocontrato);
            if($temcontrato){
                $isReajusteNaoNumerado = isDemandaReajustamentoNaoNumerado($vo);
            }
            
            $isApost = $vocontrato!= null && $vocontrato->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_APOSTILAMENTO;
            $isSituacaoSistemasExternos = $vo->situacao == dominioSituacaoDemanda::$CD_SITUACAO_AGUARDANDO_LICON;
            $isSituacaoPublicacao = $vo->situacao == dominioSituacaoDemanda::$CD_SITUACAO_EM_PUBLICACAO; 
            $isSituacaoArquivar = $vo->situacao == dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_ARQUIVADA;
            $isSituacaoFechada = isSituacaoDemandaFechada($vo->situacao);
            
            //reajuste verifica se o termo foi assinado tb
            $vaiValidarcontrato = $isSituacaoPublicacao || $isSituacaoFechada || $isSituacaoSistemasExternos || $isProrrog || $isDemandaReajuste;
            
            if($temcontrato){
                if ($isTipoDemandaMinuta) {
                    $msg = "Demandas do tipo '" . dominioTipoDemanda::getDescricao($tipoDemanda) . "' devem ser cadastradas quando NÃO houver contrato relacionado.";
                    throw new excecaoGenerica ( $msg );
                }
            }elseif($isDemandaContratoObrigatorio){
                throw new excecaoGenerica ( "Demanda de contrato exige o registro do termo e suas informações." );
            }
            
            if (!isAtributoValido($tpDemandaContrato) || isColecaoVazia ( $tpDemandaContrato )) {
                throw new excecaoAtributoObrigatorio("Tipo da demanda ('".toString($tpDemandaContrato)."') de contrato obrigatório.", null, $vo);
            }
            
            $isconvenio = in_array ( $vocontratoInfo->tipo, dominioTipoContrato::getColecaoConvenios () );
            if($isSituacaoPublicacao){
                /*$isNLCC = $vocontratoInfo->cdRegramentoPL == dominioLeiRegramentoPL::$CD_LEI_14133;
                if($isNLCC && !isAtributoValidoNenhum($vocontratoInfo->plContratacaoPNCP)){
                    throw new excecaoAtributoObrigatorio("Informe o código da contratação PNCP.", null, $vocontratoInfo);
                }*/
                
                if(!$isconvenio && !isAtributoValidoNenhum($vocontratoInfo->contratoPEIntegrado)){
                    throw new excecaoAtributoObrigatorio("Informe o código do contrato registrado no PEI.", null, $vocontratoInfo);
                }                                
                // varDumpAdmin($vocontratoDemanda);
                //isso pq com a nova lei, eh possivel haver apostilamento de prorrogacao, que deve ser publicado
                //if (! $isApostilamento) {
                static::validaPublicacao ( clone $vo, $vocontratopk );
                /*}else{
                 throw new excecaoGenerica ("Alteração para Publicação ainda não permitida. Valide a solicitação com a gestão!", 0, null, $vo);
                 }*/
            }
            
            //IMPEDE INCLUSAO DE DEMANDA ESPECIE AJUSTE DE CONTAS
            $isEspecieAjusteContas = $cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_TERMOAJUSTE;
            if($isEspecieAjusteContas){
                $dsTAC = dominioEspeciesContrato::$DS_ESPECIE_CONTRATO_TERMOAJUSTE;
                $dsTACDemanda = getVarComoString(dominioTipoDemanda::getDescricao(dominioTipoDemanda::$CD_TIPO_DEMANDA_TAC));
                throw new excecaoAtributoInvalido("Demanda '$dsTAC' não permitida.<br>Utilize o tipo de demanda $dsTACDemanda .", null, $vo);
            }
            
            if ($vaiValidarcontrato) {
                try {
                    if ($voContratoDemandaAtualizado == null || !$voContratoDemandaAtualizado->isContratoValido()) {
                        $voContratoDemandaAtualizado = $vocontratopk;
                    }
                    // varDumpAdmin($vocontratopk);
                    
                    $isContratoAssinado = isAtributoValido ( $vocontratopk->dtAssinatura );
                    $isContratoPublicado = isAtributoValido ( $vocontratopk->dtPublicacao );
                } catch ( Exception $ex ) {
                    // $vo = new voDemanda();
                    // throw new excecaoMetodoNaoImplementado("IDENTIFICAR PROBLEMA EMAIL DIA ANTERIOR:Demanda " . $vo->toString() . " && Contrato " . $vocontrato->toString());
                    $vocontratopk = null;
                }
            }/*else{
            $msgtemp = "Não houve consulta dos dados atualizados do termo da demanda.";
            }
            $vo->acrescentarMsgComplementarRetornoTela($msgtemp);*/
            
            //para demandas de reajuste, nao cumuladas com mater, exige-se que o mater esteja assinado
            //varDumpAdmin($voContratoDemandaAtualizado);
            $isTermoAssinado = isAtributoValido($vocontratopk->dtAssinatura);
            if($isReajusteNaoNumerado && !$isDemandaMater && !$isTermoAssinado && !$isSituacaoArquivar){
                throw new excecaoGenerica ("Demanda de reajustamento exige contrato assinado!",0, null, $vocontrato);
            }
            
            $validarPublicacao = $isSituacaoSistemasExternos && !$isApost && !$isContratoPublicado;
            // throw new excecaoAlteracaoEspecificaInvalida("$isSituacaoSistemasExternos && !$isContratoPublicado && " . $vo->situacao);
            if ($validarPublicacao) {
                //se o registro tem q ser validado, exige cadastro no remessaTCE antes
                $isRegistroValidar = isRegistroSistemasExternosValido($vocontratopk);
                if(!$isRegistroValidar){
                    throw new excecaoGenerica ( "Para a situação da demanda em questão, informe a data da publicação do termo." );
                }
            }
            
            if ($isProrrog) {
                if ($vocontratoInfo == null || !$vocontratoInfo->isContratoValido()) {
                    throw new excecaoChaveRegistroInexistente ( "Verifique a inclusão das informações GERAIS ao contrato.", null, $vocontrato);
                } else {
                    $vocontratoinfotemp = clone $vocontratoInfo;
                }
                
                if($isApost){
                    $isLeiNAOPermiteProrrogApost = $vocontratoinfotemp->cdRegramentoPL != dominioLeiRegramentoPL::$CD_LEI_14133;
                    if($isLeiNAOPermiteProrrogApost){
                        throw new excecaoAtributoInvalido ( "Contrato não permite prorrogação via apostilamento. Verifique o regramento registrado em ", null, $vocontratoinfotemp);
                    }
                }
            }
        }else if($isDemandaTACSemContrato){
            //garante que o tp da demanda sempre sera mater
            $vo->tpDemandaContrato = dominioTipoDemandaContrato::$CD_TIPO_MATER;
            //varDumpAdmin($tipoDemanda);
            if(!$isTpTermoTAC){
                throw new excecaoGenerica ("Demanda desta natureza exige numeração específica do tipo '".dominioTipoDemanda::getDescricao(dominioTipoDemanda::$CD_TIPO_DEMANDA_TAC)."'.");
            }
            if(isAtributoValido($cdEspecie) && $cdEspecie != dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER){
                throw new excecaoGenerica ("Demanda desta natureza só é permitida para termos '".dominioEspeciesContrato::getDescricao(dominioEspeciesContrato::$DS_ESPECIE_CONTRATO_MATER)."'.");
            }
        }
        
        return array($registroinfo);
    }
    
    /**
     * sobrescreve o metodo do dbprocesso porque exige uma rotina a mais
     *
     * {@inheritdoc}
     *
     * @see dbprocesso::consultarPorChaveVO()
     */
    function consultarPorChaveVO($vo, $isHistorico = false, $levantarExcecao = true) {
        $voReetorno = parent::consultarPorChaveVO ( $vo, $isHistorico );
        $voReetorno->colecaoContrato = $vo->colecaoContrato;
        return $voReetorno;
    }
    
    /**
     *
     * @param voDemanda $vo
     */
    static function validaPublicacaoARP($vo) {
        //$vo = new voDemanda();
        $inCaractDemanda = $vo->inCaracteristicas;
        $isValidar = !existeItemNoArrayOuString(dominioCaracteristicasDemanda::$CD_NAO_VALIDA_DOCS, $inCaractDemanda);
        /*varDumpAdmin($inCaractDemanda);
         throw new excecaoGenerica($inCaractDemanda);*/
        // $vo = new voDemanda();
        if($isValidar){
            if ($vo->tipo == dominioTipoDemanda::$CD_TIPO_DEMANDA_ARP) {
                $vodemandatemp = new voDemanda ();
                $vodemandatemp->ano = $vo->ano;
                $vodemandatemp->cd = $vo->cd;
                $colecaoARP = getColecaoARPPorDemanda ( $vodemandatemp );
                if (! isColecaoVazia ( $colecaoARP )) {
                    foreach ( $colecaoARP as $registro ) {
                        // se nao levantar excecao, ta validado
                        getModeloPublicacaoPreenchido ( $registro, true );
                    }
                }
                // throw new excecaoSistemaEmManutencao();
            }
        }else{
            $vo->acrescentarMsgComplementarRetornoTela("Dados da publicação não validados.");
        }
    }
    
    /**
     *
     * @param voDemanda $vo
     * @param vocontrato $vocontrato
     */
    static function validaPublicacao($vo, $vocontrato) {
        if ($vocontrato != null) {
            try {
                // echooAdmin("TESTE ASDSAD ");
                validaDemandaContratoEvento ( $vocontrato, $vo, true );
                
                $vodoctermo = getDocumentoContrato($vocontrato, dominioTpDocumento::$CD_TP_DOC_CONTRATO);
                //$vodoctermo = new voDocumento();
                $temDocPDF = $vodoctermo != null && existeArquivo($vodoctermo->getEnderecoFisico());
                //$vodocautdem = $arrayRetorno [4];
                //$caminhoArquivo = __DIR__ . '/pasta_especifica/arquivo.txt';
                if (!$temDocPDF) {
                    $msgtemp = "Gere o documento FÍSICO, relacionando-o ao termo.";
                    $msgtemp .= "<br><br>Altere o documento da lupa ao lado, incluindo o 'pdf' relacionado.";
                    throw new excecaoArquivoInexistente($msgtemp, null, $vodoctermo);
                }
                
                $arraydem = array (
                        $vocontrato->getValorChaveHTML (),
                        null,
                        true,
                        true
                );
                $arraydem [5] = $vo;                
                getDadosPublicacaoContratoArray ( $arraydem );
            } catch ( excecaoMaisDeUmRegistroRetornado $ex ) {
                ;
            }
        } else {
            // valida ARP
            static::validaPublicacaoARP ( $vo );
        }
    }
    
    /**
     * so sera permitido alterar dados da demanda (e nao da tramitacao) se as condicionantes forem resolvidas
     * @param voDemanda $vo
     * @param voDemanda $voDemandaBase
     * @throws excecaoGenerica
     */
    function validaCondicionantesJuridicas($vo, $voDemandaBase) {
        $isSituacaoPermiteTramitacaoCondicionada = ! in_array($vo->situacao, dominioSituacaoDemanda::getColecaoNaoPermiteTramitacaoCondicionada () );
        $isCondicionanteVistoBase = isAtributoValido ( $voDemandaBase->fase ) && existeItemNoArrayOuString ( dominioFaseDemanda::$CD_VISTO_JURIDICO_CONDICIONADO, $voDemandaBase->fase );
        $temVistoATJACondicionado = isAtributoValido ( $vo->fase ) && existeItemNoArrayOuString ( dominioFaseDemanda::$CD_VISTO_JURIDICO_CONDICIONADO, $vo->fase );
        $retirouCondicionante = $isCondicionanteVistoBase && ! $temVistoATJACondicionado;
        $incluiuCondicionante = ! $isCondicionanteVistoBase && $temVistoATJACondicionado;
        
        // verifica as caracteristicas de autoridade que permitem alterar a demanda e compara com as do usuario atual
        $autoridadeTramitacao = getArrayComoStringCampoSeparador ( array_keys ( dominioUsuarioCaracteristicas::getColecaoAutoridadeDemanda () ) );
        $caracteristicaUsu = getVarComoString ( getCaracteristicasUsuarioLogado () );
        $arrayCaracUSU = explode ( constantes::$CD_CAMPO_SEPARADOR, $caracteristicaUsu );
        $isAutoridadeTramitacao = false;
        foreach ( $arrayCaracUSU as $carac ) {
            if (existeStr1NaStr2ComSeparador ( $carac, $autoridadeTramitacao )) {
                $isAutoridadeTramitacao = true;
                break;
            }
        }
        
        if (! $isAutoridadeTramitacao && !$isSituacaoPermiteTramitacaoCondicionada) {
            if ($incluiuCondicionante || $retirouCondicionante) {
                throw new excecaoGenerica ( "Usuário não tem permissão para alteração da condicionante. Verifique com a autoridade superior." );
            }
            // if(!$isAutoridadeTramitacao && $temVistoATJACondicionado && !$isSituacaoPermiteTramitacaoCondicionada){
            if ($temVistoATJACondicionado) {
                throw new excecaoGenerica ( "Alteração de demanda não permitida: resolva as condicionantes ao visto jurídico, solicitando, posteriormente, liberação ao analista responsável." );
            }
        } elseif ($temVistoATJACondicionado) {
            $vo->acrescentarMsgComplementarRetornoTela(getMsgHTMLErro("ATENÇÃO: Há condicionantes a serem atendidas."));
        }
    }
    function validarAlteracao($vo) {
        $retorno = $this->validarAlteracaoMais ( $vo );
        return $retorno [0];
    }
    
    function validarSituacaoDemanda($vo, $vocontrato) {
        $retorno = true;
        //$vo = new voDemanda();
        //$vocontrato = new vocontrato();
        $situacao = $vo->situacao;
        $istpdemandacontrato = $vocontrato != null;
        if($istpdemandacontrato){
            if(!isAtributoValido($vocontrato->dtAssinaturaSQL) && in_array($situacao, dominioSituacaoDemanda::getColecaoAssinaturaContratoObrigatoria())){
                throw new excecaoGenerica("Situação da demanda exige data de assinatura do termo obrigatória.");
                $retorno = false;
            }
        }
        
        return $retorno;
    }
    
    /**
     * atualmente, $voContratoDemandaAtualizado so eh setado quando da atualizacao automatica das publicacoes
     * $vodemandatram eh opcional pro caso de precisar de informacoes da tramitacao atual quando existir
     * @param voDemandaTramitacao $vo
     * @param voDemandaContrato $voContratoDemandaAtualizado
     * @throws excecaoGenerica
     * @throws excecaoChaveRegistroInexistente
     * @throws excecaoAtributoInvalido
     * @throws excecaoAtributoObrigatorio
     * @throws excecaoAlteracaoEspecificaInvalida
     * @return array
     */
    function validarAlteracaoMais($vo, $voContratoDemandaAtualizado = null, $vodemandatram = null, $isAlteracaoTelaDemanda = true) {
        //JA CONSULTA VOINFO POR CHAVE NO VALIDARGENERICO
        $vocontratoInfo = new voContratoInfo();
        $arrayRetValidarGenerico = $this->validarGenerico ( $vo, $vocontratoInfo, $voContratoDemandaAtualizado );
        $registroinfoAtualizado = $arrayRetValidarGenerico[0];
        //varDumpAdmin($registroinfoAtualizado);
        
        $tpDemanda = $vo->tipo;
        
        $isDemandaTipoContrato = $tpDemanda == dominioTipoDemanda::$CD_TIPO_DEMANDA_CONTRATO;
        $isDemandaValidarContrato = $isDemandaTipoContrato || $tpDemanda == dominioTipoDemanda::$CD_TIPO_DEMANDA_TAC;
        
        // $vo = new voDemanda();
        $tpDemandaContrato = $vo->tpDemandaContrato;
        
        $isSituacaoARevisar = $vo->situacao == dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_A_REVISAR;
        $isSituacaoAFechar = $vo->situacao == dominioSituacaoDemanda::$CD_SITUACAO_PARA_FECHAMENTO;
        $isSituacaoArquivar = $vo->situacao == dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_ARQUIVADA;
        $isSituacaoEmPublicacao = $vo->situacao == dominioSituacaoDemanda::$CD_SITUACAO_EM_PUBLICACAO;
        $isSituacaoEmAssinatura = $vo->situacao == dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_ASSINATURA;
        $isSituacaoAberta = $vo->situacao == dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_ABERTA;
        
        $vocontratoDemanda = $vo->getContrato ();
        
        $isTermoQuitacao = $vocontratoDemanda != null && $vocontratoDemanda->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_TERMOQUITACAO;
        $isApostilamento = $vocontratoDemanda != null && $vocontratoDemanda->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_APOSTILAMENTO;
        $isReajuste = dominioTipoDemandaContrato::existePeloMenosUmaChaveColecaoNoArrayOuStrSeparador ( array_keys ( dominioTipoDemandaContrato::getColecaoReajustamento () ), $vo->tpDemandaContrato );
        
        if($isTermoQuitacao && !$isReajuste){
            $dsquitacao = dominioEspeciesContrato::$DS_ESPECIE_CONTRATO_TERMOQUITACAO;
            throw new excecaoGenerica ( "'$dsquitacao' exige características de REAJUSTAMENTO e deve ser INTEMPESTIVO!" );
        }
        
        $isAumentoDespesa = dominioTipoDemandaContrato::existePeloMenosUmaChaveColecaoNoArrayOuStrSeparador ( array_keys ( dominioTipoDemandaContrato::getColecaoAumentoDespesa () ), $vo->tpDemandaContrato );
        $isProrrog = isAtributoValido ( $tpDemandaContrato ) && existeItemNoArrayOuString ( dominioTipoDemandaContrato::$CD_TIPO_PRORROGACAO, $tpDemandaContrato );
        
        // $vo = new voDemanda();
        $voDemandaBase = $this->consultarPorChaveVO ( $vo );
        $isSituacaoNovaFechada = isSituacaoDemandaFechada ($vo->situacao) && !isSituacaoDemandaFechada ($voDemandaBase->situacao);
        $this->validaCondicionantesJuridicas ( $vo, $voDemandaBase );
        
        $vo->isResponsavelUNCTAlterado = $vo->cdPessoaRespUNCT != $voDemandaBase->cdPessoaRespUNCT;
        $vo->isResponsavelRevisorAlterado = $vo->cdPessoaRespRevisor != $voDemandaBase->cdPessoaRespRevisor;
        $vo->isResponsavelApoioAlterado = $vo->cdPessoaRespApoio != $voDemandaBase->cdPessoaRespApoio;
        if ($vo->cdPessoaRespUNCT == $vo->cdPessoaRespRevisor && isAtributoValido ( $vo->cdPessoaRespRevisor )) {
            throw new excecaoGenerica ( "Usuário de revisão deve ser diferente do usuário responsável pela demanda." );
        }
        
        // $voDemandaBase = new voDemanda();
        $situacaoDemandaBase = $voDemandaBase->situacao;
        //$naoValidarFechamento = $situacaoDemandaBase == dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_FECHADA;
        $naoValidarFechamento = isSituacaoDemandaFechada ($situacaoDemandaBase, true);
        
        $isApenasTriagem = dominioFaseDemanda::existeApenasUMItemArrayOuStrCampoSeparador ( dominioFaseDemanda::$CD_TRIAGEM, $vo->fase, true );
        $isDemandaBaseNaoRevisada = ! dominioFaseDemanda::existeItemArrayOuStrCampoSeparador ( dominioFaseDemanda::$CD_REVISAO_UNCT, $voDemandaBase->fase, true );
        $isDemandaNOVARevisada = dominioFaseDemanda::existeItemArrayOuStrCampoSeparador ( dominioFaseDemanda::$CD_REVISAO_UNCT, $vo->fase, true );
        $permiteRevisao = existePeloMenosUmaCaracteristicaUsuario (dominioFaseDemanda::getColecaoPermissaoCaracteristicasUsuario ()[dominioFaseDemanda::$CD_REVISAO_UNCT]);
        if ($isDemandaBaseNaoRevisada && $isDemandaNOVARevisada) {
            if (! $permiteRevisao) {
                throw new excecaoGenerica ( "Usuário não tem permissão para indicar revisão da demanda." );
            }
        }
        
        //$vo = new voDemandaTramitacao();
        $cdSetorDestino = $vo->cdSetorDestino;
        $cdSetorAtual = $vo->cdSetorOrigem;
        if($vodemandatram != null){
            $cdSetorAtual = $vodemandatram->cdSetorOrigem;
        }
        //$isTramMesmoSetor = $cdSetorDestino == $cdSetorAtual;
        $isTramMesmoSetor = isDemandaTramitacaoMesmoSetor($vo, $vodemandatram);
        
        //varDumpAdmin($vodemandatram);
        
        //alterado em 16/06/2025para nao validar o termo = 99, deixando tramitar a demanda qd necessario
        $isConsultarBase = isContratoValido($vocontratoDemanda, true, false);
        // consulta o contrato na base quando existir
        //if ($vocontratoDemanda != null) {
        if ($isConsultarBase){
            $isadesaoSAD = $vocontratoDemanda->tipo == dominioTipoContrato::$CD_TIPO_ADESAO_SAD;
            try {
                $vocontratoDemanda = getVOContratoDemandaPorChave ( $voDemandaBase );
                $inCaracteristicaContrato = $vocontratoDemanda->inCaracteristicas;
                // so permite tramitar com a situacao aberta
                if (! $isSituacaoAberta && ! isAtributoValido ( $inCaracteristicaContrato )) {
                    throw new excecaoAtributoObrigatorio ( "Necessário indicar as características do termo relacionado." );
                }
                $isApostGestorFiscal = existeItemNoArrayOuString ( dominioCaracteristicasContrato::$CD_TIPO_GESTOR_FISCAL, $inCaracteristicaContrato );
            }catch (excecaoChaveRegistroInexistente $extemp){
                $naolevantarExtecao = $isSituacaoArquivar || $isAlteracaoTelaDemanda || $isTramMesmoSetor || $isApenasTriagem;
                //varDumpAdmin("$isSituacaoArquivar || $isAlteracaoTelaDemanda || $isTramMesmoSetor");
                if(!$naolevantarExtecao){
                    if(!$isApenasTriagem){
                        $extemp->acrescentarMsgExcecao("Situação apenas permitida para fase '".dominioFaseDemanda::$DS_TRIAGEM."'.");
                    }
                    
                    throw $extemp;
                }
            }catch ( excecaoGenerica $extemp ) {
                // so NAO levanta excecao se nao encontrar o contrato, em caso de arquivamento, quando o termo nao deve estar incluido na funcao contratos
                // considerando que foi arquivado, e nao formalizado
                if (!$isSituacaoArquivar) {
                    throw $extemp;
                }
            }
            
            $colecaoSituacaoValidarVlContrato = dominioSituacaoDemanda::getColecaoValidacaoValorContrato();
            $validarVlContrato = existePeloMenosUmItemNoArrayOuString($colecaoSituacaoValidarVlContrato, $vo->situacao );
            
            $arrayRetorno = getHTMLDocumentosContrato ( $vocontratoDemanda, true, $vodemandatram );
            $temAmbosDocsAExibir = $arrayRetorno [2];
            $temDocPDF = $arrayRetorno [3];
            $vodocautdem = $arrayRetorno [4];
            
            if(!$isApenasTriagem && $validarVlContrato){
                //($colecaochave, $isDescricaoMaiuscula=false, $pColecaoDominioOpcional=null, $unicalinha=false, $umporlinha=false, $pColecaoCoresPorItem=null)
                $msgComplementar = "Se desejar retirar a validação, a situação da demanda não pode ser: "
                        . getVarComoString(dominioSituacaoDemanda::getDescricaoColecaoChave($colecaoSituacaoValidarVlContrato, false, null, true));
                        validaValorItemContrato($vocontratoDemanda, true, $msgComplementar);
                        
                        //$vodocautdem = new voDocumento();
                        $isdocautcontrato = $vodocautdem != null && $vodocautdem->tp == dominioTpDocumento::$CD_TP_DOC_CONTRATO;
                        $temdoccontrato = $temDocPDF || $isdocautcontrato;
                        $isapostRobo = $isApostilamento && !$isReajuste;
                        
                        //monitorar erro
                        $issituacaoespecificagrazi = $isAlteracaoTelaDemanda && $isSituacaoAFechar;
                        if(!$temdoccontrato && !$isapostRobo && !$issituacaoespecificagrazi){
                            throw new excecaoGenerica("Para a situação desejada, insira o documento SEI do contrato na demanda (sugere-se o uso do 'doc.expresso').");
                        }
            }
            
            $this->validarSituacaoDemanda($vo, $vocontratoDemanda);
        }
        
        //flag ja usada anteriormente, favor revisar quando possivel a necessidade
        // consulta o contrato nas situacoes abaixo para validacoes
        $validarTermoDemanda = in_array($vo->situacao, dominioSituacaoDemanda::getColecaoValidarDadosContrato(!$naoValidarFechamento));
        //if ($isSituacaoEmAssinatura || $isSituacaoEmPublicacao || $isSituacaoArquivar || $isSituacaoARevisar || ($isSituacaoNovaFechada && ! $naoValidarFechamento)) {
        // echooAdmin("entrou1");
        // obriga que o contrato esteja incluido para revisao
        // verifica se o contrato foi incluido em contratoinfo
        // $vo = new voDemanda();
        if ($isDemandaValidarContrato && $vocontratoDemanda != null) {
            // $vocontratoDemanda = new vocontrato();
            $cdEspecieContrato = $vocontratoDemanda->cdEspecie;
            $arrayTpDemandaMaterPossivel = array_keys ( dominioTipoDemandaContrato::getColecaoReajustamento () );
            $arrayTpDemandaMaterPossivel [] = dominioTipoDemandaContrato::$CD_TIPO_MATER;
            // var_dump($vo->tpDemandaContrato);
            // $isTpDemandaEspecieContratoMaterPossivel = dominioTipoDemandaContrato::existeItemArrayOuStrCampoSeparador(dominioTipoDemandaContrato::$CD_TIPO_MATER, $vo->tpDemandaContrato, true);
            $arrayPossivelMater = dominioTipoDemandaContrato::getColecaoDemandaMATERPermitida ();
            $isTpDemandaEspecieContratoMaterPossivel = dominioTipoDemandaContrato::existePeloMenosUmaChaveColecaoNoArrayOuStrSeparador ( $arrayPossivelMater, $vo->tpDemandaContrato, true );
            $isInfoComplementarOutros = dominioTipoDemandaContrato::existeItemArrayOuStrCampoSeparador ( dominioTipoDemandaContrato::$CD_TIPO_OUTROS, $vo->tpDemandaContrato, true );
            $isEspecieContratoMater = $vocontratoDemanda->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER;
            
            if($validarTermoDemanda && !$vocontratoInfo->isContratoValido()){
                throw new excecaoAtributoInvalido("Verifique a inclusão das informações adicionais ao contrato relacionado.", null, $vocontratoInfo);
            }
            
            if($validarTermoDemanda){
                // se a situacao eh arquivar, mas tem um registro nao desativado de contrato na funcao contratos, algo esta errado
                if ($isSituacaoArquivar) {
                    $this->isExclusaoPermitida ( $vo, "Arquivar" );
                }
                
                // se a situacao eh arevisar, indica os campos obrigatorios
                // valida para os casos possíveis quando a demanda tiver especie do contrato como MATER
                $isDemandaValida = ! $isEspecieContratoMater || $isTpDemandaEspecieContratoMaterPossivel;
                if (! $isDemandaValida) {
                    throw new excecaoGenerica ( "Verifique se a demanda não se trata de um ADITIVO ou APOSTILAMENTO.
								<br>Caso positivo, altere-a, e repita a operação." . getTextoHTMLNegrito ( "<br>Caso NEGATIVO, indique as 'informações complementares' do 'tipo da demanda' como 'MATER'" ) . "." );
                }
                
                try {
                    validaDemandaContratoEvento ( $vocontratoDemanda, $vo, $isSituacaoNovaFechada );
                } catch ( excecaoAlteracaoEspecificaInvalida $exAlteracaoEspecifica ) {
                    // verifica se pode alterar a data do vocontratoevento
                    $vocontratoeventoalteracaoEspecifica = $exAlteracaoEspecifica->voentidade;
                    $isvovalido = $vocontratoeventoalteracaoEspecifica != null;
                    if (! $isvovalido) {
                        throw $exAlteracaoEspecifica;
                    }
                }
                
                static::validarDadosEntidadeArray ( $vocontratoDemanda->getValoresAtributosObrigatoriosSituacaoDemanda ( dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_A_REVISAR ) );
                static::validarDadosEntidadeArray ( $vocontratoInfo->getValoresAtributosObrigatoriosDemanda () );
                
                isProrrogacaoValida ( $vocontratoDemanda, $vocontratoInfo );
                
            }
        }
        //}
        
        $isContratoAssinado = isAtributoValido ( $vocontratoDemanda->dtAssinatura );
        
        $isDemandaContratoAlteracaoVLUnitario = $isDemandaTipoContrato
        && dominioTipoDemandaContrato::existePeloMenosUmaChaveColecaoNoArrayOuStrSeparador ( array_keys ( dominioTipoDemandaContrato::getColecaoAlteraVLUnitario () ), $vo->tpDemandaContrato );
        //so valida as caracteristicas qd tiver outra fase alem da triagem
        if (!$isApenasTriagem && $isDemandaContratoAlteracaoVLUnitario) {
            $this->validaTermoCaracteristicasDemandaAlteraValorContrato ( $vocontratoDemanda );
        }
        
        if ($isSituacaoEmAssinatura) {
            $isSituacaoAssinaturaBase = $situacaoDemandaBase == dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_ASSINATURA;
            $temVistoATJA = isAtributoValido ( $vo->fase ) && existePeloMenosUmItemNoArrayOuString ( dominioFaseDemanda::getColecaoFaseVistoJuridico(), $vo->fase );
            
            // se a situacao da BASE JA EH em assinatura, nao precisa validar
            if (! $isSituacaoAssinaturaBase) {
                if ($isContratoAssinado) {
                    throw new excecaoAtributoInvalido ( "Termo já assinado. Verifique a real necessidade de alterar a situação da demanda.", null, $vocontratoDemanda);
                }
                
                if (! isAtributoValido ( $cdSetorDestino )) {
                    throw new excecaoAtributoInvalido ( "Utilize a função 'encaminhar' demanda, alterando para a situação desejada." );
                }
                
                $colecaoSetoresEmAssinatura = dominioSetor::getColecaoSetorEmAssinatura ();
                $isSetorValido = in_array ( $cdSetorDestino, $colecaoSetoresEmAssinatura );
                
                if (! $isApostilamento) {
                    if (! $isSetorValido) {
                        $strSetores = dominiosetor::getDescricaoColecaoChave ( $colecaoSetoresEmAssinatura );
                        throw new excecaoGenerica ( "Situação não permitida para o setor selecionado '" . dominioSetor::getDescricao ( $cdSetorDestino ) . "'. Setores esperados: $strSetores" );
                    }
                    
                    if (! $temVistoATJA) {
                        throw new excecaoGenerica ( "Para liberar para assinatura, é necessário visto jurídico. Verifique se há pendências ao visto, contatando o jurídico se necessário." );
                    }
                    
                } else {
                    // validarempenhossemcnpj
                    if (! $isApostGestorFiscal) {
                        $retornoConsultaEmpenho = existeEmpenhosContrato ( $vocontratoDemanda );
                        $temEmpenho = temEmpenhoContratoAtributo ( $vocontratoDemanda );
                        
                        $colecaoEmpenho = $retornoConsultaEmpenho [1];
                        if (! isColecaoVazia ( $colecaoEmpenho )) {
                            // varDumpAdmin("ENTROU");
                            foreach ( $colecaoEmpenho as $registroempenho ) {
                                $voempenho = voContratoEmpenho::getVODeRegistroBanco ( $registroempenho );
                                if (! isAtributoValido ( $voempenho->numDOCCredor )) {
                                    throw new excecaoGenerica ( "Insira o CNPJ/CPF dos empenhos do contrato para alterar a situação da demanda." );
                                }
                            }
                        } else if ($temEmpenho) {
                            throw new excecaoGenerica ( "Não há empenhos cadastrados para o termo em questão." );
                        }
                    } else {
                        // verificar se tem na demanda o termo de ciencia gestor e fiscal
                        $docTermoCiencia = getDocumentoContratoArray ( array (
                                $vocontratoDemanda,
                                dominioTpDocumento::$CD_TP_DOC_CIENCIAGESTOR_FISCAL
                        ) );
                        if ($docTermoCiencia == null) {
                            throw new excecaoGenerica ( "Necessário anexar à demanda o doc. '" . dominioTpDocumento::$DS_TP_DOC_CIENCIAGESTOR_FISCAL . "' que fundamenta o termo contratual. " . $vocontratoDemanda->getCodigoContratoFormatado ( true ) );
                        }
                    }
                }
                
                if($registroinfoAtualizado != null){
                    $emailSEI = $registroinfoAtualizado[vopessoa::$nmAtrEmailSEI];
                    
                    $voPessoaContratada = new vopessoa();
                    $voPessoaContratada->getDadosBanco($registroinfoAtualizado);
                    
                    if(!isAtributoValido($emailSEI)){
                        levantaExcecaoValidacaoSistemaExterno(new excecaoAtributoObrigatorio("Email 'SEI' obrigatório para a contratada.", null, $voPessoaContratada), dominioTabelas::$IS_CONEXAO_SEI_ATIVA, $vo); 
                    }
                }
            }
            
        }elseif ($isSituacaoNovaFechada) {
            
            $isDemandaAnaliseApenas = $isContratoAssinado && $isEspecieContratoMater && $isDemandaContratoAlteracaoVLUnitario;
            
            //throw new excecaoGenerica("$isContratoAssinado && $isEspecieContratoMater && $isDemandaContratoAlteracaoVLUnitario");
            // echooAdmin("entrou2");
            // se a situacao ja foi fechada um dia, quer dizer que ela é antiga e nao precisa passar pela nova validacao, sob pena de inviabilizar as alteracoes
            if (! $naoValidarFechamento) {
                // echooAdmin("entrou3");
                // $this->isExclusaoPermitida ( $vo, "fechamento" );
                $isDemandaATA = $vo->tipo == dominioTipoDemanda::$CD_TIPO_DEMANDA_ARP;
                if ($isDemandaValidarContrato && isContratoValido ( $vocontratoDemanda )) {
                    // echooAdmin("entrou4");
                    // throw new excecaoGenerica("Aguardem....");
                    
                    $temGarantia = $vocontratoInfo->inTemGarantia == constantes::$CD_SIM;
                    $garantiaOkSinalizada = isAtributoValido ( $vo->fase ) && existeItemNoArrayOuString ( dominioFaseDemanda::$CD_GARANTIA_PRESTADA, $vo->fase );
                    $garantiaNAOOkSinalizada = isAtributoValido ( $vo->fase ) && existeItemNoArrayOuString ( dominioFaseDemanda::$CD_GARANTIA_NAO_PRESTADA, $vo->fase );
                    $garantiaSinalizada = $garantiaOkSinalizada || $garantiaNAOOkSinalizada;
                    
                    $isaumentodespesa = dominioTipoDemandaContrato::getColecaoAumentoDespesa ();
                    
                    // so permite demanda fechada para o mesmo termo se for mater e for do tipo infocomplementar 'outros'
                    $arrayExisteContratoDemandaFechada = existeContratoDemandaFechadaArray ( $vocontratoDemanda );
                    $existeContratoDemandaFechada = $arrayExisteContratoDemandaFechada [0];
                    
                    if(!$isDemandaAnaliseApenas){
                        if (!isDemandaContratoAssinado ( $vo )) {
                            throw new excecaoGenerica ( "Fechamento não permitido: indique a FASE em que o termo foi assinado (se físico, digital ou pelo SEI...). |" . $vocontratoDemanda->getCodigoContratoFormatado ( true ) );
                        }
                        
                        if (! ($isInfoComplementarOutros && $isEspecieContratoMater) && $existeContratoDemandaFechada) {
                            $vodemandatemp = voDemanda::getVODeRegistroBanco ( $arrayExisteContratoDemandaFechada [1] );
                            $msgtemp = "Fechamento não permitido: verifique o termo incluído na demanda. Já existe uma demanda 'FECHADA' para o termo: ";
                            $msgtemp .= $vocontratoDemanda->getCodigoContratoFormatado ( true );
                            $msgtemp .= "<br><br>=>Demanda EXISTENTE(verificar): " . $vodemandatemp->getMensagemRetornoTelaSucesso ();
                            throw new excecaoGenerica ( $msgtemp );
                        }
                        
                        $validaGarantia = $temGarantia && ($isEspecieContratoMater || $isProrrog || $isAumentoDespesa);
                        if ($validaGarantia) {
                            if(!$garantiaSinalizada){
                                throw new excecaoGenerica ( "Fechamento não permitido: informe a fase de prestação da garantia na demanda/contrato. |" . $vocontratoDemanda->getCodigoContratoFormatado ( true ) );
                            }else{
                                if($garantiaNAOOkSinalizada){
                                    //if(!existeStr1NaStr2PHP("perda", $vodemandatram->textoTram)){
                                    $strchave = "motivo*perda*decorrido*prazo";
                                    if(!existeStr1ComSeparadorNaStr2($strchave, $vodemandatram->textoTram)){
                                        throw new excecaoGenerica ( "Fechamento não permitido: indique no despacho a motivação da NÃO-PRESTAÇÃO da garantia!<br>Use palavras chave tais como '$strchave'.");
                                    }
                                }else{
                                    $existeDocAutomTermoGarantia = temDocAutomaticoDemandaPorTipoValido($vodocautdem, dominioTpDocumento::$CD_TP_DOC_GARANTIA);
                                    $existeDocTermoGarantia = $existeDocAutomTermoGarantia || getDocumentoContrato ( $vocontratoDemanda, dominioTpDocumento::$CD_TP_DOC_GARANTIA) != null;
                                    if (! $existeDocTermoGarantia) {
                                        throw new excecaoGenerica ( "Fechamento não permitido: inclua o documento '".dominioTpDocumento::getDescricao(dominioTpDocumento::$CD_TP_DOC_GARANTIA)
                                                ."' na demanda. |" . $vocontratoDemanda->getCodigoContratoFormatado ( true ) );
                                    }
                                }
                            }
                        }
                    }
                    
                    if ($vodocautdem != null) {
                        // $vodocautdem = new voDocumento();
                        $isdocautdemContrato = $vodocautdem->cdSetor == dominioSetor::$CD_SETOR_GEAC && $vodocautdem->tp == dominioTpDocumento::$CD_TP_DOC_CONTRATO;
                        $isdocautNT = $vodocautdem->tp == dominioTpDocumento::$CD_TP_DOC_NOTA_TECNICA;
                        $temDocPDF = $temDocPDF || $isdocautdemContrato;
                    }
                    
                    $naovalidaDocs = isAtributoValido ( $vo->inCaracteristicas ) && existeItemNoArrayOuString( dominioCaracteristicasDemanda::$CD_NAO_VALIDA_DOCS, $vo->inCaracteristicas );
                    
                    if(!$naovalidaDocs){
                        if (!$temDocPDF) {
                            throw new excecaoGenerica ( "Fechamento não permitido: documento 'CONTRATO' (em pdf OU link direto) deve ser anexado à demanda. |" . $vocontratoDemanda->getCodigoContratoFormatado ( true ) );
                        }
                        
                        if ($isDemandaContratoAlteracaoVLUnitario) {
                            if (!$isdocautNT) {
                                //se a NT nao tiver sido incluida de forma automatica, vai buscar na base
                                $docNTreajuste = getDocumentoContratoArray ( array (
                                        $vocontratoDemanda,
                                        dominioTpDocumento::$CD_TP_DOC_NOTA_TECNICA
                                ) );
                                
                                if ($docNTreajuste == null) {
                                    throw new excecaoGenerica ( "Fechamento não permitido: inclua a nota técnica que fundamenta a alteração do valor do contrato. " . $vocontratoDemanda->getCodigoContratoFormatado ( true ) );
                                }
                            }
                        }
                    }
                    
                    $registroContratoMater = getRegistroContratoMater ( $vocontratoDemanda );
                    $voContratoMater = new vocontrato();
                    $voContratoMater->getDadosBanco($registroContratoMater);
                    $voPessoaContratada = new vopessoa();
                    $voPessoaContratada->getDadosBanco($registroContratoMater);
                    
                    $temPendenciaContratoEnvioSAD = isAtributoValido ( $vocontratoInfo->inPendencias ) && existeItemNoArrayOuString ( dominioAutorizacao::$CD_AUTORIZ_SAD, $vocontratoInfo->inPendencias );
                    $temPendenciaContratoEnvioPGE = isAtributoValido ( $vocontratoInfo->inPendencias ) && existeItemNoArrayOuString ( dominioAutorizacao::$CD_AUTORIZ_PGE, $vocontratoInfo->inPendencias );
                    
                    // $vocontratoDemanda = new vocontrato();
                    // $isContratoParecerReferencialPGE = existeItemNoArrayOuString(dominioCaracteristicasContratoInfo::$CD_CONTRATO_PADRONIZADO_PGE, $vocontratoInfo->inCaracteristicas);
                    $isContratoParecerReferencialPGE = getAtributoComoBooleano ( $vocontratoDemanda->inPGEModeloPadrao );
                    
                    $arraySAD = getInfoContratoEnvioSADPGEArray ( $vocontratoDemanda, dominioSetor::$CD_SETOR_SAD, $vocontratoInfo, $voPessoaContratada );
                    $isContratoEnvioSAD = ! $temPendenciaContratoEnvioSAD && $arraySAD [0];
                    
                    $arrayPGE = getInfoContratoEnvioSADPGEArray ( $vocontratoDemanda, dominioSetor::$CD_SETOR_PGE, $vocontratoInfo, $voPessoaContratada );
                    $isContratoEnvioPGE = ! $isContratoParecerReferencialPGE && ! $temPendenciaContratoEnvioPGE && $arrayPGE [0];
                    // $vo = new voDemandaTramitacao();
                    $isAnaliseSADOK = ! $isContratoEnvioSAD || (isAtributoValido ( $vo->fase ) && existeItemNoArrayOuString ( dominioFaseDemanda::$CD_VISTO_SAD, $vo->fase ));
                    $isAnalisePGEOK = ! $isContratoEnvioPGE || (isAtributoValido ( $vo->fase ) && existeItemNoArrayOuString ( dominioFaseDemanda::$CD_VISTO_PGE, $vo->fase ));
                    
                    // $vo = new voDemandaTramitacao();
                    $temRespUNCT = isAtributoValido ( $vo->cdPessoaRespUNCT );
                    if (! $temRespUNCT) {
                        throw new excecaoGenerica ( "Fechamento não permitido: indique o responsável UNCT pela demanda." );
                    }
                    
                    //varDumpAdmin($vodemandatram);
                    $isAlteracaoDemandaPaiViaTramitacao = $vodemandatram != null;
                    $vodemandavalidacao = clone $vo;
                    if($isAlteracaoDemandaPaiViaTramitacao){
                        //indica que o alterar demanda veio da tramitacao
                        $vodemandavalidacao = clone $vodemandatram;
                    }
                    
                    //$vodemandavalidacao = new voDemandaTramitacao();
                    //limpa a msg da demandatram clonada para nao repetir mensagens ao acrescentar no $vo abaixo
                    $vodemandavalidacao->limparMsgComplementarRetornoTela();
                    //varDumpAdmin($registroContratoMater);
                    
                    static::validarDadosContrato ( $vocontratoDemanda, $vocontratoInfo, $vodemandavalidacao, $voContratoMater);
                    $vo->acrescentarMsgComplementarDeUmVO($vodemandavalidacao);
                    static::validarDadosContratada ( $vo, $vocontratoDemanda );
                    
                    $isContratoAssinadoSEI = (isAtributoValido ( $vo->fase ) && existeItemNoArrayOuString ( dominioFaseDemanda::$CD_ASSINADO_SEI, $vo->fase ));
                    if ($isContratoAssinadoSEI && ! isAtributoValido ( $vo->prt )) {
                        throw new excecaoGenerica ( "Inclua o SEI Principal na demanda." );
                    }
                    
                    $isTermoConvalidado = (isAtributoValido ( $inCaracteristicaContrato ) && existeItemNoArrayOuString ( dominioTipoDemandaContrato::$CD_TIPO_CONVALIDADO, $inCaracteristicaContrato ));
                    if ($isTermoConvalidado) {
                        $existeDocTermoConvalidacaoDemanda = getDocumentoContrato ( $vocontratoDemanda, dominioTpDocumento::$CD_TP_DOC_TERMO_CONVALIDACAO ) != null;
                        if (! $existeDocTermoConvalidacaoDemanda) {
                            throw new excecaoGenerica ( "Termo Convalidado: inclua o documento '" . dominioTpDocumento::$DS_TP_DOC_TERMO_CONVALIDACAO . "' na demanda." );
                        }
                    }
                    
                    static::validarDadosDemanda ( $vo );
                    
                    // throw new excecaoGenerica("CALMA1");
                    
                    // TRAVA A INCLUSAO/ALTERACAO DO APOSTILAMENTO se o anterior nao foi concluido
                    if (vocontrato::$TRAVA_INCLUSAO_APOSTILAMENTO_NAO_SEQUENCIADO) {
                        // levanta a exececao e nao deixa terminar a operacao
                        isApostilamentoDemandaValido ( $vocontratoDemanda );
                    } else {
                        // trata a excecao e informa na tela de sucesso
                        informarApostilamentoDemandaValido ( $vocontratoDemanda, $vo );
                    }
                    
                    $msgtemp = null;
                    if (! $isApostilamento) {
                        if ($arraySAD [3] || $arrayPGE [3]) {
                            $msgtemp = "<br>É possível que se enquadre em exceção do envio, mas é necessária confirmação do responsável pela demanda, tendo em vista a constante evolução normativa.";
                        }
                        if (! $isAnaliseSADOK) {
                            $setorVistoExterno = dominioSetor::$DS_SETOR_SAD;
                        }
                        
                        if (! $isAnalisePGEOK) {
                            $setorVistoExterno = dominioSetor::$DS_SETOR_PGE;
                        }
                        
                        $isLevantarExcecao = isAtributoValido ( $setorVistoExterno );
                        if ($isLevantarExcecao) {
                            $msgVistoExternoValor = "Por segurança, confirme a informação na manifestação do setor jurídico OU verifique se o valor do termo atende os parâmetros de envio '$setorVistoExterno'";
                            throw new excecaoGenerica ( "Fechamento não permitido: ausente análise $setorVistoExterno. $msgVistoExternoValor|" . $vocontratoDemanda->getCodigoContratoFormatado ( true ) . $msgtemp );
                        }
                    }
                    
                } else if ($isDemandaATA) {
                    $this->validarDadosATA ( $vo, $vodemandatram);
                }
                
                // verifica se tem PAAP para encerrar
                // $vo = new voDemanda();
                if ($vo->tipo == dominioTipoDemanda::$CD_TIPO_DEMANDA_PROCADM) {
                    $voPA = $this->consultarPAAPDemanda ( $vo );
                    if ($voPA != null) {
                        $situacaoPAAP = $voPA->situacao;
                        $isSituacaoPAAPAtivo = dominioSituacaoPA::existeItem ( $situacaoPAAP, dominioSituacaoPA::getColecaoSituacaoAtivos () );
                        if ($isSituacaoPAAPAtivo) {
                            throw new excecaoGenerica ( "Fechamento não permitido para demanda cujo PAAP esteja ativo." );
                        }
                    }
                }
                
                if ($vo->tipo == dominioTipoDemanda::$CD_TIPO_DEMANDA_TAC) {
                    if(isContratoValido($vocontratoDemanda)){
                        static::validarDadosContrato ( $vocontratoDemanda, null, $vo , $voContratoMater);
                    }else{
                        if($vodemandatram == null){
                            throw new excecaoGenerica ( "Fechamento permitido apenas através de encaminhamento de demanda!");
                        }
                        $textovalidar = $vodemandatram->textoTram;
                        //$textoAProcurar = "Id.Remessa=60249983";
                        $textotemp = "'Id.Remessa=XXXX' , onde XXXX é o id.Remessa!";
                        $arraytemp = explode("Remessa=", $textovalidar);
                        $validado = !isColecaoVazia($arraytemp) && isAtributoValido($arraytemp[1]);
                        if($validado){
                            $texto = $arraytemp[1];
                            $arraytemp = explode(voMensageria::getMsgTramitacaoIdUserBatch(), $texto);
                            $textovalido = $arraytemp[0];
                            $textovalido = trim($textovalido);
                            $textovalido = str_replace("\n", "", $textovalido);
                            
                            $validado = is_numeric($textovalido);
                        }
                        
                        if(!$validado){
                            throw new excecaoGenerica ( "Fechamento não permitido: informe no despacho da demanda o seguinte formato $textotemp");
                        }
                    }
                }
            }
            
            //so valida se nao ja estava fechada
            //throw new excecaoAlteracaoEspecificaInvalida("situacao nova $isSituacaoNovaFechada ?");
            if($isSituacaoNovaFechada){
                //valida se o SEI deve permanecer aberto na GEAC ou encerrado
                validaFechamentoDemandaSEI($vo, $this, $vodemandatram);
            }
        }
        
        $inDocumentosDemanda = $vo->inDocumentos;
        $isPEIAcionadoDemanda = existeItemNoArrayOuString(dominioDocumentosDemanda::$CD_INSERIDO_PEI, $inDocumentosDemanda);
        $isPendenciaPEI = existeItemNoArrayOuString(dominioAutorizacao::$CD_PENDENCIA_PEINTEGRADO, $vocontratoInfo->inPendencias);
        if($isPEIAcionadoDemanda && $isPendenciaPEI){
            throw new excecaoAtributoInvalido("Regularize a pendência PEI no contrato.", null, $vocontratoInfo);
        }
        
        // throw new Exception("CALMA!!");
        $retorno [] = true;
        $retorno [] = $exAlteracaoEspecifica;
        $retorno [] = $voDemandaBase;
        $retorno [] = $vocontratoInfo;        
        
        //throw new excecaoGenerica("CALMA2");
        return $retorno;
    }
    
    /**
     * atualiza a demanda para uma nova distribuicao em caso de numeracao de apostilamento
     * @param string $isAlteracaoTelaDemanda
     * @param string $comControleTransacao
     */
    function atualizarDemandaRedistribuicao($vo) {
        //$vo = new voDemanda();
        $votermo = $vo->getContrato();
        if(isContratoValido($votermo)){
            $dbcontrato = new dbcontrato();
            $votermo = $dbcontrato->consultarPorChaveVO($votermo);
            $isassinado = isAtributoValido($votermo->dtAssinaturaSQL);
        }
        
        //garante que so vai ocorrer na tela de alteracao de demanda, que eh a unica que possui esse atributo
        $isNumeracaoTermo = getAtributoComoBooleano(getAtributoHTMLGETouPOST(voDemanda::$ID_REQ_InNumeracaoTermo)) && !$isassinado;
        
        if($isNumeracaoTermo){
            //$vo = new voDemanda();
            //$vo->cdPessoaRespUNCT = "";
            $vousuinfo = getVOUsuarioInfoLogado();
            //$vo = new voDemanda();
            $dbfila = new dbFilaDistribuicao();
            $dbfila->cDb = $this->cDb;
            $array = array($vo, voDemanda::$nmAtrCdPessoaRespUNCT, $vousuinfo, $dbfila, $this);
            
            $vofila = distribuirUsuRespFila($array);
            $retorno[$array[1]] = $vofila;
            
            $array[1] = voDemanda::$nmAtrCdPessoaRespApoio;
            $vofila = distribuirUsuRespFila($array);
            $retorno[$array[1]] = $vofila;
            //throw new excecaoGenerica("Informe ao " . voMensageria::$EXCELENTISSIMO_SR_DOUTOR);
            $cdSetorAtual = $vo->cdSetorAtual;
            
            if(isAtributoValido($cdSetorAtual)){
                //com o setor atual eh possivel fazer uma tramitacao de orientacao para o mesmo setor atual
                $vodemandaaux = new voDemandaTramitacao();
                $vodemandaaux->copiarDadosDemanda($vo, false);
                $vodemandaaux->voUsuarioInfo = $vousuinfo;
                $vodemandaaux->textoTram = getTextoTramitacaoAutomatica("Redistribuicao automática de demanda.");
                
                $vodemandaaux->setUsuarioAlteracaoRegistro($vo->cdUsuarioUltAlteracao);
                $vodemandaaux->voDoc = null;
                $vodemandaaux->cdSetorOrigem = $vodemandaaux->cdSetorDestino = $cdSetorAtual;
                $vodemandaaux->dtReferencia = getDataHoje();
                
                //$vo = new voDemanda();
                $vo->setVODemandaTramitacaoAux($vodemandaaux);
                $vo->acrescentarMsgComplementarRetornoTela(getTextoHTMLDestaqueAmarelo("ATENÇÃO: demanda REDISTRIBUÍDA."));
            }
        }
    }
    
    /**
     *
     * @param voDemanda $vo
     * @param boolean $isAlteracaoTelaDemanda
     * @param boolean $comControleTransacao
     * @param vocontrato $vocontratoatualizado
     * @param voDemandaTramitacao $vodemandatram
     */
    function alterarMais($vo, $isAlteracaoTelaDemanda = true, $comControleTransacao = true, $vocontratoatualizado = null, $vodemandatram = null) {
        // $isAlteracaoPermitida = $this->validarAlteracao ( $vo );
        
        //verifica se tem demanda tramitacao auxiliar
        if ($isAlteracaoTelaDemanda) {
            //$this->atualizarDemandaRedistribuicao($vo);
        }
        
        $arrayValidacao = $this->validarAlteracaoMais ( $vo, $vocontratoatualizado, $vodemandatram ,$isAlteracaoTelaDemanda);
        $voDemandaBase = $arrayValidacao[2];
        $voContratoInfo = $arrayValidacao[3]; 
        
        $isSituacaoNovaFechada = $voDemandaBase != null && isSituacaoDemandaFechada ($vo->situacao) && !isSituacaoDemandaFechada ($voDemandaBase->situacao);
        $isSituacaoPublicacao = $vo->situacao == dominioSituacaoDemanda::$CD_SITUACAO_EM_PUBLICACAO;
        $isSituacaoPublicacaoNova = $voDemandaBase != null && $voDemandaBase->situacao != dominioSituacaoDemanda::$CD_SITUACAO_EM_PUBLICACAO && $isSituacaoPublicacao;
        
        $isAlteracaoPermitida = $arrayValidacao [0];
        $exAlteracaoEspecifica = $arrayValidacao [1];
        
        $inDocumentosDemanda = $vo->inDocumentos;
        // $exAlteracaoEspecifica = new excecaoAlteracaoEspecificaInvalida();
        
        if ($isAlteracaoPermitida) {
            if ($comControleTransacao) {
                $this->cDb->retiraAutoCommit ();
            }
            try {
                
                if ($isSituacaoPublicacaoNova){
                    $situacaomantida = dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_EM_ANDAMENTO;
                    if($voDemandaBase != null && isAtributoValido($voDemandaBase->situacao)){
                        $situacaomantida = $voDemandaBase->situacao;
                    }
                                        
                    $arrayTextoPub = getArrayTextoIndicacaoSistemasExternos($vo, $vocontratoatualizado, $voContratoInfo);
                    
                    /**INCLUI TRAMITACAO INFORMANDO OS SISTEMAS A PUBLICAR**/
                    $vodemandaaux = $vo->getNovaTramitacao();
                    $vodemandaaux->cdSetorOrigem = $vo->cdSetorAtual;
                    $vodemandaaux->cdSetorDestino = $vo->cdSetorAtual;
                    
                    $arraySistemasExternos = $arrayTextoPub[1];
                    $arraySituacao = isSituacaoDemandaPublicacaoPermitidaArray($voContratoInfo, $vocontratoatualizado, $arraySistemasExternos);
                    $permiteSitPublicacao = $arraySituacao[0];
                    
                    //throw new excecaoGenerica($permiteSitPublicacao);
                    
                    $isDemandaCOMIndicacaoSistemasExternos = isDemandaIndicacaoSistemasExternosValida($vo);
                    $indicarNovamenteTransacao = !$isDemandaCOMIndicacaoSistemasExternos;                    
                    $mantemSituacao = !$permiteSitPublicacao;
                    if($mantemSituacao){
                        $logSituacao = $arraySituacao[1];
                        $msg .= "<br>Situação ".dominioSituacaoDemanda::$DS_SITUACAO_EM_PUBLICACAO ." NÃO permitida!" . $logSituacao;
                        //$msg = getMsgHTMLErro($msg);                        
                        //throw new excecaoGenerica("ERRO MONITORADO. Informe ao " . voMensageria::$EXCELENTISSIMO_SR_DOUTOR . "<br>" . getMsgHTMLErro($msg));
                        //$vo->acrescentarMsgComplementarRetornoTela($msg);                                                
                    }else{
                        if($indicarNovamenteTransacao){
                            //inclui o despacho dos sistemas externos
                            $msg .= "<br>Realize novamente a operação para alterar a situação em definitivo.";
                        } 
                    }
                    
                    $isPEI = isIncluirSistemaExterno($vocontratoatualizado, $voContratoInfo, constantes::$CD_FUNCAO_PUBLICAR_PEI);
                    $isPEIAcionadoDemanda = existeItemNoArrayOuString(dominioDocumentosDemanda::$CD_INSERIDO_PEI, $inDocumentosDemanda);
                    if($isPEI && !$isPEIAcionadoDemanda){                        
                        throw new excecaoGenerica("Indique na demanda se o PEI foi atualizado ou retire a pendência informada.", 0, null, $voDemandaBase);
                    }
                    
                    if(isAtributoValido($msg)){
                        $msg = getMsgHTMLErro($msg);
                    }
                    
                    if(!$permiteSitPublicacao && $isDemandaCOMIndicacaoSistemasExternos){
                        throw new excecaoGenerica($msg, 0, null, $voDemandaBase);
                    }                    
                    
                    $despacho = $arrayTextoPub[0] . $msg;                     
                    
                    $mantemSituacao = $mantemSituacao || $indicarNovamenteTransacao;
                    if($mantemSituacao){
                        //forca a situacao ainda NAO PUBLICACAO e inclui o despacho dos sistemas
                        $vo->situacao = $situacaomantida;
                    }
                    
                    //throw new excecaoGenerica($despacho);
                    $vodemandaaux->textoTram = $despacho;
                    $log = incluirTramitacaoDemandaArray($vodemandaaux, array($vo->getRegistroBancodeVOEntidade(), $this, false));
                    $vo->acrescentarMsgComplementarRetornoTela($log);
                    /**INCLUI TRAMITACAO INFORMANDO OS SISTEMAS A PUBLICAR**/                    
                }
                
                // so altera o contrato se vier da tela de alteracao de demanda
                if ($isAlteracaoTelaDemanda) {
                    
                    $this->excluirDemandaContrato ( $vo );
                    if ($vo->temContratoParaIncluir ()) {
                        $this->incluirColecaoDemandaContrato ( $vo );
                    }
                    
                    // $vo=new voDemanda();
                    $this->excluirDemandaProcLicitatorio ( $vo );
                    if ($vo->temProcLicitatorioParaIncluir ()) {
                        $voProcLic = $vo->voProcLicitatorio;
                        $this->incluirDemandaProcLicitatorio ( $vo->getVODemandaProcLicitatorio ( $voProcLic ) );
                    }
                    
                    // $vo=new voDemanda();
                    $this->excluirDemandaSolicCompra ( $vo );
                    if ($vo->temSolicCompraParaIncluir ()) {
                        $voSolicCompra = $vo->voSolicCompra;
                        $this->incluirDemandaSolicCompra ( $vo->getVODemandaSolicCompra ( $voSolicCompra ) );
                    }
                }
                
                parent::alterarComTransacao ( $vo, $comControleTransacao );
                
                $temAlteracaoVOEspecifica = $exAlteracaoEspecifica != null && $exAlteracaoEspecifica->voentidade != null;
                if ($temAlteracaoVOEspecifica) {
                    /*if (isUsuarioAdmin ()) {
                     $this->alterarVOContratoEventoAssinatura ( $exAlteracaoEspecifica->voentidade, $vo );
                     } else {*/
                    throw $exAlteracaoEspecifica;
                    //}
                }
                
                enviarEmailResponsavel ( $vo );
                enviarEmailRevisor ( $vo );
                //so enviaemail d aprimeira vez q eh fechada
                if($isSituacaoNovaFechada){
                    enviarEmailConclusaoDemanda($vo,$vocontratoatualizado);
                }
                
                // End transaction
                if ($comControleTransacao) {
                    $this->cDb->commit ();
                }
            } catch ( Exception $e ) {
                if ($comControleTransacao) {
                    $this->cDb->rollback ();
                }
                throw $e;
            }
        }
    }
    
    
    /**
     * 
     * @param voDemanda $vo
     * @param voContratoInfo $voContratoInfo
     * @param vocontrato $vocontratoatualizado
     * @param string $despachoComplementar
     * @param boolean $comControleTransacao
     * @return voDemandaTramitacao
     */
    function indicarPublicacaoSistemasExternos($vo, $pArrayDados, $comControleTransacao = true) {
        $registrobanco =$pArrayDados[0];
        $despachoComplementar=$pArrayDados[1];
        $voContratoInfo=$pArrayDados[2];
        $vocontratoatualizado=$pArrayDados[3];
        
        if($registrobanco == null && $voContratoInfo == null && $vocontratoatualizado == null){
            throw new excecaoAtributoObrigatorio("Atributos do método obrigatórios não podem ser nulos.");
        }
        
        if($registrobanco != null){
            $voContratoInfo = new voContratoInfo();
            $vocontratoatualizado = new vocontrato();
            $voContratoInfo->getDadosBanco($registrobanco);
            $vocontratoatualizado->getDadosBanco($registrobanco);
        }
        
            if ($comControleTransacao) {
                $this->cDb->retiraAutoCommit ();
            }
            try {                    
                    $arrayTextoPub = getArrayTextoIndicacaoSistemasExternos($vo, $vocontratoatualizado, $voContratoInfo);
                    
                    /**INCLUI TRAMITACAO INFORMANDO OS SISTEMAS A PUBLICAR**/
                    $vodemandaaux = $vo->getNovaTramitacao();
                    $vodemandaaux->cdSetorOrigem = $vo->cdSetorAtual;
                    $vodemandaaux->cdSetorDestino = $vo->cdSetorAtual;
                    
                    $arraySistemasExternos = $arrayTextoPub[1];
                    $arraySituacao = isSituacaoDemandaPublicacaoPermitidaArray($voContratoInfo, $vocontratoatualizado, $arraySistemasExternos);
                    $permiteSitPublicacao = $arraySituacao[0];
                    
                    if(!$permiteSitPublicacao){
                        $logSituacao = $arraySituacao[1];
                        $msg = "Situação ".dominioSituacaoDemanda::$DS_SITUACAO_EM_PUBLICACAO ." NÃO permitida!<br>" . $logSituacao;
                        $msg = "<br>" . getMsgHTMLErro($msg);
                    }
                                        
                    $despacho = voMensageria::getMsgTramitacaoIdUserBatch(). ": ".$arrayTextoPub[0] . $msg . $despachoComplementar;
                    
                    $vodemandaaux->textoTram = $despacho;
                    $log = incluirTramitacaoDemandaArray($vodemandaaux, array($vo->getRegistroBancodeVOEntidade(), $this, false));
                    $vo->acrescentarMsgComplementarRetornoTela($log);
                    /**INCLUI TRAMITACAO INFORMANDO OS SISTEMAS A PUBLICAR**/                    
                
                // End transaction
                if ($comControleTransacao) {
                    $this->cDb->commit ();
                }
            } catch ( Exception $e ) {
                if ($comControleTransacao) {
                    $this->cDb->rollback ();
                }
                throw $e;
            }  
            
            return $vodemandaaux;
    }
    
    function alterarVOContratoEventoAssinatura($vocontratoevento, $vodemanda) {
        $dbcontratoevento = new dbContratoEvento ();
        $filtro = new filtroManterContratoEvento ( false );
        // $vocontratoevento = new voContratoEvento();
        $vocontratoevento->sq = null;
        $vocontratoevento->tp = null;
        
        $dtReferencia = getData ( $vocontratoevento->dtReferencia );
        $vocontratoevento->dtReferencia = null;
        
        $filtro->voContratoEvento = $vocontratoevento;
        $colecaoeventos = $dbcontratoevento->consultarTelaConsultaFiltro ( $filtro );
        
        /*
         * $vodemanda = new voDemanda();
         * $vocontratoevento = new voContratoEvento();
         */
        $comparar = $vodemanda->getContrato ()->isChavePrimariaIgual ( $vocontratoevento->vocontrato );
        
        if (! $comparar) {
            $msg = "Evento não coincide com o termo a alterar a data.";
        } else if (! isAtributoValido ( $dtReferencia )) {
            $msg = "Data inválida '$dtReferencia' para alteração do evento relacionado.";
        } else if (isColecaoVazia ( $colecaoeventos )) {
            $msg = "Inexiste evento a alterar na data informada '$dtReferencia'.";
        } else if (sizeof ( $colecaoeventos ) != 1) {
            $msg = "Evento não alterado: mais de um evento registrado.";
        } else {
            $registro = $colecaoeventos [0];
            $voevento = voContratoEvento::getVODeRegistroBanco ( $registro );
            $voevento->dtReferencia = $vocontratoevento->dtReferencia;
            
            $arrayAtributosEspecificosCdValor [voContratoEvento::$nmAtrDtReferencia] = "dtReferencia";
            
            $votemp = $this->alterarVOAtributosEspecificos ( $voevento, $arrayAtributosEspecificosCdValor, false );
            
            $vodemanda->setMsgComplementarRetornoTela ( "Data do evento relacionado alterada com sucesso!", false );
            $vodemanda->setMsgComplementarRetornoTelaDeUmVO ( $votemp );
        }
        // so tera msg a exibir se o votemp nao for encontrado
        if ($votemp == null) {
            // $vodemanda = new voDemanda();
            $vodemanda->setMsgComplementarRetornoTela ( $msg, false );
        }
    }
    function alterarApenasVODemanda($vo, $comControleTransacao = true, $vocontratoatualizado = null, $vodemandatram = null) {
        return $this->alterarMais ( $vo, false, $comControleTransacao, $vocontratoatualizado, $vodemandatram );
    }
    function alterar($vo) {
        return $this->alterarMais ( $vo, true );
    }
    function isDemandaPAAPInativo($vo, $textoFuncao) {
        if ($vo->tipo == dominioTipoDemanda::$CD_TIPO_DEMANDA_PROCADM) {
            $voPA = $this->consultarPAAPDemanda ( $vo );
            if ($voPA != null) {
                $situacaoPAAP = $voPA->situacao;
                $isSituacaoPAAPAtivo = dominioSituacaoPA::existeItem ( $situacaoPAAP, dominioSituacaoPA::getColecaoSituacaoAtivos () );
                if ($isSituacaoPAAPAtivo) {
                    throw new excecaoGenerica ( "$textoFuncao não permitido(a) para demanda cujo PAAP esteja ativo." );
                }
            }
        }
        return true;
    }
    function validarExclusao($vo) {
        $textoFuncao = "Exclusão";
        return $this->isExclusaoPermitida ( $vo, $textoFuncao ) && $this->isDemandaPAAPInativo ( $vo, $textoFuncao );
    }
    
    // o excluir eh implementado para nao usar da voentidade
    // por ser mais complexo
    function excluir($vo) {
        // varDumpAdmin($vo);
        // Start transaction
        // $vo = $this->consultarPorChaveVO($vo);
        $isExclusaoPermitida = $this->validarExclusao ( $vo );
        if ($isExclusaoPermitida) {
            $this->cDb->retiraAutoCommit ();
            try {
                $permiteExcluirPrincipal = $this->permiteExclusaoPrincipal ( $vo );
                // so exclui os relacionamentos se a exclusao for de registro historico
                // e nao existir outro registro vigente que possa utilizar os relacionamentos
                // if($vo->validaExclusaoRelacionamentoHistorico()){
                if ($permiteExcluirPrincipal) {
                    $this->excluirDemandaTramitacao ( $vo );
                    $this->excluirDemandaContrato ( $vo );
                    $this->excluirDemandaProcLicitatorio ( $vo );
                    $this->excluirDemandaSolicCompra ( $vo );
                }
                parent::excluir ( $vo );
                // End transaction
                $this->cDb->commit ();
            } catch ( Exception $e ) {
                $this->cDb->rollback ();
                throw new Exception ( $e->getMessage () );
            }
        } else {
            throw new excecaoGenerica ( "Exclusao não permitida." );
        }
        
        return $vo;
    }
    function excluirDemandaTramitacao($voDemanda) {
        // exclui os docs relacionadas a demanda
        $this->excluirDemandaTramDoc ( $voDemanda );
        
        $vo = new voDemandaTramitacao ();
        $nmTabela = $vo->getNmTabelaEntidade ( false );
        $query = "DELETE FROM " . $nmTabela;
        $query .= "\n WHERE " . voDemandaTramitacao::$nmAtrAno . " = " . $voDemanda->ano;
        $query .= "\n AND " . voDemandaTramitacao::$nmAtrCd . " = " . $voDemanda->cd;
        // echo $query;
        return $this->atualizarEntidade ( $query );
    }
    function excluirDemandaTramDoc($voDemanda) {
        $nmTabela = voDemandaTramDoc::getNmTabelaStatic ( false );
        $query = "DELETE FROM " . $nmTabela;
        $query .= "\n WHERE " . voDemandaTramDoc::$nmAtrAnoDemanda . " = " . $voDemanda->ano;
        $query .= "\n AND " . voDemandaTramDoc::$nmAtrCdDemanda . " = " . $voDemanda->cd;
        // echo $query;
        return $this->atualizarEntidade ( $query );
    }
    function excluirDemandaContrato($voDemanda) {
        $vo = new voDemandaContrato ();
        
        $nmTabela = $vo->getNmTabelaEntidade ( false );
        $query = "DELETE FROM " . $nmTabela;
        $query .= "\n WHERE " . voDemandaContrato::$nmAtrAnoDemanda . " = " . $voDemanda->ano;
        $query .= "\n AND " . voDemandaContrato::$nmAtrCdDemanda . " = " . $voDemanda->cd;
        // echo $query;
        return $this->atualizarEntidade ( $query );
    }
    function excluirDemandaProcLicitatorio($voDemanda) {
        $vo = new voDemandaPL ();
        
        $nmTabela = $vo->getNmTabelaEntidade ( false );
        $query = "DELETE FROM " . $nmTabela;
        $query .= "\n WHERE " . voDemandaPL::$nmAtrAnoDemanda . " = " . $voDemanda->ano;
        $query .= "\n AND " . voDemandaPL::$nmAtrCdDemanda . " = " . $voDemanda->cd;
        // echo $query;
        return $this->atualizarEntidade ( $query );
    }
    function excluirDemandaSolicCompra($voDemanda) {
        $vo = new voDemandaSolicCompra ();
        
        $nmTabela = $vo->getNmTabelaEntidade ( false );
        $query = "DELETE FROM " . $nmTabela;
        $query .= "\n WHERE " . voDemandaSolicCompra::$nmAtrAnoDemanda . " = " . $voDemanda->ano;
        $query .= "\n AND " . voDemandaSolicCompra::$nmAtrCdDemanda . " = " . $voDemanda->cd;
        // echo $query;
        return $this->atualizarEntidade ( $query );
    }
    
    /**
     * verifica se ja existe uma demanda A FAZER de PRORROGACAO para o contrato
     * caso ja exista, a mesma numeracao nao pode ser utilizada como nova demanda.
     * Se ainda assim for necessário, a mesma demanda deve ser utilizada, nao sendo permitido incluir
     * uma nova demanda para o mesmo termo aditivo de prorrogacao, que deve ser unificada com o novo evento que se deseja registrar
     * RESUMINDO: havendo uma demanda de prorrogacao aberta, para o mesmo contrato, esta deve ser utilizada para qualquer novo evento
     *
     * @return boolean
     */
    function isDemandaTermoExistente($voDemanda) {
        $retorno = false;
        // $voDemanda = new voDemanda();
        // $isSituacaoFechada = $voDemanda->situacao == dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_FECHADA;
        $isSituacaoFechada = isSituacaoDemandaFechada ( $voDemanda->situacao );
        
        $vocontrato = $voDemanda->getContrato ();
        // se a situacao eh pra fechar, nao precisa validar
        if (! $isSituacaoFechada && $vocontrato != null) {
            // $vocontrato = new vocontrato();
            // $voDemanda = new voDemanda();
            // regra geral: nao permite incluir mais de uma demanda pra o mesmo contrato
            // salvo em caso de reajuste, ou tipo de demanda diferente de contrato
            // $voDemanda = new voDemanda();
            $isReajuste = dominioTipoDemandaContrato::existePeloMenosUmaChaveColecaoNoArrayOuStrSeparador ( array_keys ( dominioTipoDemandaContrato::getColecaoReajustamento () ), $voDemanda->tpDemandaContrato );
            $isOutros = dominioTipoDemandaContrato::existeItemArrayOuStrCampoSeparador ( dominioTipoDemandaContrato::$CD_TIPO_OUTROS, $voDemanda->tpDemandaContrato, true );
            $isEspecieMATER = $vocontrato->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER;
            $isDemandaMATER = dominioTipoDemandaContrato::existeItemArrayOuStrCampoSeparador ( dominioTipoDemandaContrato::$CD_TIPO_MATER, $voDemanda->tpDemandaContrato, true );
            
            /*
             * $permiteDemandaMesmoContrato = $voDemanda->tipo != dominioTipoDemanda::$CD_TIPO_DEMANDA_CONTRATO
             * || ($isEspecieMATER && (!$isDemandaMATER && ($isOutros || $isReajuste)));
             */
            
            $permiteDemandaMesmoContrato = isDemandaPermitidaTermoIgual ( $voDemanda );
            
            // var_dump($voDemanda->tpDemandaContrato);
            // throw new excecaoGenerica($voDemanda->tpDemandaContrato . " " . $permiteDemandaMesmoContrato);
            if (! $permiteDemandaMesmoContrato) {
                $filtro = new filtroManterDemanda ( false );
                $filtro->vocontrato = new vocontrato ();
                // $filtro->vodemanda = new voDemanda();
                $filtro->voPrincipal = $voDemanda;
                $filtro->vocontrato->anoContrato = $vocontrato->anoContrato;
                $filtro->vocontrato->cdContrato = $vocontrato->cdContrato;
                $filtro->vocontrato->tipo = $vocontrato->tipo;
                $filtro->vocontrato->cdEspecie = $vocontrato->cdEspecie;
                $filtro->vocontrato->sqEspecie = $vocontrato->sqEspecie;
                
                //consulta a demanda para o mesmo termo e mesmas caracteristicas
                //varDumpAdmin($voDemanda->tpDemandaContrato);
                $filtro->vodemanda->tpDemandaContrato = $voDemanda->tpDemandaContrato;
                //throw new excecaoAtributoInvalido(getColecaoComoStringFormatada($voDemanda->tpDemandaContrato));
                
                $filtro->setCdHistorico ( constantes::$CD_NAO, new voDemanda () );
                $filtro->situacaoExceto = dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_ARQUIVADA;
                
                $colecao = $this->consultarTelaConsulta ( $voDemanda, $filtro );
                
                $colecaoAtributosDemanda = voDemanda::getAtributosPorID();
                $arrayAcomparar = array($colecaoAtributosDemanda[vodemanda::$nmAtrAno], $colecaoAtributosDemanda[vodemanda::$nmAtrCd]);
                $chavePrincipal = getChaveVOPorArrayAtributos($voDemanda, $arrayAcomparar);
                
                $retorno = ! isColecaoVazia ( $colecao );
                
                // $vocontrato = new vocontrato();
                if ($retorno) {
                    $registrocomparar = $colecao[0];
                    $vodemandaTemp = new voDemanda();
                    $vodemandaTemp->getDadosBanco($registrocomparar);
                    $chaveComparar = getChaveVOPorArrayAtributos($vodemandaTemp, $arrayAcomparar);
                    
                    $ismesmademanda = $chaveComparar == $chavePrincipal;
                    /*var_dump($ismesmademanda);
                     var_dump($chaveComparar);
                     var_dump($chavePrincipal);*/
                    
                    if(!$ismesmademanda){
                        $msg = "Já existe uma demanda para o " . $vocontrato->getCodigoContratoFormatado ( true ) . ".<br>Verifique se o TERMO indicado está correto.";
                        $msg .= "<br>Se desejar continuar, sinalize o tipo da demanda como '" . dominioTipoDemandaContrato::$DS_TIPO_OUTROS . "', e a espécie do termo como '" . dominioEspeciesContrato::$DS_ESPECIE_CONTRATO_MATER . "'.";
                        throw new excecaoGenerica ( $msg );
                    }
                }
            }
        }
        
        return $retorno;
    }
    
    /**
     *
     * @param voDemanda $voDemanda
     */
    function incluirColecaoDemandaContrato($voDemanda) {
        $colecao = $voDemanda->colecaoContrato;
        
        foreach ( $colecao as $vocontrato ) {
            if (! $this->isDemandaTermoExistente ( $voDemanda )) {
                $voDemContrato = new voDemandaContrato ();
                $voDemContrato = $voDemanda->getVODemandaContrato ( $vocontrato );
                
                if(isContratoValido($vocontrato)){
                    //$vocontrato = new vocontrato();
                    $tpcontrato = $vocontrato->tipo;
                    $ano = $vocontrato->anoContrato;
                    $array = dominioTipoContrato::getColecaoContratosDescontinuados();
                    if(isMaterContrato($vocontrato, $voDemanda) && in_array($tpcontrato, $array) && $ano >=2025){
                        throw new excecaoAtributoInvalido("Tipo de instrumento '".dominioTipoContrato::getDescricao($tpcontrato)
                                ."' descontinuado a partir de 2025. <br>Contacte, se necessário, o " . voMensageria::$EXCELENTISSIMO_SR_DOUTOR . ".");
                    }
                }
                
                $this->incluirDemandaContrato ( $voDemContrato );
            }
        }
    }
    function incluirDemandaContrato($voDemContrato) {
        $voDemContrato->dbprocesso->cDb = $this->cDb;
        $voDemContrato->dbprocesso->incluir ( $voDemContrato );
    }
    function incluirDemandaProcLicitatorio($voDemandaProcLic) {
        $voDemandaProcLic->dbprocesso->cDb = $this->cDb;
        $voDemandaProcLic->dbprocesso->incluir ( $voDemandaProcLic );
    }
    function incluirDemandaSolicCompra($voDemandaSolicCompra) {
        $voDemandaSolicCompra->dbprocesso->cDb = $this->cDb;
        $voDemandaSolicCompra->dbprocesso->incluir ( $voDemandaSolicCompra );
    }
    function incluirSQL($vo) {
        if ($vo->cd == null || $vo->cd == "") {
            $vo->cd = $this->getProximoSequencialChaveComposta ( voDemanda::$nmAtrCd, $vo );
        }
        return $this->incluirQueryVO ( $vo );
    }
    
    /**
     *
     * @param voDemanda $vo
     * @return voDemanda
     */
    function tratarDados(&$vo) {
        $this->validarGenerico ( $vo);
        
        $tpDemandaContrato = $vo->tpDemandaContrato;
        $fase = $vo->fase;
        $inCaracteristicas = $vo->inCaracteristicas;
        $tipo = $vo->tipo;
        // quando vem da tela eh um array
        // quando vem do banco, deve ser uma string
        // dai eh importante sempre converter pra string
        if (is_array ( $tpDemandaContrato )) {
            $tpDemandaContrato = voDemanda::getArrayComoStringCampoSeparador ( $tpDemandaContrato );
        }
        
        if (is_array ( $fase )) {
            $fase = voDemanda::getArrayComoStringCampoSeparador ( $fase );
        }
        
        //funcao especifica
        $vo->tratarDadosInDocumentos();
        
        if (is_array ( $inCaracteristicas )) {
            $inCaracteristicas = voDemanda::getArrayComoStringCampoSeparador ( $inCaracteristicas );
        }
        
        $vo->tpDemandaContrato = $tpDemandaContrato;
        $vo->fase = $fase;
        $vo->inCaracteristicas = $inCaracteristicas;
        
        if (! dominioTipoDemandaContrato::existeItemArrayOuStrCampoSeparador ( dominioTipoDemandaContrato::$CD_TIPO_REAJUSTE, $tpDemandaContrato )) {
            $vo->inTpDemandaReajusteComMontanteA = null;
        }
        
        if ($vo->inLegado == null) {
            $vo->inLegado = constantes::$CD_SIM;
        }
        
        return $vo;
    }
    
    /**
     *
     * @param voDemanda $voDemanda
     * @param voDemandaTramitacao $voDemTram
     */
    function validarDadosATA($voDemanda, $voDemTram=null) {
        $dbarp = new dbARP ();
        $filtro = new filtroManterARP ( false );
        $vodemandatemp = new voDemanda ();
        $vodemandatemp->ano = $voDemanda->ano;
        $vodemandatemp->cd = $voDemanda->cd;
        $voarp = new voARP ();
        $filtro->voARP = $voarp;
        $filtro->setCdHistorico ( "N", $voarp );
        $filtro->voARP->vodemanda = $vodemandatemp;
        $colecao = $dbarp->consultarTelaConsultaFiltro ( $filtro );
        if (isColecaoVazia ( $colecao )) {
            throw new excecaoGenerica ( "Não existem ATAS relacionadas à demanda." );
        }
        /*
         * if(sizeof($colecao)>1){
         * throw new excecaoGenerica("Dpenas uma demanda relacionada à ATA é permitida.");
         * }
         */
        foreach ( $colecao as $registro ) {
            // $registro = $colecao[0];
            $voarp = voARP::getVODeRegistroBanco ( $registro );
            // varDumpAdmin($voarp);
            // $array = $voarp->getValoresAtributosObrigatorios();
            // $voarp = new voARP();
            $voarp->validarDadosEntidadeInstancia ();
            // static::validarDadosEntidadeArray($array);
        }
        
        $isNaoValidaDocsTram = existeItemNoArrayOuString(dominioCaracteristicasDemandaTram::$CD_NAO_VALIDA_DOCS, $voDemTram->inCaracteristicas);
        if(!$isNaoValidaDocsTram){
            //valida docs demanda
            $tpdoc = dominioTpDocumento::$CD_TP_DOC_ARP;
            $colecaodoc = getDocumentosDemanda(array($voDemanda, $tpdoc));
            
            if(isColecaoVazia($colecaodoc)){
                throw new excecaoGenerica ( "Não existe documento '".dominioTpDocumento::getDescricao($tpdoc)."' relacionado à demanda." );
            }
            
            $numARPDemanda = sizeof($colecaodoc);
            $numARPRegistradas = sizeof($colecao);
            
            if($numARPDemanda != $numARPRegistradas){
                throw new excecaoGenerica ( "A demanda exige $numARPRegistradas documento(s) do tipo '".dominioTpDocumento::getDescricao($tpdoc)."' relacionado(s)." );
            }
        }
    }
    
    function getSQLValuesInsert($vo) {
        $vo = $this->tratarDados ( $vo );
        
        $retorno = "";
        $retorno .= $this->getVarComoNumero ( $vo->ano ) . ",";
        $retorno .= $this->getVarComoNumero ( $vo->cd ) . ",";
        $retorno .= $this->getVarComoNumero ( $vo->tipo ) . ",";
        
        $retorno .= $this->getVarComoString ( $vo->tpDemandaContrato ) . ",";
        $retorno .= $this->getVarComoString ( $vo->inTpDemandaReajusteComMontanteA ) . ",";
        $retorno .= $this->getVarComoNumero ( $vo->cdSetor ) . ",";
        // $retorno.= $this-> getVarComoNumero($vo->situacao);
        $retorno .= $this->getVarComoNumero ( dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_ABERTA ) . ",";
        $retorno .= $this->getVarComoString ( strtoupper ( $vo->texto ) ) . ",";
        $retorno .= $this->getVarComoNumero ( $vo->prioridade ) . ",";
        $retorno .= $this->getVarComoData ( $vo->dtReferencia ) . ",";
        $retorno .= $this->getVarComoNumero ( $vo->cdPessoaRespATJA ) . ",";
        $retorno .= $this->getVarComoNumero ( $vo->cdPessoaRespUNCT ) . ",";
        $retorno .= $this->getVarComoNumero ( $vo->cdPessoaRespApoio ) . ",";
        $retorno .= $this->getVarComoNumero ( $vo->cdPessoaRespRevisor ) . ",";
        $retorno .= $this->getVarComoNumero ( $vo->cdPessoaRespRevisorATJ ) . ",";
        $retorno .= $this->getVarComoString ( $vo->fase ) . ",";
        $retorno .= $this->getVarComoString ( $vo->inDocumentos) . ",";
        $retorno .= $this->getVarComoString ( $vo->inCaracteristicas ) . ",";
        $retorno .= $this->getVarComoString ( $vo->inMonitorar ) . ",";
        $retorno .= $this->getVarComoData ( $vo->dtMonitoramento ) . ",";
        $retorno .= $this->getVarComoString ( voDemanda::getNumeroPRTSemMascara ( $vo->prt ) ) . ",";
        
        $retorno .= $this->getVarComoString ( $vo->inLegado );
        
        $retorno .= $vo->getSQLValuesInsertEntidade ();
        
        return $retorno;
    }
    
    /**
     *
     * @param voDemanda $vo
     * @return string
     */
    function getSQLValuesUpdate($vo) {
        $vo = $this->tratarDados ( $vo );
        
        $retorno = "";
        $sqlConector = "";
        
        if ($vo->prioridade != null) {
            $retorno .= $sqlConector . voDemanda::$nmAtrPrioridade . " = " . $this->getVarComoNumero ( $vo->prioridade );
            $sqlConector = ",";
        }
        
        if ($vo->situacao != null) {
            $retorno .= $sqlConector . voDemanda::$nmAtrSituacao . " = " . $this->getVarComoNumero ( $vo->situacao );
            $sqlConector = ",";
        }
        
        if ($vo->texto != null) {
            $retorno .= $sqlConector . voDemanda::$nmAtrTexto . " = " . $this->getVarComoString ( strtoupper ( $vo->texto ) );
            $sqlConector = ",";
        }
        
        if ($vo->tipo != null) {
            $retorno .= $sqlConector . voDemanda::$nmAtrTipo . " = " . $this->getVarComoNumero ( $vo->tipo );
            $sqlConector = ",";
        }
        
        $retorno .= $sqlConector . voDemanda::$nmAtrTpDemandaContrato . " = " . $this->getVarComoString ( $vo->tpDemandaContrato );
        $sqlConector = ",";
        
        $retorno .= $sqlConector . voDemanda::$nmAtrInTpDemandaReajusteComMontanteA . " = " . $this->getVarComoString ( $vo->inTpDemandaReajusteComMontanteA );
        $sqlConector = ",";
        
        $retorno .= $sqlConector . voDemanda::$nmAtrCdPessoaRespATJA . " = " . $this->getVarComoNumero ( $vo->cdPessoaRespATJA );
        $sqlConector = ",";
        
        $retorno .= $sqlConector . voDemanda::$nmAtrCdPessoaRespUNCT . " = " . $this->getVarComoNumero ( $vo->cdPessoaRespUNCT );
        $sqlConector = ",";
        
        $retorno .= $sqlConector . voDemanda::$nmAtrCdPessoaRespApoio . " = " . $this->getVarComoNumero ( $vo->cdPessoaRespApoio );
        $sqlConector = ",";
        
        $retorno .= $sqlConector . voDemanda::$nmAtrCdPessoaRespRevisor . " = " . $this->getVarComoNumero ( $vo->cdPessoaRespRevisor );
        $sqlConector = ",";
        
        $retorno .= $sqlConector . voDemanda::$nmAtrCdPessoaRespRevisorATJ . " = " . $this->getVarComoNumero ( $vo->cdPessoaRespRevisorATJ );
        $sqlConector = ",";
        
        $retorno .= $sqlConector . voDemanda::$nmAtrFase . " = " . $this->getVarComoString ( $vo->fase );
        $sqlConector = ",";
        
        $retorno .= $sqlConector . voDemanda::$nmAtrInDocumentos . " = " . $this->getVarComoString ( $vo->inDocumentos );
        $sqlConector = ",";
        
        $retorno .= $sqlConector . voDemanda::$nmAtrInCaracteristicas . " = " . $this->getVarComoString ( $vo->inCaracteristicas );
        $sqlConector = ",";
        
        $retorno .= $sqlConector . voDemanda::$nmAtrInMonitorar . " = " . $this->getVarComoString ( $vo->inMonitorar );
        $sqlConector = ",";
        
        $retorno .= $sqlConector . voDemanda::$nmAtrDtMonitoramento . " = " . $this->getVarComoData ( $vo->dtMonitoramento );
        $sqlConector = ",";
        
        $retorno .= $sqlConector . voDemanda::$nmAtrProtocolo . " = " . $this->getVarComoString ( voDemanda::getNumeroPRTSemMascara ( $vo->prt ) );
        $sqlConector = ",";
        
        // $retorno = $retorno . $sqlConector . $vo->getSQLValuesUpdate ();
        $retorno = $retorno . $vo->getSQLValuesEntidadeUpdate ();
        
        return $retorno;
    }
    
    function validaTermoCaracteristicasDemandaAlteraValorContrato($vocontratoDemanda, $levantarExcecao = true) {
        // $vocontratoDemanda = new vocontrato();
        try {
            $colecaoesperada = dominioCaracteristicasContrato::getColecaoAlteraVLUnitario ();
            $colecaoesperadachaves = array_keys ( $colecaoesperada );
            
            $isMater = $vocontratoDemanda->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER;
            // varDumpAdmin($vocontratoDemanda);
            // so sera demanda de alteracao de valor SE NAO FOR MATER, posto que ainda nao foi numerado o apostilamento
            $isalteravlunitario = isCaracteristicaContrato ( $vocontratoDemanda, $colecaoesperadachaves );
            
            $validacaracteristicas = ! $isalteravlunitario && ! $isMater;
            if ($validacaracteristicas) {
                throw new excecaoGenerica ( "A demanda não condiz com as características do termo. " . "<br>|Características termo: " . dominioCaracteristicasContrato::getDescricaoColecaoChave ( $vocontratoDemanda->inCaracteristicas, false, dominioCaracteristicasContrato::getColecaoConsulta () ) . "<br>|Características esperadas: " . getStringDoArrayComSeparador ( $colecaoesperada ) . "<br>" . $vocontratoDemanda->getCodigoContratoFormatado ( true ) );
            }
        } catch ( Exception $ex ) {
            if ($levantarExcecao) {
                throw $ex;
            }
        }
    }
    
    /**
     * alterar especifico da demanda permite inclusao de encaminhamento
     * @param array $pArrayNmAtributos
     */
    function alterarVOAtributosEspecificosDemanda($vodemanda, $pArrayNmAtributos, $registrodemanda = null, $levantarExcecao = true) {
        $array = $this->alterarVOAtributosEspecificosDemandaArray($vodemanda, $pArrayNmAtributos, $registrodemanda, $levantarExcecao);
        return $array[0];
    }
    
    static function getStrListaAtributosAlterados($pArrayNmAtributos){
        //formato
        //$pArrayNmAtributos[voDemanda::$nmAtrPrioridade] = array("prioridade", dominioTpDadosSQL::$CD_TP_DADO_DECIMAL);
        //$pArrayNmAtributos[voDemanda::$nmAtrCdUsuarioUltAlteracao] = array("cdUsuarioUltAlteracao", dominioTpDadosSQL::$CD_TP_DADO_DECIMAL);
        if($pArrayNmAtributos != null && !isColecaoVazia($pArrayNmAtributos)){
            foreach ($pArrayNmAtributos as $idatributo => $array){
                $item = $array[0];
                if(!isAtributoValido($item)){
                    $item = $idatributo;
                }
                $retorno[] = $item;
            }
            $retorno = implode("|", $retorno);
        }
        return $retorno;
    }
    
    function alterarVOAtributosEspecificosDemandaArray($vodemanda, $pArrayNmAtributos, $registrodemanda = null, $levantarExcecao = true, $forcarNAOalterarVOPAI=false) {
        $this->cDb->retiraAutoCommit ();
        try {
            // o controle de transacao eh feito pelo dbdemanda
            //$vodemanda = new voDemanda();
            $log .= "Prioridade demanda ANTES ALTERACAO ESPECIFICA: " . dominioPrioridadeDemanda::getDescricao($vodemanda->prioridade);
            $log .= "<br>ID conexao " . $this->cDb->getIdConexao();
            
            $retornavlatualizado = true;
            $retorno = parent::alterarVOAtributosEspecificos ( $vodemanda, $pArrayNmAtributos, false, $levantarExcecao, $retornavlatualizado);
            
            //$retorno = new voDemanda();
            $log .= "<br>".voentidade::$nmAtrDhUltAlteracao." VORetorno : " . $retorno->dhUltAlteracao;
            $log .= "<br>Prioridade VODEMANDA APOS: " . dominioPrioridadeDemanda::getDescricao($vodemanda->prioridade);
            $log .= "<br>Prioridade VORETORNO APOS: " . dominioPrioridadeDemanda::getDescricao($retorno->prioridade);
            $log .= "<br>";
            
            if(!constantes::$FLAG_LOG_JOB_ATIVADO){
                $log = "";
            }
            
            //$vodemanda = new voDemanda();
            $textoComplementar = $vodemanda->textoTramitacaoComplementar;
            if(isAtributoValido($textoComplementar)){
                $textoComplementar = "\n$textoComplementar";
            }
            $db = new dbDemandaTramitacao ();
            $db->copiarConexao ( $this );
            
            $listaAtribs = static::getStrListaAtributosAlterados($pArrayNmAtributos);
            if ($registrodemanda != null) {
                $cdSetorDestino = $registrodemanda [voDemandaTramitacao::$nmAtrCdSetorAtual];
                $vodemandaaux = new voDemandaTramitacao ();
                $vodemandaaux->dbprocesso = $db;
                $vodemandaaux->textoTram = "Atribs.Alterados:$listaAtribs.$textoComplementar";
                $vodemandaaux->cdSetorDestino = $cdSetorDestino;
                $vodemandaaux->cdUsuarioInclusao = $vodemandaaux->cdUsuarioUltAlteracao = $vodemanda->cdUsuarioUltAlteracao;
                $vodemandaaux->voUsuarioInfo = $vodemanda->voUsuarioInfo;
                
                $log .= "Iniciando nova tramitacao demanda...";
                //AQUI NAO VAI ALTERAR O DEMANDA PAI PORQUE EH SO PRA TRAMITAR A INFO
                $db->atualizarEncaminhamentoDemanda ( $registrodemanda, $vodemandaaux, false, $forcarNAOalterarVOPAI);
                
                $log .= $msgcompl = "<br>Alteração de atributos específicos COM encaminhamento.";
                
                $log .= $vodemandaaux->getMsgComplementarRetornoTela();
                
            } else {
                // $vodemanda = new voDemanda();
                $log .= $msgcompl = "<br>Alteração de atributos específicos de demanda SEM encaminhamento.";
            }
            $vodemanda->setMsgComplementarRetornoTela ($msgcompl, false );
            
            // End transaction
            $this->cDb->commit ();
        } catch ( Exception $e ) {
            $this->cDb->rollback ();
            //$exnova = clone $e;
            $exnova = new excecaoAlteracaoEspecificaInvalida("Erro ao alterar atributos especificos da demanda.", $e, $vodemanda);
            $exnova->acrescentarMsgExcecao($log);
            throw $exnova;
        }
        return array($vodemanda, $log);
    }
    
    function tramitarDemandaAutomatico($vodemandaaux){
        $db = new dbDemandaTramitacao ();
        // $db->cDb = $this->cDb;
        $db->copiarConexao ( $this );
        $cdSetorDestino = $vodemandaaux->cdSetorDestino;
        $cdSetorOrigem = $vodemandaaux->cdSetorOrigem;
        
        if(!isAtributoValido($cdSetorOrigem)){
            throw new excecaoGenerica("Setor origem inválido para atualização de encaminhamento demanda.");
        }
        
        if(!isAtributoValido($cdSetorDestino)){
            throw new excecaoGenerica("Setor destino inválido para atualização de encaminhamento demanda.");
        }
        
        $db->encaminharDemanda($vodemandaaux, false);
        //encaminharDemanda(&$vo, $comControleTransacao=true, $vocontratoatualizado=null, $isTramitacaoPrincipal=true) {
    }
    
    /**
     *
     * @param string $idContratoSistemaExterno
     * @param array $registro
     * @param voDemanda|voDemandaTramitacao $voOrientacao
     * @param boolean $isRetificacao
     */
    function alterarDadosPublicacaoTCE($idContratoSistemaExterno, $registro, $voOrientacao, $isRetificacao=false){
        $cdFuncaoSistema = constantes::$CD_FUNCAO_PUBLICAR_TCE;
        $vocontrato = new vocontrato ();
        $vocontrato->getDadosBanco ( $registro );
        
        if (! isAtributoValido ( $idContratoSistemaExterno )) {
            throw new excecaoAtributoObrigatorio ( "Id. Remessa TCE obrigatório!" );
        }
        
        $nmAtributoAtualizar = "idRemessaTCE";
        $vocontrato->$nmAtributoAtualizar = $idContratoSistemaExterno;
        
        // por enquanto apenas TCe guarda o id no termo
        $pArrayNmAtributos [vocontrato::$nmAtrIdRemessaTCE] = array (
                $nmAtributoAtualizar,
                dominioTpDadosSQL::$CD_TP_DADO_NUMERO,
                $idContratoSistemaExterno
        );
        $dbcontrato = new dbcontrato ();
        $dbcontrato->copiarConexao ( $this );
        $dbcontrato->alterarVOAtributosEspecificos ( $vocontrato, $pArrayNmAtributos, false );
        $msg = "Publicação '$cdFuncaoSistema' com o id $idContratoSistemaExterno registrada na função '" . vocontrato::getTituloJSP () . "'";
        return $msg;
    }
    
    /**
     *
     * @param string $cnpj
     * @param voContratoInfo $vocontratoinfotempDadosPNCP
     * @param array $registro
     * @param boolean $isRetificacao
     * @return array
     */
    function alterarDadosPublicacaoPNCP($vocontratoinfotempDadosPNCP, $registro, $isRetificacao=false){
        $cdFuncaoSistema = constantes::$CD_FUNCAO_PUBLICAR_PNCP;
        $vocontratoinfo = new voContratoInfo();
        $vocontratoinfo->getDadosBanco($registro);
        
        $voContrato = new vocontrato();
        $voContrato->getDadosBanco($registro);
        
        //para tramitar o documento de publicacao gerado
        $registroDemanda = $registro[voDemanda::$ID_REQ_IdDemanda];
        $voDemanda = new voDemanda();
        $voDemanda->getDadosBanco($registroDemanda);
        
        $cnpj = getCNPJPorNumeroContratoPNCP($vocontratoinfotempDadosPNCP->contratoPNCP);
        $isMater = isMaterContrato($voContrato);
        if($isMater){
            $contratoPNCP=$vocontratoinfotempDadosPNCP->contratoPNCP;
            $anoContratoPNCP=$vocontratoinfotempDadosPNCP->anoContratoPNCP;
            $cdContratoPNCP=$vocontratoinfotempDadosPNCP->cdContratoPNCP;
            //$vousuinfo = new voUsuarioInfo();
            $vousuinfo = $vocontratoinfo->voUsuarioInfo;
            
            if(isAtributoValido($cdContratoPNCP)){
                $contratoPNCP = getContratoPNCPFormatado($cnpj, $cdContratoPNCP, $anoContratoPNCP);
            }
            
            $msgTitulo = "Erro ao alterar info.gerais";
            $erroAoIndicarContratoPNP = !isAtributoValido($contratoPNCP) || !isAtributoValido($anoContratoPNCP) || !isAtributoValido($cdContratoPNCP);
            if($erroAoIndicarContratoPNP){
                $arraymsg["CNPJ"] = $cnpj;
                $arraymsg["contratoPNCP"] = $contratoPNCP;
                $arraymsg["anoContratoPNCP"] = $anoContratoPNCP;
                $arraymsg["cdContratoPNCP"] = $cdContratoPNCP;
                $msg .= getMsgHTMLErro("$msgTitulo : dados do contrato PNCP são obrigatórios para atualização do registro: " . toString($arraymsg));
                //throw new excecaoAtributoObrigatorio($msg);
            }else{
                $arraytemp = isContratoPNCPFormatoValidoLog($contratoPNCP, false);
                $isformatoPNCPValido = $arraytemp[0];
                $logFormatoPNCP = $arraytemp[1];
                //validacao
                if($isformatoPNCPValido){
                    $vocontratoinfo->contratoPNCP = $contratoPNCP;
                    $vocontratoinfo->anoContratoPNCP= $anoContratoPNCP;
                    $vocontratoinfo->cdContratoPNCP = $cdContratoPNCP;
                    $vocontratoinfo->cdUsuarioUltAlteracao = $vousuinfo->id;
                    
                    $dbcontratoinfo = new dbContratoInfo();
                    $dbcontratoinfo->copiarConexao($this);
                    
                    $pArrayNmAtributos[voContratoInfo::$nmAtrContratoPNCP] = array("contratoPNCP", dominioTpDadosSQL::$CD_TP_DADO_STRING);
                    $pArrayNmAtributos[voContratoInfo::$nmAtrAnoContratoPNCP] = array("anoContratoPNCP", dominioTpDadosSQL::$CD_TP_DADO_NUMERO);
                    $pArrayNmAtributos[voContratoInfo::$nmAtrCdContratoPNCP] = array("cdContratoPNCP", dominioTpDadosSQL::$CD_TP_DADO_NUMERO);
                    $pArrayNmAtributos[voContratoInfo::$nmAtrCdUsuarioUltAlteracao] = array("cdUsuarioUltAlteracao", dominioTpDadosSQL::$CD_TP_DADO_DECIMAL);
                    
                    $msg .= getMsgHTMLSucesso("Alteração de contrato '$cdFuncaoSistema' concluída com sucesso: $contratoPNCP");
                    if(acessoPNCP::isServidorProducao()){
                        $dbcontratoinfo->alterarVOAtributosEspecificos($vocontratoinfo, $pArrayNmAtributos);
                    }else{
                        $msg .= "<br>SERVIDOR TREINAMENTO: dados não foram atualizados no ".constantes::$nomeSistema."!";
                    }
                }else{
                    $msg .= getMsgHTMLErro("$msgTitulo : formato do retorno inválido: '$contratoPNCP' ." . $logFormatoPNCP);
                }
            }
            $conector = "<br>";
            
        }else{
            $msg .= $conector . getMsgHTMLSucesso("Sem alterações em info.gerais.");
            $conector = "<br>";
            //$msg .= $conector . getMsgHTMLSucesso("Sem geração automática de arquivo de publicação.");
        }
        
        /**** IMPLEMENTACAO DOCUMENTO PUBLICACAO AUTOMATICO ****/
        //caminho onde sera salvo o arquivo a enviar
        $caminhoDestino = getCaminhoCompletoGeracaoArquivoPublicacaoPNCP();
        //cria o arquivo de publicacao pra enviar na tramitacao
        $linkPNCP = getLinkContratoPNCPVO($vocontratoinfo);
        if($linkPNCP  === false){
            $msg .= "<br>Erro ao determinar link da publicação.";
        }else{
            $array = gerarPdfDeUrl($linkPNCP, $caminhoDestino);
            $sucesso = $array[0];
            $msgArquivo = $array[1];
            if($sucesso){
                //$msg .= getMsgHTMLSucesso($msgArquivo);
                
                $vodoc = new voDocumento();
                $vodoc->ano = getAnoHoje();
                $vodoc->tp = dominioTpDocumento::$CD_TP_DOC_PUBLICACAO;
                $vodoc->cdSetor = dominioSetor::$CD_SETOR_GEAC;
                //INCLUIR O DOC CRIADO DA PUBLICACAO PRA SER ENVIADO NA TRAMITACAO AO FIM DA OPERACAO PRINCIPAL
                $arraydoc = criaVODocumentoArquivoFisicoPNCP($vodoc, $voContrato);
                $vodoc = $arraydoc[0];
                $sucesso .= $arraydoc[1];
                //$msg .= $arraydoc[2];
                $msg .= "<br>Arquivo de publicação criado com sucesso.";
            }else{
                $msg .= getMsgHTMLErro($msgArquivo);
            }
        }
        /**** IMPLEMENTACAO DOCUMENTO PUBLICACAO AUTOMATICO ****/
        
        $dtPublicacao = $voContrato->dtPublicacao;
        if(!isAtributoValido($dtPublicacao)){
            // guarda a data de publicacao no termo
            $pArrayNmAtributos = array ();
            $dtPublicacao = getDataHoje ();
            $pArrayNmAtributos [vocontrato::$nmAtrDtPublicacaoContrato] = array (
                    "dtPublicacao",
                    dominioTpDadosSQL::$CD_TP_DADO_DATA,
                    $dtPublicacao
            );
            $dbcontrato = new dbcontrato ();
            $dbcontrato->copiarConexao ( $this );
            $dbcontrato->alterarVOAtributosEspecificos ( $voContrato, $pArrayNmAtributos, false );
            
            $msg .= $conector . getMsgHTMLSucesso ( "Data '$dtPublicacao' de publicação '$cdFuncaoSistema' incluída no termo." );
        }else{
            $dtPublicacao = getData($dtPublicacao);
            $msg .= $conector . getMsgHTMLSucesso ( "Termo já publicado em  '$dtPublicacao'." );
        }
        
        return array($msg, $arraydoc);
    }
    
    /**
     *
     * @param string $cdFuncaoSistema
     * @param voDemanda $vo
     * @param array $registro
     * @param array $registroDemanda
     * @param boolean $isRetificacao
     * @return string
     */
    function publicarSistemasExternos($cdFuncaoSistema, $vo, $registro, $registroDemanda, $isRetificacao=false){
        $isTCE = isFuncaoPublicarTCE($cdFuncaoSistema);
        $isPNCP = isFuncaoPublicarPNCP($cdFuncaoSistema);
        
        $isupload = getAtributoComoBooleano(getAtributoHTMLGETouPOST("isupload"));
        $vodoc = new voDocumento();
        $vodoc->getDadosBanco($registro);
        
        validarPublicacaoSistemasExternos($cdFuncaoSistema, $vo, $registro);
        
        //se tudo ta validado, poDE fazer o upload do arquivo
        //garante o upload antes de enviar remessa
        if($isupload){
            $vodoc->uploadArquivo(true, true);
            $vo->acrescentarMsgComplementarRetornoTela("Upload de arquivo realizado com sucesso!");
        }
        
        //validacao do conteudo do arquivo deve ser ultima, porque a partir daqui vai permitir oupload, que nao pode voltar atras
        isArquivoUpLoadValidoSistemasExternos($vodoc);
        
        $token = acessoSistemasExternos::getTokenAcessoGeral($cdFuncaoSistema, $registro);
        $vocontrato = new vocontrato();
        $vocontrato->getDadosBanco($registro);
        
        $vocontratoinfo = new voContratoInfo();
        $vocontratoinfo->getDadosBanco($registro);
        
        $isconvenio = isConvenioEAFins($vocontrato);
        $ismater = isMaterContrato($vocontrato);
        $isTAC = isTAC($vocontrato);
        $isInstrumentoJuridicoAutonomo = isTermoAutonomo($vocontrato);
        
        /*if(!$isInstrumentoJuridicoAutonomo && isFuncaoPublicacaoTCE($isTCE)){
         throw new excecaoGenerica("ERRO MONITORADO de envio de termo não autonomo: informar ao sr. supimpa.");
         }*/
        
        $dsSistemaExterno = acessoSistemasExternos::getDsSistemaExterno($cdFuncaoSistema);
        
        $nmAtributoConsultar = "cdPlContratacaoRemessaTCE";
        if(!isFuncaoPublicarTCE($cdFuncaoSistema)){
            $nmAtributoConsultar = "cdPlContratacaoPNCP";
        }
        
        /*if(!isUsuarioAdmin() && !$isInstrumentoJuridicoAutonomo && $isTCE){
         throw new excecaoGenerica("ERRO MONITORADO - PUBLICAÇÃO EM SUSPENSÃO. INFORMAR AO SR. SUPIMPA para enviar os dados usando o log para rastreio!.");
         }*/
        
        $id = $vocontratoinfo->$nmAtributoConsultar;
        $temIdContratacaoRegistradaEconti = isAtributoValido($id);
        $isConsultarARPPNCP = $isPNCP && isContratoARP($vocontratoinfo, true, false);
        
        if(!$temIdContratacaoRegistradaEconti || $isConsultarARPPNCP){
            if(!$isconvenio){
                if($isInstrumentoJuridicoAutonomo){
                    $nmParametroPLRetornoAPI = "id";
                    if($isPNCP){
                        $nmParametroPLRetornoAPI = "XXXX";
                    }
                    
                    //so busca processo de contratacao se for diferente de TAC
                    if(!$isTAC){
                        try{
                            $inCaracDemanda = $vo->inCaracteristicas;
                            //se for envio de dados incompletos nao vai consultar dados da ARP no PNCP
                            //isto porque a SAD nao esta integrando corretamente os processos de ARP
                            $isPublicacaoIncompletaPNCP = existeItemNoArrayOuString(dominioCaracteristicasDemanda::$CD_INTEGRACAO_INCOMPLETA_PNCP, $inCaracDemanda);
                            //$isPublicacaoIncompletaPNCP = true;
                            if($isPublicacaoIncompletaPNCP){
                                $msgtemp = "Demanda sinalizada como publicação com dados incompletos (sem busca de dados da ARP).";
                                $msgtemp .= "<br>Recomenda-se validar essa informação até que a SAD regularize a integração das contratações.";
                                $vo->acrescentarMsgComplementarRetornoTela(getTextoHTMLDestacado($msgtemp, "red", false, "yellow"));
                            }
                            //varDumpAdmin("passo 1");
                            if($isConsultarARPPNCP && !$isPublicacaoIncompletaPNCP){
                                //varDumpAdmin("passo 2");
                                //QUANDO É ATA PNCP O PROCESSO É DISTINTO PARA BUSCAR O ID DA ATA
                                $stdProcessoContratacao = new stdClassPublicacaoContratacaoPNCP(null);
                                $stdProcessoContratacao->token = $token;
                                $stdProcessoContratacao->registro = $registro;
                                $stdProcessoContratacao->cdEndPoint = acessoPNCP::$CD_ENDPOINT_CONSULTAR_ARP_PORCOMPRA;
                                $dadosSTD = consultarProcessoContratacaoPNCPDados($stdProcessoContratacao);
                                $arrayOuStd = new stdClassPublicacaoARPDadosPNCP($dadosSTD[1]);
                                
                                //varDumpAdmin($arrayOuStd);
                                $voARP = new voARP();
                                $voARP->getDadosBanco($registro);                                
                                
                                //se for 1 ATA, sera um array de 1 elemento
                                $arrayARPJSON = $arrayOuStd->colecaoARP;
                                $qtdARP = $arrayOuStd->totalRegistros;
                                if($qtdARP>1){
                                    //$numARPPNCP = getNumPNCPARPPorId($voARP->idARPPNCP);
                                    $colecaoARP =  $arrayOuStd->colecaoARP;
                                    foreach ($colecaoARP as $arrayARPTemp){
                                        $idARPPNCP = $arrayARPTemp["numeroControlePNCP"];
                                        //varDumpAdmin($idARPPNCP . " == " . $voARP->idARPPNCP);
                                        if($idARPPNCP == $voARP->idARPPNCP){
                                            $achouARP = true;
                                            $jsonARP = $arrayARPTemp;
                                        }                                        
                                    }                                    
                                    if(!$achouARP){
                                        throw new excecaoErroPublicacaoPNCP("Mais de uma ARP encontrada para a contratação. Informe o sequencial da ARP desejada.");
                                    }                                    
                                }else{
                                    $jsonARP = $arrayARPJSON[0];
                                }
                                
                                $stdARP = new stdClassPublicacaoARPPNCP($jsonARP);
                                //varDumpAdmin($arrayOuStd->data);
                                $sqARPPNCP = $stdARP->sequencialAta;
                                
                                //a SAD ainda nao regularizou a inclusao de processo de contratacao de ARP no PNCP
                                //considerando que ainda nao esta incluindo as unidades vinculadas a ATA
                                //varDumpAdmin("ATA " . $sqARPPNCP);
                                $registro[voContratoInfo::$NmAtrSequencialAtaPNCP] = $sqARPPNCP;
                                //varDumpAdmin("passo 3");
                                $sucesso = isAtributoValido($sqARPPNCP);
                            }elseif(!$isPNCP){
                                try {
                                    $array = consultarProcessoContratacaoGeral($cdFuncaoSistema, array($token, $registro));
                                    $dados = $array[2];
                                } catch (excecaoErroPublicacaoSistemasExternos $e) {
                                    $msgtemp = "Erro ao consultar contratação:" . $e->erroTratado;
                                    $vo->acrescentarMsgComplementarRetornoTela(getTextoHTMLDestacado($msgtemp, "red", false, "yellow"));
                                } catch (Exception $e) {
                                    $msgtemp = "Erro ao consultar contratação:" . $e->getMessage();
                                    $vo->acrescentarMsgComplementarRetornoTela(getTextoHTMLDestacado($msgtemp, "red", false, "yellow"));
                                }
                            }
                            //qd for PNCP, nao precisa consultar a contratacao
                            $sucesso = $isPNCP || !isColecaoSemQualquerValor($dados);
                            
                            if(!$sucesso){
                                throw new excecaoAtributoObrigatorio("Id. Contratação não encontrado via consulta direta!", null, $vocontratoinfo);
                            }
                        }catch(Exception $ex){
                            //aqui levantada a excecao direto se for PNCP porque ele nao tenta achar em outra UG
                            if($isPNCP){
                                throw $ex;
                            }
                            //varDumpAdmin(2);
                            $cdorgaopl = $vocontratoinfo->cdOrgaoPL;
                            if(!isAtributoValido($cdorgaopl)){
                                throw new excecaoAtributoObrigatorio("Informe o órgão do PL!", null, $vocontratoinfo);
                            }
                            
                            $isOrgaoSEFAZ = isOrgaoSEFAZ($cdorgaopl);
                            $isOrgaosEstaduaisPermitidos = $isOrgaoSEFAZ || isOrgaoSAD($cdorgaopl);
                            if($isOrgaosEstaduaisPermitidos){
                                $msg = "Id. do processo de contratação obrigatório.";
                                $msg .= "<br>Acaso desconheça o id., consulte-o através do $dsSistemaExterno, informando-o na sequência em " . $vocontratoinfo->getTituloJSPComLinkPesquisa();
                                if($isOrgaoSEFAZ){
                                    $ex->acrescentarMsgExcecao("Processo de contratação SEFAZ não encontrado no $dsSistemaExterno!");
                                }
                                $ex->acrescentarMsgExcecao($msg);
                                throw $ex;
                            }else {
                                $temATA = isContratoARP($vocontratoinfo);
                                //so levanta a excecao se nao for contrato de ATA
                                //se for de ATA, o orgao eh externo e nao eh nenhum daqueles acima tratados
                                if(!$temATA){
                                    $ex->acrescentarMsgExcecao("Órgão PL '$cdorgaopl' não identificado para o cadastro no $dsSistemaExterno!");
                                    throw $ex;
                                }
                            }
                        }
                    }else{
                        $vo->acrescentarMsgComplementarRetornoTela(getTextoHTMLDestacado("TAC prescinde de processo de contratação!"), "red", false, "yellow");
                    }
                }else{
                    //presume que os dados do MATER ja possam ser recuperados no proprio remessa da UG responsavel
                    $array = consultarContratoGeral($cdFuncaoSistema, array($token, $registro));
                    $nmParametroPLRetornoAPI = "processoLicitatorioId";
                    if($isPNCP){
                        $nmParametroPLRetornoAPI = "XXXXYY";
                    }
                }
                
                $dados = $array[2];
                //busca primeiramente no retorno dos dados
                //ATENCAO ver como se dá o retorno dos dados no PNCP
                if(isAtributoValido($nmParametroPLRetornoAPI)){
                    $id = $dados[$nmParametroPLRetornoAPI];
                }
            }
        }
        //o id eh o identificador do processo licitatorio na API
        $registro["id"] = $id;
        
        //varDumpAdmin($registro);
        $array = incluirContratoSistemaExterno(array($token, $registro, null, $cdFuncaoSistema));
        $dados = $array[2];
        
        // varDumpAdmin($array);
        try{
            $cnpj = acessoSistemasExternos::getCNPJPorContrato($vocontrato);
            
            //ATENCAO ver como se dá o retorno dos dados no PNCP
            $idContratoSistemaExterno = $dados["id"];
            $vocontrato->idRemessaTCE = $idContratoSistemaExterno;
            
            // A ORDEM DOS EVENTOS ABAIXO EH IMPORTANTE PARA O SUCESSO DA OPERACAO
            // sem contrato incluso, nao ha como incluir arquivo
            // sem arquivo, nao ha como alterar o estagio no TCe, por ex
            $alterarEstagioTCE = false;
            if($isInstrumentoJuridicoAutonomo && $isTCE){
                //so altera pra incluir o contratado quando for mater
                //se chegou aqui, eh pq a inclusao do contrato deu certo
                $arrayContratada = acessoRemessaTCE::inserirContratadoTermo($token, $cnpj, $idContratoSistemaExterno, $registro[vopessoa::$nmAtrDoc]);
                //convenio permite alteracao da situacao sem precisar inserir itens
                $alterarEstagioTCE = $isconvenio;
            }
            
            //11.06.2026
            // PNCP: POR ENQUANTO APENAS A CONTRATACAO E O CONTRATO permitem incluir o arquivo junto com os dados no PNCP
            //       para aditivos no PNCP, deve ser enviado o aditivo para depois enviar o arquivo
            // TCE: o TCE permite o envio do arquivo e dados simultaneos tanto no MATEr quanto em seus aditivos
            $permiteInclusaoSimultaneaComArquivo = isInclusaoTermoComArquivoSimultaneo($vocontrato, $cdFuncaoSistema);
            $enviarArquivoSeparadoDoTermo = !$permiteInclusaoSimultaneaComArquivo && $vodoc->isDocValido();
            if($enviarArquivoSeparadoDoTermo){
                try{
                    //informa o id do contrato inserido para relacionar o documento
                    $registro[vocontrato::$nmAtrIdRemessaTCE] = $idContratoSistemaExterno;
                    acessoSistemasExternos::inserirDocumentoInstrumentoJuridicoGeral($cdFuncaoSistema, array($token, $cnpj, $registro, $vodoc));
                }catch (Exception $e){
                    $vo->acrescentarMsgComplementarRetornoTela(getTextoHTMLDestacado("Erro ao inserir documento do termo: " . $e->getMessage(), "red", false, "yellow"));
                }
            }else{
                $vo->acrescentarMsgComplementarRetornoTela(getTextoHTMLDestacado("Envio do doc. físico de forma simultânea aos dados via API.", "red", false, "yellow"));
            }
            
            if($alterarEstagioTCE){
                try {
                    acessoRemessaTCE::alterarEstagioInstrumentoJuridico($token, $cnpj, $vocontrato, dominioEstagioRemessaTCE::$CD_EM_EXECUCAO);
                    //acessoRemessaTCE::alterarEstagioInstrumentoJuridico($token, $cnpj, $vocontrato, dominioEstagioRemessaTCE::$CD_EM_EXECUCAO, $justificativa, $levantarExcecao=true);                    
                } catch (Exception $e) {
                    $vo->acrescentarMsgComplementarRetornoTela(getTextoHTMLDestacado("Erro ao alterar estágio do termo: " . $e->getMessage()), "red", false, "yellow");
                }
            }
            
            try {
                if($isTCE){
                    $msgSE = $this->alterarDadosPublicacaoTCE($idContratoSistemaExterno, $registro, $isRetificacao);
                }elseif($isPNCP){
                    $sucessoPNCP = true;
                    // $array eh o retorno da inclusao do termo no PNCP
                    $dadosPNCP = $array[1];
                    $logPNCP = $dados[0];
                    $log2 = $array[2];
                    if(isAtributoValido($log2)){
                        $logPNCP = $logPNCP . "<br>$log2";
                    }
                    //"https://pncp.gov.br/pncp-api/v1/orgaos/10572014000133/contratos/2026/10"
                    $location = $dadosPNCP[1];
                    $vocontratoinfotempDadosPNCP = new voContratoInfo();
                    $codigoPNCP = getCodigoRetornoPNCPFormatadoSucesso($location, $vocontratoinfotempDadosPNCP);
                    
                    if(acessoSistemasExternos::$FLAG_PRINT_LOG){
                        $logEspecifico .= "<br>IMPRIMINDO RETORNO PNCP PARA FIns DE RASTREIO";
                        $logEspecifico .= "<br>LOG RETORNO PNCP";
                        $logEspecifico .= "<br>$logPNCP";
                        $logEspecifico .= "<br>LOCATION: " . $location;
                        $logEspecifico .= "<br>RETORNO LOCATION PARA ATUALIZAR ECONTI $codigoPNCP ";
                        varDumpAdmin($logEspecifico);
                    }
                    
                    $registro[voDemanda::$ID_REQ_IdDemanda] = $registroDemanda;
                    $arrayreturn = $this->alterarDadosPublicacaoPNCP($vocontratoinfotempDadosPNCP, $registro, $isRetificacao);
                    $msgSE = $arrayreturn[0];
                    
                    $arraydoc = $arrayreturn[1];
                    $vodoc = $arraydoc[0];
                    $sucessodoc .= $arraydoc[1];
                    
                }else{
                    throw new excecaoGenerica("Sistema externo não reconhecido para atualização na base de dados.");
                }
                //altera situacao demanda para em andamento
                //apenas publicacao no PNCP tem carater definitivo de publicacao, dai a mudanca da situacao da demanda
                if($sucessoPNCP && in_array($vo->situacao, dominioSituacaoDemanda::getColecaoPermiteAlteracaoSistemasExternos())){
                    $pArrayNmAtributosDemanda[voDemanda::$nmAtrSituacao] = array("situacao", dominioTpDadosSQL::$CD_TP_DADO_NUMERO, dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_EM_ANDAMENTO);
                    $this->alterarVOAtributosEspecificos($vo, $pArrayNmAtributosDemanda, false);
                    $vo->acrescentarMsgComplementarRetornoTela("Alterando situacao demanda.");
                }
            } catch (Exception $e) {
                $daRollBack = false;
                throw $e;
            }
            
            //inicia a transacao
            $this->INICIA_CONTROLE_TRANSACAO();
            $daRollBack = true;
            
            //observar se aparecem casos em que o contrato foi alterado com o id mas nao houve atualizacao da tramitacao da demanda
            //para ver se precisara passar a controlar a transacao
            //na funcao abaixo o $msgSE ja eh incluida na string retorno que vai para o log do vo exibido na tela
            $vodemandaaux = $vo->getNovaTramitacao();
            $vodemandaaux->cdSetorOrigem = $vo->cdSetorAtual;
            $vodemandaaux->cdSetorDestino = $vo->cdSetorAtual;
            $vodemandaaux->textoTram = $msgSE;
            $vodemandaaux->cdPessoaRespUNCT = $vo->cdPessoaRespUNCT;
            $vodemandaaux->cdPessoaRespApoio = $vo->cdPessoaRespApoio;
            if($sucessodoc){
                if(acessoSistemasExternos::isServidorProducaoFuncao($cdFuncaoSistema)){
                    //se gerou doc com sucesso, seleciona pra envio a demanda
                    $vodemandaaux->inCaracteristicas = array(dominioCaracteristicasDemandaTram::$CD_ENVIAR_DOC_SEI, dominioCaracteristicasDemandaTram::$CD_ENVIAR_DOC_SEI_REGISTRO);
                    $vodemandaaux->voDoc = $vodoc;
                }else{
                    $log .= "Servidor TREINAMENTO: Sem envio de documento ao SEI";
                }
            }
            
            if($sucessoPNCP){
                //sinaliza o envio de email sobre a publicacao
                $vodemandaaux->inEnvioEmailApoio = true;
            }
            
            $arraytram = array($registroDemanda, $this, false);
            if($isPNCP){
                $arraytram[voDemanda::$nmAtrInCaracteristicas] = dominioCaracteristicasDemanda::$CD_INTEGRACAO_ISOLADA_PNCP;
            }
            $log .= incluirTramitacaoDemandaArray($vodemandaaux, $arraytram);
            $vo->acrescentarMsgComplementarRetornoTela($log . "<BR>");
            $vo->acrescentarMsgComplementarDeUmVO($vodemandaaux);
            
            // End transaction
            $this->FINALIZA_CONTROLE_TRANSACAO();
            
        }catch(Exception $ex){
            //varDumpAdmin($ex->getTraceAsString());
            if($daRollBack){
                $this->DESFAZ_TRANSACAO();
            }
            if($ex instanceof excecaoGenerica){
                $ex->acrescentarMsgExcecao(getTextoHTMLDestaqueAmarelo("ATENÇÃO: Termo publicado COM SUCESSO em sistemas externos '$cdFuncaoSistema', mas o erro indicado deve ser observado!"));
            }
            throw $ex;
        }
        
        /*
         4.2.4. Alterar Estágio do Instrumento Jurídico	70
         4.2.5. Inserir Parte do Instrumento Jurídico	74 => OK
         4.2.7. Inserir Documento no Instrumento Jurídico	78
         4.2.11. Inserir Itens do Instrumento Jurídico	86 => de inicio nao sera feito porque esses dados podem ser importados pelo sistema do processo de contratacao de forma simples
         */
        
        return $vo;
    }
    
    /**
     *
     * @param vodemanda $vo
     * @param array $registroContrato
     * @param array $registroDemanda
     * @param boolean $isRetificacao
     */
    function publicarTCE($vo, $registroContrato, $registroDemanda, $isRetificacao=false){
        return $this->publicarSistemasExternos(constantes::$CD_FUNCAO_PUBLICAR_TCE, $vo, $registroContrato, $registroDemanda, $isRetificacao);
    }
    /**
     *
     * @param vodemanda $vo
     * @param array $registroContrato
     * @param array $registroDemanda
     * @return vodemanda
     */
    function publicarPNCP($vo, $registroContrato, $registroDemanda, $isRetificacao=false){
        $vocontratoinfo = new voContratoInfo();
        $vocontratoinfo->getDadosBanco($registroContrato);
        $temContratacao = isAtributoValidoNenhum($vocontratoinfo->plContratacaoPNCP);
        
        if(!$temContratacao){
            //aqui entrará a inclusao do processo de contratacao inicialmente apenas no PNCP
            //isto porque os dados de inclusao do PNC sao pegos presumindo q ja foram incluidos no remessa TCE
            $isIncluirProcessoContratacaoAutomatico = true; //isDemandaPNCPAutonomo($vo);
            if($isIncluirProcessoContratacaoAutomatico){
                $vo->acrescentarMsgComplementarRetornoTela("INCLUSÃO AUTOMÁTICA DE CONTRATAÇÃO!");
                
                $arraySTD = incluirContratacaoPNCP($vocontratoinfo, $registroContrato);
                $location = $arraySTD[1][1];
                $codigoPL = getCodigoRetornoPNCPFormatadoSucesso($location, $vocontratoinfo);
                if(isAtributoValidoNenhum($vocontratoinfo->plContratacaoPNCP)){
                    try {
                        /*** ALTERA CONTRATOINFO **/
                        $dbcontratoinfo = new dbContratoInfo();
                        $dbcontratoinfo->copiarConexao($this);
                        
                        //formata os dados referentes à contratacao PNCP
                        $vocontratoinfo->setDadosContratoPNCPFormatado($codigoPL);
                        
                        $arrayDadosatribespecifico = array(
                                voContratoInfo::$nmAtrPlContratacaoPNCP
                                , "plContratacaoPNCP"
                                , dominioTpDadosSQL::$CD_TP_DADO_STRING
                                , $codigoPL);
                        $pArrayNmAtributosEspecificos = array();
                        $pArrayNmAtributosEspecificos = voentidade::incluirItemArrayAtributoEspecifico($arrayDadosatribespecifico, $pArrayNmAtributosEspecificos);
                        
                        $arrayDadosatribespecifico = array(
                                voContratoInfo::$nmAtrAnoPlContratacaoPNCP
                                , "anoPlContratacaoPNCP"
                                , dominioTpDadosSQL::$CD_TP_DADO_NUMERO
                                , $vocontratoinfo->anoPlContratacaoPNCP);
                        $pArrayNmAtributosEspecificos = voentidade::incluirItemArrayAtributoEspecifico($arrayDadosatribespecifico, $pArrayNmAtributosEspecificos);
                        
                        $arrayDadosatribespecifico = array(
                                voContratoInfo::$nmAtrCdPlContratacaoPNCP
                                , "cdPlContratacaoPNCP"
                                , dominioTpDadosSQL::$CD_TP_DADO_NUMERO
                                , $vocontratoinfo->cdPlContratacaoPNCP);
                        $pArrayNmAtributosEspecificos = voentidade::incluirItemArrayAtributoEspecifico($arrayDadosatribespecifico, $pArrayNmAtributosEspecificos);
                        
                        //varDumpAdmin("CAAALMA! Confirme se a alteracao especifica vai ocorrer no info.geral: <br> " . toString($pArrayNmAtributosEspecificos));
                        
                        $vocontratoinfo = $dbcontratoinfo->alterarVOAtributosEspecificos($vocontratoinfo, $pArrayNmAtributosEspecificos);
                        $codigoPLmsg = "'$codigoPL' ";
                        
                        /**INCLUI TRAMITACAO **/
                        $msgSE = getMsgHTMLSucesso("Publicação ".$codigoPLmsg."contratação realizada com sucesso.");
                        $vodemandaaux = $vo->getNovaTramitacao();
                        $vodemandaaux->cdSetorOrigem = $vo->cdSetorAtual;
                        $vodemandaaux->cdSetorDestino = $vo->cdSetorAtual;
                        $vodemandaaux->textoTram = $msgSE;
                        $log .= incluirTramitacaoDemandaArray($vodemandaaux, array($registroDemanda, $this, true));
                        $vo->acrescentarMsgComplementarRetornoTela($log);
                    } catch (Exception $e) {
                        $vo->acrescentarMsgComplementarRetornoTela("ATENÇÃO: verifique o tratamento ao erro a seguir:");
                        $vo->acrescentarMsgComplementarRetornoTela($e->getMessage());
                    }
                }else{
                    $vo->acrescentarMsgComplementarRetornoTela("Erro ao registrar contratação PNCP em infos gerais.");
                }
                $vo->acrescentarMsgComplementarRetornoTela("Retorno API para a contratação: '$location' .");
                $vo->acrescentarMsgComplementarRetornoTela("Realize novamente a operação para publicar o termo desejado.");
            }else{
                throw new excecaoErroPublicacaoPNCP("Contratação não permite publicação PNCP automática.");
            }
            
            return $vo;
        }else{
            return $this->publicarSistemasExternos(constantes::$CD_FUNCAO_PUBLICAR_PNCP, $vo, $registroContrato, $registroDemanda, $isRetificacao);
        }
    }
    
    /**
     * funcao para recebimento do SEI pelo econti
     * @param vodemanda $voDemanda
     *
     * ETAPAS DO RETORNO DOS APOSTILAMENTOS ASSINADOS
     1° Abre as demandas em vermelho, confere se foi assinada.
     2° Abre o econti, procura a demanda referente ao apostilamento assinado.
     3° Coloca o despacho para o apoio fechar a demanda. E coloca o doc. expresso.
     4° Volta no SEI e atribui a demanda ao apoio responsável.
     */
    function receberSEIDemanda($voDemanda, $isConsultarAndamentos = true, $levantarExcecao=true){
        //PENSAR EM MUDAR O VODEMANDA PARA REGISTRO, QUE PERMITIRA TRAZER OS DADOS NECESSARIOS PARA A OPERACAO
        //COMO POR EX O LOGIN DO USU RESPONSAVEL USADO NA ATRIBUICAO AUTOMATICA DO SEI
        $sei = $voDemanda->prt;
        $seihtml = getSEIExibicaoPadraoEconti($sei);
        $situacaodemanda = $voDemanda->situacao;
        $tpDemanda = $voDemanda->tipo;
        $vocontrato = $voDemanda->getContrato();
        if(dominioTipoDemanda::isContratoObrigatorio($tpDemanda) && !isContratoValido($vocontrato)){
            return validaLevantaExcecao(new excecaoAtributoInvalido("Contrato não informado para a demanda em questão."), $levantarExcecao);
        }
        
        if(!isAtributoValido($sei)){
            return validaLevantaExcecao(new excecaoAtributoInvalido("SEI obrigatório para processamento da demanda."), $levantarExcecao);
        }
        
        if(in_array($situacaodemanda, array_keys(dominioSituacaoDemanda::getColecaoEncerrada()))){
            return validaLevantaExcecao(new excecaoAtributoInvalido("Situação '".dominioSituacaoDemanda::getDescricao($situacaodemanda)."' não permitida para processamento da demanda."), $levantarExcecao);
        }
        
        $objWS = getObjetoComunicacaoSEI();
        /** 1 - ABRE A DEMANDA/CONSULTA O SEI **/
        $stdClassSEI = getStdClassSEIProcesso($sei, $objWS, "S", "S");
        $unidadesAberto = $stdClassSEI->colecaoUnidadesProcedimentoAberto;
        $colecaoGEAC = getColecaoUnidadesAbertasGEAC($unidadesAberto);
        
        $qtdUnidades = 0;
        if(!isColecaoVazia($colecaoGEAC)){
            $qtdUnidades = sizeof($colecaoGEAC);
        }
        
        //por enqt permite para apenas uma unidade aberta
        if($qtdUnidades > 1){
            return validaLevantaExcecao(new excecaoGenerica("Processamento permitido para apenas UMA unidade de contratos.",0, null, $voDemanda), $levantarExcecao);
        }
        
        $unidadeAberto =  $colecaoGEAC[0];
        //$unidadeDestino = new stdClassSEIUnidade($ret);
        $unidadeDestino = $unidadeAberto->Unidade;
        $idunidade = $unidadeDestino->IdUnidade;
        $isunidadeGEAC = dominioTabelas::isUnidadeGEAC($idunidade);
        
        if(!$isunidadeGEAC){
            return validaLevantaExcecao(new excecaoGenerica("Processamento permitido apenas para a unidade de contratos.", 0, null, $voDemanda), $levantarExcecao);
        }else{
            $isunidadeGEAC_Apost = dominioTabelas::isUnidadeGEACApost($idunidade);
            //se o termo nao for apost e vier de GEAC APost, levante a exececao
            if($isunidadeGEAC_Apost && !in_array($vocontrato->cdEspecie, dominioEspeciesContrato::getColecaoTermosApostilamentos())){
                return validaLevantaExcecao(new excecaoAtributoInvalido("Erro ao tratar demanda SEM APOSTILAMENTO para o SETOR '".$unidadeDestino->Sigla."'."), $levantarExcecao);
            }
            
            $isprorrog = isTermoProrrogacaoContrato($vocontrato);
            if(!$isprorrog && !$isunidadeGEAC_Apost && in_array($vocontrato->cdEspecie, dominioEspeciesContrato::getColecaoTermosApostilamentos())){
                return validaLevantaExcecao(new excecaoAtributoInvalido("Erro ao tratar demanda de APOSTILAMENTO para o SETOR '".$unidadeDestino->Sigla."'."), $levantarExcecao);
            }
        }
        
        $usuAtribuicao = $unidadeAberto->UsuarioAtribuicao;
        $isSEIAtribuido = $usuAtribuicao->isUsuarioAtribuido();
        $isCdSetorEcontiAtualGEAC = $voDemanda->cdSetorAtual == dominioSetor::$CD_SETOR_GEAC; 
        if($isSEIAtribuido && $isCdSetorEcontiAtualGEAC){
            $nome = $usuAtribuicao->Nome;
            return validaLevantaExcecao(new excecaoGenerica("SEI $seihtml JÁ <b>RECEBIDO</b> e ATRIBUÍDO a '$nome'.", 0, null, $voDemanda), $levantarExcecao);
        }
        
        $datahora = $stdClassSEI->UltimoAndamento->DataHora;
        $despacho = $stdClassSEI->UltimoAndamento->Descricao;
        if($isConsultarAndamentos){
            $idunidadegeac = dominioTabelas::getIDUnidadeSEI(dominioTabelas::$CD_UNID_GEAC);
            $retAndamentos = listarAndamentos($sei, array($objWS, $idunidadegeac));
            if(isAtributoSEIValido($retAndamentos)){
                $stdAndamento = new stdClassSEIAndamento($retAndamentos[0]);
                //so usa ultimo andamento se nao for da GEAC
                if($stdAndamento->Unidade->IdUnidade != $idunidadegeac){
                    $datahora = $stdAndamento->DataHora;
                    $despacho = $stdAndamento->Descricao;
                }
            }
        }//caso contrario permanece o andamento anterior
        
        if(!isAtributoValido($despacho)){
            return validaLevantaExcecao(new excecaoGenerica("Despacho SEI não reconhecido.", 0, null, $voDemanda), $levantarExcecao);
        }
        
        /** 2 e 3 - CONFIRMA A DEMANDA ECONTI e COLOCA O DESPACHO RECEBIMENTO A DEMANDA**/
        $cdSetorAtual = $voDemanda->cdSetorAtual;
        if(!isAtributoValido($cdSetorAtual)){
            return validaLevantaExcecao(new excecaoAtributoObrigatorio("Setor ATUAL da demanda não determinado.", null, $voDemanda), $levantarExcecao);
        }
        if($cdSetorAtual == dominioSetor::$CD_SETOR_GEAC){
            $dessetor = dominioSetor::getDescricao($cdSetorAtual);
            //significa que ela ja foi recebida manualmente pelo econti, quando deveria ser automatica
            return validaLevantaExcecao(new excecaoGenerica("Para recebimento, a demanda deve se encontrar em setor DIFERENTE de '$dessetor'.", 0, null, $voDemanda), $levantarExcecao);
        }
        
        $cdusuRespDemanda = $voDemanda->cdPessoaRespUNCT;
        if(!isAtributoValido($cdusuRespDemanda)){
            return validaLevantaExcecao(new excecaoAtributoObrigatorio("Demanda exige atribuição do responsável.", null, $voDemanda), $levantarExcecao);
        }
        
        $textoTramitacao = "$datahora|$despacho";
        $votramitacao = new voDemandaTramitacao();
        $votramitacao->copiarDadosDemanda($voDemanda);
        $votramitacao->cdSetorOrigem = $voDemanda->cdSetorAtual;
        $votramitacao->cdSetorDestino = dominioSetor::$CD_SETOR_GEAC;
        $votramitacao->textoTram = getTextoTramitacaoAutomatica($textoTramitacao);
        $votramitacao->dtReferencia = getDataHoje();
        
        //indica o envio de email para a tramitacao recebida
        $votramitacao->isForcarEnvioEmailTram = true;
        $dbdemandatram = new dbDemandaTramitacao();
        
        //varDumpAdmin($votramitacao->cd . " " . $votramitacao->ano);
        //throw new excecaoGenerica('CAAAAAAAAAAAAALMA');
        //SO ALTERA A SITUACAO DA DEMANDA PAI
        $pArrayNmAtributosEspecificos = voentidade::incluirItemArrayAtributoEspecifico(array(voDemanda::$nmAtrSituacao, "situacao", dominioTpDadosSQL::$CD_TP_DADO_NUMERO, dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_EM_ANDAMENTO));
        if(isColecaoSemQualquerValor($pArrayNmAtributosEspecificos)){
            throw new excecaoGenerica("Array de atributos especificos invalidos!");
        }
        
        /** 4 - ATRIBUIR USUARIO RESPONSAVEL NO SEI **/
        return $dbdemandatram->atualizarEncaminhamentoDemanda(null, $votramitacao, true, false, $levantarExcecao, $pArrayNmAtributosEspecificos);
    }
    
    /**
     *
     * @param array $colecaosei
     * @param boolean $levantarExcecao
     */
    function enviarColecaoSEIParaApostilamento($colecaosei, $levantarExcecao=true){
        $log = "";
        $vousuarioinfo = getVOUsuarioInfoLogado(false);
        
        foreach ($colecaosei as $sei){
            try {
                $log .= $this->enviarSEIParaApostilamento($sei, $vousuarioinfo, $levantarExcecao);
                $log .= "Tramitação '$sei' efetuada com SUCESSO!<br><br>";
            } catch (Exception $e) {
                $log .= getTextoHTMLDestacado($e->getMessage()) . "<br><br>";
            }
        }
        return $log;
    }
    /**
     * valida o SEI verificando se eh SEI de encaminhamento da DILC para a GEAC pedindo apostilamento simples
     * @param string $sei
     * @param boolean $levantarExcecao
     * @return boolean
     */
    function enviarSEIParaApostilamento($sei, $vousuarioinfo, $levantarExcecao=true){
        $seihtml = getSEIExibicaoPadraoEconti($sei);
        if(!isAtributoValido($sei)){
            return validaLevantaExcecao(new excecaoAtributoInvalido("SEI obrigatório para processamento da demanda."), $levantarExcecao);
        }
        //consultar SEI para ver se tem demanda aberta com outra finalidade??
        $objWS = getObjetoComunicacaoSEI();
        /** 1 - ABRE A DEMANDA/CONSULTA O SEI **/
        $arrayParamSEI = array($sei, $objWS, "S", "S");
        //manda buscar na unidade dilc
        $idunidadeDILCEnvio = dominioTabelas::getIDUnidadeSEI(dominioTabelas::$CD_UNID_DILC);
        $ret = getDadosConsultarSEIArray($arrayParamSEI, $idunidadeDILCEnvio);
        $stdClassSEI = new stdClassSEIProcesso($ret);
        
        $unidadesAberto = $stdClassSEI->colecaoUnidadesProcedimentoAberto;
        $colecaoDILC = getColecaoUnidadesAbertasDILC($unidadesAberto);
        
        $qtdUnidades = 0;
        if(!isColecaoVazia($colecaoDILC)){
            $qtdUnidades = sizeof($colecaoDILC);
        }
        
        //por enqt permite para apenas uma unidade aberta
        if($qtdUnidades > 1){
            return validaLevantaExcecao(new excecaoGenerica("Processamento $seihtml permitido para apenas UMA unidade de contratos.",0, null, $voDemanda), $levantarExcecao);
        }
        
        $unidadeAberto =  $colecaoDILC[0];
        //$unidadeDestino = new stdClassSEIUnidade($ret);
        $unidadeDestino = $unidadeAberto->Unidade;
        $idunidade = $unidadeDestino->IdUnidade;
        $isunidadeDILC = dominioTabelas::isUnidadeDILC($idunidade);
        
        if(!$isunidadeDILC){
            return validaLevantaExcecao(new excecaoGenerica("Processamento $seihtml permitido apenas para a unidade '$idunidade'.", 0, null, $voDemanda), $levantarExcecao);
        }
        
        $usuAtribuicao = $unidadeAberto->UsuarioAtribuicao;
        $isSEIAtribuido = $usuAtribuicao->isUsuarioAtribuido();
        if($isSEIAtribuido){
            $nome = $usuAtribuicao->Nome;
            return validaLevantaExcecao(new excecaoGenerica("SEI $seihtml JÁ <b>RECEBIDO</b> e ATRIBUÍDO a '$nome'.", 0, null, $voDemanda), $levantarExcecao);
        }
        
        //pega o ultimo andamento para validar
        $retAndamentos = listarAndamentos($sei, array($objWS, $idunidade));
        
        $stdAndamento = new stdClassSEIAndamento($retAndamentos[0]);
        //so usa ultimo andamento se nao for da DILC
        if($stdAndamento->Unidade->IdUnidade != $idunidade){
            $datahora = $stdAndamento->DataHora;
            $despacho = $stdAndamento->Descricao;
        }
        
        if(!isAtributoValido($despacho)){
            return validaLevantaExcecao(new excecaoGenerica("Despacho SEI $seihtml não reconhecido.", 0, null, $voDemanda), $levantarExcecao);
        }
        
        $loginusu = getLoginDeEmail($vousuarioinfo->email);
        if(!isAtributoValido($loginusu )){
            return validaLevantaExcecao(new excecaoGenerica("Login do usuário SEI $seihtml não identificado", 0, null, $voDemanda), $levantarExcecao);
        }
        // FORMATA DESPACHO DO SEI CONSULTADO
        $dados = analisarDespachoApostilamento($despacho);
        
        $isDemandaApostilamento = $dados->isApostilamento;
        $colecaoSetores = $dados->Setores;
        $temSetorDespachoDILC = $colecaoSetores!=null && in_array("SULIC", $colecaoSetores);
        $unidadedestino = dominioTabelas::getIDUnidadeSEI(dominioTabelas::$CD_UNID_GEAC_APOST);
        $dsGEAC = dominioSetor::$DS_SETOR_GEAC;
        $notas = getColecaoComoStringFormatada($dados->DocumentosSEI);
        
        $despachoGEAC = " À $dsGEAC, para apostilamento doc(s). $notas";
        $despachoGEAC = getDespachoSEI($despachoGEAC, $loginusu);
        //varDumpAdmin($dados);
        if($isDemandaApostilamento && $temSetorDespachoDILC){
            enviarProcessoSEI($sei, $unidadedestino, $despachoGEAC, array($objWS, $idunidadeDILCEnvio));
            //o processo deve ser concluido porque o envio nao implica no recebimento no SULIC
            concluirProcessoSEI($objWS, $sei, $idunidadeDILCEnvio);
        }else{
            if(!$temSetorDespachoDILC){
                $erro = "<br>Nao há indicacao da Unidade SULIC no despacho.";
            }
            return validaLevantaExcecao(new excecaoGenerica("SEI $seihtml não se trata de demanda de apostilamento.$erro", 0, null, $voDemanda), $levantarExcecao);
        }
    }
    
    static function getSQLAtributoCdSetorAtualDemanda($nmTabelaDemanda, $nmTabelaTramitacao, $nmAtrbOpcional = null){
        if(!isAtributoValido($nmAtrbOpcional)){
            $nmAtrbOpcional = voDemanda::$nmAtrCdSetorAtual;
        }
        $arraycoalesce[] = "$nmTabelaTramitacao." . voDemandaTramitacao::$nmAtrCdSetorDestino;
        $arraycoalesce[] = "$nmTabelaDemanda." . voDemanda::$nmAtrCdSetor;
        return getSQLCOALESCE($arraycoalesce, $nmAtrbOpcional);
    }
    
    function geraPDFPublicacaoDemanda($registrodemanda, $registrocontrato, $despachoComplementar=null){
        $vodemanda = new voDemanda();
        $vodemanda->getDadosBanco($registrodemanda);
        
        $vocontratoinfo = new voContratoInfo();
        $vocontratoinfo->getDadosBanco($registrocontrato);
        
        $voContrato = new vocontrato();
        $voContrato->getDadosBanco($registrocontrato);
        
        $cdFuncaoSistema = constantes::$CD_FUNCAO_PUBLICAR_PNCP;
        
        if(!isAtributoValidoNenhum($vocontratoinfo->contratoPNCP)){
            throw new excecaoAtributoObrigatorio("Id. Contrato PNCP obrigatório!", null, $vocontratoinfo);            
        }
        
        $dtPublicacao = $voContrato->dtPublicacao;
        if(!isAtributoValido($dtPublicacao)){
            throw new excecaoAtributoObrigatorio("Indicação da data de publicação obrigatória para determinação do arquivo de publicação.");
        }
            
        
        /**** IMPLEMENTACAO DOCUMENTO PUBLICACAO AUTOMATICO ****/
        //caminho onde sera salvo o arquivo a enviar
        $caminhoDestino = getCaminhoCompletoGeracaoArquivoPublicacaoPNCP();
        //cria o arquivo de publicacao pra enviar na tramitacao
        $linkPNCP = getLinkContratoPNCPVO($vocontratoinfo);
        $conector = "";
        if($linkPNCP  === false){
            $msg .= $conector . "Erro ao determinar link da publicação.";
        }else{
            $array = gerarPdfDeUrl($linkPNCP, $caminhoDestino);
            $sucesso = $array[0];
            $msgArquivo = $array[1];
            if($sucesso){
                //$msg .= getMsgHTMLSucesso($msgArquivo);
                
                $vodoc = new voDocumento();
                $vodoc->ano = getAnoHoje();
                $vodoc->tp = dominioTpDocumento::$CD_TP_DOC_PUBLICACAO;
                $vodoc->cdSetor = dominioSetor::$CD_SETOR_GEAC;
                //INCLUIR O DOC CRIADO DA PUBLICACAO PRA SER ENVIADO NA TRAMITACAO AO FIM DA OPERACAO PRINCIPAL
                $arraydoc = criaVODocumentoArquivoFisicoPNCP($vodoc, $voContrato);
                $vodoc = $arraydoc[0];
                $sucessoDoc = $arraydoc[1];
                //$msg .= $arraydoc[2];
                $msg .= $conector. "Arquivo de publicação criado com sucesso.";
            }else{
                $msg .= $conector . getMsgHTMLErro($msgArquivo);
            }
        }
        
        $conector = "<br>";
        /**** IMPLEMENTACAO DOCUMENTO PUBLICACAO AUTOMATICO ****/
        
        $dtPublicacao = $voContrato->dtPublicacao;
        if(!isAtributoValido($dtPublicacao)){
            // guarda a data de publicacao no termo
            $pArrayNmAtributos = array ();
            $dtPublicacao = getDataHoje ();
            $pArrayNmAtributos [vocontrato::$nmAtrDtPublicacaoContrato] = array (
                    "dtPublicacao",
                    dominioTpDadosSQL::$CD_TP_DADO_DATA,
                    $dtPublicacao
            );
            $dbcontrato = new dbcontrato ();
            $dbcontrato->copiarConexao ( $this );
            $dbcontrato->alterarVOAtributosEspecificos ( $voContrato, $pArrayNmAtributos, false );
            
            $msg .= $conector . getMsgHTMLSucesso ( "Data '$dtPublicacao' de publicação '$cdFuncaoSistema' incluída no termo." );
        }else{
            $dtPublicacao = getData($dtPublicacao);
            $msg .= $conector . getMsgHTMLSucesso ( "Termo publicado em  '$dtPublicacao'." );
        }
       
            //observar se aparecem casos em que o contrato foi alterado com o id mas nao houve atualizacao da tramitacao da demanda
            //para ver se precisara passar a controlar a transacao
            //na funcao abaixo o $msgSE ja eh incluida na string retorno que vai para o log do vo exibido na tela
            $vodemandaaux = $vodemanda->getNovaTramitacao();
            $vodemandaaux->cdSetorOrigem = $vodemanda->cdSetorAtual;
            $vodemandaaux->cdSetorDestino = $vodemanda->cdSetorAtual;            
            $vodemandaaux->cdPessoaRespUNCT = $vodemanda->cdPessoaRespUNCT;
            $vodemandaaux->cdPessoaRespApoio = $vodemanda->cdPessoaRespApoio;
            if($sucessoDoc){
                if(acessoSistemasExternos::isServidorProducaoFuncao($cdFuncaoSistema)){
                    //se gerou doc com sucesso, seleciona pra envio a demanda
                    $vodemandaaux->inCaracteristicas = array(dominioCaracteristicasDemandaTram::$CD_ENVIAR_DOC_SEI, dominioCaracteristicasDemandaTram::$CD_ENVIAR_DOC_SEI_REGISTRO);
                    $vodemandaaux->voDoc = $vodoc;
                    
                    $vodemandaaux->situacao = dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_EM_ANDAMENTO;
                    $msg .= "<br>Situação da demanda alterada para " . dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_EM_ANDAMENTO;
                    $alterarDemanda = true;
                }else{
                    $log .= "Servidor TREINAMENTO: Sem envio de documento ao SEI";
                }
                
                $vodemandaaux->inEnvioEmailApoio = true;
            }
            
            $vodemandaaux->textoTram = $msg;
                        
            $arraytram = array($registrodemanda, $this, false, !$alterarDemanda);

            $log .= incluirTramitacaoDemandaArray($vodemandaaux, $arraytram);
            $vodemanda->acrescentarMsgComplementarRetornoTela($log . "<BR>");
            $vodemanda->acrescentarMsgComplementarDeUmVO($vodemandaaux);
        
            return array($log, $arraydoc);
    }
    
}

?>