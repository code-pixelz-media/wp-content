<?php
/**
 * This file is a part of the miniorange-saml-20-single-sign-on plugin.
 *
 * @link https://plugins.miniorange.com/
 * @author miniOrange
 * @package miniorange-saml-20-single-sign-on
 */



abstract class BasicEnum
{
    private static $constCacheArray = null;
    public static function getConstants()
    {
        if (!(self::$constCacheArray == null)) {
            goto J7;
        }
        self::$constCacheArray = array();
        J7:
        $lb = get_called_class();
        $dr = self::$constCacheArray;
        if (isset($dr[$lb])) {
            goto R9;
        }
        $Dy = new ReflectionClass($lb);
        self::$constCacheArray[$lb] = $Dy->getConstants();
        R9:
        return self::$constCacheArray[$lb];
    }
    public static function isValidName($bX, $gP = false)
    {
        $P1 = self::getConstants();
        if (!$gP) {
            goto RZ;
        }
        return isset($P1[$bX]);
        RZ:
        $mu = array_map("\x73\164\x72\x74\x6f\x6c\157\167\145\x72", array_keys($P1));
        return mo_saml_in_array(strtolower($bX), $mu);
    }
    public static function isValidValue($OP, $gP = true)
    {
        $gl = array_values(self::getConstants());
        return mo_saml_in_array($OP, $gl, $gP);
    }
}
