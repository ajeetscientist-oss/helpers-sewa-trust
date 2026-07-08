<?php

namespace Tests\Unit;

use App\Enums\BloodGroup;
use PHPUnit\Framework\TestCase;

class BloodGroupTest extends TestCase
{
    /**
     * Test O Negative is the universal donor.
     */
    public function test_o_negative_can_donate_to_all(): void
    {
        $oNegative = BloodGroup::O_NEGATIVE;
        
        $receivers = $oNegative->canDonateTo();
        
        $this->assertCount(8, $receivers);
        $this->assertEquals(BloodGroup::cases(), $receivers);
    }

    /**
     * Test AB Positive is the universal receiver.
     */
    public function test_ab_positive_can_receive_from_all(): void
    {
        $abPositive = BloodGroup::AB_POSITIVE;
        
        $donors = $abPositive->canReceiveFrom();
        
        $this->assertCount(8, $donors);
        $this->assertEquals(BloodGroup::cases(), $donors);
    }

    /**
     * Test positive blood type donation rules.
     */
    public function test_a_positive_donation_rules(): void
    {
        $aPositive = BloodGroup::A_POSITIVE;
        
        $receivers = $aPositive->canDonateTo();
        
        $this->assertContains(BloodGroup::A_POSITIVE, $receivers);
        $this->assertContains(BloodGroup::AB_POSITIVE, $receivers);
        $this->assertNotContains(BloodGroup::B_POSITIVE, $receivers);
        $this->assertNotContains(BloodGroup::O_POSITIVE, $receivers);
    }
}
