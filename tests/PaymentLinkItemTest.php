<?php

namespace PayOS\Tests;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\HttpFactory;
use GuzzleHttp\Psr7\Response;
use PayOS\Core\HTTPClient;
use PayOS\Crypto\CryptoProvider;
use PayOS\Models\V2\PaymentRequests\CreatePaymentLinkRequest;
use PayOS\Models\V2\PaymentRequests\PaymentLinkItem;
use PayOS\Models\V2\PaymentRequests\TaxPercentage;
use PayOS\PayOS;
use PHPUnit\Framework\TestCase;

class PaymentLinkItemTest extends TestCase
{
    public function testCreateSendsItemCodeAndTaxPercentage(): void
    {
        $data = ['paymentLinkId' => 'x', 'orderCode' => 1];
        $mock = new MockHandler([
            new Response(200, ['Content-Type' => 'application/json'], (string) json_encode([
                'code' => '00',
                'desc' => 'success',
                'data' => $data,
                'signature' => (new CryptoProvider())->createSignatureFromObj($data, 'k'),
            ])),
        ]);
        $guzzle = new Client(['handler' => HandlerStack::create($mock)]);
        $httpClient = new HTTPClient($guzzle, new HttpFactory(), new HttpFactory());
        $payos = new PayOS(clientId: 'c', apiKey: 'a', checksumKey: 'k', httpClient: $httpClient);

        $payos->paymentRequests->create(new CreatePaymentLinkRequest(
            orderCode: 1,
            amount: 1000,
            description: 'test',
            cancelUrl: 'http://localhost/cancel',
            returnUrl: 'http://localhost/return',
            items: [new PaymentLinkItem(
                name: 'a',
                quantity: 1,
                price: 1000,
                taxPercentage: TaxPercentage::EIGHT,
                itemCode: 'SP-001'
            )]
        ));

        $request = $mock->getLastRequest();
        $this->assertNotNull($request);
        $sentBody = json_decode((string) $request->getBody(), true);
        $this->assertSame('SP-001', $sentBody['items'][0]['itemCode']);
        $this->assertSame(8, $sentBody['items'][0]['taxPercentage']);
    }
}
