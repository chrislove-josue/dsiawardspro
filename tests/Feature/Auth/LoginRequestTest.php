<?php

namespace Tests\Feature\Auth;

use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Routing\Redirector;
use Tests\TestCase;

class LoginRequestTest extends TestCase
{
    public function test_it_normalizes_the_email_before_validation(): void
    {
        $request = LoginRequest::create('/login', 'POST', [
            'email' => ' Admin@Example.com ',
            'password' => 'secret123',
            'captcha' => '',
        ]);

        $request->setContainer($this->app);
        $request->setRedirector($this->app->make(Redirector::class));

        $request->validateResolved();

        $this->assertSame('admin@example.com', $request->validated()['email']);
        $this->assertSame('secret123', $request->validated()['password']);
    }
}
