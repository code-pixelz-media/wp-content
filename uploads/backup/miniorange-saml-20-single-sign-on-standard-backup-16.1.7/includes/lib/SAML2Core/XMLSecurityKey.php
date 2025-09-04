<?php
/**
 * This file is a part of the miniorange-saml-20-single-sign-on plugin.
 *
 * @link https://plugins.miniorange.com/
 * @author miniOrange
 * @package miniorange-saml-20-single-sign-on
 */



namespace RobRichards\XMLSecLibs;

use DOMElement;
use Exception;
class XMLSecurityKey
{
    const TRIPLEDES_CBC = "\x68\164\164\160\x3a\57\x2f\167\167\167\56\x77\63\56\x6f\162\147\57\x32\60\60\x31\57\60\x34\57\x78\155\154\145\156\x63\x23\x74\162\151\x70\154\145\x64\145\x73\55\143\142\143";
    const AES128_CBC = "\x68\164\164\x70\72\57\x2f\x77\x77\x77\x2e\x77\x33\56\x6f\162\147\57\62\x30\x30\x31\57\60\x34\x2f\x78\x6d\x6c\x65\156\143\43\x61\x65\x73\61\62\x38\55\143\x62\x63";
    const AES192_CBC = "\150\164\164\160\72\57\x2f\x77\167\x77\x2e\x77\63\x2e\157\162\x67\57\62\x30\60\x31\x2f\x30\64\57\170\x6d\x6c\x65\x6e\143\x23\x61\x65\163\61\71\62\x2d\143\142\143";
    const AES256_CBC = "\150\x74\x74\160\x3a\57\57\x77\167\x77\56\x77\x33\x2e\157\x72\x67\57\x32\60\x30\61\57\60\x34\57\x78\155\x6c\145\156\x63\43\x61\x65\x73\x32\x35\x36\55\x63\x62\x63";
    const AES128_GCM = "\x68\x74\164\160\x3a\x2f\x2f\x77\167\167\56\x77\x33\56\157\162\147\57\62\x30\60\71\x2f\x78\155\x6c\x65\x6e\143\x31\61\43\x61\145\163\x31\62\70\55\x67\x63\155";
    const AES192_GCM = "\150\x74\164\x70\x3a\57\57\x77\x77\167\56\167\x33\x2e\157\x72\x67\57\x32\60\60\71\x2f\x78\155\x6c\x65\156\x63\x31\61\43\141\145\163\x31\x39\x32\55\x67\143\155";
    const AES256_GCM = "\x68\164\164\x70\x3a\57\57\167\x77\x77\56\x77\63\56\157\162\x67\x2f\62\x30\x30\71\x2f\170\155\x6c\x65\x6e\x63\x31\61\x23\141\145\x73\x32\x35\66\x2d\x67\143\x6d";
    const RSA_1_5 = "\x68\x74\164\160\x3a\57\57\x77\167\x77\x2e\x77\x33\56\157\x72\147\x2f\62\60\x30\61\57\60\64\x2f\170\x6d\x6c\145\156\143\43\x72\x73\141\x2d\61\x5f\x35";
    const RSA_OAEP_MGF1P = "\x68\164\x74\160\x3a\x2f\57\x77\167\x77\x2e\x77\x33\56\x6f\x72\147\x2f\x32\60\60\x31\x2f\60\x34\x2f\170\155\x6c\145\156\143\43\x72\x73\x61\55\157\x61\x65\160\x2d\x6d\147\x66\61\160";
    const RSA_OAEP = "\150\x74\x74\x70\72\x2f\x2f\x77\x77\167\x2e\167\x33\x2e\157\x72\147\x2f\62\60\x30\x39\x2f\170\155\x6c\x65\156\143\x31\x31\43\162\x73\141\x2d\157\x61\x65\160";
    const DSA_SHA1 = "\x68\x74\x74\160\72\x2f\x2f\x77\167\167\56\167\x33\56\157\x72\147\57\62\x30\x30\x30\57\60\71\x2f\x78\x6d\x6c\x64\163\x69\147\43\144\x73\141\x2d\163\150\x61\x31";
    const RSA_SHA1 = "\150\164\x74\x70\x3a\x2f\57\x77\x77\x77\x2e\x77\x33\x2e\157\162\147\x2f\62\60\60\x30\x2f\60\x39\x2f\170\155\x6c\144\163\x69\147\43\162\x73\x61\55\163\x68\141\x31";
    const RSA_SHA256 = "\x68\x74\x74\x70\x3a\57\x2f\167\x77\167\56\167\63\56\x6f\x72\147\57\x32\x30\60\x31\57\x30\x34\x2f\x78\x6d\154\x64\x73\x69\147\x2d\155\x6f\x72\145\43\162\x73\141\55\x73\150\x61\x32\x35\66";
    const RSA_SHA384 = "\x68\164\164\x70\72\x2f\x2f\x77\x77\167\56\167\x33\56\157\162\147\57\x32\x30\x30\x31\57\x30\x34\57\x78\155\x6c\x64\163\x69\147\x2d\155\157\x72\145\43\x72\163\141\x2d\163\x68\141\x33\x38\x34";
    const RSA_SHA512 = "\150\x74\x74\160\x3a\57\57\167\167\167\x2e\167\63\x2e\x6f\162\x67\57\x32\60\x30\x31\57\x30\64\57\170\155\154\144\x73\151\147\x2d\155\x6f\162\145\x23\x72\x73\x61\55\163\150\x61\x35\61\62";
    const HMAC_SHA1 = "\x68\164\164\x70\x3a\x2f\57\167\167\167\56\x77\x33\56\157\x72\147\57\x32\60\60\x30\x2f\60\x39\x2f\170\x6d\x6c\x64\163\x69\x67\x23\150\x6d\x61\143\55\163\150\x61\61";
    const AUTHTAG_LENGTH = 16;
    private $cryptParams = array();
    public $type = 0;
    public $key = null;
    public $passphrase = '';
    public $iv = null;
    public $name = null;
    public $keyChain = null;
    public $isEncrypted = false;
    public $encryptedCtx = null;
    public $guid = null;
    private $x509Certificate = null;
    private $X509Thumbprint = null;
    public function __construct($Ve, $uX = null)
    {
        switch ($Ve) {
            case self::TRIPLEDES_CBC:
                $this->cryptParams["\154\151\142\162\x61\162\x79"] = "\157\160\x65\156\x73\163\154";
                $this->cryptParams["\143\x69\160\150\145\162"] = "\x64\145\163\x2d\145\144\145\63\55\x63\x62\x63";
                $this->cryptParams["\x74\171\160\x65"] = "\x73\x79\155\x6d\x65\x74\x72\x69\143";
                $this->cryptParams["\155\x65\x74\150\x6f\x64"] = "\x68\164\x74\160\72\x2f\x2f\167\167\x77\56\167\x33\56\157\162\147\x2f\62\x30\60\x31\x2f\60\x34\57\x78\155\154\145\x6e\143\x23\164\162\x69\160\x6c\145\144\145\x73\x2d\x63\x62\143";
                $this->cryptParams["\x6b\x65\x79\163\x69\172\145"] = 24;
                $this->cryptParams["\142\x6c\x6f\143\x6b\163\151\x7a\x65"] = 8;
                goto Yo;
            case self::AES128_CBC:
                $this->cryptParams["\x6c\x69\142\162\x61\x72\171"] = "\x6f\160\x65\156\163\x73\154";
                $this->cryptParams["\143\151\160\150\145\162"] = "\x61\x65\x73\x2d\61\x32\70\55\x63\x62\x63";
                $this->cryptParams["\x74\171\x70\145"] = "\163\x79\155\155\145\x74\x72\x69\143";
                $this->cryptParams["\155\145\x74\150\x6f\x64"] = "\150\x74\x74\x70\x3a\x2f\57\167\167\167\x2e\167\x33\56\157\x72\147\x2f\x32\x30\x30\61\57\x30\x34\x2f\x78\x6d\154\x65\156\143\x23\141\x65\x73\x31\62\x38\x2d\x63\x62\x63";
                $this->cryptParams["\153\x65\x79\x73\x69\x7a\x65"] = 16;
                $this->cryptParams["\x62\x6c\x6f\x63\153\x73\151\x7a\x65"] = 16;
                goto Yo;
            case self::AES192_CBC:
                $this->cryptParams["\x6c\151\x62\x72\141\x72\x79"] = "\x6f\160\145\156\163\163\x6c";
                $this->cryptParams["\x63\x69\160\x68\145\162"] = "\x61\x65\163\55\61\x39\62\x2d\143\x62\143";
                $this->cryptParams["\x74\171\x70\145"] = "\x73\x79\x6d\155\145\164\162\151\143";
                $this->cryptParams["\x6d\x65\164\150\157\144"] = "\150\164\164\x70\72\x2f\57\x77\x77\167\56\x77\x33\x2e\x6f\162\x67\57\x32\x30\x30\61\57\60\64\57\170\x6d\154\x65\x6e\143\x23\141\145\163\x31\x39\x32\x2d\x63\x62\143";
                $this->cryptParams["\153\x65\171\163\151\x7a\145"] = 24;
                $this->cryptParams["\x62\x6c\157\143\153\x73\151\172\x65"] = 16;
                goto Yo;
            case self::AES256_CBC:
                $this->cryptParams["\154\x69\x62\162\141\x72\171"] = "\157\x70\145\156\163\x73\x6c";
                $this->cryptParams["\143\151\x70\150\145\162"] = "\x61\145\163\x2d\x32\65\x36\55\143\x62\x63";
                $this->cryptParams["\x74\x79\x70\145"] = "\163\x79\x6d\x6d\145\164\x72\151\x63";
                $this->cryptParams["\x6d\x65\164\x68\x6f\144"] = "\150\164\x74\160\72\x2f\x2f\x77\x77\167\x2e\x77\63\56\x6f\x72\147\57\x32\x30\x30\61\x2f\60\x34\x2f\x78\x6d\x6c\x65\156\x63\x23\x61\x65\x73\x32\x35\x36\55\x63\x62\x63";
                $this->cryptParams["\153\x65\x79\163\151\172\x65"] = 32;
                $this->cryptParams["\x62\x6c\157\143\153\x73\151\x7a\145"] = 16;
                goto Yo;
            case self::AES128_GCM:
                $this->cryptParams["\x6c\151\142\162\x61\x72\171"] = "\x6f\160\x65\x6e\x73\x73\154";
                $this->cryptParams["\143\x69\x70\150\145\x72"] = "\141\x65\163\x2d\61\62\x38\55\147\x63\155";
                $this->cryptParams["\164\x79\160\x65"] = "\163\171\x6d\x6d\x65\164\162\151\x63";
                $this->cryptParams["\155\x65\164\150\157\144"] = "\150\164\164\x70\72\57\x2f\167\167\x77\56\167\63\x2e\x6f\x72\x67\57\x32\60\60\71\57\x78\x6d\x6c\x65\x6e\x63\x31\61\x23\x61\x65\x73\61\62\x38\x2d\x67\143\155";
                $this->cryptParams["\153\x65\x79\163\x69\172\x65"] = 16;
                $this->cryptParams["\x62\154\x6f\143\153\x73\x69\x7a\x65"] = 16;
                goto Yo;
            case self::AES192_GCM:
                $this->cryptParams["\154\x69\142\162\141\x72\x79"] = "\x6f\160\145\156\163\x73\x6c";
                $this->cryptParams["\143\151\160\150\x65\x72"] = "\141\145\x73\x2d\x31\x39\x32\55\147\x63\x6d";
                $this->cryptParams["\164\171\x70\145"] = "\163\x79\x6d\155\x65\x74\x72\151\143";
                $this->cryptParams["\x6d\x65\164\150\157\144"] = "\x68\164\164\160\x3a\x2f\57\x77\167\x77\x2e\167\x33\x2e\x6f\x72\x67\x2f\x32\x30\60\71\57\x78\155\x6c\x65\156\143\x31\61\x23\x61\x65\x73\61\71\x32\x2d\x67\x63\155";
                $this->cryptParams["\153\x65\171\163\151\172\145"] = 24;
                $this->cryptParams["\x62\x6c\157\x63\153\163\151\x7a\145"] = 16;
                goto Yo;
            case self::AES256_GCM:
                $this->cryptParams["\x6c\x69\x62\162\141\162\171"] = "\x6f\160\x65\x6e\163\x73\x6c";
                $this->cryptParams["\143\151\160\x68\x65\162"] = "\141\145\x73\55\62\x35\66\x2d\147\x63\155";
                $this->cryptParams["\164\x79\160\x65"] = "\x73\x79\x6d\x6d\145\x74\x72\151\x63";
                $this->cryptParams["\155\x65\x74\x68\157\x64"] = "\x68\164\164\160\x3a\x2f\x2f\167\167\167\56\167\x33\x2e\x6f\x72\147\57\x32\x30\x30\x39\x2f\x78\x6d\154\x65\x6e\143\x31\61\x23\141\x65\x73\62\65\66\55\147\x63\155";
                $this->cryptParams["\153\145\171\163\x69\172\x65"] = 32;
                $this->cryptParams["\142\x6c\157\143\x6b\x73\151\172\145"] = 16;
                goto Yo;
            case self::RSA_1_5:
                $this->cryptParams["\154\151\142\162\x61\x72\x79"] = "\x6f\160\145\x6e\x73\163\154";
                $this->cryptParams["\x70\x61\x64\x64\151\x6e\147"] = OPENSSL_PKCS1_PADDING;
                $this->cryptParams["\155\x65\x74\x68\157\144"] = "\150\x74\x74\160\x3a\57\x2f\x77\x77\167\x2e\x77\x33\56\x6f\162\x67\x2f\62\60\x30\x31\57\60\64\x2f\x78\155\154\x65\156\x63\43\162\x73\x61\x2d\x31\x5f\65";
                if (!(is_array($uX) && !empty($uX["\164\x79\x70\x65"]))) {
                    goto XP;
                }
                if (!($uX["\164\x79\160\x65"] == "\x70\x75\142\x6c\x69\143" || $uX["\x74\x79\160\145"] == "\x70\162\151\166\x61\164\145")) {
                    goto MM;
                }
                $this->cryptParams["\164\x79\x70\145"] = $uX["\164\171\x70\145"];
                goto Yo;
                MM:
                XP:
                throw new Exception("\x43\x65\162\x74\151\x66\151\143\141\x74\145\40\42\x74\171\x70\145\42\x20\50\160\162\x69\166\x61\164\145\x2f\x70\165\142\x6c\151\143\51\40\155\x75\x73\164\40\x62\x65\40\x70\141\163\x73\x65\x64\x20\x76\151\141\40\x70\141\162\141\155\x65\164\x65\x72\163");
            case self::RSA_OAEP_MGF1P:
                $this->cryptParams["\x6c\151\x62\162\141\162\171"] = "\157\160\145\x6e\163\163\x6c";
                $this->cryptParams["\160\x61\x64\x64\151\x6e\147"] = OPENSSL_PKCS1_OAEP_PADDING;
                $this->cryptParams["\x6d\x65\x74\x68\x6f\x64"] = "\150\x74\164\x70\x3a\57\x2f\167\167\167\56\167\63\x2e\x6f\x72\x67\x2f\62\60\x30\x31\57\x30\x34\57\x78\155\154\145\x6e\x63\43\162\163\x61\55\x6f\x61\x65\160\55\x6d\147\x66\x31\x70";
                $this->cryptParams["\x68\x61\163\150"] = null;
                if (!(is_array($uX) && !empty($uX["\x74\x79\x70\145"]))) {
                    goto pm;
                }
                if (!($uX["\x74\x79\x70\x65"] == "\160\x75\142\154\x69\x63" || $uX["\x74\x79\160\x65"] == "\160\x72\x69\x76\141\x74\x65")) {
                    goto Rj;
                }
                $this->cryptParams["\x74\171\160\145"] = $uX["\164\x79\x70\x65"];
                goto Yo;
                Rj:
                pm:
                throw new Exception("\103\x65\162\164\x69\x66\x69\143\141\x74\145\40\x22\x74\x79\x70\145\42\40\x28\160\162\x69\166\x61\164\x65\57\160\x75\x62\x6c\x69\143\x29\40\155\165\x73\x74\40\142\x65\x20\160\141\163\x73\145\144\40\166\151\x61\x20\x70\141\x72\141\155\145\164\145\162\163");
            case self::RSA_OAEP:
                $this->cryptParams["\154\x69\142\x72\x61\162\x79"] = "\157\x70\x65\156\163\163\x6c";
                $this->cryptParams["\160\141\x64\x64\x69\156\147"] = OPENSSL_PKCS1_OAEP_PADDING;
                $this->cryptParams["\155\145\x74\150\157\144"] = "\x68\164\x74\x70\x3a\x2f\x2f\167\167\167\56\167\x33\56\157\x72\147\57\62\x30\60\x39\57\170\x6d\154\x65\x6e\x63\x31\61\x23\x72\163\x61\55\157\x61\145\160";
                $this->cryptParams["\x68\141\x73\150"] = "\x68\164\164\x70\x3a\x2f\57\x77\x77\x77\x2e\167\x33\56\x6f\x72\x67\57\x32\60\60\x39\57\170\x6d\x6c\x65\x6e\143\61\61\43\155\147\146\61\x73\150\141\x31";
                if (!(is_array($uX) && !empty($uX["\x74\171\160\x65"]))) {
                    goto Tg;
                }
                if (!($uX["\x74\x79\x70\145"] == "\160\165\142\x6c\151\143" || $uX["\164\171\160\145"] == "\160\162\151\x76\141\x74\x65")) {
                    goto u8;
                }
                $this->cryptParams["\x74\x79\160\x65"] = $uX["\164\x79\x70\x65"];
                goto Yo;
                u8:
                Tg:
                throw new Exception("\103\x65\162\164\151\x66\x69\x63\x61\164\145\x20\x22\x74\x79\x70\145\x22\x20\x28\x70\x72\x69\166\141\x74\x65\x2f\160\165\x62\154\151\x63\51\x20\x6d\165\x73\164\40\x62\145\40\160\x61\x73\163\x65\x64\x20\x76\x69\x61\x20\160\141\162\141\x6d\x65\x74\145\x72\x73");
            case self::RSA_SHA1:
                $this->cryptParams["\x6c\x69\142\x72\x61\162\171"] = "\x6f\160\145\156\163\163\x6c";
                $this->cryptParams["\x6d\x65\164\x68\x6f\x64"] = "\x68\164\164\x70\x3a\x2f\57\167\x77\167\x2e\x77\63\56\x6f\x72\x67\x2f\62\x30\x30\x30\x2f\60\x39\57\x78\x6d\154\144\x73\x69\147\43\162\x73\x61\x2d\163\x68\x61\x31";
                $this->cryptParams["\x70\141\144\144\151\x6e\147"] = OPENSSL_PKCS1_PADDING;
                if (!(is_array($uX) && !empty($uX["\x74\171\160\145"]))) {
                    goto ci;
                }
                if (!($uX["\164\171\160\x65"] == "\160\165\142\x6c\x69\143" || $uX["\x74\171\x70\x65"] == "\x70\162\151\166\x61\164\x65")) {
                    goto Vu;
                }
                $this->cryptParams["\x74\x79\x70\145"] = $uX["\164\171\x70\x65"];
                goto Yo;
                Vu:
                ci:
                throw new Exception("\x43\145\162\164\x69\146\151\x63\141\164\145\40\42\164\x79\x70\145\x22\x20\x28\160\x72\x69\x76\141\164\145\x2f\160\x75\x62\x6c\x69\x63\x29\40\x6d\x75\163\x74\x20\x62\145\40\160\141\163\x73\145\144\40\166\x69\141\x20\x70\x61\x72\141\x6d\145\x74\145\x72\x73");
            case self::RSA_SHA256:
                $this->cryptParams["\154\151\142\x72\x61\x72\x79"] = "\157\160\145\156\x73\163\154";
                $this->cryptParams["\155\x65\164\150\157\144"] = "\x68\x74\164\160\x3a\57\x2f\167\x77\x77\56\x77\63\56\x6f\162\x67\x2f\x32\60\60\x31\x2f\60\x34\x2f\170\155\154\144\163\x69\147\x2d\x6d\x6f\x72\x65\x23\162\x73\x61\x2d\163\x68\141\62\x35\x36";
                $this->cryptParams["\x70\141\144\x64\x69\156\x67"] = OPENSSL_PKCS1_PADDING;
                $this->cryptParams["\144\151\x67\x65\x73\x74"] = "\123\x48\101\62\x35\x36";
                if (!(is_array($uX) && !empty($uX["\x74\x79\160\145"]))) {
                    goto Ke;
                }
                if (!($uX["\x74\x79\x70\145"] == "\x70\x75\x62\x6c\151\143" || $uX["\x74\x79\160\145"] == "\160\x72\x69\166\x61\164\145")) {
                    goto mb;
                }
                $this->cryptParams["\164\x79\x70\145"] = $uX["\x74\171\160\x65"];
                goto Yo;
                mb:
                Ke:
                throw new Exception("\x43\145\x72\164\151\x66\x69\143\141\164\145\40\x22\164\x79\x70\x65\x22\x20\x28\160\x72\151\166\141\x74\x65\57\x70\165\x62\154\151\x63\51\x20\x6d\x75\x73\x74\40\142\x65\40\160\x61\x73\x73\145\144\40\166\151\141\40\160\141\x72\141\155\145\164\145\162\x73");
            case self::RSA_SHA384:
                $this->cryptParams["\154\x69\142\x72\141\x72\x79"] = "\157\x70\x65\156\x73\163\154";
                $this->cryptParams["\155\145\x74\x68\157\x64"] = "\150\164\x74\x70\x3a\x2f\57\x77\167\x77\56\167\63\x2e\157\162\x67\x2f\62\60\x30\61\x2f\x30\x34\x2f\x78\155\x6c\x64\x73\x69\x67\55\x6d\x6f\162\145\43\162\163\141\x2d\163\150\x61\x33\70\64";
                $this->cryptParams["\160\x61\144\144\x69\x6e\147"] = OPENSSL_PKCS1_PADDING;
                $this->cryptParams["\144\151\147\145\163\164"] = "\123\x48\x41\63\70\64";
                if (!(is_array($uX) && !empty($uX["\x74\171\160\145"]))) {
                    goto gM;
                }
                if (!($uX["\x74\x79\x70\145"] == "\160\x75\142\154\x69\143" || $uX["\x74\171\160\145"] == "\x70\x72\x69\166\141\x74\145")) {
                    goto W_;
                }
                $this->cryptParams["\164\171\x70\x65"] = $uX["\164\171\x70\x65"];
                goto Yo;
                W_:
                gM:
                throw new Exception("\103\x65\162\x74\151\146\151\143\141\x74\145\x20\x22\164\x79\x70\145\42\x20\50\160\x72\151\x76\141\x74\145\57\160\x75\142\154\151\143\x29\x20\155\x75\x73\x74\40\142\x65\x20\x70\141\163\163\145\x64\x20\x76\151\141\x20\x70\x61\x72\x61\x6d\145\164\x65\162\163");
            case self::RSA_SHA512:
                $this->cryptParams["\154\x69\142\162\141\x72\x79"] = "\x6f\160\145\x6e\x73\163\x6c";
                $this->cryptParams["\155\145\164\x68\x6f\x64"] = "\150\x74\x74\160\x3a\57\57\x77\x77\167\x2e\x77\63\x2e\x6f\162\x67\57\62\60\60\61\x2f\x30\64\57\x78\x6d\154\x64\x73\151\147\55\155\157\x72\x65\x23\x72\x73\141\55\x73\150\141\65\x31\62";
                $this->cryptParams["\x70\x61\x64\x64\151\156\147"] = OPENSSL_PKCS1_PADDING;
                $this->cryptParams["\144\x69\x67\145\163\164"] = "\123\110\101\x35\61\x32";
                if (!(is_array($uX) && !empty($uX["\164\x79\160\145"]))) {
                    goto vy;
                }
                if (!($uX["\x74\171\x70\145"] == "\x70\165\x62\154\x69\143" || $uX["\x74\x79\160\145"] == "\x70\x72\x69\x76\141\164\x65")) {
                    goto v9;
                }
                $this->cryptParams["\164\x79\x70\145"] = $uX["\164\x79\160\145"];
                goto Yo;
                v9:
                vy:
                throw new Exception("\103\145\162\164\x69\x66\x69\x63\x61\164\x65\x20\x22\164\x79\x70\x65\x22\40\x28\160\x72\x69\166\141\x74\145\57\160\x75\x62\154\x69\x63\x29\40\x6d\x75\163\x74\40\x62\x65\40\160\141\163\x73\x65\x64\x20\x76\151\x61\x20\160\141\x72\141\x6d\x65\x74\x65\x72\163");
            case self::HMAC_SHA1:
                $this->cryptParams["\x6c\151\x62\x72\141\162\171"] = $Ve;
                $this->cryptParams["\x6d\145\x74\150\157\144"] = "\x68\x74\x74\160\x3a\x2f\x2f\167\167\x77\56\167\63\x2e\157\x72\147\57\x32\60\60\60\57\60\x39\x2f\170\155\x6c\144\x73\151\x67\43\150\155\x61\143\x2d\163\150\x61\61";
                goto Yo;
            default:
                throw new Exception("\111\x6e\x76\x61\x6c\151\x64\40\x4b\x65\x79\x20\124\x79\x70\x65");
        }
        VM:
        Yo:
        $this->type = $Ve;
    }
    public function getSymmetricKeySize()
    {
        if (isset($this->cryptParams["\153\145\171\163\151\172\145"])) {
            goto se;
        }
        return null;
        se:
        return $this->cryptParams["\x6b\145\x79\x73\151\172\145"];
    }
    public function generateSessionKey()
    {
        if (isset($this->cryptParams["\153\145\x79\163\x69\172\145"])) {
            goto LR;
        }
        throw new Exception("\x55\x6e\153\156\157\167\156\40\153\x65\x79\40\x73\151\172\x65\x20\146\157\x72\40\164\171\x70\145\40\42" . esc_attr($this->type) . "\x22\x2e");
        LR:
        $lk = $this->cryptParams["\x6b\x65\x79\x73\151\172\x65"];
        $CD = openssl_random_pseudo_bytes($lk);
        if (!($this->type === self::TRIPLEDES_CBC)) {
            goto YZ;
        }
        $tC = 0;
        Db:
        if (!($tC < strlen($CD))) {
            goto Xl;
        }
        $WH = ord($CD[$tC]) & 0xfe;
        $CK = 1;
        $Lx = 1;
        kB:
        if (!($Lx < 8)) {
            goto tg;
        }
        $CK ^= $WH >> $Lx & 1;
        ZY:
        $Lx++;
        goto kB;
        tg:
        $WH |= $CK;
        $CD[$tC] = chr($WH);
        r8:
        $tC++;
        goto Db;
        Xl:
        YZ:
        $this->key = $CD;
        return $CD;
    }
    public static function getRawThumbprint($Lg)
    {
        $Hj = explode("\12", $Lg);
        $kC = '';
        $jU = false;
        foreach ($Hj as $Rb) {
            if (!$jU) {
                goto Y9;
            }
            if (!(strncmp($Rb, "\x2d\x2d\55\x2d\55\x45\116\x44\40\103\105\x52\x54\x49\106\x49\103\101\124\105", 20) == 0)) {
                goto LE;
            }
            goto y7;
            LE:
            $kC .= trim($Rb);
            goto Ol;
            Y9:
            if (!(strncmp($Rb, "\x2d\x2d\x2d\55\x2d\102\x45\107\111\116\x20\103\105\122\124\111\x46\x49\103\x41\x54\105", 22) == 0)) {
                goto ee;
            }
            $jU = true;
            ee:
            Ol:
            Fj:
        }
        y7:
        if (empty($kC)) {
            goto Lr;
        }
        return strtolower(sha1(base64_decode($kC)));
        Lr:
        return null;
    }
    public function loadKey($CD, $Jd = false, $j5 = false)
    {
        if ($Jd) {
            goto Br;
        }
        $this->key = $CD;
        goto f0;
        Br:
        $this->key = file_get_contents($CD);
        f0:
        if ($j5) {
            goto Sf;
        }
        $this->x509Certificate = null;
        goto Qe;
        Sf:
        $this->key = openssl_x509_read($this->key);
        openssl_x509_export($this->key, $Ub);
        $this->x509Certificate = $Ub;
        $this->key = $Ub;
        Qe:
        if (!($this->cryptParams["\x6c\x69\x62\x72\x61\x72\171"] == "\157\x70\145\x6e\x73\x73\154")) {
            goto BM;
        }
        switch ($this->cryptParams["\164\171\160\145"]) {
            case "\x70\165\x62\x6c\151\x63":
                if (!$j5) {
                    goto lh;
                }
                $this->X509Thumbprint = self::getRawThumbprint($this->key);
                lh:
                $this->key = openssl_get_publickey($this->key);
                if ($this->key) {
                    goto mG;
                }
                throw new Exception("\x55\156\x61\x62\154\x65\x20\164\157\x20\x65\170\164\x72\x61\x63\x74\40\x70\165\142\x6c\x69\x63\40\153\x65\x79");
                mG:
                goto G8;
            case "\x70\x72\x69\x76\x61\x74\145":
                $this->key = openssl_get_privatekey($this->key, $this->passphrase);
                goto G8;
            case "\163\x79\x6d\x6d\145\x74\x72\x69\143":
                if (!(strlen($this->key) < $this->cryptParams["\x6b\x65\x79\x73\151\172\x65"])) {
                    goto WN;
                }
                throw new Exception("\x4b\x65\x79\40\x6d\165\x73\164\x20\x63\x6f\x6e\164\141\151\156\x20\x61\x74\40\x6c\145\x61\x73\164\40" . esc_attr($this->cryptParams["\153\x65\x79\x73\151\x7a\145"]) . "\40\143\150\x61\x72\x61\x63\164\x65\162\163\40\146\x6f\x72\x20\x74\x68\x69\163\40\143\151\x70\150\145\x72\54\40\x63\157\156\x74\141\151\156\x73\x20" . esc_attr(strlen($this->key)));
                WN:
                goto G8;
            default:
                throw new Exception("\125\156\x6b\156\x6f\x77\156\x20\164\x79\x70\x65");
        }
        Kw:
        G8:
        BM:
    }
    private function padISO10126($kC, $gL)
    {
        if (!($gL > 256)) {
            goto fz;
        }
        throw new Exception("\102\154\157\143\x6b\40\163\151\172\x65\40\150\151\x67\150\x65\x72\40\x74\150\x61\x6e\x20\x32\65\x36\x20\156\x6f\x74\x20\x61\x6c\x6c\x6f\167\145\144");
        fz:
        $t5 = $gL - strlen($kC) % $gL;
        $IX = chr($t5);
        return $kC . str_repeat($IX, $t5);
    }
    private function unpadISO10126($kC)
    {
        $t5 = substr($kC, -1);
        $Gf = ord($t5);
        return substr($kC, 0, -$Gf);
    }
    private function encryptSymmetric($kC)
    {
        $this->iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length($this->cryptParams["\143\151\160\150\145\x72"]));
        $Fu = null;
        if (in_array($this->cryptParams["\143\151\160\150\x65\x72"], array("\x61\145\163\55\x31\62\x38\x2d\x67\x63\x6d", "\141\145\x73\x2d\61\x39\x32\x2d\x67\x63\x6d", "\x61\145\163\55\x32\x35\66\x2d\x67\x63\x6d"))) {
            goto Ss;
        }
        $kC = $this->padISO10126($kC, $this->cryptParams["\x62\154\157\143\153\163\151\172\145"]);
        $B6 = openssl_encrypt($kC, $this->cryptParams["\143\151\160\x68\145\162"], $this->key, OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING, $this->iv);
        goto JE;
        Ss:
        if (!(version_compare(PHP_VERSION, "\67\56\61\56\60") < 0)) {
            goto an;
        }
        throw new Exception("\120\110\120\40\67\56\x31\56\60\x20\x69\x73\40\162\145\161\165\x69\x72\145\x64\x20\x74\x6f\40\x75\x73\x65\40\x41\x45\123\x20\107\103\115\x20\x61\x6c\147\x6f\162\x69\x74\x68\x6d\163");
        an:
        $Fu = openssl_random_pseudo_bytes(self::AUTHTAG_LENGTH);
        $B6 = openssl_encrypt($kC, $this->cryptParams["\x63\x69\160\150\x65\162"], $this->key, OPENSSL_RAW_DATA, $this->iv, $Fu);
        JE:
        if (!(false === $B6)) {
            goto zf;
        }
        throw new Exception("\106\141\x69\154\x75\162\x65\40\x65\x6e\143\162\x79\x70\164\x69\x6e\147\40\x44\x61\164\x61\40\50\157\160\x65\x6e\163\x73\154\x20\163\171\x6d\x6d\145\164\162\x69\x63\51\x20\x2d\x20" . esc_attr(openssl_error_string()));
        zf:
        return $this->iv . $B6 . $Fu;
    }
    private function decryptSymmetric($kC)
    {
        $fL = openssl_cipher_iv_length($this->cryptParams["\143\151\x70\150\145\162"]);
        $this->iv = substr($kC, 0, $fL);
        $kC = substr($kC, $fL);
        $Fu = null;
        if (in_array($this->cryptParams["\x63\151\160\150\x65\162"], array("\141\x65\x73\55\61\62\x38\55\147\x63\x6d", "\141\x65\x73\55\61\71\62\55\x67\x63\x6d", "\x61\145\163\x2d\x32\x35\x36\x2d\x67\x63\155"))) {
            goto qx;
        }
        $Bm = openssl_decrypt($kC, $this->cryptParams["\143\151\160\150\x65\x72"], $this->key, OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING, $this->iv);
        goto kS;
        qx:
        if (!(version_compare(PHP_VERSION, "\x37\x2e\61\56\60") < 0)) {
            goto Qr;
        }
        throw new Exception("\x50\x48\x50\40\x37\x2e\61\56\60\x20\x69\163\x20\x72\x65\x71\x75\x69\162\145\x64\x20\x74\x6f\x20\x75\163\x65\x20\101\105\x53\x20\107\x43\x4d\x20\x61\154\x67\x6f\x72\x69\x74\150\x6d\163");
        Qr:
        $md = 0 - self::AUTHTAG_LENGTH;
        $Fu = substr($kC, $md);
        $kC = substr($kC, 0, $md);
        $Bm = openssl_decrypt($kC, $this->cryptParams["\x63\151\x70\150\145\x72"], $this->key, OPENSSL_RAW_DATA, $this->iv, $Fu);
        kS:
        if (!(false === $Bm)) {
            goto rx;
        }
        throw new Exception("\106\x61\151\154\165\162\x65\40\x64\x65\x63\162\x79\x70\x74\x69\x6e\147\x20\104\x61\164\141\40\x28\157\160\x65\156\x73\x73\154\x20\163\171\155\x6d\145\164\x72\151\143\51\x20\x2d\x20" . esc_attr(openssl_error_string()));
        rx:
        return null !== $Fu ? $Bm : $this->unpadISO10126($Bm);
    }
    private function encryptPublic($kC)
    {
        if (openssl_public_encrypt($kC, $B6, $this->key, $this->cryptParams["\x70\x61\144\x64\151\156\147"])) {
            goto ov;
        }
        throw new Exception("\x46\x61\151\154\x75\x72\x65\40\145\x6e\143\162\x79\x70\164\151\x6e\x67\x20\x44\x61\x74\141\x20\x28\157\x70\x65\156\x73\163\x6c\x20\160\165\142\154\x69\143\x29\40\x2d\40" . esc_attr(openssl_error_string()));
        ov:
        return $B6;
    }
    private function decryptPublic($kC)
    {
        if (openssl_public_decrypt($kC, $Bm, $this->key, $this->cryptParams["\x70\x61\x64\144\151\156\147"])) {
            goto KL;
        }
        throw new Exception("\106\141\151\x6c\165\x72\x65\40\x64\145\143\162\x79\x70\x74\x69\156\147\40\x44\x61\x74\x61\x20\x28\157\x70\145\x6e\163\163\154\40\x70\x75\142\154\x69\143\x29\40\x2d\x20" . esc_attr(openssl_error_string()));
        KL:
        return $Bm;
    }
    private function encryptPrivate($kC)
    {
        if (openssl_private_encrypt($kC, $B6, $this->key, $this->cryptParams["\x70\141\x64\x64\151\156\147"])) {
            goto VN;
        }
        throw new Exception("\x46\141\151\154\x75\162\x65\40\x65\156\x63\x72\x79\x70\164\151\x6e\x67\40\x44\x61\x74\x61\x20\x28\x6f\x70\x65\156\163\x73\154\40\160\162\151\x76\141\164\x65\x29\40\55\40" . esc_attr(openssl_error_string()));
        VN:
        return $B6;
    }
    private function decryptPrivate($kC)
    {
        if (openssl_private_decrypt($kC, $Bm, $this->key, $this->cryptParams["\x70\141\144\x64\x69\x6e\147"])) {
            goto SA;
        }
        throw new Exception("\106\x61\x69\x6c\165\x72\145\40\144\145\143\x72\x79\x70\x74\151\x6e\x67\40\104\141\x74\141\x20\x28\157\x70\145\156\163\x73\x6c\40\x70\x72\151\166\x61\164\145\x29\40\55\x20" . esc_attr(openssl_error_string()));
        SA:
        return $Bm;
    }
    private function signOpenSSL($kC)
    {
        $cn = OPENSSL_ALGO_SHA1;
        if (empty($this->cryptParams["\x64\x69\x67\x65\163\x74"])) {
            goto QA;
        }
        $cn = $this->cryptParams["\x64\151\x67\145\x73\x74"];
        QA:
        if (openssl_sign($kC, $KT, $this->key, $cn)) {
            goto JJ;
        }
        throw new Exception("\106\x61\151\154\x75\162\145\40\x53\x69\147\x6e\x69\x6e\x67\x20\x44\x61\164\x61\72\x20" . esc_attr(openssl_error_string()) . "\x20\x2d\x20" . esc_attr($cn));
        JJ:
        return $KT;
    }
    private function verifyOpenSSL($kC, $KT)
    {
        $cn = OPENSSL_ALGO_SHA1;
        if (empty($this->cryptParams["\144\x69\147\x65\163\164"])) {
            goto X1;
        }
        $cn = $this->cryptParams["\x64\x69\147\x65\163\x74"];
        X1:
        return openssl_verify($kC, $KT, $this->key, $cn);
    }
    public function encryptData($kC)
    {
        if (!($this->cryptParams["\154\151\142\162\141\x72\171"] === "\x6f\160\145\x6e\163\163\154")) {
            goto P0;
        }
        switch ($this->cryptParams["\x74\171\160\145"]) {
            case "\163\171\155\155\145\164\162\151\x63":
                return $this->encryptSymmetric($kC);
            case "\x70\165\142\154\151\143":
                return $this->encryptPublic($kC);
            case "\160\162\x69\x76\141\x74\x65":
                return $this->encryptPrivate($kC);
        }
        UM:
        K0:
        P0:
    }
    public function decryptData($kC)
    {
        if (!($this->cryptParams["\154\151\x62\x72\141\x72\171"] === "\157\160\x65\x6e\x73\163\154")) {
            goto pq;
        }
        switch ($this->cryptParams["\x74\x79\x70\145"]) {
            case "\163\x79\x6d\155\x65\164\162\151\x63":
                return $this->decryptSymmetric($kC);
            case "\160\165\x62\154\151\x63":
                return $this->decryptPublic($kC);
            case "\160\162\151\166\x61\164\x65":
                return $this->decryptPrivate($kC);
        }
        o7:
        Fe:
        pq:
    }
    public function signData($kC)
    {
        switch ($this->cryptParams["\x6c\151\x62\162\x61\x72\171"]) {
            case "\157\160\x65\156\163\x73\x6c":
                return $this->signOpenSSL($kC);
            case self::HMAC_SHA1:
                return hash_hmac("\163\x68\141\x31", $kC, $this->key, true);
        }
        f2:
        VA:
    }
    public function verifySignature($kC, $KT)
    {
        switch ($this->cryptParams["\154\151\142\x72\x61\x72\171"]) {
            case "\157\x70\145\x6e\x73\x73\x6c":
                return $this->verifyOpenSSL($kC, $KT);
            case self::HMAC_SHA1:
                $Ee = hash_hmac("\163\150\141\x31", $kC, $this->key, true);
                return strcmp($KT, $Ee) == 0;
        }
        sn:
        je:
    }
    public function getAlgorith()
    {
        return $this->getAlgorithm();
    }
    public function getAlgorithm()
    {
        return $this->cryptParams["\155\145\164\150\x6f\x64"];
    }
    public static function makeAsnSegment($Ve, $U0)
    {
        switch ($Ve) {
            case 0x2:
                if (!(ord($U0) > 0x7f)) {
                    goto F5;
                }
                $U0 = chr(0) . $U0;
                F5:
                goto Ov;
            case 0x3:
                $U0 = chr(0) . $U0;
                goto Ov;
        }
        OP:
        Ov:
        $On = strlen($U0);
        if ($On < 128) {
            goto Wj;
        }
        if ($On < 0x100) {
            goto MZ;
        }
        if ($On < 0x10000) {
            goto oa;
        }
        $YZ = null;
        goto FT;
        Wj:
        $YZ = sprintf("\x25\143\45\143\x25\163", $Ve, $On, $U0);
        goto FT;
        MZ:
        $YZ = sprintf("\x25\143\45\x63\45\143\45\163", $Ve, 0x81, $On, $U0);
        goto FT;
        oa:
        $YZ = sprintf("\45\143\45\x63\x25\x63\45\x63\x25\x73", $Ve, 0x82, $On / 0x100, $On % 0x100, $U0);
        FT:
        return $YZ;
    }
    public static function convertRSA($Jm, $b5)
    {
        $Zw = self::makeAsnSegment(0x2, $b5);
        $BN = self::makeAsnSegment(0x2, $Jm);
        $fA = self::makeAsnSegment(0x30, $BN . $Zw);
        $Gb = self::makeAsnSegment(0x3, $fA);
        $NB = pack("\x48\x2a", "\63\60\60\x44\60\66\x30\71\62\x41\70\x36\x34\70\x38\x36\106\67\60\x44\x30\61\x30\x31\60\x31\x30\65\60\60");
        $Dq = self::makeAsnSegment(0x30, $NB . $Gb);
        $g4 = base64_encode($Dq);
        $bz = "\x2d\x2d\x2d\x2d\55\x42\x45\x47\x49\x4e\40\120\125\102\x4c\x49\x43\x20\x4b\x45\131\55\55\x2d\55\x2d\12";
        $md = 0;
        qe:
        if (!($tc = substr($g4, $md, 64))) {
            goto TK;
        }
        $bz = $bz . $tc . "\xa";
        $md += 64;
        goto qe;
        TK:
        return $bz . "\x2d\55\x2d\x2d\x2d\x45\x4e\x44\x20\x50\125\102\x4c\x49\x43\40\113\x45\x59\55\x2d\x2d\55\x2d\xa";
    }
    public function serializeKey($f9)
    {
    }
    public function getX509Certificate()
    {
        return $this->x509Certificate;
    }
    public function getX509Thumbprint()
    {
        return $this->X509Thumbprint;
    }
    public static function fromEncryptedKeyElement(DOMElement $Wo)
    {
        $Av = new XMLSecEnc();
        $Av->setNode($Wo);
        if ($PX = $Av->locateKey()) {
            goto GE;
        }
        throw new Exception("\x55\156\x61\142\154\x65\40\164\157\x20\154\x6f\143\x61\164\x65\40\141\x6c\x67\157\x72\x69\x74\150\x6d\40\x66\x6f\162\40\164\150\x69\163\40\x45\x6e\x63\x72\171\x70\x74\x65\144\40\x4b\x65\x79");
        GE:
        $PX->isEncrypted = true;
        $PX->encryptedCtx = $Av;
        XMLSecEnc::staticLocateKeyInfo($PX, $Wo);
        return $PX;
    }
}
