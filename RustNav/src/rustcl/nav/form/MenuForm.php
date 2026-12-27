<?php

declare(strict_types=1);

namespace rustcl\nav\form;

use pocketmine\form\Form;
use pocketmine\form\FormValidationException;
use pocketmine\player\Player;

final class MenuForm implements Form{
	private array $buttons = [];

	public function __construct(private string $title, private string $text = ""){}

	/** @param string $icon texture path or URL, empty for none */
	public function button(string $title, string $subtitle, string $icon, \Closure $then) : self{
		$button = ["text" => ButtonText::of($title, $subtitle)];
		if($icon !== ""){
			$button["image"] = ["type" => preg_match('#^https?://#i', $icon) === 1 ? "url" : "path", "data" => $icon];
		}
		$this->buttons[] = [$button, $then];
		return $this;
	}

	public function jsonSerialize() : array{
		return [
			"type" => "form",
			"title" => $this->title,
			"content" => $this->text,
			"buttons" => array_map(fn(array $b) => $b[0], $this->buttons),
		];
	}

	public function handleResponse(Player $player, $data) : void{
		if($data === null){
			return;
		}
		if(!is_int($data) || !isset($this->buttons[$data])){
			throw new FormValidationException("Unknown button " . var_export($data, true));
		}
		($this->buttons[$data][1])($player);
	}
}
