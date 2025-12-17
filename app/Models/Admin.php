<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Admin extends Authenticatable implements HasMedia, FilamentUser
{
    use HasUuids, InteractsWithMedia, Notifiable;
    protected $fillable = [
        "name",
        'email',
        'password',
        'image_id',
        'is_super_admin',
        'activation',
        'role_id'
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('admin-avatar')
            ->registerMediaConversions(function (Media $media) {
                $this
                    ->addMediaConversion('thumb')
                    ->width(50)
                    ->height(50);
            });
    }


    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $attributes = [
        'activation'     => 0,
        'is_super_admin' => 0
    ];

    public function role(): HasOne
    {
        return $this->hasOne(Role::class, 'id', 'role_id');
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return true;
    }
}
