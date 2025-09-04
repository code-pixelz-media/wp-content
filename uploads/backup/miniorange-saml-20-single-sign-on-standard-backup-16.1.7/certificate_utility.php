<?php
/**
 * This file is a part of the miniorange-saml-20-single-sign-on plugin.
 *
 * @link https://plugins.miniorange.com/
 * @author miniOrange
 * @package miniorange-saml-20-single-sign-on
 */



class CertificateUtility
{
    public static function generate_certificate($B5, $yX, $YB)
    {
        $QT = openssl_pkey_new();
        $bq = openssl_csr_new($B5, $QT, $yX);
        $iX = openssl_csr_sign($bq, null, $QT, $YB, $yX, time());
        openssl_csr_export($bq, $Jp);
        openssl_x509_export($iX, $Lr);
        openssl_pkey_export($QT, $bQ);
        pu:
        if (!(($Nq = openssl_error_string()) !== false)) {
            goto jV;
        }
        error_log("\x43\x65\162\164\151\x66\151\x63\x61\x74\145\125\x74\x69\154\151\x74\171\72\x20\x45\x72\x72\157\x72\x20\x67\x65\156\x65\x72\141\x74\151\x6e\147\40\x63\145\162\164\x69\x66\x69\x63\141\x74\x65\x2e\40" . $Nq);
        goto pu;
        jV:
        $VH = array("\160\165\142\x6c\x69\143\x5f\153\145\171" => $Lr, "\x70\162\x69\x76\141\x74\x65\x5f\153\x65\x79" => $bQ);
        return $VH;
    }
}
