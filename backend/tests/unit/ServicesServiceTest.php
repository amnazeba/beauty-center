<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../../rest/services/ServicesService.php';

class ServicesServiceTest extends TestCase
{
    private $service;
    private $dao;

    protected function setUp(): void
    {
        $this->dao = $this->createMock(ServicesDao::class);

        $this->service = new class($this->dao) extends ServicesService {
            public function __construct($dao)
            {
                $this->dao = $dao;
            }
        };
    }

    public function testPositiveServicePrice()
    {
        $this->dao->expects($this->once())
            ->method('createService')
            ->with('Manicure', 'Nail treatment', 30, 25)
            ->willReturn(true);

        $result = $this->service->createService(
            'Manicure', 'Nail treatment', 30, 25
        );

        $this->assertTrue($result);
    }

    public function testZeroServicePrice()
    {
        $this->dao->expects($this->never())
            ->method('createService');

        $this->expectException(Exception::class);
        $this->expectExceptionMessage('Price must be positive');

        $this->service->createService(
            'Manicure', 'Nail treatment', 30, 0
        );
    }

    public function testNegativeServicePrice()
    {
        $this->dao->expects($this->never())
            ->method('createService');

        $this->expectException(Exception::class);
        $this->expectExceptionMessage('Price must be positive');

        $this->service->createService(
            'Manicure', 'Nail treatment', 30, -10
        );
    }
}