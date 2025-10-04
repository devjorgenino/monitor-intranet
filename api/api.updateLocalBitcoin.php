<?php
header('Access-Control-Allow-Origin: *');
header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept");
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('content-type: application/json; charset=utf-8');
require_once '../model/model.api.php';
$model= new API_Model;
$data = json_decode(file_get_contents('https://localbitcoins.com/api/equation/btc_in_usd*USD_in_DOLARTODAY'), true );//proveedor Dolar today
$resp=array();
if($data!=false):
    $res=$model->prepararActualizacion(2);//1 para dolar today
    if($res>0):
        $model->localBitcoin=$data;
        $res=$model->InsertarTasalocalBitcoin();
        if($res>0):
            $resp['msj']="exito";
            $resp['code']=1;
        else:
            $resp['msj']="error";
            $resp['code']=-2;
        endif;
    else:
        $resp['msj']="Error al modificar valores";
        $resp['code']=-1;
    endif;
else:
    $resp['msj']="Error al CONECTAR CON EL PROVEEDOR";
    $resp['code']=-3;
endif;

    echo json_encode($resp);


