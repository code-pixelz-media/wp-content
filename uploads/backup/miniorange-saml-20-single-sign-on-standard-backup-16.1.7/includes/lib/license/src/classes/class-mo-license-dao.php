<?php
/**
 * This file is a part of the miniorange-saml-20-single-sign-on plugin.
 *
 * @link https://plugins.miniorange.com/
 * @author miniOrange
 * @package miniorange-saml-20-single-sign-on
 */



namespace MOSAML\LicenseLibrary\Classes;

use MOSAML\LicenseLibrary\Mo_License_Config;
if (defined("\101\102\x53\120\x41\x54\x48")) {
    goto HT;
}
exit;
HT:
class Mo_License_Dao
{
    public static function mo_get_option($Kx, $En = false, $uy = true)
    {
        switch (Mo_License_Config::PLUGIN_TYPE) {
            case "\x57\x50\137\123\x53":
                return get_option($Kx, $En);
            case "\x57\x50\137\x4d\x53":
                return get_site_option($Kx, $En, $uy);
        }
        Al:
        uo:
    }
    public static function mo_update_option($Kx, $OP)
    {
        switch (Mo_License_Config::PLUGIN_TYPE) {
            case "\x57\x50\x5f\123\123":
                return update_option($Kx, $OP);
            case "\127\120\x5f\x4d\x53":
                return update_site_option($Kx, $OP);
        }
        xO:
        yh:
    }
    public static function mo_delete_option($Kx)
    {
        switch (Mo_License_Config::PLUGIN_TYPE) {
            case "\127\x50\x5f\x53\123":
                return delete_option($Kx);
            case "\x57\x50\x5f\x4d\x53":
                return delete_site_option($Kx);
        }
        X0:
        LD:
    }
}
