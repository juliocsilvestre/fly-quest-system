<template>
  <div class="login-view">
    <div class="login-container">
      <div class="login-card">
        <div class="login-header">
          <div class="logo-large">
            <svg width="48" height="48" viewBox="0 0 32 32" fill="none">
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
          </div>
          <h1>FlyQuest</h1>
          <p>Sistema de Gestão Aeronáutica</p>
        </div>

        <form @submit.prevent="handleLogin" class="login-form">
          <div class="form-group">
            <label>Email</label>
            <input
              v-model="form.email"
              type="email"
              placeholder="seu@email.com"
              required
              autocomplete="email"
            />
          </div>

          <div class="form-group">
            <label>Senha</label>
            <input
              v-model="form.password"
              type="password"
              placeholder="••••••••"
              required
              autocomplete="current-password"
            />
          </div>

          <button
            type="submit"
            class="btn btn-primary btn-lg"
            :disabled="loading"
          >
            <span v-if="!loading">Entrar</span>
            <div v-else class="spinner"></div>
          </button>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from "vue";
import { useRouter } from "vue-router";

const router = useRouter();
const loading = ref(false);
const form = ref({
  email: "",
  password: "",
});

async function handleLogin() {
  loading.value = true;

  // Simulate API call
  setTimeout(() => {
    loading.value = false;
    router.push("/");
  }, 1000);
}
</script>

<style lang="scss" scoped>
.login-view {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  padding: var(--spacing-md);
}

.login-container {
  width: 100%;
  max-width: 420px;
}

.login-card {
  background: var(--color-white);
  border-radius: var(--radius-xl);
  box-shadow: var(--shadow-xl);
  padding: var(--spacing-2xl);
}

.login-header {
  text-align: center;
  margin-bottom: var(--spacing-2xl);

  .logo-large {
    display: inline-flex;
    padding: 1rem;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: var(--radius-xl);
    color: white;
    margin-bottom: var(--spacing-md);
  }

  h1 {
    font-size: 2rem;
    margin-bottom: 0.5rem;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
  }

  p {
    color: var(--color-gray);
    font-size: 0.9375rem;
  }
}

.login-form {
  display: flex;
  flex-direction: column;
  gap: var(--spacing-md);

  .btn {
    width: 100%;
  }
}
</style>
