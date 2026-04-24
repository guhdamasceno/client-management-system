<?php
function enviarArquivo($error, $size, $name, $tmp_name)
{
    

    if($error !== 0){
        die("Erro no upload: " . $arquivo['error']);
    }

    if($size > 2097152){
        die("Arquivo muito grande. Maximo 2mb");
    }

    $pasta = "arquivos/";

    /*if(!is_dir($pasta)){
        mkdir($pasta, 0755, true);
    }*/

    $nomedoarquivo = $name;
    $novonomedoarquivo = uniqid();
    $extensao = strtolower(pathinfo($nomedoarquivo, PATHINFO_EXTENSION));

    $extensoesPermitidas = ['jpg','png'];

    if(!in_array($extensao, $extensoesPermitidas)){
        die("Tipo de arquivo não aceito");
    }

    $path = $pasta . $novonomedoarquivo . "." . $extensao;
    $deucerto = move_uploaded_file($tmp_name,$path);

    if($deucerto){
        return $path;
    } else {
        return false;
    }

}

?>