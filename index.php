<?php
session_start();
require 'db.php';

$mensagem = "";
$tipo_alerta = ""; // Para definir a cor do alerta (success ou danger)

// Lógica de Cadastro
if (isset($_POST['cadastrar'])) {
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    $senha_criptografada = password_hash($senha, PASSWORD_DEFAULT);

    // Verifica se e-mail já existe (simples)
    $check = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
    $check->execute([$email]);

    if($check->rowCount() > 0){
        $mensagem = "Este e-mail já está cadastrado.";
        $tipo_alerta = "danger";
    } else {
        $sql = "INSERT INTO usuarios (email, senha) VALUES (?, ?)";
        $stmt = $pdo->prepare($sql);
        if ($stmt->execute([$email, $senha_criptografada])) {
            $mensagem = "Usuário cadastrado! Faça login ao lado.";
            $tipo_alerta = "success";
        } else {
            $mensagem = "Erro ao cadastrar.";
            $tipo_alerta = "danger";
        }
    }
}

// Lógica de Login
if (isset($_POST['logar'])) {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $sql = "SELECT * FROM usuarios WHERE email = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email]);
    $usuario = $stmt->fetch();

    if ($usuario && password_verify($senha, $usuario['senha'])) {
        $_SESSION['usuario_id'] = $usuario['id'];
        header("Location: sistema.php");
        exit;
    } else {
        $mensagem = "Email ou senha incorretos.";
        $tipo_alerta = "danger";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acesso ao Sistema</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="text-center mb-4">
        <h1 class="display-5">Sistema de Análise de Notas</h1>
        <p class="text-muted">Exemplo utilizando PHP e Bootstrap</p>
    </div>

    <?php if ($mensagem): ?>
        <div class="alert alert-<?= $tipo_alerta ?> alert-dismissible fade show" role="alert">
            <?= $mensagem ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row justify-content-center g-4">
        
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Login</h4>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="seu@email.com" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Senha</label>
                            <input type="password" name="senha" class="form-control" placeholder="******" required>
                        </div>
                        <button type="submit" name="logar" class="btn btn-primary w-100">Entrar</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-secondary text-white">
                    <h4 class="mb-0">Criar Conta</h4>
                </div>
                <div class="card-body bg-white">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="seu@email.com" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Senha</label>
                            <input type="password" name="senha" class="form-control" placeholder="******" required>
                        </div>
                        <button type="submit" name="cadastrar" class="btn btn-outline-secondary w-100">Cadastrar</button>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>