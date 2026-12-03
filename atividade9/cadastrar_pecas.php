<?php

if (PHP_SAPI !== "cli") {
    http_response_code(404);
    exit;
}

$url = getenv("ALMOXARIFADO_API_URL") ?: "http://localhost:8000/pecas.php";
$pecas = [
    ["nome" => "Lâmpada LED industrial", "categoria" => "eletrica", "fornecedor" => "Eletro Peças", "quantidade" => 40, "preco_unitario" => 18.90],
    ["nome" => "Disjuntor tripolar 32A", "categoria" => "eletrica", "fornecedor" => "Eletro Peças", "quantidade" => 15, "preco_unitario" => 76.50],
    ["nome" => "Cabo flexível 2,5mm", "categoria" => "eletrica", "fornecedor" => "Fios & Cia", "quantidade" => 120, "preco_unitario" => 2.35],
    ["nome" => "Contator 220V", "categoria" => "eletrica", "fornecedor" => "Eletro Peças", "quantidade" => 8, "preco_unitario" => 145.00],
    ["nome" => "Rolamento 6204", "categoria" => "mecanica", "fornecedor" => "Mecânica Central", "quantidade" => 24, "preco_unitario" => 32.75],
    ["nome" => "Correia industrial A-42", "categoria" => "mecanica", "fornecedor" => "Mecânica Central", "quantidade" => 10, "preco_unitario" => 58.20],
    ["nome" => "Parafuso sextavado M10", "categoria" => "mecanica", "fornecedor" => "Fixadores Brasil", "quantidade" => 300, "preco_unitario" => 0.85],
    ["nome" => "Engrenagem de aço", "categoria" => "mecanica", "fornecedor" => "Usinagem Alfa", "quantidade" => 5, "preco_unitario" => 420.00],
    ["nome" => "Válvula hidráulica 1/2", "categoria" => "hidraulica", "fornecedor" => "Hidro Componentes", "quantidade" => 12, "preco_unitario" => 189.90],
    ["nome" => "Mangueira hidráulica", "categoria" => "hidraulica", "fornecedor" => "Hidro Componentes", "quantidade" => 18, "preco_unitario" => 74.30],
    ["nome" => "Retentor 35mm", "categoria" => "hidraulica", "fornecedor" => "Vedação Técnica", "quantidade" => 35, "preco_unitario" => 12.60],
    ["nome" => "Bomba hidráulica compacta", "categoria" => "hidraulica", "fornecedor" => "Hidro Componentes", "quantidade" => 3, "preco_unitario" => 850.00],
];

foreach ($pecas as $indice => $peca) {
    $curl = curl_init($url);
    if ($curl === false) {
        fwrite(STDERR, "Não foi possível iniciar a requisição HTTP.\n");
        exit(1);
    }

    curl_setopt_array($curl, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($peca, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        CURLOPT_HTTPHEADER => ["Content-Type: application/json"],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 15,
    ]);

    $resposta = curl_exec($curl);
    $status = curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
    $erro = curl_error($curl);
    curl_close($curl);

    if ($resposta === false) {
        fwrite(STDERR, "Falha ao cadastrar a peça " . ($indice + 1) . ": $erro\n");
        exit(1);
    }

    if ($status < 200 || $status >= 300) {
        fwrite(STDERR, "A API recusou a peça " . ($indice + 1) . " (HTTP $status): $resposta\n");
        exit(1);
    }

    echo $resposta . PHP_EOL;
}
