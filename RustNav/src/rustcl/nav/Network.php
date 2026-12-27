<?php

declare(strict_types=1);

namespace rustcl\nav;

use rustcl\bridge\RustBridge;

final class Network{
	public function __construct(private RustBridge $bridge){}

	public function currentServer() : string{
		return $this->bridge->getServerName();
	}

	public function templates() : array{
		$out = [];
		foreach($this->bridge->templates as $name => $template){
			if(strtolower((string) ($template["templateType"] ?? "server")) !== "server"){
				continue;
			}
			$servers = $this->servers((string) $name);
			$out[] = [
				"name" => (string) $name,
				"maintenance" => ($template["maintenance"] ?? false) === true,
				// picked in the web panel (RustCL 1.0.9 and newer), empty when nothing was picked
				"icon" => is_string($template["icon"] ?? null) ? $template["icon"] : "",
				"servers" => count($servers),
				"players" => array_sum(array_column($servers, "players")),
			];
		}
		usort($out, fn(array $a, array $b) => strcasecmp($a["name"], $b["name"]));
		return $out;
	}

	/**
	 * What the web panel sets for the whole menu, empty when nothing was set: the icons "server" and "back"
	 * (RustCL 1.0.10 and newer), the titles "title" and "modeTitle" (1.0.11 and newer).
	 */
	public function picked(string $key) : string{
		$value = $this->bridge->templates[$this->bridge->getTemplateName()]["navigator"][$key] ?? null;
		return is_string($value) ? $value : "";
	}

	public function isMaintenance(string $template) : bool{
		return ($this->bridge->templates[$template]["maintenance"] ?? false) === true;
	}

	public function servers(string $template) : array{
		$out = [];
		foreach($this->bridge->onlineServers($template, true) as $name){
			$server = $this->bridge->servers[$name] ?? [];
			$out[] = [
				"name" => $name,
				"players" => $this->bridge->playerCount($name),
				"max" => (int) ($server["maxPlayers"] ?? 0),
				"status" => (string) ($server["serverStatus"] ?? "ONLINE"),
			];
		}
		return $out;
	}

	public function isOnline(string $server) : bool{
		$status = $this->bridge->servers[$server]["serverStatus"] ?? "";
		return $status === "ONLINE" || $status === "FULL";
	}

	public function isFull(string $server) : bool{
		return ($this->bridge->servers[$server]["serverStatus"] ?? "") === "FULL";
	}

	public function transfer(string $player, string $server) : bool{
		return $this->bridge->transfer($player, $server);
	}
}
