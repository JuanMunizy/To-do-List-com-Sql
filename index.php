<?php
require_once 'db.connect.php';
$erro = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nova_tarefa'])) {
    $descricao = trim($_POST['nova_tarefa']);

    if (!empty($descricao)) {
        $stmt = $mysqli->prepare("INSERT INTO tarefas (descricao) VALUES (?)");
        $stmt->bind_param("s", $descricao);

        if ($stmt->execute()) {
            header("Location: index.php");
            exit();
        } else {
            $erro = "Erro ao adicionar tarefa: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $erro = "A descrição da tarefa não pode estar vazia.";
    }
}

if (isset($_GET["delete_id"])) {
    $id = (int) $_GET["delete_id"];

    $stmt = $mysqli->prepare("DELETE FROM tarefas WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit();
    } else {
        $erro = "Erro ao excluir tarefa: " . $stmt->error;
    }
    $stmt->close();
}

if (isset($_GET["toggle_id"])) {
    $id = (int) $_GET["toggle_id"];

    $stmt_select = $mysqli->prepare("SELECT concluido FROM tarefas WHERE id = ?");
    $stmt_select->bind_param("i", $id);
    $stmt_select->execute();
    $result = $stmt_select->get_result();
    $status_atual = $result->fetch_assoc()['concluido'] ?? 0;
    $stmt_select->close();

    $novo_status = $status_atual ? 0 : 1;

    $stmt_update = $mysqli->prepare('UPDATE tarefas SET concluido = ? WHERE id = ?');
    $stmt_update->bind_param('ii', $novo_status, $id);

    if ($stmt_update->execute()) {
        header('Location: index.php');
        exit();
    } else {
        $erro = 'Erro ao atualizar tarefa: ' . $stmt_update->error;
    }
    $stmt_update->close();
}

$query = "SELECT id, descricao, concluido FROM tarefas ORDER BY concluido ASC, criado_em DESC";
$result = $mysqli->query($query);
$tarefas = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $tarefas[] = $row;
    }
    $result->free();
} else {
    $erro = "Erro ao carregar tarefas: " . $mysqli->error;
}

$mysqli->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Tarefas</title>

    <style>
        body {
            font-family: sans-serif;
            background-color: #000000ff;
            display: flex;
            justify-content: center;
            padding-top: 50px;
            background-image: url(lista.png)
        }

        .container {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
        }

        h1 {
            text-align: center;
            color: #000000ff;
        }

        form {
            display: flex;
            margin-bottom: 20px;
        }

        form input[type="text"] {
            flex-grow: 1;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px 0 0 4px;
        }

        form button {
            padding: 10px 15px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 0 4px 4px 0;
            cursor: pointer;
        }

        ul {
            list-style: none;
            padding: 0;
        }

        li {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px;
            border-bottom: 1px solid #eee;
        }

        li:last-child {
            border-bottom: none;
        }

        .concluida {
            text-decoration: line-through;
            color: #888;
        }

        .actions a {
            margin-left: 10px;
            text-decoration: none;
            padding: 5px 8px;
            border-radius: 3px;
            font-size: 0.9em;
        }

        .delete-btn {
            background-color: #dc3545;
            color: white;
        }

        .toggle-btn {
            background-color: #ffc107;
            color: #333;
        }

        .toggle-done {
            background-color: #28a745;
            color: white;
        }

        .error {
            color: #dc3545;
            text-align: center;
            margin-bottom: 15px;
        }
    </style>
    <a href="https://media.istockphoto.com/id/1168750663/pt/foto/checklist.jpg?s=2048x2048&w=is&k=20&c=GESIMVwXDo8UtAxqf25e-I1p8uzXe-R7lPbVawWBrFw="></a>
</head>

<body>
    <div class="container">
        <h1>Minhas Tarefas</h1>

        <?php if ($erro): ?>
            <p class="error">Erro: <?php echo htmlspecialchars($erro); ?></p>
        <?php endif; ?>

        <form method="POST" action="index.php">
            <input type="text" name="nova_tarefa" placeholder="O que você precisa fazer?" required>
            <button type="submit">Adicionar</button>
        </form>

        <ul>
            <?php if (empty($tarefas)): ?>
                <li>Nenhuma tarefa adicionada ainda!</li>
            <?php else: ?>
                <?php foreach ($tarefas as $tarefa): ?>
                    <li class="<?php echo $tarefa['concluido'] ? 'concluida' : ''; ?>">
                        <span><?php echo htmlspecialchars($tarefa['descricao']); ?></span>

                        <div class="actions">
                            <?php $btn_class = $tarefa['concluido'] ? 'toggle-done' : 'toggle-btn'; ?>
                            <?php $btn_text = $tarefa['concluido'] ? 'Desfazer' : 'Concluir'; ?>
                            <a href="?toggle_id=<?php echo $tarefa['id']; ?>" class="<?php echo $btn_class; ?>">
                                <?php echo $btn_text; ?>
                            </a>

                            <a href="?delete_id=<?php echo $tarefa['id']; ?>" class="delete-btn"
                                onclick="return confirm('Tem certeza que deseja excluir esta tarefa?');">
                                Excluir
                            </a>
                        </div>
                    </li>
                <?php endforeach; ?>
            <?php endif; ?>
        </ul>
    </div>
</body>

</html>