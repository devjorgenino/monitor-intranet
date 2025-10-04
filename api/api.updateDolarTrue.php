<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept");
header('Content-Type: application/json; charset="UTF-8"');
require 'TwitterAPIExchange.php';
require '../model/model.api.php';
$model= new API_Model;

/** Set access tokens here - see: https://dev.twitter.com/apps/ **/
$settings = array(
    'oauth_access_token' => "515901233-kBlb5HZdCy0wRINVjKxd7tKx95jFMdF17Fj5kio9",
    'oauth_access_token_secret' => "Hvz6q7jv2DsUqdgMAKVQXtpSWxWTh3uEvtAC3kDQnK1UH",
    'consumer_key' => "o0AZlELeXuFpT2obIqrIgLUsh",
    'consumer_secret' => "4WkW1PJu5OByAslaJ3n2vDNlBS9EyN4KGLd4LBreT88HCT45tZ"
);

$url = 'https://api.twitter.com/1.1/statuses/user_timeline.json';
$getfield = '?screen_name=DolarTrue_&count=100';        
$requestMethod = 'GET';
$twitter = new TwitterAPIExchange($settings);
$json =  $twitter->setGetfield($getfield)
                 ->buildOauth($url, $requestMethod)
                 ->performRequest();
$json=json_decode($json);
$data=array();
for ($i=0; $i < count($json); $i++) { 
    if(substr($json[$i]->text,0, 10)=="#DolarTrue"):
        $data=substr(trim($json[$i]->text),15, 54);
        $DolarTrue = explode("💵",$data);
        $DolarTrue[1] = str_replace("Dolar en BsS :","",$DolarTrue[1]);
        $aux = explode(".",$DolarTrue[1]);
        $aux = $aux[0].".".substr($aux[1],0,2);
        $DolarTrue[1] = $aux;
    break;
    endif;
}
$DolarTrue[1]=floatval($DolarTrue[1]);
if(floatval($DolarTrue[1])!=1):
   $res=$model->prepararActualizacion(4);//1 para dolar bcv
    if($res>0):
        $model->DolarTrue=$DolarTrue[1];
        $res=$model->InsertarTasaDolarTrue();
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

