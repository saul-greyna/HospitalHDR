<template>
    <section class="py-3 md:py-0 md:my-14 rounded-2xl bg-plata-100">
        <SectionHeader
            class="md:py-6"
            eyebrow="Directorio del Hospital"
            title="Directorio de médicos"
            level="h1"
            size="lg"
            align="center"
            eyebrow-color="text-plata-600"
            title-color="text-azul-600"
        />
        <form class="grid grid-cols-2 grid-rows-3 gap-3 mx-2 my-4 rounded-lg md:mx-17 md:grid-cols-6 md:grid-rows-1"
            @submit.prevent="buscarPorNombre">
            <select v-model="filtros.grado" aria-label="Selecciona la profesión" name="grado"
                class="md:min-w-50 transition-[background] duration-1000 ease-in-out open:bg-sexto text-tertiary md:text-base font-medium bg-plata-200 px-4 py-2 rounded-2xl text-center flex items-center justify-center text-sm">
                <option value="">Profesión</option>
                <option value="Doctor">Doctor</option>
                <option value="Doctora">Doctora</option>
                <option value="Licenciatura">Licenciatura</option>
            </select>
            <select v-model="filtros.especialidad" aria-label="Selecciona la especialidad" name="especialidad"
                class="md:min-w-50 transition-[background] duration-1000 ease-in-out open:bg-sexto text-tertiary md:text-base font-medium bg-plata-200 px-4 py-2 rounded-2xl text-center flex items-center justify-center text-sm">
                <option value="">Especialidades</option>
                <option value="Clínicas">Clínicas</option>
                <option value="Quirúrgicas">Quirúrgicas</option>
                <option value="Diagnóstico">Diagnóstico</option>
                <option value="Rehabilitación">Rehabilitación</option>
                <option value="Odontológicas">Odontológicas</option>
            </select>
            <select v-model="filtros.consultorio" aria-label="Selecciona el consultorio" name="consultorio"
                class="md:min-w-50 transition-[background] duration-1000 ease-in-out open:bg-sexto text-tertiary md:text-base font-medium bg-plata-200 px-4 py-2 rounded-2xl text-center flex items-center justify-center text-sm">
                <option value="">Consultorio</option>
                <option v-for="c in consultorios" :key="c" :value="c">{{ c }}</option>
            </select>
            <input v-model="nombreBusqueda" type="search" placeholder="Ingresa el nombre" aria-label="Buscar por Nombre"
                name="nombre"
                class="md:min-w-50 transition-[background] duration-1000 ease-in-out open:bg-azul-500  text-tertiary md:text-base font-medium bg-plata-200 px-4 py-2 rounded-2xl text-center flex items-center justify-center md:col-span-2 text-sm">
            <button type="submit"
                class="col-span-2 px-6 py-3 text-sm font-bold transition-all duration-500 ease-in-out transform bg-azul-500 rounded-2xl hover:animate-pulse md:col-start-6 md:text-base">
                Buscar
            </button>
        </form>
        <div class="flex items-center justify-between gap-4 mx-2">
            <span class="text-sm font-semibold md:mx-17 text-quinary">
                Medicos disponibles {{ doctoresFiltrados.length }}
                <span v-if="hayFiltrosActivos"> de {{ doctores.length }}</span>
            </span>
            <button v-if="hayFiltrosActivos" @click="limpiarFiltros"
                class="font-semibold transition-all duration-200 cursor-pointer hover:underline md:mx-17 text-secondary md:text-base">
                Limpiar filtros
            </button>
        </div>
        <ul class="grid grid-cols-1 gap-4 py-4 md:py-8 md:grid-cols-4 place-items-center">
            <li v-for="(doctor, index) in doctoresFiltrados" :key="doctor.id" class="text-left">
                <RouterLink :to="{ name: 'detalle', params: { slug: doctor.slug } }">
                    <figure class="transition cursor-pointer place-items-center bg-linear-to-t from-azul-400 via-azul-500 to-azul-400 rounded-2xl hover:scale-105">
                        <img :src="doctor.imagen" :alt="`${doctor.gradoPrefijo || ''} ${doctor.nombre || ''} ${doctor.apellido || ''}`"
                            class="rounded-2xl" width="288" height="370"
                            :loading="index < 4 ? 'eager' : 'lazy'"
                            :fetchpriority="index < 4 ? 'high' : undefined"
                            decoding="async">
                    </figure>
                </RouterLink>
                <div class="max-w-72 md:w-full">
                    <h2 class="my-2 text-xl font-semibold md:text-2xl">
                        {{ doctor.gradoPrefijo }} {{ doctor.alias || (doctor.nombre + ' ' + (doctor.apellido || '')) }}
                    </h2>
                    <p class="text-sm md:text-base">
                        {{ doctor.especialidad }}
                    </p>
                    <span>
                        Consultorio {{ doctor.consultorio || 'No disponible' }}
                    </span>
                </div>
            </li>
        </ul>

        <div class="mx-2 mt-8 mb-4 md:mx-17">
            <SectionHeader
                class="md:py-4"
                eyebrow="Atención continua"
                title="Médicos de guardia"
                level="h2"
                size="md"
                align="left"
                eyebrow-color="text-plata-600"
                title-color="text-azul-600"
            />
            <p class="mb-4 text-sm text-plata-700">Sección independiente del directorio general.</p>
            <ul class="grid grid-cols-1 gap-4 py-4 md:grid-cols-2 lg:grid-cols-3">
                <li v-for="g in medicosGuardia" :key="g.nombre" class="p-4 rounded-2xl bg-white shadow-sm border border-plata-200">
                    <h3 class="text-lg font-semibold text-azul-600">{{ g.nombre }}</h3>
                    <p class="text-sm text-plata-700">{{ g.especialidad }}</p>
                    <p v-if="g.consultorioRef" class="text-sm text-plata-600">Referencia consultorio: {{ String(g.consultorioRef).replace('.0','') }}</p>
                </li>
            </ul>
        </div>
    </section>
</template>

<script setup>
import { ref, computed, watch } from 'vue'
import { doctores } from '../data/doctores.js'
import medicosGuardia from '../data/medicos-guardia.json'
import { setSlugsFiltrados } from '../data/directorioState.js'
import SectionHeader from '../components/SectionHeader.vue'

const consultorios = [...new Set(doctores.map(d => d.consultorio).filter(Boolean))].sort()

const hayFiltrosActivos = computed(() => {
    return (
        filtros.value.grado ||
        filtros.value.especialidad ||
        filtros.value.consultorio ||
        filtros.value.nombre
    )
})

const nombreBusqueda = ref('')

const filtros = ref({
    grado: '',
    especialidad: '',
    consultorio: '',
    nombre: ''
})

const buscarPorNombre = () => {
    filtros.value.nombre = nombreBusqueda.value.trim()
}

watch(nombreBusqueda, (valor) => {
    if (!valor.trim()) {
        filtros.value.nombre = ''
    }
})

const limpiarFiltros = () => {
    filtros.value.grado = ''
    filtros.value.especialidad = ''
    filtros.value.consultorio = ''
    filtros.value.nombre = ''
    nombreBusqueda.value = ''
}

const doctoresFiltrados = computed(() => {
    return doctores.filter(doctor => {
        const grado =
            !filtros.value.grado ||
            doctor.grado === filtros.value.grado

        const especialidad =
            !filtros.value.especialidad ||
            doctor.especialidadCategoria === filtros.value.especialidad

        const consultorio =
            !filtros.value.consultorio ||
            doctor.consultorio === filtros.value.consultorio

        const nombre =
            !filtros.value.nombre ||
            `${doctor.gradoPrefijo || ''} ${doctor.nombre || ''} ${doctor.apellido || ''}`
                .toLowerCase()
                .includes(filtros.value.nombre.toLowerCase()) ||
            (doctor.alias || '')
                .toLowerCase()
                .includes(filtros.value.nombre.toLowerCase())

        return grado && especialidad && consultorio && nombre
    })
})

watch(doctoresFiltrados, (lista) => {
    setSlugsFiltrados(lista)
}, { immediate: true })
</script>