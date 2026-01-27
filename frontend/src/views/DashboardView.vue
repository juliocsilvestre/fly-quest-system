<template>
  <div class="dashboard">
    <!-- Top Navigation -->
    <nav class="navbar">
      <div class="navbar-container">
        <div class="navbar-left">
          <div class="logo">
            <svg width="32" height="32" viewBox="0 0 32 32" fill="none">
              <path
                d="M16 4L4 12v16l12 4 12-4V12L16 4z"
                fill="currentColor"
                opacity="0.2"
              />
              <path
                d="M16 4v28M4 12l12 4M28 12l-12 4M4 20l12 4M28 20l-12 4"
                stroke="currentColor"
                stroke-width="2"
              />
            </svg>
            <span>FlyQuest</span>
          </div>
        </div>

        <div class="navbar-center" v-if="!isMobile">
          <div class="stats-compact">
            <div class="stat-item">
              <span class="stat-value">{{ totalAreas }}</span>
              <span class="stat-label">Áreas</span>
            </div>
            <div class="stat-item">
              <span class="stat-value">{{ pareceresPendentes }}</span>
              <span class="stat-label">Pendentes</span>
            </div>
            <div class="stat-item">
              <span class="stat-value">{{ pareceresAprovados }}</span>
              <span class="stat-label">Aprovados</span>
            </div>
          </div>
        </div>

        <div class="navbar-right">
          <button class="btn btn-icon btn-ghost" @click="toggleSidebar">
            <svg
              width="20"
              height="20"
              fill="none"
              stroke="currentColor"
              stroke-width="2"
            >
              <path d="M4 6h16M4 12h16M4 18h16" />
            </svg>
          </button>
        </div>
      </div>
    </nav>

    <!-- Main Content -->
    <div class="dashboard-content">
      <!-- Sidebar -->
      <aside class="sidebar" :class="{ active: sidebarOpen }">
        <div class="sidebar-header">
          <h3>Camadas</h3>
          <button
            class="btn btn-sm btn-primary"
            @click="openCreateAreaModal"
            title="Criar nova área no mapa"
          >
            <svg
              width="16"
              height="16"
              fill="none"
              stroke="currentColor"
              stroke-width="2"
            >
              <path d="M8 4v12M4 8h12" />
            </svg>
            Nova Área
          </button>
        </div>

        <div class="sidebar-body">
          <!-- Instructions for creating areas -->
          <div class="instructions-card" v-if="areas.length === 0 && !loading">
            <div class="instructions-icon">
              <svg
                width="32"
                height="32"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
              >
                <path
                  d="M12 8v4M12 16h.01M6 20l-1.35-1.35A2 2 0 014 17.3V6.7a2 2 0 01.65-1.35L6 4l1.35 1.35A2 2 0 018 6.7v10.6a2 2 0 01-.65 1.35L6 20zm12-4v4M18 8h.01M12 4l1.35 1.35A2 2 0 0114 6.7v10.6a2 2 0 01-.65 1.35L12 20l-1.35-1.35A2 2 0 0110 17.3V6.7a2 2 0 01.65-1.35L12 4z"
                />
              </svg>
            </div>
            <h4>Bem-vindo!</h4>
            <p>
              Para começar, clique em <strong>"Nova Área"</strong> acima, depois
              use a barra de ferramentas de desenho no canto superior esquerdo
              do mapa (ícones de polígono, retângulo e círculo) para definir a
              geometria da área.
            </p>
          </div>
          <div class="layer-group" v-if="loading">
            <div class="spinner"></div>
          </div>

          <div
            v-else
            v-for="(layerAreas, type) in areasByType"
            :key="type"
            class="layer-group"
          >
            <div class="layer-group-header" @click="toggleLayerGroup(type)">
              <svg
                width="16"
                height="16"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
              >
                <path
                  :d="
                    layerGroupExpanded[type] ? 'M4 8l4 4 4-4' : 'M8 4l4 4-4 4'
                  "
                />
              </svg>
              <span>{{ getTypeLabel(type) }}</span>
              <span class="badge badge-primary">{{ layerAreas.length }}</span>
            </div>

            <transition name="slide-fade">
              <div v-show="layerGroupExpanded[type]" class="layer-items">
                <div
                  v-for="area in layerAreas"
                  :key="area.id"
                  class="layer-item"
                  :class="{ active: selectedArea?.id === area.id }"
                  @click="selectArea(area)"
                >
                  <label class="layer-checkbox" @click.stop>
                    <input
                      type="checkbox"
                      :checked="isAreaVisible(area.id)"
                      @change="toggleAreaVisibility(area.id)"
                    />
                  </label>
                  <span
                    class="layer-color"
                    :style="{ backgroundColor: area.cor_exibicao }"
                  ></span>
                  <span class="layer-name">{{ area.nome }}</span>
                  <div class="layer-actions">
                    <button
                      class="btn btn-icon btn-ghost btn-sm"
                      @click.stop="editArea(area)"
                      title="Editar área"
                    >
                      <svg
                        width="14"
                        height="14"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                      >
                        <path d="M11 2l-8 8-2 2 2-2 8-8 2 2-2-2z" />
                      </svg>
                    </button>
                    <button
                      class="btn btn-icon btn-ghost btn-sm"
                      @click.stop="confirmDeleteArea(area)"
                      title="Excluir área"
                    >
                      <svg
                        width="14"
                        height="14"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                      >
                        <path
                          d="M3 6h12M9 3v3M7 3v3M5 6v12a2 2 0 002 2h6a2 2 0 002-2V6"
                        />
                      </svg>
                    </button>
                  </div>
                </div>
              </div>
            </transition>
          </div>
        </div>
      </aside>

      <!-- Map Container -->
      <main class="map-container">
        <div id="map" ref="mapElement"></div>

        <!-- Floating Map Controls -->
        <div class="floating-controls">
          <button
            class="floating-btn"
            :class="{ active: elevationMode }"
            @click="toggleElevationMode"
            title="Consultar Elevação do Terreno"
          >
            <svg
              width="20"
              height="20"
              fill="none"
              stroke="currentColor"
              stroke-width="2"
            >
              <path d="M4 16l4-8 4 4 4-12 4 8" />
              <path d="M4 16h16" />
            </svg>
          </button>
          <button
            class="floating-btn floating-btn-danger"
            @click="clearDrawing"
            title="Limpar Desenho"
          >
            <svg
              width="20"
              height="20"
              fill="none"
              stroke="currentColor"
              stroke-width="2"
            >
              <path
                d="M3 6h18M8 6V4a1 1 0 011-1h4a1 1 0 011 1v2m3 0v12a2 2 0 01-2 2H8a2 2 0 01-2-2V6"
              />
            </svg>
          </button>
        </div>
      </main>
    </div>

    <!-- Create/Edit Area Modal -->
    <teleport to="body">
      <transition name="fade">
        <div
          v-if="showCreateAreaModal"
          class="modal-overlay"
          @click.self="closeCreateAreaModal"
        >
          <div class="modal">
            <div class="modal-header">
              <h3>{{ editingArea ? "Editar Área" : "Nova Área" }}</h3>
              <button class="close-btn" @click="closeCreateAreaModal">
                <svg
                  width="20"
                  height="20"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2"
                >
                  <path d="M6 6l8 8M14 6l-8 8" />
                </svg>
              </button>
            </div>
            <div class="modal-body">
              <form @submit.prevent="saveArea">
                <div class="form-group">
                  <label>Nome da Área *</label>
                  <input
                    v-model="areaForm.nome"
                    type="text"
                    placeholder="Ex: Zona Restrita A1"
                    required
                  />
                </div>

                <div class="form-group">
                  <label>Tipo *</label>
                  <select v-model="areaForm.tipo" required>
                    <option value="restricao">Restrição</option>
                    <option value="seguranca">Segurança</option>
                    <option value="zona">Zona (TMA/CTR)</option>
                  </select>
                </div>

                <div class="form-group">
                  <label>Cor de Exibição</label>
                  <div class="color-picker-wrapper">
                    <input
                      v-model="areaForm.cor_exibicao"
                      type="color"
                      class="color-input"
                    />
                    <div
                      class="color-preview"
                      :style="{ backgroundColor: areaForm.cor_exibicao }"
                    >
                      <span class="color-value">{{
                        areaForm.cor_exibicao
                      }}</span>
                    </div>
                  </div>
                </div>

                <div class="form-group">
                  <label>Descrição</label>
                  <textarea
                    v-model="areaForm.descricao"
                    placeholder="Descrição detalhada da área..."
                  ></textarea>
                </div>

                <div class="form-group" v-if="!editingArea">
                  <label>
                    <input type="checkbox" v-model="drawOnMap" />
                    Desenhar no mapa após salvar
                  </label>
                </div>
              </form>
            </div>
            <div class="modal-footer">
              <button class="btn btn-outline" @click="closeCreateAreaModal">
                Cancelar
              </button>
              <button
                class="btn btn-primary"
                @click="saveArea"
                :disabled="!isFormValid"
              >
                {{ editingArea ? "Atualizar" : "Criar" }}
              </button>
            </div>
          </div>
        </div>
      </transition>
    </teleport>

    <!-- Delete Confirmation Modal -->
    <teleport to="body">
      <transition name="fade">
        <div
          v-if="showDeleteModal"
          class="modal-overlay"
          @click.self="showDeleteModal = false"
        >
          <div class="modal modal-sm">
            <div class="modal-header">
              <h3>Confirmar Exclusão</h3>
              <button class="close-btn" @click="showDeleteModal = false">
                <svg
                  width="20"
                  height="20"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2"
                >
                  <path d="M6 6l8 8M14 6l-8 8" />
                </svg>
              </button>
            </div>
            <div class="modal-body">
              <p>
                Tem certeza que deseja excluir a área
                <strong>"{{ areaToDelete?.nome }}"</strong>?
              </p>
              <p style="color: var(--color-danger); font-size: 0.875rem">
                Esta ação não pode ser desfeita.
              </p>
            </div>
            <div class="modal-footer">
              <button class="btn btn-outline" @click="showDeleteModal = false">
                Cancelar
              </button>
              <button class="btn btn-danger" @click="deleteArea">
                Excluir
              </button>
            </div>
          </div>
        </div>
      </transition>
    </teleport>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, watch } from "vue";
import { useToast } from "vue-toastification";
import { useMapStore } from "@/stores/mapStore";
import { storeToRefs } from "pinia";
import L from "leaflet";
import "leaflet-draw";
import { getElevation } from "@/api/elevation";

const toast = useToast();
const mapStore = useMapStore();
const {
  areas,
  totalAreas,
  pareceresPendentes,
  pareceresAprovados,
  areasByType,
  loading,
  selectedArea,
} = storeToRefs(mapStore);

const isMobile = ref(window.innerWidth < 768);
const sidebarOpen = ref(!isMobile.value);
const mapElement = ref(null);
const map = ref(null);
const drawnItems = ref(null);
const drawControl = ref(null);
const layerGroupExpanded = ref({});
const areaLayers = ref({}); // Store layer references
const visibleAreas = ref(new Set()); // Track visible areas
const highlightedLayer = ref(null); // Track highlighted layer

const showCreateAreaModal = ref(false);
const showDeleteModal = ref(false);
const editingArea = ref(null);
const areaToDelete = ref(null);
const drawOnMap = ref(false);
const elevationMode = ref(false);
const elevationMarker = ref(null);
const areaForm = ref({
  nome: "",
  tipo: "restricao",
  cor_exibicao: "#FF0000",
  descricao: "",
  geojson: null,
});

const isFormValid = computed(() => {
  return areaForm.value.nome && areaForm.value.tipo;
});

onMounted(async () => {
  await mapStore.fetchAreas();
  await mapStore.fetchPareceres();
  initMap();
  renderAreas();

  // Expand all groups by default
  Object.keys(areasByType.value).forEach((type) => {
    layerGroupExpanded.value[type] = true;
  });
});

// Watch para atualizar cor do desenho em tempo real
watch(
  () => areaForm.value.cor_exibicao,
  (newColor) => {
    if (drawnItems.value && drawnItems.value.getLayers().length > 0) {
      drawnItems.value.eachLayer((layer) => {
        if (layer.setStyle) {
          layer.setStyle({
            color: newColor,
            fillColor: newColor,
            weight: 3,
            fillOpacity: 0.4,
            opacity: 1,
          });
        }
      });
    }
  },
);

function initMap() {
  map.value = L.map(mapElement.value).setView([-3.7437, -38.4783], 11);

  const osm = L.tileLayer(
    "https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png",
    {
      attribution: "© OpenStreetMap",
    },
  );

  const satellite = L.tileLayer(
    "https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}",
    {
      attribution: "© Esri",
    },
  );

  osm.addTo(map.value);

  drawnItems.value = new L.FeatureGroup();
  map.value.addLayer(drawnItems.value);

  drawControl.value = new L.Control.Draw({
    edit: {
      featureGroup: drawnItems.value,
    },
    draw: {
      polygon: {
        allowIntersection: false,
        showArea: false,
        drawError: {
          color: "#e74c3c",
          message: "<strong>Erro:</strong> As bordas não podem se cruzar!",
        },
        shapeOptions: {
          color: "#FF0000",
          weight: 3,
          fillColor: "#FF0000",
          fillOpacity: 0.4,
          opacity: 1,
        },
      },
      rectangle: {
        shapeOptions: {
          color: "#FF0000",
          weight: 3,
          fillColor: "#FF0000",
          fillOpacity: 0.4,
          opacity: 1,
        },
      },
      circle: {
        shapeOptions: {
          color: "#FF0000",
          weight: 3,
          fillColor: "#FF0000",
          fillOpacity: 0.4,
          opacity: 1,
        },
      },
      marker: false,
      polyline: false,
      circlemarker: false,
    },
  });

  map.value.addControl(drawControl.value);

  map.value.on("draw:created", (e) => {
    try {
      const layer = e.layer;
      const color = areaForm.value.cor_exibicao || "#FF0000";

      // Limpar desenhos anteriores
      drawnItems.value.clearLayers();

      // Aplicar estilo dependendo do tipo de layer
      if (layer instanceof L.Circle) {
        layer.setStyle({
          color: color,
          weight: 3,
          fillColor: color,
          fillOpacity: 0.4,
          opacity: 1,
        });
      } else if (layer instanceof L.Polygon || layer instanceof L.Rectangle) {
        layer.setStyle({
          color: color,
          weight: 3,
          fillColor: color,
          fillOpacity: 0.4,
          opacity: 1,
        });
      } else if (layer.setStyle) {
        layer.setStyle({
          color: color,
          weight: 3,
          fillColor: color,
          fillOpacity: 0.4,
          opacity: 1,
        });
      }

      // Adicionar novo desenho
      drawnItems.value.addLayer(layer);

      // Converter para GeoJSON - círculos precisam ser convertidos para polígonos
      let geojson;
      if (layer instanceof L.Circle) {
        // Círculos não são suportados por GeoJSON padrão
        // Converter para polígono com 64 pontos
        const center = layer.getLatLng();
        const radius = layer.getRadius();
        const points = [];
        const numPoints = 64;

        for (let i = 0; i < numPoints; i++) {
          const angle = (i / numPoints) * 2 * Math.PI;
          const lat = center.lat + (radius / 111320) * Math.cos(angle);
          const lng =
            center.lng +
            (radius / (111320 * Math.cos((center.lat * Math.PI) / 180))) *
              Math.sin(angle);
          points.push([lng, lat]);
        }
        points.push(points[0]); // Fechar o polígono

        geojson = {
          type: "Feature",
          properties: {},
          geometry: {
            type: "Polygon",
            coordinates: [points],
          },
        };
      } else {
        geojson = layer.toGeoJSON();
      }

      // Salvar como string JSON para o backend
      areaForm.value.geojson = JSON.stringify(geojson);

      // Abrir modal automaticamente
      showCreateAreaModal.value = true;

      toast.success("✅ Área desenhada! Preencha os detalhes.", {
        timeout: 3000,
      });
    } catch (error) {
      console.error("Erro ao processar desenho:", error);
      toast.error("Erro ao processar desenho. Tente novamente.");
    }
  });

  map.value.on("draw:drawstart", () => {
    // Limpar desenhos anteriores ao começar novo
    drawnItems.value.clearLayers();
  });

  map.value.on("draw:edited", (e) => {
    const layers = e.layers;
    layers.eachLayer((layer) => {
      areaForm.value.geojson = layer.toGeoJSON();
    });
  });

  map.value.on("draw:deleted", () => {
    areaForm.value.geojson = null;
  });

  // Handler para quando parar o desenho
  map.value.on("draw:drawstop", () => {
    map.value.getContainer().style.cursor = "";
  });

  map.value.on("draw:canceled", () => {
    drawnItems.value.clearLayers();
    areaForm.value.geojson = null;
    toast.info("Desenho cancelado");
  });
}

function renderAreas() {
  // Clear existing layers
  Object.values(areaLayers.value).forEach((layer) => {
    map.value.removeLayer(layer);
  });
  areaLayers.value = {};

  // Initialize all areas as visible
  areas.value.forEach((area) => {
    visibleAreas.value.add(area.id);
  });

  areas.value.forEach((area) => {
    try {
      let geojson =
        typeof area.geojson === "string"
          ? JSON.parse(area.geojson)
          : area.geojson;

      const color = area.cor_exibicao || "#FF0000";

      // Verificar se é um Feature ou geometry direta
      const geometry = geojson.geometry || geojson;

      // Se for um Point, não renderizar como polígono (é um fallback)
      if (geometry.type === "Point") {
        // Criar um marcador para pontos
        const coords = geometry.coordinates;
        const layer = L.marker([coords[1], coords[0]])
          .bindPopup(createPopupContent(area, color))
          .on("click", () => selectArea(area));

        areaLayers.value[area.id] = layer;
        layer.addTo(map.value);
        return;
      }

      // Para polígonos e outras geometrias
      const layer = L.geoJSON(geojson, {
        style: {
          color: color,
          weight: 3,
          fillColor: color,
          fillOpacity: 0.4,
          opacity: 1,
        },
      })
        .bindPopup(createPopupContent(area, color))
        .on("click", () => {
          selectArea(area);
        });

      // Store layer reference
      areaLayers.value[area.id] = layer;
      layer.addTo(map.value);
    } catch (error) {
      console.error("Erro ao renderizar área:", area.nome, error);
      toast.error(`Erro ao renderizar área "${area.nome}"`);
    }
  });
}

function createPopupContent(area, color) {
  return `
    <div style="min-width: 200px;">
      <h4 style="margin: 0 0 8px 0; color: #0f172a;">${area.nome}</h4>
      <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 8px;">
        <div style="width: 20px; height: 20px; background: ${color}; border: 2px solid #fff; border-radius: 4px; box-shadow: 0 2px 4px rgba(0,0,0,0.2);"></div>
        <span style="color: #475569;"><strong>Tipo:</strong> ${getTypeLabel(area.tipo)}</span>
      </div>
      ${
        area.descricao
          ? `<p style="margin: 4px 0; color: #475569;">${area.descricao}</p>`
          : ""
      }
      <div style="margin-top: 12px; display: flex; gap: 8px;">
        <button onclick="window.editAreaFromMap(${
          area.id
        })" style="flex: 1; padding: 6px 12px; background: var(--color-primary, #6366f1); color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 0.875rem;">
          ✏️ Editar
        </button>
        <button onclick="window.deleteAreaFromMap(${
          area.id
        })" style="flex: 1; padding: 6px 12px; background: #ef4444; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 0.875rem;">
          🗑️ Excluir
        </button>
      </div>
    </div>
  `;
}

// Expose functions to global scope for popup buttons
window.editAreaFromMap = (areaId) => {
  const area = areas.value.find((a) => a.id === areaId);
  if (area) editArea(area);
};

window.deleteAreaFromMap = (areaId) => {
  const area = areas.value.find((a) => a.id === areaId);
  if (area) confirmDeleteArea(area);
};

function getTypeLabel(type) {
  const labels = {
    restricao: "Restrição",
    seguranca: "Segurança",
    zona: "Zona (TMA/CTR)",
  };
  return labels[type] || type;
}

function toggleSidebar() {
  sidebarOpen.value = !sidebarOpen.value;
}

function toggleLayerGroup(type) {
  layerGroupExpanded.value[type] = !layerGroupExpanded.value[type];
}

function selectArea(area) {
  mapStore.setSelectedArea(area);

  // Remove previous highlight
  if (highlightedLayer.value) {
    map.value.removeLayer(highlightedLayer.value);
    highlightedLayer.value = null;
  }

  // Add highlight to selected area
  const layer = areaLayers.value[area.id];
  if (layer) {
    const geojson =
      typeof area.geojson === "string"
        ? JSON.parse(area.geojson)
        : area.geojson;

    highlightedLayer.value = L.geoJSON(geojson, {
      style: {
        color: "#FFD700",
        weight: 4,
        fillOpacity: 0.1,
        dashArray: "10, 5",
      },
    }).addTo(map.value);

    // Zoom to area
    const bounds = layer.getBounds();
    map.value.fitBounds(bounds, { padding: [50, 50] });
  }
}

function isAreaVisible(areaId) {
  return visibleAreas.value.has(areaId);
}

function toggleAreaVisibility(areaId) {
  const layer = areaLayers.value[areaId];
  if (!layer) return;

  if (visibleAreas.value.has(areaId)) {
    visibleAreas.value.delete(areaId);
    map.value.removeLayer(layer);
  } else {
    visibleAreas.value.add(areaId);
    layer.addTo(map.value);
  }
}

function openCreateAreaModal() {
  showCreateAreaModal.value = true;
  // Show instructions
  setTimeout(() => {
    if (!areaForm.value.geojson) {
      toast.info(
        "💡 Use as ferramentas de desenho no mapa (lado direito) para definir a área geográfica.",
        { timeout: 5000 },
      );
    }
  }, 500);
}

function editArea(area) {
  editingArea.value = area;
  areaForm.value = {
    nome: area.nome,
    tipo: area.tipo,
    cor_exibicao: area.cor_exibicao,
    descricao: area.descricao || "",
    geojson: area.geojson,
  };
  showCreateAreaModal.value = true;
}

function confirmDeleteArea(area) {
  areaToDelete.value = area;
  showDeleteModal.value = true;
}

async function deleteArea() {
  try {
    const areaId = areaToDelete.value.id;
    await mapStore.deleteArea(areaId);

    // Remove layer from map
    const layer = areaLayers.value[areaId];
    if (layer) {
      map.value.removeLayer(layer);
      delete areaLayers.value[areaId];
    }

    showDeleteModal.value = false;
    areaToDelete.value = null;

    // Refresh areas
    await mapStore.fetchAreas();
    renderAreas();

    toast.success("Área excluída com sucesso!");
  } catch (error) {
    showDeleteModal.value = false;
    toast.error("Erro ao excluir área: " + error.message);
  }
}

async function saveArea() {
  try {
    if (editingArea.value) {
      await mapStore.updateArea(editingArea.value.id, areaForm.value);
      toast.success("Área atualizada com sucesso!");
    } else {
      await mapStore.createArea(areaForm.value);
      toast.success("Área criada com sucesso!");
    }
    closeCreateAreaModal();

    // Refresh areas and re-render map
    await mapStore.fetchAreas();
    renderAreas();
  } catch (error) {
    toast.error("Erro ao salvar área: " + error.message);
  }
}

function closeCreateAreaModal() {
  showCreateAreaModal.value = false;
  editingArea.value = null;
  areaForm.value = {
    nome: "",
    tipo: "restricao",
    cor_exibicao: "#FF0000",
    descricao: "",
    geojson: null,
  };
  drawOnMap.value = false;
  clearDrawing();
}

function clearDrawing() {
  if (drawnItems.value) {
    drawnItems.value.clearLayers();
  }
  areaForm.value.geojson = null;
}

function toggleElevationMode() {
  elevationMode.value = !elevationMode.value;

  if (elevationMode.value) {
    map.value.getContainer().style.cursor = "crosshair";
    toast.info(
      "🗻 Modo elevação ativado! Clique no mapa para consultar a altitude.",
      { timeout: 4000 },
    );

    // Adicionar evento de clique no mapa
    map.value.on("click", handleElevationClick);
  } else {
    map.value.getContainer().style.cursor = "";
    map.value.off("click", handleElevationClick);

    // Remover marcador se existir
    if (elevationMarker.value) {
      map.value.removeLayer(elevationMarker.value);
      elevationMarker.value = null;
    }

    toast.info("Modo elevação desativado");
  }
}

async function handleElevationClick(e) {
  const { lat, lng } = e.latlng;

  // Mostrar loading
  const loadingToast = toast.info("Consultando elevação...", {
    timeout: false,
  });

  try {
    const data = await getElevation(lat, lng);

    // Remover marcador anterior
    if (elevationMarker.value) {
      map.value.removeLayer(elevationMarker.value);
    }

    // Criar ícone customizado para elevação
    const elevationIcon = L.divIcon({
      className: "elevation-marker",
      html: `
        <div class="elevation-marker-content">
          <div class="elevation-value">${Math.round(data.elevation)}m</div>
          <div class="elevation-pin"></div>
        </div>
      `,
      iconSize: [60, 60],
      iconAnchor: [30, 55],
    });

    // Adicionar marcador no mapa
    elevationMarker.value = L.marker([lat, lng], {
      icon: elevationIcon,
    }).addTo(map.value);

    // Popup com informações detalhadas
    const popupContent = `
      <div style="min-width: 200px; text-align: center;">
        <h4 style="margin: 0 0 12px 0; color: #0f172a;">📍 Elevação do Terreno</h4>
        <div style="background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%); color: white; padding: 16px; border-radius: 8px; margin-bottom: 12px;">
          <div style="font-size: 2rem; font-weight: bold; margin-bottom: 4px;">
            ${Math.round(data.elevation)} m
          </div>
          <div style="font-size: 0.875rem; opacity: 0.9;">
            ${(data.elevation * 3.28084).toFixed(0)} pés
          </div>
        </div>
        <div style="font-size: 0.875rem; color: #64748b; margin-bottom: 8px;">
          <div><strong>Latitude:</strong> ${lat.toFixed(6)}°</div>
          <div><strong>Longitude:</strong> ${lng.toFixed(6)}°</div>
        </div>
        <div style="font-size: 0.75rem; color: #94a3b8;">
          Fonte: ${data.source}
        </div>
      </div>
    `;

    elevationMarker.value.bindPopup(popupContent).openPopup();

    toast.dismiss(loadingToast);
    toast.success(`Elevação: ${Math.round(data.elevation)}m`);
  } catch (error) {
    toast.dismiss(loadingToast);
    toast.error("Erro ao consultar elevação: " + error.message);
    console.error("Erro na consulta de elevação:", error);
  }
}
</script>

<style lang="scss" scoped>
.dashboard {
  height: 100vh;
  display: flex;
  flex-direction: column;
  overflow: hidden;
}

.navbar {
  background: var(--color-white);
  border-bottom: 1px solid var(--color-gray-light);
  box-shadow: var(--shadow-sm);
  z-index: 100;

  &-container {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0.75rem 1.5rem;
    max-width: 100%;
  }

  &-left {
    flex: 1;
  }

  &-center {
    flex: 2;
    display: flex;
    justify-content: center;
  }

  &-right {
    flex: 1;
    display: flex;
    justify-content: flex-end;
  }
}

.logo {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  font-size: 1.25rem;
  font-weight: 700;
  color: var(--color-primary);

  svg {
    color: var(--color-primary);
  }
}

.stats-compact {
  display: flex;
  gap: 2rem;

  .stat-item {
    display: flex;
    flex-direction: column;
    align-items: center;

    .stat-value {
      font-size: 1.5rem;
      font-weight: 700;
      color: var(--color-primary);
      line-height: 1;
    }

    .stat-label {
      font-size: 0.75rem;
      color: var(--color-gray);
      margin-top: 0.25rem;
    }
  }
}

.dashboard-content {
  flex: 1;
  display: flex;
  overflow: hidden;
}

.sidebar {
  width: 320px;
  background: var(--color-white);
  border-right: 1px solid var(--color-gray-light);
  display: flex;
  flex-direction: column;
  transition: transform var(--transition-base);

  &-header {
    padding: 1.25rem;
    border-bottom: 1px solid var(--color-gray-light);
    display: flex;
    align-items: center;
    justify-content: space-between;

    h3 {
      font-size: 1.125rem;
      margin: 0;
    }
  }

  &-body {
    flex: 1;
    overflow-y: auto;
    padding: 0.75rem;
  }
}

.instructions-card {
  background: linear-gradient(
    135deg,
    rgba(99, 102, 241, 0.1),
    rgba(16, 185, 129, 0.1)
  );
  border: 2px dashed var(--color-primary);
  border-radius: var(--radius-lg);
  padding: 1.5rem;
  text-align: center;
  margin-bottom: 1rem;

  .instructions-icon {
    display: flex;
    justify-content: center;
    margin-bottom: 1rem;

    svg {
      color: var(--color-primary);
    }
  }

  h4 {
    font-size: 1.125rem;
    color: var(--color-dark);
    margin: 0 0 0.75rem 0;
  }

  p {
    font-size: 0.875rem;
    color: var(--color-gray);
    margin: 0;
    line-height: 1.6;

    strong {
      color: var(--color-primary);
      font-weight: 600;
    }
  }
}

.layer-group {
  margin-bottom: 0.75rem;

  &-header {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem;
    background: var(--color-light);
    border-radius: var(--radius-md);
    cursor: pointer;
    transition: background var(--transition-fast);

    &:hover {
      background: var(--color-gray-light);
    }

    svg {
      flex-shrink: 0;
    }

    span {
      flex: 1;
      font-weight: 500;
      font-size: 0.875rem;
    }
  }
}

.layer-items {
  margin-top: 0.5rem;
  display: flex;
  flex-direction: column;
  gap: 0.25rem;
}

.layer-item {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  padding: 0.75rem;
  border-radius: var(--radius-md);
  cursor: pointer;
  transition: all var(--transition-fast);

  &:hover {
    background: var(--color-light);
  }

  &.active {
    background: rgba(99, 102, 241, 0.1);
    border: 2px solid var(--color-primary);

    .layer-name {
      color: var(--color-primary);
      font-weight: 600;
    }
  }

  .layer-checkbox {
    display: flex;
    align-items: center;
    cursor: pointer;

    input[type="checkbox"] {
      width: 18px;
      height: 18px;
      cursor: pointer;
      accent-color: var(--color-primary);
    }
  }

  .layer-color {
    width: 1rem;
    height: 1rem;
    border-radius: var(--radius-sm);
    flex-shrink: 0;
    box-shadow: 0 0 0 1px rgba(0, 0, 0, 0.1) inset;
  }

  .layer-name {
    flex: 1;
    font-size: 0.875rem;
  }

  .layer-actions {
    display: flex;
    gap: 0.25rem;
    opacity: 0;
    transition: opacity var(--transition-fast);

    .btn-icon {
      padding: 0.375rem;

      &:hover {
        background: var(--color-light);
      }

      &:nth-child(2):hover {
        background: rgba(239, 68, 68, 0.1);

        svg {
          color: var(--color-danger);
        }
      }
    }
  }

  &:hover .layer-actions {
    opacity: 1;
  }
}

.map-container {
  flex: 1;
  position: relative;

  #map {
    width: 100%;
    height: 100%;
  }
}

.floating-controls {
  position: absolute;
  top: 1rem;
  right: 1rem;
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
  z-index: 1000;
}

.floating-btn {
  width: 48px;
  height: 48px;
  background: white;
  border: none;
  border-radius: var(--radius-lg);
  box-shadow: var(--shadow-lg);
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all var(--transition-base);
  color: var(--color-dark);

  &:hover {
    background: var(--color-primary);
    color: white;
    transform: translateY(-2px);
    box-shadow: var(--shadow-xl);
  }

  &.active {
    background: var(--color-primary);
    color: white;
    box-shadow: var(--shadow-xl);
  }

  &.floating-btn-danger {
    &:hover {
      background: var(--color-danger);
      color: white;
    }
  }

  svg {
    pointer-events: none;
  }
}

// Marcador de elevação customizado
:deep(.elevation-marker) {
  background: transparent;
  border: none;

  .elevation-marker-content {
    position: relative;
    display: flex;
    flex-direction: column;
    align-items: center;
  }

  .elevation-value {
    background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
    color: white;
    padding: 8px 16px;
    border-radius: 20px;
    font-weight: 700;
    font-size: 1rem;
    box-shadow: 0 4px 12px rgba(99, 102, 241, 0.4);
    white-space: nowrap;
    animation: bounceIn 0.5s ease-out;
  }

  .elevation-pin {
    width: 0;
    height: 0;
    border-left: 8px solid transparent;
    border-right: 8px solid transparent;
    border-top: 12px solid #4f46e5;
    margin-top: -2px;
  }
}

@keyframes bounceIn {
  0% {
    transform: scale(0) translateY(-20px);
    opacity: 0;
  }
  50% {
    transform: scale(1.1) translateY(0);
  }
  100% {
    transform: scale(1) translateY(0);
    opacity: 1;
  }
}

.slide-fade-enter-active,
.slide-fade-leave-active {
  transition: all 0.3s ease;
}

.slide-fade-enter-from,
.slide-fade-leave-to {
  opacity: 0;
  transform: translateY(-10px);
}

@media (max-width: 768px) {
  .sidebar {
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    z-index: 200;
    transform: translateX(-100%);
    box-shadow: var(--shadow-xl);

    &.active {
      transform: translateX(0);
    }
  }

  .floating-controls {
    top: 0.5rem;
    right: 0.5rem;
    left: 0.5rem;
  }

  .control-card {
    min-width: auto;
  }
}

// Leaflet Draw customization
:deep(.leaflet-draw-toolbar) {
  background: white;
  border-radius: var(--radius-md);
  box-shadow: var(--shadow-md);
  border: 1px solid var(--color-gray-light);

  a {
    background-color: white;
    border-bottom: 1px solid var(--color-gray-light);

    &:hover {
      background-color: var(--color-light);
    }

    &:first-child {
      border-top-left-radius: var(--radius-md);
      border-top-right-radius: var(--radius-md);
    }

    &:last-child {
      border-bottom-left-radius: var(--radius-md);
      border-bottom-right-radius: var(--radius-md);
      border-bottom: none;
    }
  }
}

:deep(.leaflet-draw-actions) {
  background: white;
  border-radius: var(--radius-md);
  box-shadow: var(--shadow-md);
  border: 1px solid var(--color-gray-light);

  a {
    background-color: white;
    color: var(--color-dark);
    border-right: 1px solid var(--color-gray-light);

    &:hover {
      background-color: var(--color-primary);
      color: white;
    }

    &:last-child {
      border-right: none;
    }
  }
}

:deep(.leaflet-draw-tooltip) {
  background: var(--color-dark);
  border: none;
  border-radius: var(--radius-md);
  padding: 0.5rem 0.75rem;
  color: white;
  font-size: 0.875rem;
  box-shadow: var(--shadow-lg);
}
</style>
