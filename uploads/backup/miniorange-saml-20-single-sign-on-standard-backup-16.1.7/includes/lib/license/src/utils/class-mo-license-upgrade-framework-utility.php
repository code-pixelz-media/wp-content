<?php
/**
 * This file is a part of the miniorange-saml-20-single-sign-on plugin.
 *
 * @link https://plugins.miniorange.com/
 * @author miniOrange
 * @package miniorange-saml-20-single-sign-on
 */



namespace MOSAML\LicenseLibrary\Utils;

use MOSAML\LicenseLibrary\Classes\Mo_License_Upgrade_Framework;
use MOSAML\LicenseLibrary\Mo_License_Config;
use MOSAML\LicenseLibrary\Classes\Mo_License_Dao;
class Mo_License_Upgrade_Framework_Utility
{
    public function get_remote(Mo_License_Upgrade_Framework $Ck)
    {
        $rQ = Mo_License_Dao::mo_get_option(Mo_License_Config::CUSTOMER_KEY_OPTION);
        $p5 = Mo_License_Dao::mo_get_option(Mo_License_Config::API_KEY_OPTION);
        $L_ = round(microtime(true) * 1000);
        $jh = $rQ . number_format($L_, 0, '', '') . $p5;
        $wZ = hash("\163\150\x61\65\x31\62", $jh);
        $L_ = number_format($L_, 0, '', '');
        $f7 = array("\x70\x6c\165\147\x69\156\x53\x6c\x75\147" => $Ck->get_plugin_slug(), "\154\151\x63\145\x6e\163\x65\120\x6c\141\156\116\x61\x6d\x65" => $Ck->get_license_plan_name(), "\x63\165\163\164\157\155\x65\162\111\x64" => $rQ, "\154\151\x63\x65\156\163\145\124\171\x70\145" => $Ck->get_license_type());
        $uX = array("\150\145\x61\144\145\x72\x73" => array("\103\x6f\x6e\x74\x65\156\x74\x2d\x54\x79\160\145" => "\141\x70\x70\154\x69\x63\x61\164\x69\157\x6e\57\152\163\x6f\x6e\x3b\x20\143\x68\x61\x72\x73\145\164\x3d\x75\x74\x66\55\70", "\103\165\x73\164\157\x6d\x65\162\x2d\113\x65\x79" => $rQ, "\124\x69\155\145\163\164\x61\155\x70" => $L_, "\101\x75\x74\150\x6f\162\x69\x7a\x61\164\151\157\x6e" => $wZ), "\x62\157\144\x79" => wp_json_encode($f7), "\x6d\145\x74\x68\x6f\x64" => "\120\x4f\123\124", "\144\141\x74\x61\137\x66\x6f\x72\x6d\141\x74" => "\x62\157\x64\x79", "\163\163\x6c\166\x65\x72\x69\146\x79" => false);
        $Yv = wp_remote_post($Ck->get_update_path(), $uX);
        if (!(!is_wp_error($Yv) || wp_remote_retrieve_response_code($Yv) === 200)) {
            goto H1;
        }
        $GR = json_decode($Yv["\x62\157\144\171"], true);
        return $GR;
        H1:
        return false;
    }
    public function get_auth_token()
    {
        $rQ = Mo_License_Dao::mo_get_option(Mo_License_Config::CUSTOMER_KEY_OPTION);
        $p5 = Mo_License_Dao::mo_get_option(Mo_License_Config::API_KEY_OPTION);
        $L_ = round(microtime(true) * 1000);
        $jh = $rQ . number_format($L_, 0, '', '') . $p5;
        $wZ = hash("\x73\x68\141\65\61\62", $jh);
        return $wZ;
    }
    public function create_backup_dir(Mo_License_Upgrade_Framework $Ck)
    {
        $An = plugin_dir_path($Ck->get_file_path());
        $An = rtrim($An, "\x2f");
        $An = rtrim($An, "\x5c");
        $z2 = get_plugin_data($Ck->get_file_path());
        $k4 = $z2["\124\145\x78\164\x44\x6f\x6d\141\x69\x6e"];
        $YT = wp_upload_dir();
        $Fd = $YT["\x62\x61\163\145\144\151\x72"];
        $YT = rtrim($Fd, "\57");
        $KH = $YT . DIRECTORY_SEPARATOR . "\x62\141\143\153\x75\x70" . DIRECTORY_SEPARATOR . $k4 . "\55" . $Ck->get_plan_name() . "\55\142\x61\x63\x6b\165\160\55" . $Ck->get_current_version();
        if (file_exists($KH)) {
            goto zE;
        }
        mkdir($KH, 0777, true);
        zE:
        $Ph = $An;
        $El = $KH;
        $this->copy_files_to_backup_dir($Ph, $El);
    }
    public function copy_files_to_backup_dir($An, $KH)
    {
        if (!is_dir($An)) {
            goto Fi;
        }
        $tA = scandir($An);
        Fi:
        if (!empty($tA)) {
            goto wI;
        }
        return;
        wI:
        $tC = 0;
        foreach ($tA as $qi) {
            ++$tC;
            if (!("\x2e" === $qi || "\x2e\56" === $qi)) {
                goto pb;
            }
            goto y6;
            pb:
            $zB = $An . DIRECTORY_SEPARATOR . $qi;
            $TP = $KH . DIRECTORY_SEPARATOR . $qi;
            if (is_dir($zB)) {
                goto dq;
            }
            copy($zB, $TP);
            goto Hq;
            dq:
            if (file_exists($TP)) {
                goto OV;
            }
            mkdir($TP, 0777, true);
            OV:
            $this->copy_files_to_backup_dir($zB, $TP);
            Hq:
            y6:
        }
        x6:
    }
}
