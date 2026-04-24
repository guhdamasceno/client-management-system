<?php


$hostname = "localhost";
$db = "crud_clientes";
$user = "root";
$senha = "";

$mysqli = new mysqli($hostname, $user, $senha, $db);
if($mysqli -> connect_errno){
    echo "Falha ao conectar: (" . $mysqli -> connect_errno . ")". $mysqli -> connect_error;
}

function formatar_data($data){
   return implode('/',array_reverse(explode('-',$data)));
}

function formatar_telefone($telefone){
  
     $ddd = substr($telefone,0 ,2);
     $pt1 = substr($telefone,2 ,5);
     $pt2 =substr($telefone,7);
     return "($ddd) $pt1- $pt2";
    
}