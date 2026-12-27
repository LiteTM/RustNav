<?php

declare(strict_types=1);

namespace rustcl\nav;

use function is_array;
use function is_scalar;
use function strtolower;

/** Button icons from config.yml. Icons picked in the web panel come before these. */
final class Icons{
	private array $modes = [];
	private array $icons;

	public function __construct(mixed $config){
		$this->icons = is_array($config) ? $config : [];
		$modes = $this->icons["modes"] ?? [];
		foreach(is_array($modes) ? $modes : [] as $name => $icon){
			if(is_scalar($icon)){
				$this->modes[strtolower((string) $name)] = (string) $icon;
			}
		}
	}

	public function mode(string $name) : string{
		return $this->modes[strtolower($name)] ?? $this->icon("mode", "textures/items/nether_star");
	}

	public function server() : string{
		return $this->icon("server", "textures/items/blaze_powder");
	}

	public function back() : string{
		return $this->icon("back", "textures/items/arrow");
	}

	private function icon(string $key, string $default) : string{
		$icon = $this->icons[$key] ?? $default;
		return is_scalar($icon) ? (string) $icon : $default;
	}
}
