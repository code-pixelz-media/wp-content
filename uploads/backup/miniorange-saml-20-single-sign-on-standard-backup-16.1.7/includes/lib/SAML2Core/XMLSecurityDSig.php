<?php
/**
 * This file is a part of the miniorange-saml-20-single-sign-on plugin.
 *
 * @link https://plugins.miniorange.com/
 * @author miniOrange
 * @package miniorange-saml-20-single-sign-on
 */



namespace RobRichards\XMLSecLibs;

use DOMDocument;
use DOMElement;
use DOMNode;
use DOMXPath;
use Exception;
use RobRichards\XMLSecLibs\Utils\XPath;
class XMLSecurityDSig
{
    const XMLDSIGNS = "\x68\164\x74\x70\72\x2f\57\167\x77\167\x2e\167\x33\56\157\162\x67\57\62\60\60\x30\x2f\x30\71\x2f\170\155\x6c\144\163\151\x67\43";
    const SHA1 = "\x68\x74\x74\x70\72\57\57\167\167\167\x2e\167\x33\56\157\162\147\x2f\x32\x30\x30\60\x2f\x30\x39\x2f\x78\155\x6c\x64\x73\151\147\x23\163\150\141\61";
    const SHA256 = "\150\164\164\160\x3a\x2f\x2f\167\x77\x77\x2e\x77\x33\56\x6f\x72\x67\57\62\x30\60\61\57\x30\64\x2f\170\x6d\x6c\x65\x6e\143\43\163\150\x61\x32\x35\x36";
    const SHA384 = "\150\x74\164\x70\x3a\x2f\57\x77\x77\x77\56\x77\63\56\157\162\x67\x2f\62\60\60\x31\x2f\60\64\x2f\x78\x6d\154\144\163\151\x67\x2d\x6d\157\x72\x65\x23\x73\x68\141\x33\70\x34";
    const SHA512 = "\150\164\x74\160\72\x2f\57\167\x77\167\x2e\x77\x33\56\157\162\147\57\62\x30\60\61\x2f\x30\x34\x2f\x78\x6d\x6c\x65\156\143\43\163\150\141\65\x31\x32";
    const RIPEMD160 = "\x68\164\x74\x70\72\x2f\57\167\167\x77\x2e\x77\63\56\x6f\162\147\x2f\x32\60\x30\x31\x2f\60\64\57\170\155\x6c\x65\156\143\43\162\151\x70\x65\x6d\x64\x31\66\x30";
    const C14N = "\150\x74\x74\160\72\x2f\x2f\167\x77\167\x2e\167\63\56\x6f\162\147\57\x54\x52\x2f\62\x30\x30\x31\57\x52\105\x43\x2d\170\x6d\x6c\x2d\143\61\x34\156\55\62\x30\60\x31\60\x33\61\x35";
    const C14N_COMMENTS = "\x68\164\x74\x70\72\57\57\x77\167\x77\56\167\x33\56\x6f\162\147\x2f\124\x52\x2f\x32\x30\60\x31\57\x52\105\103\x2d\170\x6d\154\x2d\x63\x31\64\156\x2d\x32\x30\60\x31\x30\x33\61\65\43\x57\x69\164\x68\103\x6f\x6d\155\145\156\x74\x73";
    const EXC_C14N = "\150\x74\x74\160\72\x2f\57\x77\x77\167\56\x77\63\x2e\157\x72\x67\x2f\62\60\60\x31\x2f\61\60\x2f\x78\x6d\154\x2d\145\x78\143\55\143\x31\x34\156\43";
    const EXC_C14N_COMMENTS = "\150\164\x74\160\x3a\57\x2f\167\167\x77\x2e\x77\x33\56\157\x72\147\57\x32\x30\x30\x31\57\61\x30\57\x78\x6d\x6c\x2d\145\170\143\x2d\143\x31\x34\x6e\43\127\151\x74\x68\x43\157\x6d\155\145\x6e\x74\163";
    const template = "\x3c\144\x73\72\x53\151\147\x6e\141\164\165\x72\145\40\x78\x6d\154\x6e\x73\x3a\144\x73\75\x22\x68\164\x74\160\x3a\x2f\57\167\x77\167\56\167\63\56\157\162\147\x2f\62\60\x30\x30\57\60\71\57\x78\x6d\x6c\x64\163\x69\x67\x23\x22\76\xd\12\x20\x20\x3c\x64\x73\x3a\123\x69\147\x6e\145\144\111\x6e\x66\x6f\76\xd\12\40\40\x20\x20\74\144\x73\72\123\x69\147\x6e\x61\164\x75\162\145\x4d\x65\164\150\x6f\144\x20\x2f\x3e\xd\12\x20\x20\74\x2f\144\x73\x3a\123\151\147\156\145\144\x49\156\x66\x6f\76\xd\xa\x3c\x2f\144\x73\72\123\151\x67\156\141\x74\x75\162\145\76";
    const BASE_TEMPLATE = "\74\123\x69\147\x6e\x61\164\165\162\145\x20\x78\x6d\154\156\163\75\42\x68\164\x74\x70\72\57\x2f\167\x77\167\x2e\x77\63\x2e\x6f\x72\147\57\x32\x30\60\x30\x2f\60\x39\x2f\170\155\154\144\x73\x69\x67\43\42\x3e\15\xa\40\x20\74\123\x69\147\x6e\x65\144\x49\156\146\x6f\x3e\xd\xa\x20\40\x20\40\74\123\151\x67\x6e\x61\x74\x75\x72\145\x4d\145\x74\x68\x6f\144\40\x2f\76\15\12\x20\x20\x3c\x2f\123\x69\147\x6e\145\x64\x49\156\x66\157\x3e\15\12\x3c\x2f\x53\x69\147\x6e\x61\x74\x75\162\145\x3e";
    public $sigNode = null;
    public $idKeys = array();
    public $idNS = array();
    private $signedInfo = null;
    private $xPathCtx = null;
    private $canonicalMethod = null;
    private $prefix = '';
    private $searchpfx = "\163\x65\x63\x64\x73\x69\147";
    private $validatedNodes = null;
    public function __construct($gU = "\x64\163")
    {
        $eU = self::BASE_TEMPLATE;
        if (empty($gU)) {
            goto Od;
        }
        $this->prefix = $gU . "\x3a";
        $bn = array("\x3c\x53", "\74\x2f\x53", "\x78\x6d\x6c\156\163\75");
        $lz = array("\x3c{$gU}\x3a\x53", "\74\57{$gU}\72\x53", "\170\x6d\154\156\x73\72{$gU}\75");
        $eU = str_replace($bn, $lz, $eU);
        Od:
        $Gd = new DOMDocument();
        $Gd->loadXML($eU);
        $this->sigNode = $Gd->documentElement;
    }
    private function resetXPathObj()
    {
        $this->xPathCtx = null;
    }
    private function getXPathObj()
    {
        if (!(empty($this->xPathCtx) && !empty($this->sigNode))) {
            goto QG;
        }
        $oo = new DOMXPath($this->sigNode->ownerDocument);
        $oo->registerNamespace("\x73\145\143\144\163\151\x67", self::XMLDSIGNS);
        $this->xPathCtx = $oo;
        QG:
        return $this->xPathCtx;
    }
    public static function generateGUID($gU = "\x70\x66\x78")
    {
        $lv = md5(uniqid(mt_rand(), true));
        $i8 = $gU . substr($lv, 0, 8) . "\x2d" . substr($lv, 8, 4) . "\x2d" . substr($lv, 12, 4) . "\55" . substr($lv, 16, 4) . "\55" . substr($lv, 20, 12);
        return $i8;
    }
    public static function generate_GUID($gU = "\x70\146\170")
    {
        return self::generateGUID($gU);
    }
    public function locateSignature($tV, $eF = 0)
    {
        if ($tV instanceof DOMDocument) {
            goto L2;
        }
        $eI = $tV->ownerDocument;
        goto Fu;
        L2:
        $eI = $tV;
        Fu:
        if (!$eI) {
            goto UD;
        }
        $oo = new DOMXPath($eI);
        $oo->registerNamespace("\163\145\143\x64\163\151\x67", self::XMLDSIGNS);
        $eO = "\x2e\x2f\x2f\x73\145\x63\144\163\151\147\72\123\x69\147\156\141\x74\x75\x72\145";
        $tM = $oo->query($eO, $tV);
        $this->sigNode = $tM->item($eF);
        $eO = "\56\57\x73\x65\143\144\163\x69\147\x3a\x53\151\x67\x6e\145\x64\111\x6e\x66\x6f";
        $tM = $oo->query($eO, $this->sigNode);
        if (!($tM->length > 1)) {
            goto kE;
        }
        throw new Exception("\x49\x6e\x76\x61\x6c\151\x64\x20\x73\x74\162\165\143\164\x75\x72\145\x20\x2d\x20\124\157\157\40\x6d\141\156\x79\x20\123\151\x67\156\x65\144\111\156\146\157\x20\x65\x6c\x65\x6d\145\x6e\164\x73\x20\146\x6f\x75\156\144");
        kE:
        return $this->sigNode;
        UD:
        return null;
    }
    public function createNewSignNode($bX, $OP = null)
    {
        $eI = $this->sigNode->ownerDocument;
        if (!is_null($OP)) {
            goto TD;
        }
        $kV = $eI->createElementNS(self::XMLDSIGNS, $this->prefix . $bX);
        goto T7;
        TD:
        $kV = $eI->createElementNS(self::XMLDSIGNS, $this->prefix . $bX, $OP);
        T7:
        return $kV;
    }
    public function setCanonicalMethod($O6)
    {
        switch ($O6) {
            case "\150\164\164\x70\x3a\x2f\57\167\167\x77\56\x77\x33\x2e\x6f\x72\147\57\x54\x52\57\x32\60\60\61\57\x52\x45\x43\55\170\155\x6c\x2d\x63\x31\64\x6e\x2d\62\x30\60\x31\x30\63\61\65":
            case "\150\x74\164\x70\x3a\57\x2f\167\167\167\56\x77\x33\x2e\157\x72\x67\x2f\124\122\57\x32\x30\60\x31\x2f\122\x45\x43\x2d\170\155\154\x2d\x63\x31\x34\x6e\55\62\x30\60\x31\60\63\61\x35\43\127\x69\x74\x68\x43\x6f\x6d\x6d\x65\x6e\x74\x73":
            case "\x68\x74\x74\x70\x3a\57\57\x77\x77\167\x2e\x77\63\x2e\157\162\147\57\62\60\60\61\57\61\x30\x2f\x78\155\x6c\55\x65\170\143\x2d\x63\61\x34\x6e\x23":
            case "\150\164\x74\x70\x3a\x2f\57\x77\x77\167\x2e\x77\63\x2e\x6f\162\x67\57\x32\60\60\x31\57\x31\x30\57\170\155\x6c\x2d\145\170\143\55\143\61\64\x6e\43\127\x69\164\150\103\x6f\x6d\155\145\156\x74\163":
                $this->canonicalMethod = $O6;
                goto qr;
            default:
                throw new Exception("\111\156\166\141\154\151\144\x20\x43\141\156\157\x6e\151\x63\x61\x6c\x20\x4d\x65\164\x68\x6f\x64");
        }
        Qb:
        qr:
        if (!($oo = $this->getXPathObj())) {
            goto Nb;
        }
        $eO = "\56\57" . $this->searchpfx . "\x3a\123\x69\x67\x6e\145\144\x49\x6e\x66\157";
        $tM = $oo->query($eO, $this->sigNode);
        if (!($mS = $tM->item(0))) {
            goto Uj;
        }
        $eO = "\x2e\x2f" . $this->searchpfx . "\103\x61\156\x6f\156\151\x63\141\x6c\x69\172\x61\164\151\157\x6e\115\x65\x74\x68\x6f\144";
        $tM = $oo->query($eO, $mS);
        if ($Qq = $tM->item(0)) {
            goto Nn;
        }
        $Qq = $this->createNewSignNode("\103\x61\x6e\x6f\x6e\151\143\141\x6c\151\172\x61\x74\151\157\156\115\145\x74\150\x6f\x64");
        $mS->insertBefore($Qq, $mS->firstChild);
        Nn:
        $Qq->setAttribute("\x41\x6c\x67\x6f\x72\x69\x74\150\x6d", $this->canonicalMethod);
        Uj:
        Nb:
    }
    private function canonicalizeData($kV, $jk, $p6 = null, $Lp = null)
    {
        $xn = false;
        $el = false;
        switch ($jk) {
            case "\x68\164\x74\160\x3a\x2f\x2f\x77\x77\x77\x2e\167\63\56\x6f\x72\x67\x2f\x54\122\x2f\x32\60\60\61\57\122\x45\x43\55\x78\x6d\x6c\x2d\x63\x31\x34\156\x2d\x32\60\x30\x31\60\63\61\x35":
                $xn = false;
                $el = false;
                goto xV;
            case "\150\x74\164\x70\x3a\x2f\x2f\167\x77\167\56\x77\x33\56\x6f\162\x67\57\124\122\x2f\62\60\x30\61\x2f\x52\105\103\55\170\155\x6c\x2d\x63\x31\x34\156\55\62\60\x30\61\60\63\x31\65\43\x57\151\x74\x68\103\157\155\155\x65\156\164\x73":
                $el = true;
                goto xV;
            case "\150\164\164\x70\72\x2f\x2f\167\x77\x77\x2e\x77\63\x2e\157\162\x67\x2f\62\60\x30\x31\x2f\x31\x30\57\x78\155\x6c\55\145\170\143\x2d\143\61\x34\156\43":
                $xn = true;
                goto xV;
            case "\150\164\x74\x70\72\x2f\x2f\x77\167\x77\x2e\x77\x33\x2e\157\x72\147\57\x32\60\x30\x31\x2f\x31\x30\x2f\x78\155\x6c\55\x65\170\143\x2d\x63\x31\x34\x6e\x23\x57\151\x74\150\x43\x6f\155\x6d\x65\x6e\x74\163":
                $xn = true;
                $el = true;
                goto xV;
        }
        Jr:
        xV:
        if (!(is_null($p6) && $kV instanceof DOMNode && $kV->ownerDocument !== null && $kV->isSameNode($kV->ownerDocument->documentElement))) {
            goto sV;
        }
        $Wo = $kV;
        Ht:
        if (!($WV = $Wo->previousSibling)) {
            goto jP;
        }
        if (!($WV->nodeType == XML_PI_NODE || $WV->nodeType == XML_COMMENT_NODE && $el)) {
            goto e1;
        }
        goto jP;
        e1:
        $Wo = $WV;
        goto Ht;
        jP:
        if (!($WV == null)) {
            goto ob;
        }
        $kV = $kV->ownerDocument;
        ob:
        sV:
        return $kV->C14N($xn, $el, $p6, $Lp);
    }
    public function canonicalizeSignedInfo()
    {
        $eI = $this->sigNode->ownerDocument;
        $jk = null;
        if (!$eI) {
            goto hN;
        }
        $oo = $this->getXPathObj();
        $eO = "\56\x2f\163\x65\x63\144\163\151\x67\x3a\123\151\x67\x6e\x65\144\111\156\146\x6f";
        $tM = $oo->query($eO, $this->sigNode);
        if (!($tM->length > 1)) {
            goto jj;
        }
        throw new Exception("\x49\x6e\x76\x61\x6c\x69\x64\x20\163\x74\162\165\143\164\x75\162\145\40\x2d\40\x54\x6f\x6f\x20\x6d\x61\x6e\171\40\x53\x69\147\156\145\x64\111\156\x66\x6f\x20\x65\x6c\x65\x6d\x65\x6e\164\x73\x20\146\x6f\x75\x6e\144");
        jj:
        if (!($aI = $tM->item(0))) {
            goto kW;
        }
        $eO = "\x2e\x2f\163\145\143\144\163\x69\147\x3a\103\141\156\157\x6e\x69\x63\x61\x6c\151\x7a\x61\x74\x69\157\x6e\x4d\145\x74\150\x6f\x64";
        $tM = $oo->query($eO, $aI);
        $Lp = null;
        if (!($Qq = $tM->item(0))) {
            goto k9;
        }
        $jk = $Qq->getAttribute("\101\x6c\147\x6f\x72\151\164\x68\x6d");
        foreach ($Qq->childNodes as $kV) {
            if (!($kV->localName == "\x49\x6e\143\154\x75\x73\151\166\145\116\x61\x6d\x65\163\x70\x61\x63\145\x73")) {
                goto MY;
            }
            if (!($sj = $kV->getAttribute("\x50\x72\x65\x66\151\x78\x4c\151\163\x74"))) {
                goto xI;
            }
            $fT = array_filter(explode("\x20", $sj));
            if (!(count($fT) > 0)) {
                goto aG;
            }
            $Lp = array_merge($Lp ? $Lp : array(), $fT);
            aG:
            xI:
            MY:
            SH:
        }
        Hl:
        k9:
        $this->signedInfo = $this->canonicalizeData($aI, $jk, null, $Lp);
        return $this->signedInfo;
        kW:
        hN:
        return null;
    }
    public function calculateDigest($nu, $kC, $RU = true)
    {
        switch ($nu) {
            case self::SHA1:
                $Fv = "\x73\150\141\61";
                goto Xq;
            case self::SHA256:
                $Fv = "\163\150\141\x32\65\x36";
                goto Xq;
            case self::SHA384:
                $Fv = "\x73\x68\141\x33\x38\x34";
                goto Xq;
            case self::SHA512:
                $Fv = "\163\x68\141\65\x31\62";
                goto Xq;
            case self::RIPEMD160:
                $Fv = "\162\x69\x70\145\x6d\x64\x31\x36\60";
                goto Xq;
            default:
                throw new Exception("\x43\x61\156\156\157\164\40\166\x61\154\151\144\141\x74\145\40\144\151\147\145\163\164\x3a\40\x55\x6e\163\165\x70\160\157\x72\164\145\144\x20\x41\x6c\x67\157\162\x69\x74\150\155\x20\74" . esc_html($nu) . "\x3e");
        }
        x5:
        Xq:
        $yE = hash($Fv, $kC, true);
        if (!$RU) {
            goto Sc;
        }
        $yE = base64_encode($yE);
        Sc:
        return $yE;
    }
    public function validateDigest($YD, $kC)
    {
        $oo = new DOMXPath($YD->ownerDocument);
        $oo->registerNamespace("\163\145\143\144\163\x69\x67", self::XMLDSIGNS);
        $eO = "\163\x74\x72\151\x6e\x67\50\x2e\x2f\163\x65\x63\144\x73\x69\x67\x3a\x44\151\x67\x65\x73\x74\115\145\x74\x68\x6f\x64\57\100\x41\x6c\147\157\x72\151\164\x68\155\x29";
        $nu = $oo->evaluate($eO, $YD);
        $aC = $this->calculateDigest($nu, $kC, false);
        $eO = "\163\164\x72\151\x6e\x67\50\x2e\57\163\x65\143\144\163\x69\x67\72\104\151\147\145\163\164\x56\141\154\x75\x65\x29";
        $ik = $oo->evaluate($eO, $YD);
        return $aC === base64_decode($ik);
    }
    public function processTransforms($YD, $GC, $EP = true)
    {
        $kC = $GC;
        $oo = new DOMXPath($YD->ownerDocument);
        $oo->registerNamespace("\163\145\143\144\163\x69\147", self::XMLDSIGNS);
        $eO = "\x2e\x2f\x73\145\x63\144\x73\151\x67\72\124\162\x61\x6e\163\x66\x6f\x72\x6d\x73\x2f\x73\145\x63\144\x73\151\x67\x3a\124\x72\x61\156\x73\x66\x6f\x72\155";
        $k9 = $oo->query($eO, $YD);
        $Yp = "\150\164\164\160\x3a\57\x2f\167\167\x77\56\167\63\56\x6f\162\147\57\124\122\x2f\62\x30\x30\61\x2f\122\x45\x43\x2d\170\x6d\154\x2d\143\x31\64\x6e\55\62\60\60\61\60\63\x31\x35";
        $p6 = null;
        $Lp = null;
        foreach ($k9 as $F5) {
            $ef = $F5->getAttribute("\x41\154\x67\x6f\162\x69\164\x68\155");
            switch ($ef) {
                case "\x68\164\x74\160\72\x2f\57\167\x77\167\56\x77\x33\56\157\x72\147\57\x32\60\60\61\x2f\61\x30\57\x78\155\x6c\55\x65\x78\143\55\x63\x31\64\x6e\x23":
                case "\150\164\x74\x70\x3a\57\57\x77\x77\x77\56\x77\63\x2e\157\x72\147\57\62\60\60\x31\57\x31\60\x2f\170\155\x6c\x2d\x65\x78\x63\55\143\x31\64\x6e\x23\x57\x69\x74\x68\x43\x6f\x6d\155\145\x6e\164\163":
                    if (!$EP) {
                        goto vK;
                    }
                    $Yp = $ef;
                    goto MC;
                    vK:
                    $Yp = "\150\164\x74\x70\x3a\x2f\x2f\167\x77\x77\56\167\63\56\x6f\x72\147\57\62\x30\x30\61\x2f\x31\x30\57\170\155\x6c\55\x65\x78\x63\x2d\x63\x31\x34\156\x23";
                    MC:
                    $kV = $F5->firstChild;
                    j_:
                    if (!$kV) {
                        goto l1;
                    }
                    if (!($kV->localName == "\111\156\143\x6c\x75\x73\151\x76\x65\116\x61\x6d\x65\x73\x70\141\143\x65\163")) {
                        goto Ie;
                    }
                    if (!($sj = $kV->getAttribute("\x50\x72\145\146\x69\x78\114\151\x73\164"))) {
                        goto jZ;
                    }
                    $fT = array();
                    $yK = explode("\x20", $sj);
                    foreach ($yK as $sj) {
                        $Pg = trim($sj);
                        if (empty($Pg)) {
                            goto Vd;
                        }
                        $fT[] = $Pg;
                        Vd:
                        QK:
                    }
                    s_:
                    if (!(count($fT) > 0)) {
                        goto cG;
                    }
                    $Lp = $fT;
                    cG:
                    jZ:
                    goto l1;
                    Ie:
                    $kV = $kV->nextSibling;
                    goto j_;
                    l1:
                    goto D9;
                case "\x68\164\x74\x70\x3a\x2f\x2f\167\x77\167\56\167\x33\56\x6f\162\x67\57\124\122\57\62\x30\x30\x31\57\x52\105\x43\55\170\155\x6c\x2d\x63\x31\x34\156\55\62\60\x30\61\60\x33\x31\65":
                case "\x68\164\164\x70\72\57\x2f\x77\x77\167\x2e\x77\63\x2e\x6f\x72\x67\x2f\x54\122\57\62\x30\60\x31\57\x52\x45\x43\x2d\x78\155\154\55\143\61\x34\156\x2d\62\60\x30\61\60\63\x31\x35\x23\127\x69\164\150\103\x6f\155\155\145\x6e\x74\163":
                    if (!$EP) {
                        goto yW;
                    }
                    $Yp = $ef;
                    goto vX;
                    yW:
                    $Yp = "\150\x74\x74\x70\72\x2f\x2f\x77\167\x77\x2e\x77\x33\x2e\x6f\x72\x67\57\124\x52\x2f\x32\x30\x30\61\57\x52\105\x43\55\170\x6d\x6c\x2d\143\61\64\x6e\x2d\62\60\x30\61\60\63\x31\65";
                    vX:
                    goto D9;
                case "\150\x74\x74\x70\x3a\x2f\x2f\167\x77\167\x2e\167\63\56\x6f\162\x67\57\x54\x52\x2f\61\x39\x39\71\57\x52\x45\x43\55\x78\x70\x61\164\x68\x2d\61\x39\71\x39\61\x31\x31\x36":
                    $kV = $F5->firstChild;
                    B3:
                    if (!$kV) {
                        goto lq;
                    }
                    if (!($kV->localName == "\130\120\x61\164\150")) {
                        goto LB;
                    }
                    $p6 = array();
                    $p6["\x71\165\x65\x72\x79"] = "\x28\56\57\x2f\56\40\x7c\x20\56\x2f\57\x40\52\x20\174\x20\56\57\57\x6e\141\x6d\145\163\160\x61\143\x65\x3a\x3a\52\51\x5b" . $kV->nodeValue . "\135";
                    $p6["\x6e\x61\155\145\163\160\x61\x63\145\163"] = array();
                    $Up = $oo->query("\x2e\x2f\156\x61\155\x65\x73\x70\x61\x63\145\x3a\x3a\x2a", $kV);
                    foreach ($Up as $hO) {
                        if (!($hO->localName != "\x78\x6d\x6c")) {
                            goto AQ;
                        }
                        $p6["\x6e\141\155\145\x73\160\x61\x63\145\163"][$hO->localName] = $hO->nodeValue;
                        AQ:
                        mq:
                    }
                    CU:
                    goto lq;
                    LB:
                    $kV = $kV->nextSibling;
                    goto B3;
                    lq:
                    goto D9;
            }
            HP:
            D9:
            ou:
        }
        m1:
        if (!$kC instanceof DOMNode) {
            goto Zw;
        }
        $kC = $this->canonicalizeData($GC, $Yp, $p6, $Lp);
        Zw:
        return $kC;
    }
    public function processRefNode($YD)
    {
        $IB = null;
        $EP = true;
        if ($dW = $YD->getAttribute("\125\x52\111")) {
            goto bN;
        }
        $EP = false;
        $IB = $YD->ownerDocument;
        goto Ky;
        bN:
        $Kz = parse_url($dW);
        if (!empty($Kz["\x70\141\164\x68"])) {
            goto Yl;
        }
        if ($Di = $Kz["\146\162\x61\x67\155\x65\156\x74"]) {
            goto SC;
        }
        $IB = $YD->ownerDocument;
        goto X7;
        SC:
        $EP = false;
        $S9 = new DOMXPath($YD->ownerDocument);
        if (!($this->idNS && is_array($this->idNS))) {
            goto qA;
        }
        foreach ($this->idNS as $X4 => $Ea) {
            $S9->registerNamespace($X4, $Ea);
            d8:
        }
        eP:
        qA:
        $HV = "\100\x49\144\x3d\x22" . XPath::filterAttrValue($Di, XPath::DOUBLE_QUOTE) . "\42";
        if (!is_array($this->idKeys)) {
            goto MN;
        }
        foreach ($this->idKeys as $lo) {
            $HV .= "\x20\x6f\x72\x20\x40" . XPath::filterAttrName($lo) . "\75\x22" . XPath::filterAttrValue($Di, XPath::DOUBLE_QUOTE) . "\42";
            hW:
        }
        x0:
        MN:
        $eO = "\x2f\57\52\x5b" . $HV . "\135";
        $IB = $S9->query($eO)->item(0);
        X7:
        Yl:
        Ky:
        $kC = $this->processTransforms($YD, $IB, $EP);
        if ($this->validateDigest($YD, $kC)) {
            goto qb;
        }
        return false;
        qb:
        if (!$IB instanceof DOMNode) {
            goto Uu;
        }
        if (!empty($Di)) {
            goto ZF;
        }
        $this->validatedNodes[] = $IB;
        goto tZ;
        ZF:
        $this->validatedNodes[$Di] = $IB;
        tZ:
        Uu:
        return true;
    }
    public function getRefNodeID($YD)
    {
        if (!($dW = $YD->getAttribute("\x55\x52\111"))) {
            goto Q8;
        }
        $Kz = parse_url($dW);
        if (!empty($Kz["\160\141\164\150"])) {
            goto zX;
        }
        if (!($Di = $Kz["\x66\x72\x61\x67\x6d\x65\156\x74"])) {
            goto xD;
        }
        return $Di;
        xD:
        zX:
        Q8:
        return null;
    }
    public function getRefIDs()
    {
        $zG = array();
        $oo = $this->getXPathObj();
        $eO = "\56\x2f\163\145\143\x64\163\x69\x67\72\x53\151\147\156\145\x64\x49\156\x66\x6f\x5b\61\x5d\57\x73\x65\x63\144\163\x69\147\x3a\x52\x65\146\x65\162\x65\x6e\143\x65";
        $tM = $oo->query($eO, $this->sigNode);
        if (!($tM->length == 0)) {
            goto I5;
        }
        throw new Exception("\x52\x65\146\145\162\x65\156\143\x65\x20\156\157\144\145\163\x20\156\157\164\x20\146\x6f\165\156\144");
        I5:
        foreach ($tM as $YD) {
            $zG[] = $this->getRefNodeID($YD);
            Oq:
        }
        nx:
        return $zG;
    }
    public function validateReference()
    {
        $p1 = $this->sigNode->ownerDocument->documentElement;
        if ($p1->isSameNode($this->sigNode)) {
            goto Wg;
        }
        if (!($this->sigNode->parentNode != null)) {
            goto aE;
        }
        $this->sigNode->parentNode->removeChild($this->sigNode);
        aE:
        Wg:
        $oo = $this->getXPathObj();
        $eO = "\x2e\x2f\163\x65\143\x64\163\151\147\x3a\123\x69\x67\156\145\144\111\156\x66\x6f\133\61\x5d\x2f\163\x65\143\x64\163\151\x67\72\122\x65\146\x65\162\x65\x6e\143\x65";
        $tM = $oo->query($eO, $this->sigNode);
        if (!($tM->length == 0)) {
            goto tb;
        }
        throw new Exception("\122\x65\x66\145\162\145\x6e\143\145\40\x6e\x6f\x64\x65\x73\x20\156\x6f\164\x20\x66\x6f\165\x6e\144");
        tb:
        $this->validatedNodes = array();
        foreach ($tM as $YD) {
            if ($this->processRefNode($YD)) {
                goto CN;
            }
            $this->validatedNodes = null;
            throw new Exception("\x52\x65\146\x65\x72\145\156\143\145\40\166\x61\x6c\x69\144\141\164\x69\157\x6e\40\146\x61\x69\154\145\x64");
            CN:
            UT:
        }
        gO:
        return true;
    }
    private function addRefInternal($Xu, $kV, $ef, $Xg = null, $gt = null)
    {
        $gU = null;
        $ab = null;
        $z9 = "\x49\144";
        $xF = true;
        $s2 = false;
        if (!is_array($gt)) {
            goto x7;
        }
        $gU = empty($gt["\x70\x72\145\146\151\170"]) ? null : $gt["\x70\x72\145\146\x69\x78"];
        $ab = empty($gt["\160\x72\145\146\151\x78\x5f\x6e\163"]) ? null : $gt["\x70\x72\x65\146\x69\x78\x5f\x6e\163"];
        $z9 = empty($gt["\x69\x64\137\x6e\141\x6d\x65"]) ? "\x49\144" : $gt["\151\144\x5f\x6e\141\155\x65"];
        $xF = !isset($gt["\x6f\x76\x65\x72\167\162\151\x74\x65"]) ? true : (bool) $gt["\x6f\166\x65\162\x77\x72\151\x74\x65"];
        $s2 = !isset($gt["\146\157\162\x63\x65\137\165\x72\151"]) ? false : (bool) $gt["\x66\x6f\162\143\x65\137\165\x72\151"];
        x7:
        $Vh = $z9;
        if (empty($gU)) {
            goto Wi;
        }
        $Vh = $gU . "\72" . $Vh;
        Wi:
        $YD = $this->createNewSignNode("\x52\145\146\x65\162\x65\x6e\143\145");
        $Xu->appendChild($YD);
        if (!$kV instanceof DOMDocument) {
            goto J2;
        }
        if ($s2) {
            goto Z1;
        }
        goto i6;
        J2:
        $dW = null;
        if ($xF) {
            goto VX;
        }
        $dW = $ab ? $kV->getAttributeNS($ab, $z9) : $kV->getAttribute($z9);
        VX:
        if (!empty($dW)) {
            goto t8;
        }
        $dW = self::generateGUID();
        $kV->setAttributeNS($ab, $Vh, $dW);
        t8:
        $YD->setAttribute("\125\x52\111", "\43" . $dW);
        goto i6;
        Z1:
        $YD->setAttribute("\125\x52\x49", '');
        i6:
        $d3 = $this->createNewSignNode("\124\162\x61\156\x73\x66\x6f\x72\x6d\163");
        $YD->appendChild($d3);
        if (is_array($Xg)) {
            goto Z4;
        }
        if (!empty($this->canonicalMethod)) {
            goto oT;
        }
        goto I9;
        Z4:
        foreach ($Xg as $F5) {
            $L8 = $this->createNewSignNode("\x54\162\141\156\x73\146\x6f\x72\155");
            $d3->appendChild($L8);
            if (is_array($F5) && !empty($F5["\150\x74\x74\160\x3a\57\x2f\x77\167\x77\56\x77\x33\56\x6f\162\147\x2f\124\122\57\x31\x39\x39\x39\x2f\122\105\x43\x2d\x78\x70\x61\x74\x68\55\x31\x39\x39\71\x31\x31\x31\66"]) && !empty($F5["\150\x74\x74\160\72\x2f\x2f\x77\x77\x77\x2e\x77\63\56\x6f\x72\x67\57\124\x52\57\61\x39\x39\x39\x2f\x52\x45\103\x2d\170\160\x61\x74\150\x2d\61\x39\71\71\61\x31\x31\66"]["\161\165\145\x72\x79"])) {
                goto ON;
            }
            $L8->setAttribute("\101\154\x67\157\x72\x69\x74\150\155", $F5);
            goto le;
            ON:
            $L8->setAttribute("\101\154\x67\157\x72\151\164\x68\x6d", "\150\x74\x74\x70\x3a\x2f\x2f\x77\x77\x77\56\x77\63\56\x6f\162\147\57\x54\122\57\x31\x39\x39\x39\57\122\x45\x43\55\x78\x70\x61\164\x68\x2d\61\71\x39\71\x31\61\x31\66");
            $Tf = $this->createNewSignNode("\130\x50\x61\164\x68", $F5["\x68\x74\x74\160\72\x2f\57\167\x77\x77\x2e\167\x33\x2e\x6f\x72\147\x2f\x54\x52\57\61\71\71\71\57\122\105\x43\55\x78\x70\x61\x74\150\x2d\x31\71\x39\71\61\x31\61\x36"]["\161\x75\x65\x72\x79"]);
            $L8->appendChild($Tf);
            if (empty($F5["\150\164\164\x70\72\57\x2f\167\167\x77\56\167\63\x2e\x6f\162\147\57\124\x52\x2f\x31\x39\71\x39\57\122\105\103\x2d\170\160\141\x74\x68\x2d\61\x39\71\x39\x31\x31\x31\x36"]["\156\x61\155\x65\163\160\141\143\145\163"])) {
                goto M4;
            }
            foreach ($F5["\150\x74\164\x70\72\x2f\57\x77\167\x77\56\167\63\x2e\x6f\162\x67\x2f\124\x52\x2f\61\71\x39\x39\57\x52\x45\x43\55\x78\x70\x61\164\150\x2d\x31\71\x39\x39\61\61\x31\66"]["\156\x61\155\x65\x73\160\141\x63\x65\x73"] as $gU => $yA) {
                $Tf->setAttributeNS("\x68\164\x74\x70\72\57\57\167\x77\x77\56\x77\x33\x2e\x6f\x72\x67\57\62\60\60\60\57\170\x6d\154\156\163\x2f", "\x78\x6d\154\x6e\163\72{$gU}", $yA);
                Sq:
            }
            wj:
            M4:
            le:
            vZ:
        }
        cW:
        goto I9;
        oT:
        $L8 = $this->createNewSignNode("\124\x72\141\x6e\163\x66\x6f\162\155");
        $d3->appendChild($L8);
        $L8->setAttribute("\101\x6c\x67\x6f\x72\151\x74\150\x6d", $this->canonicalMethod);
        I9:
        $Ed = $this->processTransforms($YD, $kV);
        $aC = $this->calculateDigest($ef, $Ed);
        $WL = $this->createNewSignNode("\x44\151\147\145\163\x74\115\x65\x74\150\157\144");
        $YD->appendChild($WL);
        $WL->setAttribute("\x41\154\x67\x6f\x72\151\x74\150\155", $ef);
        $ik = $this->createNewSignNode("\x44\151\x67\x65\x73\164\x56\x61\154\x75\x65", $aC);
        $YD->appendChild($ik);
    }
    public function addReference($kV, $ef, $Xg = null, $gt = null)
    {
        if (!($oo = $this->getXPathObj())) {
            goto vs;
        }
        $eO = "\56\57\x73\145\143\x64\163\x69\x67\72\123\151\147\156\x65\x64\111\156\x66\x6f";
        $tM = $oo->query($eO, $this->sigNode);
        if (!($Hg = $tM->item(0))) {
            goto LL;
        }
        $this->addRefInternal($Hg, $kV, $ef, $Xg, $gt);
        LL:
        vs:
    }
    public function addReferenceList($zX, $ef, $Xg = null, $gt = null)
    {
        if (!($oo = $this->getXPathObj())) {
            goto tK;
        }
        $eO = "\56\57\x73\x65\x63\x64\163\151\x67\72\123\151\147\156\145\x64\111\x6e\146\157";
        $tM = $oo->query($eO, $this->sigNode);
        if (!($Hg = $tM->item(0))) {
            goto bX;
        }
        foreach ($zX as $kV) {
            $this->addRefInternal($Hg, $kV, $ef, $Xg, $gt);
            lz:
        }
        YP:
        bX:
        tK:
    }
    public function addObject($kC, $t4 = null, $bz = null)
    {
        $xN = $this->createNewSignNode("\x4f\142\152\x65\143\164");
        $this->sigNode->appendChild($xN);
        if (empty($t4)) {
            goto nO;
        }
        $xN->setAttribute("\x4d\x69\x6d\145\124\171\x70\x65", $t4);
        nO:
        if (empty($bz)) {
            goto N5;
        }
        $xN->setAttribute("\x45\x6e\143\157\x64\x69\x6e\x67", $bz);
        N5:
        if ($kC instanceof DOMElement) {
            goto J3;
        }
        $CG = $this->sigNode->ownerDocument->createTextNode($kC);
        goto ln;
        J3:
        $CG = $this->sigNode->ownerDocument->importNode($kC, true);
        ln:
        $xN->appendChild($CG);
        return $xN;
    }
    public function locateKey($kV = null)
    {
        if (!empty($kV)) {
            goto xk;
        }
        $kV = $this->sigNode;
        xk:
        if ($kV instanceof DOMNode) {
            goto LF;
        }
        return null;
        LF:
        if (!($eI = $kV->ownerDocument)) {
            goto kt;
        }
        $oo = new DOMXPath($eI);
        $oo->registerNamespace("\163\145\143\x64\x73\x69\147", self::XMLDSIGNS);
        $eO = "\x73\x74\162\x69\156\147\50\x2e\57\163\x65\x63\x64\x73\x69\x67\x3a\123\151\x67\156\145\144\x49\156\x66\157\57\163\x65\x63\x64\163\x69\147\72\123\151\x67\156\x61\x74\x75\x72\x65\115\145\164\x68\157\144\x2f\x40\x41\154\147\157\x72\151\164\x68\155\x29";
        $ef = $oo->evaluate($eO, $kV);
        if (!$ef) {
            goto it;
        }
        try {
            $PX = new XMLSecurityKey($ef, array("\x74\171\160\145" => "\x70\x75\142\x6c\151\x63"));
        } catch (Exception $Nq) {
            return null;
        }
        return $PX;
        it:
        kt:
        return null;
    }
    public function verify($PX)
    {
        $eI = $this->sigNode->ownerDocument;
        $oo = new DOMXPath($eI);
        $oo->registerNamespace("\163\x65\143\144\x73\151\x67", self::XMLDSIGNS);
        $eO = "\163\164\x72\x69\x6e\147\x28\x2e\57\163\x65\x63\x64\x73\x69\x67\72\123\151\x67\x6e\x61\164\x75\x72\x65\x56\x61\154\165\x65\x29";
        $bl = $oo->evaluate($eO, $this->sigNode);
        if (!empty($bl)) {
            goto KJ;
        }
        throw new Exception("\125\156\x61\x62\154\145\40\164\x6f\40\x6c\x6f\143\x61\164\x65\40\x53\x69\147\x6e\141\x74\x75\x72\145\126\x61\x6c\165\145");
        KJ:
        return $PX->verifySignature($this->signedInfo, base64_decode($bl));
    }
    public function signData($PX, $kC)
    {
        return $PX->signData($kC);
    }
    public function sign($PX, $wB = null)
    {
        if (!($wB != null)) {
            goto LX;
        }
        $this->resetXPathObj();
        $this->appendSignature($wB);
        $this->sigNode = $wB->lastChild;
        LX:
        if (!($oo = $this->getXPathObj())) {
            goto rF;
        }
        $eO = "\x2e\57\x73\145\x63\144\163\151\147\x3a\123\151\x67\156\145\144\x49\156\146\157";
        $tM = $oo->query($eO, $this->sigNode);
        if (!($Hg = $tM->item(0))) {
            goto Ci;
        }
        $eO = "\56\x2f\163\x65\x63\x64\163\x69\147\x3a\123\151\x67\x6e\x61\164\x75\162\x65\x4d\145\164\x68\x6f\144";
        $tM = $oo->query($eO, $Hg);
        $LA = $tM->item(0);
        $LA->setAttribute("\x41\154\147\x6f\x72\x69\x74\x68\155", $PX->type);
        $kC = $this->canonicalizeData($Hg, $this->canonicalMethod);
        $bl = base64_encode($this->signData($PX, $kC));
        $U9 = $this->createNewSignNode("\123\151\x67\x6e\x61\164\165\x72\x65\x56\x61\x6c\165\145", $bl);
        if ($D3 = $Hg->nextSibling) {
            goto jW;
        }
        $this->sigNode->appendChild($U9);
        goto Ew;
        jW:
        $D3->parentNode->insertBefore($U9, $D3);
        Ew:
        Ci:
        rF:
    }
    public function appendCert()
    {
    }
    public function appendKey($PX, $f9 = null)
    {
        $PX->serializeKey($f9);
    }
    public function insertSignature($kV, $IE = null)
    {
        $PP = $kV->ownerDocument;
        $gm = $PP->importNode($this->sigNode, true);
        if ($IE == null) {
            goto aa;
        }
        return $kV->insertBefore($gm, $IE);
        goto Cy;
        aa:
        return $kV->insertBefore($gm);
        Cy:
    }
    public function appendSignature($Hm, $lA = false)
    {
        $IE = $lA ? $Hm->firstChild : null;
        return $this->insertSignature($Hm, $IE);
    }
    public static function get509XCert($Lg, $V3 = true)
    {
        $R5 = self::staticGet509XCerts($Lg, $V3);
        if (empty($R5)) {
            goto m6;
        }
        return $R5[0];
        m6:
        return '';
    }
    public static function staticGet509XCerts($R5, $V3 = true)
    {
        if ($V3) {
            goto KA;
        }
        return array($R5);
        goto gJ;
        KA:
        $kC = '';
        $y3 = array();
        $Hj = explode("\xa", $R5);
        $jU = false;
        foreach ($Hj as $Rb) {
            if (!$jU) {
                goto PV;
            }
            if (!(strncmp($Rb, "\55\x2d\55\55\55\105\x4e\x44\x20\x43\x45\122\x54\x49\106\111\x43\101\124\105", 20) == 0)) {
                goto Tn;
            }
            $jU = false;
            $y3[] = $kC;
            $kC = '';
            goto bS;
            Tn:
            $kC .= trim($Rb);
            goto b_;
            PV:
            if (!(strncmp($Rb, "\x2d\55\x2d\55\55\x42\105\107\x49\x4e\40\103\105\122\124\x49\x46\111\103\101\124\x45", 22) == 0)) {
                goto CK;
            }
            $jU = true;
            CK:
            b_:
            bS:
        }
        wl:
        return $y3;
        gJ:
    }
    public static function staticAdd509Cert($hL, $Lg, $V3 = true, $b6 = false, $oo = null, $gt = null)
    {
        if (!$b6) {
            goto tn;
        }
        $Lg = file_get_contents($Lg);
        tn:
        if ($hL instanceof DOMElement) {
            goto Uk;
        }
        throw new Exception("\111\156\166\x61\154\x69\144\40\160\x61\x72\145\x6e\x74\40\x4e\x6f\x64\145\x20\160\x61\x72\141\155\x65\164\145\162");
        Uk:
        $WE = $hL->ownerDocument;
        if (!empty($oo)) {
            goto V7;
        }
        $oo = new DOMXPath($hL->ownerDocument);
        $oo->registerNamespace("\x73\145\x63\x64\x73\x69\147", self::XMLDSIGNS);
        V7:
        $eO = "\x2e\57\163\145\x63\144\x73\x69\x67\72\x4b\x65\171\111\x6e\146\x6f";
        $tM = $oo->query($eO, $hL);
        $EG = $tM->item(0);
        $b3 = '';
        if (!$EG) {
            goto p7;
        }
        $sj = $EG->lookupPrefix(self::XMLDSIGNS);
        if (empty($sj)) {
            goto TT;
        }
        $b3 = $sj . "\x3a";
        TT:
        goto Im;
        p7:
        $sj = $hL->lookupPrefix(self::XMLDSIGNS);
        if (empty($sj)) {
            goto yS;
        }
        $b3 = $sj . "\72";
        yS:
        $xG = false;
        $EG = $WE->createElementNS(self::XMLDSIGNS, $b3 . "\113\145\171\111\156\x66\157");
        $eO = "\56\x2f\x73\145\x63\144\163\151\x67\x3a\x4f\x62\x6a\x65\143\x74";
        $tM = $oo->query($eO, $hL);
        if (!($LQ = $tM->item(0))) {
            goto w_;
        }
        $LQ->parentNode->insertBefore($EG, $LQ);
        $xG = true;
        w_:
        if ($xG) {
            goto ss;
        }
        $hL->appendChild($EG);
        ss:
        Im:
        $R5 = self::staticGet509XCerts($Lg, $V3);
        $CM = $WE->createElementNS(self::XMLDSIGNS, $b3 . "\x58\x35\60\x39\104\x61\164\141");
        $EG->appendChild($CM);
        $Pb = false;
        $ty = false;
        if (!is_array($gt)) {
            goto wG;
        }
        if (empty($gt["\151\x73\163\165\145\162\x53\x65\162\151\x61\x6c"])) {
            goto FG;
        }
        $Pb = true;
        FG:
        if (empty($gt["\163\x75\142\x6a\145\x63\164\x4e\x61\x6d\145"])) {
            goto IG;
        }
        $ty = true;
        IG:
        wG:
        foreach ($R5 as $QR) {
            if (!($Pb || $ty)) {
                goto OC;
            }
            if (!($e7 = openssl_x509_parse("\x2d\55\55\55\55\102\105\x47\x49\116\40\103\x45\x52\x54\111\x46\x49\103\101\124\105\55\55\x2d\x2d\55\xa" . chunk_split($QR, 64, "\12") . "\x2d\x2d\x2d\x2d\55\x45\116\104\x20\x43\105\122\x54\x49\x46\111\x43\x41\124\x45\x2d\55\55\x2d\x2d\xa"))) {
                goto tf;
            }
            if (!($ty && !empty($e7["\x73\x75\x62\x6a\145\x63\x74"]))) {
                goto ul;
            }
            if (is_array($e7["\x73\165\x62\152\x65\x63\x74"])) {
                goto qU;
            }
            $Me = $e7["\x69\163\163\x75\x65\162"];
            goto D5;
            qU:
            $nm = array();
            foreach ($e7["\x73\165\142\152\x65\143\164"] as $CD => $OP) {
                if (is_array($OP)) {
                    goto xa;
                }
                array_unshift($nm, "{$CD}\x3d{$OP}");
                goto JM;
                xa:
                foreach ($OP as $ft) {
                    array_unshift($nm, "{$CD}\x3d{$ft}");
                    yu:
                }
                a3:
                JM:
                OD:
            }
            nU:
            $Me = implode("\54", $nm);
            D5:
            $zd = $WE->createElementNS(self::XMLDSIGNS, $b3 . "\130\x35\x30\71\x53\165\x62\x6a\145\143\164\x4e\141\x6d\145", $Me);
            $CM->appendChild($zd);
            ul:
            if (!($Pb && !empty($e7["\x69\x73\x73\x75\145\x72"]) && !empty($e7["\163\x65\x72\151\x61\x6c\x4e\165\x6d\x62\145\x72"]))) {
                goto QZ;
            }
            if (is_array($e7["\x69\x73\163\x75\x65\x72"])) {
                goto XW;
            }
            $yJ = $e7["\151\x73\x73\165\x65\162"];
            goto Qh;
            XW:
            $nm = array();
            foreach ($e7["\x69\163\x73\x75\x65\162"] as $CD => $OP) {
                array_unshift($nm, "{$CD}\x3d{$OP}");
                v_:
            }
            Z9:
            $yJ = implode("\54", $nm);
            Qh:
            $Ml = $WE->createElementNS(self::XMLDSIGNS, $b3 . "\x58\x35\x30\71\111\163\163\165\145\162\123\x65\x72\151\x61\x6c");
            $CM->appendChild($Ml);
            $gM = $WE->createElementNS(self::XMLDSIGNS, $b3 . "\130\65\x30\71\111\163\163\165\145\x72\116\141\155\145", $yJ);
            $Ml->appendChild($gM);
            $gM = $WE->createElementNS(self::XMLDSIGNS, $b3 . "\130\x35\60\71\123\x65\x72\151\x61\x6c\x4e\x75\155\142\x65\162", $e7["\163\145\162\x69\x61\154\x4e\165\155\142\x65\x72"]);
            $Ml->appendChild($gM);
            QZ:
            tf:
            OC:
            $dE = $WE->createElementNS(self::XMLDSIGNS, $b3 . "\130\65\60\71\x43\145\x72\164\x69\146\x69\x63\x61\164\145", $QR);
            $CM->appendChild($dE);
            AG:
        }
        B9:
    }
    public function add509Cert($Lg, $V3 = true, $b6 = false, $gt = null)
    {
        if (!($oo = $this->getXPathObj())) {
            goto Ix;
        }
        self::staticAdd509Cert($this->sigNode, $Lg, $V3, $b6, $oo, $gt);
        Ix:
    }
    public function appendToKeyInfo($kV)
    {
        $hL = $this->sigNode;
        $WE = $hL->ownerDocument;
        $oo = $this->getXPathObj();
        if (!empty($oo)) {
            goto th;
        }
        $oo = new DOMXPath($hL->ownerDocument);
        $oo->registerNamespace("\x73\x65\x63\144\163\x69\147", self::XMLDSIGNS);
        th:
        $eO = "\x2e\x2f\x73\x65\x63\x64\163\x69\147\72\113\145\x79\x49\156\x66\157";
        $tM = $oo->query($eO, $hL);
        $EG = $tM->item(0);
        if ($EG) {
            goto CC;
        }
        $b3 = '';
        $sj = $hL->lookupPrefix(self::XMLDSIGNS);
        if (empty($sj)) {
            goto ZG;
        }
        $b3 = $sj . "\x3a";
        ZG:
        $xG = false;
        $EG = $WE->createElementNS(self::XMLDSIGNS, $b3 . "\x4b\145\x79\111\156\x66\x6f");
        $eO = "\x2e\57\163\145\143\144\x73\x69\147\72\117\142\152\145\143\164";
        $tM = $oo->query($eO, $hL);
        if (!($LQ = $tM->item(0))) {
            goto qt;
        }
        $LQ->parentNode->insertBefore($EG, $LQ);
        $xG = true;
        qt:
        if ($xG) {
            goto ev;
        }
        $hL->appendChild($EG);
        ev:
        CC:
        $EG->appendChild($kV);
        return $EG;
    }
    public function getValidatedNodes()
    {
        return $this->validatedNodes;
    }
}
