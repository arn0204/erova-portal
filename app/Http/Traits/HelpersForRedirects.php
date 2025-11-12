<?php

namespace App\Http\Traits;

use App\Exceptions\ConditionalRedirectException;
use Symfony\Component\HttpFoundation\Response;

trait HelpersForRedirects
{
    protected function redirect(string $route, array $params = [], int $status = 302): Response
    {
        return ($route === 'back') ? redirect()->back() : redirect(route($route, $params), $status);
    }

    /**
     * Throw an exception that results in a redirect with the message if the conditional fails
     *
     * @throws \Throwable
     */
    protected function redirectIf(bool $conditional, array|string $message, ?string $url = null, bool $with_input = false)
    {
        throw_if($conditional, new ConditionalRedirectException($message, $url, $with_input));
    }

    protected function redirectWithErrors(string $route, array|string $message, array $params = []): Response
    {
        return $this->redirect($route, $params)->withErrors($message);
    }

    protected function redirectWithSuccess(string $route, array|string $message, array $params = []): Response
    {
        return $this->redirect($route, $params)->with('success', $message);
    }
}
