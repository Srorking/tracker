<?php

namespace App\Casts;

use App\ValueObjects\DueWindow;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;

class AsDueWindow implements CastsAttributes
{
    public function get($model, $key, $value, $attributes)
    {
        if (is_null($value)) return null;
        $data = json_decode($value, true);
        return DueWindow::fromArray(is_array($data) ? $data : []);
    }

    public function set($model, $key, $value, $attributes)
    {
        if ($value instanceof DueWindow) {
            return json_encode($value->toArray());
        }
        if (is_array($value)) {
            return json_encode($value);
        }
        return null;
    }
}
