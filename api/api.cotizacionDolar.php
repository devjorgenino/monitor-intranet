<?php 
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept");
header('Content-Type: application/json; charset="UTF-8"');
require_once '../model/model.api.php';

$api= new API_Model;
$res= $api->cotizacionesUSD();
/*
$data = new \stdClass();
if($res!=-1):
for ($i=0; $i <count($res) ; $i++) { 
    $data->data.=$res[$i]['valor'].", ";
    $data->label.=$res[$i]['nombre'].", ";
}
$data->data=substr($data->data,0,-2);
$data->label=substr($data->label,0,-2);
endif;
echo(json_encode($data));
*/
echo($res[0]['array_to_json']);
?>