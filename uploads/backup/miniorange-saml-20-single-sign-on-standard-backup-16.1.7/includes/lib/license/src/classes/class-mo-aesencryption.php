<?php
/**
 * This file is a part of the miniorange-saml-20-single-sign-on plugin.
 *
 * @link https://plugins.miniorange.com/
 * @author miniOrange
 * @package miniorange-saml-20-single-sign-on
 */



namespace MOSAML\LicenseLibrary\Classes;

if (defined("\x41\x42\123\x50\101\x54\110")) {
    goto j4;
}
exit;
j4:
class Mo_AESEncryption
{
    public static function encrypt_data($kC, $CD)
    {
        $CD = openssl_digest($CD, "\x73\150\141\x32\x35\x36");
        $O6 = "\x61\145\163\x2d\61\x32\70\55\x65\143\x62";
        $MD = openssl_encrypt($kC, $O6, $CD, OPENSSL_RAW_DATA || OPENSSL_ZERO_PADDING);
        return base64_encode($MD);
    }
    public static function decrypt_data($kC, $CD)
    {
        $Kp = base64_decode($kC);
        $CD = openssl_digest($CD, "\163\150\x61\62\65\x36");
        $O6 = "\101\105\x53\x2d\x31\62\x38\55\105\103\x42";
        $hR = openssl_cipher_iv_length($O6);
        $jG = substr($Kp, 0, $hR);
        $kC = substr($Kp, $hR);
        $tf = openssl_decrypt($kC, $O6, $CD, OPENSSL_RAW_DATA || OPENSSL_ZERO_PADDING, $jG);
        return $tf;
    }
}
