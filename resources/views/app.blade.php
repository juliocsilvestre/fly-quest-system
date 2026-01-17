<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FlyQuest - Sistema de Gestão Aeronáutica</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
    <script src="https://unpkg.com/axios/dist/axios.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
            <div class="container-fluid">
                <a class="navbar-brand" href="/dashboard">
                    <i class="bi bi-airplane"></i> FlyQuest
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="/dashboard" @click.prevent="currentView='dashboard'">
                                <i class="bi bi-speedometer2"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/pareceres" @click.prevent="currentView='pareceres'">
                                <i class="bi bi-file-text"></i> Pareceres
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/areas" @click.prevent="currentView='areas'">
                                <i class="bi bi-map-fill"></i> Áreas
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/map" @click.prevent="currentView='map'">
                                <i class="bi bi-map"></i> Mapa
                            </a>
                        </li>
                    </ul>
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link" href="/" @click.prevent="logout">
                                <i class="bi bi-box-arrow-right"></i> Sair
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4">
            <!-- Dashboard -->
            <div v-if="currentView === 'dashboard'" class="container-fluid">
                <h2><i class="bi bi-speedometer2"></i> Dashboard</h2>
                <div class="row g-3 mt-3">
                    <div class="col-md-3">
                        <div class="card border-primary">
                            <div class="card-body">
                                <h6 class="text-muted">Total Pareceres</h6>
                                <h3>{{ pareceres.length }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-warning">
                            <div class="card-body">
                                <h6 class="text-muted">Pendentes</h6>
                                <h3 class="text-warning">{{ pareceres.filter(p => p.status === 'pendente').length }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-success">
                            <div class="card-body">
                                <h6 class="text-muted">Aprovados</h6>
                                <h3 class="text-success">{{ pareceres.filter(p => p.status === 'aprovado').length }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-danger">
                            <div class="card-body">
                                <h6 class="text-muted">Rejeitados</h6>
                                <h3 class="text-danger">{{ pareceres.filter(p => p.status === 'rejeitado').length }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pareceres -->
            <div v-if="currentView === 'pareceres'" class="container-fluid">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2><i class="bi bi-file-text"></i> Pareceres</h2>
                    <button class="btn btn-primary" @click="showCreateParecer = true">
                        <i class="bi bi-plus-circle"></i> Novo Parecer
                    </button>
                </div>

                <!-- Form Criar/Editar -->
                <div v-if="showCreateParecer || editingParecer" class="card mb-3">
                    <div class="card-body">
                        <h5>{{ editingParecer ? 'Editar' : 'Novo' }} Parecer</h5>
                        <form @submit.prevent="saveParecer">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Título *</label>
                                    <input v-model="parecerForm.titulo" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Status</label>
                                    <select v-model="parecerForm.status" class="form-select">
                                        <option value="pendente">Pendente</option>
                                        <option value="em_analise">Em Análise</option>
                                        <option value="aprovado">Aprovado</option>
                                        <option value="rejeitado">Rejeitado</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Descrição</label>
                                <textarea v-model="parecerForm.descricao" class="form-control" rows="3"></textarea>
                            </div>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Área</label>
                                    <select v-model="parecerForm.area_id" class="form-select">
                                        <option :value="null">Selecione</option>
                                        <option v-for="area in areas" :key="area.id" :value="area.id">
                                            {{ area.nome }}
                                        </option>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Latitude</label>
                                    <input v-model="parecerForm.latitude" type="number" step="0.00000001" class="form-control">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Longitude</label>
                                    <input v-model="parecerForm.longitude" type="number" step="0.00000001" class="form-control">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Observações</label>
                                <textarea v-model="parecerForm.observacoes" class="form-control" rows="2"></textarea>
                            </div>
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-save"></i> Salvar
                            </button>
                            <button type="button" class="btn btn-secondary" @click="cancelParecer">
                                Cancelar
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Lista -->
                <div class="card">
                    <div class="card-body">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Título</th>
                                    <th>Status</th>
                                    <th>Área</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="parecer in pareceres" :key="parecer.id">
                                    <td>#{{ parecer.id }}</td>
                                    <td>{{ parecer.titulo }}</td>
                                    <td><span :class="getBadgeClass(parecer.status)">{{ parecer.status }}</span></td>
                                    <td>{{ parecer.area_nome || 'N/A' }}</td>
                                    <td>
                                        <button class="btn btn-sm btn-primary" @click="editParecer(parecer)">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger" @click="deleteParecer(parecer.id)">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Áreas -->
            <div v-if="currentView === 'areas'" class="container-fluid">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2><i class="bi bi-map-fill"></i> Áreas</h2>
                    <button class="btn btn-primary" @click="showCreateArea = true">
                        <i class="bi bi-plus-circle"></i> Nova Área
                    </button>
                </div>

                <!-- Form Criar/Editar Área -->
                <div v-if="showCreateArea || editingArea" class="card mb-3">
                    <div class="card-body">
                        <h5>{{ editingArea ? 'Editar' : 'Nova' }} Área</h5>
                        <form @submit.prevent="saveArea">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nome *</label>
                                    <input v-model="areaForm.nome" class="form-control" required>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Tipo</label>
                                    <select v-model="areaForm.tipo" class="form-select">
                                        <option value="restricao">Restrição</option>
                                        <option value="seguranca">Segurança</option>
                                        <option value="zona">Zona</option>
                                    </select>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Cor</label>
                                    <input v-model="areaForm.cor_exibicao" type="color" class="form-control">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Descrição</label>
                                <textarea v-model="areaForm.descricao" class="form-control" rows="2"></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">GeoJSON *</label>
                                <textarea v-model="areaForm.geojson" class="form-control" rows="4" required></textarea>
                                <small class="text-muted">Exemplo: {"type":"Polygon","coordinates":[[[lng,lat],...]]}</small>
                            </div>
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-save"></i> Salvar
                            </button>
                            <button type="button" class="btn btn-secondary" @click="cancelArea">
                                Cancelar
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Lista Áreas -->
                <div class="card">
                    <div class="card-body">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nome</th>
                                    <th>Tipo</th>
                                    <th>Cor</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="area in areas" :key="area.id">
                                    <td>#{{ area.id }}</td>
                                    <td>{{ area.nome }}</td>
                                    <td>{{ area.tipo }}</td>
                                    <td><span class="badge" :style="{backgroundColor: area.cor_exibicao}">{{ area.cor_exibicao }}</span></td>
                                    <td>
                                        <button class="btn btn-sm btn-primary" @click="editArea(area)">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger" @click="deleteArea(area.id)">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Mapa -->
            <div v-if="currentView === 'map'" class="container-fluid">
                <h2><i class="bi bi-map"></i> Mapa</h2>
                <div id="map" style="height: 600px;" class="mt-3"></div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const { createApp } = Vue;

        createApp({
            data() {
                return {
                    currentView: 'dashboard',
                    pareceres: [],
                    areas: [],
                    showCreateParecer: false,
                    editingParecer: null,
                    showCreateArea: false,
                    editingArea: null,
                    parecerForm: this.getEmptyParecerForm(),
                    areaForm: this.getEmptyAreaForm(),
                    map: null
                }
            },
            mounted() {
                this.loadPareceres();
                this.loadAreas();
            },
            methods: {
                async loadPareceres() {
                    const response = await axios.get('/api/pareceres');
                    this.pareceres = response.data.data;
                },
                async loadAreas() {
                    const response = await axios.get('/api/areas');
                    this.areas = response.data.data;
                },
                getEmptyParecerForm() {
                    return {
                        titulo: '',
                        descricao: '',
                        status: 'pendente',
                        area_id: null,
                        latitude: null,
                        longitude: null,
                        observacoes: ''
                    };
                },
                getEmptyAreaForm() {
                    return {
                        nome: '',
                        tipo: 'restricao',
                        geojson: '',
                        cor_exibicao: '#FF0000',
                        descricao: ''
                    };
                },
                async saveParecer() {
                    try {
                        if (this.editingParecer) {
                            await axios.put(`/api/pareceres/${this.editingParecer.id}`, this.parecerForm);
                        } else {
                            await axios.post('/api/pareceres', this.parecerForm);
                        }
                        await this.loadPareceres();
                        this.cancelParecer();
                        alert('Parecer salvo com sucesso!');
                    } catch (error) {
                        alert('Erro ao salvar parecer');
                    }
                },
                editParecer(parecer) {
                    this.editingParecer = parecer;
                    this.parecerForm = { ...parecer };
                    this.showCreateParecer = false;
                },
                async deleteParecer(id) {
                    if (confirm('Tem certeza que deseja deletar este parecer?')) {
                        await axios.delete(`/api/pareceres/${id}`);
                        await this.loadPareceres();
                        alert('Parecer deletado!');
                    }
                },
                cancelParecer() {
                    this.showCreateParecer = false;
                    this.editingParecer = null;
                    this.parecerForm = this.getEmptyParecerForm();
                },
                async saveArea() {
                    try {
                        if (this.editingArea) {
                            await axios.put(`/api/areas/${this.editingArea.id}`, this.areaForm);
                        } else {
                            await axios.post('/api/areas', this.areaForm);
                        }
                        await this.loadAreas();
                        this.cancelArea();
                        alert('Área salva com sucesso!');
                    } catch (error) {
                        alert('Erro ao salvar área');
                    }
                },
                editArea(area) {
                    this.editingArea = area;
                    this.areaForm = { ...area };
                    this.showCreateArea = false;
                },
                async deleteArea(id) {
                    if (confirm('Tem certeza que deseja deletar esta área?')) {
                        await axios.delete(`/api/areas/${id}`);
                        await this.loadAreas();
                        alert('Área deletada!');
                    }
                },
                cancelArea() {
                    this.showCreateArea = false;
                    this.editingArea = null;
                    this.areaForm = this.getEmptyAreaForm();
                },
                getBadgeClass(status) {
                    const classes = {
                        'pendente': 'badge bg-warning',
                        'em_analise': 'badge bg-info',
                        'aprovado': 'badge bg-success',
                        'rejeitado': 'badge bg-danger'
                    };
                    return classes[status] || 'badge bg-secondary';
                },
                logout() {
                    if (confirm('Deseja sair?')) {
                        window.location.href = '/';
                    }
                }
            },
            watch: {
                currentView(newView) {
                    if (newView === 'map') {
                        this.$nextTick(() => {
                            if (!this.map) {
                                this.map = L.map('map').setView([-3.7437, -38.4783], 12);
                                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(this.map);
                                
                                // Render areas and pareceres
                                this.areas.forEach(area => {
                                    try {
                                        const geojson = typeof area.geojson === 'string' ? JSON.parse(area.geojson) : area.geojson;
                                        L.geoJSON(geojson, {
                                            style: { color: area.cor_exibicao, weight: 2, fillOpacity: 0.3 }
                                        }).bindPopup(`<strong>${area.nome}</strong>`).addTo(this.map);
                                    } catch(e) {}
                                });
                                
                                this.pareceres.filter(p => p.latitude && p.longitude).forEach(p => {
                                    L.marker([p.latitude, p.longitude])
                                        .bindPopup(`<strong>${p.titulo}</strong><br>Status: ${p.status}`)
                                        .addTo(this.map);
                                });
                            }
                        });
                    }
                }
            }
        }).mount('#app');
    </script>
</body>
</html>
