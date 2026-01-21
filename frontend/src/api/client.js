import axios from "axios";

// Configurar base URL dependendo do ambiente
const apiClient = axios.create({
  baseURL: import.meta.env.VITE_API_URL || "http://localhost:8080",
  headers: {
    "Content-Type": "application/json",
    Accept: "application/json",
  },
  timeout: 10000,
});

// Interceptor para logs de debug
apiClient.interceptors.request.use(
  (config) => {
    console.log("🔵 Request:", config.method?.toUpperCase(), config.url);
    return config;
  },
  (error) => {
    console.error("🔴 Request Error:", error);
    return Promise.reject(error);
  }
);

apiClient.interceptors.response.use(
  (response) => {
    console.log("🟢 Response:", response.status, response.config.url);
    return response;
  },
  (error) => {
    if (error.response) {
      console.error(
        "🔴 Response Error:",
        error.response.status,
        error.response.data
      );
    } else if (error.request) {
      console.error("🔴 Network Error:", error.message);
    } else {
      console.error("🔴 Error:", error.message);
    }
    return Promise.reject(error);
  }
);

export default apiClient;
