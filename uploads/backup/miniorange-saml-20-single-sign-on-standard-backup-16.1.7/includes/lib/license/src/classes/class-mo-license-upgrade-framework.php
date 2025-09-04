<?php
/**
 * This file is a part of the miniorange-saml-20-single-sign-on plugin.
 *
 * @link https://plugins.miniorange.com/
 * @author miniOrange
 * @package miniorange-saml-20-single-sign-on
 */



namespace MOSAML\LicenseLibrary\Classes;

use MOSAML\LicenseLibrary\Handlers\Mo_License_Upgrade_Framework_Handler;
use MOSAML\LicenseLibrary\Utils\Mo_License_Upgrade_Framework_Utility;
if (defined("\101\x42\123\120\x41\x54\110")) {
    goto Sl;
}
exit;
Sl:
class Mo_License_Upgrade_Framework
{
    private $license_type;
    private $license_plan_name;
    private $current_version;
    private $update_path;
    private $plugin_slug;
    private $slug;
    private $plugin_file;
    private $file_path;
    private $plan_name;
    private $handler;
    private $utils;
    public function __construct($kC = array())
    {
        $this->license_type = $kC["\154\151\143\x65\x6e\163\x65\137\x74\171\160\145"];
        $this->license_plan_name = $kC["\x6c\151\x63\145\156\163\x65\x5f\x70\x6c\x61\x6e\137\x6e\x61\155\x65"];
        $this->current_version = $kC["\160\154\x75\147\x69\x6e\137\143\165\162\x72\145\x6e\164\137\x76\145\x72\163\x69\x6f\156"];
        $this->update_path = Mo_License_Constants::HOSTNAME . $kC["\x70\154\x75\147\151\156\137\x72\145\x6d\157\x74\145\137\160\141\164\x68"];
        $this->plugin_slug = $kC["\x70\x6c\165\147\x69\x6e\x5f\163\154\x75\x67"];
        list($FY, $vk) = explode("\57", $kC["\x70\x6c\x75\147\151\156\x5f\163\154\165\147"]);
        $this->slug = $FY;
        $this->plugin_file = $vk;
        $this->file_path = $kC["\x66\x69\154\145\x5f\160\141\164\150"];
        $this->plan_name = $kC["\x70\154\141\156\x5f\156\141\x6d\145"];
        $this->handler = new Mo_License_Upgrade_Framework_Handler($this);
        $this->utils = new Mo_License_Upgrade_Framework_Utility();
        add_filter("\160\x72\x65\x5f\x73\x65\164\x5f\x73\x69\164\145\137\x74\162\141\x6e\163\x69\145\156\164\137\165\160\144\x61\164\145\137\160\154\x75\147\x69\156\x73", array(&$this, "\155\157\x5f\x63\x68\x65\143\x6b\x5f\165\160\144\x61\x74\145"));
        add_filter("\160\x6c\165\x67\151\x6e\x73\137\x61\x70\151", array(&$this, "\x6d\x6f\x5f\x63\x68\145\143\153\x5f\x69\156\146\157"), 10, 3);
    }
    public function get_license_type()
    {
        return $this->license_type;
    }
    public function get_license_plan_name()
    {
        return $this->license_plan_name;
    }
    public function get_current_version()
    {
        return $this->current_version;
    }
    public function get_update_path()
    {
        return $this->update_path;
    }
    public function get_plugin_slug()
    {
        return $this->plugin_slug;
    }
    public function get_slug()
    {
        return $this->slug;
    }
    public function get_plugin_file()
    {
        return $this->plugin_file;
    }
    public function get_file_path()
    {
        return $this->file_path;
    }
    public function get_plan_name()
    {
        return $this->plan_name;
    }
    public function mo_check_update($ww)
    {
        return $this->handler->check_update($ww);
    }
    public function mo_check_info($h6, $Hf, $dz)
    {
        return $this->handler->check_info($h6, $Hf, $dz);
    }
    public function get_remote()
    {
        return $this->utils->get_remote($this);
    }
    public function get_auth_token()
    {
        return $this->utils->get_auth_token();
    }
    public function mo_create_backup_dir()
    {
        $this->utils->create_backup_dir($this);
    }
    public function mo_plugin_update_message($z2, $Yv)
    {
        $this->handler->plugin_update_message($z2, $Yv);
    }
    public function mo_dismiss_notice()
    {
        $this->handler->dismiss_notice();
    }
}
