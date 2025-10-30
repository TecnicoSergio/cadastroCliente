<?php
// Inclui a conexão com o banco
include 'conexao.php';

// Captura os dados enviados pelo formulário
$nome = $_POST['nome'] ?? '';
$empresa = $_POST['empresa'] ?? '';
$email = $_POST['email'] ?? '';
$telefone = $_POST['telefone'] ?? '';
$servico = $_POST['servico'] ?? '';
$mensagem = $_POST['mensagem'] ?? '';

// Verifica se os campos obrigatórios foram preenchidos
if ($nome && $email && $telefone && $mensagem) {
    // Prepara a query para evitar SQL Injection
    $stmt = $conn->prepare("INSERT INTO orcamentos (nome, empresa, email, telefone, servico, mensagem) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $nome, $empresa, $email, $telefone, $servico, $mensagem);

    // Executa e verifica se deu certo
    if ($stmt->execute()) {
        echo "Solicitação enviada com sucesso!";
    } else {
        echo "Erro ao enviar: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "Preencha os campos obrigatórios.";
}

// Fecha a conexão
$conn->close();
?>