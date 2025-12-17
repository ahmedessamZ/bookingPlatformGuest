<?php

namespace App\Traits;


use App\Enum\MediaOptions;

class MediaConfiguration
{
    protected array $mime_types = [];
    protected bool $clear_others = false;

    public function __construct()
    {
        $this->mime_types = MediaOptions::images();
    }

    /**
     * @return array|string[]
     */
    public function getMimeTypes(): array
    {
        return $this->mime_types;
    }

    /**
     * @param array|string[] $mime_types
     */
    public function setMimeTypes(array $mime_types): void
    {
        $this->mime_types = $mime_types;
    }

    /**
     * @return bool
     */
    public function isClearOthers(): bool
    {
        return $this->clear_others;
    }

    /**
     * @param bool $clear_others
     */
    public function setClearOthers(bool $clear_others): void
    {
        $this->clear_others = $clear_others;
    }

}
