<?php

namespace App\DTOs\User\Configuration;


use App\DTOs\Common\AbstractDTO;
use Illuminate\Support\Str;

class GetConfigurationDTO extends AbstractDTO
{
    private ?string $platform;
    private ?string $version;
    private ?string $type;

    /**
     * @return string
     */
    final public function getPlatform(): ?string
    {
        return $this->platform ? Str::lower($this->platform) : null;
    }

    /**
     * @return string|null
     */
    final public function getVersion(): ?string
    {
        return $this->version;
    }

    /**
     * @return string|null
     */
    final public function getType(): ?string
    {
        return $this->type;
    }

    /**
     * @return array
     */
    final public function toArray(): array
    {
        return [
            'platform' => $this->platform,
            'version' => $this->version,
            'type' => $this->type,
        ];
    }

    final protected function map(array $data): bool
    {
        $this->platform = $data['platform'];
        $this->version = $data['version'];
        $this->type = $data['type'];
        return true;
    }
}
