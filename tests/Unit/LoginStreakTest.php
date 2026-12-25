<?php declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/fuel/packages/hacker/classes/hacker.php';

use Hacker\Hacker;
use PHPUnit\Framework\TestCase;

final class LoginStreakTest extends TestCase
{
	public function testALoginTheDayAfterAddsADay(): void
	{
		$this->assertSame(5, Hacker::login_streak('2026-12-24', '2026-12-24', 4));
	}

	public function testAMissedDayStartsAgain(): void
	{
		$this->assertSame(1, Hacker::login_streak('2026-12-23', '2026-12-24', 4));
	}
}
