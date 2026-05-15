<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Override;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes, HasRoles;

    protected $fillable = [
        'persona_id',
        'name',
        'email',
        'password',
        'estado_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    public function persona(): BelongsTo
    {
        return $this->belongsTo(Persona::class);
    }

    public function estado(): BelongsTo
    {
        return $this->belongsTo(Estado::class);
    }

    #[Override]
    public function canAccessPanel(Panel $panel): bool
    {
        
        if (! $this->puedeIniciarSesion()) {
            return false;
        }

        if ($panel->getId() === 'sistema') {
            return $this->hasPermissionTo('AccessAdminPanel');
        }

        if ($panel->getId() === 'profesor') {
            return $this->hasPermissionTo('AccessProfesorPanel');
        }

        if ($panel->getId() === 'estudiante') {
            return $this->hasPermissionTo('AccessEstudiantePanel');
        }

        return true;
    }

    public function puedeIniciarSesion(): bool
    {
        return $this->estado()
            ->where('nombre', 'Activo')->exists();
    }
}
