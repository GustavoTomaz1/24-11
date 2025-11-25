<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit;
}

$total_aprovadas = 0;
$lista_html = "";

if (isset($_POST['analisar'])) {
    $texto_suap = $_POST['historico'];
    $linhas = explode("\n", $texto_suap);
    
    // Arrays para separar os grupos antes de exibir
    $itens_cursando = [];
    $itens_aprovados = [];
    $itens_reprovados = [];

    foreach ($linhas as $linha) {
        $linha = trim($linha);
        if (empty($linha)) continue;

        $linha_lower = mb_strtolower($linha, 'UTF-8');

        // 1. Verifica se é CURSANDO (Matriculado)
        if (strpos($linha_lower, 'cursando') !== false || strpos($linha_lower, 'matriculado') !== false) {
            $itens_cursando[] = "<li class='list-group-item d-flex justify-content-between align-items-center list-group-item-primary'>
                                    " . htmlspecialchars($linha) . "
                                    <span class='badge bg-primary rounded-pill'>Cursando</span>
                                 </li>";
        
        // 2. Verifica se é APROVADO
        } elseif (strpos($linha_lower, 'aprovado') !== false) {
            $total_aprovadas++;
            $itens_aprovados[] = "<li class='list-group-item d-flex justify-content-between align-items-center list-group-item-success'>
                                    " . htmlspecialchars($linha) . "
                                    <span class='badge bg-success rounded-pill'>Aprovado</span>
                                  </li>";

        // 3. Verifica se é REPROVADO
        } elseif (strpos($linha_lower, 'reprovado') !== false) {
            $itens_reprovados[] = "<li class='list-group-item d-flex justify-content-between align-items-center list-group-item-danger'>
                                    " . htmlspecialchars($linha) . "
                                    <span class='badge bg-danger rounded-pill'>Reprovado</span>
                                   </li>";
        }
        // Linhas que não são nada disso são ignoradas
    }

    // MONTAGEM FINAL DO HTML NA ORDEM PEDIDA:
    // 1º Cursando, 2º Aprovados, 3º Reprovados
    $lista_html = '<ul class="list-group shadow-sm">';
    
    if (empty($itens_cursando) && empty($itens_aprovados) && empty($itens_reprovados)) {
        $lista_html .= "<li class='list-group-item text-center text-muted'>Nenhuma disciplina identificada.</li>";
    } else {
        // Junta os arrays na ordem específica
        $lista_html .= implode("", $itens_cursando);
        $lista_html .= implode("", $itens_aprovados);
        $lista_html .= implode("", $itens_reprovados);
    }
    
    $lista_html .= '</ul>';
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Painel do Aluno</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4 shadow">
        <div class="container">
            <a class="navbar-brand" href="#">Sistema SUAP</a>
            <div class="d-flex">
                <a href="logout.php" class="btn btn-danger btn-sm">Sair</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="card shadow mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Importar Histórico</h5>
                    </div>
                    <div class="card-body">
                        <p class="card-text text-muted small">Copie todo o histórico e cole abaixo.</p>
                        <form method="POST">
                            <div class="mb-3">
                                <textarea name="historico" class="form-control" rows="15" placeholder="Cole aqui..." required></textarea>
                            </div>
                            <button type="submit" name="analisar" class="btn btn-success w-100">
                                Organizar e Filtrar
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <?php if ($lista_html): ?>
                    <div class="card shadow">
                        <div class="card-header bg-white d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Situação Acadêmica</h5>
                            <div>
                                <span class="badge bg-primary" title="Cursando"><?= count($itens_cursando ?? []) ?></span>
                                <span class="badge bg-success" title="Aprovadas"><?= $total_aprovadas ?></span>
                                <span class="badge bg-danger" title="Reprovadas"><?= count($itens_reprovados ?? []) ?></span>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <?= $lista_html ?>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info text-center">
                        Cole o texto ao lado para ver a lista organizada.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</body>
</html>