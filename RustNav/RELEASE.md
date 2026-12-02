# RustNav 1.0.0

The first release of RustNav, a server navigator for RustCL networks.

## Download

| File | What |
|---|---|
| `RustNav.phar` | PocketMine-MP 5 plugin |

## Features

- **Navigator compass** in the middle hotbar slot. Players get it when they join and when they respawn. It can't be
  dropped, moved to another slot or lost on death.
- **Game mode menu.** Lists every PocketMine template of the cloud with how many servers are online and how many
  players are on them. Proxy templates are left out.
- **Server menu.** Lists every online server of the chosen game mode with its players. Full servers and the server
  you are on are marked. **Back** returns to the game modes.
- **Moving players.** Behind WaterdogPE the cloud moves the player through the proxy; without a proxy the server
  transfers them directly.
- **Maintenance.** Templates in maintenance are marked and can't be opened, except with
  `rustbridge.maintenance.bypass`.
- RustCL theme: orange, white and gray.

## Requirements

- RustCL 1.0.4 or newer, with RustBridge on the server (RustCL installs it by itself)
- PocketMine-MP 5 (tested against Axolotl-PM 5.51.2)

## Install

Put `RustNav.phar` in `templates/<template>/plugins/`, or upload it with the template's **Files** button in the web
panel. Servers of that template load it on their next start.
