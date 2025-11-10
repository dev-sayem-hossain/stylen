<?php

use Illuminate\Support\Facades\DB;

if (!function_exists("general_status")) {
    function general_status($status)
    {
        return $status == "1"
            ? '<span class="badge bg-primary">Active</span>'
            : '<span class="badge bg-danger">InActive</span>';
    }
}

if (!function_exists('getSiteOption')) {
    /**
     * Retrieve site option value by key from database.
     * Returns boolean true/false if stored value is one of (1, '1', true, 'true').
     * Otherwise returns false or default if not found.
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    function getSiteOption($key, $default = null) {
        $value = DB::table('site_options')->where('option_key', $key)->value('option_value');
        if ($value === null) {
            return $default;
        }
        // Return boolean for "truthy" values, else original value (you can customize as needed)
        if (in_array($value, [1, '1', true, 'true'], true)) {
            return true;
        }
        if (in_array($value, [0, '0', false, 'false'], true)) {
            return false;
        }
        return $value; // If value is something else, just return it raw
    }
}


