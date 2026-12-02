<?php

declare(strict_types=1);

namespace rustcl\nav;

use pocketmine\player\Player;
use rustcl\nav\form\MenuForm;

final class Menus{
	public function __construct(private Network $network){}

	public function templates(Player $player) : void{
		$templates = $this->network->templates();
		$form = new MenuForm("§6§lServer Navigator", $templates === [] ? "§7No game modes are online right now." : "§fPick a game mode.");
		foreach($templates as $template){
			$name = $template["name"];
			$info = $template["maintenance"]
				? "§8Maintenance"
				: "§7" . $template["servers"] . " " . ($template["servers"] === 1 ? "server" : "servers") . " §8· §7" . $template["players"] . " playing";
			$form->button("§6§l{$name}\n§r{$info}", fn(Player $p) => $this->servers($p, $name));
		}
		$player->sendForm($form);
	}

	public function servers(Player $player, string $template) : void{
		if($this->network->isMaintenance($template) && !$player->hasPermission("rustbridge.maintenance.bypass")){
			$player->sendMessage(RustNav::PREFIX . "§7{$template} §fis in maintenance.");
			return;
		}
		$servers = $this->network->servers($template);
		$form = new MenuForm("§6§l{$template}", $servers === [] ? "§7No {$template} servers are online right now." : "§fPick a server to join.");
		$here = $this->network->currentServer();
		foreach($servers as $server){
			$name = $server["name"];
			$state = match(true){
				$name === $here => "§6You are here",
				$server["status"] === "FULL" => "§8Full",
				default => "§7" . $server["players"] . "/" . $server["max"] . " playing",
			};
			$form->button("§f§l{$name}\n§r{$state}", fn(Player $p) => $this->join($p, $name));
		}
		$form->button("§8« Back", fn(Player $p) => $this->templates($p));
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
