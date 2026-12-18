<?php

namespace App\Exceptions;

class EventNotPublishedException extends BusinessRuleException
{
    protected function translationKey(): string
    {
        return 'business_rules.event_not_published';
    }
}
