<?php

if (!function_exists('get_uri_segment')) {
    function get_uri_segment($segment = 1)
    {
        $uri = service('uri');
        return $uri->getSegment($segment);  // Adjust segment as needed
    }
}
