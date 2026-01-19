<?php

use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Zenstruck\Foundry\Test\Factories;
use App\Kernel;

use function Zenstruck\Foundry\faker;

class FakerTest extends WebTestCase {

//    use Factories;

    protected KernelBrowser $client;

    static function getKernelClass(): string
    {
        return Kernel::class;
    }

    public function setUp(): void
    {
        $this->client = static::createClient();
    }

    public function test(): void {
//        $this->client->request('get','/');
        static::assertSame('dolore', faker()->word());
    }
    public function test2(): void {
        static::assertSame('distinctio', faker()->word());
    }

    public function test3(): void {
        // 924691
        static::assertSame('dolore', faker()->word());
    }
    public function test4(): void {
        // 924691
        static::assertSame('distinctio', faker()->word());
    }
}
