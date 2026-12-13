<script setup>
import { onUnmounted, ref, watch } from 'vue'
import { Link, router, usePage } from '@inertiajs/vue3'

const props = defineProps({ empleados: Object, filtros: Object })
const buscar = ref(props.filtros.buscar)

const page = usePage()
const mensaje = ref(null)
let temporizador

watch(() => page.props.flash, (flash) => {
  clearTimeout(temporizador)
  mensaje.value = flash?.success
  temporizador = setTimeout(() => (mensaje.value = null), 3000)
}, { immediate: true })

onUnmounted(() => clearTimeout(temporizador))

const filtrar = () => router.get('/empleados', {
  buscar: buscar.value,
  eliminados: props.filtros.eliminados ? 1 : undefined,
}, { preserveState: true })

const eliminar = (e) => {
  if (confirm(`¿Eliminar a ${e.nombre}?`)) router.delete(`/empleados/${e.idempleado}`)
}

const moneda = (n) => Number(n).toLocaleString('es-MX', { style: 'currency', currency: 'MXN' })
const fecha = (f) => f.split('-').reverse().join('/')

const columnas = ['ID', 'Nombre', 'Primer Apellido', 'Segundo Apellido', 'Email', 'Cargo', 'Salario', 'Contratación', 'Foto', 'Acciones']
const redondo = 'inline-flex h-8 w-8 cursor-pointer items-center justify-center rounded-full bg-neutral-900 text-white hover:bg-neutral-700'
</script>

<template>

    <header class="bg-[#0070bb] py-4 text-center text-xl font-bold text-white shadow-md">
      Gestión de Empleados
    </header>
  <div class="min-h-screen bg-white text-sm text-slate-800">
    <main class="px-4 py-4 sm:px-12">
      <div class="flex flex-wrap items-center justify-between gap-3">
        <form class="flex gap-2" @submit.prevent="filtrar">
          <input v-model="buscar" placeholder="Buscar por nombre o cargo"
            class="w-80 rounded border border-slate-300 px-4 py-2 focus:border-[#0070bb] focus:outline-none" />
          <button class="cursor-pointer rounded bg-[#0070bb] px-5 py-2 font-medium text-white hover:bg-[#005f9e]">
            Buscar
          </button>
        </form>
        <Link href="/empleados/create" class="rounded bg-[#ffc81e] px-11 py-2.5 font-medium uppercase shadow hover:bg-[#f0b90b]">
          Crear empleado
        </Link>
      </div>

      <p v-if="mensaje" class="mt-4 rounded border border-green-200 bg-green-50 p-3 text-green-800">
        {{ mensaje }}
      </p>

      <div class="mt-10 mb-2 flex items-end justify-between">
        <h1 class="text-lg font-bold">{{ filtros.eliminados ? 'Empleados deshabilitados' : 'Empleados' }}</h1>
<Link :href="filtros.eliminados ? '/empleados' : '/empleados?eliminados=1'"
  class="cursor-pointer rounded bg-[#0070bb] px-5 py-2 font-medium text-white hover:bg-[#005f9e]">
  {{ filtros.eliminados ? 'Ver activos' : 'Ver deshabilitados' }}
</Link>
      </div>

      <div class="overflow-x-auto rounded-lg border border-slate-200">
        <table class="w-full text-left">
          <thead class="bg-[#0070bb] text-white">
            <tr>
              <th v-for="t in columnas" :key="t" class="px-3 py-3">{{ t }}</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-200">
            <tr v-for="e in empleados.data" :key="e.idempleado" class="hover:bg-slate-50">
              <td class="px-3 py-3">{{ e.idempleado }}</td>
              <td class="px-3 py-3">{{ e.nombre }}</td>
              <td class="px-3 py-3">{{ e.primer_apellido }}</td>
              <td class="px-3 py-3">{{ e.segundo_apellido }}</td>
              <td class="px-3 py-3">{{ e.email }}</td>
              <td class="px-3 py-3">{{ e.cargo.nombre_cargo }}</td>
              <td class="px-3 py-3">{{ moneda(e.nivel.salario) }}</td>
              <td class="px-3 py-3">{{ fecha(e.fecha_contratacion) }}</td>
              <td class="px-3 py-3">
                <a v-if="e.foto" :href="`/storage/${e.foto}`" target="_blank" title="Ver foto">
                  <img :src="`/storage/${e.foto}`" :alt="`Foto de ${e.nombre}`" class="h-8 w-8 rounded-full object-cover" />
                </a>
                <span v-else class="text-slate-400">—</span>
              </td>
              <td class="whitespace-nowrap px-3 py-3">
                <span v-if="filtros.eliminados" class="text-slate-400">Deshabilitado</span>
                <div v-else class="flex gap-1">
                  <Link :href="`/empleados/${e.idempleado}/edit`" :class="redondo" title="Editar" aria-label="Editar">✎</Link>
                  <button :class="redondo" title="Eliminar" aria-label="Eliminar" @click="eliminar(e)">✕</button>
                </div>
              </td>
            </tr>
            <tr v-if="!empleados.data.length">
              <td :colspan="columnas.length" class="p-8 text-center text-slate-500">No hay empleados.</td>
            </tr>
          </tbody>
        </table>
      </div>

      <footer class="mt-4 flex flex-wrap items-center justify-between gap-3">
        <span>Mostrando {{ empleados.from ?? 0 }} - {{ empleados.to ?? 0 }} de {{ empleados.total }} resultados</span>

        <nav class="flex items-center gap-1">
          <template v-for="(l, i) in empleados.links" :key="i">
            <component :is="l.url ? Link : 'span'" :href="l.url || undefined"
              class="inline-flex h-8 min-w-8 items-center justify-center rounded-full px-2"
              :class="[l.active ? 'bg-[#0070bb] text-white' : 'text-[#0070bb]', !l.url && 'opacity-40']">
              {{ i === 0 ? '‹' : i === empleados.links.length - 1 ? '›' : l.label }}
            </component>
          </template>
        </nav>
      </footer>
    </main>
  </div>
</template>