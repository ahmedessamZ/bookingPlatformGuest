<?php

namespace App\DTOs\User\Configuration;


use App\DTOs\Common\AbstractDTO;
use Illuminate\Http\UploadedFile;

class UploadFileDTO extends AbstractDTO
{
    public ?UploadedFile $file;

    /**
     * @return UploadedFile|null
     */
    public function getFile(): ?UploadedFile
    {
        return $this->file;
    }

    /**
     * @param UploadedFile|null $file
     * @return UploadFileDTO
     */
    public function setFile(?UploadedFile $file): self
    {
        $this->file = $file;
        return $this;
    }


    final protected function map(array $data): bool
    {
        $this->file = isset($data['file']) ? $data['file'] : null;
        return true;
    }

    /**
     * @return array
     */
    final public function toArray(): array
    {
        return [
            'file' => $this->file,
        ];
    }
}
