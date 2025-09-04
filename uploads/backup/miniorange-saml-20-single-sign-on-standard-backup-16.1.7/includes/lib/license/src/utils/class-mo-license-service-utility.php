<?php
/**
 * This file is a part of the miniorange-saml-20-single-sign-on plugin.
 *
 * @link https://plugins.miniorange.com/
 * @author miniOrange
 * @package miniorange-saml-20-single-sign-on
 */



namespace MOSAML\LicenseLibrary\Utils;

use MOSAML\LicenseLibrary\Classes\Mo_AESEncryption;
use MOSAML\LicenseLibrary\Classes\Mo_License_Dao;
use MOSAML\LicenseLibrary\Exceptions\Mo_License_Grace_Expired_Exception;
use MOSAML\LicenseLibrary\Exceptions\Mo_License_Invalid_Expiry_Date_Exception;
use MOSAML\LicenseLibrary\Exceptions\Mo_License_Missing_Customer_Email_Exception;
use MOSAML\LicenseLibrary\Exceptions\Mo_License_Missing_License_Key_Exception;
use MOSAML\LicenseLibrary\Exceptions\Mo_License_Missing_Or_Invalid_Customer_Key_Exception;
use MOSAML\LicenseLibrary\Exceptions\Mo_License_Unknown_Error_Exception;
use MOSAML\LicenseLibrary\Classes\Mo_License_Constants;
use MOSAML\LicenseLibrary\Mo_License_Config;
use MOSAML\LicenseLibrary\Mo_License_Service;
if (defined("\x41\x42\x53\120\101\124\110")) {
    goto cL;
}
exit;
cL:
class Mo_License_Service_Utility
{
    public static function check_customer_login()
    {
        $Ja = Mo_License_Dao::mo_get_option(Mo_License_Config::CUSTOMER_EMAIL_OPTION);
        $rQ = Mo_License_Dao::mo_get_option(Mo_License_Config::CUSTOMER_KEY_OPTION);
        if (!$Ja) {
            goto H3;
        }
        if (!$rQ || !is_numeric(trim($rQ))) {
            goto CB;
        }
        goto o1;
        H3:
        throw new Mo_License_Missing_Customer_Email_Exception();
        goto o1;
        CB:
        throw new Mo_License_Missing_Or_Invalid_Customer_Key_Exception();
        o1:
    }
    public static function check_customer_login_and_license()
    {
        self::check_customer_login();
        $BS = Mo_License_Dao::mo_get_option(Mo_License_Config::LICENSE_KEY_OPTION);
        if ($BS) {
            goto JL;
        }
        throw new Mo_License_Missing_License_Key_Exception();
        JL:
    }
    public static function is_license_grace_expired()
    {
        $C2 = self::mo_decrypt_data(Mo_License_Dao::mo_get_option(Mo_License_Constants::LICENSE_EXPIRY_DATE_OPTION));
        if ($C2) {
            goto ze;
        }
        throw new Mo_License_Invalid_Expiry_Date_Exception();
        ze:
        try {
            $ND = gmdate("\x59\x2d\155\55\x64", strtotime($C2));
            $wY = strtotime("\x2b" . Mo_License_Config::GRACE_PERIOD_DAYS . "\x20\x64\x61\x79\x73", strtotime($C2));
            $sO = gmdate("\131\x2d\155\55\144", $wY);
            $hy = new \DateTime();
            $hy = $hy->format("\x59\x2d\155\x2d\x64");
        } catch (\Exception $Nq) {
            throw new Mo_License_Unknown_Error_Exception();
        }
        if ($hy > $sO) {
            goto yc;
        }
        if ($hy > $ND) {
            goto eM;
        }
        goto zV;
        yc:
        throw new Mo_License_Grace_Expired_Exception();
        goto zV;
        eM:
        return self::return_false_with_code("\x4c\111\x43\105\116\123\105\137\111\116\x5f\x47\122\x41\103\105");
        zV:
        return self::return_false_with_code("\x4c\x49\x43\x45\116\123\105\x5f\126\101\114\x49\x44");
    }
    public static function return_true_with_code($AR)
    {
        return array("\x53\x54\x41\x54\x55\x53" => true, "\x43\x4f\x44\x45" => $AR);
    }
    public static function return_false_with_code($AR)
    {
        return array("\x53\x54\101\124\125\123" => false, "\103\117\x44\105" => $AR);
    }
    public static function mo_decrypt_data($kC)
    {
        $CD = Mo_License_Dao::mo_get_option(Mo_License_Config::CUSTOMER_TOKEN_OPTION);
        $XZ = Mo_AESEncryption::decrypt_data($kC, $CD);
        return $XZ;
    }
    public static function mo_encrypt_data($kC)
    {
        $CD = Mo_License_Dao::mo_get_option(Mo_License_Config::CUSTOMER_TOKEN_OPTION);
        $SC = Mo_AESEncryption::encrypt_data($kC, $CD);
        return $SC;
    }
}
