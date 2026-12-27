<?php

declare(strict_types=1);

namespace rustcl\nav;

use pocketmine\plugin\PluginBase;
use rustcl\bridge\RustBridge;

final class RustNav extends PluginBase{
	public const PREFIX = "§8[§6RustNav§8] §r";

	protected function onEnable() : void{
		$bridge = class_exists(RustBridge::class) ? RustBridge::getInstance() : null;
		if($bridge === null || $bridge->getServerName() === ""){
			$this->getLogger()->warning("RustNav only works on servers started by RustCL with RustBridge, disabling.");
			$this->getServer()->getPluginManager()->disablePlugin($this);
			return;
		}
		$network = new Network($bridge);
		$this->getServer()->getPluginManager()->registerEvents(new NavListener(new Menus($network, new Icons($this->getConfig()->get("icons", [])))), $this);
	}
}
