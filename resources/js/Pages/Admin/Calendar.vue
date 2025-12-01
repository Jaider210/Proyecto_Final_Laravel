<template>
  <div class="min-h-screen bg-slate-50 flex flex-col">
    <header class="bg-sky-700 text-white">
      <div class="max-w-5xl mx-auto px-4 py-4 flex items-center justify-between">
        <div>
          <h1 class="text-xl font-bold tracking-tight">Panel administrativo</h1>
          <p class="text-xs text-sky-100">
            Calendario semanal · {{ doctor.name }}
          </p>
        </div>
        <div class="flex items-center gap-2">
          <a
            href="/home"
            class="text-xs bg-sky-600 hover:bg-sky-500 px-3 py-1 rounded-md border border-sky-400"
          >
            Resumen
          </a>
          <a
            href="/admin/appointments"
            class="text-xs bg-sky-600 hover:bg-sky-500 px-3 py-1 rounded-md border border-sky-400"
          >
            Gestión de citas
          </a>
        </div>
      </div>
    </header>

    <main class="flex-1 max-w-5xl mx-auto px-4 py-8">
      <h2 class="text-2xl font-semibold text-slate-900 mb-4">
        Calendario semanal del médico
      </h2>

      <!-- Filtro de médico -->
      <div class="bg-white border border-slate-200 rounded-lg shadow-sm p-4 mb-6">
        <div class="flex flex-wrap items-center gap-4">
          <div>
            <label class="block text-xs font-medium mb-1 text-slate-600">
              Médico
            </label>
            <select
              v-model="localDoctorSlug"
              @change="changeDoctor"
              class="border border-slate-300 rounded px-2 py-1 text-sm focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-sky-500"
            >
              <option
                v-for="doc in doctors"
                :key="doc.id"
                :value="doc.slug"
              >
                {{ doc.name }}
              </option>
            </select>
          </div>
          <p class="text-xs text-slate-500">
            El calendario muestra citas <span class="font-semibold">pendientes</span> y
            <span class="font-semibold">confirmadas</span> para la semana seleccionada.
          </p>
        </div>
      </div>

      <!-- Calendario -->
      <section class="bg-white border border-slate-200 rounded-lg shadow-sm p-4">
        <div class="flex items-center justify-between mb-3">
          <h3 class="font-semibold text-lg text-slate-900">
            Agenda semanal · {{ doctor.name }}
          </h3>
          <div class="flex flex-wrap gap-3 text-xs text-slate-600">
            <span class="flex items-center gap-1">
              <span class="inline-block w-3 h-3 rounded bg-amber-300 border border-amber-500"></span>
              Pendiente
            </span>
            <span class="flex items-center gap-1">
              <span class="inline-block w-3 h-3 rounded bg-emerald-300 border border-emerald-500"></span>
              Confirmada
            </span>
          </div>
        </div>

        <div class="relative rounded-md border border-slate-200 overflow-hidden bg-slate-50">
          <vue-cal
            :time="true"
            :events="events"
            default-view="week"
            style="height: 520px;"
            :disable-views="['years', 'year', 'month', 'day']"
            locale="es"
            :on-event-click="onEventClick"
          />
        </div>
      </section>
    </main>

    <footer class="bg-sky-700">
      <div class="max-w-5xl mx-auto px-4 py-3 flex items-center justify-between text-xs text-sky-100">
        <span>© Hospital Cardio IPS 2025 · Calendario administrativo</span>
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
import VueCal from 'vue-cal'
import 'vue-cal/dist/vuecal.css'
import { computed, ref } from 'vue'
import { router } from '@inertiajs/vue3'

const props = defineProps({
  doctor: Object,
  doctors: Array,
  appointments: Array,
  filters: Object
})

const localDoctorSlug = ref(props.filters?.doctor_slug || props.doctor.slug)

// Construir eventos a partir de las citas (pending / confirmed)
const events = computed(() =>
  (props.appointments || []).map(a => {
    const start = new Date(a.start_time.replace(' ', 'T'))
    const end = new Date(a.end_time.replace(' ', 'T'))

    const isPending = a.status === 'pending'

    return {
      start,
      end,
      title: a.patient_name,
      class: isPending ? 'event-pending' : 'event-confirmed',
      content: `${a.patient_name} · ${a.status}`
    }
  })
)

function changeDoctor() {
  router.get(
    route('admin.calendar'),
    { doctor_slug: localDoctorSlug.value },
    { preserveState: true, replace: true }
  )
}

function onEventClick(event) {
  // Espacio para futura funcionalidad (modal, navegación, etc.)
}
</script>
