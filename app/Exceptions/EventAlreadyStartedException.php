<?php

namespace App\Exceptions;

class EventAlreadyStartedException extends BusinessRuleException
{
    protected function translationKey(): string
    {
        return 'business_rules.event_already_started';
    }
}
