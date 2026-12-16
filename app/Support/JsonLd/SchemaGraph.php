<?php

namespace App\Support\JsonLd;

use App\Models\Doctor;

/**
 * Construye los nodos del grafo JSON-LD del sitio.
 *
 * Lee los fragmentos de resources/structured-data/ y los datos de
 * resources/js/data/ para componer el JSON-LD que se inyecta en las vistas.
 *
 * Los @id y las URLs son absolutos sobre BASE (dominio canónico), nunca sobre
 * config('app.url'), para que el grafo sea el mismo en local, tests y producción.
 */
class SchemaGraph
{
    public const BASE = 'https://hospitalhdr.com';

    protected static array $cache = [];

    /**
     * Envuelve los nodos en un único bloque @graph con un solo @context.
     * Serialización compacta: el grep de CI y SeoTest buscan '"@type":"Physician"'.
     */
    public static function compose(array $nodes): string
    {
        $nodes = array_values(array_filter($nodes));

        return json_encode(
            ['@context' => 'https://schema.org', '@graph' => $nodes],
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        );
    }

    public static function hospital(array $options = []): array
    {
        $hospital = self::data('structured-data/hospital.json');

        if (! empty($options['withPharmacy'])) {
            $hospital['department'] = [
                ['@id' => self::BASE.'/farmacia#farmacia'],
            ];
        }

        return $hospital;
    }

    public static function website(): array
    {
        return self::data('structured-data/site.json');
    }

    public static function pharmacy(): array
    {
        return self::data('structured-data/pharmacy.json');
    }

    public static function webpage(string $url, string $name, string $type = 'WebPage', ?string $description = null): array
    {
        $node = [
            '@type' => $type,
            '@id' => $url.'#webpage',
            'url' => $url,
            'name' => $name,
            'isPartOf' => ['@id' => self::BASE.'/#website'],
            'about' => ['@id' => self::BASE.'/#hospital'],
            'inLanguage' => 'es-MX',
        ];

        if ($description !== null && $description !== '') {
            $node['description'] = $description;
        }

        return $node;
    }

    public static function medicalWebPage(string $url, string $name, ?string $description, string $mainEntityId): array
    {
        $node = self::webpage($url, $name, 'MedicalWebPage', $description);
        $node['mainEntity'] = ['@id' => $mainEntityId];

        return $node;
    }

    /**
     * @param  array<int, array{name: string, url: string}>  $trail
     */
    public static function breadcrumb(array $trail): array
    {
        $last = end($trail);

        return [
            '@type' => 'BreadcrumbList',
            '@id' => $last['url'].'#breadcrumb',
            'itemListElement' => array_map(
                fn (array $item, int $index) => [
                    '@type' => 'ListItem',
                    'position' => $index + 1,
                    'name' => $item['name'],
                    'item' => $item['url'],
                ],
                array_values($trail),
                array_keys($trail)
            ),
        ];
    }

    public static function physician(Doctor $doctor): array
    {
        $hospital = self::hospital();
        $url = self::BASE.'/directorio-medico/'.$doctor->slug;

        $especialidad = $doctor->especialidad?->nombre;

        $node = [
            '@type' => 'Physician',
            '@id' => $url.'#physician',
            'name' => trim($doctor->nombre.' '.$doctor->apellido),
            'url' => $url,
            'image' => self::BASE.'/'.ltrim($doctor->imagen_perfil ?: 'images/nosotros/portada.jpg', '/'),
            'telephone' => $hospital['telephone'],
            'address' => ['@id' => self::BASE.'/#address'],
            'worksFor' => ['@id' => self::BASE.'/#hospital'],
        ];

        if ($especialidad !== null && $especialidad !== '') {
            $node['medicalSpecialty'] = self::medicalSpecialty($especialidad);
            $node['jobTitle'] = $especialidad;
        }

        return $node;
    }

    /**
     * Traduce la especialidad en español al enum MedicalSpecialty de schema.org.
     * Si el mapa no tiene equivalencia (null) se conserva el texto en español.
     *
     * @return string|array<int, string>
     */
    public static function medicalSpecialty(string $especialidad): string|array
    {
        $map = self::data('structured-data/specialty-map.json');

        return $map[$especialidad] ?? $especialidad;
    }

    /**
     * ItemList de los servicios de resources/js/data/servicios.json.
     * Devuelve [ItemList, MedicalProcedure, MedicalProcedure, ...].
     *
     * @return array<int, array>
     */
    public static function services(): array
    {
        $servicios = self::raw('js/data/servicios.json');

        $list = [];
        $items = [];

        foreach ($servicios as $index => $servicio) {
            $id = self::BASE.'/servicios#servicio-'.$servicio['id'];

            $items[] = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'item' => ['@id' => $id],
            ];

            $list[] = [
                '@type' => 'MedicalProcedure',
                '@id' => $id,
                'name' => $servicio['nombre'],
                'description' => $servicio['descripcion'],
                'url' => self::BASE.'/servicios',
            ];
        }

        return array_merge(
            [
                [
                    '@type' => 'ItemList',
                    '@id' => self::BASE.'/servicios#list',
                    'itemListElement' => $items,
                ],
            ],
            $list
        );
    }

    /**
     * Médicos canónicos (resources/js/data/doctores.json), proyectados a las
     * claves que usa directoryItemList.
     *
     * @return array<int, array{slug: string, nombre: string, apellido: string, grado_prefijo: string|null}>
     */
    public static function doctores(): array
    {
        return array_map(
            fn (array $doctor) => [
                'slug' => $doctor['slug'],
                'nombre' => $doctor['nombre'],
                'apellido' => $doctor['apellido'] ?? '',
                'grado_prefijo' => $doctor['gradoPrefijo'] ?? null,
            ],
            self::data('js/data/doctores.json')
        );
    }

    /**
     * ItemList del directorio médico (los 49 médicos con slug).
     * El item apunta a la URL de la página del médico.
     *
     * @param  array<int, array{slug: string, nombre: string, apellido: string, grado_prefijo?: string|null}>  $doctores
     */
    public static function directoryItemList(array $doctores): array
    {
        $items = [];

        foreach (array_values($doctores) as $index => $doctor) {
            $nombre = trim(
                ($doctor['grado_prefijo'] ?? '').' '.trim($doctor['nombre'].' '.$doctor['apellido'])
            );

            $items[] = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $nombre,
                'item' => self::BASE.'/directorio-medico/'.$doctor['slug'],
            ];
        }

        return [
            '@type' => 'ItemList',
            '@id' => self::BASE.'/directorio-medico#list',
            'itemListElement' => $items,
        ];
    }

    protected static function data(string $relativePath): array
    {
        return self::$cache[$relativePath] ??= self::raw($relativePath);
    }

    protected static function raw(string $relativePath): array
    {
        return json_decode(file_get_contents(resource_path($relativePath)), true, 512, JSON_THROW_ON_ERROR);
    }
}
