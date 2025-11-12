<?php

namespace App\Models\Traits;

use Carbon\CarbonInterface;

trait LocalDates
{
    /**
     * Display timestamps in user's timezone
     *
     * @param mixed $value
     */
    protected function asDateTime($value): CarbonInterface
    {
        if ($value instanceof CarbonInterface) {
            return $value;
        }

        $value = parent::asDateTime($value);

        return $value->setTimezone('Europe/London');
    }

    /**
     * We override this method to ensure any date/times set on the model are stored as UTC.
     *
     * Convert a DateTime to a storable string.
     *
     * @param mixed $value
     * @return string|null
     */
    public function fromDateTime($value)
    {
        if (empty($value)) {
            return $value;
        }

        return $this->asDateTime($value)->setTimezone('UTC')->format(
            $this->getDateFormat()
        );
    }
}
