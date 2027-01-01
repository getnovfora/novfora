<?php

// SPDX-License-Identifier: Apache-2.0

declare(strict_types=1);

use Illuminate\Support\Facades\Validator;

// Behavioural pin for GHSA-9h5m-6mj8-8r36 (egulias/email-validator before 4.0.5), which registration, profile
// and installer email fields reach through Laravel's `email` rule. The old version accepted this address.
it('refuses trailing bytes after a domain literal in the email validation rule', function () {
    expect(Validator::make(['email' => 'user@[127.0.0.1]abc'], ['email' => 'email'])->fails())->toBeTrue()
        ->and(Validator::make(['email' => 'first.last+tag@example.test'], ['email' => 'email'])->passes())->toBeTrue();
});
