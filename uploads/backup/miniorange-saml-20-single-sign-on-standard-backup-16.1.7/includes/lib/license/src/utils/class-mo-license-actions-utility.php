<?php
/**
 * This file is a part of the miniorange-saml-20-single-sign-on plugin.
 *
 * @link https://plugins.miniorange.com/
 * @author miniOrange
 * @package miniorange-saml-20-single-sign-on
 */



namespace MOSAML\LicenseLibrary\Utils;

use MOSAML\LicenseLibrary\Classes\Mo_License_API_Client;
use MOSAML\LicenseLibrary\Classes\Mo_License_Constants;
use MOSAML\LicenseLibrary\Classes\Mo_License_Library;
use MOSAML\LicenseLibrary\Mo_License_Config;
use MOSAML\LicenseLibrary\Classes\Mo_License_Dao;
if (defined("\101\102\123\120\101\x54\x48")) {
    goto CQ;
}
exit;
CQ:
class Mo_License_Actions_Utility
{
    public static function fetch_license_expiry_date()
    {
        try {
            $VU = Mo_License_API_Client::fetch_license_info();
            if (!empty($VU)) {
                goto qT;
            }
            return false;
            qT:
            $VU = json_decode($VU, true);
            if (!(!empty($VU["\163\x74\x61\164\x75\163"]) && strcasecmp($VU["\x73\x74\x61\x74\165\x73"], "\x53\125\103\x43\105\x53\123") === 0)) {
                goto MK;
            }
            if (empty($VU["\x6c\151\143\x65\x6e\163\x65\x45\170\160\151\x72\171"])) {
                goto dp;
            }
            return $VU["\154\x69\x63\145\156\x73\145\x45\170\x70\151\x72\171"];
            dp:
            return false;
            MK:
            return false;
        } catch (\Exception $Nq) {
            return false;
        }
    }
    public static function get_current_environment_hook_name($kD)
    {
        return Mo_License_Constants::ENVIRONMENT_SPECIFIC_HOOKS[$kD][Mo_License_Library::$environment_type];
    }
    public static function get_environment_type()
    {
        if (!function_exists("\x69\x73\137\160\154\x75\x67\x69\x6e\137\141\x63\164\x69\166\x65\x5f\x66\x6f\x72\137\156\145\164\x77\x6f\162\x6b")) {
            require_once ABSPATH . '/wp-admin/includes/plugin.php';
        }
        $UO = explode("\x2f", Mo_License_Config::PLUGIN_FILE);
        $Ah = (array) Mo_License_Dao::mo_get_option("\141\x63\x74\151\166\x65\x5f\x73\x69\x74\x65\x77\151\144\x65\137\x70\154\x75\147\x69\x6e\x73", array());
        if (is_plugin_active_for_network(Mo_License_Config::PLUGIN_FILE)) {
            goto gZ;
        }
        if (!empty($Ah)) {
            goto cU;
        }
        goto a7;
        gZ:
        return "\156\145\164\167\x6f\162\x6b";
        goto a7;
        cU:
        foreach ($Ah as $Bu => $OP) {
            if (!(strpos($Bu, $UO[0]) !== false)) {
                goto W5;
            }
            return "\x6e\145\x74\x77\x6f\x72\153";
            W5:
            MX:
        }
        B4:
        a7:
        return "\163\164\141\156\x64\141\x6c\x6f\156\145";
    }
}
