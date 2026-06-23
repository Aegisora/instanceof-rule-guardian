<?php

namespace Aegisora\RuleGuardians\InstanceofRule\Tests\Unit;

use Aegisora\Guardian\Exceptions\GuardianExecutingRuleException;
use Aegisora\Guardian\Guardian;
use Aegisora\RuleGuardians\InstanceofRule\Exceptions\ExecutingCheckException;
use Aegisora\RuleGuardians\InstanceofRule\Exceptions\ExecutingRuleException;
use Aegisora\RuleGuardians\InstanceofRule\Exceptions\NotInstanceofException;
use Aegisora\RuleGuardians\InstanceofRule\InstanceofRuleGuardian;
use PHPUnit\Framework\MockObject\MockObject;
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
            'actual class name - real class name, needle - zero, custom rule validation exception - null' => [
                'value' => 0,
                'expectedClassName' => TestClass::class,
                'customRuleValidationException' => null,
                'expectedExceptionClassName' => NotInstanceofException::class,
            ],
            'actual class name - real class name, needle - zero, custom rule validation exception - not null' => [
                'value' => 0,
                'expectedClassName' => TestClass::class,
                'customRuleValidationException' => new CustomRuleException(),
                'expectedExceptionClassName' => CustomRuleException::class,
            ],
            'actual class name - real class name, needle - integer, custom rule validation exception - null' => [
                'value' => 1,
                'expectedClassName' => TestClass::class,
                'customRuleValidationException' => null,
                'expectedExceptionClassName' => NotInstanceofException::class,
            ],
            'actual class name - real class name, needle - integer, custom rule validation exception - not null' => [
                'value' => 1,
                'expectedClassName' => TestClass::class,
                'customRuleValidationException' => new CustomRuleException(),
                'expectedExceptionClassName' => CustomRuleException::class,
            ],
            'actual class name - real class name, needle - float, custom rule validation exception - null' => [
                'value' => 1.1,
                'expectedClassName' => TestClass::class,
                'customRuleValidationException' => null,
                'expectedExceptionClassName' => NotInstanceofException::class,
            ],
            'actual class name - real class name, needle - float, custom rule validation exception - not null' => [
                'value' => 1.1,
                'expectedClassName' => TestClass::class,
                'customRuleValidationException' => new CustomRuleException(),
                'expectedExceptionClassName' => CustomRuleException::class,
            ],
            'actual class name - real class name, needle - boolean, custom rule validation exception - null' => [
                'value' => true,
                'expectedClassName' => TestClass::class,
                'customRuleValidationException' => null,
                'expectedExceptionClassName' => NotInstanceofException::class,
            ],
            'actual class name - real class name, needle - boolean, custom rule validation exception - not null' => [
                'value' => true,
                'expectedClassName' => TestClass::class,
                'customRuleValidationException' => new CustomRuleException(),
                'expectedExceptionClassName' => CustomRuleException::class,
            ],
            'actual class name - real class name, needle - empty array, custom rule validation exception - null' => [
                'value' => [],
                'expectedClassName' => TestClass::class,
                'customRuleValidationException' => null,
                'expectedExceptionClassName' => NotInstanceofException::class,
            ],
            'actual class name - real class name, needle - empty array, custom rule validation exception - not null' => [
                'value' => [],
                'expectedClassName' => TestClass::class,
                'customRuleValidationException' => new CustomRuleException(),
                'expectedExceptionClassName' => CustomRuleException::class,
            ],
            'actual class name - real class name, needle - not empty array, custom rule validation exception - null' => [
                'value' => [123, 321, 0,],
                'expectedClassName' => TestClass::class,
                'customRuleValidationException' => null,
                'expectedExceptionClassName' => NotInstanceofException::class,
            ],
            'actual class name - real class name, needle - not empty array, custom rule validation exception - not null' => [
                'value' => [123, 321, 0,],
                'expectedClassName' => TestClass::class,
                'customRuleValidationException' => new CustomRuleException(),
                'expectedExceptionClassName' => CustomRuleException::class,
            ],
            'actual class name - empty string, needle - object, custom rule validation exception - null' => [
                'value' => new stdClass(),
                'expectedClassName' => '',
                'customRuleValidationException' => null,
                'expectedExceptionClassName' => NotInstanceofException::class,
            ],
            'actual class name - empty string, needle - object, custom rule validation exception - not null' => [
                'value' => new stdClass(),
                'expectedClassName' => '',
                'customRuleValidationException' => new CustomRuleException(),
                'expectedExceptionClassName' => CustomRuleException::class,
            ],
            'actual class name - not empty string, needle - object, custom rule validation exception - null' => [
                'value' => new stdClass(),
                'expectedClassName' => 'foo',
                'customRuleValidationException' => null,
                'expectedExceptionClassName' => NotInstanceofException::class,
            ],
            'actual class name - not empty string, needle - object, custom rule validation exception - not null' => [
                'value' => new stdClass(),
                'expectedClassName' => 'foo',
                'customRuleValidationException' => new CustomRuleException(),
                'expectedExceptionClassName' => CustomRuleException::class,
            ],
        ];
    }

    /**
     * @dataProvider getFailedCheckWithDefaultCustomExceptionProvidedData
     * @param mixed $value
     */
    public function testFailedCheckWithDefaultCustomException(
        $value,
        string $expectedClassName
    ): void {
        $this->expectException(NotInstanceofException::class);

        try {
            $this->guardian->check($value, $expectedClassName);
        } catch (NotInstanceofException $exception) {
            self::assertSame('instanceof_rule', $exception->getRuleCode());
            throw $exception;
        }
    }

    public function getFailedCheckWithDefaultCustomExceptionProvidedData(): array
    {
        return [
            'actual class name - real class name, needle - object, not instance of' => [
                'value' => new stdClass(),
                'expectedClassName' => TestClass::class,
            ],
            'actual class name - real class name, needle - null' => [
                'value' => null,
                'expectedClassName' => TestClass::class,
            ],
            'actual class name - real class name, needle - empty string' => [
                'value' => '',
                'expectedClassName' => TestClass::class,
            ],
            'actual class name - real class name, needle - not empty string' => [
                'value' => 'foo',
                'expectedClassName' => TestClass::class,
            ],
            'actual class name - real class name, needle - zero' => [
                'value' => 0,
                'expectedClassName' => TestClass::class,
            ],
            'actual class name - real class name, needle - integer' => [
                'value' => 1,
                'expectedClassName' => TestClass::class,
            ],
            'actual class name - real class name, needle - float' => [
                'value' => 1.1,
                'expectedClassName' => TestClass::class,
            ],
            'actual class name - real class name, needle - boolean' => [
                'value' => true,
                'expectedClassName' => TestClass::class,
            ],
            'actual class name - real class name, needle - empty array' => [
                'value' => [],
                'expectedClassName' => TestClass::class,
            ],
            'actual class name - real class name, needle - not empty array' => [
                'value' => [123, 321, 0,],
                'expectedClassName' => TestClass::class,
            ],
            'actual class name - empty string, needle - object' => [
                'value' => new stdClass(),
                'expectedClassName' => '',
            ],
            'actual class name - not empty string, needle - object' => [
                'value' => new stdClass(),
                'expectedClassName' => 'foo',
            ],
        ];
    }

    public function testFailedCheckCauseGuardianThrowsGuardianExecutingRuleException(): void
    {
        $this->expectException(ExecutingRuleException::class);

        $guardian = new InstanceofRuleGuardian(
            $this->getGuardianThrowsExceptionOnCheck(GuardianExecutingRuleException::class)
        );

        $guardian->check('', '');
    }

    public function testFailedCheckCauseGuardianThrowsNotExpectedException(): void
    {
        $this->expectException(ExecutingCheckException::class);

        $guardian = new InstanceofRuleGuardian(
            $this->getGuardianThrowsExceptionOnCheck(Throwable::class)
        );

        $guardian->check('', '');
    }

    /**
     * @return Guardian|MockObject
     */
    private function getGuardianThrowsExceptionOnCheck(string $expectedExceptionClass): Guardian
    {
        $guardian = $this->getGuardianMock();

        $guardian
            ->expects(self::once())
            ->method('check')
            ->willThrowException($this->createMock($expectedExceptionClass));

        return $guardian;
    }

    /**
     * @return Guardian|MockObject
     */
    private function getGuardianMock(): Guardian
    {
        /** @var Guardian|MockObject $mock */
        $mock = $this->createMock(Guardian::class);

        return $mock;
    }
}
