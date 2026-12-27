<?php

declare(strict_types=1);

namespace rustcl\nav;

use pocketmine\event\block\BlockBreakEvent;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\event\inventory\InventoryTransactionEvent;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerDeathEvent;
use pocketmine\event\player\PlayerDropItemEvent;
use pocketmine\event\player\PlayerItemUseEvent;
use pocketmine\event\player\PlayerJoinEvent;
use pocketmine\event\player\PlayerRespawnEvent;
use pocketmine\item\Item;
use pocketmine\player\Player;

final class NavListener implements Listener{
	public function __construct(private Menus $menus){}

	public function onJoin(PlayerJoinEvent $event) : void{
		Compass::give($event->getPlayer());
	}

	public function onRespawn(PlayerRespawnEvent $event) : void{
		Compass::give($event->getPlayer());
	}

	public function onUse(PlayerItemUseEvent $event) : void{
		if(Compass::is($event->getItem())){
			$event->cancel();
			$this->menus->templates($event->getPlayer());
		}
	}

	public function onDrop(PlayerDropItemEvent $event) : void{
		if(Compass::is($event->getItem())){
			$event->cancel();
		}
	}

	public function onTransaction(InventoryTransactionEvent $event) : void{
		foreach($event->getTransaction()->getActions() as $action){
			if(Compass::is($action->getSourceItem()) || Compass::is($action->getTargetItem())){
				$event->cancel();
				return;
			}
		}
	}

	public function onBreak(BlockBreakEvent $event) : void{
		$event->cancel();
	}

	public function onDamage(EntityDamageEvent $event) : void{
		if($event->getEntity() instanceof Player){
			$event->cancel();
		}
	}

	public function onDeath(PlayerDeathEvent $event) : void{
		$event->setDrops(array_values(array_filter($event->getDrops(), fn(Item $item) => !Compass::is($item))));
	}
}
