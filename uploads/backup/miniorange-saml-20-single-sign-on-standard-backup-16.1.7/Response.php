<?php
/**
 * This file is a part of the miniorange-saml-20-single-sign-on plugin.
 *
 * @link https://plugins.miniorange.com/
 * @author miniOrange
 * @package miniorange-saml-20-single-sign-on
 */



require_once Mo_Saml_Plugin_Files::MO_SAML_ASSERTION;
class SAML2SPResponse
{
    private $assertions;
    private $destination;
    private $certificates;
    private $signatureData;
    public function __construct(DOMElement $aF = null, $ea)
    {
        $this->assertions = array();
        $this->certificates = array();
        if (!($aF === null)) {
            goto Osg;
        }
        return;
        Osg:
        $Ui = SAMLSPUtilities::validateElement($aF);
        if (!($Ui !== false)) {
            goto QrG;
        }
        $this->certificates = $Ui["\103\x65\162\x74\x69\x66\x69\143\x61\x74\145\163"];
        $this->signatureData = $Ui;
        QrG:
        if (!$aF->hasAttribute("\104\x65\163\x74\151\x6e\x61\164\151\157\x6e")) {
            goto G1a;
        }
        $this->destination = $aF->getAttribute("\x44\x65\x73\164\151\x6e\141\164\x69\x6f\x6e");
        G1a:
        $kV = $aF->firstChild;
        Gq0:
        if (!($kV !== null)) {
            goto IlQ;
        }
        if (!($kV->namespaceURI !== "\165\x72\x6e\x3a\x6f\x61\163\151\x73\72\156\x61\x6d\x65\163\x3a\x74\143\72\x53\x41\115\x4c\72\x32\56\60\72\141\163\x73\145\162\164\151\157\x6e")) {
            goto TK7;
        }
        goto aUA;
        TK7:
        if (!($kV->localName === "\101\x73\x73\145\162\x74\x69\x6f\x6e" || $kV->localName === "\x45\x6e\143\x72\x79\160\164\145\x64\x41\x73\163\145\162\164\x69\x6f\156")) {
            goto oRx;
        }
        $this->assertions[] = new SAML2SPAssertion($kV, $ea);
        oRx:
        aUA:
        $kV = $kV->nextSibling;
        goto Gq0;
        IlQ:
    }
    public function getAssertions()
    {
        return $this->assertions;
    }
    public function setAssertions(array $M2)
    {
        $this->assertions = $M2;
    }
    public function getDestination()
    {
        return $this->destination;
    }
    public function getCertificates()
    {
        return $this->certificates;
    }
    public function getSignatureData()
    {
        return $this->signatureData;
    }
}
