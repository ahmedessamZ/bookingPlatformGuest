<?php


namespace App\Repositories;



use App\DTOs\Common\AbstractDTO;
use App\DTOs\User\ContactUs\StoreContactUsDTO;
use App\Models\ContactUs;
use App\Repositories\Interfaces\ContactUsRepositoryInterface;
use Illuminate\Database\Eloquent\Model;

class ContactUsRepository extends Repository implements ContactUsRepositoryInterface
//
{
    public function __construct(ContactUs $model)
    {
        parent::__construct($model);
    }

    public  function store(AbstractDTO $dto): ?Model
    {
        return $this->model->query()->create([
            'first_name' => $dto->getFirstName() ? $dto->getFirstName() : $dto->getName(),
            'email' => $dto->getEmail(),
            'subject' => $dto->getSubject(),
            'body' => $dto->getBody(),
            'app_type' => $dto->getRequestType(),
            'from_app' => $dto->getFromApp()
        ]);
    }
}
