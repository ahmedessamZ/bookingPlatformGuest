<?php

namespace App\Console\Commands;

use App\Enum\ActivationType;
use App\Models\Experience;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ExperienceAddress extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'set:address';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return void
     */
    public function handle():void
    {

        $experiences = Experience::whereNotNull(['lat', "long"])->get();
        foreach ($experiences as $experience) {
            try {
                $latitude = $experience->lat;
                $longitude = $experience->long;
                $googleApiKey = env('GOOGLE_MAPS_API_KEY', ''); // Store your API key in .env file
                $url = "https://maps.googleapis.com/maps/api/geocode/json?latlng={$latitude},{$longitude}&key={$googleApiKey}";

                // Make the HTTP request
                $response = Http::get($url);

                if ($response->successful()) {
                    $data = $response->json();

                    $experience->update(['map_response' => $data, 'full_address' => $data['results'][0]['formatted_address']]);
                }
            } catch (Exception $exception) {
                Log::error('experience not updated lat and long', ['data' => $experience, 'exception' => $exception->getMessage()]);
            }

        }
    }
}
