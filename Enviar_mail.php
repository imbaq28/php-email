<?php

if($_POST["nombre"]=="" || $_POST["apellido"]=="" || $_POST["email"]=="" || $_POST["comentarios"]=""){
    echo "hubo un error. Revise los campos";
    die();
}
        $text_mail=$_POST["comentarios"];
        $destinatario=$_POST["email"];
        $asunto=$_POST["asunto"];
        $headers="MIME-Version: 1.0\r\n";
        $headers.="Content-type: text/html; charset=iso-8869-1\r\n";
        $headers.="From: Prueba Favio <jfgosugank@gmail.com > \r\n";
        $exito=mail($destinatario,$asunto,$text_mail,$headers);

        if($exito){
            echo "Mensaje enviado con exito";
        }else{
            echo "Ha habido un error";
        }
        



?>