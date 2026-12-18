<?php

namespace App\Exceptions;

class EventFullException extends BusinessRuleException
{
    protected function translationKey(): string
    {
        return 'business_rules.event_full';
    }
}
