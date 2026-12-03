<?php

header("Content-Type: application/json; charset=utf-8");

function responder(int $status, array $dados): void
{
    http_response_code($status);
    echo json_encode($dados, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function lerDados(): object
{
    try {
        $dados = json_decode(file_get_contents("php://input"), false, 512, JSON_THROW_ON_ERROR);
    } catch (JsonException $erro) {
        responder(400, ["mensagem" => "O corpo da requisição deve conter um JSON válido."]);
    }

    if (!is_object($dados)) {
        responder(400, ["mensagem" => "O corpo da requisição deve ser um objeto JSON."]);
    }

    return $dados;
}

function validarPeca(object $dados): array
{
    $campos = ["nome", "categoria", "fornecedor", "quantidade", "preco_unitario"];

    foreach ($campos as $campo) {
        if (!property_exists($dados, $campo) || $dados->$campo === null || $dados->$campo === "") {
            responder(422, ["mensagem" => "O campo obrigatório '$campo' não foi informado."]);
        }
    }

    foreach (["nome", "fornecedor"] as $campo) {
        if (!is_string($dados->$campo) || trim($dados->$campo) === "") {
            responder(422, ["mensagem" => "O campo '$campo' deve ser um texto não vazio."]);
        }
    }

    $categorias = ["eletrica", "mecanica", "hidraulica"];
    if (!is_string($dados->categoria) || !in_array($dados->categoria, $categorias, true)) {
        responder(422, ["mensagem" => "A categoria deve ser eletrica, mecanica ou hidraulica."]);
    }

    if (!is_int($dados->quantidade) || $dados->quantidade < 0) {
        responder(422, ["mensagem" => "A quantidade deve ser um número inteiro igual ou maior que zero."]);
    }

    if (
        (!is_int($dados->preco_unitario) && !is_float($dados->preco_unitario))
        || !is_finite((float) $dados->preco_unitario)
        || $dados->preco_unitario <= 0
    ) {
        responder(422, ["mensagem" => "O preço unitário deve ser um número maior que zero."]);
    }

    return [
        "nome" => trim($dados->nome),
        "categoria" => $dados->categoria,
        "fornecedor" => trim($dados->fornecedor),
        "quantidade" => $dados->quantidade,
        "preco_unitario" => $dados->preco_unitario,
    ];
}

function lerId(): int
{
    if (!isset($_GET["id"]) || $_GET["id"] === "") {
        responder(400, ["mensagem" => "O parâmetro obrigatório 'id' não foi informado."]);
    }

    $id = filter_var($_GET["id"], FILTER_VALIDATE_INT);
    if ($id === false || $id < 1) {
        responder(422, ["mensagem" => "O id deve ser um número inteiro positivo."]);
    }

    return $id;
}

try {
    require __DIR__ . "/conexao.php";

    switch ($_SERVER["REQUEST_METHOD"]) {
        case "POST":
            $peca = validarPeca(lerDados());
            $comando = $pdo->prepare(
                "INSERT INTO pecas (nome, categoria, fornecedor, quantidade, preco_unitario)
                 VALUES (:nome, :categoria, :fornecedor, :quantidade, :preco_unitario)
                 RETURNING id"
            );
            $comando->execute($peca);
            $id = $comando->fetchColumn();

            responder(201, ["mensagem" => "Peça cadastrada com sucesso.", "id" => (int) $id]);

        case "GET":
            $comando = $pdo->query("SELECT * FROM pecas ORDER BY id");
            responder(200, [
                "mensagem" => "Peças listadas com sucesso.",
                "pecas" => $comando->fetchAll(),
            ]);

        case "PUT":
            $id = lerId();
            $peca = validarPeca(lerDados());
            $peca["id"] = $id;
            $comando = $pdo->prepare(
                "UPDATE pecas
                 SET nome = :nome, categoria = :categoria, fornecedor = :fornecedor,
                     quantidade = :quantidade, preco_unitario = :preco_unitario
                 WHERE id = :id"
            );
            $comando->execute($peca);

            if ($comando->rowCount() === 0) {
                $verificar = $pdo->prepare("SELECT 1 FROM pecas WHERE id = :id");
                $verificar->execute(["id" => $id]);
                if (!$verificar->fetchColumn()) {
                    responder(404, ["mensagem" => "Peça não encontrada."]);
                }
            }

            responder(200, ["mensagem" => "Peça atualizada com sucesso.", "id" => $id]);

        case "DELETE":
            $id = lerId();
            $comando = $pdo->prepare("DELETE FROM pecas WHERE id = :id");
            $comando->execute(["id" => $id]);

            if ($comando->rowCount() === 0) {
                responder(404, ["mensagem" => "Peça não encontrada."]);
            }

            responder(200, ["mensagem" => "Peça excluída com sucesso.", "id" => $id]);

        default:
            header("Allow: GET, POST, PUT, DELETE");
            responder(405, ["mensagem" => "Método não permitido."]);
    }
} catch (PDOException $erro) {
    error_log($erro->getMessage());
    responder(500, ["mensagem" => "Erro ao acessar o banco de dados."]);
}
