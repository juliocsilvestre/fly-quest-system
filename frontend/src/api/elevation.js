import axios from "axios";

/**
 * Serviço para obter dados de elevação usando APIs abertas
 * Usa Open-Elevation API como principal e fallback para outras fontes
 */

// Open-Elevation API (gratuita, sem necessidade de API key)
const OPEN_ELEVATION_API = "https://api.open-elevation.com/api/v1/lookup";

// Open-Meteo Elevation API (alternativa gratuita)
const OPEN_METEO_API = "https://api.open-meteo.com/v1/elevation";

/**
 * Busca elevação de um ponto usando Open-Elevation
 * @param {number} lat - Latitude
 * @param {number} lng - Longitude
 * @returns {Promise<{elevation: number, source: string}>}
 */
export async function getElevation(lat, lng) {
  try {
    // Tenta Open-Elevation primeiro
    const response = await axios.post(
      OPEN_ELEVATION_API,
      {
        locations: [{ latitude: lat, longitude: lng }],
      },
      {
        timeout: 10000,
        headers: {
          "Content-Type": "application/json",
        },
      },
    );

    if (response.data && response.data.results && response.data.results[0]) {
      return {
        elevation: response.data.results[0].elevation,
        latitude: lat,
        longitude: lng,
        source: "Open-Elevation",
      };
    }

    throw new Error("Resposta inválida da API");
  } catch (error) {
    console.warn(
      "Open-Elevation falhou, tentando Open-Meteo...",
      error.message,
    );

    // Fallback para Open-Meteo
    try {
      const response = await axios.get(OPEN_METEO_API, {
        params: {
          latitude: lat,
          longitude: lng,
        },
        timeout: 10000,
      });

      if (response.data && typeof response.data.elevation !== "undefined") {
        return {
          elevation: Array.isArray(response.data.elevation)
            ? response.data.elevation[0]
            : response.data.elevation,
          latitude: lat,
          longitude: lng,
          source: "Open-Meteo",
        };
      }
    } catch (meteoError) {
      console.error("Open-Meteo também falhou:", meteoError.message);
    }

    throw new Error("Não foi possível obter dados de elevação");
  }
}

/**
 * Busca elevação de múltiplos pontos
 * @param {Array<{lat: number, lng: number}>} points - Array de pontos
 * @returns {Promise<Array<{elevation: number, latitude: number, longitude: number}>>}
 */
export async function getMultipleElevations(points) {
  try {
    const locations = points.map((p) => ({
      latitude: p.lat,
      longitude: p.lng,
    }));

    const response = await axios.post(
      OPEN_ELEVATION_API,
      {
        locations,
      },
      {
        timeout: 15000,
        headers: {
          "Content-Type": "application/json",
        },
      },
    );

    if (response.data && response.data.results) {
      return response.data.results.map((result) => ({
        elevation: result.elevation,
        latitude: result.latitude,
        longitude: result.longitude,
        source: "Open-Elevation",
      }));
    }

    throw new Error("Resposta inválida da API");
  } catch (error) {
    console.error("Erro ao buscar elevações múltiplas:", error.message);

    // Fallback: buscar individualmente
    const results = await Promise.allSettled(
      points.map((p) => getElevation(p.lat, p.lng)),
    );

    return results.filter((r) => r.status === "fulfilled").map((r) => r.value);
  }
}

/**
 * Calcula perfil de elevação entre dois pontos
 * @param {Object} start - Ponto inicial {lat, lng}
 * @param {Object} end - Ponto final {lat, lng}
 * @param {number} samples - Número de amostras (padrão: 10)
 * @returns {Promise<Array>}
 */
export async function getElevationProfile(start, end, samples = 10) {
  const points = [];

  for (let i = 0; i <= samples; i++) {
    const ratio = i / samples;
    const lat = start.lat + (end.lat - start.lat) * ratio;
    const lng = start.lng + (end.lng - start.lng) * ratio;
    points.push({ lat, lng });
  }

  return await getMultipleElevations(points);
}
