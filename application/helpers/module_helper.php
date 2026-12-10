<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('module_url')) {
    /**
     * Url that opens a module of a client.
     */
    function module_url($name, $start, $client_name)
    {
        return site_url(array('modules', $name, $start, $client_name));
    }
}

if (!function_exists('module_switch_url')) {
    /**
     * Url (POST) that switches a module off or on for the logged in user, $action is 'enable' or 'disable'.
     */
    function module_switch_url($action, $name, $client_name)
    {
        return site_url(array('modules', 'access', $action, rawurlencode($name), rawurlencode($client_name)));
    }
}

if (!function_exists('module_access_request_url')) {
    /**
     * Url of the access request page (Access controller), shared by all modules.
     */
    function module_access_request_url($name, $client_name)
    {
        return site_url(array('modules', 'access', 'request', rawurlencode($name), rawurlencode($client_name)));
    }
}
