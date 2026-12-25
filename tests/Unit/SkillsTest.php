<?php declare(strict_types=1);

use Model\Skills;
use PHPUnit\Framework\TestCase;

final class SkillsTest extends TestCase
{
	public function testThereAreSixSkills(): void
	{
		$this->assertCount(6, Skills::skills());
	}

	public function testEverySkillHasNameAndInfluence(): void
	{
		foreach (Skills::skills() as $id => $skill) {
			$this->assertNotEmpty($skill['name'], "skill $id name");
			$this->assertIsArray(($skill['influence'])(1), "skill $id influence");
		}
	}

	public function testPointsAreSpentOnAKnownSkillWithinWhatThePlayerHas(): void
	{
		$skills = Skills::process(null);
		$this->assertTrue(Skills::can_add_points($skills, 1, 3, 3));
		$this->assertFalse(Skills::can_add_points($skills, 1, 4, 3));
		$this->assertFalse(Skills::can_add_points($skills, 1, 0, 3));
		$this->assertFalse(Skills::can_add_points($skills, 1, -5, 3));
		$this->assertFalse(Skills::can_add_points($skills, 99, 1, 3));
	}
}
