<?php 


namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class CurrencyConverter
{
    private $apiKey;

    // protected $baseUrl = 'https://free.currencyconverterapi.com/api/v7';
    protected $baseUrl = 'https://api.exchangerate.host';

    public function __construct(string $apiKey){
        $this->apiKey = $apiKey;


    }

    public function convert(string $from , string $to,float $amount = 1 ): float
    // {
    //     $response = Http::get("{$this->baseUrl}/convert", [
    //         'from' => $from,
    //         'to' => $to,
    //         'amount' => $amount,
    //     ]);

    //     // Decode response
    //     $result = $response->json();

    //     // Check for API or network failure
    //     if (!$response->successful()) {
    //         throw new \Exception("Failed to connect to currency API.");
    //     }

    //     // Check if the result key exists
    //     if (!isset($result['result'])) {
    //         // Debug the structure if something goes wrong
    //         Log::error('CurrencyConverter invalid response', ['response' => $result]);
    //         throw new \Exception("Currency pair {$from}_{$to} not found or API returned invalid data.");
    //     }

    //     return (float) $result['result'];
    // }

 { try {
        $response = Http::timeout(10)->get("{$this->baseUrl}/convert", [
            'from' => $from,
            'to' => $to,
            'amount' => $amount,
        ]);

        if (!$response->successful()) {
            Log::error('Currency API failed', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);
            throw new \Exception("Failed to connect to currency API.");
        }

        $result = $response->json();
        
        // Log the actual response to see its structure
        Log::info('Currency API Response', $result);

        // Try different possible response structures
        return (float) (
            $result['result'] ?? 
            $result['conversion_result'] ?? 
            $result['data']['result'] ?? 
            ($result['rates'][$to] ?? null) * $amount ??
            throw new \Exception("Invalid API response structure. Check logs.")
        );

    } catch (\Exception $e) {
        Log::error('Currency conversion error', [
            'from' => $from,
            'to' => $to,
            'error' => $e->getMessage()
        ]);
        throw $e;
    }
}
}