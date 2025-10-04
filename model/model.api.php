<?php
date_default_timezone_set('America/Caracas');
require_once("classes/classes.data.php");

class API_Model {
    public $bd;
    public $db;
    public $dbServer;
    public $DolarToday;
    public $BCV;
    public $localBitcoin;
    public $DolarTrue;
    public $fh ;

    public function __construct() {
        $this->dbServer = new Data("monitorve");
        $this->fh=date('Y-m-d H:i:s'); 
    }
    //FUNCIONES BASICAS
    public function consultas($sql){
        $this->dbServer->connect();
        $res=$this->dbServer->getQuery($sql);
            if (pg_num_rows($res) > 0) {
                $ret=pg_fetch_all($res);
            } else {
                $ret = -1;
            }
            return $ret;
    }
    public function modificar($sql){
        $this->dbServer->connect();
        $res=$this->dbServer->getQuery($sql);
        return $res;
    }
    public function insertar($sql){
        $this->dbServer->connect();
        $res=$this->dbServer->getQuery($sql);
        return $res;
    }
    //FUNCIONES BASICAS
    public function cotizaciones() {
        $query="SELECT * FROM api.cotizaciones;";
        return $this->consultas($query);
    }
    // ADDED BY BBG - START ****************/
    public function cotizacionesUSD() {
        $query = "SELECT array_to_json(array_agg(row_to_json(t))) FROM (";
        $query .= "SELECT valor,fecha_update,fecha as hora,nombre,moneda,simbolo FROM api.cotizaciones_usd";
        $query .= ") t";
        return $this->consultas($query);
    }
    public function cotizacionesEUR() {
        $query = "SELECT array_to_json(array_agg(row_to_json(t))) FROM (";
        $query .= "SELECT valor,fecha_update,fecha as hora,nombre,moneda,simbolo FROM api.cotizaciones_eur";
        $query .= ") t";
        return $this->consultas($query);
    }
    public function promediosUSD() {
        $query = "SELECT array_to_json(array_agg(row_to_json(t))) FROM (";
        $query .= "SELECT registros,promedio,fecha_update,nombre,moneda,simbolo FROM api.promedio_usd";
        $query .= ") t";
        return $this->consultas($query);
    }
    public function promediosEUR() {
        $query = "SELECT array_to_json(array_agg(row_to_json(t))) FROM (";
        $query .= "SELECT registros,promedio,fecha_update,nombre,moneda,simbolo FROM api.promedio_eur";
        $query .= ") t";
        return $this->consultas($query);
    }
    // ADDED BY BBG - END ****************/
    public function cotizaciones_api() {
        $query="SELECT CONCAT(ap.nombre,' - ',ap.nombre_c) AS nombre,ap.valor FROM api.cotizaciones ap where ap.simbolo ='$' limit 4;";
        return $this->consultas($query);
    }
    public function cotizaciones_bcv($filtro) {
        $query="SELECT * FROM api.cotizacion ";
        $query.="WHERE id_tipo in (".$filtro.") ORDER BY id desc LIMIT 10";
        return $this->consultas($query);
    }
    public function prepararActualizacion($proveedor) {
        $query="UPDATE api.cotizacion ac
                SET mostrar=false
                WHERE id_tipo=(SELECT id FROM api.cotizacion_tipo WHERE idproveedor=".$proveedor." and id=ac.id_tipo );";
        return  pg_affected_rows($this->modificar($query));
    }
    /**DOLAR TODAY*/
    public function InsertarTasaDolarToday() {
        $query=" INSERT INTO api.cotizacion(id_tipo, valor, fecha, fecha_update, estado, mostrar)
            VALUES (1,".$this->DolarToday['USD']['dolartoday'].", '".$this->fh."', '".$this->fh."', 3, true),(2,".$this->DolarToday['EUR']['dolartoday'].",'".$this->fh."', '".$this->fh."',  3, true);";
        return  pg_affected_rows($this->modificar($query));
    }
    /**DOLAR TODAY*/
     /**DOLAR BCV*/
    public function InsertarTasaBCV() {
        $query=" INSERT INTO api.cotizacion(id_tipo, valor, fecha, fecha_update, estado, mostrar)
            VALUES (3,".$this->BCV['USD'].", '".$this->fh."', '".$this->fh."',  3, true),(4,".$this->BCV['EUR'].", '".$this->fh."', '".$this->fh."', 3, true);";
        return  pg_affected_rows($this->modificar($query));
    }
    /**DOLAR BCV*/
    /**DOLAR LocalBitcoin*/
     public function InsertarTasalocalBitcoin() {
        $query=" INSERT INTO api.cotizacion(id_tipo, valor, fecha, fecha_update, estado, mostrar)
            VALUES (6,".$this->localBitcoin['data'].", '".$this->fh."', '".$this->fh."', 3, true)";
        return  pg_affected_rows($this->modificar($query));
    }
    /**DOLAR LocalBitcoin*/
    /**DOLAR TRUE*/
    public function InsertarTasaDolarTrue() {
        $query=" INSERT INTO api.cotizacion(id_tipo, valor, fecha, fecha_update, estado, mostrar)
            VALUES (7,".$this->DolarTrue.", '".$this->fh."', '".$this->fh."', 3, true)";
        return  pg_affected_rows($this->modificar($query));
    }
    /**DOLAR TRUE*/
    /**Ao*/
    public function notificaciones($usuario,$tipo){
        $array = new \stdClass();
        $array->email=$usuario;
        $array->asunto=urlencode("Notificacion");
        $array->titulo= urlencode($tipo);
        $array->contenido=urlencode('Quieres Saber mas');
        $array->enlace="http://host.opencook.com.ve/opencook-qa/miembro/index.php";
        $res=json_decode(file_get_contents("http://host.opencook.com.ve/opencook-qa/email/index.php?array=".serialize($array)));
        if($res==1):
          return 1;
        else:
          return -1;
        endif;
      }
    /**Ao*/

}
?>
