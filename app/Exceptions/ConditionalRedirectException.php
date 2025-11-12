<?php

namespace App\Exceptions;

use Exception;
use Symfony\Component\HttpFoundation\Response;

class ConditionalRedirectException extends Exception
{
    private ?string $url;
    private bool $with_input;
    private string|array $all_messages;

    /**
     * ConditionalRedirectException constructor.
     *
     * @param string|array $message
     */
    public function __construct(string|array $message, ?string $url = null, bool $with_input = false)
    {
        $this->all_messages = $message;
        if (is_array($message)) {
            $message = array_shift($message);
        }

        parent::__construct($message, 403);
        $this->url = $url;
        $this->with_input = $with_input;
    }

    /**
     * Get the underlying response instance.
     */
    public function getResponse(): Response
    {
        if ($this->url) {
            $response = redirect($this->url);
        } else {
            $response = redirect()->back();
        }

        return ($this->with_input ? $response->withInput() : $response)
                ->withErrors($this->all_messages);
    }
}
