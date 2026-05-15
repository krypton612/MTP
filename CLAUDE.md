# CLAUDE.md

Guía para Claude Code trabajando en este proyecto Laravel + Filament v4.

---

## Stack

- **Laravel** (backend, ORM, migraciones)
- **Filament v4** (admin panel, recursos CRUD, formularios, tablas)
- **Livewire** (componentes reactivos, base de Filament)

---

## Lo que Claude Code puede hacer aquí

- Crear modelos, migraciones y recursos Filament completos
- Agregar columnas a tablas existentes (migración + resource)
- Definir relaciones entre modelos y sus relation managers
- Modificar schemas de formularios y tablas en resources existentes
- Agregar validaciones, campos condicionales y lógica en closures
- Implementar soft deletes, búsqueda, filtros y acciones
- Resolver errores de lógica, relaciones y configuración de Filament

## Lo que Claude Code NO puede hacer

- Ejecutar migraciones (`php artisan migrate`) — las corre el desarrollador
- Ver el estado actual de la base de datos sin que se lo proporciones
- Acceder a la interfaz web ni tomar screenshots del panel
- Instalar paquetes nuevos sin que confirmes el `composer require`
- Saber qué datos hay en producción o staging

---

## Comandos principales

### Modelos y migraciones

```bash
# Crear modelo solo
php artisan make:model NombreModelo

# Crear modelo + migración + factory + resource Filament todo en uno
php artisan make:filament-resource NombreModelo --model --migration --factory

# Migración para tabla nueva
php artisan make:migration create_nombre_tabla_table --create=nombre_tabla

# Migración para agregar columna a tabla existente
php artisan make:migration add_columna_to_nombre_tabla_table --table=nombre_tabla

# Correr migraciones (ejecutar manualmente)
php artisan migrate
```

---

### Recursos Filament

```bash
# Resource básico para modelo existente
php artisan make:filament-resource NombreModelo

# Con columnas y campos auto-generados desde el modelo
php artisan make:filament-resource NombreModelo --generate

# Con soft deletes
php artisan make:filament-resource NombreModelo --soft-deletes

# Con página de vista (view además de create/edit/list)
php artisan make:filament-resource NombreModelo --view

# Todo junto: modelo + migración + factory + campos generados + soft deletes
php artisan make:filament-resource NombreModelo --model --migration --factory --generate --soft-deletes
```

#### Estructura generada de un resource

```
app/Filament/Resources/
└── CustomerResource.php
└── CustomerResource/
    ├── Pages/
    │   ├── CreateCustomer.php
    │   ├── EditCustomer.php
    │   ├── ListCustomers.php
    │   └── ViewCustomer.php      ← solo si usaste --view
    ├── Schemas/
    │   └── CustomerForm.php
    └── Tables/
        └── CustomersTable.php
```

---

### Páginas de resource — agregar páginas extra

Dentro de un resource ya existente se pueden agregar páginas individuales:

```bash
# Página de lista (ya generada por defecto, útil si se eliminó)
php artisan make:filament-page ListCustomers --resource=CustomerResource --type=ListRecords

# Página de creación
php artisan make:filament-page CreateCustomer --resource=CustomerResource --type=CreateRecord

# Página de edición
php artisan make:filament-page EditCustomer --resource=CustomerResource --type=EditRecord

# Página de vista (solo lectura, sin formulario editable)
php artisan make:filament-page ViewCustomer --resource=CustomerResource --type=ViewRecord

# Página completamente personalizada dentro de un resource
# Útil para dashboards, reportes o flujos especiales ligados a un modelo
php artisan make:filament-page ResumenCustomer --resource=CustomerResource
# → genera app/Filament/Resources/CustomerResource/Pages/ResumenCustomer.php
# → genera resources/views/filament/resources/customer-resource/pages/resumen-customer.blade.php
```

Las páginas custom dentro de un resource reciben automáticamente el `$record` del modelo si se registran en `getPages()` del resource con la ruta correspondiente.

---

### Páginas standalone (fuera de un resource)

Páginas Livewire propias del panel, sin estar atadas a un modelo:

```bash
# Página simple — dashboard, reportes, configuración general
php artisan make:filament-page Dashboard
php artisan make:filament-page ReporteVentas
php artisan make:filament-page Configuracion

# → genera app/Filament/Pages/Dashboard.php
# → genera resources/views/filament/pages/dashboard.blade.php
```

Estas páginas se registran automáticamente en el panel y aparecen en la navegación si se define `getNavigationLabel()`.

---

### Relation Managers

Permiten gestionar registros relacionados directamente desde la página de edición/vista del modelo padre:

```bash
# Sintaxis: make:filament-relation-manager <Resource> <relación> <columna a mostrar>
php artisan make:filament-relation-manager CustomerResource pedidos numero

# Con soft deletes en el modelo relacionado
php artisan make:filament-relation-manager CustomerResource pedidos numero --soft-deletes

# → genera app/Filament/Resources/CustomerResource/RelationManagers/PedidosRelationManager.php
```

El relation manager se registra en `getRelations()` del resource:

```php
public static function getRelations(): array
{
    return [
        RelationManagers\PedidosRelationManager::class,
    ];
}
```

---

### Widgets

Bloques visuales que se muestran en páginas del panel (stats, gráficas, tablas):

```bash
# Widget de estadísticas (tarjetas con números)
php artisan make:filament-widget ResumenVentasWidget --stats-overview
# → genera app/Filament/Widgets/ResumenVentasWidget.php
# Extiende Widgets\StatsOverviewWidget, define protected function getStats(): array

# Widget con tabla (lista de registros resumida)
php artisan make:filament-widget UltimosClientesWidget --table
# → extiende Widgets\TableWidget, define la tabla con columns() y query()

# Widget completamente personalizado (vista Blade libre)
php artisan make:filament-widget MapaWidget
# → genera app/Filament/Widgets/MapaWidget.php
# → genera resources/views/filament/widgets/mapa-widget.blade.php

# Widget dentro de un resource (aparece en las páginas de ese resource)
php artisan make:filament-widget StatsCustomerWidget --resource=CustomerResource --stats-overview
# → genera app/Filament/Resources/CustomerResource/Widgets/StatsCustomerWidget.php
```

Los widgets se registran en la página donde deben aparecer:

```php
// En ListCustomers.php o Dashboard.php
protected function getHeaderWidgets(): array
{
    return [
        CustomerResource\Widgets\StatsCustomerWidget::class,
    ];
}
```

---

### Acciones personalizadas

```bash
# Acción reutilizable standalone
php artisan make:filament-action EnviarCorreoAction
# → genera app/Filament/Actions/EnviarCorreoAction.php
```

Las acciones inline (en tablas o formularios) se definen directamente en el resource sin necesidad de un archivo separado.

---

### Clusters (agrupación de resources)

Agrupan varios resources bajo un mismo prefijo de URL y navegación:

```bash
php artisan make:filament-cluster Ventas
# → genera app/Filament/Clusters/Ventas.php

# Luego asignar resources al cluster:
# En cada resource: protected static ?string $cluster = Ventas::class;
```

---

### Exports e Imports (Filament v4)

```bash
# Clase de exportación (genera CSV/XLSX desde una tabla)
php artisan make:filament-exporter CustomerExporter --model=Customer

# Clase de importación (sube CSV para crear/actualizar registros)
php artisan make:filament-importer CustomerImporter --model=Customer
```

Se integran como acciones en la tabla del resource:

```php
// En el resource, dentro de table():
->headerActions([
    ExportAction::make()->exporter(CustomerExporter::class),
    ImportAction::make()->importer(CustomerImporter::class),
])
```

---

### Resumen de archivos generados por comando

| Comando | Archivos generados | Ubicación |
|---|---|---|
| `make:filament-resource` | Resource + Pages + Schemas + Tables | `app/Filament/Resources/` |
| `make:filament-page` (standalone) | Page + Blade view | `app/Filament/Pages/` |
| `make:filament-page` (en resource) | Page + Blade view | `app/Filament/Resources/XResource/Pages/` |
| `make:filament-relation-manager` | RelationManager | `app/Filament/Resources/XResource/RelationManagers/` |
| `make:filament-widget` | Widget (+ Blade si es custom) | `app/Filament/Widgets/` |
| `make:filament-widget` (en resource) | Widget | `app/Filament/Resources/XResource/Widgets/` |
| `make:filament-cluster` | Cluster | `app/Filament/Clusters/` |
| `make:filament-action` | Action | `app/Filament/Actions/` |
| `make:filament-exporter` | Exporter | `app/Filament/Exports/` |
| `make:filament-importer` | Importer | `app/Filament/Imports/` |

---

## Convenciones de código

### Nombres de variables — siempre completos

```php
// Correcto
$exception, $component, $record, $livewire, $configuration

// Incorrecto — nunca abreviar
$e, $comp, $rec, $lw, $cfg
```

Solo se permiten abreviaciones universales: `$id`, `$url`.

### API fluida

Todos los componentes usan `make()` + métodos encadenables:

```php
TextInput::make('nombre')
    ->label('Nombre completo')
    ->required()
    ->maxLength(255)
```

### Propiedades booleanas

```php
// Propiedad con prefijo is/has/can/should
protected bool | Closure $isDisabled = false;

// Setter: verbo, default true, pasar false para deshacer
public function disabled(bool | Closure $condition = true): static
{
    $this->isDisabled = $condition;
    return $this;
}

// Getter: castear a bool
public function isDisabled(): bool
{
    return (bool) $this->evaluate($this->isDisabled);
}
```

### Closures estáticas

Usar `static fn` cuando el closure no usa `$this`:

```php
->placeholder(static fn (Select $component): ?string => 
    $component->isDisabled() ? null : 'Seleccionar...'
)
```

### Resolución de clases

Usar `app()` en lugar de `new` para permitir extensión:

```php
app(RelationshipJoiner::class)->prepareQuery($relationship); // Correcto
new RelationshipJoiner()->prepareQuery($relationship);       // Evitar
```

### No usar `final` ni `readonly`

Las clases de Filament deben poder extenderse.

---

## Patrones de formularios y tablas

### Formulario típico

```php
Forms\Components\TextInput::make('nombre')
    ->required()
    ->maxLength(255),

Forms\Components\Select::make('estado')
    ->options(['activo' => 'Activo', 'inactivo' => 'Inactivo'])
    ->default('activo'),

Forms\Components\Textarea::make('descripcion')
    ->columnSpanFull(),
```

### Tabla típica

```php
Tables\Columns\TextColumn::make('nombre')
    ->searchable()
    ->sortable(),

Tables\Columns\BadgeColumn::make('estado')
    ->colors(['success' => 'activo', 'danger' => 'inactivo']),

Tables\Columns\TextColumn::make('created_at')
    ->dateTime('d/m/Y H:i')
    ->sortable(),
```

### Relación en formulario

```php
Forms\Components\Select::make('categoria_id')
    ->relationship('categoria', 'nombre')
    ->searchable()
    ->preload()
    ->required(),
```

---

## CSS — regla crítica

**Nunca usar clases Tailwind directamente en vistas Blade.** Todas las clases Tailwind van en archivos CSS con `@apply`:

```css
/* Correcto */
.fi-fo-campo-custom {
    @apply grid gap-y-2;
}
```

Prefijos de clases: `fi-` con código de paquete (`fi-fo-` forms, `fi-ta-` tables, `fi-ac-` actions).

---

## Cómo pedirle tareas a Claude Code

Para que Claude Code trabaje con precisión, proporcionar contexto suficiente:

**Bien:**
> "Agrega un campo `telefono` (string, nullable) al modelo `Customer`. Crea la migración y agrégalo al formulario y tabla del resource existente."

**Mal:**
> "Agrega un campo más al customer."

**Con relaciones:**
> "El modelo `Pedido` pertenece a `Cliente` (belongsTo). Crea el relation manager para verlo desde `ClienteResource`."

**Con lógica condicional:**
> "El campo `precio_descuento` solo debe mostrarse si `tiene_descuento` es true."