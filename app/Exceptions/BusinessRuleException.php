<?php

namespace App\Exceptions;

use DomainException;
use Illuminate\Contracts\Debug\ShouldntReport;
use Illuminate\Http\RedirectResponse;

/**
 * Kullanıcının düzeltebileceği bir iş kuralı ihlali. Action'lar fırlatır, Laravel bu sınıf
 * üzerinden uyarıya çevirir; controller'larda try/catch gerekmez.
 */
abstract class BusinessRuleException extends DomainException implements ShouldntReport
{
    public function __construct()
    {
        parent::__construct(__($this->translationKey()));
    }

    abstract protected function translationKey(): string;

    public function render(): RedirectResponse
    {
        return back()->withInput()->with('error', $this->getMessage());
    }
}
