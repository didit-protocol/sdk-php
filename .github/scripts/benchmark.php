<?php

declare(strict_types=1);

use Didit\Core\Json;
use Didit\Core\RawResponse;
use Didit\Tests\Support\TestClient;
use Didit\Webhooks\Webhook;
use GuzzleHttp\Psr7\Response;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

// Use the same dependencies, fixture and harness for both source revisions.
$loader = require dirname(__DIR__, 2) . '/vendor/autoload.php';
$loader->setPsr4('Didit\\', $argv[1] . '/src');
$measured = (new ReflectionClass(Webhook::class))->getFileName();
if ($measured !== realpath($argv[1] . '/src/Webhooks/Webhook.php')) {
    throw new RuntimeException('Benchmark autoloaded a different source revision.');
}
$fields = [];
for ($i = 0; $i < 256; ++$i) {
    $fields["field_$i"] = str_repeat('é', 64);
}
$fields['timestamp'] = 0;
ksort($fields, SORT_STRING);
$raw = json_encode($fields, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES);
$canonical = json_encode($fields, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
$key = 'whsec_test_' . substr(hash('sha256', 'benchmark'), 0, 32);
$rawSig = hash_hmac('sha256', $raw, $key);
$v2Sig = hash_hmac('sha256', $canonical, $key);
$headers = ['X-Signature-V2' => $v2Sig];
$rawHeaders = ['X-Signature' => $rawSig, 'X-Signature-V2' => $v2Sig];
$response = new Response(200, [], " \n" . $raw . "\n");
$http = new class implements ClientInterface {
    public function sendRequest(RequestInterface $request): ResponseInterface
    {
        return new Response(200, [], '{}');
    }
};
$client = (new TestClient())->client(httpClient: $http);
$cases = [
    'reused HTTP client + JSON POST' => static fn () => $client->sessions->create(['workflow_id' => 'example']),
    'JSON encode' => static fn () => Json::encode($fields),
    'JSON decode' => static fn () => (new RawResponse($response))->parsedBody(),
    'raw X-Signature webhook verify' => static fn () => Webhook::verify($raw, $rawHeaders, $key, now: 0),
    'V2 webhook verify' => static fn () => Webhook::verify($raw, $headers, $key, now: 0),
];
foreach ($cases as $name => $run) {
    $run();
    $times = [];
    memory_reset_peak_usage(); // CI benchmarks use PHP 8.4.
    $baseline = memory_get_usage();
    for ($sample = 0; $sample < 9; ++$sample) {
        $start = hrtime(true);
        for ($i = 0; $i < 100; ++$i) {
            $run();
        }
        $times[] = (hrtime(true) - $start) / 100000;
    }
    $peak = memory_get_peak_usage() - $baseline;
    sort($times);
    printf("| %s | %.2f | %d |\n", $name, $times[4], $peak);
}
