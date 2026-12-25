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

	public function testARequiredProgramRunsOnTheServiceItNames(): void
	{
		$mission = array(
			'users' => array(7 => array('service_id' => '3')),
			'entities' => array(1 => array('user_id' => '7', 'running' => true), 2 => array('user_id' => '7')),
		);
		$this->assertTrue(Missions::requirement_running($mission, array('1')));
		$this->assertTrue(Missions::requirement_running($mission, array('1', '3')));
		$this->assertFalse(Missions::requirement_running($mission, array('1', '4')));
		$this->assertFalse(Missions::requirement_running($mission, array('2', '3')));
		$this->assertFalse(Missions::requirement_running($mission, array('9')));
	}

	public function testCrackingAUserCompletesItsSideObjective(): void
	{
		$side = array('type' => 2, 'optional' => 0);
		$mission = array(
			'users' => array(1 => array('cracked' => true), 2 => array()),
			'objective' => array('sides' => array(5 => $side + array('data' => '1'), 6 => $side + array('data' => '2'))),
		);
		Missions::objective_check($mission, 2, 1);
		$this->assertTrue($mission['objective']['sides'][5]['done']);
		$this->assertArrayNotHasKey('done', $mission['objective']['sides'][6]);
	}

	public function testEverySkillInfluencesAKnownCommand(): void
	{
		$influences = array_keys(Model\Skills::influence_total(null));
		$this->assertSame(array(), array_diff($influences, array_keys(Missions::commands())));
	}
}
