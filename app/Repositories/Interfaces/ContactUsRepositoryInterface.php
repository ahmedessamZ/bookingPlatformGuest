<?php

namespace App\Repositories\Interfaces;

use App\DTOs\Common\AbstractDTO;
use App\DTOs\User\ContactUs\StoreContactUsDTO;
use Illuminate\Database\Eloquent\Model;


interface ContactUsRepositoryInterface extends RepositoryInterface
{
    public function store(AbstractDTO $dto): ?Model;
}
