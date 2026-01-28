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

use aquarelay\ProxyServer;
use aquarelay\task\Task;

final class MotdTask extends Task
{
	public function onRun(): void
	{
		$messages = Loader::getInstance()->getMotdMessages();
		$this->changeMotd($messages);
	}

	private function changeMotd(array $messages): void
	{
		if (empty($messages)) return;
		$rand = array_rand($messages);
		$motd = Loader::getInstance()->formattedMessage($messages[$rand]);
		ProxyServer::getInstance()->getConfig()->getGameSettings()->setMotd($motd);
	}
}
