<?php
/**
 * This file is a part of the miniorange-saml-20-single-sign-on plugin.
 *
 * @link https://plugins.miniorange.com/
 * @author miniOrange
 * @package miniorange-saml-20-single-sign-on
 */



namespace MOSAML\LicenseLibrary;

define("\x4d\x4f\x5f\x4c\x49\103\x45\116\x53\105\x5f\114\111\x42\122\x41\122\x59\137\x50\x41\124\110", plugin_dir_url(__FILE__));
use MOSAML\LicenseLibrary\Classes\Mo_License_Constants;
use MOSAML\LicenseLibrary\Classes\Mo_License_Dao;
use MOSAML\LicenseLibrary\Exceptions\Mo_License_Grace_Expired_Exception;
use MOSAML\LicenseLibrary\Exceptions\Mo_License_Invalid_Expiry_Date_Exception;
use MOSAML\LicenseLibrary\Exceptions\Mo_License_Missing_Customer_Email_Exception;
use MOSAML\LicenseLibrary\Exceptions\Mo_License_Missing_License_Key_Exception;
use MOSAML\LicenseLibrary\Exceptions\Mo_License_Missing_Or_Invalid_Customer_Key_Exception;
use MOSAML\LicenseLibrary\Exceptions\Mo_License_Unknown_Error_Exception;
use MOSAML\LicenseLibrary\Utils\Mo_License_Actions_Utility;
use MOSAML\LicenseLibrary\Utils\Mo_License_Service_Utility;
if (defined("\101\x42\123\120\x41\124\x48")) {
    goto Mj;
}
exit;
Mj:
class Mo_License_Service
{
    public static function is_license_expired()
    {
        try {
            Mo_License_Service_Utility::check_customer_login_and_license();
            $bO = Mo_License_Service_Utility::is_license_grace_expired();
        } catch (Mo_License_Grace_Expired_Exception $Nq) {
            return Mo_License_Service_Utility::return_true_with_code($Nq::MESSAGE);
        } catch (Mo_License_Invalid_Expiry_Date_Exception $Nq) {
            return Mo_License_Service_Utility::return_true_with_code($Nq::MESSAGE);
        } catch (Mo_License_Missing_License_Key_Exception $Nq) {
            return Mo_License_Service_Utility::return_true_with_code($Nq::MESSAGE);
        } catch (Mo_License_Missing_Customer_Email_Exception $Nq) {
            return Mo_License_Service_Utility::return_true_with_code($Nq::MESSAGE);
        } catch (Mo_License_Missing_Or_Invalid_Customer_Key_Exception $Nq) {
            return Mo_License_Service_Utility::return_true_with_code($Nq::MESSAGE);
        } catch (Mo_License_Unknown_Error_Exception $Nq) {
            return Mo_License_Service_Utility::return_true_with_code($Nq::MESSAGE);
        }
        return Mo_License_Service_Utility::return_false_with_code($bO["\x43\x4f\104\105"]);
    }
    public static function is_customer_license_verified()
    {
        try {
            Mo_License_Service_Utility::check_customer_login_and_license();
        } catch (Mo_License_Missing_Customer_Email_Exception $Nq) {
            return false;
        } catch (Mo_License_Missing_Or_Invalid_Customer_Key_Exception $Nq) {
            return false;
        } catch (Mo_License_Missing_License_Key_Exception $Nq) {
            return false;
        }
        return true;
    }
    public static function is_customer_logged_into_plugin()
    {
        try {
            Mo_License_Service_Utility::check_customer_login();
        } catch (Mo_License_Missing_Customer_Email_Exception $Nq) {
            return false;
        } catch (Mo_License_Missing_Or_Invalid_Customer_Key_Exception $Nq) {
            return false;
        }
        return true;
    }
    public static function get_html_disabled_status($lW = true)
    {
        if ($lW) {
            goto cJ;
        }
        $Ax = self::is_customer_license_verified();
        goto o_;
        cJ:
        $Np = self::is_license_expired();
        $Ax = !$Np["\x53\x54\101\124\125\123"];
        o_:
        if (!(false === $Ax)) {
            goto sC;
        }
        return "\x64\x69\163\x61\142\x6c\x65\x64";
        sC:
        return '';
    }
    public static function refresh_license_expiry()
    {
        $C2 = Mo_License_Actions_Utility::fetch_license_expiry_date();
        if (!$C2) {
            goto xm;
        }
        self::update_license_expiry($C2);
        return $C2;
        xm:
        return false;
    }
    public static function mo_check_admin_referer($ed = -1, $zf = "\x5f\167\160\x6e\157\x6e\x63\145", $lW = true)
    {
        $Q7 = check_admin_referer($ed, $zf);
        $Np = false;
        if ($lW) {
            goto Ar;
        }
        $Ax = self::is_customer_license_verified();
        goto GI;
        Ar:
        $Np = self::is_license_expired();
        $Ax = !$Np["\x53\x54\x41\x54\x55\x53"];
        GI:
        if (!(!$Ax || !$Q7)) {
            goto lr;
        }
        wp_die(esc_html(Mo_License_Constants::ADMIN_ERROR_MESSAGE));
        lr:
        return true;
    }
    public static function mo_check_ajax_referer($Hf = -1, $zf = false, $m7 = true, $lW = true)
    {
        if ($lW) {
            goto fd;
        }
        $Ax = self::is_customer_license_verified();
        goto tE;
        fd:
        $Np = self::is_license_expired();
        $Ax = !$Np["\x53\x54\101\124\x55\x53"];
        tE:
        $db = check_ajax_referer($Hf, $zf, $m7);
        if (!(!$Ax || !$db)) {
            goto is;
        }
        wp_send_json_error(array("\155\x65\x73\x73\141\147\145" => "\x49\x6e\x76\141\154\151\144\x20\114\151\x63\x65\x6e\x73\x65\40\113\145\x79\x2e"), 403);
        exit;
        is:
        wp_send_json_success(array("\155\x65\163\163\141\147\145" => "\122\x65\x66\x65\162\x65\162\40\x76\145\162\151\146\151\145\144\x20\x73\x75\143\x63\145\163\x73\146\165\154\x6c\x79\56"), 200);
    }
    public static function get_expiry_remaining_days($C2)
    {
        $EO = strtotime($C2);
        $i4 = strtotime(gmdate("\x59\55\155\x2d\144"));
        $xu = $EO - $i4;
        $r9 = floor($xu / (60 * 60 * 24));
        return $r9;
    }
    public static function get_grace_days_left($C2)
    {
        $r9 = self::get_expiry_remaining_days($C2);
        if (!($r9 > 0)) {
            goto WB;
        }
        return false;
        WB:
        return Mo_License_Config::GRACE_PERIOD_DAYS + $r9;
    }
    public static function get_disable_date($C2)
    {
        return gmdate("\115\x20\x64\54\x20\131", strtotime($C2 . "\x2b" . Mo_License_Config::GRACE_PERIOD_DAYS . "\40\x64\x61\171\x73"));
    }
    public static function get_expiry_date()
    {
        $l3 = Mo_License_Service_Utility::mo_decrypt_data(Mo_License_Dao::mo_get_option(Mo_License_Constants::LICENSE_EXPIRY_DATE_OPTION));
        if ($l3) {
            goto uD;
        }
        $l3 = Mo_License_Actions_Utility::fetch_license_expiry_date();
        if ($l3) {
            goto gk;
        }
        $l3 = Mo_License_Constants::EPOCH_DATE;
        gk:
        self::update_license_expiry($l3);
        uD:
        return $l3;
    }
    public static function get_formatted_license_expiry_date($TB)
    {
        try {
            $zC = new \DateTime($TB);
            $nd = $zC->getTimestamp();
            $TB = gmdate("\106\40\x6a\54\40\131", $nd);
            return $TB;
        } catch (\Exception $Nq) {
            return $TB;
        }
    }
    public static function is_customer_license_valid($VJ = false, $lW = true)
    {
        if ($lW) {
            goto q6;
        }
        $Ax = self::is_customer_license_verified();
        goto m_;
        q6:
        $Np = self::is_license_expired();
        $Ax = !$Np["\123\124\x41\124\125\123"];
        m_:
        if (!(true === $Ax)) {
            goto Z6;
        }
        return $VJ ? '' : true;
        Z6:
        return $VJ ? "\x64\x69\163\141\142\x6c\x65\144" : false;
    }
    public static function update_license_expiry($C2)
    {
        Mo_License_Dao::mo_update_option(Mo_License_Constants::LICENSE_EXPIRY_DATE_OPTION, Mo_License_Service_Utility::mo_encrypt_data(self::get_formatted_license_expiry_date($C2)));
        $Jk = self::is_license_expired();
        if (true === $Jk["\123\x54\x41\124\125\123"]) {
            goto Ya;
        }
        if (!Mo_License_Dao::mo_get_option(Mo_License_Constants::LICENSE_EXPIRED_OPTION)) {
            goto xg;
        }
        self::reset_license_values();
        xg:
        goto kK;
        Ya:
        Mo_License_Dao::mo_update_option(Mo_License_Constants::LICENSE_EXPIRED_OPTION, true);
        kK:
    }
    public static function reset_license_values()
    {
        $DC = Mo_License_Constants::get_constants();
        foreach ($DC as $CD => $OP) {
            if (!(strpos($CD, "\x4f\120\124\111\x4f\x4e") !== false)) {
                goto aj;
            }
            Mo_License_Dao::mo_delete_option($OP);
            aj:
            Pu:
        }
        H0:
    }
}
