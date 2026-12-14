<?php
/**
 * Tests for AINodeKit
 */

use PHPUnit\Framework\TestCase;
use Ainodekit\Ainodekit;

class AinodekitTest extends TestCase {
    private Ainodekit $instance;

    protected function setUp(): void {
        $this->instance = new Ainodekit(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Ainodekit::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
