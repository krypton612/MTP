<?php

namespace Database\Seeders;

use App\Models\Anio;
use App\Models\Aula;
use App\Models\Calificacion;
use App\Models\Carrera;
use App\Models\Colegio;
use App\Models\Curso;
use App\Models\CursoPlan;
use App\Models\Estado;
use App\Models\Estudiante;
use App\Models\Grupo;
use App\Models\GrupoAula;
use App\Models\InscripcionProduccion;
use App\Models\Periodo;
use App\Models\PeriodosEvaluacion;
use App\Models\Persona;
use App\Models\PlanCurricular;
use App\Models\Preinscripcion;
use App\Models\Profesor;
use App\Models\ProfesorGrupo;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class SistemaBaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Roles ──────────────────────────────────────────────────────────
        $roleSuperAdmin  = Role::firstOrCreate(['name' => 'super_admin',  'guard_name' => 'web']);
        $roleProfesor    = Role::firstOrCreate(['name' => 'Profesor',     'guard_name' => 'web']);
        $roleEstudiante  = Role::firstOrCreate(['name' => 'Estudiante',   'guard_name' => 'web']);

        // ── Colegio ────────────────────────────────────────────────────────
        $colegio = Colegio::firstOrCreate(
            ['nombre' => 'Colegio Técnico MTP'],
            [
                'direccion' => 'Av. Principal 123, La Paz',
                'telefono'  => '2-2222222',
                'email'     => 'info@mtp.edu.bo',
            ]
        );

        // ── Estados ────────────────────────────────────────────────────────
        $estadosData = [
            ['nombre' => 'Activo',      'tipo' => 'estudiante', 'color' => 'success', 'icono' => 'heroicon-o-check-circle'],
            ['nombre' => 'Inactivo',    'tipo' => 'estudiante', 'color' => 'danger',  'icono' => 'heroicon-o-x-circle'],
            ['nombre' => 'Egresado',    'tipo' => 'estudiante', 'color' => 'info',    'icono' => 'heroicon-o-academic-cap'],
            ['nombre' => 'Activo',      'tipo' => 'profesor',   'color' => 'success', 'icono' => 'heroicon-o-check-circle'],
            ['nombre' => 'Inactivo',    'tipo' => 'profesor',   'color' => 'danger',  'icono' => 'heroicon-o-x-circle'],
            ['nombre' => 'Inscrito',    'tipo' => 'inscripcion','color' => 'success', 'icono' => 'heroicon-o-clipboard-document-check'],
            ['nombre' => 'Retirado',    'tipo' => 'inscripcion','color' => 'warning', 'icono' => 'heroicon-o-arrow-left-circle'],
            ['nombre' => 'Aprobado',    'tipo' => 'inscripcion','color' => 'success', 'icono' => 'heroicon-o-check-badge'],
            ['nombre' => 'Reprobado',   'tipo' => 'inscripcion','color' => 'danger',  'icono' => 'heroicon-o-x-mark'],
            ['nombre' => 'Abierto',     'tipo' => 'grupo',      'color' => 'info',    'icono' => 'heroicon-o-lock-open'],
            ['nombre' => 'En Curso',    'tipo' => 'grupo',      'color' => 'success', 'icono' => 'heroicon-o-play-circle'],
            ['nombre' => 'Cerrado',     'tipo' => 'grupo',      'color' => 'warning', 'icono' => 'heroicon-o-lock-closed'],
            ['nombre' => 'Finalizado',  'tipo' => 'grupo',      'color' => 'gray',    'icono' => 'heroicon-o-archive-box'],
            ['nombre' => 'Pendiente',   'tipo' => 'preinscripcion','color' => 'warning','icono' => 'heroicon-o-clock'],
            ['nombre' => 'Aprobado',    'tipo' => 'preinscripcion','color' => 'success','icono' => 'heroicon-o-check'],
            ['nombre' => 'Rechazado',   'tipo' => 'preinscripcion','color' => 'danger', 'icono' => 'heroicon-o-x-circle'],
            ['nombre' => 'Activo',      'tipo' => 'usuario',       'color' => 'success','icono' => 'heroicon-o-check-circle'],
            ['nombre' => 'Inactivo',    'tipo' => 'usuario',       'color' => 'danger', 'icono' => 'heroicon-o-x-circle'],
            ['nombre' => 'Suspendido',  'tipo' => 'usuario',       'color' => 'warning','icono' => 'heroicon-o-no-symbol'],
        ];

        $estados = [];
        foreach ($estadosData as $data) {
            $estado = Estado::firstOrCreate(
                ['nombre' => $data['nombre'], 'tipo' => $data['tipo']],
                ['color' => $data['color'], 'icono' => $data['icono']]
            );
            $estados[$data['tipo'] . '.' . $data['nombre']] = $estado;
        }

        // ── Año académico ──────────────────────────────────────────────────
        $anio = Anio::firstOrCreate(
            ['nombre' => '2026'],
            ['fecha_inicio' => '2026-02-02', 'fecha_fin' => '2026-11-30', 'activo' => true]
        );

        // ── Períodos ───────────────────────────────────────────────────────
        $periodo1 = Periodo::firstOrCreate(
            ['nombre' => 'Primer Trimestre 2026', 'anio_id' => $anio->id],
            ['fecha_inicio' => '2026-02-02', 'fecha_fin' => '2026-04-24', 'activo' => true]
        );
        $periodo2 = Periodo::firstOrCreate(
            ['nombre' => 'Segundo Trimestre 2026', 'anio_id' => $anio->id],
            ['fecha_inicio' => '2026-04-27', 'fecha_fin' => '2026-07-24', 'activo' => false]
        );
        $periodo3 = Periodo::firstOrCreate(
            ['nombre' => 'Tercer Trimestre 2026', 'anio_id' => $anio->id],
            ['fecha_inicio' => '2026-07-27', 'fecha_fin' => '2026-11-30', 'activo' => false]
        );

        // ── Períodos de evaluación ─────────────────────────────────────────
        $pe1 = PeriodosEvaluacion::firstOrCreate(
            ['nombre' => 'Evaluación Trimestre 1', 'periodo_id' => $periodo1->id],
            ['fecha_inicio' => '2026-02-02', 'fecha_fin' => '2026-04-24', 'porcentaje' => 33.33]
        );
        $pe2 = PeriodosEvaluacion::firstOrCreate(
            ['nombre' => 'Evaluación Trimestre 2', 'periodo_id' => $periodo2->id],
            ['fecha_inicio' => '2026-04-27', 'fecha_fin' => '2026-07-24', 'porcentaje' => 33.33]
        );
        $pe3 = PeriodosEvaluacion::firstOrCreate(
            ['nombre' => 'Evaluación Trimestre 3', 'periodo_id' => $periodo3->id],
            ['fecha_inicio' => '2026-07-27', 'fecha_fin' => '2026-11-30', 'porcentaje' => 33.34]
        );

        // ── Carreras ───────────────────────────────────────────────────────
        $carreraComp = Carrera::firstOrCreate(
            ['nombre' => 'Técnico en Computación'],
            ['descripcion' => 'Carrera técnica en sistemas informáticos y redes.', 'duracion_anios' => 3]
        );
        $carreraElec = Carrera::firstOrCreate(
            ['nombre' => 'Técnico en Electricidad'],
            ['descripcion' => 'Carrera técnica en instalaciones eléctricas industriales.', 'duracion_anios' => 3]
        );

        // ── Cursos ─────────────────────────────────────────────────────────
        $cursoRedes = Curso::firstOrCreate(
            ['nombre' => 'Redes de Computadoras', 'carrera_id' => $carreraComp->id],
            ['descripcion' => 'Fundamentos y configuración de redes LAN/WAN.', 'creditos' => 4]
        );
        $cursoProg = Curso::firstOrCreate(
            ['nombre' => 'Programación I', 'carrera_id' => $carreraComp->id],
            ['descripcion' => 'Introducción a la programación con Python.', 'creditos' => 5]
        );
        $cursoSO = Curso::firstOrCreate(
            ['nombre' => 'Sistemas Operativos', 'carrera_id' => $carreraComp->id],
            ['descripcion' => 'Administración de sistemas Linux y Windows Server.', 'creditos' => 4]
        );
        $cursoDB = Curso::firstOrCreate(
            ['nombre' => 'Base de Datos', 'carrera_id' => $carreraComp->id],
            ['descripcion' => 'Diseño y administración de bases de datos relacionales.', 'creditos' => 4]
        );

        // ── Plan curricular ────────────────────────────────────────────────
        $plan = PlanCurricular::firstOrCreate(
            ['nombre' => 'Plan 2026 - Computación', 'carrera_id' => $carreraComp->id],
            ['anio_id' => $anio->id, 'descripcion' => 'Plan curricular vigente para el ciclo 2026.', 'vigente' => true]
        );

        CursoPlan::firstOrCreate(['plan_curricular_id' => $plan->id, 'curso_id' => $cursoRedes->id], ['semestre' => 1, 'obligatorio' => true]);
        CursoPlan::firstOrCreate(['plan_curricular_id' => $plan->id, 'curso_id' => $cursoProg->id],  ['semestre' => 1, 'obligatorio' => true]);
        CursoPlan::firstOrCreate(['plan_curricular_id' => $plan->id, 'curso_id' => $cursoSO->id],   ['semestre' => 2, 'obligatorio' => true]);
        CursoPlan::firstOrCreate(['plan_curricular_id' => $plan->id, 'curso_id' => $cursoDB->id],   ['semestre' => 3, 'obligatorio' => true]);

        // ── Aulas ──────────────────────────────────────────────────────────
        $aula1 = Aula::firstOrCreate(
            ['nombre' => 'Aula 101', 'colegio_id' => $colegio->id],
            ['capacidad' => 30, 'ubicacion' => 'Bloque A, Piso 1']
        );
        $aula2 = Aula::firstOrCreate(
            ['nombre' => 'Laboratorio 201', 'colegio_id' => $colegio->id],
            ['capacidad' => 20, 'ubicacion' => 'Bloque B, Piso 2']
        );

        // ── Personas ───────────────────────────────────────────────────────
        $personaAdmin = Persona::firstOrCreate(
            ['ci' => '10000001'],
            [
                'nombre'          => 'Carlos',
                'apellido'        => 'Administrador',
                'fecha_nacimiento' => '1985-03-15',
                'genero'          => 'Masculino',
                'telefono'        => '70000001',
                'email'           => 'admin@mtp.edu.bo',
                'direccion'       => 'La Paz, Bolivia',
            ]
        );
        $personaProfesor = Persona::firstOrCreate(
            ['ci' => '10000002'],
            [
                'nombre'          => 'Juan',
                'apellido'        => 'Mamani',
                'fecha_nacimiento' => '1980-07-20',
                'genero'          => 'Masculino',
                'telefono'        => '70000002',
                'email'           => 'juan.mamani@mtp.edu.bo',
                'direccion'       => 'La Paz, Bolivia',
            ]
        );
        $personaEstudiante = Persona::firstOrCreate(
            ['ci' => '10000003'],
            [
                'nombre'          => 'María',
                'apellido'        => 'Quispe',
                'fecha_nacimiento' => '2003-11-05',
                'genero'          => 'Femenino',
                'telefono'        => '70000003',
                'email'           => 'maria.quispe@mtp.edu.bo',
                'direccion'       => 'El Alto, Bolivia',
            ]
        );
        $personaEstudiante2 = Persona::firstOrCreate(
            ['ci' => '10000004'],
            [
                'nombre'          => 'Carlos',
                'apellido'        => 'Condori',
                'fecha_nacimiento' => '2004-05-12',
                'genero'          => 'Masculino',
                'telefono'        => '70000004',
                'email'           => 'carlos.condori@mtp.edu.bo',
                'direccion'       => 'Cochabamba, Bolivia',
            ]
        );
        $personaProfesor2 = Persona::firstOrCreate(
            ['ci' => '10000005'],
            [
                'nombre'          => 'Patricia',
                'apellido'        => 'López',
                'fecha_nacimiento' => '1982-09-10',
                'genero'          => 'Femenino',
                'telefono'        => '70000005',
                'email'           => 'patricia.lopez@mtp.edu.bo',
                'direccion'       => 'La Paz, Bolivia',
            ]
        );

        // ── Usuarios ───────────────────────────────────────────────────────
        $userAdmin = User::firstOrCreate(
            ['email' => 'admin@mtp.edu.bo'],
            [
                'name'       => 'Carlos Administrador',
                'password'   => Hash::make('password'),
                'persona_id' => $personaAdmin->id,
            ]
        );
        $userAdmin->assignRole($roleSuperAdmin);

        $userProfesor = User::firstOrCreate(
            ['email' => 'juan.mamani@mtp.edu.bo'],
            [
                'name'       => 'Juan Mamani',
                'password'   => Hash::make('password'),
                'persona_id' => $personaProfesor->id,
            ]
        );
        $userProfesor->assignRole($roleProfesor);

        $userEstudiante = User::firstOrCreate(
            ['email' => 'maria.quispe@mtp.edu.bo'],
            [
                'name'       => 'María Quispe',
                'password'   => Hash::make('password'),
                'persona_id' => $personaEstudiante->id,
            ]
        );
        $userEstudiante->assignRole($roleEstudiante);

        $userEstudiante2 = User::firstOrCreate(
            ['email' => 'carlos.condori@mtp.edu.bo'],
            [
                'name'       => 'Carlos Condori',
                'password'   => Hash::make('password'),
                'persona_id' => $personaEstudiante2->id,
            ]
        );
        $userEstudiante2->assignRole($roleEstudiante);

        $userProfesor2 = User::firstOrCreate(
            ['email' => 'patricia.lopez@mtp.edu.bo'],
            [
                'name'       => 'Patricia López',
                'password'   => Hash::make('password'),
                'persona_id' => $personaProfesor2->id,
            ]
        );
        $userProfesor2->assignRole($roleProfesor);

        // ── Profesor ───────────────────────────────────────────────────────
        $profesor = Profesor::firstOrCreate(
            ['persona_id' => $personaProfesor->id],
            [
                'titulo'      => 'Ing. en Sistemas',
                'especialidad' => 'Redes y Telecomunicaciones',
                'estado_id'   => $estados['profesor.Activo']->id,
            ]
        );
        $profesor2 = Profesor::firstOrCreate(
            ['persona_id' => $personaProfesor2->id],
            [
                'titulo'      => 'Lic. en Informática',
                'especialidad' => 'Programación y Desarrollo',
                'estado_id'   => $estados['profesor.Activo']->id,
            ]
        );

        // ── Estudiante ─────────────────────────────────────────────────────
        $estudiante = Estudiante::firstOrCreate(
            ['persona_id' => $personaEstudiante->id],
            [
                'carrera_id'   => $carreraComp->id,
                'codigo'       => 'EST-2026-001',
                'anio_ingreso' => 2026,
                'estado_id'    => $estados['estudiante.Activo']->id,
            ]
        );
        $estudiante2 = Estudiante::firstOrCreate(
            ['persona_id' => $personaEstudiante2->id],
            [
                'carrera_id'   => $carreraComp->id,
                'codigo'       => 'EST-2026-002',
                'anio_ingreso' => 2026,
                'estado_id'    => $estados['estudiante.Activo']->id,
            ]
        );

        // ── Grupo ──────────────────────────────────────────────────────────
        $grupo = Grupo::firstOrCreate(
            ['nombre' => 'Grupo A', 'curso_id' => $cursoRedes->id, 'anio_id' => $anio->id],
            [
                'periodo_id'  => $periodo1->id,
                'cupo_maximo' => 25,
                'estado_id'   => $estados['grupo.En Curso']->id,
            ]
        );
        $grupoB = Grupo::firstOrCreate(
            ['nombre' => 'Grupo B', 'curso_id' => $cursoProg->id, 'anio_id' => $anio->id],
            [
                'periodo_id'  => $periodo1->id,
                'cupo_maximo' => 25,
                'estado_id'   => $estados['grupo.En Curso']->id,
            ]
        );

        // ── Grupo Aula (horario) ───────────────────────────────────────────
        GrupoAula::firstOrCreate(
            ['grupo_id' => $grupo->id, 'aula_id' => $aula2->id, 'dia_semana' => 'Lunes'],
            ['hora_inicio' => '08:00', 'hora_fin' => '10:00']
        );
        GrupoAula::firstOrCreate(
            ['grupo_id' => $grupo->id, 'aula_id' => $aula2->id, 'dia_semana' => 'Miércoles'],
            ['hora_inicio' => '08:00', 'hora_fin' => '10:00']
        );
        GrupoAula::firstOrCreate(
            ['grupo_id' => $grupoB->id, 'aula_id' => $aula1->id, 'dia_semana' => 'Martes'],
            ['hora_inicio' => '10:30', 'hora_fin' => '12:30']
        );
        GrupoAula::firstOrCreate(
            ['grupo_id' => $grupoB->id, 'aula_id' => $aula1->id, 'dia_semana' => 'Jueves'],
            ['hora_inicio' => '10:30', 'hora_fin' => '12:30']
        );

        // ── Profesor Grupo ─────────────────────────────────────────────────
        ProfesorGrupo::firstOrCreate(
            ['profesor_id' => $profesor->id, 'grupo_id' => $grupo->id],
            ['rol' => 'titular']
        );
        ProfesorGrupo::firstOrCreate(
            ['profesor_id' => $profesor2->id, 'grupo_id' => $grupoB->id],
            ['rol' => 'titular']
        );

        // ── Preinscripción ─────────────────────────────────────────────────
        Preinscripcion::firstOrCreate(
            ['persona_id' => $personaEstudiante->id, 'carrera_id' => $carreraComp->id],
            [
                'anio_id'         => $anio->id,
                'fecha_solicitud' => '2026-01-15',
                'estado_id'       => $estados['preinscripcion.Aprobado']->id,
                'observacion'     => 'Documentación completa. Aprobada.',
            ]
        );

        // ── Inscripción ────────────────────────────────────────────────────
        $inscripcion = InscripcionProduccion::firstOrCreate(
            ['estudiante_id' => $estudiante->id, 'grupo_id' => $grupo->id],
            [
                'fecha_inscripcion' => '2026-02-02',
                'estado_id'         => $estados['inscripcion.Inscrito']->id,
                'observacion'       => null,
            ]
        );
        $inscripcion2 = InscripcionProduccion::firstOrCreate(
            ['estudiante_id' => $estudiante2->id, 'grupo_id' => $grupoB->id],
            [
                'fecha_inscripcion' => '2026-02-02',
                'estado_id'         => $estados['inscripcion.Inscrito']->id,
                'observacion'       => null,
            ]
        );

        // ── Calificaciones ─────────────────────────────────────────────────
        Calificacion::firstOrCreate(
            ['inscripcion_id' => $inscripcion->id, 'periodo_evaluacion_id' => $pe1->id],
            ['valor' => 72.50, 'observacion' => 'Buen desempeño en prácticas.']
        );
        Calificacion::firstOrCreate(
            ['inscripcion_id' => $inscripcion->id, 'periodo_evaluacion_id' => $pe2->id],
            ['valor' => 68.00, 'observacion' => null]
        );
        Calificacion::firstOrCreate(
            ['inscripcion_id' => $inscripcion2->id, 'periodo_evaluacion_id' => $pe1->id],
            ['valor' => 85.00, 'observacion' => 'Excelente participación en clase.']
        );
        Calificacion::firstOrCreate(
            ['inscripcion_id' => $inscripcion2->id, 'periodo_evaluacion_id' => $pe2->id],
            ['valor' => 90.00, 'observacion' => 'Proyecto muy bien documentado.']
        );

        $this->command->info('✓ SistemaBaseSeeder completado.');
        $this->command->table(
            ['Usuario', 'Email', 'Contraseña', 'Rol'],
            [
                ['Carlos Administrador', 'admin@mtp.edu.bo',           'password', 'super_admin'],
                ['Juan Mamani',          'juan.mamani@mtp.edu.bo',      'password', 'Profesor'],
                ['Patricia López',       'patricia.lopez@mtp.edu.bo',   'password', 'Profesor'],
                ['María Quispe',         'maria.quispe@mtp.edu.bo',     'password', 'Estudiante'],
                ['Carlos Condori',       'carlos.condori@mtp.edu.bo',   'password', 'Estudiante'],
            ]
        );
        
        $this->command->info('');
        $this->command->line('📊 Datos creados:');
        $this->command->line('  • Roles: 3 (super_admin, Profesor, Estudiante)');
        $this->command->line('  • Colegio: 1 | Aulas: 2');
        $this->command->line('  • Carreras: 2 | Cursos: 4 | Planes: 1');
        $this->command->line('  • Año académico: 1 | Períodos: 3 (trimestres) | Períodos de evaluación: 3');
        $this->command->line('  • Estados: 19 (por tipo: estudiante, profesor, inscripción, grupo, preinscripción, usuario)');
        $this->command->line('  • Usuarios: 5 (1 admin, 2 profesores, 2 estudiantes)');
        $this->command->line('  • Grupos: 2 | Horarios: 4');
        $this->command->line('  • Inscripciones: 2 | Calificaciones: 4');
        $this->command->line('');
        $this->command->line('✅ El sistema está listo para usar. Accede a http://localhost:8000/sistema');
    }
}
