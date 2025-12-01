<template>
  <div class="min-h-screen bg-slate-50 flex flex-col">
    <header class="bg-sky-700 text-white">
      <div class="max-w-5xl mx-auto px-4 py-4 flex items-center justify-between">
        <div>
          <h1 class="text-xl font-bold tracking-tight">Panel administrativo</h1>
          <p class="text-xs text-sky-100">Resumen general · Hospital Cardio IPS</p>
        </div>
        <div class="flex items-center gap-2">
          <a
            href="/admin/calendar"
            class="text-xs bg-sky-600 hover:bg-sky-500 px-3 py-1 rounded-md border border-sky-300"
          >
            Ver calendario admin
          </a>
          <a
            href="/admin/appointments"
            class="text-xs bg-sky-600 hover:bg-sky-500 px-3 py-1 rounded-md border border-sky-400"
          >
            Ir a gestión de citas
          </a>
        </div>
      </div>
    </header>

    <main class="flex-1 max-w-5xl mx-auto px-4 py-8">
      <h2 class="text-2xl font-semibold text-slate-900 mb-4">Resumen de citas</h2>

      <!-- Filtro por médico -->
      <div class="bg-white border border-slate-200 rounded-lg shadow-sm p-4 mb-6">
        <div class="flex items-center gap-4">
          <div>
            <label class="block text-xs font-medium mb-1 text-slate-600">Médico</label>
            <select
              v-model="localDoctorId"
              @change="applyFilter"
              class="border border-slate-300 rounded px-2 py-1 text-sm focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-sky-500"
            >
              <option value="">Todos</option>
              <option
                v-for="doc in doctors"
                :key="doc.id"
                :value="doc.id"
              >
                {{ doc.name }}
              </option>
            </select>
          </div>
        </div>
      </div>

      <!-- Tarjetas -->
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
        <div class="bg-white border border-slate-200 rounded-lg shadow-sm p-4">
          <p class="text-xs font-medium text-slate-500 mb-1">Citas pendientes</p>
          <p class="text-3xl font-bold text-amber-600">
            {{ pending_count }}
          </p>
          <p class="text-xs text-slate-500 mt-1">
            Solicitudes que aún requieren aprobación.
          </p>
        </div>

        <div class="bg-white border border-slate-200 rounded-lg shadow-sm p-4">
          <p class="text-xs font-medium text-slate-500 mb-1">Próximas confirmadas</p>
          <p class="text-3xl font-bold text-emerald-600">
            {{ next_confirmed.length }}
          </p>
          <p class="text-xs text-slate-500 mt-1">
            Próximas 5 citas confirmadas a partir de hoy.
          </p>
        </div>
      </div>

      <!-- Tabla de próximas confirmadas -->
      <section class="bg-white border border-slate-200 rounded-lg shadow-sm overflow-hidden">
        <div class="px-4 py-3 border-b border-slate-200">
          <h3 class="text-sm font-semibold text-slate-800">
            Próximas citas confirmadas
          </h3>
        </div>

        <table class="w-full text-sm border-collapse">
          <thead class="bg-slate-100">
            <tr>
              <th class="border border-slate-200 px-3 py-2 text-left text-xs font-semibold text-slate-700">
                Paciente
              </th>
              <th class="border border-slate-200 px-3 py-2 text-left text-xs font-semibold text-slate-700">
                Médico
              </th>
              <th class="border border-slate-200 px-3 py-2 text-left text-xs font-semibold text-slate-700">
                Inicio
              </th>
              <th class="border border-slate-200 px-3 py-2 text-left text-xs font-semibold text-slate-700">
                Estado
              </th>
            </tr>
          </thead>
          <tbody>
            <tr
              v-for="appt in next_confirmed"
              :key="appt.id"
              class="hover:bg-slate-50"
            >
              <td class="border border-slate-200 px-3 py-2">
                {{ appt.patient_name }}
              </td>
              <td class="border border-slate-200 px-3 py-2 text-slate-600">
                {{ appt.doctor?.name }}
              </td>
              <td class="border border-slate-200 px-3 py-2 text-slate-600">
                {{ formatDate(appt.start_time) }}
              </td>
              <td class="border border-slate-200 px-3 py-2">
                <span class="bg-emerald-100 text-emerald-800 px-2 py-0.5 rounded-full text-xs font-semibold">
                  Confirmada
                </span>
              </td>
            </tr>

            <tr v-if="next_confirmed.length === 0">
              <td
                colspan="4"
                class="border border-slate-200 px-3 py-6 text-center text-slate-500 text-sm"
              >
                No hay citas confirmadas próximas para el filtro seleccionado.
              </td>
            </tr>
          </tbody>
        </table>
      </section>
    </main>

    <footer class="bg-sky-700">
      <div class="max-w-5xl mx-auto px-4 py-3 flex items-center justify-between text-xs text-sky-100">
        <span>© Hospital Cardio IPS 2025 · Panel administrativo</span>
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
import { ref } from 'vue'
import { router } from '@inertiajs/vue3'

const props = defineProps({
  pending_count: Number,
  next_confirmed: Array,
  doctors: Array,
  filters: Object
})

const localDoctorId = ref(props.filters?.doctor_id || '')

function applyFilter() {
  router.get(
    route('home'),
    {
      doctor_id: localDoctorId.value || undefined
    },
    {
      preserveState: true,
      replace: true
    }
  )
}

function formatDate(value) {
  if (!value) return ''
  return value.replace('T', ' ')
}
</script>
