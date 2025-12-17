<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class LocalizeChineseFields extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'localize:chinese {--table= : Specific table to translate} {--limit=50 : Limit of records per table} {--batch=10 : Number of records in one API call} {--sleep=500 : Sleep time between API calls in milliseconds}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Translate English content to Chinese for multiple tables';

    /**
     * Table mapping configuration: table => [english_field => chinese_field]
     */
    protected $tableConfig = [
        'experiences' => [
            'title_en' => 'title_zh',
            'description_en' => 'description_zh',
            'description_stay_en' => 'description_stay_zh',
            'special_requests' => 'special_requests_zh',
            'food_menu_en' => 'food_menu_zh'
        ],
        'sliders' => [
            'title' => 'title_zh',
            'description_en' => 'description_zh',
            'tag_en' => 'tag_zh'
        ],
        'experience_amenities' => [
            'name_en' => 'name_zh'
        ],
        'categories' => [
            'title_en' => 'title_zh'
        ],
        'about_us' => [
            'title_en' => 'title_zh',
            'description_en' => 'description_zh'
        ],
        'areas' => [
            'name_en' => 'name_zh'
        ],
        'cities' => [
            'name_en' => 'name_zh'
        ],
        'countries' => [
            'name_en' => 'name_zh'
        ],
        'currencies' => [
            'name_en' => 'name_zh'
        ],
        'authors' => [
            'name_en' => 'name_zh'
        ],
        'blog' => [
            'title_en' => 'title_zh',
            'content_en' => 'content_zh'
        ],
        'b2b' => [
            'title_en' => 'title_zh',
            'content_en' => 'content_zh'
        ],
        'faqs' => [
            'question_en' => 'question_zh',
            'answer_en' => 'answer_zh'
        ],
        'feedback_questions' => [
            'question_en' => 'question_zh'
        ],
        'host_languages' => [
            'language_name_en' => 'language_name_zh'
        ]
    ];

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
     */
    public function handle()
    {
        $apiKey = env('OPENAI_API_KEY', '');

        if (!$apiKey) {
            $this->error('OpenAI API key is not configured. Please add OPENAI_API_KEY to your .env file.');
            return 1;
        }

        $specifiedTable = $this->option('table');
        $limit = (int)$this->option('limit');
        $batchSize = (int)$this->option('batch');
        $sleepTime = (int)$this->option('sleep') * 1000; // Convert to microseconds

        $tables = $specifiedTable ? [$specifiedTable] : array_keys($this->tableConfig);

        $this->info('Starting Chinese localization for ' . count($tables) . ' tables...');

        $totalTranslated = 0;
        $totalFailed = 0;

        foreach ($tables as $table) {
            if (!array_key_exists($table, $this->tableConfig)) {
                $this->warn("Table '{$table}' is not configured for translation. Skipping.");
                continue;
            }

            if (!Schema::hasTable($table)) {
                $this->warn("Table '{$table}' does not exist in the database. Skipping.");
                continue;
            }

            $this->info("\nProcessing '{$table}' table...");

            $fieldMappings = $this->tableConfig[$table];

            foreach ($fieldMappings as $englishField => $chineseField) {

                $this->info("  Translating '{$englishField}' to '{$chineseField}'...");

                // Get records that need translation
                $query = DB::table($table)
                    ->whereNotNull($englishField)
                    ->where(function ($q) use ($chineseField) {
                        $q->whereNull($chineseField)
                            ->orWhere($chineseField, '');
                    })
                    ->limit($limit);

                $records = $query->get();

                $recordCount = $records->count();

                if ($recordCount === 0) {
                    $this->info("    No records found needing translation for this field.");
                    continue;
                }

                $this->info("    Found {$recordCount} records to translate.");

                $bar = $this->output->createProgressBar($recordCount);
                $bar->start();

                $translated = 0;
                $failed = 0;

                // Process records in batches
                $chunks = $records->chunk($batchSize);

                foreach ($chunks as $chunk) {
                    $textsToTranslate = [];
                    $recordIds = [];

                    foreach ($chunk as $record) {

                        // Skip if text is empty or too short
                        if (empty($record->$englishField) || strlen($record->$englishField) < 2) {
                            $bar->advance();
                            continue;
                        }

                        $textsToTranslate[] = $record->$englishField;
                        $recordIds[] = $record->id;
                    }

                    if (empty($textsToTranslate)) {
                        continue;
                    }

                    try {
                        $translations = $this->batchTranslateWithOpenAI($textsToTranslate);

                        if (!empty($translations) && count($translations) === count($textsToTranslate)) {
                            foreach ($translations as $i => $translatedText) {
                                if (!empty($translatedText)) {
                                    DB::table($table)
                                        ->where('id', $recordIds[$i])
                                        ->update([$chineseField => $translatedText]);

                                    $translated++;

                                    // Log successful translation
                                    Log::info("Translated {$table} (ID {$recordIds[$i]}): '{$textsToTranslate[$i]}' to '{$translatedText}'");
                                } else {
                                    $failed++;
                                    Log::warning("Failed to translate {$table} (ID {$recordIds[$i]}): '{$textsToTranslate[$i]}'");
                                }
                                $bar->advance();
                            }
                        } else {
                            $failed += count($textsToTranslate);
                            Log::error("Batch translation failed for table {$table}");
                            foreach ($chunk as $record) {
                                $bar->advance();
                            }
                        }
                    } catch (\Exception $e) {
                        $failed += count($textsToTranslate);
                        Log::error("Error translating batch for table {$table}: " . $e->getMessage());
                        foreach ($chunk as $record) {
                            $bar->advance();
                        }
                    }

                    // Add delay between batches to avoid hitting API limits
                    usleep($sleepTime);
                }

                $bar->finish();
                $this->newLine();

                $this->info("    Completed: {$translated} translated, {$failed} failed.");

                $totalTranslated += $translated;
                $totalFailed += $failed;
            }
        }

        $this->newLine(2);
        $this->info("Translation completed for all tables.");
        $this->info("Total successfully translated: {$totalTranslated}");
        $this->info("Total failed translations: {$totalFailed}");

        return 0;
    }

    /**
     * Batch translate texts from English to Chinese using OpenAI API.
     *
     * @param array $texts
     * @return array|null
     */
    private function batchTranslateWithOpenAI(array $texts)
    {
        try {
            $apiKey = env('OPENAI_API_KEY', '');

            // Prepare the content for translation
            $content = "Translate the following English texts to Simplified Chinese. Return only the translations as a JSON array in the same order, with no additional text:\n\n";
            foreach ($texts as $index => $text) {
                $content .= ($index + 1) . ". " . $text . "\n";
            }

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
            ])->post('https://api.openai.com/v1/chat/completions', [
                'model' => 'gpt-4o',
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are a professional translator. Translate from English to Simplified Chinese. Return only the translated content as a JSON array of strings.'
                    ],
                    [
                        'role' => 'user',
                        'content' => $content
                    ]
                ],
                'temperature' => 0.3,
                'max_tokens' => 2000
            ]);

            if ($response->successful()) {
                $result = $response->json();
                $translationText = trim($result['choices'][0]['message']['content']);

                // Try to extract JSON array from the response
                preg_match('/\[.*\]/s', $translationText, $matches);
                if (isset($matches[0])) {
                    $translationText = $matches[0];
                }

                // Parse JSON response
                try {
                    $translations = json_decode($translationText, true);

                    // If translations is not an array or doesn't match count, handle the error
                    if (!is_array($translations) || count($translations) !== count($texts)) {
                        Log::error("Invalid translation response format: " . $translationText);

                        // Try to parse as lines if JSON failed
                        if (!is_array($translations)) {
                            $lines = explode("\n", $translationText);
                            $translations = [];
                            foreach ($lines as $line) {
                                // Remove numbers and punctuation at the beginning of lines
                                $line = preg_replace('/^\d+[\.\)]\s*/', '', trim($line));
                                if (!empty($line)) {
                                    $translations[] = $line;
                                }
                            }
                        }
                    }

                    return $translations;
                } catch (\Exception $e) {
                    Log::error("JSON parsing error: " . $e->getMessage() . " Response: " . $translationText);
                    return null;
                }
            } else {
                Log::error('OpenAI API error: ' . $response->body());
                return null;
            }
        } catch (\Exception $e) {
            Log::error('Exception during OpenAI translation: ' . $e->getMessage());
            return null;
        }
    }
}
