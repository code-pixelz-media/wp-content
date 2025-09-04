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
class XMLSecEnc
{
    const template = "\74\170\x65\156\143\72\105\x6e\x63\162\171\x70\x74\x65\144\x44\141\164\x61\x20\x78\x6d\154\x6e\163\72\x78\x65\156\143\75\x27\x68\x74\164\x70\x3a\57\57\167\167\167\x2e\167\x33\x2e\x6f\x72\147\57\62\60\x30\x31\x2f\x30\x34\57\x78\x6d\154\145\x6e\x63\43\x27\76\15\xa\40\40\40\x3c\170\x65\156\x63\72\103\151\x70\150\x65\x72\104\141\164\141\76\15\xa\40\40\40\40\40\40\x3c\170\x65\x6e\143\x3a\103\151\x70\x68\x65\162\126\141\x6c\165\x65\x3e\74\57\170\145\x6e\x63\72\x43\x69\x70\150\145\162\x56\141\154\165\145\x3e\15\xa\40\x20\40\x3c\x2f\x78\x65\156\x63\72\103\x69\160\x68\145\162\104\x61\x74\x61\76\xd\12\74\57\170\x65\156\143\72\x45\156\x63\162\171\160\164\145\144\104\141\164\141\x3e";
    const Element = "\150\x74\x74\x70\72\57\x2f\167\x77\x77\56\x77\x33\x2e\x6f\x72\147\x2f\x32\60\x30\61\x2f\x30\x34\57\170\x6d\x6c\145\x6e\143\43\x45\154\x65\155\x65\x6e\x74";
    const Content = "\150\164\164\160\72\x2f\57\x77\x77\167\56\167\x33\x2e\157\x72\147\57\62\x30\x30\61\x2f\x30\64\57\170\x6d\154\145\156\x63\x23\x43\157\156\164\x65\156\x74";
    const URI = 3;
    const XMLENCNS = "\150\x74\x74\160\x3a\57\x2f\x77\x77\x77\56\x77\x33\x2e\x6f\x72\147\x2f\x32\x30\60\x31\57\x30\64\x2f\x78\155\x6c\145\x6e\143\43";
    private $encdoc = null;
    private $rawNode = null;
    public $type = null;
    public $encKey = null;
    private $references = array();
    public function __construct()
    {
        $this->_resetTemplate();
    }
    private function _resetTemplate()
    {
        $this->encdoc = new DOMDocument();
        $this->encdoc->loadXML(self::template);
    }
    public function addReference($bX, $kV, $Ve)
    {
        if ($kV instanceof DOMNode) {
            goto Rb;
        }
        throw new Exception("\44\156\157\x64\x65\x20\151\163\40\156\157\164\40\x6f\146\40\x74\171\160\x65\40\x44\x4f\115\x4e\157\x64\145");
        Rb:
        $MU = $this->encdoc;
        $this->_resetTemplate();
        $i1 = $this->encdoc;
        $this->encdoc = $MU;
        $Bq = XMLSecurityDSig::generateGUID();
        $Wo = $i1->documentElement;
        $Wo->setAttribute("\111\144", $Bq);
        $this->references[$bX] = array("\x6e\x6f\x64\x65" => $kV, "\164\171\160\x65" => $Ve, "\x65\156\x63\x6e\x6f\x64\145" => $i1, "\x72\145\x66\165\x72\151" => $Bq);
    }
    public function setNode($kV)
    {
        $this->rawNode = $kV;
    }
    public function encryptNode($PX, $lz = true)
    {
        $kC = '';
        if (!empty($this->rawNode)) {
            goto sW;
        }
        throw new Exception("\116\x6f\x64\145\40\164\157\40\x65\156\x63\162\171\x70\x74\40\x68\x61\x73\x20\156\x6f\164\x20\x62\145\x65\x6e\40\163\x65\x74");
        sW:
        if ($PX instanceof XMLSecurityKey) {
            goto u2;
        }
        throw new Exception("\111\156\166\x61\154\151\x64\40\113\145\x79");
        u2:
        $eI = $this->rawNode->ownerDocument;
        $S9 = new DOMXPath($this->encdoc);
        $k0 = $S9->query("\x2f\170\x65\156\143\x3a\105\x6e\143\x72\171\x70\164\145\144\x44\141\x74\141\57\170\145\x6e\143\x3a\103\x69\x70\x68\x65\162\104\141\x74\141\x2f\170\145\156\x63\x3a\x43\151\x70\x68\145\x72\x56\141\154\x75\x65");
        $Zd = $k0->item(0);
        if (!($Zd == null)) {
            goto Mq;
        }
        throw new Exception("\105\x72\162\x6f\x72\40\x6c\157\143\x61\164\x69\156\x67\40\103\x69\160\150\x65\x72\x56\141\154\165\145\x20\x65\x6c\x65\x6d\x65\x6e\164\x20\167\151\164\150\151\x6e\40\x74\x65\155\160\154\x61\164\x65");
        Mq:
        switch ($this->type) {
            case self::Element:
                $kC = $eI->saveXML($this->rawNode);
                $this->encdoc->documentElement->setAttribute("\124\171\x70\145", self::Element);
                goto x3;
            case self::Content:
                $D1 = $this->rawNode->childNodes;
                foreach ($D1 as $pE) {
                    $kC .= $eI->saveXML($pE);
                    EF:
                }
                fe:
                $this->encdoc->documentElement->setAttribute("\x54\x79\x70\x65", self::Content);
                goto x3;
            default:
                throw new Exception("\x54\x79\x70\145\x20\151\163\40\x63\x75\162\x72\x65\x6e\x74\x6c\171\x20\156\157\x74\x20\x73\x75\160\x70\x6f\162\164\145\x64");
        }
        eQ:
        x3:
        $H7 = $this->encdoc->documentElement->appendChild($this->encdoc->createElementNS(self::XMLENCNS, "\170\145\156\143\x3a\105\156\x63\162\x79\x70\164\151\157\x6e\115\145\164\150\x6f\144"));
        $H7->setAttribute("\101\x6c\x67\157\x72\x69\164\150\155", $PX->getAlgorithm());
        $Zd->parentNode->parentNode->insertBefore($H7, $Zd->parentNode->parentNode->firstChild);
        $l_ = base64_encode($PX->encryptData($kC));
        $OP = $this->encdoc->createTextNode($l_);
        $Zd->appendChild($OP);
        if ($lz) {
            goto vu;
        }
        return $this->encdoc->documentElement;
        goto GW;
        vu:
        switch ($this->type) {
            case self::Element:
                if (!($this->rawNode->nodeType == XML_DOCUMENT_NODE)) {
                    goto Zk;
                }
                return $this->encdoc;
                Zk:
                $pa = $this->rawNode->ownerDocument->importNode($this->encdoc->documentElement, true);
                $this->rawNode->parentNode->replaceChild($pa, $this->rawNode);
                return $pa;
            case self::Content:
                $pa = $this->rawNode->ownerDocument->importNode($this->encdoc->documentElement, true);
                ny:
                if (!$this->rawNode->firstChild) {
                    goto m2;
                }
                $this->rawNode->removeChild($this->rawNode->firstChild);
                goto ny;
                m2:
                $this->rawNode->appendChild($pa);
                return $pa;
        }
        BY:
        wo:
        GW:
    }
    public function encryptReferences($PX)
    {
        $KJ = $this->rawNode;
        $DP = $this->type;
        foreach ($this->references as $bX => $m1) {
            $this->encdoc = $m1["\x65\156\x63\x6e\157\144\145"];
            $this->rawNode = $m1["\x6e\x6f\144\145"];
            $this->type = $m1["\x74\171\160\145"];
            try {
                $S3 = $this->encryptNode($PX);
                $this->references[$bX]["\x65\x6e\x63\156\157\144\145"] = $S3;
            } catch (Exception $Nq) {
                $this->rawNode = $KJ;
                $this->type = $DP;
                throw $Nq;
            }
            rr:
        }
        DZ:
        $this->rawNode = $KJ;
        $this->type = $DP;
    }
    public function getCipherValue()
    {
        if (!empty($this->rawNode)) {
            goto vY;
        }
        throw new Exception("\x4e\x6f\144\145\x20\x74\x6f\40\x64\145\143\162\x79\x70\164\x20\150\x61\163\x20\x6e\157\164\x20\142\x65\145\x6e\x20\x73\x65\x74");
        vY:
        $eI = $this->rawNode->ownerDocument;
        $S9 = new DOMXPath($eI);
        $S9->registerNamespace("\170\155\154\145\x6e\x63\x72", self::XMLENCNS);
        $eO = "\56\x2f\x78\x6d\154\145\156\143\162\72\103\x69\x70\150\x65\x72\x44\141\164\141\57\x78\155\154\x65\156\143\162\72\103\x69\x70\150\x65\x72\126\141\154\165\145";
        $tM = $S9->query($eO, $this->rawNode);
        $kV = $tM->item(0);
        if ($kV) {
            goto oW;
        }
        return null;
        oW:
        return base64_decode($kV->nodeValue);
    }
    public function decryptNode($PX, $lz = true)
    {
        if ($PX instanceof XMLSecurityKey) {
            goto yO;
        }
        throw new Exception("\x49\x6e\166\x61\154\x69\x64\x20\113\x65\171");
        yO:
        $If = $this->getCipherValue();
        if ($If) {
            goto SI;
        }
        throw new Exception("\x43\x61\156\x6e\157\x74\40\154\157\143\141\x74\145\x20\145\156\143\162\171\160\x74\x65\x64\40\x64\x61\x74\x61");
        goto kH;
        SI:
        $Bm = $PX->decryptData($If);
        if ($lz) {
            goto wF;
        }
        return $Bm;
        goto ar;
        wF:
        switch ($this->type) {
            case self::Element:
                $Tb = new DOMDocument();
                $Tb->loadXML($Bm);
                if (!($this->rawNode->nodeType == XML_DOCUMENT_NODE)) {
                    goto r2;
                }
                return $Tb;
                r2:
                $pa = $this->rawNode->ownerDocument->importNode($Tb->documentElement, true);
                $this->rawNode->parentNode->replaceChild($pa, $this->rawNode);
                return $pa;
            case self::Content:
                if ($this->rawNode->nodeType == XML_DOCUMENT_NODE) {
                    goto lo;
                }
                $eI = $this->rawNode->ownerDocument;
                goto Mk;
                lo:
                $eI = $this->rawNode;
                Mk:
                $sf = $eI->createDocumentFragment();
                $sf->appendXML($Bm);
                $f9 = $this->rawNode->parentNode;
                $f9->replaceChild($sf, $this->rawNode);
                return $f9;
            default:
                return $Bm;
        }
        On:
        y1:
        ar:
        kH:
    }
    public function encryptKey($U_, $I8, $sU = true)
    {
        if (!(!$U_ instanceof XMLSecurityKey || !$I8 instanceof XMLSecurityKey)) {
            goto sj;
        }
        throw new Exception("\111\156\x76\141\154\x69\x64\40\x4b\x65\171");
        sj:
        $E1 = base64_encode($U_->encryptData($I8->key));
        $vR = $this->encdoc->documentElement;
        $j0 = $this->encdoc->createElementNS(self::XMLENCNS, "\170\x65\156\143\72\105\x6e\143\x72\171\160\x74\145\x64\x4b\145\x79");
        if ($sU) {
            goto Mn;
        }
        $this->encKey = $j0;
        goto DJ;
        Mn:
        $EG = $vR->insertBefore($this->encdoc->createElementNS("\150\x74\164\160\72\x2f\x2f\167\x77\167\x2e\x77\x33\56\157\x72\x67\x2f\x32\60\60\60\x2f\60\71\x2f\170\155\x6c\x64\x73\x69\x67\43", "\144\x73\151\x67\72\113\x65\x79\111\x6e\x66\x6f"), $vR->firstChild);
        $EG->appendChild($j0);
        DJ:
        $H7 = $j0->appendChild($this->encdoc->createElementNS(self::XMLENCNS, "\170\145\x6e\143\x3a\x45\x6e\143\162\171\160\164\x69\157\156\115\145\164\x68\x6f\144"));
        $H7->setAttribute("\101\154\x67\x6f\x72\x69\164\x68\x6d", $U_->getAlgorith());
        if (empty($U_->name)) {
            goto E0;
        }
        $EG = $j0->appendChild($this->encdoc->createElementNS("\150\x74\164\160\72\x2f\x2f\167\x77\x77\x2e\167\x33\x2e\x6f\162\x67\x2f\x32\x30\60\x30\57\x30\71\x2f\170\155\154\144\x73\x69\147\43", "\144\163\151\x67\72\113\145\x79\111\156\x66\x6f"));
        $EG->appendChild($this->encdoc->createElementNS("\x68\164\x74\160\72\x2f\x2f\167\x77\x77\x2e\x77\x33\56\x6f\162\x67\57\62\x30\60\x30\57\60\x39\57\170\x6d\x6c\x64\163\151\x67\43", "\x64\x73\x69\147\x3a\113\x65\x79\116\141\155\145", $U_->name));
        E0:
        $gp = $j0->appendChild($this->encdoc->createElementNS(self::XMLENCNS, "\x78\145\156\x63\72\103\x69\x70\150\145\x72\x44\x61\x74\x61"));
        $gp->appendChild($this->encdoc->createElementNS(self::XMLENCNS, "\x78\145\x6e\x63\x3a\103\151\160\150\145\162\126\x61\154\165\145", $E1));
        if (!(is_array($this->references) && count($this->references) > 0)) {
            goto fm;
        }
        $JO = $j0->appendChild($this->encdoc->createElementNS(self::XMLENCNS, "\170\145\156\x63\x3a\122\145\146\145\x72\x65\x6e\143\145\114\x69\163\x74"));
        foreach ($this->references as $bX => $m1) {
            $Bq = $m1["\162\x65\x66\165\x72\151"];
            $UW = $JO->appendChild($this->encdoc->createElementNS(self::XMLENCNS, "\x78\145\156\143\x3a\x44\x61\x74\x61\x52\x65\x66\x65\x72\x65\156\x63\x65"));
            $UW->setAttribute("\x55\122\111", "\43" . $Bq);
            P9:
        }
        O3:
        fm:
        return;
    }
    public function decryptKey($j0)
    {
        if ($j0->isEncrypted) {
            goto hT;
        }
        throw new Exception("\x4b\x65\171\40\x69\x73\40\156\157\164\x20\x45\x6e\143\162\x79\160\x74\145\x64");
        hT:
        if (!empty($j0->key)) {
            goto Nq;
        }
        throw new Exception("\113\145\x79\x20\151\163\x20\155\151\x73\x73\x69\156\x67\40\x64\141\x74\x61\x20\x74\157\x20\160\145\162\x66\x6f\162\155\x20\164\150\145\x20\x64\145\143\x72\x79\x70\x74\x69\157\156");
        Nq:
        return $this->decryptNode($j0, false);
    }
    public function locateEncryptedData($Wo)
    {
        if ($Wo instanceof DOMDocument) {
            goto eq;
        }
        $eI = $Wo->ownerDocument;
        goto nd;
        eq:
        $eI = $Wo;
        nd:
        if (!$eI) {
            goto e5;
        }
        $oo = new DOMXPath($eI);
        $eO = "\57\57\x2a\133\154\x6f\x63\x61\x6c\x2d\156\x61\155\x65\50\x29\75\47\x45\x6e\x63\x72\171\160\164\x65\144\x44\141\x74\141\x27\40\141\x6e\x64\x20\156\x61\x6d\x65\x73\x70\141\x63\145\55\165\x72\151\x28\x29\x3d\x27" . self::XMLENCNS . "\47\135";
        $tM = $oo->query($eO);
        return $tM->item(0);
        e5:
        return null;
    }
    public function locateKey($kV = null)
    {
        if (!empty($kV)) {
            goto hy;
        }
        $kV = $this->rawNode;
        hy:
        if ($kV instanceof DOMNode) {
            goto OB;
        }
        return null;
        OB:
        if (!($eI = $kV->ownerDocument)) {
            goto qQ;
        }
        $oo = new DOMXPath($eI);
        $oo->registerNamespace("\x78\x6d\154\x73\145\143\145\156\x63", self::XMLENCNS);
        $eO = "\56\x2f\57\170\155\x6c\163\x65\143\x65\156\143\72\105\x6e\143\162\x79\160\x74\x69\x6f\156\115\x65\164\150\x6f\x64";
        $tM = $oo->query($eO, $kV);
        if (!($Iv = $tM->item(0))) {
            goto zS;
        }
        $K_ = $Iv->getAttribute("\101\154\x67\x6f\162\151\164\150\155");
        try {
            $PX = new XMLSecurityKey($K_, array("\x74\171\160\x65" => "\x70\x72\151\x76\141\x74\145"));
        } catch (Exception $Nq) {
            return null;
        }
        return $PX;
        zS:
        qQ:
        return null;
    }
    public static function staticLocateKeyInfo($h2 = null, $kV = null)
    {
        if (!(empty($kV) || !$kV instanceof DOMNode)) {
            goto z5;
        }
        return null;
        z5:
        $eI = $kV->ownerDocument;
        if ($eI) {
            goto Ih;
        }
        return null;
        Ih:
        $oo = new DOMXPath($eI);
        $oo->registerNamespace("\x78\x6d\154\163\145\143\145\x6e\x63", self::XMLENCNS);
        $oo->registerNamespace("\170\x6d\154\x73\x65\143\x64\x73\151\147", XMLSecurityDSig::XMLDSIGNS);
        $eO = "\x2e\x2f\170\155\154\x73\145\143\144\163\x69\147\x3a\113\145\x79\111\156\x66\157";
        $tM = $oo->query($eO, $kV);
        $Iv = $tM->item(0);
        if ($Iv) {
            goto pO;
        }
        return $h2;
        pO:
        foreach ($Iv->childNodes as $pE) {
            switch ($pE->localName) {
                case "\x4b\145\171\116\141\x6d\145":
                    if (empty($h2)) {
                        goto st;
                    }
                    $h2->name = $pE->nodeValue;
                    st:
                    goto sq;
                case "\x4b\145\x79\x56\x61\x6c\165\145":
                    foreach ($pE->childNodes as $oF) {
                        switch ($oF->localName) {
                            case "\x44\x53\101\x4b\x65\x79\x56\x61\154\x75\x65":
                                throw new Exception("\104\123\101\x4b\145\171\126\141\154\165\145\40\143\165\x72\x72\x65\x6e\164\154\171\40\156\x6f\x74\x20\163\165\x70\160\157\162\x74\145\144");
                            case "\122\123\101\113\145\x79\126\x61\x6c\x75\x65":
                                $Jm = null;
                                $b5 = null;
                                if (!($dQ = $oF->getElementsByTagName("\x4d\x6f\144\x75\154\x75\163")->item(0))) {
                                    goto GZ;
                                }
                                $Jm = base64_decode($dQ->nodeValue);
                                GZ:
                                if (!($qR = $oF->getElementsByTagName("\105\170\160\157\156\145\x6e\164")->item(0))) {
                                    goto gF;
                                }
                                $b5 = base64_decode($qR->nodeValue);
                                gF:
                                if (!(empty($Jm) || empty($b5))) {
                                    goto vd;
                                }
                                throw new Exception("\115\x69\163\163\x69\x6e\x67\40\115\x6f\144\165\154\x75\x73\40\x6f\162\x20\x45\170\x70\x6f\156\x65\x6e\x74");
                                vd:
                                $Cp = XMLSecurityKey::convertRSA($Jm, $b5);
                                $h2->loadKey($Cp);
                                goto O8;
                        }
                        kU:
                        O8:
                        T6:
                    }
                    yg:
                    goto sq;
                case "\122\145\x74\162\151\145\166\141\154\x4d\x65\x74\150\157\x64":
                    $Ve = $pE->getAttribute("\124\171\x70\x65");
                    if (!($Ve !== "\x68\x74\x74\160\72\57\x2f\167\167\x77\x2e\167\x33\56\x6f\162\x67\57\x32\60\x30\x31\57\60\x34\x2f\x78\155\154\x65\x6e\x63\x23\105\156\143\x72\x79\160\164\145\144\113\x65\171")) {
                        goto fx;
                    }
                    goto sq;
                    fx:
                    $dW = $pE->getAttribute("\x55\122\111");
                    if (!($dW[0] !== "\43")) {
                        goto ez;
                    }
                    goto sq;
                    ez:
                    $hf = substr($dW, 1);
                    $eO = "\57\57\x78\x6d\154\163\145\x63\145\156\143\72\x45\x6e\x63\x72\x79\160\x74\145\144\113\145\171\133\x40\x49\x64\x3d\x22" . XPath::filterAttrValue($hf, XPath::DOUBLE_QUOTE) . "\x22\x5d";
                    $AV = $oo->query($eO)->item(0);
                    if ($AV) {
                        goto lD;
                    }
                    throw new Exception(sprintf("\125\156\x61\x62\154\x65\40\x74\157\40\x6c\157\x63\141\x74\145\x20\105\156\143\162\x79\x70\164\145\144\x4b\145\171\40\x77\151\164\150\x20\100\111\144\75\x22\x25\x73\42\56", esc_html($hf)));
                    lD:
                    return XMLSecurityKey::fromEncryptedKeyElement($AV);
                case "\105\156\x63\x72\x79\160\x74\145\144\113\x65\171":
                    return XMLSecurityKey::fromEncryptedKeyElement($pE);
                case "\x58\x35\60\x39\104\141\x74\x61":
                    if (!($Qr = $pE->getElementsByTagName("\x58\65\60\71\x43\145\x72\x74\151\x66\151\143\x61\x74\x65"))) {
                        goto IM;
                    }
                    if (!($Qr->length > 0)) {
                        goto LU;
                    }
                    $Zc = $Qr->item(0)->textContent;
                    $Zc = str_replace(array("\15", "\xa", "\40"), '', $Zc);
                    $Zc = "\55\x2d\55\55\x2d\102\x45\107\x49\116\40\103\105\x52\124\x49\x46\111\x43\x41\x54\105\55\x2d\x2d\55\x2d\12" . chunk_split($Zc, 64, "\xa") . "\x2d\x2d\55\x2d\55\105\x4e\104\x20\x43\x45\122\x54\x49\x46\x49\x43\101\124\105\55\55\55\55\x2d\xa";
                    $h2->loadKey($Zc, false, true);
                    LU:
                    IM:
                    goto sq;
            }
            Gm:
            sq:
            TV:
        }
        e8:
        return $h2;
    }
    public function locateKeyInfo($h2 = null, $kV = null)
    {
        if (!empty($kV)) {
            goto k2;
        }
        $kV = $this->rawNode;
        k2:
        return self::staticLocateKeyInfo($h2, $kV);
    }
}
