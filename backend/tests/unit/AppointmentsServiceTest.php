<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../../rest/services/AppointmentsService.php';

class AppointmentsServiceTest extends TestCase
{
    private $service;
    private $dao;

    protected function setUp(): void
    {
        $this->dao = $this->createMock(AppointmentsDao::class);

        $this->service = new class($this->dao) extends AppointmentsService {
            public function __construct($dao)
            {
                $this->dao = $dao;
            }
        };
    }

    public function testCreateValidAppointment()
    {
        $this->dao->expects($this->once())
            ->method('createAppointment')
            ->with(1, 1, 1, 1, '2027-01-10 10:00:00', 'pending')
            ->willReturn(true);

        $result = $this->service->createAppointment(
            1, 1, 1, 1, '2027-01-10 10:00:00', 'pending'
        );

        $this->assertTrue($result);
    }

    public function testEmptyAppointmentDate()
    {
        $this->dao->expects($this->never())
            ->method('createAppointment');

        $this->expectException(Exception::class);
        $this->expectExceptionMessage('Appointment date required');

        $this->service->createAppointment(
            1, 1, 1, 1, '', 'pending'
        );
    }
}