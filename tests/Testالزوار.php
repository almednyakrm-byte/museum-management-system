<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;
use PDOStatement;

class Testالزوار extends TestCase
{
    private $pdo;
    private $stmt;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->stmt = $this->createMock(PDOStatement::class);
    }

    public function testGetالزوار()
    {
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM الزوار')
            ->willReturn($this->stmt);

        $this->stmt->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $this->stmt->expects($this->once())
            ->method('fetchAll')
            ->willReturn([['id' => 1, 'name' => 'John']]);

        $result = $this->getالزوار();
        $this->assertEquals([['id' => 1, 'name' => 'John']], $result);
    }

    public function testPostالزوار()
    {
        $data = ['name' => 'Jane'];

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO الزوار (name) VALUES (:name)')
            ->willReturn($this->stmt);

        $this->stmt->expects($this->once())
            ->method('bindParam')
            ->with(':name', $data['name']);

        $this->stmt->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $this->pdo->expects($this->once())
            ->method('lastInsertId')
            ->willReturn(1);

        $result = $this->postالزوار($data);
        $this->assertEquals(1, $result);
    }

    public function testPutالزوار()
    {
        $id = 1;
        $data = ['name' => 'Jane'];

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE الزوار SET name = :name WHERE id = :id')
            ->willReturn($this->stmt);

        $this->stmt->expects($this->once())
            ->method('bindParam')
            ->with(':name', $data['name']);

        $this->stmt->expects($this->once())
            ->method('bindParam')
            ->with(':id', $id);

        $this->stmt->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $result = $this->putالزوار($id, $data);
        $this->assertEquals(true, $result);
    }

    public function testDeleteالزوار()
    {
        $id = 1;

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM الزوار WHERE id = :id')
            ->willReturn($this->stmt);

        $this->stmt->expects($this->once())
            ->method('bindParam')
            ->with(':id', $id);

        $this->stmt->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $result = $this->deleteالزوار($id);
        $this->assertEquals(true, $result);
    }

    private function getالزوار()
    {
        $stmt = $this->pdo->prepare('SELECT * FROM الزوار');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    private function postالزوار($data)
    {
        $stmt = $this->pdo->prepare('INSERT INTO الزوار (name) VALUES (:name)');
        $stmt->bindParam(':name', $data['name']);
        $stmt->execute();
        return $this->pdo->lastInsertId();
    }

    private function putالزوار($id, $data)
    {
        $stmt = $this->pdo->prepare('UPDATE الزوار SET name = :name WHERE id = :id');
        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    private function deleteالزوار($id)
    {
        $stmt = $this->pdo->prepare('DELETE FROM الزوار WHERE id = :id');
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}