<script setup>
import { ref } from 'vue'
import { Link, useForm } from '@inertiajs/vue3'
import Campo from '../../Components/Campo.vue'

const props = defineProps({ empleado: Object, cargos: Array, niveles: Array })
const e = props.empleado

const form = useForm({
  nombre: e?.nombre ?? '',
  primer_apellido: e?.primer_apellido ?? '',
  segundo_apellido: e?.segundo_apellido ?? '',
  email: e?.email ?? '',
  idcargo: e?.idcargo ?? '',
  idnivel: e?.idnivel ?? '',
  fecha_contratacion: e?.fecha_contratacion ?? '',
  foto: null,
})

const vista = ref(e?.foto ? `/storage/${e.foto}` : null)
const elegirFoto = (evento) => {
  form.foto = evento.target.files[0] ?? null
  vista.value = form.foto ? URL.createObjectURL(form.foto) : (e?.foto ? `/storage/${e.foto}` : null)
}

const validar = () => {
  form.clearErrors()
  const errores = {}
  for (const [campo, valor] of Object.entries(form.data())) {
    if (campo !== 'foto' && !String(valor).trim()) errores[campo] = 'Este campo es obligatorio.'
  }
  if (form.email && !/^\S+@\S+\.\S+$/.test(form.email)) errores.email = 'Escribe un correo válido.'
  if (form.foto && !['image/jpeg', 'image/png', 'image/webp'].includes(form.foto.type)) {
    errores.foto = 'Usa una imagen JPG, PNG o WEBP.'
  } else if (form.foto && form.foto.size > 2 * 1024 * 1024) {
    errores.foto = 'La foto no debe pesar más de 2 MB.'
  }
  form.setError(errores)
  return !Object.keys(errores).length
}

const guardar = () => {
  if (!validar()) return
  if (!e) return form.post('/empleados')
  form.transform((d) => ({ ...d, _method: 'put' })).post(`/empleados/${e.idempleado}`)
}

const control = 'mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none'
</script>

<template>
  <div class="min-h-screen bg-slate-100 p-4 text-slate-800 sm:p-8">
    <form novalidate class="mx-auto max-w-2xl rounded-xl bg-white p-6 shadow" @submit.prevent="guardar">
      <h1 class="mb-6 text-2xl font-bold">{{ e ? 'Editar' : 'Nuevo' }} empleado</h1>

      <div class="grid gap-4 sm:grid-cols-2">
        <Campo etiqueta="Nombre(s)" :error="form.errors.nombre"><input v-model="form.nombre" :class="control" /></Campo>
        <Campo etiqueta="Primer apellido" :error="form.errors.primer_apellido"><input v-model="form.primer_apellido" :class="control" /></Campo>
        <Campo etiqueta="Segundo apellido" :error="form.errors.segundo_apellido"><input v-model="form.segundo_apellido" :class="control" /></Campo>
        <Campo etiqueta="Email" :error="form.errors.email"><input v-model="form.email" type="email" :class="control" /></Campo>

        <Campo etiqueta="Cargo" :error="form.errors.idcargo">
          <select v-model="form.idcargo" :class="control">
            <option value="" disabled>Selecciona</option>
            <option v-for="c in cargos" :key="c.idcargo" :value="c.idcargo">{{ c.nombre_cargo }}</option>
          </select>
        </Campo>

        <Campo etiqueta="Nivel" :error="form.errors.idnivel">
          <select v-model="form.idnivel" :class="control">
            <option value="" disabled>Selecciona</option>
            <option v-for="n in niveles" :key="n.idnivel" :value="n.idnivel">Nivel {{ n.idnivel }} (${{ n.salario }})</option>
          </select>
        </Campo>

        <Campo etiqueta="Fecha de contratación" :error="form.errors.fecha_contratacion">
          <input v-model="form.fecha_contratacion" type="date" :class="control" />
        </Campo>

        <Campo etiqueta="Foto (opcional, máx. 2 MB)" :error="form.errors.foto">
          <input type="file" accept="image/jpeg,image/png,image/webp" :class="control" @change="elegirFoto" />
        </Campo>
      </div>

      <img v-if="vista" :src="vista" alt="Vista previa" class="mt-4 h-24 w-24 rounded-full object-cover" />

      <div class="mt-6 flex justify-end gap-3">
        <Link href="/empleados" class="rounded-lg border border-slate-300 px-4 py-2 hover:bg-slate-50">Cancelar</Link>
        <button :disabled="form.processing" class="cursor-pointer rounded-lg bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700 disabled:opacity-50">
          Guardar
        </button>
      </div>
    </form>
  </div>
</template>