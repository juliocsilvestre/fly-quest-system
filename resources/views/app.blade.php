<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#1e40af">
    <title>FlyQuest - Sistema de Gestão Aeronáutica</title>
    
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet-draw@1.0.4/dist/leaflet.draw.css" />
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #1e40af;
            --primary-dark: #1e3a8a;
            --secondary: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --info: #3b82f6;
            --dark: #1f2937;
            --light: #f9fafb;
            --border: #e5e7eb;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow: hidden;
            background: var(--light);
        }

        /* Layout Principal */
        #map-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100vh;
            z-index: 1;
        }

        #map {
            width: 100%;
            height: 100%;
        }

        /* Barra Superior */
        .top-bar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 60px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            z-index: 1000;
        }

        .logo {
            color: white;
            font-size: 1.5rem;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo i {
            font-size: 2rem;
        }

        .top-actions {
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.9rem;
            font-weight: 500;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-primary {
            background: var(--secondary);
            color: white;
        }

        .btn-primary:hover {
            background: #059669;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }

        .btn-secondary {
            background: white;
            color: var(--primary);
        }

        .btn-secondary:hover {
            background: #f3f4f6;
        }

        .btn-icon {
            background: rgba(255,255,255,0.2);
            color: white;
            padding: 10px;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            justify-content: center;
        }

        .btn-icon:hover {
            background: rgba(255,255,255,0.3);
        }

        /* Controles Flutuantes sobre o Mapa */
        .floating-controls {
            position: fixed;
            top: 80px;
            right: 20px;
            z-index: 900;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .control-card {
            background: white;
            border-radius: 12px;
            padding: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            max-width: 280px;
        }

        .control-title {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .layer-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px;
            border-radius: 6px;
            transition: background 0.2s;
            cursor: pointer;
        }

        .layer-item:hover {
            background: var(--light);
        }

        .layer-checkbox {
            width: 20px;
            height: 20px;
            cursor: pointer;
        }

        .layer-color {
            width: 20px;
            height: 20px;
            border-radius: 4px;
            border: 2px solid var(--border);
        }

        .layer-label {
            flex: 1;
            font-size: 0.85rem;
            color: var(--dark);
        }

        /* Modal */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.6);
            z-index: 2000;
            display: none;
            justify-content: center;
            align-items: center;
            backdrop-filter: blur(4px);
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal {
            background: white;
            border-radius: 16px;
            width: 90%;
            max-width: 600px;
            max-height: 90vh;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
            animation: modalSlideUp 0.3s ease;
        }

        @keyframes modalSlideUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-header {
            padding: 20px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-title {
            font-size: 1.3rem;
            font-weight: 600;
        }

        .modal-close {
            background: none;
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: background 0.2s;
        }

        .modal-close:hover {
            background: rgba(255,255,255,0.2);
        }

        .modal-body {
            padding: 20px;
            max-height: calc(90vh - 140px);
            overflow-y: auto;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--dark);
            margin-bottom: 8px;
        }

        .form-control {
            width: 100%;
            padding: 12px;
            border: 2px solid var(--border);
            border-radius: 8px;
            font-size: 0.95rem;
            transition: border-color 0.2s;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
        }

        textarea.form-control {
            min-height: 100px;
            resize: vertical;
        }

        .modal-footer {
            padding: 15px 20px;
            background: var(--light);
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        /* Status Badge */
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge-pendente { background: #fef3c7; color: #92400e; }
        .badge-em_analise { background: #dbeafe; color: #1e40af; }
        .badge-aprovado { background: #d1fae5; color: #065f46; }
        .badge-rejeitado { background: #fee2e2; color: #991b1b; }

        /* Menu Inferior Móvel */
        .bottom-menu {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 70px;
            background: white;
            box-shadow: 0 -4px 12px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-around;
            align-items: center;
            z-index: 1000;
        }

        .menu-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
            color: #6b7280;
            text-decoration: none;
            font-size: 0.75rem;
            padding: 10px;
            border-radius: 8px;
            transition: all 0.2s;
            cursor: pointer;
        }

        .menu-item i {
            font-size: 1.5rem;
        }

        .menu-item.active,
        .menu-item:hover {
            color: var(--primary);
            background: #eff6ff;
        }

        /* Stats Card */
        .stats-card {
            background: white;
            border-radius: 12px;
            padding: 15px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin-bottom: 15px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }

        .stat-item {
            text-align: center;
            padding: 10px;
            border-radius: 8px;
            background: var(--light);
        }

        .stat-value {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--primary);
        }

        .stat-label {
            font-size: 0.75rem;
            color: #6b7280;
            margin-top: 4px;
        }

        /* Responsivo */
        @media (max-width: 768px) {
            .top-bar {
                height: 50px;
                padding: 0 15px;
            }

            .logo {
                font-size: 1.2rem;
            }

            .floating-controls {
                top: 60px;
                right: 10px;
                left: 10px;
            }

            .control-card {
                max-width: 100%;
            }

            .btn {
                padding: 8px 16px;
                font-size: 0.85rem;
            }

            .hide-mobile {
                display: none;
            }
        }

        @media (min-width: 769px) {
            .bottom-menu {
                display: none;
            }
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: var(--light);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--border);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #9ca3af;
        }
    </style>
</head>
<body>
    <!-- Barra Superior -->
    <div class="top-bar">
        <div class="logo">
            <i class="fas fa-plane-departure"></i>
            <span class="hide-mobile">FlyQuest</span>
        </div>
        <div class="top-actions">
            <button class="btn btn-primary" onclick="openNewAreaModal()">
                <i class="fas fa-plus"></i>
                <span class="hide-mobile">Nova Área</span>
            </button>
            <button class="btn btn-secondary hide-mobile" onclick="openNewParecerModal()">
                <i class="fas fa-file-alt"></i>
                Novo Parecer
            </button>
            <button class="btn btn-icon" onclick="toggleProfile()">
                <i class="fas fa-user"></i>
            </button>
        </div>
    </div>

    <!-- Mapa -->
    <div id="map-container">
        <div id="map"></div>
    </div>

    <!-- Controles Flutuantes -->
    <div class="floating-controls">
        <!-- Camadas -->
        <div class="control-card" id="layers-control">
            <div class="control-title">
                <i class="fas fa-layer-group"></i>
                Camadas
            </div>
            <div id="layers-list"></div>
        </div>

        <!-- Estatísticas -->
        <div class="control-card">
            <div class="control-title">
                <i class="fas fa-chart-pie"></i>
                Estatísticas
            </div>
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-value" id="total-areas">0</div>
                    <div class="stat-label">Áreas</div>
                </div>
                <div class="stat-item">
                    <div class="stat-value" id="total-pareceres">0</div>
                    <div class="stat-label">Pareceres</div>
                </div>
                <div class="stat-item">
                    <div class="stat-value" id="pareceres-pendentes">0</div>
                    <div class="stat-label">Pendentes</div>
                </div>
                <div class="stat-item">
                    <div class="stat-value" id="pareceres-aprovados">0</div>
                    <div class="stat-label">Aprovados</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Menu Inferior (Mobile) -->
    <div class="bottom-menu">
        <a class="menu-item active">
            <i class="fas fa-map"></i>
            <span>Mapa</span>
        </a>
        <a class="menu-item" onclick="openNewAreaModal()">
            <i class="fas fa-layer-group"></i>
            <span>Áreas</span>
        </a>
        <a class="menu-item" onclick="openNewParecerModal()">
            <i class="fas fa-file-alt"></i>
            <span>Pareceres</span>
        </a>
        <a class="menu-item">
            <i class="fas fa-chart-bar"></i>
            <span>Análises</span>
        </a>
    </div>

    <!-- Modal Nova Área -->
    <div class="modal-overlay" id="area-modal">
        <div class="modal">
            <div class="modal-header">
                <h3 class="modal-title">Nova Área</h3>
                <button class="modal-close" onclick="closeModal('area-modal')">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <form id="area-form">
                    <div class="form-group">
                        <label class="form-label">Nome da Área</label>
                        <input type="text" class="form-control" name="nome" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tipo</label>
                        <select class="form-control" name="tipo" required>
                            <option value="restricao">Restrição</option>
                            <option value="seguranca">Segurança</option>
                            <option value="zona">Zona</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Cor de Exibição</label>
                        <input type="color" class="form-control" name="cor_exibicao" value="#FF0000">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Descrição</label>
                        <textarea class="form-control" name="descricao"></textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">GeoJSON (desenhe no mapa)</label>
                        <textarea class="form-control" name="geojson" readonly></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" onclick="closeModal('area-modal')">Cancelar</button>
                <button class="btn btn-primary" onclick="saveArea()">
                    <i class="fas fa-save"></i>
                    Salvar
                </button>
            </div>
        </div>
    </div>

    <!-- Modal Novo Parecer -->
    <div class="modal-overlay" id="parecer-modal">
        <div class="modal">
            <div class="modal-header">
                <h3 class="modal-title">Novo Parecer</h3>
                <button class="modal-close" onclick="closeModal('parecer-modal')">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <form id="parecer-form">
                    <div class="form-group">
                        <label class="form-label">Título</label>
                        <input type="text" class="form-control" name="titulo" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Área</label>
                        <select class="form-control" name="area_id" id="parecer-area-select">
                            <option value="">Selecione uma área</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <select class="form-control" name="status" required>
                            <option value="pendente">Pendente</option>
                            <option value="em_analise">Em Análise</option>
                            <option value="aprovado">Aprovado</option>
                            <option value="rejeitado">Rejeitado</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Descrição</label>
                        <textarea class="form-control" name="descricao"></textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Observações</label>
                        <textarea class="form-control" name="observacoes"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" onclick="closeModal('parecer-modal')">Cancelar</button>
                <button class="btn btn-primary" onclick="saveParecer()">
                    <i class="fas fa-save"></i>
                    Salvar
                </button>
            </div>
        </div>
    </div>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet-draw@1.0.4/dist/leaflet.draw.js"></script>

    <script>
        // Inicializar Mapa
        const map = L.map('map').setView([-3.7437, -38.4783], 12);

        // Base Layer - OpenStreetMap
        const osmLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        // Satellite Layer
        const satelliteLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            attribution: 'Tiles © Esri'
        });

        // Layer Groups
        const areasLayer = L.layerGroup().addTo(map);
        const pareceresLayer = L.layerGroup().addTo(map);
        const drawnItems = new L.FeatureGroup().addTo(map);

        // Draw Control
        const drawControl = new L.Control.Draw({
            edit: {
                featureGroup: drawnItems
            },
            draw: {
                polygon: true,
                rectangle: true,
                circle: true,
                marker: false,
                polyline: false,
                circlemarker: false
            }
        });
        map.addControl(drawControl);

        // Variáveis globais
        let areas = [];
        let pareceres = [];
        let currentDrawing = null;

        // Event listeners para desenho
        map.on('draw:created', function (e) {
            const layer = e.layer;
            drawnItems.addLayer(layer);
            currentDrawing = layer.toGeoJSON();
            document.querySelector('[name="geojson"]').value = JSON.stringify(currentDrawing.geometry);
        });

        // Funções de Modal
        function openNewAreaModal() {
            document.getElementById('area-modal').classList.add('active');
            document.getElementById('area-form').reset();
        }

        function openNewParecerModal() {
            loadAreasForSelect();
            document.getElementById('parecer-modal').classList.add('active');
            document.getElementById('parecer-form').reset();
        }

        function closeModal(modalId) {
            document.getElementById(modalId).classList.remove('active');
        }

        function toggleProfile() {
            alert('Perfil do usuário - Em desenvolvimento');
        }

        // Carregar Áreas
        async function loadAreas() {
            try {
                const response = await fetch('/api/areas');
                const data = await response.json();
                areas = data.data || data;
                
                areasLayer.clearLayers();
                const layersList = document.getElementById('layers-list');
                layersList.innerHTML = '';

                areas.forEach(area => {
                    const geojson = typeof area.geojson === 'string' ? JSON.parse(area.geojson) : area.geojson;
                    
                    const layer = L.geoJSON(geojson, {
                        style: {
                            color: area.cor_exibicao,
                            weight: 2,
                            fillOpacity: 0.3
                        }
                    }).bindPopup(`
                        <strong>${area.nome}</strong><br>
                        <em>${area.tipo}</em><br>
                        ${area.descricao || ''}
                    `);
                    
                    areasLayer.addLayer(layer);

                    // Adicionar controle de camada
                    const layerItem = document.createElement('div');
                    layerItem.className = 'layer-item';
                    layerItem.innerHTML = `
                        <input type="checkbox" class="layer-checkbox" checked onchange="toggleLayer('${area.id}', this.checked)">
                        <div class="layer-color" style="background: ${area.cor_exibicao}"></div>
                        <div class="layer-label">${area.nome}</div>
                    `;
                    layersList.appendChild(layerItem);
                });

                document.getElementById('total-areas').textContent = areas.length;
            } catch (error) {
                console.error('Erro ao carregar áreas:', error);
            }
        }

        // Carregar Pareceres
        async function loadPareceres() {
            try {
                const response = await fetch('/api/pareceres');
                const data = await response.json();
                pareceres = data.data || data;
                
                pareceresLayer.clearLayers();

                pareceres.forEach(parecer => {
                    if (parecer.latitude && parecer.longitude) {
                        const marker = L.marker([parecer.latitude, parecer.longitude])
                            .bindPopup(`
                                <strong>${parecer.titulo}</strong><br>
                                <span class="badge badge-${parecer.status}">${parecer.status.replace('_', ' ')}</span><br>
                                ${parecer.descricao || ''}
                            `);
                        pareceresLayer.addLayer(marker);
                    }
                });

                // Atualizar estatísticas
                document.getElementById('total-pareceres').textContent = pareceres.length;
                document.getElementById('pareceres-pendentes').textContent = 
                    pareceres.filter(p => p.status === 'pendente').length;
                document.getElementById('pareceres-aprovados').textContent = 
                    pareceres.filter(p => p.status === 'aprovado').length;
            } catch (error) {
                console.error('Erro ao carregar pareceres:', error);
            }
        }

        // Salvar Área
        async function saveArea() {
            const form = document.getElementById('area-form');
            const formData = new FormData(form);
            const data = Object.fromEntries(formData);

            try {
                const response = await fetch('/api/areas', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                });

                if (response.ok) {
                    closeModal('area-modal');
                    loadAreas();
                    drawnItems.clearLayers();
                    alert('Área criada com sucesso!');
                }
            } catch (error) {
                console.error('Erro ao salvar área:', error);
                alert('Erro ao salvar área');
            }
        }

        // Salvar Parecer
        async function saveParecer() {
            const form = document.getElementById('parecer-form');
            const formData = new FormData(form);
            const data = Object.fromEntries(formData);
            data.user_id = 1; // Temporário

            try {
                const response = await fetch('/api/pareceres', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                });

                if (response.ok) {
                    closeModal('parecer-modal');
                    loadPareceres();
                    alert('Parecer criado com sucesso!');
                }
            } catch (error) {
                console.error('Erro ao salvar parecer:', error);
                alert('Erro ao salvar parecer');
            }
        }

        // Carregar áreas no select do parecer
        async function loadAreasForSelect() {
            const select = document.getElementById('parecer-area-select');
            select.innerHTML = '<option value="">Selecione uma área</option>';
            
            areas.forEach(area => {
                const option = document.createElement('option');
                option.value = area.id;
                option.textContent = area.nome;
                select.appendChild(option);
            });
        }

        // Toggle Layer
        function toggleLayer(areaId, visible) {
            // Implementar lógica para mostrar/ocultar camada específica
            console.log(`Toggle layer ${areaId}: ${visible}`);
        }

        // Inicialização
        document.addEventListener('DOMContentLoaded', function() {
            loadAreas();
            loadPareceres();
        });

        // Fechar modais ao clicar fora
        document.querySelectorAll('.modal-overlay').forEach(overlay => {
            overlay.addEventListener('click', function(e) {
                if (e.target === this) {
                    this.classList.remove('active');
                }
            });
        });
    </script>
</body>
</html>
