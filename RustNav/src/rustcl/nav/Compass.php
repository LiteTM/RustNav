<?php

declare(strict_types=1);

namespace rustcl\nav;

use pocketmine\item\Item;
use pocketmine\item\VanillaItems;
use pocketmine\player\Player;

final class Compass{
	public const SLOT = 4;
	private const TAG = "rustnav";

	public static function create() : Item{
		$item = VanillaItems::COMPASS()
			->setCustomName("§r§6§lNavigator §r§7(Use)")
			->setLore(["§r§fPick a game mode", "§r§7and join a server"]);
		$item->getNamedTag()->setByte(self::TAG, 1);
		return $item;
	}

	public static function is(Item $item) : bool{
		return $item->getNamedTag()->getTag(self::TAG) !== null;
	}

	public static function give(Player $player) : void{
		if(!$player->hasPermission("rustnav.use")){
			return;
		}
		$inventory = $player->getInventory();
		foreach($inventory->getContents() as $slot => $item){
			if(self::is($item)){
				$inventory->clear($slot);
			}
		}
		$inventory->setItem(self::SLOT, self::create());
	}
}
