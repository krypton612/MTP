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
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class SistemaBaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Permisos de acceso a paneles ───────────────────────────────────────
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permAdmin     = Permission::firstOrCreate(['name' => 'AccessAdminPanel',     'guard_name' => 'web']);
        $permProfesor  = Permission::firstOrCreate(['name' => 'AccessProfesorPanel',  'guard_name' => 'web']);
        $permEstudiant = Permission::firstOrCreate(['name' => 'AccessEstudiantePanel','guard_name' => 'web']);

        // ── Roles ──────────────────────────────────────────────────────────────
        $roleSuperAdmin = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        $roleProfesor   = Role::firstOrCreate(['name' => 'Profesor',    'guard_name' => 'web']);
        $roleEstudiante = Role::firstOrCreate(['name' => 'Estudiante',  'guard_name' => 'web']);

        $roleSuperAdmin->givePermissionTo($permAdmin);
        $roleProfesor->givePermissionTo($permProfesor);
        $roleEstudiante->givePermissionTo($permEstudiant);

        // ── Colegio ────────────────────────────────────────────────────────────
        $colegio = Colegio::firstOrCreate(
            ['nombre' => 'Colegio Técnico MTP'],
            [
                'direccion' => 'Av. Mariscal Santa Cruz 1234, La Paz',
                'telefono'  => '2-2345678',
                'email'     => 'info@mtp.edu.bo',
            ]
        );

        // ── Estados ────────────────────────────────────────────────────────────
        $estadosData = [
            ['nombre' => 'Activo',     'tipo' => 'estudiante',     'color' => 'success', 'icono' => 'heroicon-o-check-circle'],
            ['nombre' => 'Inactivo',   'tipo' => 'estudiante',     'color' => 'danger',  'icono' => 'heroicon-o-x-circle'],
            ['nombre' => 'Egresado',   'tipo' => 'estudiante',     'color' => 'info',    'icono' => 'heroicon-o-academic-cap'],
            ['nombre' => 'Activo',     'tipo' => 'profesor',       'color' => 'success', 'icono' => 'heroicon-o-check-circle'],
            ['nombre' => 'Inactivo',   'tipo' => 'profesor',       'color' => 'danger',  'icono' => 'heroicon-o-x-circle'],
            ['nombre' => 'Inscrito',   'tipo' => 'inscripcion',    'color' => 'success', 'icono' => 'heroicon-o-clipboard-document-check'],
            ['nombre' => 'Retirado',   'tipo' => 'inscripcion',    'color' => 'warning', 'icono' => 'heroicon-o-arrow-left-circle'],
            ['nombre' => 'Aprobado',   'tipo' => 'inscripcion',    'color' => 'success', 'icono' => 'heroicon-o-check-badge'],
            ['nombre' => 'Reprobado',  'tipo' => 'inscripcion',    'color' => 'danger',  'icono' => 'heroicon-o-x-mark'],
            ['nombre' => 'Abierto',    'tipo' => 'grupo',          'color' => 'info',    'icono' => 'heroicon-o-lock-open'],
            ['nombre' => 'En Curso',   'tipo' => 'grupo',          'color' => 'success', 'icono' => 'heroicon-o-play-circle'],
            ['nombre' => 'Cerrado',    'tipo' => 'grupo',          'color' => 'warning', 'icono' => 'heroicon-o-lock-closed'],
            ['nombre' => 'Finalizado', 'tipo' => 'grupo',          'color' => 'gray',    'icono' => 'heroicon-o-archive-box'],
            ['nombre' => 'Pendiente',  'tipo' => 'preinscripcion', 'color' => 'warning', 'icono' => 'heroicon-o-clock'],
            ['nombre' => 'Aprobado',   'tipo' => 'preinscripcion', 'color' => 'success', 'icono' => 'heroicon-o-check'],
            ['nombre' => 'Rechazado',  'tipo' => 'preinscripcion', 'color' => 'danger',  'icono' => 'heroicon-o-x-circle'],
            ['nombre' => 'Activo',     'tipo' => 'usuario',        'color' => 'success', 'icono' => 'heroicon-o-check-circle'],
            ['nombre' => 'Inactivo',   'tipo' => 'usuario',        'color' => 'danger',  'icono' => 'heroicon-o-x-circle'],
            ['nombre' => 'Suspendido', 'tipo' => 'usuario',        'color' => 'warning', 'icono' => 'heroicon-o-no-symbol'],
        ];

        $estados = [];
        foreach ($estadosData as $data) {
            $estado = Estado::firstOrCreate(
                ['nombre' => $data['nombre'], 'tipo' => $data['tipo']],
                ['color' => $data['color'], 'icono' => $data['icono']]
            );
            $estados[$data['tipo'] . '.' . $data['nombre']] = $estado;
        }

        // ── Año académico ──────────────────────────────────────────────────────
        $anio = Anio::firstOrCreate(
            ['nombre' => '2026'],
            ['fecha_inicio' => '2026-02-02', 'fecha_fin' => '2026-11-30', 'activo' => true]
        );

        // ── Períodos ───────────────────────────────────────────────────────────
        $periodo1 = Periodo::firstOrCreate(
            ['nombre' => 'Primer Trimestre 2026', 'anio_id' => $anio->id],
            ['fecha_inicio' => '2026-02-02', 'fecha_fin' => '2026-04-25', 'activo' => false]
        );
        $periodo2 = Periodo::firstOrCreate(
            ['nombre' => 'Segundo Trimestre 2026', 'anio_id' => $anio->id],
            ['fecha_inicio' => '2026-04-28', 'fecha_fin' => '2026-07-25', 'activo' => true]
        );
        $periodo3 = Periodo::firstOrCreate(
            ['nombre' => 'Tercer Trimestre 2026', 'anio_id' => $anio->id],
            ['fecha_inicio' => '2026-07-28', 'fecha_fin' => '2026-11-30', 'activo' => false]
        );

        // ── Períodos de evaluación ─────────────────────────────────────────────
        $pe1 = PeriodosEvaluacion::firstOrCreate(
            ['nombre' => 'Primer Parcial',  'periodo_id' => $periodo1->id],
            ['fecha_inicio' => '2026-02-02', 'fecha_fin' => '2026-04-25', 'porcentaje' => 33.33]
        );
        $pe2 = PeriodosEvaluacion::firstOrCreate(
            ['nombre' => 'Segundo Parcial', 'periodo_id' => $periodo2->id],
            ['fecha_inicio' => '2026-04-28', 'fecha_fin' => '2026-07-25', 'porcentaje' => 33.33]
        );
        $pe3 = PeriodosEvaluacion::firstOrCreate(
            ['nombre' => 'Examen Final',    'periodo_id' => $periodo3->id],
            ['fecha_inicio' => '2026-07-28', 'fecha_fin' => '2026-11-30', 'porcentaje' => 33.34]
        );

        // ── Carreras ───────────────────────────────────────────────────────────
        $carreraComp = Carrera::firstOrCreate(
            ['nombre' => 'Técnico en Computación'],
            ['descripcion' => 'Formación en sistemas informáticos, redes y desarrollo de software orientada al mercado laboral boliviano.', 'duracion_anios' => 3]
        );
        $carreraElec = Carrera::firstOrCreate(
            ['nombre' => 'Técnico en Electricidad'],
            ['descripcion' => 'Capacitación en instalaciones eléctricas residenciales, industriales y sistemas de automatización eléctrica.', 'duracion_anios' => 3]
        );
        $carreraMec = Carrera::firstOrCreate(
            ['nombre' => 'Técnico en Mecánica Automotriz'],
            ['descripcion' => 'Diagnóstico, mantenimiento y reparación de vehículos de combustión interna y sistemas electrónicos automotrices.', 'duracion_anios' => 3]
        );

        // ── Cursos — Computación ───────────────────────────────────────────────
        $cursoRedes   = Curso::firstOrCreate(['nombre' => 'Redes de Computadoras',  'carrera_id' => $carreraComp->id], ['descripcion' => 'Fundamentos de redes LAN/WAN, protocolos TCP/IP, subnetting y configuración de routers y switches Cisco.', 'creditos' => 4]);
        $cursoProg1   = Curso::firstOrCreate(['nombre' => 'Programación I',          'carrera_id' => $carreraComp->id], ['descripcion' => 'Introducción a la programación estructurada con Python. Lógica, funciones, listas y manejo de archivos.', 'creditos' => 5]);
        $cursoProg2   = Curso::firstOrCreate(['nombre' => 'Programación II',         'carrera_id' => $carreraComp->id], ['descripcion' => 'Programación orientada a objetos, patrones de diseño MVC y desarrollo de aplicaciones de escritorio.', 'creditos' => 5]);
        $cursoSO      = Curso::firstOrCreate(['nombre' => 'Sistemas Operativos',     'carrera_id' => $carreraComp->id], ['descripcion' => 'Administración de Linux Ubuntu Server y Windows Server, virtualización con VirtualBox.', 'creditos' => 4]);
        $cursoDB      = Curso::firstOrCreate(['nombre' => 'Base de Datos',           'carrera_id' => $carreraComp->id], ['descripcion' => 'Diseño relacional, normalización hasta 3FN, SQL avanzado y administración de PostgreSQL.', 'creditos' => 4]);
        $cursoSegInfo = Curso::firstOrCreate(['nombre' => 'Seguridad Informática',   'carrera_id' => $carreraComp->id], ['descripcion' => 'Criptografía, ethical hacking, hardening de servidores y normativas de seguridad de la información.', 'creditos' => 4]);

        // ── Cursos — Electricidad ──────────────────────────────────────────────
        $cursoCirc    = Curso::firstOrCreate(['nombre' => 'Circuitos Eléctricos',        'carrera_id' => $carreraElec->id], ['descripcion' => 'Leyes de Kirchhoff, teoremas de Thevenin y Norton, análisis de circuitos AC/DC con instrumentos de medición.', 'creditos' => 5]);
        $cursoInstal  = Curso::firstOrCreate(['nombre' => 'Instalaciones Residenciales', 'carrera_id' => $carreraElec->id], ['descripcion' => 'Normativa eléctrica boliviana NB 777, diseño y montaje de instalaciones domiciliarias e industriales.', 'creditos' => 4]);
        $cursoMotores = Curso::firstOrCreate(['nombre' => 'Motores Eléctricos',          'carrera_id' => $carreraElec->id], ['descripcion' => 'Tipos de motores monofásicos y trifásicos, mantenimiento preventivo y variadores de frecuencia.', 'creditos' => 4]);
        $cursoAuto    = Curso::firstOrCreate(['nombre' => 'Automatización Industrial',   'carrera_id' => $carreraElec->id], ['descripcion' => 'Programación de PLCs Allen-Bradley y Siemens S7, SCADA, sensores y control de procesos industriales.', 'creditos' => 5]);

        // ── Cursos — Mecánica Automotriz ───────────────────────────────────────
        $cursoMecBas  = Curso::firstOrCreate(['nombre' => 'Mecánica Básica',                 'carrera_id' => $carreraMec->id], ['descripcion' => 'Herramientas de taller, materiales, torques de apriete y fundamentos del motor de combustión interna.', 'creditos' => 4]);
        $cursoMotor   = Curso::firstOrCreate(['nombre' => 'Motor de Combustión Interna',     'carrera_id' => $carreraMec->id], ['descripcion' => 'Ciclos termodinámicos Otto y Diesel, sistemas de alimentación, encendido electrónico y distribución.', 'creditos' => 5]);
        $cursoFreno   = Curso::firstOrCreate(['nombre' => 'Sistemas de Frenos y Dirección',  'carrera_id' => $carreraMec->id], ['descripcion' => 'ABS, frenos de disco y tambor, alineación computarizada, balanceo dinámico y geometría de dirección.', 'creditos' => 4]);
        $cursoElecAut = Curso::firstOrCreate(['nombre' => 'Electricidad Automotriz',         'carrera_id' => $carreraMec->id], ['descripcion' => 'Sistemas eléctricos del vehículo, diagnóstico OBD-II con scanner, sensores, actuadores y CAN BUS.', 'creditos' => 4]);

        // ── Planes curriculares ────────────────────────────────────────────────
        $planComp = PlanCurricular::firstOrCreate(
            ['nombre' => 'Plan 2026 - Computación', 'carrera_id' => $carreraComp->id],
            ['anio_id' => $anio->id, 'descripcion' => 'Plan curricular vigente para el ciclo 2026. Énfasis en redes, programación y bases de datos.', 'vigente' => true]
        );
        CursoPlan::firstOrCreate(['plan_curricular_id' => $planComp->id, 'curso_id' => $cursoProg1->id],   ['semestre' => 1, 'obligatorio' => true]);
        CursoPlan::firstOrCreate(['plan_curricular_id' => $planComp->id, 'curso_id' => $cursoRedes->id],   ['semestre' => 1, 'obligatorio' => true]);
        CursoPlan::firstOrCreate(['plan_curricular_id' => $planComp->id, 'curso_id' => $cursoProg2->id],   ['semestre' => 2, 'obligatorio' => true]);
        CursoPlan::firstOrCreate(['plan_curricular_id' => $planComp->id, 'curso_id' => $cursoSO->id],      ['semestre' => 2, 'obligatorio' => true]);
        CursoPlan::firstOrCreate(['plan_curricular_id' => $planComp->id, 'curso_id' => $cursoDB->id],      ['semestre' => 3, 'obligatorio' => true]);
        CursoPlan::firstOrCreate(['plan_curricular_id' => $planComp->id, 'curso_id' => $cursoSegInfo->id], ['semestre' => 3, 'obligatorio' => false]);

        $planElec = PlanCurricular::firstOrCreate(
            ['nombre' => 'Plan 2026 - Electricidad', 'carrera_id' => $carreraElec->id],
            ['anio_id' => $anio->id, 'descripcion' => 'Plan curricular vigente 2026. Formación en instalaciones y automatización eléctrica.', 'vigente' => true]
        );
        CursoPlan::firstOrCreate(['plan_curricular_id' => $planElec->id, 'curso_id' => $cursoCirc->id],    ['semestre' => 1, 'obligatorio' => true]);
        CursoPlan::firstOrCreate(['plan_curricular_id' => $planElec->id, 'curso_id' => $cursoInstal->id],  ['semestre' => 1, 'obligatorio' => true]);
        CursoPlan::firstOrCreate(['plan_curricular_id' => $planElec->id, 'curso_id' => $cursoMotores->id], ['semestre' => 2, 'obligatorio' => true]);
        CursoPlan::firstOrCreate(['plan_curricular_id' => $planElec->id, 'curso_id' => $cursoAuto->id],    ['semestre' => 3, 'obligatorio' => true]);

        $planMec = PlanCurricular::firstOrCreate(
            ['nombre' => 'Plan 2026 - Mecánica Automotriz', 'carrera_id' => $carreraMec->id],
            ['anio_id' => $anio->id, 'descripcion' => 'Plan curricular vigente 2026. Formación integral en mecánica, frenos y diagnóstico electrónico automotriz.', 'vigente' => true]
        );
        CursoPlan::firstOrCreate(['plan_curricular_id' => $planMec->id, 'curso_id' => $cursoMecBas->id],  ['semestre' => 1, 'obligatorio' => true]);
        CursoPlan::firstOrCreate(['plan_curricular_id' => $planMec->id, 'curso_id' => $cursoMotor->id],   ['semestre' => 2, 'obligatorio' => true]);
        CursoPlan::firstOrCreate(['plan_curricular_id' => $planMec->id, 'curso_id' => $cursoFreno->id],   ['semestre' => 2, 'obligatorio' => true]);
        CursoPlan::firstOrCreate(['plan_curricular_id' => $planMec->id, 'curso_id' => $cursoElecAut->id], ['semestre' => 3, 'obligatorio' => true]);

        // ── Aulas ──────────────────────────────────────────────────────────────
        $aula1 = Aula::firstOrCreate(['nombre' => 'Aula 101', 'colegio_id' => $colegio->id],
            ['capacidad' => 35, 'ubicacion' => 'Bloque A, Piso 1 — Aula teórica con pizarra y proyector']);
        $aula2 = Aula::firstOrCreate(['nombre' => 'Laboratorio Informática', 'colegio_id' => $colegio->id],
            ['capacidad' => 20, 'ubicacion' => 'Bloque B, Piso 2 — 20 PCs con Linux/Windows dual boot y acceso a internet']);
        $aula3 = Aula::firstOrCreate(['nombre' => 'Taller Eléctrico', 'colegio_id' => $colegio->id],
            ['capacidad' => 18, 'ubicacion' => 'Bloque C, Planta baja — Panel de instalaciones trifásico y banco de medición']);
        $aula4 = Aula::firstOrCreate(['nombre' => 'Taller Mecánico', 'colegio_id' => $colegio->id],
            ['capacidad' => 15, 'ubicacion' => 'Bloque D, Planta baja — 3 vehículos de práctica, fosa de revisión y elevador hidráulico']);
        $aula5 = Aula::firstOrCreate(['nombre' => 'Aula 102', 'colegio_id' => $colegio->id],
            ['capacidad' => 30, 'ubicacion' => 'Bloque A, Piso 1 — Aula teórica secundaria']);

        // ── Persona — Administrador ────────────────────────────────────────────
        $personaAdmin = Persona::firstOrCreate(['ci' => '10000001'], [
            'nombre'           => 'Carlos',
            'apellido'         => 'Administrador',
            'fecha_nacimiento' => '1980-03-15',
            'genero'           => 'Masculino',
            'telefono'         => '70100001',
            'email'            => 'admin@mtp.edu.bo',
            'direccion'        => 'La Paz, Sopocachi',
        ]);

        $userAdmin = User::firstOrCreate(['email' => 'admin@mtp.edu.bo'], [
            'name'       => 'Carlos Administrador',
            'password'   => Hash::make('password'),
            'persona_id' => $personaAdmin->id,
            'estado_id'  => $estados['usuario.Activo']->id,
        ]);
        $userAdmin->assignRole($roleSuperAdmin);

        // ── Personas — Profesores ──────────────────────────────────────────────
        $profRawData = [
            ['ci' => '20100001', 'nombre' => 'Juan',     'apellido' => 'Mamani Quispe',  'fecha_nacimiento' => '1978-07-20', 'genero' => 'Masculino', 'telefono' => '70200001', 'email' => 'juan.mamani@mtp.edu.bo',      'direccion' => 'La Paz, Miraflores',       'titulo' => 'Ing. en Sistemas',            'especialidad' => 'Redes y Telecomunicaciones'],
            ['ci' => '20100002', 'nombre' => 'Patricia', 'apellido' => 'López Flores',   'fecha_nacimiento' => '1982-09-10', 'genero' => 'Femenino',  'telefono' => '70200002', 'email' => 'patricia.lopez@mtp.edu.bo',   'direccion' => 'La Paz, Sopocachi',        'titulo' => 'Lic. en Informática',         'especialidad' => 'Programación y Bases de Datos'],
            ['ci' => '20100003', 'nombre' => 'Roberto',  'apellido' => 'Flores Condori', 'fecha_nacimiento' => '1975-04-25', 'genero' => 'Masculino', 'telefono' => '70200003', 'email' => 'roberto.flores@mtp.edu.bo',   'direccion' => 'El Alto, Ciudad Satélite', 'titulo' => 'Técnico Superior Eléctrico',  'especialidad' => 'Instalaciones Eléctricas Industriales'],
            ['ci' => '20100004', 'nombre' => 'Carmen',   'apellido' => 'Vargas Huanca',  'fecha_nacimiento' => '1985-11-08', 'genero' => 'Femenino',  'telefono' => '70200004', 'email' => 'carmen.vargas@mtp.edu.bo',    'direccion' => 'La Paz, San Pedro',        'titulo' => 'Ing. Electrónica',            'especialidad' => 'Automatización y Control Industrial'],
            ['ci' => '20100005', 'nombre' => 'Diego',    'apellido' => 'Huanca Limachi', 'fecha_nacimiento' => '1979-02-14', 'genero' => 'Masculino', 'telefono' => '70200005', 'email' => 'diego.huanca@mtp.edu.bo',     'direccion' => 'La Paz, Villa Fátima',     'titulo' => 'Técnico Superior Mecánico',   'especialidad' => 'Mecánica Automotriz y Diagnóstico Electrónico'],
        ];

        $profesores = [];
        foreach ($profRawData as $data) {
            $persona = Persona::firstOrCreate(['ci' => $data['ci']], [
                'nombre' => $data['nombre'], 'apellido' => $data['apellido'],
                'fecha_nacimiento' => $data['fecha_nacimiento'], 'genero' => $data['genero'],
                'telefono' => $data['telefono'], 'email' => $data['email'], 'direccion' => $data['direccion'],
            ]);

            $user = User::firstOrCreate(['email' => $data['email']], [
                'name'       => "{$data['nombre']} {$data['apellido']}",
                'password'   => Hash::make('password'),
                'persona_id' => $persona->id,
                'estado_id'  => $estados['usuario.Activo']->id,
            ]);
            $user->assignRole($roleProfesor);

            $profesores[] = Profesor::firstOrCreate(['persona_id' => $persona->id], [
                'titulo'      => $data['titulo'],
                'especialidad' => $data['especialidad'],
                'estado_id'   => $estados['profesor.Activo']->id,
            ]);
        }

        // ── Personas — Estudiantes ─────────────────────────────────────────────
        $estRawData = [
            // [ci, nombre, apellido, nacimiento, genero, tel, email, dir, carrera, anio_ingreso, anio_estudio, colegio_origen, codigo]
            ['30100001', 'María',     'Quispe Condori',  '2004-11-05', 'Femenino',  '76300001', 'maria.quispe@mtp.edu.bo',      'El Alto, Villa Adela',     $carreraComp, 2026, 1, 'Unidad Educativa Max Paredes',       'EST-2026-0001'],
            ['30100002', 'Carlos',    'Condori Mamani',  '2005-05-12', 'Masculino', '76300002', 'carlos.condori@mtp.edu.bo',    'Cochabamba, Quillacollo',  $carreraComp, 2026, 1, 'Colegio Nacional Bolivia',           'EST-2026-0002'],
            ['30100003', 'Ana Lucía', 'Flores Tito',     '2003-08-22', 'Femenino',  '76300003', 'ana.flores@mtp.edu.bo',        'La Paz, El Tejar',         $carreraComp, 2025, 2, 'Colegio Nacional Ayacucho',          'EST-2025-0001'],
            ['30100004', 'Fernando',  'Apaza Choque',    '2003-03-18', 'Masculino', '76300004', 'fernando.apaza@mtp.edu.bo',    'La Paz, Chasquipampa',     $carreraComp, 2024, 3, 'Unidad Educativa Simón Bolívar',     'EST-2024-0001'],
            ['30100005', 'Lucía',     'Torrico Aguilar', '2005-09-30', 'Femenino',  '76300005', 'lucia.torrico@mtp.edu.bo',     'Oruro, Ciudad Nueva',      $carreraElec, 2026, 1, 'Colegio Técnico Humanístico',        'EST-2026-0003'],
            ['30100006', 'Rodrigo',   'Zenteno Vargas',  '2004-01-07', 'Masculino', '76300006', 'rodrigo.zenteno@mtp.edu.bo',   'La Paz, Periférica',       $carreraElec, 2025, 2, 'Unidad Educativa 6 de Agosto',       'EST-2025-0002'],
            ['30100007', 'Elena',     'Camacho Rojas',   '2004-06-15', 'Femenino',  '76300007', 'elena.camacho@mtp.edu.bo',     'La Paz, Achumani',         $carreraElec, 2024, 3, 'Colegio Nacional Bolivia',           'EST-2024-0002'],
            ['30100008', 'Miguel',    'Poma Callisaya',  '2005-12-03', 'Masculino', '76300008', 'miguel.poma@mtp.edu.bo',       'El Alto, Senkata',         $carreraMec,  2026, 1, 'Unidad Educativa San Francisco',     'EST-2026-0004'],
            ['30100009', 'Valeria',   'Marca Huarachi',  '2004-04-20', 'Femenino',  '76300009', 'valeria.marca@mtp.edu.bo',     'La Paz, Mallasa',          $carreraMec,  2025, 2, 'Colegio Técnico Humanístico',        'EST-2025-0003'],
            ['30100010', 'José Luis', 'Soria Quisbert',  '2004-07-11', 'Masculino', '76300010', 'jose.soria@mtp.edu.bo',        'La Paz, Alto Obrajes',     $carreraMec,  2024, 3, 'Unidad Educativa Inti Raymi',        'EST-2024-0003'],
            // Computación — año 1
            ['30100011', 'Kevin',     'Mamani Flores',   '2005-06-20', 'Masculino', '76300011', 'kevin.mamani@mtp.edu.bo',     'El Alto, Alto Lima',       $carreraComp, 2026, 1, 'Colegio Nacional Bolivia',           'EST-2026-0005'],
            ['30100012', 'Daniela',   'Choque Quispe',   '2005-03-14', 'Femenino',  '76300012', 'daniela.choque@mtp.edu.bo',   'La Paz, Cotahuma',         $carreraComp, 2026, 1, 'Unidad Educativa Franz Tamayo',      'EST-2026-0006'],
            // Computación — año 2
            ['30100013', 'Sebastián', 'Ticona Mamani',   '2004-09-25', 'Masculino', '76300013', 'sebastian.ticona@mtp.edu.bo', 'La Paz, Tembladerani',     $carreraComp, 2025, 2, 'Colegio Nacional Ayacucho',          'EST-2025-0004'],
            // Computación — año 3
            ['30100014', 'Lorena',    'Villca Mamani',   '2003-02-18', 'Femenino',  '76300014', 'lorena.villca@mtp.edu.bo',    'La Paz, Pura Pura',        $carreraComp, 2024, 3, 'Unidad Educativa Simón Bolívar',     'EST-2024-0004'],
            // Electricidad — año 1
            ['30100015', 'Héctor',    'Callisaya Marca', '2005-07-08', 'Masculino', '76300015', 'hector.callisaya@mtp.edu.bo', 'El Alto, Santiago II',     $carreraElec, 2026, 1, 'Colegio Técnico Humanístico',        'EST-2026-0007'],
            // Electricidad — año 3
            ['30100016', 'Pamela',    'Flores Aguilar',  '2003-05-27', 'Femenino',  '76300016', 'pamela.flores@mtp.edu.bo',    'La Paz, Sopocachi',        $carreraElec, 2024, 3, 'Unidad Educativa 6 de Agosto',       'EST-2024-0005'],
            // Mecánica — año 1
            ['30100017', 'Bruno',     'Limachi Condori', '2005-02-11', 'Masculino', '76300017', 'bruno.limachi@mtp.edu.bo',    'El Alto, Ciudad Satélite', $carreraMec,  2026, 1, 'Unidad Educativa San Francisco',     'EST-2026-0008'],
            ['30100018', 'Jimena',    'Quispe Torrico',  '2005-10-05', 'Femenino',  '76300018', 'jimena.quispe@mtp.edu.bo',    'La Paz, Villa Fátima',     $carreraMec,  2026, 1, 'Colegio Nacional Bolivia',           'EST-2026-0009'],
            // Mecánica — año 2
            ['30100019', 'Natalia',   'Mamani Tito',     '2004-08-17', 'Femenino',  '76300019', 'natalia.mamani@mtp.edu.bo',   'La Paz, Achumani',         $carreraMec,  2025, 2, 'Colegio Técnico Humanístico',        'EST-2025-0006'],
            // Mecánica — año 3
            ['30100020', 'Omar',      'Ramos Choque',    '2003-12-09', 'Masculino', '76300020', 'omar.ramos@mtp.edu.bo',       'La Paz, Alto Obrajes',     $carreraMec,  2024, 3, 'Unidad Educativa Inti Raymi',        'EST-2024-0006'],
        ];

        $estudiantes = [];
        foreach ($estRawData as $data) {
            [$ci, $nombre, $apellido, $nacimiento, $genero, $telefono, $email, $dir, $carrera, $anioIngreso, $anioEstudio, $colegioOrigen, $codigo] = $data;

            $persona = Persona::firstOrCreate(['ci' => $ci], [
                'nombre' => $nombre, 'apellido' => $apellido,
                'fecha_nacimiento' => $nacimiento, 'genero' => $genero,
                'telefono' => $telefono, 'email' => $email, 'direccion' => $dir,
            ]);

            $user = User::firstOrCreate(['email' => $email], [
                'name'       => "{$nombre} {$apellido}",
                'password'   => Hash::make('password'),
                'persona_id' => $persona->id,
                'estado_id'  => $estados['usuario.Activo']->id,
            ]);
            $user->assignRole($roleEstudiante);

            $estudiantes[] = Estudiante::firstOrCreate(['persona_id' => $persona->id], [
                'carrera_id'     => $carrera->id,
                'codigo'         => $codigo,
                'anio_ingreso'   => $anioIngreso,
                'anio_estudio'   => $anioEstudio,
                'colegio_origen' => $colegioOrigen,
                'estado_id'      => $estados['estudiante.Activo']->id,
            ]);
        }

        // ── Grupos ─────────────────────────────────────────────────────────────
        $grupoRedesA   = Grupo::firstOrCreate(['nombre' => 'Redes A',       'curso_id' => $cursoRedes->id,   'anio_id' => $anio->id], ['periodo_id' => $periodo1->id, 'cupo_maximo' => 20, 'estado_id' => $estados['grupo.En Curso']->id]);
        $grupoProg1A   = Grupo::firstOrCreate(['nombre' => 'Prog. I - A',   'curso_id' => $cursoProg1->id,   'anio_id' => $anio->id], ['periodo_id' => $periodo1->id, 'cupo_maximo' => 20, 'estado_id' => $estados['grupo.En Curso']->id]);
        $grupoProg2A   = Grupo::firstOrCreate(['nombre' => 'Prog. II - A',  'curso_id' => $cursoProg2->id,   'anio_id' => $anio->id], ['periodo_id' => $periodo1->id, 'cupo_maximo' => 18, 'estado_id' => $estados['grupo.En Curso']->id]);
        $grupoSOA      = Grupo::firstOrCreate(['nombre' => 'SO - A',        'curso_id' => $cursoSO->id,      'anio_id' => $anio->id], ['periodo_id' => $periodo1->id, 'cupo_maximo' => 18, 'estado_id' => $estados['grupo.En Curso']->id]);
        $grupoDBA      = Grupo::firstOrCreate(['nombre' => 'BD - A',        'curso_id' => $cursoDB->id,      'anio_id' => $anio->id], ['periodo_id' => $periodo1->id, 'cupo_maximo' => 15, 'estado_id' => $estados['grupo.En Curso']->id]);
        $grupoCircA    = Grupo::firstOrCreate(['nombre' => 'Circuitos A',   'curso_id' => $cursoCirc->id,    'anio_id' => $anio->id], ['periodo_id' => $periodo1->id, 'cupo_maximo' => 18, 'estado_id' => $estados['grupo.En Curso']->id]);
        $grupoMotoresA = Grupo::firstOrCreate(['nombre' => 'Motores A',     'curso_id' => $cursoMotores->id, 'anio_id' => $anio->id], ['periodo_id' => $periodo1->id, 'cupo_maximo' => 16, 'estado_id' => $estados['grupo.En Curso']->id]);
        $grupoAutoA    = Grupo::firstOrCreate(['nombre' => 'Automatiz. A',  'curso_id' => $cursoAuto->id,    'anio_id' => $anio->id], ['periodo_id' => $periodo1->id, 'cupo_maximo' => 14, 'estado_id' => $estados['grupo.En Curso']->id]);
        $grupoMecBasA  = Grupo::firstOrCreate(['nombre' => 'Mec. Básica A', 'curso_id' => $cursoMecBas->id,  'anio_id' => $anio->id], ['periodo_id' => $periodo1->id, 'cupo_maximo' => 15, 'estado_id' => $estados['grupo.En Curso']->id]);
        $grupoMotorA   = Grupo::firstOrCreate(['nombre' => 'Motor - A',     'curso_id' => $cursoMotor->id,   'anio_id' => $anio->id], ['periodo_id' => $periodo1->id, 'cupo_maximo' => 15, 'estado_id' => $estados['grupo.En Curso']->id]);
        $grupoFrenoA   = Grupo::firstOrCreate(['nombre' => 'Frenos - A',    'curso_id' => $cursoFreno->id,   'anio_id' => $anio->id], ['periodo_id' => $periodo1->id, 'cupo_maximo' => 14, 'estado_id' => $estados['grupo.En Curso']->id]);
        $grupoSegInfoA = Grupo::firstOrCreate(['nombre' => 'Seg. Inf. A',  'curso_id' => $cursoSegInfo->id, 'anio_id' => $anio->id], ['periodo_id' => $periodo1->id, 'cupo_maximo' => 15, 'estado_id' => $estados['grupo.En Curso']->id]);
        $grupoInstalA  = Grupo::firstOrCreate(['nombre' => 'Instalac. A',  'curso_id' => $cursoInstal->id,  'anio_id' => $anio->id], ['periodo_id' => $periodo1->id, 'cupo_maximo' => 16, 'estado_id' => $estados['grupo.En Curso']->id]);
        $grupoElecAutA = Grupo::firstOrCreate(['nombre' => 'Elec. Aut. A', 'curso_id' => $cursoElecAut->id, 'anio_id' => $anio->id], ['periodo_id' => $periodo1->id, 'cupo_maximo' => 14, 'estado_id' => $estados['grupo.En Curso']->id]);

        // ── Horarios (GrupoAula) ───────────────────────────────────────────────
        $horarios = [
            [$grupoRedesA,   $aula2, 'Lunes',     '08:00', '10:00'],
            [$grupoRedesA,   $aula2, 'Miércoles', '08:00', '10:00'],
            [$grupoProg1A,   $aula2, 'Martes',    '10:30', '12:30'],
            [$grupoProg1A,   $aula2, 'Jueves',    '10:30', '12:30'],
            [$grupoProg2A,   $aula2, 'Lunes',     '14:00', '16:00'],
            [$grupoProg2A,   $aula2, 'Viernes',   '14:00', '16:00'],
            [$grupoSOA,      $aula1, 'Martes',    '08:00', '10:00'],
            [$grupoSOA,      $aula1, 'Jueves',    '08:00', '10:00'],
            [$grupoDBA,      $aula2, 'Miércoles', '14:00', '16:00'],
            [$grupoDBA,      $aula2, 'Viernes',   '08:00', '10:00'],
            [$grupoCircA,    $aula3, 'Lunes',     '08:00', '10:30'],
            [$grupoCircA,    $aula3, 'Miércoles', '08:00', '10:30'],
            [$grupoMotoresA, $aula3, 'Martes',    '14:00', '16:30'],
            [$grupoMotoresA, $aula3, 'Jueves',    '14:00', '16:30'],
            [$grupoAutoA,    $aula3, 'Viernes',   '08:00', '11:00'],
            [$grupoMecBasA,  $aula4, 'Lunes',     '14:00', '17:00'],
            [$grupoMecBasA,  $aula4, 'Miércoles', '14:00', '17:00'],
            [$grupoMotorA,   $aula4, 'Martes',    '08:00', '11:00'],
            [$grupoMotorA,   $aula4, 'Jueves',    '08:00', '11:00'],
            [$grupoFrenoA,   $aula4, 'Viernes',   '14:00', '17:00'],
            [$grupoSegInfoA, $aula2, 'Martes',    '14:00', '16:00'],
            [$grupoSegInfoA, $aula2, 'Jueves',    '14:00', '16:00'],
            [$grupoInstalA,  $aula3, 'Martes',    '08:00', '10:30'],
            [$grupoInstalA,  $aula3, 'Jueves',    '08:00', '10:30'],
            [$grupoElecAutA, $aula4, 'Lunes',     '08:00', '11:00'],
            [$grupoElecAutA, $aula4, 'Miércoles', '08:00', '11:00'],
        ];
        foreach ($horarios as [$grupo, $aula, $dia, $hi, $hf]) {
            GrupoAula::firstOrCreate(
                ['grupo_id' => $grupo->id, 'aula_id' => $aula->id, 'dia_semana' => $dia],
                ['hora_inicio' => $hi, 'hora_fin' => $hf]
            );
        }

        // ── Profesor → Grupo ───────────────────────────────────────────────────
        $asignaciones = [
            [$profesores[0], $grupoRedesA,   'titular'],
            [$profesores[0], $grupoSOA,      'titular'],
            [$profesores[1], $grupoProg1A,   'titular'],
            [$profesores[1], $grupoProg2A,   'titular'],
            [$profesores[1], $grupoDBA,      'titular'],
            [$profesores[2], $grupoCircA,    'titular'],
            [$profesores[2], $grupoMotoresA, 'titular'],
            [$profesores[3], $grupoAutoA,    'titular'],
            [$profesores[4], $grupoMecBasA,  'titular'],
            [$profesores[4], $grupoMotorA,   'titular'],
            [$profesores[4], $grupoFrenoA,   'titular'],
            [$profesores[0], $grupoSegInfoA, 'titular'],
            [$profesores[2], $grupoInstalA,  'titular'],
            [$profesores[4], $grupoElecAutA, 'titular'],
        ];
        foreach ($asignaciones as [$profesor, $grupo, $rol]) {
            ProfesorGrupo::firstOrCreate(
                ['profesor_id' => $profesor->id, 'grupo_id' => $grupo->id],
                ['rol' => $rol]
            );
        }

        // ── Preinscripciones ───────────────────────────────────────────────────
        $preinsData = [
            [0, $carreraComp, 'Aprobado',  '2026-01-10', 'Documentación completa. Expediente académico sobresaliente. Nota bachillerato 85/100.'],
            [1, $carreraComp, 'Aprobado',  '2026-01-12', 'Aprobada. Bachiller con distinción del colegio Max Paredes.'],
            [4, $carreraElec, 'Aprobado',  '2026-01-15', 'Perfil técnico adecuado. Presenta certificado de taller en electrónica básica.'],
            [7, $carreraMec,  'Aprobado',  '2026-01-18', 'Presenta certificado de bachiller con distinción. Interés previo en mecánica.'],
            [2, $carreraComp, 'Pendiente', '2026-01-20', 'Pendiente verificación de título de bachillerato.'],
            // Nuevos estudiantes 2026
            [10, $carreraComp, 'Aprobado',  '2026-01-14', 'Expediente completo. Bachiller con buenas calificaciones.'],
            [11, $carreraComp, 'Aprobado',  '2026-01-16', 'Aprobada. Presenta interés demostrado en informática.'],
            [12, $carreraComp, 'Aprobado',  '2025-01-08', 'Reingreso año 2. Expediente académico previo satisfactorio.'],
            [13, $carreraComp, 'Aprobado',  '2024-01-20', 'Aprobada gestión 2024. Historial académico excelente.'],
            [14, $carreraElec, 'Aprobado',  '2026-01-17', 'Perfil técnico adecuado. Interés previo en electricidad industrial.'],
            [15, $carreraElec, 'Aprobado',  '2024-01-15', 'Aprobada gestión 2024. Historial en electricidad satisfactorio.'],
            [16, $carreraMec,  'Aprobado',  '2026-01-19', 'Bachiller técnico con orientación mecánica. Documentación completa.'],
            [17, $carreraMec,  'Aprobado',  '2026-01-21', 'Aprobada. Certificado de bachillerato verificado correctamente.'],
            [18, $carreraMec,  'Aprobado',  '2025-01-10', 'Reingreso año 2. Expediente del año anterior aprobado.'],
            [19, $carreraMec,  'Aprobado',  '2024-01-18', 'Aprobada gestión 2024. Expediente con distinción de bachillerato.'],
        ];
        foreach ($preinsData as [$estIdx, $carrera, $estadoNom, $fecha, $obs]) {
            $persona = Persona::where('ci', $estRawData[$estIdx][0])->first();
            if ($persona) {
                Preinscripcion::firstOrCreate(
                    ['persona_id' => $persona->id, 'carrera_id' => $carrera->id],
                    [
                        'anio_id'         => $anio->id,
                        'fecha_solicitud' => $fecha,
                        'estado_id'       => $estados['preinscripcion.' . $estadoNom]->id,
                        'observacion'     => $obs,
                    ]
                );
            }
        }

        // ── Preinscripciones rechazadas (solicitantes sin cuenta) ─────────────
        $solicitantesRechazados = [
            [
                'ci' => '40100001', 'nombre' => 'Andrés',  'apellido' => 'Vargas Poma',
                'fecha_nacimiento' => '2005-04-03', 'genero' => 'Masculino',
                'telefono' => '76400001', 'email' => 'andres.vargas.sol@gmail.com', 'direccion' => 'Oruro, San Pedro',
                'carrera' => $carreraComp,
                'fecha_solicitud' => '2026-01-22',
                'observacion' => 'Documentación incompleta. No presentó certificado de bachillerato original ni libreta de calificaciones.',
            ],
            [
                'ci' => '40100002', 'nombre' => 'Gabriela', 'apellido' => 'Ramos Huarachi',
                'fecha_nacimiento' => '2005-08-28', 'genero' => 'Femenino',
                'telefono' => '76400002', 'email' => 'gabriela.ramos.sol@gmail.com', 'direccion' => 'La Paz, Miraflores',
                'carrera' => $carreraMec,
                'fecha_solicitud' => '2026-01-25',
                'observacion' => 'Cupo agotado para Mecánica Automotriz en el turno solicitado. Se recomienda postular en siguiente gestión.',
            ],
            [
                'ci' => '40100003', 'nombre' => 'Roberto',  'apellido' => 'Choque Mamani',
                'fecha_nacimiento' => '2005-01-15', 'genero' => 'Masculino',
                'telefono' => '76400003', 'email' => 'roberto.choque.sol@gmail.com', 'direccion' => 'El Alto, Ciudad Satélite',
                'carrera' => $carreraElec,
                'fecha_solicitud' => '2026-02-01',
                'observacion' => 'Edad insuficiente. El solicitante no cumple la edad mínima de 17 años al inicio del ciclo lectivo.',
            ],
        ];
        foreach ($solicitantesRechazados as $solicitante) {
            $persona = Persona::firstOrCreate(['ci' => $solicitante['ci']], [
                'nombre' => $solicitante['nombre'], 'apellido' => $solicitante['apellido'],
                'fecha_nacimiento' => $solicitante['fecha_nacimiento'], 'genero' => $solicitante['genero'],
                'telefono' => $solicitante['telefono'], 'email' => $solicitante['email'], 'direccion' => $solicitante['direccion'],
            ]);
            Preinscripcion::firstOrCreate(
                ['persona_id' => $persona->id, 'carrera_id' => $solicitante['carrera']->id],
                [
                    'anio_id'         => $anio->id,
                    'fecha_solicitud' => $solicitante['fecha_solicitud'],
                    'estado_id'       => $estados['preinscripcion.Rechazado']->id,
                    'observacion'     => $solicitante['observacion'],
                ]
            );
        }

        // ── Inscripciones + Calificaciones ────────────────────────────────────
        // [est_idx, grupo, estado_insc, [[pe, valor, observacion], ...]]
        $inscData = [
            // ── Computación Año 1 ──────────────────────────────────────────
            [0, $grupoRedesA, 'Inscrito', [
                [$pe1, 78.50, 'Participación activa en laboratorio de cableado estructurado. Buen manejo del comandos Cisco IOS.'],
                [$pe2, 74.00, 'Buen desempeño en configuración de routers. Necesita mejorar en subnetting variable (VLSM).'],
            ]],
            [0, $grupoProg1A, 'Inscrito', [
                [$pe1, 82.00, 'Excelente comprensión de estructuras de datos y manejo de listas. Proyecto entregado a tiempo.'],
                [$pe2, 85.50, null],
            ]],
            [1, $grupoRedesA, 'Inscrito', [
                [$pe1, 65.00, 'Necesita reforzar conceptos de subnetting y modelo OSI. Se recomienda práctica adicional en laboratorio.'],
                [$pe2, 70.00, 'Mejoró notablemente en el segundo parcial. Configuración de VLAN correcta.'],
            ]],
            [1, $grupoProg1A, 'Inscrito', [
                [$pe1, 58.00, 'Dificultades con estructuras de control y recursividad. Se recomienda práctica extra con ejercicios básicos.'],
                [$pe2, 63.00, 'Leve mejora. Aún necesita reforzar funciones con parámetros.'],
            ]],
            // ── Computación Año 2 ──────────────────────────────────────────
            [2, $grupoProg2A, 'Inscrito', [
                [$pe1, 88.00, 'Proyecto de POO muy bien estructurado. Implementación correcta de herencia y polimorfismo.'],
                [$pe2, 91.50, 'Destacó en el desarrollo de aplicaciones con patrón MVC. Código limpio y documentado.'],
                [$pe3, 85.00, 'Examen final aprobado con distinción. Proyecto final: gestión de inventario en Python.'],
            ]],
            [2, $grupoSOA, 'Inscrito', [
                [$pe1, 76.00, null],
                [$pe2, 80.00, 'Administración de servidor Linux Ubuntu Server sin errores. Correcta configuración de SSH y firewall.'],
            ]],
            // ── Computación Año 3 ──────────────────────────────────────────
            [3, $grupoDBA, 'Inscrito', [
                [$pe1, 92.00, 'Diseño de base de datos normalizada hasta 3FN. Diagrama entidad-relación impecable.'],
                [$pe2, 89.00, 'Consultas SQL optimizadas con índices, vistas materializadas y procedimientos almacenados en PostgreSQL.'],
                [$pe3, 94.00, 'Mejor calificación del grupo en examen final. Proyecto: sistema de facturación con triggers y roles.'],
            ]],
            // ── Electricidad Año 1 ─────────────────────────────────────────
            [4, $grupoCircA, 'Inscrito', [
                [$pe1, 71.00, 'Buen manejo del osciloscopio y multímetro digital. Correcta aplicación de ley de Ohm en circuitos mixtos.'],
                [$pe2, 68.00, 'Dificultades en análisis de circuitos AC con capacitores e inductores. Requiere refuerzo en fasores.'],
            ]],
            // ── Electricidad Año 2 ─────────────────────────────────────────
            [5, $grupoMotoresA, 'Inscrito', [
                [$pe1, 84.00, 'Correcto diagnóstico de fallas en motores trifásicos mediante medición de aislamiento y bobinas.'],
                [$pe2, 87.50, 'Excelente práctica de mantenimiento preventivo de motor. Correcta programación del variador de frecuencia.'],
            ]],
            // ── Electricidad Año 3 ─────────────────────────────────────────
            [6, $grupoAutoA, 'Inscrito', [
                [$pe1, 90.00, 'Programación de PLC Allen-Bradley MicroLogix sin errores lógicos. Ladder y bloques funcionales correctos.'],
                [$pe2, 88.00, null],
                [$pe3, 92.50, 'Proyecto de automatización de planta industrial con SCADA WonderWare. Mejor proyecto del curso.'],
            ]],
            // ── Mecánica Año 1 ─────────────────────────────────────────────
            [7, $grupoMecBasA, 'Inscrito', [
                [$pe1, 69.00, null],
                [$pe2, 73.00, 'Mejoró en identificación de herramientas y torques de apriete según especificaciones del fabricante.'],
            ]],
            // ── Mecánica Año 2 ─────────────────────────────────────────────
            [8, $grupoMotorA, 'Inscrito', [
                [$pe1, 77.00, 'Desmontaje y armado de motor 4 cilindros correcto. Medición de holguras dentro de tolerancia.'],
                [$pe2, 80.00, 'Diagnóstico de fallas por compresión y chispa. Correcta identificación de culata deformada.'],
            ]],
            [8, $grupoFrenoA, 'Inscrito', [
                [$pe1, 82.00, 'Ajuste de frenos de tambor según especificaciones. Sangrado del sistema hidráulico correcto.'],
                [$pe2, 79.00, null],
            ]],
            // ── Mecánica Año 3 ─────────────────────────────────────────────
            [9, $grupoMotorA, 'Inscrito', [
                [$pe1, 95.00, 'Mejor desempeño del grupo. Diagnóstico electrónico avanzado con scanner OBD-II y osciloscopio automotriz.'],
                [$pe2, 93.00, 'Proyecto de reparación completa de motor documentado impecablemente. Informe técnico profesional.'],
                [$pe3, 96.00, 'Calificación más alta de todos los grupos este año académico. Examen teórico-práctico sobresaliente.'],
            ]],
            [9, $grupoFrenoA, 'Inscrito', [
                [$pe1, 91.00, 'Alineación computarizada y balanceo dinámico realizados sin observaciones. Geometría de dirección perfecta.'],
                [$pe2, 89.50, 'Diagnóstico y reparación de sistema ABS. Correcta interpretación de códigos de falla.'],
            ]],
            // ── Computación Año 1 — nuevos estudiantes ─────────────────────
            [10, $grupoRedesA, 'Inscrito', [
                [$pe1, 80.00, 'Buen desempeño inicial. Comprende el modelo OSI y protocolos básicos de comunicación.'],
                [$pe2, 77.50, null],
            ]],
            [10, $grupoProg1A, 'Inscrito', [
                [$pe1, 72.00, 'Comprende estructuras de control. Necesita mejorar en manejo de excepciones y errores.'],
            ]],
            [11, $grupoRedesA, 'Retirado', [
                [$pe1, 55.00, 'Se retiró durante el segundo parcial por motivos personales. Solo rindió el primer parcial.'],
            ]],
            [11, $grupoProg1A, 'Inscrito', [
                [$pe1, 81.00, 'Buena aptitud para la programación. Resuelve ejercicios de manera creativa con listas.'],
                [$pe2, 84.00, 'Destaca en funciones y estructuras de datos. Proyecto de lista de tareas bien implementado.'],
            ]],
            // ── Computación Año 2 — nuevo estudiante ──────────────────────
            [12, $grupoProg2A, 'Inscrito', [
                [$pe1, 74.00, 'Comprende POO. Herencia correcta aunque con errores puntuales en sobrecarga de métodos.'],
                [$pe2, 79.00, 'Mejoró en patrón MVC. Aplicación de escritorio funcional entregada sin errores.'],
            ]],
            [12, $grupoSOA, 'Inscrito', [
                [$pe1, 71.00, null],
                [$pe2, 68.00, 'Dificultades en configuración avanzada de Apache y Nginx. Se recomienda práctica adicional.'],
            ]],
            // ── Computación Año 3 — nuevos estudiantes ────────────────────
            [13, $grupoDBA, 'Inscrito', [
                [$pe1, 86.00, 'Diseño normalizado hasta 3FN correcto. Relaciones y claves foráneas bien definidas.'],
                [$pe2, 88.00, 'Implementación de vistas e índices en PostgreSQL eficiente y bien documentada.'],
            ]],
            [13, $grupoSegInfoA, 'Inscrito', [
                [$pe1, 79.00, 'Fundamentos de criptografía asimétrica comprendidos. Aplica buenas prácticas de hardening.'],
                [$pe2, 82.00, 'Ejercicio de ethical hacking en entorno simulado completado con éxito y reporte correcto.'],
            ]],
            [3, $grupoSegInfoA, 'Inscrito', [
                [$pe1, 91.00, 'Destacado en análisis de vulnerabilidades. Informe técnico de penetration testing muy completo.'],
                [$pe2, 89.00, null],
                [$pe3, 93.00, 'Mejor del grupo. Proyecto final: implementación de SIEM con alertas automatizadas en tiempo real.'],
            ]],
            // ── Electricidad Año 1 — nuevo estudiante ─────────────────────
            [4, $grupoInstalA, 'Inscrito', [
                [$pe1, 69.00, null],
                [$pe2, 74.00, 'Mejoró en cálculo de conductores y protecciones. Maqueta de instalación residencial completa.'],
            ]],
            [14, $grupoCircA, 'Inscrito', [
                [$pe1, 67.00, 'Comprende leyes de Kirchhoff. Necesita reforzar análisis de circuitos RC con capacitores.'],
                [$pe2, 72.00, 'Laboratorio de fasores completado satisfactoriamente. Mejoró en análisis de señales AC.'],
            ]],
            [14, $grupoInstalA, 'Inscrito', [
                [$pe1, 75.00, 'Buen manejo de normativa NB 777. Cálculo de cargas residenciales correcto.'],
                [$pe2, 78.00, 'Tablero de distribución monofásico instalado correctamente dentro de norma.'],
            ]],
            // ── Electricidad Año 3 — nuevo estudiante ─────────────────────
            [15, $grupoAutoA, 'Inscrito', [
                [$pe1, 83.00, 'Programación de PLC Siemens S7-1200. Diagrama Ladder sin errores lógicos de control.'],
                [$pe2, 85.00, 'Proyecto de banda transportadora con sensor de conteo implementado correctamente.'],
                [$pe3, 87.00, 'HMI básico en WinCC para supervisión de planta funcional. Examen final aprobado con distinción.'],
            ]],
            // ── Mecánica Año 1 — nuevos estudiantes ───────────────────────
            [16, $grupoMecBasA, 'Inscrito', [
                [$pe1, 74.00, 'Buen manejo de herramientas de taller. Identifica torques y especificaciones del fabricante.'],
                [$pe2, 77.00, 'Mejoró en lectura de manuales técnicos y uso de calibre vernier.'],
            ]],
            [17, $grupoMecBasA, 'Inscrito', [
                [$pe1, 61.00, 'Necesita reforzar identificación de materiales y herramientas de precisión de taller.'],
                [$pe2, 67.00, 'Mejora progresiva. Correcto uso del micrómetro y calibre vernier en la segunda evaluación.'],
            ]],
            // ── Mecánica Año 2 — nuevo estudiante ─────────────────────────
            [18, $grupoMotorA, 'Inscrito', [
                [$pe1, 80.00, 'Desmontaje de motor correcto. Medición de holguras dentro de tolerancia especificada.'],
                [$pe2, 83.00, 'Diagnóstico de falla por compresión resuelto. Informe técnico claro y bien redactado.'],
            ]],
            [18, $grupoFrenoA, 'Inscrito', [
                [$pe1, 76.00, null],
                [$pe2, 79.00, 'Sangrado de frenos hidráulicos correcto. Ajuste de frenos de tambor según especificaciones.'],
            ]],
            // ── Mecánica Año 3 — nuevo estudiante + José Luis en ElecAut ──
            [19, $grupoElecAutA, 'Inscrito', [
                [$pe1, 88.00, 'Lectura de diagrama eléctrico del vehículo correcta. Diagnóstico con scanner OBD-II preciso.'],
                [$pe2, 86.00, 'Identificación de fallas en sensores MAP y MAF. Interpretación de códigos DTC sin errores.'],
                [$pe3, 90.00, 'Proyecto de diagnóstico eléctrico integral sobresaliente. Examen final aprobado con distinción.'],
            ]],
            [19, $grupoMotorA, 'Inscrito', [
                [$pe1, 84.00, 'Reparación de culata y rectificado de válvulas documentados de manera correcta y detallada.'],
                [$pe2, 87.00, 'Sincronización de distribución y ajuste de árbol de levas impecables. Prueba de compresión exitosa.'],
            ]],
            [9, $grupoElecAutA, 'Inscrito', [
                [$pe1, 93.00, 'Diagnóstico avanzado con osciloscopio automotriz. Señales de sensores interpretadas sin errores.'],
                [$pe2, 91.00, null],
                [$pe3, 95.00, 'Mejor del grupo. Sistema CAN BUS analizado y falla identificada mediante diagnóstico diferencial.'],
            ]],
        ];

        foreach ($inscData as [$estIdx, $grupo, $estadoNom, $calificaciones]) {
            $inscripcion = InscripcionProduccion::firstOrCreate(
                ['estudiante_id' => $estudiantes[$estIdx]->id, 'grupo_id' => $grupo->id],
                [
                    'fecha_inscripcion' => '2026-02-03',
                    'anio_estudio'      => $estudiantes[$estIdx]->anio_estudio,
                    'estado_id'         => $estados['inscripcion.' . $estadoNom]->id,
                    'observacion'       => null,
                ]
            );

            foreach ($calificaciones as [$pe, $valor, $obs]) {
                Calificacion::firstOrCreate(
                    ['inscripcion_id' => $inscripcion->id, 'periodo_evaluacion_id' => $pe->id],
                    ['valor' => $valor, 'observacion' => $obs]
                );
            }
        }

        // ── Resumen ────────────────────────────────────────────────────────────
        $this->command->info('');
        $this->command->info('✓ SistemaBaseSeeder completado.');
        $this->command->table(
            ['Rol', 'Email', 'Contraseña'],
            [
                ['super_admin', 'admin@mtp.edu.bo',          'password'],
                ['Profesor',    'juan.mamani@mtp.edu.bo',    'password'],
                ['Profesor',    'patricia.lopez@mtp.edu.bo', 'password'],
                ['Profesor',    'roberto.flores@mtp.edu.bo', 'password'],
                ['Profesor',    'carmen.vargas@mtp.edu.bo',  'password'],
                ['Profesor',    'diego.huanca@mtp.edu.bo',   'password'],
                ['Estudiante',  'maria.quispe@mtp.edu.bo',   'password'],
                ['Estudiante',  'carlos.condori@mtp.edu.bo', 'password'],
                ['Estudiante',  'ana.flores@mtp.edu.bo',     'password'],
                ['Estudiante',  'fernando.apaza@mtp.edu.bo', 'password'],
                ['Estudiante',  'lucia.torrico@mtp.edu.bo',  'password'],
                ['Estudiante',  'rodrigo.zenteno@mtp.edu.bo','password'],
                ['Estudiante',  'elena.camacho@mtp.edu.bo',  'password'],
                ['Estudiante',  'miguel.poma@mtp.edu.bo',    'password'],
                ['Estudiante',  'valeria.marca@mtp.edu.bo',  'password'],
                ['Estudiante',  'jose.soria@mtp.edu.bo',     'password'],
                ['Estudiante',  'kevin.mamani@mtp.edu.bo',   'password'],
                ['Estudiante',  'daniela.choque@mtp.edu.bo', 'password'],
                ['Estudiante',  'sebastian.ticona@mtp.edu.bo','password'],
                ['Estudiante',  'lorena.villca@mtp.edu.bo',  'password'],
                ['Estudiante',  'hector.callisaya@mtp.edu.bo','password'],
                ['Estudiante',  'pamela.flores@mtp.edu.bo',  'password'],
                ['Estudiante',  'bruno.limachi@mtp.edu.bo',  'password'],
                ['Estudiante',  'jimena.quispe@mtp.edu.bo',  'password'],
                ['Estudiante',  'natalia.mamani@mtp.edu.bo', 'password'],
                ['Estudiante',  'omar.ramos@mtp.edu.bo',     'password'],
            ]
        );
        $this->command->info('');
        $this->command->line('📊 Datos creados:');
        $this->command->line('  • Roles: 3 | Colegio: 1 | Aulas: 5 | Estados: 19');
        $this->command->line('  • Carreras: 3 | Cursos: 14 | Planes curriculares: 3');
        $this->command->line('  • Año académico: 1 | Períodos: 3 | Períodos evaluación: 3');
        $this->command->line('  • Profesores: 5 | Estudiantes: 20 (años 1, 2, 3 en las 3 carreras)');
        $this->command->line('  • Grupos: 14 | Horarios: 26 | Inscripciones: ~35 | Calificaciones: ~77');
        $this->command->line('  • Preinscripciones: 18 (15 aprobadas, 1 pendiente, 3 rechazadas sin cuenta)');
        $this->command->line('');
        $this->command->line('✅ Accede en http://localhost:8000/sistema');
    }
}
