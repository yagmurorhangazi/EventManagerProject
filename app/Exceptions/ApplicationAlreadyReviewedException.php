<?php

namespace App\Exceptions;

class ApplicationAlreadyReviewedException extends BusinessRuleException
{
    protected function translationKey(): string
    {
        return 'business_rules.application_already_reviewed';
    }
}
