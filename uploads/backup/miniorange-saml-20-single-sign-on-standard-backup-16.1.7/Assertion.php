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
class SAML2SPAssertion
{
    private $id;
    private $issueInstant;
    private $issuer;
    private $nameId;
    private $encryptedNameId;
    private $encryptedAttribute;
    private $encryptionKey;
    private $notBefore;
    private $notOnOrAfter;
    private $validAudiences;
    private $sessionNotOnOrAfter;
    private $sessionIndex;
    private $authnInstant;
    private $authnContextClassRef;
    private $authnContextDecl;
    private $authnContextDeclRef;
    private $AuthenticatingAuthority;
    private $attributes;
    private $nameFormat;
    private $signatureKey;
    private $certificates;
    private $signatureData;
    private $requiredEncAttributes;
    private $SubjectConfirmation;
    protected $wasSignedAtConstruction = false;
    public function __construct(DOMElement $aF = null, $ea)
    {
        $this->id = SAMLSPUtilities::generateID();
        $this->issueInstant = SAMLSPUtilities::generateTimestamp();
        $this->issuer = '';
        $this->authnInstant = SAMLSPUtilities::generateTimestamp();
        $this->attributes = array();
        $this->nameFormat = "\x75\162\x6e\x3a\157\x61\x73\151\163\x3a\156\141\x6d\145\x73\72\164\x63\x3a\123\101\x4d\114\x3a\61\x2e\61\72\156\141\x6d\145\x69\x64\55\x66\157\162\155\141\x74\x3a\165\x6e\163\x70\x65\143\151\x66\151\x65\x64";
        $this->certificates = array();
        $this->AuthenticatingAuthority = array();
        $this->SubjectConfirmation = array();
        if (!($aF === null)) {
            goto FF;
        }
        return;
        FF:
        if (!($aF->localName === "\x45\156\x63\x72\171\160\164\x65\144\101\163\x73\x65\x72\164\x69\157\156")) {
            goto g8;
        }
        $kC = SAMLSPUtilities::xpQuery($aF, "\x2e\x2f\170\x65\156\x63\72\x45\156\x63\x72\x79\160\164\145\144\104\141\x74\141");
        $yx = SAMLSPUtilities::xpQuery($aF, "\57\57\52\x5b\154\157\143\141\154\55\156\141\x6d\145\x28\51\75\x27\x45\156\143\162\171\160\x74\145\x64\113\x65\x79\x27\135\57\52\133\154\157\x63\141\x6c\x2d\156\141\x6d\x65\x28\51\x3d\47\105\156\143\x72\x79\x70\x74\151\157\x6e\x4d\145\x74\150\157\x64\x27\x5d\x2f\100\x41\x6c\147\157\162\151\164\150\155");
        $O6 = $yx[0]->value;
        $cn = SAMLSPUtilities::getEncryptionAlgorithm($O6);
        if (count($kC) === 0) {
            goto Wq;
        }
        if (count($kC) > 1) {
            goto n0;
        }
        goto jg;
        Wq:
        throw new Exception("\x4d\151\x73\x73\x69\156\147\x20\x65\156\x63\162\x79\x70\x74\x65\x64\x20\144\141\x74\141\x20\x69\x6e\x20\x3c\x73\141\x6d\154\72\105\x6e\x63\x72\171\x70\x74\145\144\x41\x73\163\x65\162\164\x69\157\x6e\76\56");
        goto jg;
        n0:
        throw new Exception("\x4d\x6f\162\145\40\x74\x68\141\x6e\40\157\156\145\x20\x65\x6e\143\162\x79\x70\164\x65\144\x20\144\x61\x74\141\x20\x65\154\145\x6d\x65\x6e\x74\x20\151\x6e\40\74\163\141\x6d\154\72\105\x6e\143\162\171\160\x74\145\144\101\x73\x73\x65\162\164\x69\157\156\x3e\x2e");
        jg:
        $CD = new XMLSecurityKey($cn, array("\164\171\x70\145" => "\160\x72\151\x76\141\164\x65"));
        $CD->loadKey($ea, false);
        $ZN = array();
        $aF = SAMLSPUtilities::decryptElement($kC[0], $CD, $ZN);
        g8:
        if ($aF->hasAttribute("\111\x44")) {
            goto We;
        }
        throw new Exception("\115\x69\x73\x73\151\x6e\147\x20\x49\x44\40\141\164\164\162\x69\142\x75\x74\145\40\x6f\156\40\x53\x41\115\114\40\141\163\163\145\x72\164\151\x6f\x6e\56");
        We:
        $this->id = $aF->getAttribute("\111\104");
        if (!($aF->getAttribute("\x56\145\x72\x73\151\157\x6e") !== "\62\56\60")) {
            goto ZS;
        }
        throw new Exception("\x55\x6e\x73\x75\x70\x70\157\x72\164\145\x64\40\x76\x65\x72\163\x69\x6f\x6e\72\40" . esc_html($aF->getAttribute("\x56\145\x72\163\151\x6f\156")));
        ZS:
        $this->issueInstant = SAMLSPUtilities::xsDateTimeToTimestamp($aF->getAttribute("\x49\163\x73\165\145\x49\x6e\x73\x74\x61\x6e\164"));
        $X6 = SAMLSPUtilities::xpQuery($aF, "\x2e\57\x73\141\155\x6c\137\x61\x73\x73\145\162\x74\151\x6f\156\72\111\163\x73\165\x65\162");
        if (!empty($X6)) {
            goto RT;
        }
        throw new Exception("\115\151\x73\x73\x69\x6e\147\x20\74\x73\x61\155\154\x3a\111\x73\x73\165\145\162\76\x20\151\156\x20\x61\163\163\145\x72\164\x69\157\x6e\x2e");
        RT:
        $this->issuer = trim($X6[0]->textContent);
        $this->parseConditions($aF);
        $this->parseAuthnStatement($aF);
        $this->parseAttributes($aF);
        $this->parseEncryptedAttributes($aF);
        $this->parseSignature($aF);
        $this->parseSubject($aF);
    }
    private function parseSubject(DOMElement $aF)
    {
        $Zp = SAMLSPUtilities::xpQuery($aF, "\56\57\x73\x61\x6d\x6c\137\x61\x73\x73\145\x72\164\151\x6f\x6e\72\123\x75\x62\152\x65\143\x74");
        if (empty($Zp)) {
            goto sJ;
        }
        if (count($Zp) > 1) {
            goto l_;
        }
        goto qj;
        sJ:
        return;
        goto qj;
        l_:
        throw new Exception("\x4d\x6f\162\x65\40\164\x68\x61\156\40\157\x6e\x65\x20\74\163\x61\x6d\154\x3a\123\x75\x62\152\145\x63\x74\x3e\40\151\x6e\x20\x3c\x73\141\155\x6c\x3a\x41\163\163\145\162\164\x69\157\x6e\x3e\x2e");
        qj:
        $Zp = $Zp[0];
        $WR = SAMLSPUtilities::xpQuery($Zp, "\x2e\x2f\163\141\x6d\x6c\137\x61\x73\x73\145\162\x74\x69\x6f\x6e\x3a\116\141\x6d\x65\111\104\x20\x7c\40\56\57\163\141\x6d\x6c\x5f\x61\163\x73\145\x72\164\x69\x6f\x6e\x3a\x45\156\x63\162\x79\160\164\145\144\x49\x44\57\x78\145\156\143\x3a\105\156\143\x72\171\160\x74\145\144\104\141\x74\x61");
        if (empty($WR)) {
            goto T1;
        }
        if (count($WR) > 1) {
            goto Se;
        }
        goto Fs;
        T1:
        if ($_POST["\122\x65\154\x61\x79\123\x74\x61\x74\145"] == "\164\145\x73\x74\126\141\x6c\151\144\141\164\145" or $_POST["\122\x65\154\141\171\123\x74\x61\164\145"] == "\164\145\163\x74\x4e\x65\167\103\x65\162\x74\151\146\151\143\141\164\x65") {
            goto po;
        }
        wp_die("\x57\x65\40\x63\x6f\x75\154\144\x20\156\x6f\164\x20\163\151\147\156\x20\171\157\165\40\x69\156\x2e\40\120\154\x65\141\x73\x65\40\x63\x6f\x6e\x74\x61\143\x74\40\x79\157\165\162\40\x61\x64\155\x69\x6e\x69\163\164\162\141\x74\x6f\162");
        goto eg;
        po:
        echo "\x3c\x64\151\x76\x20\163\x74\171\x6c\x65\75\x22\x66\x6f\x6e\164\x2d\x66\x61\155\151\x6c\x79\x3a\103\x61\154\151\142\162\151\73\x70\141\x64\144\151\x6e\147\72\x30\40\63\x25\73\42\x3e";
        echo "\x3c\x64\x69\x76\x20\163\x74\171\x6c\x65\75\x22\x63\x6f\154\157\x72\x3a\x20\x23\x61\x39\64\x34\64\62\x3b\142\x61\143\153\x67\x72\157\x75\x6e\x64\x2d\x63\157\154\x6f\162\x3a\40\43\146\62\144\x65\x64\145\x3b\x70\141\144\144\x69\x6e\147\72\40\61\x35\x70\170\x3b\x6d\x61\x72\147\x69\156\55\x62\x6f\164\x74\157\155\x3a\40\x32\60\x70\170\x3b\x74\x65\x78\x74\55\141\x6c\x69\147\x6e\72\143\145\x6e\164\145\x72\73\142\157\x72\x64\x65\162\72\x31\x70\170\x20\x73\x6f\154\x69\144\x20\x23\x45\x36\102\x33\x42\x32\73\x66\157\156\x74\x2d\163\x69\x7a\x65\x3a\x31\70\160\164\73\x22\x3e\40\105\x52\122\x4f\x52\x3c\57\144\151\x76\76\15\xa\40\x20\x20\40\x20\40\x20\40\x20\x20\x20\x3c\144\151\166\40\163\164\x79\x6c\145\x3d\x22\143\157\154\x6f\x72\x3a\40\43\141\x39\x34\x34\x34\x32\x3b\146\157\156\x74\55\x73\151\x7a\x65\72\x31\64\160\x74\73\40\155\141\162\x67\x69\x6e\x2d\142\x6f\x74\x74\x6f\x6d\72\x32\x30\160\170\x3b\x22\76\x3c\160\x3e\74\x73\164\x72\157\x6e\x67\76\105\162\x72\157\x72\x3a\40\74\57\163\164\x72\x6f\156\147\76\115\151\163\163\x69\156\x67\40\x20\x4e\x61\x6d\x65\x49\x44\40\151\x6e\x20\x53\x41\x4d\x4c\x20\122\145\163\160\157\x6e\163\145\56\74\57\160\x3e\xd\12\x20\x20\x20\40\x20\x20\x20\x20\40\40\x20\40\x20\x20\x20\x20\x3c\x70\76\x50\x6c\145\x61\x73\145\x20\x63\x6f\156\x74\141\143\x74\40\171\x6f\x75\x72\x20\141\144\x6d\x69\156\x69\x73\164\x72\141\164\157\162\x20\x61\156\144\x20\x72\x65\x70\x6f\x72\164\x20\164\x68\145\x20\x66\157\x6c\154\x6f\x77\151\x6e\x67\x20\x65\162\162\157\x72\x3a\x3c\57\x70\x3e\xd\12\40\40\40\x20\40\40\x20\x20\x20\40\40\40\x20\x20\x20\40\74\160\76\74\x73\x74\x72\x6f\156\147\76\120\157\163\163\x69\142\154\145\40\103\141\x75\163\145\x3a\x3c\57\163\x74\162\x6f\156\x67\76\x20\116\x61\x6d\x65\x49\x44\x20\156\157\164\x20\x66\x6f\x75\156\x64\40\x69\x6e\x20\x53\x41\115\114\40\122\145\163\x70\x6f\x6e\x73\x65\40\x73\165\x62\x6a\145\x63\164\x2e\74\x2f\x70\x3e\15\12\x20\40\40\x20\40\x20\40\40\x20\x20\x20\40\x20\40\40\x20\x3c\57\144\151\166\x3e\15\xa\40\40\x20\40\40\x20\x20\40\40\40\x20\40\40\40\40\40\74\x64\151\x76\40\163\164\171\154\x65\75\x22\155\141\x72\x67\x69\156\x3a\x33\x25\73\144\x69\x73\160\x6c\141\x79\72\142\x6c\157\143\153\73\164\145\x78\x74\55\141\154\x69\x67\x6e\x3a\x63\x65\x6e\x74\145\x72\x3b\42\76\xd\xa\x20\x20\x20\40\40\x20\40\40\x20\x20\40\x20\40\40\40\15\xa\x20\x20\x20\40\x20\40\x20\40\40\x20\x20\x20\40\40\40\40\74\x64\x69\166\40\163\164\x79\154\145\x3d\x22\x6d\x61\x72\147\151\156\x3a\63\x25\x3b\144\151\163\160\154\x61\171\x3a\x62\x6c\157\x63\x6b\73\164\x65\x78\x74\x2d\141\154\x69\147\x6e\x3a\143\145\x6e\164\x65\162\x3b\x22\76\74\151\x6e\160\x75\x74\40\x73\164\x79\154\145\75\42\x70\x61\x64\x64\x69\156\x67\72\61\45\73\x77\x69\x64\x74\150\x3a\x31\x30\60\160\170\x3b\142\141\x63\x6b\x67\162\x6f\165\156\144\72\x20\43\x30\x30\x39\61\x43\104\40\156\157\x6e\145\40\x72\x65\160\x65\141\164\40\163\x63\x72\x6f\154\154\x20\x30\45\40\60\x25\73\x63\x75\162\x73\157\162\x3a\40\x70\157\x69\156\164\x65\x72\x3b\x66\x6f\156\164\55\163\151\x7a\145\x3a\x31\x35\x70\x78\73\142\157\162\144\x65\x72\x2d\167\x69\144\164\x68\x3a\40\61\160\170\73\x62\x6f\x72\x64\x65\x72\x2d\163\164\x79\x6c\x65\72\40\163\157\154\x69\144\x3b\x62\157\x72\x64\x65\x72\55\x72\x61\144\151\x75\163\x3a\40\x33\160\170\x3b\x77\x68\x69\164\145\x2d\163\x70\141\143\x65\x3a\x20\x6e\157\167\162\141\x70\x3b\142\x6f\170\x2d\163\151\x7a\151\156\147\72\40\x62\157\x72\144\145\162\55\142\x6f\x78\73\x62\157\x72\144\x65\162\x2d\143\157\x6c\157\162\x3a\40\x23\60\60\x37\63\101\101\x3b\x62\157\x78\x2d\163\150\x61\144\157\167\72\x20\60\x70\170\x20\61\x70\170\x20\x30\x70\170\x20\x72\x67\142\x61\x28\61\62\60\x2c\40\x32\60\x30\54\x20\62\63\x30\x2c\40\60\x2e\66\51\40\x69\x6e\163\145\x74\73\x63\x6f\154\x6f\162\72\40\43\106\106\106\x3b\42\164\171\160\145\75\42\142\165\164\164\157\x6e\42\40\166\x61\x6c\165\x65\75\42\x44\157\156\145\42\40\x6f\x6e\x43\154\151\143\x6b\x3d\42\x73\x65\x6c\x66\x2e\143\154\157\163\x65\50\51\73\x22\x3e\74\x2f\144\151\x76\x3e";
        exit;
        eg:
        goto Fs;
        Se:
        throw new Exception("\115\x6f\x72\x65\40\x74\150\x61\x6e\40\157\x6e\145\40\74\x73\141\x6d\x6c\72\116\x61\155\145\x49\x44\x3e\40\157\x72\40\74\163\x61\155\154\72\105\156\x63\x72\x79\160\164\x65\x64\104\x3e\40\151\156\40\74\163\141\x6d\x6c\72\x53\165\x62\152\x65\143\x74\x3e\x2e");
        Fs:
        $WR = $WR[0];
        if ($WR->localName === "\x45\156\x63\x72\x79\x70\x74\x65\x64\x44\141\x74\141") {
            goto qX;
        }
        $this->nameId = SAMLSPUtilities::parseNameId($WR);
        goto QT;
        qX:
        $this->encryptedNameId = $WR;
        QT:
    }
    private function parseConditions(DOMElement $aF)
    {
        $nK = SAMLSPUtilities::xpQuery($aF, "\x2e\57\x73\141\155\154\x5f\141\x73\x73\145\x72\x74\151\157\156\x3a\x43\x6f\x6e\144\151\x74\x69\x6f\x6e\x73");
        if (empty($nK)) {
            goto wa;
        }
        if (count($nK) > 1) {
            goto yj;
        }
        goto QC;
        wa:
        return;
        goto QC;
        yj:
        throw new Exception("\115\157\162\145\40\x74\150\x61\x6e\x20\157\156\145\x20\74\163\141\155\x6c\72\x43\157\156\144\x69\164\x69\x6f\x6e\x73\76\40\x69\x6e\40\74\163\141\155\154\x3a\x41\x73\163\145\x72\x74\x69\x6f\156\x3e\56");
        QC:
        $nK = $nK[0];
        if (!$nK->hasAttribute("\x4e\x6f\x74\x42\145\x66\x6f\x72\x65")) {
            goto JA;
        }
        $jc = SAMLSPUtilities::xsDateTimeToTimestamp($nK->getAttribute("\116\x6f\x74\x42\145\x66\157\162\x65"));
        if (!($this->notBefore === null || $this->notBefore < $jc)) {
            goto tW;
        }
        $this->notBefore = $jc;
        tW:
        JA:
        if (!$nK->hasAttribute("\x4e\157\x74\117\156\x4f\x72\x41\146\x74\145\162")) {
            goto P5;
        }
        $kZ = SAMLSPUtilities::xsDateTimeToTimestamp($nK->getAttribute("\116\x6f\164\117\156\x4f\x72\x41\x66\x74\x65\162"));
        if (!($this->notOnOrAfter === null || $this->notOnOrAfter > $kZ)) {
            goto ga;
        }
        $this->notOnOrAfter = $kZ;
        ga:
        P5:
        $kV = $nK->firstChild;
        Yc:
        if (!($kV !== null)) {
            goto Cw;
        }
        if (!$kV instanceof DOMText) {
            goto OX;
        }
        goto cc;
        OX:
        if (!($kV->namespaceURI !== "\165\x72\x6e\x3a\157\141\163\x69\163\72\x6e\141\155\x65\163\72\x74\143\72\123\101\x4d\114\x3a\62\56\x30\72\141\x73\163\x65\x72\x74\151\x6f\156")) {
            goto hL;
        }
        throw new Exception("\125\156\153\156\157\x77\156\x20\x6e\x61\155\145\163\x70\x61\143\145\x20\x6f\146\x20\x63\157\156\144\x69\164\151\157\156\72\40" . esc_html(var_export($kV->namespaceURI, true)));
        hL:
        switch ($kV->localName) {
            case "\101\165\144\x69\145\x6e\143\145\x52\x65\163\x74\162\151\143\x74\151\x6f\156":
                $EL = SAMLSPUtilities::extractStrings($kV, "\165\162\156\72\x6f\x61\163\x69\x73\72\x6e\x61\155\145\163\x3a\x74\143\72\123\x41\x4d\x4c\x3a\62\56\60\72\141\163\163\145\x72\x74\x69\157\156", "\x41\165\x64\x69\x65\156\x63\145");
                if ($this->validAudiences === null) {
                    goto Su;
                }
                $this->validAudiences = array_intersect($this->validAudiences, $EL);
                goto uw;
                Su:
                $this->validAudiences = $EL;
                uw:
                goto Xa;
            case "\x4f\156\145\x54\x69\x6d\x65\x55\163\145":
                goto Xa;
            case "\x50\x72\157\170\x79\x52\x65\x73\164\162\x69\x63\164\151\x6f\x6e":
                goto Xa;
            default:
                throw new Exception("\125\156\x6b\156\x6f\x77\156\x20\x63\157\x6e\x64\x69\164\x69\x6f\x6e\x3a\x20" . esc_html(var_export($kV->localName, true)));
        }
        zH:
        Xa:
        cc:
        $kV = $kV->nextSibling;
        goto Yc;
        Cw:
    }
    private function parseAuthnStatement(DOMElement $aF)
    {
        $Gm = SAMLSPUtilities::xpQuery($aF, "\56\57\163\141\155\x6c\x5f\x61\x73\163\x65\162\x74\x69\157\156\x3a\101\165\x74\x68\x6e\x53\x74\141\164\x65\155\145\x6e\x74");
        if (empty($Gm)) {
            goto B8;
        }
        if (count($Gm) > 1) {
            goto pv;
        }
        goto gW;
        B8:
        $this->authnInstant = null;
        return;
        goto gW;
        pv:
        throw new Exception("\115\157\162\145\40\x74\x68\x61\x74\x20\157\156\x65\x20\74\x73\141\155\154\72\x41\165\164\150\x6e\123\164\x61\x74\145\155\145\156\x74\76\40\x69\x6e\40\74\163\141\155\154\x3a\101\x73\x73\145\x72\x74\x69\x6f\x6e\x3e\40\156\x6f\164\40\163\165\x70\x70\157\x72\x74\x65\144\56");
        gW:
        $ua = $Gm[0];
        if ($ua->hasAttribute("\x41\x75\164\150\x6e\x49\x6e\x73\x74\x61\x6e\x74")) {
            goto l4;
        }
        throw new Exception("\115\x69\x73\163\x69\156\147\40\x72\x65\161\x75\x69\x72\145\144\40\101\165\x74\150\x6e\111\x6e\x73\x74\x61\x6e\x74\x20\x61\x74\164\x72\x69\x62\165\164\x65\40\x6f\156\x20\74\x73\x61\x6d\154\x3a\101\165\164\x68\156\x53\164\141\x74\x65\x6d\x65\156\164\76\56");
        l4:
        $this->authnInstant = SAMLSPUtilities::xsDateTimeToTimestamp($ua->getAttribute("\101\165\x74\150\x6e\x49\x6e\x73\164\141\x6e\x74"));
        if (!$ua->hasAttribute("\123\x65\x73\163\x69\x6f\x6e\x4e\157\x74\x4f\156\117\162\101\x66\164\145\x72")) {
            goto h2;
        }
        $this->sessionNotOnOrAfter = SAMLSPUtilities::xsDateTimeToTimestamp($ua->getAttribute("\x53\x65\x73\x73\151\x6f\x6e\x4e\157\x74\117\x6e\x4f\162\101\146\x74\x65\x72"));
        h2:
        if (!$ua->hasAttribute("\x53\x65\x73\x73\x69\x6f\156\111\x6e\x64\x65\170")) {
            goto rJ;
        }
        $this->sessionIndex = $ua->getAttribute("\x53\x65\163\163\x69\157\x6e\x49\x6e\144\145\170");
        rJ:
        $this->parseAuthnContext($ua);
    }
    private function parseAuthnContext(DOMElement $vK)
    {
        $KY = SAMLSPUtilities::xpQuery($vK, "\56\57\163\x61\155\154\137\141\163\163\145\x72\164\x69\157\x6e\x3a\101\x75\164\x68\x6e\x43\157\156\x74\x65\x78\x74");
        if (count($KY) > 1) {
            goto XD;
        }
        if (empty($KY)) {
            goto pT;
        }
        goto YS;
        XD:
        throw new Exception("\x4d\x6f\x72\145\x20\x74\150\141\156\40\157\x6e\x65\x20\x3c\163\141\x6d\x6c\x3a\x41\x75\x74\x68\x6e\x43\x6f\x6e\x74\145\170\x74\76\40\151\x6e\x20\x3c\x73\x61\x6d\x6c\x3a\101\165\164\150\x6e\123\x74\141\x74\x65\x6d\x65\156\164\x3e\x2e");
        goto YS;
        pT:
        throw new Exception("\115\151\163\163\151\x6e\x67\x20\162\x65\161\x75\x69\x72\145\x64\40\x3c\163\141\x6d\x6c\72\101\x75\164\x68\156\x43\157\x6e\164\x65\170\x74\76\40\x69\x6e\x20\x3c\163\141\x6d\x6c\72\x41\x75\x74\150\x6e\123\x74\141\164\145\155\145\x6e\164\76\56");
        YS:
        $Cl = $KY[0];
        $jR = SAMLSPUtilities::xpQuery($Cl, "\56\x2f\x73\141\155\x6c\x5f\x61\163\163\x65\x72\x74\x69\157\x6e\72\x41\165\x74\x68\x6e\x43\x6f\156\x74\145\x78\164\x44\145\x63\154\x52\x65\x66");
        if (count($jR) > 1) {
            goto g5;
        }
        if (count($jR) === 1) {
            goto EN;
        }
        goto O_;
        g5:
        throw new Exception("\115\x6f\162\x65\40\164\150\141\x6e\x20\x6f\156\145\x20\x3c\163\141\155\154\72\101\165\x74\x68\x6e\x43\x6f\x6e\x74\x65\170\x74\x44\x65\143\154\x52\x65\x66\76\40\146\x6f\x75\x6e\x64\77");
        goto O_;
        EN:
        $this->setAuthnContextDeclRef(trim($jR[0]->textContent));
        O_:
        $zM = SAMLSPUtilities::xpQuery($Cl, "\56\x2f\x73\x61\x6d\x6c\137\141\163\x73\145\162\164\x69\x6f\156\72\x41\165\164\150\156\x43\157\156\164\145\x78\x74\x44\x65\x63\x6c");
        if (count($zM) > 1) {
            goto vr;
        }
        if (count($zM) === 1) {
            goto Ne;
        }
        goto bU;
        vr:
        throw new Exception("\x4d\157\x72\145\x20\x74\x68\141\156\40\157\x6e\145\x20\x3c\x73\141\x6d\154\72\x41\x75\x74\x68\x6e\103\157\156\x74\145\x78\164\x44\145\x63\154\76\40\x66\157\165\x6e\144\77");
        goto bU;
        Ne:
        $this->setAuthnContextDecl(new SAML2_XML_Chunk($zM[0]));
        bU:
        $RK = SAMLSPUtilities::xpQuery($Cl, "\x2e\57\163\141\x6d\x6c\137\x61\x73\163\145\x72\x74\151\157\156\72\x41\x75\x74\x68\156\103\157\x6e\x74\145\x78\x74\103\x6c\x61\x73\x73\x52\x65\146");
        if (count($RK) > 1) {
            goto gE;
        }
        if (count($RK) === 1) {
            goto W1;
        }
        goto AR;
        gE:
        throw new Exception("\115\157\162\145\40\x74\150\141\x6e\40\157\x6e\x65\x20\x3c\163\x61\155\154\72\101\165\164\150\x6e\x43\157\156\164\x65\x78\x74\x43\154\141\x73\x73\122\x65\x66\x3e\x20\151\156\40\74\x73\141\x6d\x6c\72\101\165\164\150\156\x43\x6f\156\164\x65\170\164\x3e\56");
        goto AR;
        W1:
        $this->setAuthnContextClassRef(trim($RK[0]->textContent));
        AR:
        if (!(empty($this->authnContextClassRef) && empty($this->authnContextDecl) && empty($this->authnContextDeclRef))) {
            goto jo;
        }
        throw new Exception("\x4d\151\163\163\151\x6e\x67\x20\145\x69\x74\x68\145\x72\40\x3c\163\141\x6d\x6c\x3a\101\165\x74\x68\x6e\103\157\156\x74\145\x78\164\x43\154\141\163\x73\x52\145\x66\x3e\40\157\162\40\x3c\x73\x61\155\154\72\x41\165\x74\x68\156\x43\157\x6e\x74\145\x78\x74\x44\x65\143\154\x52\x65\146\76\x20\x6f\x72\x20\74\x73\x61\155\x6c\x3a\x41\165\x74\150\x6e\103\x6f\156\x74\x65\170\164\x44\x65\143\154\76");
        jo:
        $this->AuthenticatingAuthority = SAMLSPUtilities::extractStrings($Cl, "\165\162\x6e\72\157\x61\x73\151\163\72\x6e\x61\155\145\x73\x3a\164\143\x3a\123\x41\x4d\x4c\x3a\62\x2e\60\x3a\141\x73\163\145\x72\x74\151\157\x6e", "\x41\165\164\150\x65\x6e\x74\x69\x63\x61\164\x69\156\x67\101\x75\x74\x68\157\x72\x69\164\171");
    }
    private function parseAttributes(DOMElement $aF)
    {
        $Sk = true;
        $f3 = SAMLSPUtilities::xpQuery($aF, "\x2e\57\x73\x61\x6d\x6c\137\141\163\x73\145\x72\164\151\x6f\x6e\x3a\101\164\x74\162\151\142\165\164\145\123\x74\141\164\x65\x6d\x65\156\164\57\163\141\155\154\x5f\141\x73\x73\145\x72\x74\151\157\156\72\101\164\164\162\151\x62\165\x74\x65");
        foreach ($f3 as $oC) {
            if ($oC->hasAttribute("\116\x61\155\x65")) {
                goto Y5;
            }
            throw new Exception("\x4d\151\163\163\151\156\147\x20\156\141\x6d\145\x20\157\x6e\40\74\x73\x61\x6d\x6c\72\101\164\164\x72\x69\142\x75\x74\145\76\40\145\x6c\x65\x6d\x65\156\x74\56");
            Y5:
            $bX = $oC->getAttribute("\x4e\x61\155\x65");
            if ($oC->hasAttribute("\116\141\155\x65\106\157\x72\155\141\x74")) {
                goto fX;
            }
            $EC = "\x75\x72\x6e\x3a\x6f\x61\x73\x69\x73\72\156\141\155\x65\163\72\164\143\x3a\x53\101\x4d\x4c\72\x31\x2e\x31\x3a\156\141\x6d\145\151\x64\55\146\157\162\x6d\x61\164\x3a\x75\156\x73\160\x65\x63\x69\146\151\x65\144";
            goto xN;
            fX:
            $EC = $oC->getAttribute("\x4e\141\x6d\x65\x46\157\162\155\x61\164");
            xN:
            if ($Sk) {
                goto nl;
            }
            if ($this->nameFormat !== $EC) {
                goto A0;
            }
            goto pD;
            nl:
            $this->nameFormat = $EC;
            $Sk = false;
            goto pD;
            A0:
            $this->nameFormat = "\165\x72\x6e\72\x6f\141\163\151\x73\x3a\x6e\x61\155\x65\x73\x3a\164\x63\72\x53\x41\115\x4c\72\61\x2e\x31\72\156\x61\155\145\x69\144\55\x66\157\x72\x6d\141\x74\x3a\165\156\163\160\x65\x63\x69\146\x69\145\144";
            pD:
            if (!empty($this->attributes[$bX])) {
                goto iU;
            }
            $this->attributes[$bX] = array();
            iU:
            $gl = SAMLSPUtilities::xpQuery($oC, "\56\57\163\141\x6d\x6c\x5f\141\163\163\145\x72\164\x69\157\156\x3a\x41\164\164\162\151\142\x75\x74\145\126\141\x6c\165\x65");
            foreach ($gl as $OP) {
                $this->attributes[$bX][] = trim($OP->textContent);
                XE:
            }
            t5:
            i9:
        }
        fb:
    }
    private function parseEncryptedAttributes(DOMElement $aF)
    {
        $this->encryptedAttribute = SAMLSPUtilities::xpQuery($aF, "\x2e\x2f\x73\141\x6d\154\137\x61\x73\163\x65\162\x74\151\x6f\156\72\x41\164\x74\x72\151\142\165\x74\145\x53\164\141\164\x65\155\145\x6e\x74\57\163\141\x6d\x6c\137\141\x73\x73\145\162\x74\x69\x6f\156\72\105\156\x63\162\171\x70\x74\145\144\x41\164\164\162\x69\x62\x75\x74\145");
    }
    private function parseSignature(DOMElement $aF)
    {
        $Ui = SAMLSPUtilities::validateElement($aF);
        if (!($Ui !== false)) {
            goto OZ;
        }
        $this->wasSignedAtConstruction = true;
        $this->certificates = $Ui["\103\x65\x72\164\x69\x66\x69\x63\x61\164\x65\x73"];
        $this->signatureData = $Ui;
        OZ:
    }
    public function validate(XMLSecurityKey $CD)
    {
        if (!($this->signatureData === null)) {
            goto LP;
        }
        return false;
        LP:
        SAMLSPUtilities::validateSignature($this->signatureData, $CD);
        return true;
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
    public function getIssuer()
    {
        return $this->issuer;
    }
    public function setIssuer($X6)
    {
        $this->issuer = $X6;
    }
    public function getNameId()
    {
        if (!($this->encryptedNameId !== null)) {
            goto OA;
        }
        throw new Exception("\101\164\x74\145\155\x70\164\x65\x64\x20\x74\157\x20\162\145\164\x72\x69\145\166\x65\x20\x65\x6e\x63\x72\x79\160\x74\145\x64\x20\116\x61\x6d\145\111\104\x20\x77\151\x74\x68\157\x75\164\40\x64\x65\x63\162\171\x70\x74\151\156\147\40\x69\164\x20\146\151\x72\x73\164\56");
        OA:
        return $this->nameId;
    }
    public function setNameId($WR)
    {
        $this->nameId = $WR;
    }
    public function isNameIdEncrypted()
    {
        if (!($this->encryptedNameId !== null)) {
            goto XL;
        }
        return true;
        XL:
        return false;
    }
    public function encryptNameId(XMLSecurityKey $CD)
    {
        $eI = new DOMDocument();
        $vR = $eI->createElement("\x72\x6f\157\x74");
        $eI->appendChild($vR);
        SAMLSPUtilities::addNameId($vR, $this->nameId);
        $WR = $vR->firstChild;
        SAMLSPUtilities::getContainer()->debugMessage($WR, "\145\156\x63\162\x79\x70\x74");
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
            goto SQ;
        }
        return;
        SQ:
        $WR = SAMLSPUtilities::decryptElement($this->encryptedNameId, $CD, $ZN);
        SAMLSPUtilities::getContainer()->debugMessage($WR, "\x64\x65\143\162\171\160\x74");
        $this->nameId = SAMLSPUtilities::parseNameId($WR);
        $this->encryptedNameId = null;
    }
    public function decryptAttributes(XMLSecurityKey $CD, array $ZN = array())
    {
        if (!($this->encryptedAttribute === null)) {
            goto NJ;
        }
        return;
        NJ:
        $Sk = true;
        $f3 = $this->encryptedAttribute;
        foreach ($f3 as $Ug) {
            $oC = SAMLSPUtilities::decryptElement($Ug->getElementsByTagName("\105\x6e\143\x72\x79\160\x74\145\144\104\x61\164\141")->item(0), $CD, $ZN);
            if ($oC->hasAttribute("\116\141\x6d\145")) {
                goto bD;
            }
            throw new Exception("\x4d\151\163\163\151\x6e\147\40\156\x61\155\x65\x20\x6f\x6e\x20\x3c\x73\x61\155\154\72\x41\x74\x74\162\151\142\165\164\x65\x3e\40\x65\154\145\x6d\145\156\x74\56");
            bD:
            $bX = $oC->getAttribute("\x4e\141\x6d\x65");
            if ($oC->hasAttribute("\x4e\x61\x6d\145\x46\157\x72\155\x61\164")) {
                goto tR;
            }
            $EC = "\x75\162\156\x3a\x6f\x61\163\151\x73\x3a\x6e\141\155\145\163\x3a\x74\x63\x3a\x53\101\x4d\x4c\x3a\62\56\60\x3a\141\x74\x74\x72\x6e\x61\x6d\x65\x2d\x66\157\162\155\x61\164\72\x75\x6e\163\160\145\143\x69\x66\151\145\144";
            goto RA;
            tR:
            $EC = $oC->getAttribute("\x4e\141\155\145\x46\x6f\x72\155\141\x74");
            RA:
            if ($Sk) {
                goto NY;
            }
            if ($this->nameFormat !== $EC) {
                goto ds;
            }
            goto uK;
            NY:
            $this->nameFormat = $EC;
            $Sk = false;
            goto uK;
            ds:
            $this->nameFormat = "\x75\x72\156\72\157\141\x73\x69\163\x3a\156\x61\155\x65\x73\72\164\x63\x3a\123\101\115\114\x3a\62\56\x30\72\141\164\x74\162\x6e\x61\155\x65\55\x66\x6f\162\x6d\x61\x74\72\x75\156\x73\160\145\x63\x69\146\151\x65\144";
            uK:
            if (!empty($this->attributes[$bX])) {
                goto oU;
            }
            $this->attributes[$bX] = array();
            oU:
            $gl = SAMLSPUtilities::xpQuery($oC, "\x2e\x2f\163\x61\x6d\154\137\x61\163\x73\145\162\x74\151\x6f\156\72\101\164\164\x72\x69\142\x75\164\x65\126\141\154\165\145");
            foreach ($gl as $OP) {
                $this->attributes[$bX][] = trim($OP->textContent);
                Pq:
            }
            sw:
            XB:
        }
        tj:
    }
    public function getNotBefore()
    {
        return $this->notBefore;
    }
    public function setNotBefore($jc)
    {
        $this->notBefore = $jc;
    }
    public function getNotOnOrAfter()
    {
        return $this->notOnOrAfter;
    }
    public function setNotOnOrAfter($kZ)
    {
        $this->notOnOrAfter = $kZ;
    }
    public function setEncryptedAttributes($xA)
    {
        $this->requiredEncAttributes = $xA;
    }
    public function getValidAudiences()
    {
        return $this->validAudiences;
    }
    public function setValidAudiences(array $wD = null)
    {
        $this->validAudiences = $wD;
    }
    public function getAuthnInstant()
    {
        return $this->authnInstant;
    }
    public function setAuthnInstant($XJ)
    {
        $this->authnInstant = $XJ;
    }
    public function getSessionNotOnOrAfter()
    {
        return $this->sessionNotOnOrAfter;
    }
    public function setSessionNotOnOrAfter($Vk)
    {
        $this->sessionNotOnOrAfter = $Vk;
    }
    public function getSessionIndex()
    {
        return $this->sessionIndex;
    }
    public function setSessionIndex($UK)
    {
        $this->sessionIndex = $UK;
    }
    public function getAuthnContext()
    {
        if (empty($this->authnContextClassRef)) {
            goto bf;
        }
        return $this->authnContextClassRef;
        bf:
        if (empty($this->authnContextDeclRef)) {
            goto pc;
        }
        return $this->authnContextDeclRef;
        pc:
        return null;
    }
    public function setAuthnContext($fW)
    {
        $this->setAuthnContextClassRef($fW);
    }
    public function getAuthnContextClassRef()
    {
        return $this->authnContextClassRef;
    }
    public function setAuthnContextClassRef($Jz)
    {
        $this->authnContextClassRef = $Jz;
    }
    public function setAuthnContextDecl(SAML2_XML_Chunk $qY)
    {
        if (empty($this->authnContextDeclRef)) {
            goto xP;
        }
        throw new Exception("\101\165\x74\x68\x6e\x43\157\x6e\164\x65\x78\x74\104\x65\143\154\122\x65\146\40\x69\x73\40\x61\154\162\x65\x61\144\171\40\x72\145\147\151\163\164\145\x72\x65\144\41\x20\115\141\171\x20\x6f\156\154\171\40\x68\141\166\x65\x20\x65\151\x74\150\145\x72\x20\141\40\x44\145\x63\154\x20\x6f\x72\x20\x61\x20\x44\x65\x63\x6c\122\x65\x66\54\40\x6e\157\164\40\x62\157\164\x68\41");
        xP:
        $this->authnContextDecl = $qY;
    }
    public function getAuthnContextDecl()
    {
        return $this->authnContextDecl;
    }
    public function setAuthnContextDeclRef($I_)
    {
        if (empty($this->authnContextDecl)) {
            goto Kq;
        }
        throw new Exception("\x41\165\x74\x68\x6e\x43\157\x6e\164\x65\x78\164\104\145\143\154\40\151\x73\40\x61\x6c\162\145\141\144\171\x20\x72\x65\147\x69\x73\164\x65\x72\x65\144\x21\x20\115\x61\x79\40\x6f\156\x6c\x79\40\x68\141\x76\145\40\145\151\x74\x68\x65\162\40\141\x20\x44\145\143\x6c\40\157\x72\40\141\x20\x44\145\143\154\x52\145\146\54\x20\x6e\157\x74\x20\142\x6f\164\150\x21");
        Kq:
        $this->authnContextDeclRef = $I_;
    }
    public function getAuthnContextDeclRef()
    {
        return $this->authnContextDeclRef;
    }
    public function getAuthenticatingAuthority()
    {
        return $this->AuthenticatingAuthority;
    }
    public function setAuthenticatingAuthority($ga)
    {
        $this->AuthenticatingAuthority = $ga;
    }
    public function getAttributes()
    {
        return $this->attributes;
    }
    public function setAttributes(array $f3)
    {
        $this->attributes = $f3;
    }
    public function getAttributeNameFormat()
    {
        return $this->nameFormat;
    }
    public function setAttributeNameFormat($EC)
    {
        $this->nameFormat = $EC;
    }
    public function getSubjectConfirmation()
    {
        return $this->SubjectConfirmation;
    }
    public function setSubjectConfirmation(array $VP)
    {
        $this->SubjectConfirmation = $VP;
    }
    public function getSignatureKey()
    {
        return $this->signatureKey;
    }
    public function setSignatureKey(XMLsecurityKey $h3 = null)
    {
        $this->signatureKey = $h3;
    }
    public function getEncryptionKey()
    {
        return $this->encryptionKey;
    }
    public function setEncryptionKey(XMLSecurityKey $cX = null)
    {
        $this->encryptionKey = $cX;
    }
    public function setCertificates(array $VH)
    {
        $this->certificates = $VH;
    }
    public function getCertificates()
    {
        return $this->certificates;
    }
    public function getSignatureData()
    {
        return $this->signatureData;
    }
    public function getWasSignedAtConstruction()
    {
        return $this->wasSignedAtConstruction;
    }
    public function toXML(DOMNode $o9 = null)
    {
        if ($o9 === null) {
            goto SD;
        }
        $PP = $o9->ownerDocument;
        goto gD;
        SD:
        $PP = new DOMDocument();
        $o9 = $PP;
        gD:
        $vR = $PP->createElementNS("\x75\x72\x6e\72\x6f\141\x73\x69\x73\72\x6e\141\x6d\x65\x73\72\164\x63\x3a\x53\101\115\114\x3a\62\x2e\x30\72\x61\163\x73\x65\162\164\x69\157\x6e", "\x73\141\x6d\x6c\72" . "\x41\x73\x73\145\162\x74\x69\x6f\156");
        $o9->appendChild($vR);
        $vR->setAttributeNS("\165\162\156\72\x6f\x61\x73\x69\163\x3a\x6e\x61\155\x65\x73\x3a\164\x63\72\x53\101\x4d\114\72\62\56\x30\x3a\x70\x72\x6f\164\x6f\x63\157\x6c", "\x73\141\155\154\x70\72\164\x6d\x70", "\164\x6d\160");
        $vR->removeAttributeNS("\x75\162\x6e\x3a\157\141\x73\x69\163\x3a\156\141\155\145\163\72\x74\x63\72\x53\x41\x4d\x4c\72\x32\56\60\x3a\160\x72\157\x74\x6f\143\x6f\154", "\164\x6d\160");
        $vR->setAttributeNS("\x68\164\x74\160\72\57\57\167\x77\x77\56\x77\x33\56\157\x72\x67\57\x32\60\60\x31\x2f\130\115\114\x53\143\150\145\155\141\55\151\x6e\163\x74\141\x6e\x63\x65", "\x78\x73\x69\72\x74\155\x70", "\164\155\x70");
        $vR->removeAttributeNS("\x68\x74\164\160\72\x2f\x2f\x77\x77\x77\56\167\x33\x2e\x6f\162\147\x2f\62\x30\x30\x31\57\130\115\114\123\143\150\145\x6d\x61\x2d\151\156\163\x74\141\156\143\x65", "\164\x6d\x70");
        $vR->setAttributeNS("\x68\x74\164\x70\x3a\57\57\167\x77\167\x2e\x77\63\x2e\157\162\x67\57\62\x30\60\61\x2f\x58\115\x4c\x53\143\150\x65\x6d\141", "\170\163\x3a\164\155\160", "\x74\x6d\x70");
        $vR->removeAttributeNS("\150\x74\x74\x70\x3a\x2f\x2f\167\x77\x77\x2e\x77\63\x2e\x6f\x72\x67\x2f\x32\x30\60\61\x2f\130\115\114\x53\143\150\x65\x6d\141", "\164\155\160");
        $vR->setAttribute("\x49\x44", $this->id);
        $vR->setAttribute("\126\x65\162\x73\x69\x6f\x6e", "\62\56\60");
        $vR->setAttribute("\x49\x73\163\165\145\x49\x6e\163\x74\x61\156\x74", gmdate("\131\55\155\55\x64\x5c\124\x48\x3a\151\72\x73\134\x5a", $this->issueInstant));
        $X6 = SAMLSPUtilities::addString($vR, "\165\162\x6e\x3a\x6f\x61\x73\x69\163\x3a\x6e\x61\155\x65\163\x3a\164\x63\72\x53\x41\115\x4c\x3a\62\x2e\60\72\x61\163\163\145\162\164\151\x6f\156", "\163\x61\x6d\x6c\72\x49\x73\163\165\x65\162", $this->issuer);
        $this->addSubject($vR);
        $this->addConditions($vR);
        $this->addAuthnStatement($vR);
        if ($this->requiredEncAttributes == false) {
            goto B2;
        }
        $this->addEncryptedAttributeStatement($vR);
        goto KF;
        B2:
        $this->addAttributeStatement($vR);
        KF:
        if (!($this->signatureKey !== null)) {
            goto eY;
        }
        SAMLSPUtilities::insertSignature($this->signatureKey, $this->certificates, $vR, $X6->nextSibling);
        eY:
        return $vR;
    }
    private function addSubject(DOMElement $vR)
    {
        if (!($this->nameId === null && $this->encryptedNameId === null)) {
            goto r3;
        }
        return;
        r3:
        $Zp = $vR->ownerDocument->createElementNS("\x75\162\x6e\72\x6f\x61\x73\151\163\72\156\x61\155\x65\x73\72\x74\x63\72\123\101\115\x4c\72\62\56\60\x3a\x61\163\163\x65\x72\164\x69\x6f\x6e", "\x73\x61\x6d\x6c\x3a\x53\x75\x62\x6a\145\143\164");
        $vR->appendChild($Zp);
        if ($this->encryptedNameId === null) {
            goto ok;
        }
        $q2 = $Zp->ownerDocument->createElementNS("\x75\162\x6e\72\x6f\141\163\x69\163\72\156\x61\x6d\145\163\x3a\x74\143\x3a\123\x41\x4d\x4c\x3a\x32\x2e\60\72\141\163\163\x65\x72\164\151\157\156", "\163\x61\x6d\x6c\x3a" . "\x45\x6e\x63\162\x79\160\x74\145\144\111\104");
        $Zp->appendChild($q2);
        $q2->appendChild($Zp->ownerDocument->importNode($this->encryptedNameId, true));
        goto W3;
        ok:
        SAMLSPUtilities::addNameId($Zp, $this->nameId);
        W3:
        foreach ($this->SubjectConfirmation as $E_) {
            $E_->toXML($Zp);
            ot:
        }
        OQ:
    }
    private function addConditions(DOMElement $vR)
    {
        $PP = $vR->ownerDocument;
        $nK = $PP->createElementNS("\165\162\x6e\x3a\157\141\163\151\163\72\x6e\x61\x6d\145\x73\x3a\164\143\x3a\x53\x41\x4d\114\72\x32\56\60\72\x61\x73\x73\x65\162\164\151\157\156", "\163\x61\155\154\x3a\x43\x6f\156\144\x69\x74\151\x6f\x6e\x73");
        $vR->appendChild($nK);
        if (!($this->notBefore !== null)) {
            goto Vl;
        }
        $nK->setAttribute("\116\157\164\x42\x65\x66\157\162\x65", gmdate("\131\x2d\x6d\x2d\144\134\124\110\72\x69\72\x73\x5c\x5a", $this->notBefore));
        Vl:
        if (!($this->notOnOrAfter !== null)) {
            goto LQ;
        }
        $nK->setAttribute("\x4e\157\x74\117\156\x4f\x72\101\146\164\x65\162", gmdate("\131\x2d\x6d\x2d\144\134\x54\110\72\x69\x3a\163\x5c\x5a", $this->notOnOrAfter));
        LQ:
        if (!($this->validAudiences !== null)) {
            goto R2;
        }
        $bY = $PP->createElementNS("\165\162\156\x3a\157\x61\163\x69\163\x3a\x6e\x61\155\x65\163\72\x74\143\x3a\x53\101\x4d\x4c\72\62\56\x30\72\x61\163\x73\145\x72\x74\151\157\156", "\x73\x61\x6d\x6c\x3a\101\x75\144\151\145\x6e\x63\145\122\145\x73\164\162\x69\143\164\151\x6f\x6e");
        $nK->appendChild($bY);
        SAMLSPUtilities::addStrings($bY, "\x75\162\x6e\72\x6f\x61\x73\x69\163\x3a\x6e\141\155\145\163\x3a\164\143\72\123\x41\x4d\114\72\62\x2e\60\x3a\141\x73\x73\x65\162\164\151\157\x6e", "\x73\141\155\x6c\x3a\101\x75\144\151\x65\156\143\x65", false, $this->validAudiences);
        R2:
    }
    private function addAuthnStatement(DOMElement $vR)
    {
        if (!($this->authnInstant === null || $this->authnContextClassRef === null && $this->authnContextDecl === null && $this->authnContextDeclRef === null)) {
            goto Tv;
        }
        return;
        Tv:
        $PP = $vR->ownerDocument;
        $vK = $PP->createElementNS("\165\x72\x6e\x3a\157\x61\163\x69\x73\72\156\141\x6d\x65\163\x3a\164\x63\x3a\x53\101\115\114\72\62\56\x30\x3a\x61\x73\x73\x65\x72\x74\151\x6f\156", "\x73\x61\x6d\x6c\72\x41\165\164\150\x6e\x53\164\x61\164\x65\155\x65\156\164");
        $vR->appendChild($vK);
        $vK->setAttribute("\x41\x75\164\150\x6e\x49\x6e\163\164\141\156\x74", gmdate("\x59\x2d\x6d\x2d\144\134\x54\110\x3a\x69\x3a\163\x5c\132", $this->authnInstant));
        if (!($this->sessionNotOnOrAfter !== null)) {
            goto ZJ;
        }
        $vK->setAttribute("\123\x65\x73\x73\151\x6f\156\116\x6f\x74\117\x6e\x4f\x72\101\146\164\x65\x72", gmdate("\x59\55\x6d\x2d\144\x5c\124\x48\72\x69\72\x73\x5c\132", $this->sessionNotOnOrAfter));
        ZJ:
        if (!($this->sessionIndex !== null)) {
            goto Ow;
        }
        $vK->setAttribute("\x53\x65\163\163\151\157\156\x49\x6e\x64\145\170", $this->sessionIndex);
        Ow:
        $Cl = $PP->createElementNS("\165\x72\x6e\72\157\x61\x73\x69\x73\x3a\x6e\141\155\x65\163\72\x74\x63\x3a\123\101\x4d\x4c\72\x32\56\x30\72\x61\x73\163\x65\162\x74\x69\157\x6e", "\x73\141\155\x6c\72\101\165\164\x68\x6e\103\x6f\x6e\x74\x65\170\164");
        $vK->appendChild($Cl);
        if (empty($this->authnContextClassRef)) {
            goto cF;
        }
        SAMLSPUtilities::addString($Cl, "\x75\162\156\72\x6f\141\x73\151\163\72\156\x61\x6d\145\163\x3a\164\x63\72\123\x41\115\x4c\72\62\56\x30\x3a\141\x73\x73\x65\x72\x74\151\157\x6e", "\x73\141\x6d\154\x3a\x41\165\x74\150\156\103\157\x6e\164\145\x78\x74\103\154\x61\x73\x73\122\145\x66", $this->authnContextClassRef);
        cF:
        if (empty($this->authnContextDecl)) {
            goto ro;
        }
        $this->authnContextDecl->toXML($Cl);
        ro:
        if (empty($this->authnContextDeclRef)) {
            goto Ba;
        }
        SAMLSPUtilities::addString($Cl, "\165\x72\x6e\x3a\157\x61\x73\x69\x73\x3a\x6e\x61\155\x65\x73\72\x74\x63\x3a\x53\101\115\x4c\x3a\x32\x2e\x30\72\141\x73\x73\145\x72\164\x69\x6f\x6e", "\x73\141\x6d\154\72\101\165\x74\x68\156\103\157\156\x74\x65\170\164\104\x65\x63\x6c\x52\145\x66", $this->authnContextDeclRef);
        Ba:
        SAMLSPUtilities::addStrings($Cl, "\165\162\156\x3a\x6f\141\x73\x69\x73\72\x6e\141\x6d\145\163\72\164\x63\72\x53\x41\x4d\114\x3a\x32\x2e\60\72\x61\x73\x73\145\x72\164\x69\x6f\156", "\x73\x61\x6d\154\x3a\x41\165\x74\x68\x65\156\164\x69\143\141\164\x69\156\147\101\x75\x74\150\157\162\x69\164\x79", false, $this->AuthenticatingAuthority);
    }
    private function addAttributeStatement(DOMElement $vR)
    {
        if (!empty($this->attributes)) {
            goto E4;
        }
        return;
        E4:
        $PP = $vR->ownerDocument;
        $Qj = $PP->createElementNS("\165\x72\156\72\x6f\141\163\151\x73\x3a\x6e\141\155\x65\163\72\164\x63\x3a\123\101\x4d\114\x3a\x32\x2e\60\72\x61\163\x73\145\x72\164\151\x6f\x6e", "\x73\x61\x6d\x6c\x3a\101\x74\x74\162\151\x62\165\x74\x65\x53\164\141\x74\145\155\x65\156\164");
        $vR->appendChild($Qj);
        foreach ($this->attributes as $bX => $gl) {
            $oC = $PP->createElementNS("\165\x72\156\72\157\x61\x73\x69\163\72\156\x61\x6d\x65\163\72\x74\x63\72\123\x41\x4d\114\72\62\56\x30\72\141\x73\x73\145\x72\164\151\x6f\156", "\163\x61\x6d\154\72\101\x74\164\x72\151\142\165\164\x65");
            $Qj->appendChild($oC);
            $oC->setAttribute("\x4e\141\x6d\x65", $bX);
            if (!($this->nameFormat !== "\x75\x72\x6e\72\x6f\x61\x73\151\163\x3a\156\141\x6d\145\163\72\x74\x63\72\123\101\x4d\x4c\x3a\x32\56\x30\x3a\x61\x74\164\162\x6e\x61\x6d\x65\55\x66\x6f\x72\x6d\141\x74\x3a\x75\156\163\x70\x65\x63\151\146\x69\x65\144")) {
                goto LK;
            }
            $oC->setAttribute("\x4e\x61\x6d\145\106\157\x72\x6d\x61\164", $this->nameFormat);
            LK:
            foreach ($gl as $OP) {
                if (is_string($OP)) {
                    goto GF;
                }
                if (is_int($OP)) {
                    goto rT;
                }
                $Ve = null;
                goto wK;
                GF:
                $Ve = "\x78\163\x3a\x73\x74\x72\x69\156\x67";
                goto wK;
                rT:
                $Ve = "\x78\x73\x3a\x69\x6e\164\145\x67\145\162";
                wK:
                $xI = $PP->createElementNS("\x75\x72\x6e\x3a\x6f\141\x73\151\163\72\x6e\x61\x6d\145\163\72\x74\143\72\x53\101\x4d\x4c\x3a\x32\x2e\x30\x3a\141\163\x73\x65\162\x74\151\x6f\x6e", "\x73\x61\155\x6c\72\101\x74\164\162\151\x62\165\164\x65\126\x61\154\165\x65");
                $oC->appendChild($xI);
                if (!($Ve !== null)) {
                    goto z3;
                }
                $xI->setAttributeNS("\150\164\164\160\x3a\x2f\x2f\x77\167\167\x2e\x77\x33\x2e\x6f\162\147\x2f\62\x30\x30\61\57\x58\x4d\114\123\143\150\x65\155\141\55\x69\156\x73\x74\141\x6e\x63\145", "\170\163\151\72\x74\x79\x70\145", $Ve);
                z3:
                if (!is_null($OP)) {
                    goto wh;
                }
                $xI->setAttributeNS("\150\164\164\160\72\x2f\57\x77\167\167\x2e\x77\63\56\157\x72\147\x2f\x32\x30\60\x31\57\x58\x4d\x4c\123\x63\150\145\x6d\141\55\x69\156\163\164\141\156\143\145", "\x78\163\151\x3a\x6e\151\x6c", "\x74\x72\x75\145");
                wh:
                if ($OP instanceof DOMNodeList) {
                    goto MU;
                }
                $xI->appendChild($PP->createTextNode($OP));
                goto nA;
                MU:
                $tC = 0;
                Mc:
                if (!($tC < $OP->length)) {
                    goto wJ;
                }
                $kV = $PP->importNode($OP->item($tC), true);
                $xI->appendChild($kV);
                Gq:
                $tC++;
                goto Mc;
                wJ:
                nA:
                pk:
            }
            u6:
            wV:
        }
        Hn:
    }
    private function addEncryptedAttributeStatement(DOMElement $vR)
    {
        if (!($this->requiredEncAttributes == false)) {
            goto HL;
        }
        return;
        HL:
        $PP = $vR->ownerDocument;
        $Qj = $PP->createElementNS("\165\162\156\x3a\157\141\163\151\163\x3a\x6e\141\x6d\145\163\72\164\143\x3a\123\x41\115\114\72\62\56\x30\x3a\x61\163\163\145\162\164\x69\x6f\x6e", "\x73\141\x6d\x6c\x3a\101\x74\x74\x72\x69\142\x75\x74\145\x53\164\x61\x74\x65\155\x65\x6e\164");
        $vR->appendChild($Qj);
        foreach ($this->attributes as $bX => $gl) {
            $Sx = new DOMDocument();
            $oC = $Sx->createElementNS("\165\x72\156\72\x6f\141\163\x69\x73\72\x6e\x61\155\145\163\x3a\164\143\x3a\123\101\115\x4c\x3a\x32\x2e\x30\x3a\141\x73\163\x65\162\164\151\x6f\156", "\x73\x61\x6d\x6c\72\101\x74\x74\x72\151\142\165\x74\145");
            $oC->setAttribute("\x4e\141\x6d\145", $bX);
            $Sx->appendChild($oC);
            if (!($this->nameFormat !== "\x75\x72\x6e\72\x6f\x61\x73\151\x73\x3a\x6e\x61\155\145\x73\72\164\x63\72\x53\101\x4d\x4c\x3a\x32\56\60\x3a\x61\164\164\x72\156\141\155\145\x2d\146\x6f\x72\x6d\141\x74\72\165\156\x73\x70\145\x63\x69\x66\151\145\144")) {
                goto x4;
            }
            $oC->setAttribute("\x4e\x61\155\x65\x46\157\162\155\141\164", $this->nameFormat);
            x4:
            foreach ($gl as $OP) {
                if (is_string($OP)) {
                    goto JT;
                }
                if (is_int($OP)) {
                    goto u_;
                }
                $Ve = null;
                goto kG;
                JT:
                $Ve = "\170\x73\x3a\x73\164\x72\x69\x6e\x67";
                goto kG;
                u_:
                $Ve = "\x78\x73\x3a\151\x6e\x74\145\147\x65\x72";
                kG:
                $xI = $Sx->createElementNS("\165\162\156\72\157\141\x73\x69\163\x3a\x6e\x61\x6d\x65\163\72\x74\x63\x3a\123\101\115\114\72\x32\x2e\x30\72\141\x73\163\x65\162\x74\151\x6f\x6e", "\163\x61\155\x6c\72\101\164\164\x72\x69\142\165\x74\x65\126\x61\154\x75\145");
                $oC->appendChild($xI);
                if (!($Ve !== null)) {
                    goto AY;
                }
                $xI->setAttributeNS("\150\x74\164\x70\x3a\x2f\57\167\167\x77\x2e\x77\63\56\x6f\162\147\x2f\62\60\x30\61\x2f\130\115\114\123\x63\150\145\155\x61\55\x69\156\x73\164\x61\x6e\143\x65", "\170\163\x69\72\164\171\x70\145", $Ve);
                AY:
                if ($OP instanceof DOMNodeList) {
                    goto yT;
                }
                $xI->appendChild($Sx->createTextNode($OP));
                goto LC;
                yT:
                $tC = 0;
                V6:
                if (!($tC < $OP->length)) {
                    goto kC;
                }
                $kV = $Sx->importNode($OP->item($tC), true);
                $xI->appendChild($kV);
                uq:
                $tC++;
                goto V6;
                kC:
                LC:
                A4:
            }
            e0:
            $Yf = new XMLSecEnc();
            $Yf->setNode($Sx->documentElement);
            $Yf->type = "\x68\164\x74\160\72\x2f\57\x77\167\x77\x2e\167\x33\56\157\162\x67\57\62\60\x30\x31\x2f\60\x34\x2f\170\155\154\x65\156\x63\x23\x45\x6c\x65\x6d\x65\x6e\164";
            $Xr = new XMLSecurityKey(XMLSecurityKey::AES256_CBC);
            $Xr->generateSessionKey();
            $Yf->encryptKey($this->encryptionKey, $Xr);
            $KD = $Yf->encryptNode($Xr);
            $OC = $PP->createElementNS("\165\x72\x6e\72\157\x61\x73\151\163\x3a\x6e\141\x6d\x65\x73\x3a\x74\143\x3a\123\101\115\114\72\x32\56\60\72\x61\x73\x73\145\162\x74\x69\x6f\x6e", "\x73\141\155\x6c\72\x45\156\x63\x72\171\x70\x74\145\144\x41\164\x74\162\151\x62\x75\x74\145");
            $Qj->appendChild($OC);
            $Yz = $PP->importNode($KD, true);
            $OC->appendChild($Yz);
            ut:
        }
        zw:
    }
}
