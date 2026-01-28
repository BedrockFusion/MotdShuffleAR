<?php

/**
 * ____           _                _    ______         _
 * |  _ \         | |              | |  |  ____|       (_)
 * | |_) | ___  __| |_ __ ___   ___| | _| |__ _   _ ___ _  ___  _ __
 * |  _ < / _ \/ _` | '__/ _ \ / __| |/ /  __| | | / __| |/ _ \| '_ \
 * | |_) |  __/ (_| | | | (_) | (__|   <| |  | |_| \__ \ | (_) | | | |
 * |____/ \___|\__,_|_|  \___/ \___|_|\_\_|   \__,_|___/_|\___/|_| |_|
 */

declare(strict_types=1);

namespace bedrockfusion\motdshuffle;

use aquarelay\plugin\Plugin;

final class Loader extends Plugin
{
	private static ?self $instance;

	private array $motdMessages = [];

	public static function getInstance(): Loader
	{
		return self::$instance;
	}

	public function getMotdMessages(): array
	{
		return $this->motdMessages;
	}

	public function onLoad(): void
	{
		self::$instance = $this;
		$this->saveResource( "config.yml");
	}

	public function onEnable(): void
	{
		$this->motdMessages = $this->getConfig()->getNested("settings.messages", []);
		$time = $this->getConfig()->getNested("settings.delay", 30);
		$this->getScheduler()->scheduleRepeating(new MotdTask(), $time * 20);
	}

	public function formattedMessage(string $message): string
	{
		$prefix = $this->getConfig()->getNested("settings.prefix", "&8[&6&lMOTDShuffle&8]&r ");
		return str_replace(["{PREFIX}", "&"], [$prefix, "§"], $message);
	}

	public function onDisable(): void
	{
		self::$instance = null;
	}
}
