<?php

namespace App\Repositories\Interfaces;

use App\DTOs\User\Profile\HostLanguageDTO;
use Illuminate\Database\Eloquent\Model;

interface HostLanguageRepositoryInterface
{
public function updateOrCreate(string $user_id,int $level): ?Model;
}
