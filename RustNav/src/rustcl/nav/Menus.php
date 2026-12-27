<?php

declare(strict_types=1);

namespace rustcl\nav;

use pocketmine\player\Player;
use rustcl\nav\form\MenuForm;

final class Menus{
	public function __construct(private Network $network, private Icons $icons){}

	public function templates(Player $player) : void{
		$templates = $this->network->templates();
		$form = new MenuForm($this->network->picked("title") ?: "§6Template Selector", $templates === [] ? "§7No game modes are online right now." : "§6Where would you like to go? §fPick a game mode.");
		foreach($templates as $template){
			$name = $template["name"];
			$closed = $template["maintenance"];
			$info = $closed
				? "§7Maintenance"
				: "§7" . $template["players"] . " playing\n" . $template["servers"] . ($template["servers"] === 1 ? " server" : " servers");
			$form->button(($closed ? "§7" : "§6") . $name, $info, $template["icon"] !== "" ? $template["icon"] : $this->icons->mode($name), fn(Player $p) => $this->servers($p, $name));
		}
		$player->sendForm($form);
	}

	public function servers(Player $player, string $template) : void{
		if($this->network->isMaintenance($template) && !$player->hasPermission("rustbridge.maintenance.bypass")){
			$player->sendMessage(RustNav::PREFIX . "§6{$template} §fis in maintenance.");
			return;
		}
		$servers = $this->network->servers($template);
		$form = new MenuForm(str_replace("{mode}", $template, $this->network->picked("modeTitle") ?: "§6Server Selector"), $servers === [] ? "§7No {$template} servers are online right now." : "§6Which server? §fPick one to join.");
		$here = $this->network->currentServer();
		$serverIcon = $this->network->picked("server") ?: $this->icons->server();
		foreach($servers as $server){
			$name = $server["name"];
			// every subtitle starts with its own color, otherwise it would take the one of the title
			[$color, $state] = match(true){
				$name === $here => ["§6", "§6You are here"],
				$server["status"] === "FULL" => ["§7", "§7Full"],
				default => ["§f", "§7" . $server["players"] . "/" . $server["max"] . " playing"],
			};
			$form->button($color . $name, $state, $serverIcon, fn(Player $p) => $this->join($p, $name));
		}
		$form->button("§fBack", "§7All game modes", $this->network->picked("back") ?: $this->icons->back(), fn(Player $p) => $this->templates($p));
		$player->sendForm($form);
	}

	private function join(Player $player, string $server) : void{
		if($server === $this->network->currentServer()){
			$player->sendMessage(RustNav::PREFIX . "§fYou are already on §6{$server}§f.");
			return;
		}
		if(!$this->network->isOnline($server)){
			$player->sendMessage(RustNav::PREFIX . "§6{$server} §fis no longer online.");
			return;
		}
		if($this->network->isFull($server)){
			$player->sendMessage(RustNav::PREFIX . "§6{$server} §fis full.");
			return;
		}
		$player->sendMessage(RustNav::PREFIX . "§fSending you to §6{$server}§f...");
		if(!$this->network->transfer($player->getName(), $server)){
			$player->sendMessage(RustNav::PREFIX . "§7Could not move you to {$server}.");
		}
	}
}
