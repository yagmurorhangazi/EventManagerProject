<?php

namespace App\Exceptions;

class ApplicationAlreadyPendingException extends BusinessRuleException
{
    protected function translationKey(): string
    {
        return 'business_rules.application_already_pending';
    }
}
