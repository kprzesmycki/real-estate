<?php

namespace App\Console\Commands;

use App\Models\Source;
use App\Sources\Exceptions\ParseException;
use App\Sources\ListingImporter;
use App\Sources\SourceManager;
use Illuminate\Console\Command;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Sleep;
use InvalidArgumentException;

use function Laravel\Prompts\select;
use function Laravel\Prompts\spin;
use function Laravel\Prompts\text;

class ScrapeListings extends Command
{
    protected $signature = 'listings:scrape
        {source? : Klucz portalu, np. otodom}
        {--url= : Adres wyszukiwania z portalu}
        {--pages=1 : Liczba stron do pobrania (maksymalnie 10)}';

    protected $description = 'Pobiera oferty z portalu i zapisuje je w bazie';

    public function handle(SourceManager $sources, ListingImporter $importer): int
    {
        $key = $this->argument('source');

        if (! is_string($key)) {
            $key = (string) select(
                label: 'Z którego portalu pobrać oferty?',
                options: $sources->keys(),
            );
        }

        try {
            $adapter = $sources->adapter($key);
        } catch (InvalidArgumentException) {
            $this->error("Nieznany portal: {$key}");

            return self::FAILURE;
        }

        $url = $this->option('url');

        if (! is_string($url) || $url === '') {
            $url = text(
                label: 'Adres wyszukiwania z portalu',
                placeholder: 'https://www.otodom.pl/pl/wyniki/...',
                required: true,
                validate: fn (string $value) => filter_var($value, FILTER_VALIDATE_URL) ? null : 'Podaj poprawny adres URL.',
            );
        }

        $pages = max(1, min(10, (int) $this->option('pages')));

        $source = Source::firstOrCreate(
            ['key' => $adapter->key()],
            ['name' => $adapter->name()],
        );

        $stats = ['created' => 0, 'updated' => 0, 'unchanged' => 0, 'price_changes' => 0];

        try {
            for ($page = 1; $page <= $pages; $page++) {
                if ($page > 1) {
                    Sleep::for(random_int(2000, 5000))->milliseconds();
                }

                $listings = spin(
                    fn () => $adapter->fetchPage($url, $page),
                    "Pobieram stronę {$page} z {$adapter->name()}...",
                );

                if ($listings->isEmpty()) {
                    $this->warn("Strona {$page} nie zawiera ofert, kończę.");
                    break;
                }

                foreach ($listings as $listing) {
                    $result = $importer->import($source, $listing);
                    $stats[$result->outcome->value]++;

                    if ($result->priceChanged) {
                        $stats['price_changes']++;
                    }
                }
            }
        } catch (ParseException|RequestException|ConnectionException $e) {
            $source->increment('consecutive_failures');
            $source->update(['last_error' => $e->getMessage()]);
            $this->error("Pobieranie nie powiodło się: {$e->getMessage()}");

            return self::FAILURE;
        }

        $source->update([
            'last_success_at' => now(),
            'consecutive_failures' => 0,
            'last_error' => null,
        ]);

        $this->table(['Wynik', 'Liczba'], [
            ['Nowe oferty', $stats['created']],
            ['Zmienione', $stats['updated']],
            ['Bez zmian', $stats['unchanged']],
            ['Zmiany ceny', $stats['price_changes']],
        ]);

        return self::SUCCESS;
    }
}
