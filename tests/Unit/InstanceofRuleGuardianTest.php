<?php

namespace Aegisora\RuleGuardians\InstanceofRule\Tests\Unit;

use Aegisora\Guardian\Guardian;
use Aegisora\RuleGuardians\InstanceofRule\InstanceofRuleGuardian;
use PHPUnit\Framework\TestCase;
use stdClass;

class InstanceofRuleGuardianTest extends TestCase
{
    private InstanceofRuleGuardian $guardian;

    protected function setUp(): void
    {
        parent::setUp();

        $this->guardian = new InstanceofRuleGuardian(
            new Guardian()
        );
    }

    /**
     * @dataProvider getSuccessfullyCheckProvidedData
     * @param mixed $value
     */
    public function testSuccessfullyCheck(
        $value,
        string $expectedClassName
    ): void {
        $this->expectNotToPerformAssertions();

        $this->guardian->check($value, $expectedClassName);
    }

    public function getSuccessfullyCheckProvidedData(): array
    {
        return [
            'object - standard stdClass type' => [
                'value' => new stdClass(),
                'expectedClassName' => stdClass::class,
            ],
            'object - custom class type' => [
                'value' => new TestClass(),
                'expectedClassName' => TestClass::class,
            ],
        ];
    }

    /**
     * @dataProvider getFailedCheckProvidedData
     * @param mixed $value
     */
    public function testFailedCheck(
        $value,
        string $expectedClassName,
        string $expectedExceptionClassName
    ): void {
        $this->expectException($expectedExceptionClassName);

        $this->guardian->check($value, $expectedClassName);
    }

    public function getFailedCheckProvidedData(): array
    {
        return [];
    }
}
