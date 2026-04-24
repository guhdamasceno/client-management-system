<?php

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
    include('lib/conexao.php');
    include('lib/mail.php');
    include("lib/upload.php");
    
    $erro = false;
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $telefone = $_POST['telefone'];
    $nascimento = $_POST['nascimento'];
    $senha_descriptografada = $_POST['senha'];
    if(strlen($senha_descriptografada) <6 && strlen($senha_descriptografada) >16){
        $erro = "A senha deve ter entre 6 e 16 caracteres";
    }

    
    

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

    $path = "";
    if(isset($_FILES['foto'])){
        $arq =$_FILES['foto'];
        $path = enviarArquivo($arq['error'], $arq['size'], $arq['name'], $arq['tmp_name']);
        if($path == false){
            $erro = "Arquivo não enviado. Tente novamente";
        }
    }

    if($erro){
        echo "<p><b>$erro</b></p>";
    }   
    else {
        $senha = password_hash($senha_descriptografada, PASSWORD_DEFAULT); 
        $sql_code = "INSERT INTO clientes(nome, email,senha, telefone, nascimento, data, foto)
        VALUES ('$nome', '$email','$senha', '$telefone', '$nascimento', NOW(), '$path')";
        $deu_certo = $mysqli -> query($sql_code) or die($mysqli->error);
        if($deu_certo){
             enviar_email($email, "Conta cadastrada com sucesso","
             <h1>PARABÉNS</h1>
             <p>Sua conta no site foi criada com sucesso!</p>
              <p>
                    <b>Login</b> $email <br>
                    <b>Senha</b> $senha_descriptografada
              </p>
              <p>Para fazer login acesse <a href=\"https://www.siteimaginario.com/login.php\"> este link.</a> </p>
             ");
             echo "<p><b>Cliente cadastrado com sucesso</b></p>";
             unset($_POST);
            }    }
    
}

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
    <form  enctype= "multipart/form-data" method="POST" action="">
        <div>
        <label class="nome">Nome</label>
        <input value="<?php if(isset($_POST['nome'])) echo $_POST['nome']; ?>" name ="nome" type="text">
        </div>
        <div>
        <label for="">Email</label>
        <input value="<?php if(isset($_POST['email'])) echo  $_POST['email'];?>" type="email" name = "email"><br>
        </div>
        <div>
        <label for="">Telefone</label>
        <input placeholder = "(12) 34567-8910" value="<?php if(isset($_POST['telefone'])) echo  $_POST['telefone'];?>" type="text" name = "telefone"><br>
        </div>
        <div>
        <label for="">Data de Nascimento</label>
        <input value="<?php if(isset($_POST['nasciento'])) echo  $_POST['nascimento'];?>" type ="text"  name = "nascimento"><br>
        </div>
        <div>
        <label for="">Senha</label>
        <input value="<?php if(isset($_POST['senha'])) echo  $_POST['senha'];?>" type ="text"  name = "senha"><br>
        </div>
        <div>
             <label>foto do usuario</label>
            <input name="foto" type="file"></p>
        </div>

        <button type = "submit" >Salvar cliente</button>




</form>    
</body>
</html>
