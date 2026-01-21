# 🎨 Frontend Moderno - Vue 3 + Vite

## Stack 2026

- **Vue 3.4** - Composition API com `<script setup>`
- **Vite 5** - Build tool ultra-rápido
- **Pinia** - State management moderno
- **Vue Router 4** - Navegação SPA
- **Leaflet.js** - Mapas interativos
- **Sass** - Preprocessor CSS
- **Axios** - HTTP client

## 🚀 Iniciar Development

```bash
cd frontend
npm install
npm run dev
```

Acesse: **http://localhost:3000**

## 📦 Build para Produção

```bash
npm run build
npm run preview
```

## 🏗️ Estrutura

```
frontend/
├── src/
│   ├── assets/
│   │   └── styles/
│   │       └── main.scss          # Estilos globais modernos
│   ├── components/                # Componentes reutilizáveis (futuro)
│   ├── stores/
│   │   └── mapStore.js            # Pinia store
│   ├── views/
│   │   ├── DashboardView.vue      # Dashboard principal
│   │   └── LoginView.vue          # Tela de login
│   ├── router/
│   │   └── index.js               # Vue Router
│   ├── App.vue                    # Componente raiz
│   └── main.js                    # Entry point
├── index.html
├── vite.config.js
└── package.json
```

## 🎨 Design System 2026

### Cores Modernas

```css
--color-primary: #6366f1      /* Indigo moderno */
--color-secondary: #10b981    /* Verde vibrante */
--color-accent: #f59e0b       /* Amber */
```

### Componentes

- ✅ Botões com hover effects
- ✅ Cards com shadow elevation
- ✅ Modais animados
- ✅ Forms com validação visual
- ✅ Badges coloridos
- ✅ Sidebar responsiva

## 🗺️ Features

- ✅ Mapa Leaflet integrado
- ✅ Desenho de áreas (polígono, retângulo, círculo)
- ✅ Camadas organizadas por tipo
- ✅ Sidebar com lista de áreas
- ✅ Estatísticas em tempo real
- ✅ CRUD completo de áreas
- ✅ Mobile-first responsive
- ✅ Animações suaves

## 📱 Responsividade

- **Mobile**: < 768px - Sidebar colapsada, controles fluidos
- **Tablet**: 768px - 1024px - Layout híbrido
- **Desktop**: > 1024px - Layout completo

## 🔄 State Management (Pinia)

```javascript
import { useMapStore } from "@/stores/mapStore";

const mapStore = useMapStore();
await mapStore.fetchAreas();
```

## 🎯 Próximos Passos

- [ ] Adicionar autenticação JWT
- [ ] Implementar WebSockets para tempo real
- [ ] Dark mode
- [ ] PWA capabilities
- [ ] Testes unitários (Vitest)
