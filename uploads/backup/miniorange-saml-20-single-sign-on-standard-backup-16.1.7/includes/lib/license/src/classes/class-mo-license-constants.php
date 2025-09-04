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
if (defined("\101\102\123\120\101\x54\110")) {
    goto nL;
}
exit;
nL:
class Mo_License_Constants
{
    const VERSION = "\x31\x2e\x30\56\66";
    const HOSTNAME = "\150\164\164\160\163\x3a\x2f\57\x6c\x6f\147\151\156\56\170\145\143\x75\x72\151\x66\x79\56\143\x6f\155";
    const EPOCH_DATE = "\112\x61\156\165\x61\x72\x79\x20\x31\x2c\x20\61\x39\67\60";
    const LAST_CHECK_TIME_OPTION = Mo_License_Config::OPTION_PREFIX . "\x6c\156\x5f\x63\150\145\143\x6b\x5f\x74";
    const LICENSE_EXPIRY_DATE_OPTION = Mo_License_Config::OPTION_PREFIX . "\154\x65\x64";
    const EXPIRY_NOTICE_CLOSE_OPTION = Mo_License_Config::OPTION_PREFIX . "\145\170\x70\x5f\x6e\157\164\x69\143\x65\137\143\x6c\x6f\163\145";
    const LICENSE_EXPIRED_OPTION = Mo_License_Config::OPTION_PREFIX . "\x6c\151\143\145\156\x73\145\137\x65\x78\x70\151\x72\145\x64";
    const DASHBOARD_WIDGET_ID = Mo_License_Config::OPTION_PREFIX . "\x6c\151\143\145\156\x73\x65\137\x64\145\x74\141\151\x6c\163\x5f\167\151\144\x67\145\x74";
    const DASHBOARD_WIDGET_REFRESH_ID = Mo_License_Config::OPTION_PREFIX . "\x72\145\146\162\145\x73\x68\x5f\145\x78\x70\151\x72\x79";
    const ADMIN_NOTICE_DISMISS_ID = Mo_License_Config::OPTION_PREFIX . "\x6c\151\x63\x65\156\163\x65\x5f\141\x64\x6d\x69\156\x5f\x6e\x6f\x74\151\143\145\137\144\151\163\155\151\x73\163";
    const ADMIN_ERROR_MESSAGE = "\x54\x68\x65\x20\x6c\151\x6e\x6b\x20\171\157\165\40\146\x6f\x6c\154\157\x77\x65\x64\x20\x68\x61\x73\40\145\170\x70\151\162\x65\x64\56\40\117\x72\x20\x79\157\165\x72\40\x70\154\x75\x67\151\156\40\x6c\151\143\x65\x6e\x73\145\40\151\x73\40\151\x6e\166\x61\x6c\151\x64\56";
    const EXPIRY_IN_30_TO_60_DAYS = 60;
    const EXPIRY_IN_10_TO_30_DAYS = 30;
    const EXPIRY_IN_10_DAYS = 10;
    const GRACE_PERIOD_STARTED = 0;
    const GRACE_PERIOD_EXPIRED = "\x47\x52\101\x43\x45\x5f\x45\130\x50\111\122\x45\104";
    const ENVIRONMENT_SPECIFIC_HOOKS = array("\x64\141\163\x68\142\x6f\x61\162\x64\x5f\x77\x69\144\147\x65\x74" => array("\x6e\145\164\167\x6f\x72\x6b" => "\167\160\x5f\x6e\x65\164\x77\157\x72\153\137\x64\x61\163\x68\x62\x6f\x61\162\x64\x5f\x73\x65\x74\x75\160", "\x73\x74\141\156\x64\141\154\x6f\156\145" => "\167\160\x5f\x64\141\163\x68\142\x6f\x61\162\144\x5f\x73\145\x74\165\160"), "\141\144\x6d\x69\x6e\x5f\156\157\164\x69\x63\x65" => array("\x6e\x65\164\x77\x6f\162\x6b" => "\x6e\145\x74\x77\x6f\x72\x6b\x5f\141\x64\155\x69\156\137\x6e\x6f\x74\151\x63\145\163", "\x73\x74\x61\156\x64\141\x6c\x6f\156\145" => "\x61\144\155\151\x6e\x5f\156\157\x74\x69\x63\145\x73"));
    public static function get_constants()
    {
        try {
            $Ss = new \ReflectionClass(static::class);
            return $Ss->getConstants();
        } catch (\ReflectionException $Nq) {
            return array();
        }
    }
}
