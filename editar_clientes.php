<?php

 include('conexao.php');
 $id = intval($_GET['id']);

function limpar_texto($str){
    return preg_replace("/[^0-9]/", "", $str);
}

function dataNaoFuturaDMY($data) {
    // espera DD/MM/AAAA
    $dt = DateTime::createFromFormat('d/m/Y', $data);
    if (!$dt) return false;

    $dt->setTime(0,0,0);
    $hoje = new DateTime();
    $hoje->setTime(0,0,0);

    return $dt <= $hoje;
}



function dataValidaMaiorIdade($data, $idadeMinima = 18) {
    // espera DD/MM/AAAA
    $dt = DateTime::createFromFormat('d/m/Y', $data);
    if (!$dt) return false;

    $dt->setTime(0,0,0);

    $hoje = new DateTime();
    $hoje->setTime(0,0,0);

    // não permite data futura
    if ($dt > $hoje) return false;

    $idade = $dt->diff($hoje)->y;

    return $idade >= $idadeMinima;
}


if(count($_POST)> 0){
   
    
    $erro = false;
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $telefone = $_POST['telefone'];
    $nascimento = $_POST['nascimento'];

    if(empty($nome)){
        $erro = "Preencha o Nome!!";
    }
    if(empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)){
        $erro = "Preencha o Email!!";
    }
    if (empty($nascimento)) {
    $erro = "Preencha a data de nascimento!";
} else {
    $pedacos = explode('/', $nascimento);

    if (
        count($pedacos) != 3 ||
        !checkdate((int)$pedacos[1], (int)$pedacos[0], (int)$pedacos[2])
    ) {
        $erro = "Data de nascimento inválida (use dia/mês/ano).";
    } elseif (!dataNaoFuturaDMY($nascimento)) {
        $erro = "A data de nascimento não pode ser no futuro.";
    } elseif (!dataValidaMaiorIdade($nascimento, 18)) {
        $erro = "Cadastro permitido apenas para maiores de 18 anos.";

    } 
    
    else {
        // converte para salvar no banco (YYYY-MM-DD)
        $nascimento = $pedacos[2] . '-' . $pedacos[1] . '-' . $pedacos[0];
    }
    

  }

    if(!empty($telefone)){
        $telefone = limpar_texto($telefone);
        if(strlen($telefone) != 11 )
            $erro = " Coloque um telefone valido";
    }

    if($erro){
        echo "<p><b>$erro</b></p>";
    }   
    else {
        $sql_code = "UPDATE clientes SET nome = '$nome', 
        email ='$email', 
        telefone = '$telefone', 
        nascimento = '$nascimento'
        WHERE id = '$id'";
        $deu_certo = $mysqli -> query($sql_code) or die($mysqli->error);
        if($deu_certo){
             echo "<p><b>Cliente atualizado com sucesso!!!</b></p>";
             unset($_POST);
            }    }
    
}

$sql_cliente ="SELECT * FROM clientes WHERE id = '$id'";
$query_cliente = $mysqli -> query($sql_cliente) or die($mysqli-> error);
$cliente = $query_cliente -> fetch_assoc(); 

?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar cliente</title>
    <link rel="stylesheet" href="css_projeto.css">
</head>
<body>
    <div>
    <a href="clientes.php" class = "linkdevolta">Volar para a lista</a>
    </div>
    <form method="POST" action="">
        <div>
        <label class="nome">Nome</label>
        <input value="<?php echo $cliente['nome']; ?>" name ="nome" type="text">
        </div>
        <div>
        <label for="">Email</label>
        <input value="<?php  echo  $cliente['email'];?>" type="email" name = "email"><br>
        </div>
        <div>
        <label for="">Telefone</label>
        <input  value="<?php if(!empty($cliente['telefone'])) echo formatar_telefone($cliente['telefone']);?>" type="text" name = "telefone"><br>
        </div>
        <div>
        <label for="">Data de Nascimento</label>
        <input value="<?php if(!empty($cliente['nascimento'])) echo formatar_data($cliente['nascimento']);?>" type ="text"  name = "nascimento"><br>
        </div>
        <button type = "submit" >Salvar cliente</button>




</form>    
</body>
</html>
