<?php

namespace App\Filament\Support;

use App\Models\Estudiante;
use App\Models\Persona;
use App\Models\Profesor;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CredencialesGenerator
{
    /**
     * Genera credenciales para estudiantes sin usuario.
     * Devuelve ['generados' => int, 'ya_registrados' => int, 'response' => StreamedResponse|null].
     */
    public static function paraEstudiantes(Collection $estudiantes): array
    {
        $estudiantes->loadMissing('persona');

        $filas        = [];
        $yaRegistrados = 0;

        foreach ($estudiantes as $estudiante) {
            $persona = $estudiante->persona;

            if ($persona === null || blank($persona->email)) {
                continue;
            }

            if (User::where('email', $persona->email)->exists()) {
                $yaRegistrados++;
                continue;
            }

            $password = static::generarPassword();

            $user = DB::transaction(static function () use ($persona, $password, $estudiante): User {
                $user = User::create([
                    'name'       => static::nombreCompleto($persona),
                    'email'      => $persona->email,
                    'password'   => Hash::make($password),
                    'persona_id' => $persona->id,
                ]);

                $role = Role::where('name', 'Estudiante')->first();
                if ($role !== null) {
                    $user->assignRole($role);
                }

                return $user;
            });

            $filas[] = [
                'nombre'    => $persona->nombre,
                'apellido'  => $persona->apellido,
                'ci'        => $persona->ci,
                'codigo'    => $estudiante->codigo,
                'email'     => $user->email,
                'password'  => $password,
            ];
        }

        usort($filas, static fn ($a, $b) => strcmp($a['apellido'], $b['apellido']));

        $response = null;

        if (count($filas) > 0) {
            $response = response()->streamDownload(
                static function () use ($filas): void {
                    $output = fopen('php://output', 'wb');

                    fputcsv($output, ['Nombre', 'Apellido', 'C.I.', 'Código Estudiante', 'Email / Usuario', 'Contraseña']);

                    foreach ($filas as $fila) {
                        fputcsv($output, array_values($fila));
                    }

                    fclose($output);
                },
                'credenciales-estudiantes-' . now()->format('Ymd-His') . '.csv',
                ['Content-Type' => 'text/csv; charset=UTF-8'],
            );
        }

        return [
            'generados'      => count($filas),
            'ya_registrados' => $yaRegistrados,
            'response'       => $response,
        ];
    }

    /**
     * Genera credenciales para profesores sin usuario.
     * Devuelve ['generados' => int, 'ya_registrados' => int, 'response' => StreamedResponse|null].
     */
    public static function paraProfesores(Collection $profesores): array
    {
        $profesores->loadMissing('persona');

        $filas        = [];
        $yaRegistrados = 0;

        foreach ($profesores as $profesor) {
            $persona = $profesor->persona;

            if ($persona === null || blank($persona->email)) {
                continue;
            }

            if (User::where('email', $persona->email)->exists()) {
                $yaRegistrados++;
                continue;
            }

            $password = static::generarPassword();

            $user = DB::transaction(static function () use ($persona, $password): User {
                $user = User::create([
                    'name'       => static::nombreCompleto($persona),
                    'email'      => $persona->email,
                    'password'   => Hash::make($password),
                    'persona_id' => $persona->id,
                ]);

                $role = Role::where('name', 'Profesor')->first();
                if ($role !== null) {
                    $user->assignRole($role);
                }

                return $user;
            });

            $filas[] = [
                'nombre'       => $persona->nombre,
                'apellido'     => $persona->apellido,
                'ci'           => $persona->ci,
                'titulo'       => $profesor->titulo ?? '',
                'especialidad' => $profesor->especialidad ?? '',
                'email'        => $user->email,
                'password'     => $password,
            ];
        }

        usort($filas, static fn ($a, $b) => strcmp($a['apellido'], $b['apellido']));

        $response = null;

        if (count($filas) > 0) {
            $response = response()->streamDownload(
                static function () use ($filas): void {
                    $output = fopen('php://output', 'wb');

                    fputcsv($output, ['Nombre', 'Apellido', 'C.I.', 'Título', 'Especialidad', 'Email / Usuario', 'Contraseña']);

                    foreach ($filas as $fila) {
                        fputcsv($output, array_values($fila));
                    }

                    fclose($output);
                },
                'credenciales-profesores-' . now()->format('Ymd-His') . '.csv',
                ['Content-Type' => 'text/csv; charset=UTF-8'],
            );
        }

        return [
            'generados'      => count($filas),
            'ya_registrados' => $yaRegistrados,
            'response'       => $response,
        ];
    }

    public static function generarPassword(): string
    {
        $letras = 'ABCDEFGHJKLMNPQRSTUVWXYZ';
        $parte  = '';

        for ($i = 0; $i < 4; $i++) {
            $parte .= $letras[random_int(0, strlen($letras) - 1)];
        }

        return $parte . str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);
    }

    protected static function nombreCompleto(Persona $persona): string
    {
        return trim($persona->nombre . ' ' . $persona->apellido);
    }
}
