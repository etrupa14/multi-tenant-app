// https://nuxt.com/docs/api/configuration/nuxt-config
export default defineNuxtConfig({
  compatibilityDate: '2024-04-03',
  devtools: { enabled: true },

  modules: ['@pinia/nuxt', '@nuxtjs/tailwindcss'],

  components: [
    {
      path: '~/components',
      pathPrefix: false,
    },
  ],

  runtimeConfig: {
    public: {
      apiUrl: process.env.NUXT_PUBLIC_API_URL || 'http://cpras.engine.com:8000',
    },
  },

  vite: {
    server: {
      host: '0.0.0.0',
      port: 3000,
      allowedHosts: ['cpras.app.com', 'localhost'],
      watch: {
        usePolling: true,
      },
      hmr: {
        clientPort: 3000,
      },
    },
  },

  devServer: {
    host: '0.0.0.0',
    port: 3000,
  },
})
