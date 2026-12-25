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
}
