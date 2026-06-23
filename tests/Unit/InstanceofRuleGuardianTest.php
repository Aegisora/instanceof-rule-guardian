<?php

namespace Aegisora\RuleGuardians\InstanceofRule\Tests\Unit;

use Aegisora\Guardian\Guardian;
use Aegisora\RuleGuardians\InstanceofRule\Exceptions\NotInstanceofException;
use Aegisora\RuleGuardians\InstanceofRule\InstanceofRuleGuardian;
use PHPUnit\Framework\TestCase;
use stdClass;
use Throwable;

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
        ?Throwable $customRuleValidationException,
        string $expectedExceptionClassName
    ): void {
        $this->expectException($expectedExceptionClassName);

        $this->guardian->check($value, $expectedClassName, $customRuleValidationException);
    }

    public function getFailedCheckProvidedData(): array
    {
        return [
            'actual class name - real class name, needle - object, not instance of, custom rule validation exception - null' => [
                'value' => new stdClass(),
                'expectedClassName' => TestClass::class,
                'customRuleValidationException' => null,
                'expectedExceptionClassName' => NotInstanceofException::class,
            ],
            'actual class name - real class name, needle - object, not instance of, custom rule validation exception - not null' => [
                'value' => new stdClass(),
                'expectedClassName' => TestClass::class,
                'customRuleValidationException' => new CustomRuleException(),
                'expectedExceptionClassName' => CustomRuleException::class,
            ],
            'actual class name - real class name, needle - null, custom rule validation exception - null' => [
                'value' => null,
                'expectedClassName' => TestClass::class,
                'customRuleValidationException' => null,
                'expectedExceptionClassName' => NotInstanceofException::class,
            ],
            'actual class name - real class name, needle - null, custom rule validation exception - not null' => [
                'value' => null,
                'expectedClassName' => TestClass::class,
                'customRuleValidationException' => new CustomRuleException(),
                'expectedExceptionClassName' => CustomRuleException::class,
            ],
            'actual class name - real class name, needle - empty string, custom rule validation exception - null' => [
                'value' => '',
                'expectedClassName' => TestClass::class,
                'customRuleValidationException' => null,
                'expectedExceptionClassName' => NotInstanceofException::class,
            ],
            'actual class name - real class name, needle - empty string, custom rule validation exception - not null' => [
                'value' => '',
                'expectedClassName' => TestClass::class,
                'customRuleValidationException' => new CustomRuleException(),
                'expectedExceptionClassName' => CustomRuleException::class,
            ],
            'actual class name - real class name, needle - not empty string, custom rule validation exception - null' => [
                'value' => 'foo',
                'expectedClassName' => TestClass::class,
                'customRuleValidationException' => null,
                'expectedExceptionClassName' => NotInstanceofException::class,
            ],
            'actual class name - real class name, needle - not empty string, custom rule validation exception - not null' => [
                'value' => 'foo',
                'expectedClassName' => TestClass::class,
                'customRuleValidationException' => new CustomRuleException(),
                'expectedExceptionClassName' => CustomRuleException::class,
            ],
        ];
    }
}
