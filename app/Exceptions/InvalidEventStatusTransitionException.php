<?php

namespace App\Exceptions;

class InvalidEventStatusTransitionException extends BusinessRuleException
{
    protected function translationKey(): string
    {
        return 'business_rules.invalid_event_status_transition';
    }
}
