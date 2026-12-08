<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../../rest/services/ClientsService.php';

class ClientsServiceTest extends TestCase
{
    private $service;
    private $dao;

    protected function setUp(): void
    {
        $this->dao = $this->createMock(ClientsDao::class);

        $this->service = new class($this->dao) extends ClientsService {
            public function __construct($dao)
            {
                $this->dao = $dao;
            }
        };
    }

    public function testCreateValidClient()
    {
        $client = [
            'first_name' => 'Test',
            'last_name' => 'Client',
            'email' => 'test@example.com',
            'phone' => '061123456'
        ];

        $this->dao->expects($this->once())
            ->method('createClient')
            ->with('Test', 'Client', 'test@example.com', '061123456')
            ->willReturn(true);

        $this->assertTrue($this->service->createClient($client));
    }

    public function testEmptyFirstName()
    {
        $this->dao->expects($this->never())
            ->method('createClient');

        $this->expectException(Exception::class);
        $this->expectExceptionMessage(
            'First name and last name are required.'
        );

        $this->service->createClient([
            'first_name' => '',
            'last_name' => 'Client',
            'email' => 'test@example.com',
            'phone' => '061123456'
        ]);
    }

    public function testEmptyLastName()
    {
        $this->dao->expects($this->never())
            ->method('createClient');

        $this->expectException(Exception::class);
        $this->expectExceptionMessage(
            'First name and last name are required.'
        );

        $this->service->createClient([
            'first_name' => 'Test',
            'last_name' => '',
            'email' => 'test@example.com',
            'phone' => '061123456'
        ]);
    }

    public function testEmptyFirstAndLastName()
    {
        $this->dao->expects($this->never())
            ->method('createClient');

        $this->expectException(Exception::class);
        $this->expectExceptionMessage(
            'First name and last name are required.'
        );

        $this->service->createClient([
            'first_name' => '',
            'last_name' => '',
            'email' => 'test@example.com',
            'phone' => '061123456'
        ]);
    }

    public function testInvalidEmail()
    {
        $this->dao->expects($this->never())
            ->method('createClient');

        $this->expectException(Exception::class);
        $this->expectExceptionMessage('Invalid email format.');

        $this->service->createClient([
            'first_name' => 'Test',
            'last_name' => 'Client',
            'email' => 'invalid-email',
            'phone' => '061123456'
        ]);
    }

    public function testEmptyEmail()
    {
        $this->dao->expects($this->never())
            ->method('createClient');

        $this->expectException(Exception::class);
        $this->expectExceptionMessage('Invalid email format.');

        $this->service->createClient([
            'first_name' => 'Test',
            'last_name' => 'Client',
            'email' => '',
            'phone' => '061123456'
        ]);
    }
}