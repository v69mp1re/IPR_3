<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

class SimpleTest extends TestCase
{
    public function testOne(): void
    {
        $this->assertTrue(true);
    }
    
    public function testMath(): void
    {
        $this->assertEquals(4, 2 + 2);
    }
}
