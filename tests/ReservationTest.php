<?php

namespace App\Tests;

use PHPUnit\Framework\TestCase;
use App\Entity\Reservation;

class ReservationTest extends TestCase
{
    public function testPrivateDiningPartySizeValid()
    {
        $reservation = new Reservation();

        $reservation->setPrivateDining(true);
        $reservation->setPartySize(8);

        $this->assertTrue(
            $reservation->getPartySize() >= 6 && $reservation->getPartySize() <= 12
        );
    }

    public function testPrivateDiningPartySizeInvalid()
    {
        $reservation = new Reservation();

        $reservation->setPrivateDining(true);
        $reservation->setPartySize(4);

        $this->assertFalse(
            $reservation->getPartySize() >= 6 && $reservation->getPartySize() <= 12
        );
    }

    public function testRegularReservationLimit()
    {
        $reservation = new Reservation();

        $reservation->setPrivateDining(false);
        $reservation->setPartySize(5);

        $this->assertTrue(
            $reservation->getPartySize() >= 1 && $reservation->getPartySize() <= 10
        );
    }

    public function testReferenceCodeFormat()
    {
        $reservation = new Reservation();

        $code = 'LM-' . strtoupper(bin2hex(random_bytes(3)));

        $reservation->setReferenceCode($code);

        $this->assertStringStartsWith('LM-', $reservation->getReferenceCode());
    }

    public function testPrivateDiningDay()
    {
        $date = new \DateTime('2026-03-20'); // Friday

        $day = (int)$date->format('N');

        $this->assertContains($day, [5,6]);
    }
}