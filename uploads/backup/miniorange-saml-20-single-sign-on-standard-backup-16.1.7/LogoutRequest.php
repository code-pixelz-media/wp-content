<?php
/**
 * This file is a part of the miniorange-saml-20-single-sign-on plugin.
 *
 * @link https://plugins.miniorange.com/
 * @author miniOrange
 * @package miniorange-saml-20-single-sign-on
 */



require_once Mo_Saml_Plugin_Files::MO_SAML_UTILITIES;
require_once Mo_Saml_Plugin_Files::MO_SAML_XML_SEC_LIBS;
use RobRichards\XMLSecLibs\XMLSecurityKey;
use RobRichards\XMLSecLibs\XMLSecurityDSig;
use RobRichards\XMLSecLibs\XMLSecEnc;
class SAML2SPLogoutRequest
{
    private $tagName;
    private $id;
    private $issuer;
    private $destination;
    private $issueInstant;
    private $certificates;
    private $validators;
    private $notOnOrAfter;
    private $encryptedNameId;
    private $nameId;
    private $sessionIndexes;
    public function __construct(DOMElement $aF = null)
    {
        $this->tagName = "\x4c\157\147\157\x75\164\122\x65\161\165\145\163\164";
        $this->id = SAMLSPUtilities::generateID();
        $this->issueInstant = time();
        $this->certificates = array();
        $this->validators = array();
        if (!($aF === null)) {
            goto xz;
        }
        return;
        xz:
        if ($aF->hasAttribute("\111\104")) {
            goto Wv;
        }
        throw new Exception("\115\x69\x73\163\x69\x6e\147\40\111\104\x20\x61\x74\164\x72\151\142\x75\x74\145\40\157\156\40\x53\101\115\x4c\x20\x6d\145\x73\163\141\147\x65\56");
        Wv:
        $this->id = $aF->getAttribute("\x49\104");
        if (!($aF->getAttribute("\x56\145\162\x73\x69\x6f\x6e") !== "\x32\x2e\x30")) {
            goto kQ;
        }
        throw new Exception("\125\x6e\x73\x75\x70\x70\157\162\164\145\x64\x20\x76\145\162\163\151\x6f\x6e\x3a\40" . esc_html($aF->getAttribute("\x56\145\162\x73\151\x6f\x6e")));
        kQ:
        $this->issueInstant = SAMLSPUtilities::xsDateTimeToTimestamp($aF->getAttribute("\x49\163\x73\x75\x65\x49\156\163\164\x61\x6e\x74"));
        if (!$aF->hasAttribute("\104\x65\x73\x74\x69\x6e\x61\x74\x69\x6f\x6e")) {
            goto nu;
        }
        $this->destination = $aF->getAttribute("\x44\145\163\164\x69\156\x61\x74\x69\157\156");
        nu:
        $X6 = SAMLSPUtilities::xpQuery($aF, "\x2e\57\163\141\155\x6c\x5f\141\163\163\145\x72\164\x69\x6f\x6e\x3a\x49\x73\163\165\145\x72");
        if (empty($X6)) {
            goto N4;
        }
        $this->issuer = trim($X6[0]->textContent);
        N4:
        try {
            $Ui = SAMLSPUtilities::validateElement($aF);
            if (!($Ui !== false)) {
                goto Cj;
            }
            $this->certificates = $Ui["\103\145\x72\164\x69\146\151\143\x61\x74\x65\x73"];
            $this->validators[] = array("\106\165\156\x63\164\151\157\x6e" => array("\x55\x74\151\x6c\151\x74\x69\x65\x73", "\x76\141\154\x69\144\x61\x74\x65\123\x69\147\156\x61\x74\x75\162\145"), "\104\x61\x74\x61" => $Ui);
            Cj:
        } catch (Exception $Nq) {
        }
        $this->sessionIndexes = array();
        if (!$aF->hasAttribute("\116\157\164\117\x6e\117\x72\x41\146\164\145\x72")) {
            goto VL;
        }
        $this->notOnOrAfter = SAMLSPUtilities::xsDateTimeToTimestamp($aF->getAttribute("\x4e\x6f\x74\x4f\x6e\117\162\x41\146\164\145\x72"));
        VL:
        $WR = SAMLSPUtilities::xpQuery($aF, "\x2e\57\163\x61\155\154\x5f\141\x73\163\x65\x72\164\x69\157\x6e\72\116\x61\x6d\145\x49\104\x20\174\x20\x2e\57\163\x61\155\x6c\x5f\141\x73\x73\x65\162\164\x69\x6f\x6e\72\x45\x6e\143\162\x79\x70\164\x65\x64\x49\x44\57\x78\145\156\143\x3a\105\156\143\x72\x79\x70\x74\x65\x64\x44\141\x74\141");
        if (empty($WR)) {
            goto eU;
        }
        if (count($WR) > 1) {
            goto f5;
        }
        goto tO;
        eU:
        throw new Exception("\x4d\151\163\x73\x69\156\147\x20\x3c\163\141\155\154\x3a\116\141\155\x65\111\x44\x3e\40\157\162\40\74\163\141\155\154\72\x45\x6e\x63\x72\x79\160\x74\145\x64\111\104\76\40\x69\156\40\x3c\163\x61\x6d\x6c\160\x3a\114\x6f\147\157\x75\x74\122\145\161\x75\145\163\x74\x3e\x2e");
        goto tO;
        f5:
        throw new Exception("\115\157\x72\145\40\164\150\x61\x6e\40\x6f\156\145\x20\74\163\141\x6d\x6c\72\x4e\141\x6d\x65\111\x44\76\40\157\162\40\74\x73\x61\x6d\x6c\x3a\105\x6e\x63\x72\x79\x70\164\x65\x64\x44\x3e\40\x69\156\x20\x3c\163\x61\155\x6c\x70\x3a\114\157\x67\157\x75\164\x52\x65\161\x75\x65\163\164\x3e\56");
        tO:
        $WR = $WR[0];
        if ($WR->localName === "\105\x6e\143\162\x79\160\164\145\144\104\141\164\141") {
            goto FZ;
        }
        $this->nameId = SAMLSPUtilities::parseNameId($WR);
        goto FI;
        FZ:
        $this->encryptedNameId = $WR;
        FI:
        $Ap = SAMLSPUtilities::xpQuery($aF, "\x2e\57\x73\x61\155\x6c\137\x70\x72\157\164\x6f\x63\157\154\x3a\123\145\163\163\x69\x6f\156\111\156\x64\x65\170");
        foreach ($Ap as $UK) {
            $this->sessionIndexes[] = trim($UK->textContent);
            ex:
        }
        J0:
    }
    public function getNotOnOrAfter()
    {
        return $this->notOnOrAfter;
    }
    public function setNotOnOrAfter($kZ)
    {
        $this->notOnOrAfter = $kZ;
    }
    public function isNameIdEncrypted()
    {
        if (!($this->encryptedNameId !== null)) {
            goto qa;
        }
        return true;
        qa:
        return false;
    }
    public function encryptNameId(XMLSecurityKey $CD)
    {
        $eI = new DOMDocument();
        $vR = $eI->createElement("\162\157\x6f\164");
        $eI->appendChild($vR);
        SAML2_Utils::addNameId($vR, $this->nameId);
        $WR = $vR->firstChild;
        SAML2_Utils::getContainer()->debugMessage($WR, "\145\x6e\143\x72\x79\160\164");
        $cz = new XMLSecEnc();
        $cz->setNode($WR);
        $cz->type = XMLSecEnc::Element;
        $Xr = new XMLSecurityKey(XMLSecurityKey::AES128_CBC);
        $Xr->generateSessionKey();
        $cz->encryptKey($CD, $Xr);
        $this->encryptedNameId = $cz->encryptNode($Xr);
        $this->nameId = null;
    }
    public function decryptNameId(XMLSecurityKey $CD, array $ZN = array())
    {
        if (!($this->encryptedNameId === null)) {
            goto q1;
        }
        return;
        q1:
        $WR = SAML2_Utils::decryptElement($this->encryptedNameId, $CD, $ZN);
        SAML2_Utils::getContainer()->debugMessage($WR, "\x64\145\x63\x72\171\160\x74");
        $this->nameId = SAML2_Utils::parseNameId($WR);
        $this->encryptedNameId = null;
    }
    public function getNameId()
    {
        if (!($this->encryptedNameId !== null)) {
            goto no;
        }
        throw new Exception("\101\164\164\145\x6d\x70\x74\x65\144\40\x74\x6f\40\x72\x65\x74\x72\151\145\x76\145\40\x65\156\143\162\171\160\x74\145\144\40\x4e\x61\155\x65\x49\104\x20\167\x69\164\x68\x6f\165\164\40\144\x65\x63\x72\171\160\x74\x69\156\x67\40\x69\164\40\x66\151\162\163\164\x2e");
        no:
        return $this->nameId;
    }
    public function setNameId($WR)
    {
        $this->nameId = $WR;
    }
    public function getSessionIndexes()
    {
        return $this->sessionIndexes;
    }
    public function setSessionIndexes(array $Ap)
    {
        $this->sessionIndexes = $Ap;
    }
    public function getSessionIndex()
    {
        if (!empty($this->sessionIndexes)) {
            goto l9;
        }
        return null;
        l9:
        return $this->sessionIndexes[0];
    }
    public function setSessionIndex($UK)
    {
        if (is_null($UK)) {
            goto ow;
        }
        $this->sessionIndexes = array($UK);
        goto g_;
        ow:
        $this->sessionIndexes = array();
        g_:
    }
    public function getId()
    {
        return $this->id;
    }
    public function setId($hf)
    {
        $this->id = $hf;
    }
    public function getIssueInstant()
    {
        return $this->issueInstant;
    }
    public function setIssueInstant($E6)
    {
        $this->issueInstant = $E6;
    }
    public function getDestination()
    {
        return $this->destination;
    }
    public function setDestination($El)
    {
        $this->destination = $El;
    }
    public function getIssuer()
    {
        return $this->issuer;
    }
    public function setIssuer($X6)
    {
        $this->issuer = $X6;
    }
}
