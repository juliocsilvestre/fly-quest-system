import { defineStore } from "pinia";
import { ref, computed } from "vue";
import apiClient from "@/api/client";

export const useMapStore = defineStore("map", () => {
  // State
  const areas = ref([]);
  const pareceres = ref([]);
  const loading = ref(false);
  const selectedArea = ref(null);
  const selectedParecer = ref(null);

  // Getters
  const totalAreas = computed(() => areas.value.length);
  const totalPareceres = computed(() => pareceres.value.length);
  const pareceresPendentes = computed(
    () => pareceres.value.filter((p) => p.status === "pendente").length,
  );
  const pareceresAprovados = computed(
    () => pareceres.value.filter((p) => p.status === "aprovado").length,
  );

  const areasByType = computed(() => {
    const types = {};
    areas.value.forEach((area) => {
      if (!types[area.tipo]) {
        types[area.tipo] = [];
      }
      types[area.tipo].push(area);
    });
    return types;
  });

  // Actions
  async function fetchAreas() {
    loading.value = true;
    try {
      const response = await apiClient.get("/api/areas");
      areas.value = response.data.data || response.data;
    } catch (error) {
      console.error("Erro ao carregar áreas:", error);
    } finally {
      loading.value = false;
    }
  }

  async function fetchPareceres() {
    loading.value = true;
    try {
      const response = await apiClient.get("/api/pareceres");
      pareceres.value = response.data.data || response.data;
    } catch (error) {
      console.error("Erro ao carregar pareceres:", error);
    } finally {
      loading.value = false;
    }
  }

  async function createArea(areaData) {
    try {
      const response = await apiClient.post("/api/areas", areaData);
      areas.value.push(response.data);
      return response.data;
    } catch (error) {
      console.error("Erro ao criar área:", error);
      throw error;
    }
  }

  async function updateArea(id, areaData) {
    try {
      const response = await apiClient.put(`/api/areas/${id}`, areaData);
      const index = areas.value.findIndex((a) => a.id === id);
      if (index !== -1) {
        areas.value[index] = response.data;
      }
      return response.data;
    } catch (error) {
      console.error("Erro ao atualizar área:", error);
      throw error;
    }
  }

  async function deleteArea(id) {
    try {
      await apiClient.delete(`/api/areas/${id}`);
      areas.value = areas.value.filter((a) => a.id !== id);
      if (selectedArea.value?.id === id) {
        selectedArea.value = null;
      }
    } catch (error) {
      console.error("Erro ao deletar área:", error);
      const errorMsg =
        error.response?.data?.error || error.message || "Erro desconhecido";
      throw new Error(errorMsg);
    }
  }

  function setSelectedArea(area) {
    selectedArea.value = area;
  }

  async function createParecer(parecerData) {
    try {
      const response = await apiClient.post("/api/pareceres", parecerData);
      pareceres.value.push(response.data);
      return response.data;
    } catch (error) {
      console.error("Erro ao criar parecer:", error);
      throw error;
    }
  }

  function selectArea(area) {
    selectedArea.value = area;
  }

  function selectParecer(parecer) {
    selectedParecer.value = parecer;
  }

  return {
    // State
    areas,
    pareceres,
    loading,
    selectedArea,
    selectedParecer,
    // Getters
    totalAreas,
    totalPareceres,
    pareceresPendentes,
    pareceresAprovados,
    areasByType,
    // Actions
    fetchAreas,
    fetchPareceres,
    createArea,
    updateArea,
    deleteArea,
    createParecer,
    selectArea,
    selectParecer,
    setSelectedArea,
  };
});
