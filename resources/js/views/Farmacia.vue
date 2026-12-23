<script setup>
import ImageCarousel from '../components/ImageCarousel.vue'
import SectionHeader from '../components/SectionHeader.vue'

const slides = [
    {
        image: '/images/farmacia/medicamentos-septiembre/acciogen-5-ml.webp',
        alt: 'Acciogen 5 ml'
    },
    {
        image: '/images/farmacia/medicamentos-septiembre/chrisale-5-mg.webp',
        alt: 'Chrisale 5 mg'
    },
    {
        image: '/images/farmacia/medicamentos-septiembre/colsimb-250-mg.webp',
        alt: 'Colsimb 250 mg'
    },
    {
        image: '/images/farmacia/medicamentos-septiembre/ps-fosfosoda-5-ml.webp',
        alt: 'Ps Fosfosoda 5 ml'
    },
    {
        image: '/images/farmacia/medicamentos-septiembre/unival-5-ml.webp',
        alt: 'Unival 5 ml'
    }
]

</script>
<template>
    <section class="grid grid-cols-1 py-3 md:grid-cols-2 md:py-6 place-content-center place-items-center">
        <SectionHeader class="w-full md:col-span-2" eyebrow="Lucía del Hospital Dr. Raúl Hernández"
            title="Farmacia Lucía" level="h1" size="lg" align="center" eyebrow-color="text-plata-600"
            title-color="text-azul-600" />
        <article class="my-2 space-y-4 md:py-24 md:row-start-2 place-content-center place-items-center md:my-0">
            <p class="text-base md:text-lg text-plata-900">
                La <strong>Farmacia Lucía del Hospital Dr. Raúl Hernández</strong> forma parte de los servicios que
                integran la atención médica del hospital, con el propósito de facilitar a pacientes y familiares el
                acceso oportuno a los medicamentos e insumos requeridos durante su tratamiento. Su operación se
                encuentra respaldada por la normativa sanitaria vigente, ofreciendo un servicio alineado con los
                estándares establecidos para establecimientos farmacéuticos en el estado de Guanajuato.
            </p>
            <p class="text-base md:text-lg text-plata-900">
                De acuerdo con el <strong>Padrón Oficial de Farmacias de la Secretaría de Salud de Guanajuato,
                </strong> la Farmacia Lucía cuenta con licencia sanitaria vigente y está autorizada
                para la dispensación y manejo de medicamentos sujetos a regulación especial, incluyendo
                estupefacientes de la Fracción I, psicotrópicos de las Fracciones II y III, así como vacunas,
                toxoides, sueros de origen animal, antitoxinas y hemoderivados. Estas autorizaciones reflejan el
                cumplimiento de los requisitos sanitarios aplicables para la operación de una farmacia hospitalaria.
            </p>
            <p class="text-base md:text-lg text-plata-900">
                Como parte del Hospital Dr. Raúl Hernández, la farmacia contribuye a brindar continuidad en la
                atención médica, permitiendo que los pacientes puedan obtener los medicamentos prescritos dentro del
                mismo entorno hospitalario. Su integración con los servicios del hospital favorece una atención más
                eficiente y segura, respaldada por las disposiciones de las autoridades sanitarias competentes.
            </p>
        </article>
        <figure class="md:py-24 md:row-start-2 place-content-center place-items-center">
            <img src="/images/farmacia/farmacia-lucia-del-hospital-raul-hernadez.webp"
                alt="Farmacia Lucía del Hospital Dr. Raúl Hernández" class="w-full rounded-2xl" width="335" height="222"
                fetchpriority="high" decoding="async" loading="eager">
        </figure>
    </section>
    <ImageCarousel :slides="slides" eyebrow="Medicamentos y promociones de la Farmacia Lucía"
        heading="Medicamentos disponibles en Farmacia Lucía" region-label="Medicamentos disponibles en Farmacia Lucía"
        previous-label="Medicamento anterior" next-label="Siguiente medicamento"
        sidebar-class="justify-center md:h-5/6 md:gap-8" item-width-class="md:w-100" image-class="" />
</template>