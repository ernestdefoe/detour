<?php

namespace ErnestDefoe\Detour;

use ErnestDefoe\Detour\Rules\RuleSet;
use Flarum\Foundation\AbstractServiceProvider;

class Provider extends AbstractServiceProvider
{
    public function register(): void
    {
        // One per request, so the compiled rules are read from the cache once.
        $this->container->singleton(RuleSet::class);

        // The namespace was Ernestdefoe\Detour\ (lower-case d) until this release: an extension that still
        // resolves these by that spelling gets the same shared instance (container keys are case-sensitive).
        foreach ([RuleSet::class] as $abstract) {
            $this->container->alias($abstract, 'Ernestdefoe'.substr($abstract, 11)); // standards-ok: compat spelling
        }
    }
}
