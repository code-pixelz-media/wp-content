<?php
/**
 * This file is a part of the miniorange-saml-20-single-sign-on plugin.
 *
 * @link https://plugins.miniorange.com/
 * @author miniOrange
 * @package miniorange-saml-20-single-sign-on
 */



require_once Mo_Saml_Plugin_Files::MO_SAML_UTILITIES;
class IDPMetadataReader
{
    private $identityProviders;
    private $serviceProviders;
    public function __construct(DOMNode $aF = null)
    {
        $this->identityProviders = array();
        $this->serviceProviders = array();
        $zE = SAMLSPUtilities::xpQuery($aF, "\56\57\x73\141\x6d\x6c\137\x6d\145\164\141\144\141\x74\x61\x3a\x45\x6e\164\x69\x74\171\x44\145\163\143\162\x69\x70\x74\x6f\162");
        foreach ($zE as $UV) {
            $cd = SAMLSPUtilities::xpQuery($UV, "\56\x2f\163\141\155\154\137\155\x65\x74\x61\144\x61\x74\141\x3a\x49\x44\x50\x53\123\117\104\x65\x73\143\162\x69\160\164\157\x72");
            if (!(isset($cd) && !empty($cd))) {
                goto wR;
            }
            array_push($this->identityProviders, new IdentityProviders($UV));
            wR:
            kr:
        }
        Vv:
    }
    public function getIdentityProviders()
    {
        return $this->identityProviders;
    }
    public function getServiceProviders()
    {
        return $this->serviceProviders;
    }
}
class IdentityProviders
{
    private $idpName;
    private $entityID;
    private $loginDetails;
    private $logoutDetails;
    private $signingCertificate;
    private $encryptionCertificate;
    private $signedRequest;
    private $nameIDFormat;
    public function __construct(DOMElement $aF = null)
    {
        $this->idpName = '';
        $this->nameIDFormat = '';
        $this->loginDetails = array();
        $this->logoutDetails = array();
        $this->signingCertificate = array();
        $this->encryptionCertificate = array();
        if (!$aF->hasAttribute("\x65\156\x74\x69\164\x79\x49\x44")) {
            goto Ee;
        }
        $this->entityID = $aF->getAttribute("\145\x6e\x74\151\x74\x79\111\104");
        Ee:
        if (!$aF->hasAttribute("\127\x61\x6e\x74\101\x75\x74\x68\x6e\122\x65\161\165\x65\163\164\x73\123\151\147\156\x65\x64")) {
            goto rI;
        }
        $this->signedRequest = $aF->getAttribute("\127\141\x6e\164\x41\x75\164\150\156\122\145\161\165\145\x73\164\x73\123\x69\x67\156\x65\144");
        rI:
        $cd = SAMLSPUtilities::xpQuery($aF, "\56\x2f\163\141\x6d\154\137\155\145\x74\x61\x64\141\164\x61\x3a\x49\104\120\x53\123\117\x44\145\x73\x63\162\151\160\x74\157\x72");
        if (count($cd) > 1) {
            goto z8;
        }
        if (empty($cd)) {
            goto WA;
        }
        goto Sw;
        z8:
        throw new Exception("\x4d\x6f\162\x65\40\x74\x68\141\x6e\x20\x6f\156\x65\x20\74\x49\x44\120\123\x53\117\104\145\x73\x63\x72\151\x70\x74\157\x72\76\40\x69\156\40\x3c\x45\156\x74\x69\164\171\104\145\163\x63\x72\151\x70\164\x6f\x72\x3e\x2e");
        goto Sw;
        WA:
        throw new Exception("\x4d\x69\x73\x73\x69\156\147\x20\x72\x65\x71\x75\x69\x72\x65\x64\x20\74\111\104\x50\x53\123\x4f\104\145\x73\143\162\x69\160\164\157\162\x3e\40\151\x6e\x20\x3c\105\156\164\x69\x74\x79\x44\x65\x73\x63\162\151\x70\x74\157\x72\x3e\x2e");
        Sw:
        $rR = $cd[0];
        $UM = SAMLSPUtilities::xpQuery($aF, "\56\57\163\141\155\154\137\x6d\145\164\141\x64\141\164\x61\x3a\105\x78\x74\x65\156\x73\151\x6f\156\163");
        if (!$UM) {
            goto vL;
        }
        $this->parseInfo($rR);
        vL:
        $this->parseSSOService($rR);
        $this->parseSLOService($rR);
        $this->parsex509Certificate($rR);
    }
    private function parseInfo($aF)
    {
        $iL = SAMLSPUtilities::xpQuery($aF, "\56\x2f\x6d\x64\165\151\x3a\x55\111\111\156\146\157\x2f\x6d\144\165\151\72\x44\151\163\160\x6c\141\x79\116\141\155\145");
        foreach ($iL as $bX) {
            if (!($bX->hasAttribute("\170\155\154\x3a\x6c\141\x6e\147") && $bX->getAttribute("\170\x6d\154\72\x6c\x61\x6e\147") == "\x65\156")) {
                goto N6;
            }
            $this->idpName = $bX->textContent;
            N6:
            Fa:
        }
        Bv:
    }
    private function parseSSOService($aF)
    {
        $X0 = SAMLSPUtilities::xpQuery($aF, "\56\57\163\x61\x6d\154\137\155\145\164\141\x64\x61\164\x61\x3a\123\151\156\x67\154\145\123\151\x67\x6e\x4f\x6e\x53\x65\162\166\x69\x63\x65");
        foreach ($X0 as $u9) {
            $Gq = str_replace("\165\162\156\72\157\x61\163\151\x73\x3a\156\x61\155\x65\163\72\164\x63\x3a\123\101\115\x4c\72\62\56\60\x3a\142\151\x6e\144\x69\156\147\163\72", '', $u9->getAttribute("\102\151\x6e\144\x69\156\x67"));
            $this->loginDetails = array_merge($this->loginDetails, array($Gq => $u9->getAttribute("\x4c\157\x63\141\x74\x69\x6f\156")));
            i2:
        }
        VT:
    }
    private function parseSLOService($aF)
    {
        $NZ = SAMLSPUtilities::xpQuery($aF, "\56\x2f\x73\x61\155\154\137\x6d\x65\x74\141\144\141\164\x61\72\x53\x69\x6e\x67\154\145\x4c\157\147\x6f\165\164\x53\145\x72\166\x69\x63\145");
        if (!empty($NZ)) {
            goto RW;
        }
        $this->logoutDetails = array("\x48\x54\124\x50\x2d\122\145\144\151\x72\145\x63\x74" => '');
        goto iM;
        RW:
        foreach ($NZ as $R2) {
            $Gq = str_replace("\x75\x72\x6e\72\157\x61\163\x69\x73\72\156\141\x6d\145\163\x3a\x74\143\72\x53\101\115\114\x3a\62\x2e\x30\72\142\x69\156\x64\151\156\147\163\x3a", '', $R2->getAttribute("\x42\x69\x6e\x64\x69\156\147"));
            $this->logoutDetails = array_merge($this->logoutDetails, array($Gq => $R2->getAttribute("\114\157\x63\141\x74\x69\157\x6e")));
            fI:
        }
        Ez:
        iM:
    }
    private function parsex509Certificate($aF)
    {
        foreach (SAMLSPUtilities::xpQuery($aF, "\56\57\x73\x61\155\x6c\x5f\x6d\x65\x74\141\x64\141\x74\x61\72\113\145\171\104\145\x73\x63\x72\151\x70\x74\x6f\162") as $q1) {
            if ($q1->hasAttribute("\165\x73\145")) {
                goto t9;
            }
            $this->parseSigningCertificate($q1);
            goto ep;
            t9:
            if ($q1->getAttribute("\165\x73\145") == "\145\156\x63\x72\x79\x70\x74\x69\x6f\x6e") {
                goto Gb;
            }
            $this->parseSigningCertificate($q1);
            goto Z8;
            Gb:
            $this->parseEncryptionCertificate($q1);
            Z8:
            ep:
            dn:
        }
        Ys:
    }
    private function parseSigningCertificate($aF)
    {
        $J2 = SAMLSPUtilities::xpQuery($aF, "\56\x2f\x64\163\x3a\113\145\171\111\x6e\146\157\57\x64\163\72\x58\x35\60\x39\104\141\x74\141\57\x64\x73\72\x58\x35\60\71\103\145\x72\x74\x69\x66\x69\143\141\x74\145");
        $e7 = trim($J2[0]->textContent);
        $e7 = str_replace(array("\15", "\xa", "\11", "\x20"), '', $e7);
        if (empty($J2)) {
            goto kp;
        }
        array_push($this->signingCertificate, SAMLSPUtilities::sanitize_certificate($e7));
        kp:
    }
    private function parseEncryptionCertificate($aF)
    {
        $J2 = SAMLSPUtilities::xpQuery($aF, "\x2e\x2f\144\x73\72\113\145\x79\111\x6e\146\157\x2f\x64\163\72\x58\65\x30\x39\104\x61\x74\x61\x2f\144\163\72\130\x35\60\x39\x43\x65\162\x74\x69\146\151\x63\141\x74\x65");
        $e7 = trim($J2[0]->textContent);
        $e7 = str_replace(array("\15", "\12", "\x9", "\x20"), '', $e7);
        if (empty($J2)) {
            goto yl;
        }
        array_push($this->encryptionCertificate, $e7);
        yl:
    }
    public function getIdpName()
    {
        return $this->idpName;
    }
    public function getEntityID()
    {
        return $this->entityID;
    }
    public function getLoginURL($Gq)
    {
        return $this->loginDetails[$Gq];
    }
    public function getLogoutURL($Gq)
    {
        return $this->logoutDetails[$Gq];
    }
    public function getLoginDetails()
    {
        return $this->loginDetails;
    }
    public function getLogoutDetails()
    {
        return $this->logoutDetails;
    }
    public function getSigningCertificate()
    {
        return $this->signingCertificate;
    }
    public function getEncryptionCertificate()
    {
        return $this->encryptionCertificate[0];
    }
    public function isRequestSigned()
    {
        return $this->signedRequest;
    }
}
