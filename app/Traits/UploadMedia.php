<?php

namespace App\Traits;


/**
 * Trait UploadMedia
 *
 * @package App\Foundation\Traits\Media
 * @extends InteractsWithMedia
 */
trait UploadMedia
{

    public function addAttachment($file, $collection_name = 'default', MediaConfiguration $options = null)
    {
        $options = $options ?? new MediaConfiguration();

        if ($options->isClearOthers()) $this->clearMediaCollection($collection_name);

        try {
            $uploader = $this->addMedia($file, $options->getMimeTypes())
                                ->withCustomProperties(['primary color'=>'red','s'=>'s']);
            return $uploader->toMediaCollection($collection_name);
        }catch (\Exception $e) {
            //dd($e->getMessage());
            /*TODO:*/
        }
    }

}
