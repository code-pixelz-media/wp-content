<?php
/**
 * This file is a part of the miniorange-saml-20-single-sign-on plugin.
 *
 * @link https://plugins.miniorange.com/
 * @author miniOrange
 * @package miniorange-saml-20-single-sign-on
 */



if (defined("\x41\x42\x53\120\101\x54\x48")) {
    goto aI;
}
exit;
aI:
spl_autoload_register("\x6d\157\137\x6c\151\143\x65\x6e\163\x65\x5f\143\154\x61\163\163\x65\x73\x5f\x61\x75\164\x6f\154\157\141\x64\145\x72");
function mo_license_classes_autoloader($g6)
{
    $yA = "\x4d\117\x53\101\115\114\x5c\114\x69\143\145\156\x73\145\114\151\x62\162\141\x72\x79";
    if (!(strpos($g6, $yA) !== 0)) {
        goto ZC;
    }
    return;
    ZC:
    $DO = __DIR__ . DIRECTORY_SEPARATOR . "\x73\162\x63";
    $rI = strtolower(str_replace("\x5c", DIRECTORY_SEPARATOR, substr($g6, strlen($yA))));
    $FL = strrchr($rI, DIRECTORY_SEPARATOR);
    $HL = "\x63\x6c\141\163\x73\x2d" . str_replace("\137", "\55", str_replace(DIRECTORY_SEPARATOR, '', $FL)) . "\56\x70\x68\x70";
    $rp = str_replace($FL, DIRECTORY_SEPARATOR . $HL, $rI);
    $iI = $DO . $rp;
    if (!file_exists($iI)) {
        goto KQ;
    }
    require_once $iI;
    KQ:
}
