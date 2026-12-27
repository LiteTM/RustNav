<div align="center">

# - RustNav for RustCL -







[![PHP](https://img.shields.io/badge/PHP-8-ff8700?logo=php&logoColor=white)](https://www.php.net/)
[![PocketMine-MP](https://img.shields.io/badge/PocketMine--MP-5-ff8700)](https://github.com/pmmp/PocketMine-MP)
[![Requires](https://img.shields.io/badge/requires-RustBridge-ff8700)](#requirements)


</div>

RustNav is a **server navigator for [RustCL](https://github.com/LiteTM/RustCL)** networks. Players get a compass in
the middle of their hotbar. It opens a menu with every game mode on the network, and each game mode opens a list of
its servers. One tap moves the player there, through the proxy when there is one.

- **Compass** in the middle hotbar slot, given on join and respawn. It can't be dropped, moved or lost on death.
- **Game modes**: every PocketMine template of the cloud, with its number of servers and players
- **Servers**: every online server of the chosen template, with players, full servers and the one you are on
- **Live**: the lists come from the cloud, so new servers show up as soon as RustCL starts them
- **Protected lobby**: players can't break blocks and take no damage
- **Maintenance**: templates in maintenance are marked and closed, except for players with `rustbridge.maintenance.bypass`

## Requirements

RustNav only runs on servers started by RustCL. It reads the cloud's servers, templates and players from
**RustBridge** (or RustBridgeLBF), which RustCL installs on every server by itself. Without it, RustNav turns
itself off.

## Install

Put `RustNav.phar` in the `plugins/` folder of a template:

```
templates/Lobby/plugins/RustNav.phar
```

Every server of that template gets it on its next start. You can also upload it with the template's **Files**
button in the web panel.

## Build

```
php -d phar.readonly=0 -r '$p = new Phar("RustNav.phar"); $p->buildFromDirectory("."); $p->setStub("<?php __HALT_COMPILER();");'
```

Run it in a folder that holds only `plugin.yml`, `resources/` and `src/`.

## Titles

With RustCL 1.0.11 or newer, the **Navigator** page of the web panel also sets the name and color of the main menu and
of the server list in a game mode, where `{mode}` stands for the name of the game mode. Without titles of your own, they
are "Template Selector" and "Server Selector" in gold.

## Icons

With RustCL 1.0.10 or newer, open **Navigator** in the web panel, click a game mode, the server buttons or the Back
button, and pick one of the game's own textures. Players see the new icon the next time they open the menu, without a
restart. RustCL 1.0.9 can do this for game modes only.

Buttons without a picked icon use the config file:

`plugin_data/RustNav/config.yml` sets the icon of each game mode, of servers and of the back button: a texture path or
an `https://` link, or `""` for none. The button layout is made for the HVUI resource pack.

## Permissions

| Permission | Default | What |
|---|---|---|
| `rustnav.use` | everyone | Get the navigator compass and use it |
| `rustbridge.maintenance.bypass` | op | Open the servers of a template in maintenance |

## Files

| Path | What |
|---|---|
| `src/rustcl/nav/RustNav.php` | Main class, checks for RustBridge and registers the listener |
| `src/rustcl/nav/Network.php` | Reads templates and servers from RustBridge and moves players |
| `src/rustcl/nav/Menus.php` | Game mode and server menus |
| `src/rustcl/nav/Compass.php` | The navigator item |
| `src/rustcl/nav/NavListener.php` | Gives the compass, opens the menu, keeps the compass in place |
| `src/rustcl/nav/Icons.php` | Button icons from `config.yml` |
| `src/rustcl/nav/form/MenuForm.php` | Button form |
| `src/rustcl/nav/form/ButtonText.php` | Fits button text to the HVUI pack |
