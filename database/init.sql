-- Tabela de usuários
CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nome TEXT NOT NULL,
    email TEXT UNIQUE NOT NULL,
    password TEXT NOT NULL,
    perfil TEXT DEFAULT 'operador',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Tabela de áreas
CREATE TABLE IF NOT EXISTS areas (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nome TEXT NOT NULL,
    tipo TEXT DEFAULT 'restricao',
    geojson TEXT NOT NULL,
    cor_exibicao TEXT DEFAULT '#FF0000',
    descricao TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Tabela de pareceres
CREATE TABLE IF NOT EXISTS pareceres (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    area_id INTEGER,
    titulo TEXT NOT NULL,
    descricao TEXT,
    status TEXT DEFAULT 'pendente',
    latitude REAL,
    longitude REAL,
    observacoes TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (area_id) REFERENCES areas(id)
);

-- Dados de teste
INSERT INTO users (nome, email, password, perfil) VALUES 
('Admin', 'admin@flyquest.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Operador', 'operador@flyquest.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'operador'),
('Analista Técnico', 'analista@flyquest.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'analista'),
('João Silva', 'joao.silva@flyquest.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'operador'),
('Maria Santos', 'maria.santos@flyquest.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'analista');

INSERT INTO areas (nome, tipo, geojson, cor_exibicao, descricao) VALUES 
('Zona Restrita A1', 'restricao', '{"type":"Polygon","coordinates":[[[-38.5,-3.75],[-38.45,-3.75],[-38.45,-3.7],[-38.5,-3.7],[-38.5,-3.75]]]}', '#FF0000', 'Área de restrição permanente - Aeroporto Internacional'),
('Zona de Segurança B2', 'seguranca', '{"type":"Polygon","coordinates":[[[-38.52,-3.73],[-38.48,-3.73],[-38.48,-3.70],[-38.52,-3.70],[-38.52,-3.73]]]}', '#FFA500', 'Zona de segurança aeroportuária - Raio 5km'),
('TMA Fortaleza', 'zona', '{"type":"Polygon","coordinates":[[[-38.6,-3.8],[-38.3,-3.8],[-38.3,-3.6],[-38.6,-3.6],[-38.6,-3.8]]]}', '#0000FF', 'Terminal de Controle de Área - SBFZ'),
('CTR Pinto Martins', 'zona', '{"type":"Polygon","coordinates":[[[-38.55,-3.78],[-38.40,-3.78],[-38.40,-3.70],[-38.55,-3.70],[-38.55,-3.78]]]}', '#00FF00', 'Zona de Controle - Torre do Aeroporto'),
('Zona Proibida P1', 'restricao', '{"type":"Polygon","coordinates":[[[-38.51,-3.72],[-38.49,-3.72],[-38.49,-3.71],[-38.51,-3.71],[-38.51,-3.72]]]}', '#8B0000', 'Área Militar - Acesso Restrito'),
('Zona Restrita R2', 'restricao', '{"type":"Polygon","coordinates":[[[-38.47,-3.76],[-38.44,-3.76],[-38.44,-3.74],[-38.47,-3.74],[-38.47,-3.76]]]}', '#FF4500', 'Zona de Operação Aérea Especial'),
('TMA Recife', 'zona', '{"type":"Polygon","coordinates":[[[-35.1,-8.2],[-34.8,-8.2],[-34.8,-7.9],[-35.1,-7.9],[-35.1,-8.2]]]}', '#1E90FF', 'Terminal de Controle - SBRF');

INSERT INTO pareceres (user_id, area_id, titulo, descricao, status, latitude, longitude, observacoes) VALUES 
(1, 1, 'Torre de Telecomunicações - Análise Técnica', 'Verificação de torre de 120m próxima à zona restrita. Empresa: TeleCom Brasil. Altura solicitada: 120m.', 'aprovado', -3.7437, -38.4783, 'Altura aprovada. Marcação conforme RBAC 154. Iluminação noturna obrigatória.'),
(2, 2, 'Shopping Center Grande Fortaleza', 'Análise de novo empreendimento comercial com heliponto. Área construída: 85.000m². Altura máxima: 45m.', 'em_analise', -3.7320, -38.5000, 'Aguardando: 1) Planta atualizada com cotas 2) Memorial descritivo do heliponto 3) ART do responsável técnico'),
(1, 1, 'Edificação Residencial Meireles', 'Análise de prédio residencial de luxo com 15 andares. Altura total: 52m. Localização: Bairro Meireles.', 'pendente', -3.7500, -38.4500, 'Em análise inicial. Documentação completa recebida em 15/01/2026.'),
(3, 3, 'Estação de Rádio FM 104.5', 'Nova torre para estação de rádio comercial. Altura solicitada: 180m. Potência: 50kW.', 'rejeitado', -3.7100, -38.4900, 'REJEITADO: Altura excede limite de 120m para a região. Solicitante deve reduzir para 120m e reenviar.'),
(4, 4, 'Edifício Corporativo Centro', 'Torre comercial com 25 andares no centro de Fortaleza. Altura: 85m. Área: 12.000m².', 'aprovado', -3.7280, -38.5270, 'Aprovado com ressalvas: Instalar sinalização diurna (pintura) e noturna (LED vermelho). Prazo: 180 dias.'),
(2, 2, 'Antena de Telefonia Celular', 'Instalação de ERB para operadora de telefonia móvel. Torre autoportante 42m.', 'aprovado', -3.7380, -38.4950, 'Aprovado. Coordenadas homologadas. Validade do parecer: 24 meses.'),
(5, 5, 'Parque Eólico Litoral CE', 'Análise de 15 aerogeradores próximos à costa. Altura total: 150m (torre + pás).', 'em_analise', -3.7150, -38.4600, 'Em análise técnica conjunta com CINDACTA III. Aguardando estudo aeronáutico detalhado.'),
(1, 3, 'Condomínio Vertical Aldeota', 'Complexo residencial com 3 torres de 20 andares cada. Altura: 68m.', 'pendente', -3.7380, -38.4850, 'Documentação incompleta. Falta: Planta de situação e locação georreferenciada.'),
(3, 6, 'Prédio Institucional Governo', 'Sede administrativa estadual. 18 andares, 62m de altura.', 'em_analise', -3.7450, -38.4750, 'Análise em andamento. Reunião técnica agendada para 25/01/2026.'),
(4, 1, 'Hotel Resort Praia do Futuro', 'Empreendimento turístico com torre principal de 80m. Inclui heliponto.', 'aprovado', -3.7520, -38.4420, 'Aprovado condicionado: Heliponto deve seguir RBHA 92. Sinalização completa obrigatória.'),
(5, 2, 'Indústria Metalúrgica - Chaminé', 'Análise de chaminé industrial de 95m. Emissão de gases controlada.', 'aprovado', -3.7210, -38.5100, 'Aprovado. Pintura em faixas vermelha/branca. Luz de obstáculo tipo A (alta intensidade).'),
(1, 4, 'Expansão Shopping Iguatemi', 'Ampliação com nova torre de 55m. Estacionamento com heliporto.', 'pendente', -3.7290, -38.4980, 'Aguardando vistoria in loco. Agendado para 22/01/2026.'),
(2, 3, 'Conjunto Comercial Via Sul', '4 torres comerciais de 12 andares. Altura uniforme: 42m.', 'em_analise', -3.7580, -38.4670, 'Análise em fase final. Pequenas correções solicitadas na planta.'),
(3, 5, 'Base de Observação Meteorológica', 'Torre meteorológica com instrumentos. Altura: 35m. Uso científico.', 'aprovado', -3.7330, -38.4820, 'Aprovado por interesse científico. Coordenação com INMET realizada.'),
(4, 1, 'Guindaste de Construção Temporário', 'Equipamento móvel para obra - 90 dias. Altura: 75m.', 'aprovado', -3.7410, -38.4710, 'TEMPORÁRIO: Validade 90 dias. Renovação mediante nova solicitação. Iluminação obrigatória.'),
(5, 6, 'Edifício Residencial Beira-Mar', '28 andares frente ao mar. Altura: 96m. Vista privilegiada.', 'rejeitado', -3.7260, -38.4890, 'REJEITADO: Conflita com cone de aproximação do aeroporto. Reduzir para 18 andares (max 62m).'),
(1, 2, 'Hospital Regional Sul', 'Complexo hospitalar com 10 pavimentos + heliponto. Altura: 38m.', 'aprovado', -3.7590, -38.5050, 'Aprovado. Heliponto homologado. Deve seguir sinalização RBAC 154 e circulares DECEA.'),
(2, 7, 'Observatório Astronômico', 'Instalação científica com cúpula a 28m. Universidade Federal.', 'aprovado', -3.7480, -38.4580, 'Aprovado. Uso científico. Coordenação com tráfego aéreo não necessária devido baixa altura.');

-- Senha padrão para todos os usuários: password
