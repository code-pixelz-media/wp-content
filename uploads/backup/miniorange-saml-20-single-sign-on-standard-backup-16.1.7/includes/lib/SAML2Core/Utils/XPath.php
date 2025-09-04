<?php
/**
 * This file is a part of the miniorange-saml-20-single-sign-on plugin.
 *
 * @link https://plugins.miniorange.com/
 * @author miniOrange
 * @package miniorange-saml-20-single-sign-on
 */



namespace RobRichards\XMLSecLibs\Utils;

class XPath
{
    const ALPHANUMERIC = "\x5c\167\134\144";
    const NUMERIC = "\x5c\x64";
    const LETTERS = "\134\167";
    const EXTENDED_ALPHANUMERIC = "\134\x77\x5c\x64\134\163\x5c\x2d\137\x3a\134\56";
    const SINGLE_QUOTE = "\47";
    const DOUBLE_QUOTE = "\x22";
    const ALL_QUOTES = "\133\x27\x22\135";
    public static function filterAttrValue($OP, $PD = self::ALL_QUOTES)
    {
        return preg_replace("\x23" . $PD . "\x23", '', $OP);
    }
    public static function filterAttrName($bX, $Zv = self::EXTENDED_ALPHANUMERIC)
    {
        return preg_replace("\x23\133\x5e" . $Zv . "\135\x23", '', $bX);
    }
}
