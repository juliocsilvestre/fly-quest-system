# 🎨 Frontend - FlyQuest

## Visão Geral

Frontend moderno desenvolvido com **Vue 3**, **Vite 5**, **Pinia** e design **Mobile-First** de 2026.

## Stack Tecnológica

- **Vue 3.4** - Framework progressivo com Composition API
- **Vite 5** - Build tool de nova geração
- **Pinia** - State management oficial do Vue
- **Vue Router 4** - Roteamento SPA
- **Leaflet.js 1.9.4** - Mapas interativos
- **Sass** - CSS preprocessor
- **Axios** - Cliente HTTP moderno

## 🏗️ Arquitetura

### Estrutura de Arquivos

```
resources/views/
└── app.blade.php    # SPA (Single Page Application)
```

## ✨ Padrões de Design Implementados

### 1. **Mobile-First Approach**

- Design iniciado para dispositivos móveis
- Breakpoints progressivos para desktop
- Touch-friendly controls

```css
/* Mobile (padrão) */
.top-bar {
  height: 50px;
}

/* Desktop */
@media (min-width: 769px) {
  .top-bar {
    height: 60px;
  }
  .bottom-menu {
    display: none;
  }
}
```

### 2. **Component-Based Architecture**

Mesmo sem framework, organizamos em componentes lógicos:

#### **Componente: Top Bar**

- Logo e branding
- Actions buttons
- User profile
- Responsive collapse

#### **Componente: Floating Controls**

- Layers control
- Statistics card
- Draggable (futuro)

#### **Componente: Modal System**

- Overlay com backdrop blur
- Slide-up animation
- Form validation
- CRUD operations

#### **Componente: Bottom Menu (Mobile)**

- Fixed bottom navigation
- Icon-based
- Active state indication

### 3. **Design Patterns Utilizados**

#### **Module Pattern**

```javascript
// Variáveis globais encapsuladas
const map = L.map("map");
let areas = [];
let pareceres = [];
```

#### **Observer Pattern (Event-Driven)**

```javascript
// Leaflet Draw Events
map.on("draw:created", function (e) {
  const layer = e.layer;
  drawnItems.addLayer(layer);
  currentDrawing = layer.toGeoJSON();
});

// Modal Events
document.querySelectorAll(".modal-overlay").forEach((overlay) => {
  overlay.addEventListener("click", function (e) {
    if (e.target === this) {
      this.classList.remove("active");
    }
  });
});
```

#### **Singleton Pattern**

```javascript
// Mapa é instanciado uma única vez
const map = L.map("map").setView([-3.7437, -38.4783], 12);
```

#### **Factory Pattern**

```javascript
// Criação dinâmica de layers
function createAreaLayer(area) {
  const geojson =
    typeof area.geojson === "string" ? JSON.parse(area.geojson) : area.geojson;

  return L.geoJSON(geojson, {
    style: {
      color: area.cor_exibicao,
      weight: 2,
      fillOpacity: 0.3,
    },
  });
}
```

## 🎨 Sistema de Design

### Paleta de Cores

```css
:root {
  --primary: #1e40af; /* Azul principal */
  --primary-dark: #1e3a8a; /* Azul escuro */
  --secondary: #10b981; /* Verde sucesso */
  --danger: #ef4444; /* Vermelho erro */
  --warning: #f59e0b; /* Amarelo aviso */
  --info: #3b82f6; /* Azul info */
  --dark: #1f2937; /* Texto escuro */
  --light: #f9fafb; /* Background claro */
  --border: #e5e7eb; /* Bordas */
}
```

### Tipografia

```css
font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;

/* Tamanhos */
.logo {
  font-size: 1.5rem;
}
.modal-title {
  font-size: 1.3rem;
}
.control-title {
  font-size: 0.9rem;
}
.form-label {
  font-size: 0.9rem;
}
```

### Espaçamento Consistente

```css
/* Padding padrão */
.control-card {
  padding: 15px;
}
.modal-header {
  padding: 20px;
}
.modal-body {
  padding: 20px;
}

/* Gaps */
.stats-grid {
  gap: 10px;
}
.floating-controls {
  gap: 10px;
}
```

## 🗺️ Integração com Leaflet

### Layers Organizadas

```javascript
// Base Layers
const osmLayer = L.tileLayer(/* OpenStreetMap */);
const satelliteLayer = L.tileLayer(/* Esri Satellite */);

// Feature Layers
const areasLayer = L.layerGroup();
const pareceresLayer = L.layerGroup();
const drawnItems = new L.FeatureGroup();

// Draw Control
const drawControl = new L.Control.Draw({
  edit: { featureGroup: drawnItems },
  draw: {
    polygon: true,
    rectangle: true,
    circle: true,
    marker: false,
    polyline: false,
  },
});
```

### GeoJSON Handling

```javascript
// Parse e render GeoJSON
const geojson =
  typeof area.geojson === "string" ? JSON.parse(area.geojson) : area.geojson;

const layer = L.geoJSON(geojson, {
  style: {
    color: area.cor_exibicao,
    weight: 2,
    fillOpacity: 0.3,
  },
}).bindPopup(`
    <strong>${area.nome}</strong><br>
    <em>${area.tipo}</em><br>
    ${area.descricao || ""}
`);
```

## 🎭 Animações e Transições

### Modal Slide-Up

```css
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

.modal {
  animation: modalSlideUp 0.3s ease;
}
```

### Hover Effects

```css
.btn-primary:hover {
  background: #059669;
  transform: translateY(-2px);
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
}
```

### Spinner Loading

```css
@keyframes spin {
  0% {
    transform: rotate(0deg);
  }
  100% {
    transform: rotate(360deg);
  }
}

.spinner {
  border: 3px solid rgba(255, 255, 255, 0.3);
  border-top: 3px solid white;
  border-radius: 50%;
  animation: spin 1s linear infinite;
}
```

## 📱 Responsividade

### Breakpoints

| Dispositivo | Largura        | Alterações                          |
| ----------- | -------------- | ----------------------------------- |
| Mobile      | < 768px        | Menu inferior, controles full-width |
| Tablet      | 768px - 1024px | Layout híbrido                      |
| Desktop     | > 1024px       | Menu superior, controles flutuantes |

### Media Queries

```css
/* Mobile First (Base) */
.top-bar {
  height: 50px;
  padding: 0 15px;
}
.floating-controls {
  top: 60px;
  right: 10px;
  left: 10px;
}

/* Desktop */
@media (min-width: 769px) {
  .top-bar {
    height: 60px;
    padding: 0 20px;
  }
  .floating-controls {
    left: auto;
  }
  .bottom-menu {
    display: none;
  }
}
```

## 🔄 Comunicação com API

### Fetch API Async/Await

```javascript
// Carregar áreas
async function loadAreas() {
  try {
    const response = await fetch("/api/areas");
    const data = await response.json();
    areas = data.data || data;
    renderAreas();
  } catch (error) {
    console.error("Erro ao carregar áreas:", error);
  }
}

// Salvar área
async function saveArea() {
  const form = document.getElementById("area-form");
  const formData = new FormData(form);
  const data = Object.fromEntries(formData);

  try {
    const response = await fetch("/api/areas", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(data),
    });

    if (response.ok) {
      closeModal("area-modal");
      loadAreas();
      alert("Área criada com sucesso!");
    }
  } catch (error) {
    console.error("Erro ao salvar área:", error);
    alert("Erro ao salvar área");
  }
}
```

## 🎯 Boas Práticas Implementadas

### 1. **Separation of Concerns**

- CSS inline apenas para valores dinâmicos
- JavaScript modularizado em funções
- HTML semântico

### 2. **DRY (Don't Repeat Yourself)**

```javascript
// Função reutilizável para fechar modais
function closeModal(modalId) {
  document.getElementById(modalId).classList.remove("active");
}
```

### 3. **Progressive Enhancement**

- Funciona sem JavaScript (fallback)
- Mapa carrega progressivamente
- Imagens lazy-load ready

### 4. **Accessibility**

```html
<!-- Labels para inputs -->
<label class="form-label">Nome da Área</label>
<input type="text" class="form-control" name="nome" required />

<!-- ARIA attributes -->
<button aria-label="Fechar modal" class="modal-close">
  <i class="fas fa-times"></i>
</button>
```

### 5. **Performance**

- CSS minificado em produção
- Eventos delegados
- Debounce em search/filter
- Lazy loading de dados

## 🔒 Segurança

### XSS Prevention

```javascript
// Escape HTML antes de inserir
function escapeHtml(text) {
  return text
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;")
    .replace(/'/g, "&#039;");
}
```

### CORS Headers

```javascript
// Backend configura CORS
headers: {
    'Content-Type': 'application/json',
    'X-Requested-With': 'XMLHttpRequest'
}
```

## 📊 Estado da Aplicação

### Gerenciamento de Estado Global

```javascript
// Estado global
let areas = [];
let pareceres = [];
let currentDrawing = null;

// Atualização reativa
function updateStats() {
  document.getElementById("total-areas").textContent = areas.length;
  document.getElementById("total-pareceres").textContent = pareceres.length;
  document.getElementById("pareceres-pendentes").textContent = pareceres.filter(
    (p) => p.status === "pendente"
  ).length;
  document.getElementById("pareceres-aprovados").textContent = pareceres.filter(
    (p) => p.status === "aprovado"
  ).length;
}
```

## 🚀 Otimizações Futuras

### Sugestões de Melhorias

1. **State Management**

   - Implementar Redux-like pattern
   - LocalStorage para cache

2. **Virtual Scrolling**

   - Para listas grandes de áreas/pareceres

3. **Service Worker**

   - Cache offline
   - PWA capabilities

4. **Web Components**

   - Componentes reutilizáveis
   - Shadow DOM

5. **TypeScript**
   - Type safety
   - Better IDE support

## 📚 Bibliotecas Utilizadas

| Biblioteca       | Versão | Uso                    |
| ---------------- | ------ | ---------------------- |
| **Leaflet**      | 1.9.4  | Mapas interativos      |
| **Leaflet Draw** | 1.0.4  | Ferramentas de desenho |
| **Font Awesome** | 6.5.1  | Ícones                 |

## 🎓 Conclusão

O frontend foi construído com foco em:

- ✅ **Performance**: Vanilla JS, sem frameworks pesados
- ✅ **Responsividade**: Mobile-first approach
- ✅ **Usabilidade**: Interface intuitiva e limpa
- ✅ **Manutenibilidade**: Código organizado e documentado
- ✅ **Escalabilidade**: Fácil adicionar novos componentes

---

**Desenvolvido com ❤️ pela equipe FlyQuest**
