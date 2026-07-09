<?php

function getSolicCompraDetalhamento($voSolicCompra,$temLupa=true) {
	//$voSolicCompra = new voSolicCompra();
	if($voSolicCompra != null && $voSolicCompra->cd != null){
	?>
<TR>
	<TH class="campoformulario" nowrap width=1%><?=voSolicCompra::getNomeObjetoJSP()?>:</TH>
	<TD class="campoformulario" colspan=3>
	<?php
	/*$arrayParametroXNmAtributo = array ("cd" => voSolicCompra::$nmAtrCd,
			"ano" => voSolicCompra::$nmAtrAno,
			"ug" => voSolicCompra::$nmAtrUG,
	);	
	echo getCampoDetalhamentoVOChave($voSolicCompra,$arrayParametroXNmAtributo,$temLupa);*/
	echo getDetalhamentoHTML("","", $voSolicCompra->getCodigoSolicCompra());
	if ($temLupa) {
		//$voDemanda = new voDemanda();
		echo getLinkPesquisa ( "../".voSolicCompra::getNmTabela()."/detalhar.php?funcao=" . constantes::$CD_FUNCAO_DETALHAR . "&chave=" . $voSolicCompra->getValorChaveHTML() );
	}	
	
	/*if($voSolicCompra->objeto != null){
		echo "<br>" . getInputTextArea(voSolicCompra::$nmAtrObjeto, voSolicCompra::$nmAtrObjeto, $voSolicCompra->objeto, constantes::$CD_CLASS_CAMPO_READONLY);
	}*/
	?>
	</TD>	
</TR>
<?php
	}
	
}

function getCampoDadosSolicCompra($voSolicCompra=null, $nmClass = "camponaoobrigatorio", $complementoHTML=null, $comLupaPesquisa=true) {
	$arrayParametroXNmAtributo = array ("cd" => voSolicCompra::$nmAtrCd,
			"ano" => voSolicCompra::$nmAtrAno,
	);
	
	getCampoDadosVOAnoCd($voSolicCompra, $arrayParametroXNmAtributo, $nmClass, $complementoHTML);
	$arrayNmCampos = array(voSolicCompra::$nmAtrAno, voSolicCompra::$nmAtrCd);
	if($voSolicCompra == null){
		$voSolicCompra = new voSolicCompra();
	}
	echo getLinkPesquisaVOListar($voSolicCompra);
	echo getBorracha($arrayNmCampos);	
	
	/*$comboUG = new select(dominioUGSolicCompra::getColecao());
	$pIDCampoCdUG = $pNmCampoCdUG = voSolicCompra::$nmAtrUG;
	$htmlCdUG = $complementoHTML [2];
	echo " UG: " . $comboUG->getHtmlCombo ( $pIDCampoCdUG , $pNmCampoCdUG , $voSolicCompra->ug , true, $nmClass , false, $htmlCdUG);*/	
}
