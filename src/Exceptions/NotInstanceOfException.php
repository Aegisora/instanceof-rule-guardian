<?php

namespace Aegisora\RuleGuardians\InstanceofRule\Exceptions;

use Throwable;

class NotInstanceOfException extends InstanceofRuleGuardianException
{
    private ?string $ruleCode;

    public function __construct(
        ?string $ruleCode = null,
        string $message = "",
        int $code = 0,
        Throwable $previous = null
    ) {
        parent::__construct($message, $code, $previous);

        $this->ruleCode = $ruleCode;
    }

    public function getRuleCode(): ?string
    {
        return $this->ruleCode;
    }
}
