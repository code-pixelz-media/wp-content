<?php
/**
 * This file is a part of the miniorange-saml-20-single-sign-on plugin.
 *
 * @link https://plugins.miniorange.com/
 * @author miniOrange
 * @package miniorange-saml-20-single-sign-on
 */



namespace MOSAML\LicenseLibrary\Utils;

use MOSAML\LicenseLibrary\Classes\Mo_License_Constants;
use MOSAML\LicenseLibrary\Classes\Mo_License_Dao;
use MOSAML\LicenseLibrary\Mo_License_Config;
use MOSAML\LicenseLibrary\Mo_License_Service;
if (defined("\x41\x42\123\x50\x41\124\x48")) {
    goto z0;
}
exit;
z0:
class Mo_License_View_Utility
{
    public static function get_expiry_admin_notice_class($r9)
    {
        if ($r9 > 10) {
            goto dL;
        }
        if ($r9 <= 10) {
            goto j0;
        }
        goto lW;
        dL:
        return "\156\157\x74\151\x63\145\55\x77\x61\x72\156\x69\x6e\147";
        goto lW;
        j0:
        return "\156\157\x74\x69\x63\145\x2d\145\162\x72\x6f\x72";
        lW:
        return '';
    }
    public static function get_admin_notice_html($zU, $BY)
    {
        $Lk = Mo_License_Config::$notice_html[$zU];
        $Lk["\x63\x6f\156\x74\145\x6e\x74"] = strtr($Lk["\143\157\x6e\x74\x65\x6e\x74"], $BY);
        return $Lk;
    }
    public static function get_notice_day_key($r9)
    {
        if ($r9 <= 60 && $r9 > 30) {
            goto ng;
        }
        if ($r9 <= 30 && $r9 > 10) {
            goto oC;
        }
        if ($r9 <= 10 && $r9 >= 0) {
            goto ig;
        }
        if ($r9 < 0 && $r9 >= -Mo_License_Config::GRACE_PERIOD_DAYS) {
            goto CO;
        }
        if ($r9 < -Mo_License_Config::GRACE_PERIOD_DAYS) {
            goto uN;
        }
        goto ZA;
        ng:
        return Mo_License_Constants::EXPIRY_IN_30_TO_60_DAYS;
        goto ZA;
        oC:
        return Mo_License_Constants::EXPIRY_IN_10_TO_30_DAYS;
        goto ZA;
        ig:
        return Mo_License_Constants::EXPIRY_IN_10_DAYS;
        goto ZA;
        CO:
        return Mo_License_Constants::GRACE_PERIOD_STARTED;
        goto ZA;
        uN:
        return Mo_License_Constants::GRACE_PERIOD_EXPIRED;
        ZA:
        return false;
    }
    public static function get_widget_notice($BY)
    {
        $e9 = '';
        $Np = Mo_License_Service::is_license_expired();
        if (true === $Np["\123\x54\101\124\125\x53"]) {
            goto PF;
        }
        if (false === $Np["\123\124\x41\x54\x55\123"] && "\114\111\x43\105\116\x53\105\137\x49\116\x5f\107\122\101\103\x45" === $Np["\103\117\104\x45"]) {
            goto pR;
        }
        if ($BY["\43\43\162\145\155\x61\151\156\x69\156\x67\x5f\144\141\171\163\43\x23"] < 60) {
            goto xK;
        }
        goto r0;
        PF:
        $e9 = "\131\x6f\165\x72\40\x70\x6c\x75\x67\151\x6e\x20\154\151\x63\145\x6e\163\x65\x20\x68\141\163\x20\145\170\160\x69\x72\145\x64\x20\141\156\144\40\164\150\145\40\x70\154\165\x67\151\156\40\150\141\x73\x20\x73\x74\x6f\160\160\145\x64\40\x77\x6f\162\153\x69\156\x67\56\x20\120\x6c\x65\141\163\x65\x20\74\x61\x20\x68\162\x65\x66\x3d\42" . Mo_License_Config::RENEWAL_FAQ . "\42\x20\164\141\162\x67\x65\164\x3d\x22\137\142\x6c\141\156\x6b\42\76\x72\x65\x6e\x65\x77\40\x79\157\x75\162\x20\154\151\x63\145\x6e\x73\145\74\57\141\76\40\x69\155\x6d\x65\144\151\141\x74\x65\x6c\x79\56";
        goto r0;
        pR:
        $e9 = "\131\157\165\x20\141\162\x65\x20\143\165\x72\x72\x65\156\164\x6c\x79\40\x6f\x6e\x20\147\162\141\143\145\40\x70\145\162\x69\157\x64\x20\146\157\x72\40\x72\145\156\145\x77\x61\x6c\x2e\x20" . esc_html($BY["\43\43\147\162\x61\x63\145\x5f\x64\x61\171\163\137\x6c\x65\146\164\x23\43"]) . "\40\144\x61\x79\x73\x20\x6c\145\x66\x74\40\x62\x65\x66\x6f\162\145\x20\x53\x53\117\x20\x69\x73\40\144\x69\163\141\x62\154\145\144\40\x6f\x6e\x20\x79\x6f\165\162\40\163\151\164\x65\x2e";
        goto r0;
        xK:
        $e9 = "\x59\x6f\165\162\x20\160\154\165\147\151\x6e\x20\154\151\143\x65\x6e\163\x65\40\151\163\40\x67\x6f\x69\x6e\x67\40\x74\x6f\x20\x65\x78\x70\x69\162\x65\40\151\x6e\x20" . esc_html($BY["\x23\x23\162\145\x6d\141\151\156\151\x6e\x67\x5f\x64\141\x79\x73\x23\x23"]) . "\40\144\141\x79\x73";
        r0:
        return $e9;
    }
    public static function show_expiry_notice($r9)
    {
        $RP = Mo_License_Dao::mo_get_option(Mo_License_Constants::EXPIRY_NOTICE_CLOSE_OPTION);
        if (!isset($r9) || $r9 > 60) {
            goto pG;
        }
        if ($r9 <= 10) {
            goto vb;
        }
        if (!$RP && $r9 <= 60) {
            goto Rz;
        }
        if ($RP && $RP > 30 && $r9 <= 30) {
            goto Hw;
        }
        goto GC;
        pG:
        return false;
        goto GC;
        vb:
        return true;
        goto GC;
        Rz:
        return true;
        goto GC;
        Hw:
        return true;
        GC:
        return false;
    }
}
