<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../functions.php';

class FunctionsTest extends TestCase
{
    public function testCalculate3xPlus1ForOne(): void
    {
        $result = calculate3xPlus1(1);

        $this->assertEquals(0, $result['iterations']);
        $this->assertEquals(1, $result['maxValue']);
    }

    public function testCalculate3xPlus1ForTwo(): void
    {
        $result = calculate3xPlus1(2);

        $this->assertEquals(1, $result['iterations']);
        $this->assertEquals(2, $result['maxValue']);
    }

    public function testCalculate3xPlus1ForFive(): void
    {
        $result = calculate3xPlus1(5);

        $this->assertEquals(5, $result['iterations']);
        $this->assertEquals(16, $result['maxValue']);
    }

    public function testCalculate3xPlus1ForTen(): void
    {
        $result = calculate3xPlus1(10);

        $this->assertEquals(6, $result['iterations']);
        $this->assertEquals(16, $result['maxValue']);
    }

    public function testCalculateSingle(): void
    {
        $result = calculateSingle(5);

        $this->assertEquals(5, $result['iterations']);
        $this->assertEquals(16, $result['maxValue']);
    }

    public function testCalculateRange(): void
    {
        $results = calculateRange(1, 5);

        $this->assertCount(5, $results);
        $this->assertArrayHasKey(1, $results);
        $this->assertArrayHasKey(5, $results);

        $this->assertEquals(5, $results[5]['iterations']);
        $this->assertEquals(16, $results[5]['maxValue']);
    }

    public function testFormatResults(): void
    {
        $results = calculateRange(1, 5);
        $formatted = formatResults($results);

        $this->assertCount(5, $formatted['formattedResults']);

        $this->assertEquals(3, $formatted['max']['number']);
        $this->assertEquals(7, $formatted['max']['iterations']);
        $this->assertEquals(16, $formatted['max']['maxValue']);

        $this->assertEquals(1, $formatted['min']['number']);
        $this->assertEquals(0, $formatted['min']['iterations']);
        $this->assertEquals(1, $formatted['min']['maxValue']);
    }

    public function testCalculate3xPlus1WithZero(): void
    {
        $this->expectException(InvalidArgumentException::class);

        calculate3xPlus1(0);
    }

    public function testCalculate3xPlus1WithNegativeNumber(): void
    {
        $this->expectException(InvalidArgumentException::class);

        calculate3xPlus1(-5);
    }

    public function testCalculateRangeWithInvalidRange(): void
    {
        $results = calculateRange(5, 1);

        $this->assertEmpty($results);
    }
}
