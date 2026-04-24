<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function enviar_email($email, $assunto,$mensagemHTML)
{

    require __DIR__ . '/../vendor/autoload.php';
    global $mysqli;
    //require_once __DIR__ . '/conexaoemail.php';


    $nome  = trim($_POST['nome'] ?? '');
    $emailPost = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);

    if ($nome === '' || !$email) {
        die("Nome ou e-mail inválido.");
    }

    // 1) Gerar token (uma única vez)
    $token = bin2hex(random_bytes(32));

    // 2) Montar link de confirmação
    $link = "http://localhost/email/confirmar.php?token=$token";

    // 3) Enviar e-mail primeiro
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        // Debug (use só pra testar):
        // $mail->SMTPDebug = 2;

        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'gustavodamasceno1701@gmail.com';
        $mail->Password   = 'rmcusqmkereuatsz'; // senha de app
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->setFrom('gustavodamasceno1701@gmail.com', 'Gustavo');
        $mail->addAddress($emailPost, $nome);

        $mail->isHTML(true);
        $mail->Subject = $assunto;
        $mail->Body = $mensagemHTML;
        $mail->AltBody = "Confirme seu cadastro: $link";

        $mail->send();

    } catch (Exception $e) {
        // Não salva no banco se falhar o envio
        die("❌ Falhou ao enviar e-mail: {$mail->ErrorInfo}");
    }

    /*// 4) Só se enviou com sucesso, salvar no banco
    $stmt = $mysqli->prepare("INSERT INTO crud_clientes (nome, email, senha, telefone,nascimento) VALUES (?, ?, ?, 0)");
    $stmt->bind_param("sss", $nome, $email, $token);*/

    /*if (!$stmt->execute()) {
        // Aqui o e-mail já foi enviado, mas falhou salvar (ex: email duplicado)
        die("⚠️ E-mail enviado, mas erro ao salvar no banco: " . $stmt->error);
    }

    echo "✅ E-mail enviado e cadastro salvo com sucesso!";*/
}