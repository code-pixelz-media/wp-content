<?php
/**
 * This file is a part of the miniorange-saml-20-single-sign-on plugin.
 *
 * @link https://plugins.miniorange.com/
 * @author miniOrange
 * @package miniorange-saml-20-single-sign-on
 */



namespace MOSAML\LicenseLibrary\Utils;

use MOSAML\LicenseLibrary\Classes\Mo_License_Dao;
use MOSAML\LicenseLibrary\Mo_License_Config;
if (defined("\101\102\x53\120\x41\x54\110")) {
    goto ql;
}
exit;
ql:
class Mo_License_API_Utility
{
    public static function get_current_time_in_millis($rQ)
    {
        $p5 = Mo_License_Dao::mo_get_option(Mo_License_Config::API_KEY_OPTION);
        $L_ = round(microtime(true) * 1000);
        $jh = $rQ . number_format($L_, 0, '', '') . $p5;
        $wZ = hash("\163\x68\x61\65\61\x32", $jh);
        $L_ = number_format($L_, 0, '', '');
        return array("\155\x69\x6c\x6c\151\x54\x69\155\145" => $L_, "\150\141\163\150" => $wZ);
    }
    public static function get_api_headers($rQ, $xd, $wZ)
    {
        return array("\103\x6f\156\164\145\156\x74\55\124\171\160\x65" => "\x61\160\x70\x6c\x69\x63\141\x74\x69\x6f\x6e\57\152\x73\157\156", "\103\x75\x73\x74\x6f\155\145\162\55\x4b\145\x79" => $rQ, "\124\x69\155\x65\x73\164\x61\x6d\x70" => $xd, "\101\165\164\150\x6f\162\x69\172\x61\x74\151\157\x6e" => $wZ);
    }
    public static function get_api_args($V6, $L5)
    {
        $BD = wp_json_encode($V6);
        return array("\x6d\145\164\150\157\144" => "\120\117\x53\x54", "\142\157\x64\x79" => $BD, "\164\x69\155\145\157\165\x74" => "\61\60", "\162\145\144\151\x72\145\x63\x74\x69\x6f\156" => "\x35", "\150\x74\164\x70\166\x65\x72\x73\151\157\156" => "\61\x2e\x30", "\x62\154\157\143\153\151\x6e\x67" => true, "\x68\x65\x61\144\x65\162\x73" => $L5);
    }
    public static function mo_wp_remote_call($IO, $Yh = array(), $LR = false)
    {
        if (!$LR) {
            goto el;
        }
        $Yv = wp_remote_get($IO, $Yh);
        goto b4;
        el:
        $Yv = wp_remote_post($IO, $Yh);
        b4:
        if (!is_wp_error($Yv)) {
            goto f9;
        }
        return false;
        goto cS;
        f9:
        return $Yv["\142\x6f\x64\171"];
        cS:
    }
}
