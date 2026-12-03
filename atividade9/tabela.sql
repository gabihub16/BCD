CREATE TABLE pecas (
    id SERIAL PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    categoria VARCHAR(20) NOT NULL
        CHECK (categoria IN ('eletrica', 'mecanica', 'hidraulica')),
    fornecedor VARCHAR(150) NOT NULL,
    quantidade INTEGER NOT NULL CHECK (quantidade >= 0),
    preco_unitario NUMERIC(12, 2) NOT NULL CHECK (preco_unitario > 0)
);
