<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept");
header('Content-Type: application/json; charset="UTF-8"');
require_once '../model/model.api.php';
$model= new API_Model;
$data = file_get_contents('http://www.bcv.org.ve');//proveedor Dolar today
$resp=array();
if($data!=false):
    $res=$model->prepararActualizacion(3);//1 para dolar bcv
    if($res>0):
        $bcv=array();
        /* dolar bcv*/
        $dolar_posicion = strpos($data, 'id="dolar"');
        $j=1;
        for ($i=$dolar_posicion+336; $i <($dolar_posicion+354); $i++) { 
            $dolar.=$data[$i];
        }
        $dolar= str_replace ( "</strong>" , "" , $dolar  );
        $dolar= str_replace ( "." , "" , $dolar  );
        $dolar= str_replace ( "," , "." , $dolar  );
        $dolar=floatval($dolar);
        if($dolar!=1):
            $bcv['USD']=$dolar;
        else:
            echo "valor valido";
        endif;
        /* dolar bcv*/ 
        /* euro bcv*/
        $euro_posicion = strpos($data, 'id="euro"');
        $j=1;
        for ($i=$euro_posicion+330; $i <($euro_posicion+347); $i++) { 
            $euro.=$data[$i];
        }
        $euro= str_replace ( "</strong>" , "" , $euro  );
        $euro= str_replace ( "." , "" , $euro  );
        $euro= str_replace ( "," , "." , $euro  );
        $euro=floatval($euro);
        if($euro!=1):
            $bcv['EUR']=$euro;
        else:
            echo "valor valido";
        endif;
        /* euro bcv*/ 

        $model->BCV=$bcv;
        $res=$model->InsertarTasaBCV();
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
?>

