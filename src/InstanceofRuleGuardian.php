<?php

namespace Aegisora\RuleGuardians\InstanceofRule;

use Aegisora\Guardian\Exceptions\GuardianExecutingRuleException;
use Aegisora\Guardian\Exceptions\GuardianValidationException;
use Aegisora\Guardian\Guardian;
use Aegisora\RuleGuardians\InstanceofRule\Exceptions\ExecutingCheckException;
use Aegisora\RuleGuardians\InstanceofRule\Exceptions\ExecutingRuleException;
use Aegisora\RuleGuardians\InstanceofRule\Exceptions\NotInstanceofException;
use Aegisora\Rules\InstanceofRule;
use Throwable;

class InstanceofRuleGuardian
{
    private Guardian $guardian;

    public function __construct(
        Guardian $guardian
    ) {
        $this->guardian = $guardian;
    }

    /**
     * @param mixed $value
     * @throws ExecutingCheckException
     * @throws ExecutingRuleException
     * @throws NotInstanceofException
     */
    public function check(
        $value,
        string $targetClassName,
        ?Throwable $exception = null
    ): void {
        try {
            $this->guardian->check(
                $value,
                InstanceofRule::create($targetClassName),
                $exception
            );
        } catch (GuardianExecutingRuleException $exception) {
            throw new ExecutingRuleException(
                $exception->getMessage(),
                $exception->getCode(),
                $exception
            );
        } catch (GuardianValidationException $exception) {
            throw new NotInstanceofException(
                $exception->getRuleCode(),
                $exception->getMessage(),
                $exception->getCode(),
                $exception
            );
        } catch (Throwable $throwable) {
            if ($exception instanceof Throwable && $throwable instanceof $exception) {
                throw $exception;
            }

            throw new ExecutingCheckException(
                $throwable->getMessage(),
                $throwable->getCode(),
                $throwable
            );
        }
    }
}
