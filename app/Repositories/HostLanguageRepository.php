<?php

namespace App\Repositories;


use App\Models\HostLanguage;
use App\Repositories\Interfaces\HostLanguageRepositoryInterface;
use Illuminate\Database\Eloquent\Model;

class HostLanguageRepository implements HostLanguageRepositoryInterface
{
    public function updateOrCreate(string $user_id, int $level): ?Model
    {
        return HostLanguage::updateOrCreate(
            ['user_id' => $user_id],
            [
                'proficiency_level' => $level,
                'user_id' => $user_id
            ]
        );
    }
}
