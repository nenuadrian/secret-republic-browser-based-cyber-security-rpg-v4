<?php declare(strict_types=1);

use Model\Quests;
use PHPUnit\Framework\TestCase;

final class QuestsTest extends TestCase
{
	private function available(int $type, ?int $times, ?int $lastDone): bool
	{
		return Quests::available(array('type' => $type, 'times' => $times, 'last_done' => $lastDone));
	}

	public function testNormalMissionsArePlayedOnce(): void
	{
		$this->assertTrue($this->available(1, null, null));
		$this->assertFalse($this->available(1, 1, time()));
	}

	public function testDailyMissionsOpenAgainAfterADay(): void
	{
		$this->assertTrue($this->available(2, null, null));
		$this->assertFalse($this->available(2, 1, time() - 3600));
		$this->assertTrue($this->available(2, 1, time() - 25 * 3600));
	}

	public function testRepeatableMissionsStayOpen(): void
	{
		$this->assertTrue($this->available(3, 4, time()));
	}

	public function testRepeatableMissionsRewardTheFirstTime(): void
	{
		$this->assertTrue(Quests::rewarded(3, true));
		$this->assertFalse(Quests::rewarded(3, false));
		$this->assertTrue(Quests::rewarded(2, false));
	}
}
