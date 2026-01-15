<?php

declare(strict_types=1);

namespace OnrampLab\ComposerPackageStarter\Tests;

use OnrampLab\ComposerPackageStarter\Example;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[CoversClass(Example::class)]
final class ExampleTest extends TestCase
{
    #[Test]
    public function helloReturnsGreeting(): void
    {
        $example = new Example('Test');
        $this->assertSame('Hello from Test to World!', $example->hello());
    }

    #[Test]
    public function helloWithCustomName(): void
    {
        $example = new Example('Test');
        $this->assertSame('Hello from Test to Developer!', $example->hello('Developer'));
    }

    #[Test]
    public function getCompanyInfoReturnsCorrectData(): void
    {
        $info = Example::getCompanyInfo();

        $this->assertSame('OnrampLab', $info['name']);
        $this->assertSame(2015, $info['founded']);
        $this->assertSame('Lawrence Ng', $info['founder']);
        $this->assertContains('Los Angeles', $info['offices']);
        $this->assertIsArray($info['offices']);
        $this->assertArrayHasKey('expertise', $info);
        $this->assertArrayHasKey('technologies', $info);
        $this->assertArrayHasKey('ai_solutions', $info['expertise']);
    }
}
