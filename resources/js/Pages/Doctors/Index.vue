<template>
  <div class="min-h-screen bg-slate-50 flex flex-col">
    <header class="bg-sky-700 text-white">
      <div class="max-w-5xl mx-auto px-4 py-4 flex items-center justify-between">
        <div>
          <h1 class="text-xl font-bold tracking-tight">Hospital Cardio IPS</h1>
          <p class="text-xs text-sky-100">
            Plataforma de agendamiento de citas de cardiología
          </p>
        </div>

        <div class="flex items-center gap-4">
          <div class="hidden sm:block text-xs text-sky-100 text-right">
            Línea de atención: 01 8000 123 456 ·
            <a
              href="mailto:cardiologia@hospitalcardio.com"
              class="underline hover:text-white"
            >
              cardiologia@hospitalcardio.com
            </a>
          </div>

          <!-- Botón acceso admin -->
          <a
            href="/home"
            class="text-xs bg-sky-600 hover:bg-sky-500 px-3 py-1 rounded-md border border-sky-300 whitespace-nowrap"
          >
            Acceso administrativo
          </a>
        </div>
      </div>
    </header>

    <main class="flex-1 max-w-5xl mx-auto px-4 py-8">
      <h2 class="text-2xl font-semibold text-slate-900 mb-2">
        Especialistas en Cardiología
      </h2>
      <p class="text-sm text-slate-600 mb-6">
        Selecciona un especialista para consultar su agenda semanal y solicitar una cita.
      </p>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <article
          v-for="doctor in doctors"
          :key="doctor.id"
          class="bg-white border border-slate-200 rounded-lg shadow-sm hover:shadow-md transition-shadow"
        >
          <div class="p-4">
            <h3 class="font-semibold text-lg text-slate-900 mb-1">
              {{ doctor.name }}
            </h3>
            <p class="mb-2 text-sm text-slate-600 line-clamp-3">
              {{ doctor.profile }}
            </p>
            <p class="mb-1 text-xs text-slate-500">
              <span class="font-semibold">Correo:</span> {{ doctor.email }}
            </p>
          </div>
          <div class="px-4 pb-4">
            <a
              :href="`/doctors/${doctor.slug}`"
              class="inline-flex items-center justify-center w-full bg-sky-600 hover:bg-sky-700 text-white text-sm font-medium px-3 py-2 rounded-md transition-colors"
            >
              Ver agenda semanal
            </a>
          </div>
        </article>
      </div>
    </main>

    <footer class="bg-sky-700">
      <div class="max-w-5xl mx-auto px-4 py-3 flex items-center justify-between text-xs text-sky-100">
        <span>© Hospital Cardio IPS 2025</span>
        <div class="flex items-center gap-4">
          <a href="#" class="hover:text-white">Blog</a>
          <a href="#" class="hover:text-white">Facebook</a>
          <a href="#" class="hover:text-white">Instagram</a>
          <a href="#" class="hover:text-white">YouTube</a>
          <a href="#" class="hover:text-white">App</a>
        </div>
      </div>
    </footer>
  </div>
</template>

<script setup>
const props = defineProps({
  doctors: Array,
})
</script>
