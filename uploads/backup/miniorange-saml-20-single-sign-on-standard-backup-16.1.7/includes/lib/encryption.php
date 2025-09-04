<?php
/**
 * This file is a part of the miniorange-saml-20-single-sign-on plugin.
 *
 * @link https://plugins.miniorange.com/
 * @author miniOrange
 * @package miniorange-saml-20-single-sign-on
 */



class AESEncryption
{
    public static function encrypt_data($kC, $CD)
    {
        $CD = openssl_digest($CD, "\163\x68\141\62\65\x36");
        $O6 = "\x41\x45\123\55\61\x32\x38\x2d\105\103\x42";
        $vN = openssl_encrypt($kC, $O6, $CD, OPENSSL_RAW_DATA || OPENSSL_ZERO_PADDING);
        return base64_encode($vN);
    }
    public static function decrypt_data($kC, $CD)
    {
        $ax = base64_decode($kC);
        $CD = openssl_digest($CD, "\x73\x68\x61\62\x35\66");
        $O6 = "\x41\x45\123\x2d\x31\62\x38\55\x45\103\102";
        $sq = openssl_cipher_iv_length($O6);
        $jG = substr($ax, 0, $sq);
        $kC = substr($ax, $sq);
        $tf = openssl_decrypt($kC, $O6, $CD, OPENSSL_RAW_DATA || OPENSSL_ZERO_PADDING, $jG);
        return $tf;
    }
}
