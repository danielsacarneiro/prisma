<?php
// .................................................................................................................
// Classe classConfig

Class config {
    STATIC $PASS = "carbeiro";
    STATIC $USU = "root";
        var $db;
        var $login;
        var $senha;
        var $odbc;
        var $driver;
        var $servidor;
		var $cDb;
          // ...............................................................
         // Construtor

      function __construct() {
                 $this->db        = "unct";
                 $this->login     = static::$USU;
                 $this->senha     = static::$PASS;
                 $this->odbc      = "";
                 $this->driver    = "";
                 $this->servidor  = "localhost";
      }
		
}

?>