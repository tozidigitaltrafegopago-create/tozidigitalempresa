<?php
header("Content-Type: application/json; charset=UTF-8");

// Permite envio apenas via POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(["success" => false, "message" => "Método inválido."]);
    exit;
}

// Função para limpar entrada
function limpar($str) {
    return htmlspecialchars(trim($str), ENT_QUOTES, 'UTF-8');
}

// Captura e limpa dados
$nome     = limpar($_POST["nome"] ?? "");
$empresa  = limpar($_POST["empresa"] ?? "");
$email    = limpar($_POST["email"] ?? "");
$telefone = limpar($_POST["telefone"] ?? "");
$plano    = limpar($_POST["plano"] ?? "");

// Validação forte
if ($nome === "" || $empresa === "" || $email === "" || $telefone === "" || $plano === "") {
    echo json_encode(["success" => false, "message" => "Preencha todos os campos."]);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(["success" => false, "message" => "E-mail inválido."]);
    exit;
}

// Configuração de envio
$destino = "tozidigital.trafegopago@gmail.com";  // <-- seu e-mail
$assunto = "📩 Novo Lead do Site - $nome";

$mensagem = "
Novo lead recebido pelo site:

-----------------------------------
Nome: $nome
Empresa: $empresa
E-mail: $email
Telefone: $telefone
Plano de interesse: $plano
-----------------------------------

Recebido em: " . date("d/m/Y H:i") . "
";

// Headers
$headers  = "From: Site - Leads <no-reply@seudominio.com>\r\n";
$headers .= "Reply-To: $email\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

// Envio
$enviado = mail($destino, $assunto, $mensagem, $headers);

if ($enviado) {
    echo json_encode(["success" => true, "message" => "Lead enviado com sucesso!"]);
} else {
    echo json_encode(["success" => false, "message" => "Erro ao enviar e-mail."]);
}
?>
