<?php 
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept");
header('Content-Type: application/json; charset="UTF-8"');
require_once '../model/model.api.php';
$api= new API_Model;
$res= $api->cotizaciones();
if($res!=-1):
for ($i=0; $i <count($res) ; $i++) { 
    $res[$i]['valor']= number_format($res[$i]['valor'],2,',','.'); 
    $res[$i]['ayer']=  number_format($res[$i]['ayer'],2,',','.'); 
    $res[$i]['fecha_update']= new DateTime($res[$i]['fecha_update']);
    $res[$i]['fecha_update']= $res[$i]['fecha_update']->format('Y-m-d H:i:s');
}

endif;
echo json_encode($res);
?>  