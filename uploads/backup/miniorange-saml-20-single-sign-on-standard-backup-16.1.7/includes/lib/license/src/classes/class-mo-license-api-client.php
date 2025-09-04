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
use MOSAML\LicenseLibrary\Utils\Mo_License_API_Utility;
if (defined("\x41\x42\x53\x50\101\x54\110")) {
    goto iQ;
}
exit;
iQ:
class Mo_License_API_Client
{
    public static function fetch_license_info()
    {
        $IO = Mo_License_Constants::HOSTNAME . "\57\x6d\x6f\x61\x73\57\162\x65\163\164\57\143\165\163\x74\157\x6d\145\x72\x2f\154\151\x63\145\156\163\x65";
        $rQ = Mo_License_Dao::mo_get_option(Mo_License_Config::CUSTOMER_KEY_OPTION);
        if ($rQ) {
            goto JY;
        }
        return false;
        JY:
        $qB = Mo_License_API_Utility::get_current_time_in_millis($rQ);
        $V6 = array("\143\165\x73\164\x6f\x6d\145\x72\x49\x64" => $rQ, "\141\x70\160\154\x69\x63\141\164\x69\x6f\x6e\116\x61\x6d\145" => Mo_License_Config::APPLICATION);
        $L5 = Mo_License_API_Utility::get_api_headers($rQ, $qB["\155\151\154\x6c\151\x54\151\155\x65"], $qB["\x68\141\163\x68"]);
        $Yh = Mo_License_API_Utility::get_api_args($V6, $L5);
        $Yv = Mo_License_API_Utility::mo_wp_remote_call($IO, $Yh);
        return $Yv;
    }
}
