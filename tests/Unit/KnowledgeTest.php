<?php declare(strict_types=1);

use Model\Knowledge;
use PHPUnit\Framework\TestCase;

final class KnowledgeTest extends TestCase
{
	/** Whether a player can learn Reconnaissance, which at level 1 needs level 1, 3 money and Cryptology 1. */
	private function canLearn(int $level, int $money, int $cryptology): bool
	{
		Hacker::$player = array('level' => $level, 'money' => $money);
		$knowledge = Knowledge::process(json_encode(array(2 => array('level' => $cryptology))));
		return $knowledge[1]['requires']['fulfilled'];
	}

	public function testAllRequirementsHaveToBeMet(): void
	{
		$this->assertTrue($this->canLearn(1, 3, 1));
		$this->assertFalse($this->canLearn(0, 3, 1), 'level');
		$this->assertFalse($this->canLearn(1, 2, 1), 'money');
		$this->assertFalse($this->canLearn(1, 3, 0), 'knowledge');
	}
}
