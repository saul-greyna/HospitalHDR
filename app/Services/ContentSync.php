<?php

namespace App\Services;

use App\Models\CategoriaEspecialidad;
use App\Models\Doctor;
use App\Models\Especialidad;
use App\Models\Estudio;
use App\Models\Servicio;
use RuntimeException;

/**
 * Sincroniza la BD con los datos canónicos del frontend.
 *
 * Fuente única de verdad: resources/js/data/doctores.json y servicios.json.
 * La UI y el prerender leen esos JSON; PHP los replica aquí para que el SEO
 * servidor (sitemap, DoctorPageController, JSON-LD) derive de los mismos datos.
 */
class ContentSync
{
    /**
     * @return array<string,int> contadores por entidad
     */
    public function sync(): array
    {
        $doctores = $this->readJson('resources/js/data/doctores.json');
        $servicios = $this->readJson('resources/js/data/servicios.json');

        $counts = [
            'categorias' => 0,
            'especialidades' => 0,
            'doctores' => 0,
            'servicios' => 0,
            'estudios' => 0,
        ];

        foreach ($doctores as $doctor) {
            $categoriaId = null;
            if (! empty($doctor['especialidadCategoria'])) {
                $categoria = CategoriaEspecialidad::firstOrCreate(
                    ['nombre' => $doctor['especialidadCategoria']]
                );
                $categoriaId = $categoria->id;
                $counts['categorias']++;
            }

            $especialidadId = null;
            if (! empty($doctor['especialidad']) && $categoriaId !== null) {
                $especialidad = Especialidad::updateOrCreate(
                    ['nombre' => $doctor['especialidad']],
                    ['categoria_id' => $categoriaId]
                );
                $especialidadId = $especialidad->id;
                $counts['especialidades']++;
            }

            Doctor::updateOrCreate(
                ['slug' => $doctor['slug']],
                [
                    'nombre' => $doctor['nombre'],
                    'apellido' => $doctor['apellido'] ?? null,
                    'grado' => $doctor['grado'] ?? null,
                    'grado_prefijo' => $doctor['gradoPrefijo'] ?? null,
                    'alias' => $doctor['alias'] ?? null,
                    'consultorio' => $doctor['consultorio'] ?? null,
                    'area' => $doctor['area'] ?? null,
                    'costo_consulta' => $doctor['costoConsulta'] ?? null,
                    'telefono' => $doctor['telefono'] ?? null,
                    'imagen' => $doctor['imagen'] ?? null,
                    'imagen_perfil' => $doctor['imagenPerfil'] ?? null,
                    'especialidad_id' => $especialidadId,
                ]
            );

            $counts['doctores']++;
        }

        foreach ($servicios as $servicio) {
            $servicioModel = Servicio::updateOrCreate(
                ['id' => $servicio['id']],
                [
                    'nombre' => $servicio['nombre'],
                    'precio' => $servicio['precio'],
                    'imagen' => $servicio['imagen'] ?? null,
                    'descripcion' => $servicio['descripcion'] ?? null,
                ]
            );

            $estudioIds = [];
            foreach ($servicio['estudios'] ?? [] as $nombre) {
                $estudio = Estudio::firstOrCreate(['nombre' => $nombre]);
                $estudioIds[] = $estudio->id;
                $counts['estudios']++;
            }

            $servicioModel->estudios()->sync($estudioIds);

            $counts['servicios']++;
        }

        return $counts;
    }

    protected function readJson(string $relative): array
    {
        $path = base_path($relative);

        if (! is_file($path)) {
            throw new RuntimeException("No existe la fuente canónica: {$path}");
        }

        $data = json_decode((string) file_get_contents($path), true);

        if (! is_array($data)) {
            throw new RuntimeException("JSON canónico inválido en {$path}: " . json_last_error_msg());
        }

        return $data;
    }
}