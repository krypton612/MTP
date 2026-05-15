# PERMISSIONS.md — Roles y Permisos del Sistema MTP

Documentación técnica de roles, permisos y control de acceso implementado con **FilamentShield** y **Spatie Permissions**.

---

## Tabla de Contenidos

1. [Roles del Sistema](#roles-del-sistema)
2. [Matriz de Permisos por Rol](#matriz-de-permisos-por-rol)
3. [Permisos Granulares (CRUD + Custom)](#permisos-granulares-crud--custom)
4. [Control de Acceso en Paneles](#control-de-acceso-en-paneles)
5. [Gestión de Roles (Para Administradores)](#gestión-de-roles-para-administradores)
6. [Sincronización de Permisos](#sincronización-de-permisos)

---

## Roles del Sistema

El sistema implementa **4 roles principales:**

### 1. `super_admin` (Administrador General)

**Nativo de FilamentShield** — Asignado automáticamente durante la instalación.

**Descripción:** Acceso total a todas las funcionalidades del sistema.

**Características:**
- ✅ Acceso al panel `/sistema` (admin)
- ✅ Gestionar todas las entidades (CRUD completo)
- ✅ Crear y editar usuarios
- ✅ Asignar roles y permisos
- ✅ Acceder a Roles y Permisos (FilamentShield)
- ✅ Restaurar registros eliminados (soft delete)
- ✅ Eliminar permanentemente registros

**Asignación:**
```bash
php artisan tinker
$user = App\Models\User::find(1);
$user->assignRole('super_admin');
```

---

### 2. `Profesor`

**Descripción:** Acceso limitado. Solo ve sus grupos asignados y gestiona calificaciones.

**Características:**
- ✅ Acceso al panel `/profesor`
- ✅ Ver sus grupos asignados
- ✅ Crear y editar calificaciones de sus estudiantes
- ✅ Ver estudiantes inscritos en sus grupos
- ❌ No puede editar grupos, períodos, carreras, etc.
- ❌ No puede ver grupos de otros profesores
- ❌ No puede modificar datos de otros usuarios

**Entidades Visibles:**
- Mis Grupos (lectura)
- Calificaciones (crear/editar propias)
- Períodos de Evaluación (lectura)

**Restricciones de Código:**
```php
// En ProfesoresTable/GruposTable:
->modifyQueryUsing(fn (Builder $query) => 
    $query->whereHas('profesor.persona.user', 
        fn (Builder $q) => $q->where('user_id', auth()->id())
    )
)
```

---

### 3. `Estudiante`

**Descripción:** Acceso de solo lectura a sus propios datos.

**Características:**
- ✅ Acceso al panel `/estudiante`
- ✅ Ver sus inscripciones
- ✅ Ver sus calificaciones
- ✅ Ver sus certificaciones
- ❌ No puede modificar nada
- ❌ No puede ver datos de otros estudiantes
- ❌ No puede ver grupos ni profesores

**Entidades Visibles:**
- Mis Inscripciones (lectura)
- Mis Calificaciones (lectura)
- Mis Certificaciones (lectura)

**Restricciones de Código:**
```php
// Las páginas del estudiante filtran por estudiante_id actual
$student = auth()->user()->persona->estudiante;
$query->where('estudiante_id', $student->id);
```

---

### 4. `admin` (Depreciado, usar `super_admin`)

Antiguamente existía un rol genérico "admin". Se recomienda usar siempre `super_admin` que es el estándar de FilamentShield.

---

## Matriz de Permisos por Rol

| Funcionalidad | super_admin | Profesor | Estudiante | Anónimo |
|---|:---:|:---:|:---:|:---:|
| **Acceso** | | | | |
| Panel Admin (`/sistema`) | ✅ | ❌ | ❌ | ❌ |
| Panel Profesor (`/profesor`) | ❌ | ✅ | ❌ | ❌ |
| Panel Estudiante (`/estudiante`) | ❌ | ❌ | ✅ | ❌ |
| Roles y Permisos | ✅ | ❌ | ❌ | ❌ |
| **Académico** | | | | |
| Carreras (CRUD) | ✅ | ❌ | ❌ | ❌ |
| Cursos (CRUD) | ✅ | ❌ | ❌ | ❌ |
| Grupos (CRUD) | ✅ | ❌ | ❌ | ❌ |
| Grupos - Ver asignados | ✅ | ✅ | ❌ | ❌ |
| Plan Curricular (CRUD) | ✅ | ❌ | ❌ | ❌ |
| Períodos (CRUD) | ✅ | ❌ | ❌ | ❌ |
| Períodos de Evaluación (CRUD) | ✅ | ❌ | ❌ | ❌ |
| **Personal** | | | | |
| Personas (CRUD) | ✅ | ❌ | ❌ | ❌ |
| Estudiantes (CRUD) | ✅ | ❌ | ❌ | ❌ |
| Profesores (CRUD) | ✅ | ❌ | ❌ | ❌ |
| **Gestión** | | | | |
| Inscripciones (CRUD) | ✅ | ❌ | ❌ | ❌ |
| Preinscripciones (CRUD) | ✅ | ❌ | ❌ | ❌ |
| Calificaciones - Crear | ✅ | ✅* | ❌ | ❌ |
| Calificaciones - Ver | ✅ | ✅* | ✅* | ❌ |
| Certificaciones (CRUD) | ✅ | ❌ | ❌ | ❌ |
| **Administración** | | | | |
| Años (CRUD) | ✅ | ❌ | ❌ | ❌ |
| Colegios (CRUD) | ✅ | ❌ | ❌ | ❌ |
| Aulas (CRUD) | ✅ | ❌ | ❌ | ❌ |
| Estados (CRUD) | ✅ | ❌ | ❌ | ❌ |
| Usuarios (CRUD) | ✅ | ❌ | ❌ | ❌ |

**Notas:**
- `✅` = Acceso permitido
- `❌` = Acceso denegado
- `✅*` = Acceso limitado a datos propios

---

## Permisos Granulares (CRUD + Custom)

FilamentShield genera automáticamente permisos para cada recurso. Estructura:

```
view_{resource}              → Ver listado
view_any_{resource}          → Ver listado (plural)
create_{resource}            → Crear
update_{resource}            → Editar
delete_{resource}            → Eliminar (soft delete)
restore_{resource}           → Restaurar (soft delete)
force_delete_{resource}      → Eliminar permanentemente
```

### Ejemplo: Permisos del Resource "Grupo"

```
view_grupo                   → Ver un grupo específico
view_any_grupo              → Ver lista de grupos
create_grupo                → Crear grupo
update_grupo                → Editar grupo
delete_grupo                → Eliminar grupo (soft)
restore_grupo               → Restaurar grupo
force_delete_grupo          → Eliminar permanentemente
```

### Asignación de Permisos a Roles

**Método 1: Desde Panel (`/sistema`)**

1. Roles y Permisos → Roles → [Editar rol]
2. Marcar/desmarcar permisos
3. Guardar

**Método 2: Código (Tinker)**

```bash
php artisan tinker

$role = Spatie\Permission\Models\Role::where('name', 'Profesor')->first();

// Asignar permiso individual
$role->givePermissionTo('view_any_grupo');
$role->givePermissionTo('create_calificacion');

// Asignar múltiples permisos
$role->syncPermissions(['view_any_grupo', 'create_calificacion', 'update_calificacion']);

// Remover permiso
$role->revokePermissionTo('delete_grupo');
```

---

## Control de Acceso en Paneles

### Panel Admin (`/sistema`)

**Requisito:** `super_admin`

**Comportamiento:**
- Carga automáticamente al acceder con rol super_admin
- Muestra todos los recursos (Académico, Personal, Gestión, Administración, Configuración)
- Permite CRUD completo en todas las entidades

**Middleware:**
```php
// En /app/Filament/Admin/AdminPanel.php
->middleware([
    'web',
    \Illuminate\Session\Middleware\StartSession::class,
])
->authMiddleware([
    \Filament\Http\Middleware\Authenticate::class,
])
```

### Panel Profesor (`/profesor`)

**Requisito:** `Profesor`

**Comportamiento:**
- Carga automáticamente al acceder con rol Profesor
- Muestra solo:
  - Mis Grupos (lectura)
  - Calificaciones (crear/editar propias)
- Filtra automáticamente por profesor actual

**Código de Restricción:**
```php
// En ProfesoresTable.php
public static function configure(Table $table): Table
{
    return $table
        ->query(
            fn () => GrupoQuery::where('profesor_id', auth()->user()->profesor->id)
        )
        // ... resto de configuración
}
```

### Panel Estudiante (`/estudiante`)

**Requisito:** `Estudiante`

**Comportamiento:**
- Carga automáticamente al acceder con rol Estudiante
- Muestra solo:
  - Mis Inscripciones (lectura)
  - Mis Calificaciones (lectura)
  - Mis Certificaciones (lectura)
- Filtra automáticamente por estudiante actual

**Código de Restricción:**
```php
// En EstudiantesTable.php
public static function configure(Table $table): Table
{
    return $table
        ->query(
            fn () => InscripcionProduccion::where('estudiante_id', 
                auth()->user()->persona->estudiante->id
            )
        )
        // ... resto de configuración
}
```

---

## Gestión de Roles (Para Administradores)

### Crear Nuevo Rol

**Desde Panel:**

1. Acceder a `/sistema` como `super_admin`
2. Roles y Permisos → Roles → Crear
3. Ingresar:
   - **Nombre:** ej. "Coordinador"
   - **Guard:** web (por defecto)
   - **Permisos:** Marcar los permisos a asignar
4. Guardar

**Desde Tinker:**

```bash
php artisan tinker

$role = Spatie\Permission\Models\Role::create([
    'name' => 'Coordinador',
    'guard_name' => 'web',
]);

// Asignar permisos
$role->givePermissionTo(['view_any_grupo', 'view_any_calificacion']);
```

### Crear Permiso Custom

Si necesitas permisos específicos no generados por Shield:

```bash
php artisan tinker

$permission = Spatie\Permission\Models\Permission::create([
    'name' => 'generar_reporte',
    'guard_name' => 'web',
]);

// Asignar a rol
$role = Spatie\Permission\Models\Role::find(1);
$role->givePermissionTo('generar_reporte');
```

### Asignar Rol a Usuario

**Desde Panel:**

1. Roles y Permisos → Usuarios → [Editar]
2. Sección "Roles" → Marcar/desmarcar roles
3. Guardar

**Desde Tinker:**

```bash
php artisan tinker

$user = App\Models\User::find(1);
$user->assignRole('super_admin');

# O múltiples roles
$user->syncRoles(['super_admin', 'Profesor']);
```

### Verificar Permisos de Usuario

```bash
php artisan tinker

$user = App\Models\User::find(1);

# Ver roles
$user->roles;

# Ver permisos heredados de roles
$user->permissions;

# Verificar si tiene permiso
$user->hasPermissionTo('create_grupo');

# Verificar si tiene rol
$user->hasRole('super_admin');
```

---

## Sincronización de Permisos

### Regenerar Permisos de FilamentShield

Cuando agregues nuevos Resources, ejecuta:

```bash
php artisan shield:generate --all
```

Esto crea automáticamente permisos CRUD para todos los Resources registrados en Filament.

### Comando Manual (Si Necesitas Ajustes)

```bash
# Regenerar permisos para un recurso específico
php artisan shield:generate --resource=GrupoResource

# Ver estado de permisos
php artisan shield:show
```

### Si Necesitas Resetear Todos los Permisos

```bash
# PELIGRO: Borra todos los roles y permisos
php artisan shield:reset

# Luego regenerar
php artisan shield:generate --all
```

---

## Seguridad y Restricciones

### Principios Implementados

1. **Principio de Menor Privilegio:**
   - Cada rol tiene solo los permisos necesarios
   - Profesor no puede ver datos de otros profesores
   - Estudiante solo ve sus propios datos

2. **Filtrado Automático por Rol:**
   ```php
   // Las queries se filtran automáticamente
   ->modifyQueryUsing(fn (Builder $query) => 
       $query->where('profesor_id', auth()->user()->profesor->id)
   )
   ```

3. **Auditoría (Opcional):**
   - Todos los cambios se registran en el sistema
   - Implementar con paquete `spatie/laravel-activity-log`

### Restricciones Especiales

**Profesor No Puede:**
- Ver grupos de otros profesores
- Editar inscripciones
- Crear estudiantes o cambiar carreras
- Acceder al panel admin

**Estudiante No Puede:**
- Modificar calificaciones
- Ver datos de otros estudiantes
- Crear inscripciones
- Acceder a funciones administrativas

---

## Troubleshooting de Permisos

### "No tengo permiso para acceder"

```bash
# Verificar permisos del usuario
php artisan tinker
$user = App\Models\User::find(1);
$user->hasPermissionTo('view_grupo');

# Asignar permiso directamente
$user->givePermissionTo('view_grupo');
```

### "FilamentShield no genera permisos para mi Resource"

```bash
# Regenerar todos los permisos
php artisan shield:generate --all

# Verificar que tu Resource esté registrado en AdminPanelProvider
# archivo: app/Providers/Filament/AdminPanelProvider.php
```

### "Cambié permisos pero no se ven reflejados"

```bash
# Limpiar caché de permisos
php artisan permission:cache-reset

# Luego recargar la aplicación
php artisan cache:clear
```

---

## Configuración de FilamentShield

Archivo: `config/filament-shield.php`

Claves importantes:

```php
'shield_resource' => [
    'slug' => 'shield/roles',              // URL de acceso
    'show_model_path' => true,             // Mostrar ruta de modelo
    'cluster' => AdministracionCluster::class,  // Agrupar bajo cluster
    'tabs' => [
        'pages' => true,      // Mostrar permisos de páginas
        'widgets' => true,    // Mostrar permisos de widgets
        'resources' => true,  // Mostrar permisos de recursos
        'custom_permissions' => true,  // Mostrar permisos custom
    ],
],

'user_model' => App\Models\User::class,

'guard_names' => ['web'],  // Guards a usar
```

---

## Resumen de Flujo de Permisos

```
1. Usuario intenta acceder a /sistema
   ↓
2. Middleware verifica rol (super_admin)
   ↓
3. Si tiene permiso → Carga panel
   Si NO → Redirige a login
   ↓
4. Usuario intenta hacer acción (CRUD)
   ↓
5. Middleware verifica permiso granular (view_grupo, create_grupo, etc.)
   ↓
6. Si tiene permiso → Ejecuta acción
   Si NO → Muestra error 403
```

---

## Referencias

- [Spatie Permissions Docs](https://spatie.be/docs/laravel-permission)
- [FilamentShield Docs](https://filamentphp.com/plugins/behan-salleh-shield)
- [Filament Authorization](https://filamentphp.com/docs/3.x/panels/resources/authorization)

---

**Última actualización:** Mayo 2026  
**Versión:** 1.0  
**Sistema:** MTP v1.0 + FilamentShield + Spatie Permissions
