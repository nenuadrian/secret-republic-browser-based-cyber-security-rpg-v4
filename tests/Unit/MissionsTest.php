<?php declare(strict_types=1);

use Model\Missions;
use PHPUnit\Framework\TestCase;

final class MissionsTest extends TestCase
{
	public function testDurationIsInMinutes(): void
	{
		$this->assertSame('01:40:00', Missions::duration_text(100));
		$this->assertSame('00:01:00', Missions::duration_text('1'));
		$this->assertSame('30:00:00', Missions::duration_text(1800));
	}

	public function testSkillsShortenATask(): void
	{
		$this->assertSame(92, Missions::task_duration(100, 8));
		$this->assertSame(5, Missions::task_duration(100, 120));
		$this->assertSame(2, Missions::task_duration(2, 50));
	}

	public function testSkillsDoNotCrackTheUncrackable(): void
	{
		$this->assertSame(Missions::UNCRACKABLE, Missions::task_duration(Missions::UNCRACKABLE, 100));
	}

	public function testEverySkillInfluencesAKnownCommand(): void
	{
		$influences = array_keys(Model\Skills::influence_total(null));
		$this->assertSame(array(), array_diff($influences, array_keys(Missions::commands())));
	}
}
