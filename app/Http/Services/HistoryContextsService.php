<?php

namespace App\Http\Services;

class HistoryContextsService
{
    /**
     * Return an array of all the history contexts and their code.
     *
     * @return array
     */
    public function getHistoryContexts() : array
    {
        return [
            "phone" => "Phone Call",
            "email" => "Email",
            "note" => "Note",
            "follow-up" => "Follow Up",
            "in-person" => "In Person",
            "meeting" => "Meeting",
        ];
    }

    /**
     * Get the name of a context type based on its code.
     *
     * @param  string  $context
     * @return string
     */
    public function getHistoryContextByCode(string $code)
    {
        return $this->getHistoryContexts()[$code];
    }

    /**
     * Get all the history context codes available
     *
     * @return array
     */
    public function getHistoryContextCodes()
    {
        return array_keys($this->getHistoryContexts());
    }

    /**
     * Generate a History Context code
     *
     * @return string
     */
    public function randomHistoryContextCode()
    {
        // Get all the history contexts
        $codes = $this->getHistoryContexts();
        // return a random history context
        return $codes[mt_rand(0, count($codes) - 1)];
    }
}
