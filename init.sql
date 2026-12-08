CREATE DATABASE IF NOT EXISTS nana_helpdesk CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE nana_helpdesk;

CREATE TABLE IF NOT EXISTS chamados (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(150) NOT NULL,
    setor_ou_personagem VARCHAR(100) NOT NULL,
    equipamento VARCHAR(120) NOT NULL,
    descricao TEXT NOT NULL,
    status ENUM('Aberto', 'Em andamento', 'Resolvido') DEFAULT 'Aberto',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO chamados (titulo, setor_ou_personagem, equipamento, descricao, status) VALUES
('Microfone sem sinal no ensaio', 'Nana Osaki — Blast', 'Mesa de Som & Microfone Shure', 'Canal 2 do estúdio está sem áudio durante o ensaio.', 'Aberto'),
('Notebook travando ao abrir planilhas', 'Nana Komatsu — Apto 707', 'Notebook Dell Latitude', 'Sistema fica lento quando abro várias abas e planilhas.', 'Em andamento'),
('Monitor secundário piscando', 'Ren Honjo — Trap', 'Monitor LG 24"', 'Tela pisca ao alternar cabos HDMI no backstage.', 'Resolvido');