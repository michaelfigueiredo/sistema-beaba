<?php

declare(strict_types=1);

namespace Source\Services\School;

use Exception;
use Source\Core\Connect;
use Source\Services\School\DTO\ImportStudentsCommand;
use Source\Services\School\DTO\ImportStudentsResult;
use Source\Services\School\Exceptions\ImportStudentsException;
use Source\Models\System\Student\ModelStudent;
use Source\Models\System\Classroom\ModelClassroom;

/**
 * Service ImportStudents
 * Importa alunos a partir de um arquivo CSV/XLSX
 */
final class ImportStudents
{
    public function handle(ImportStudentsCommand $command): ImportStudentsResult
    {
        $pdo = Connect::getInstance();
        $pdo->beginTransaction();

        $created = 0;
        $updated = 0;
        $rejected = 0;

        try {
            if (!file_exists($command->filePath)) {
                throw new ImportStudentsException("Arquivo não encontrado: {$command->filePath}");
            }

            $rows = $this->readFile($command->filePath);

            foreach ($rows as $row) {
                try {
                    $data = $this->mapRow($row, $command->mapping);

                    if (empty($data['name']) || empty($data['grade_year'])) {
                        throw new ImportStudentsException("Linha inválida: nome e ano/série são obrigatórios.");
                    }

                    // tenta localizar aluno pelo nome + escola
                    $student = (new ModelStudent())
                        ->find("school_id = :school_id AND name = :name", "school_id={$command->schoolId}&name={$data['name']}")
                        ->fetch();

                    if ($student) {
                        // update
                        $student->grade_year = $data['grade_year'];
                        $student->avatar = $data['avatar'] ?? $student->avatar;
                        if (!$student->save()) {
                            throw new ImportStudentsException("Falha ao atualizar aluno: {$data['name']}");
                        }
                        $updated++;
                    } else {
                        // create
                        $student = (new ModelStudent())->bootstrap(
                            school_id: $command->schoolId,
                            name: $data['name'],
                            grade_year: $data['grade_year'],
                            avatar: $data['avatar'] ?? null
                        );
                        if (!$student || !$student->save()) {
                            throw new ImportStudentsException("Falha ao criar aluno: {$data['name']}");
                        }
                        $created++;
                    }

                    // se houver classroom_name, vincula matrícula
                    if (!empty($data['classroom_name'])) {
                        $classroom = (new ModelClassroom())
                            ->find("school_id = :school_id AND name = :name", "school_id={$command->schoolId}&name={$data['classroom_name']}")
                            ->fetch();

                        if ($classroom) {
                            // matrícula simplificada (ignora duplicadas pela unique key)
                            $pdo->query("
                                INSERT IGNORE INTO enrollments (student_id, classroom_id, status, created_at, updated_at) 
                                VALUES ({$student->id}, {$classroom->id}, 'active', NOW(), NOW())
                            ");
                        }
                    }
                } catch (Exception $inner) {
                    $rejected++;
                }
            }

            $pdo->commit();

            return new ImportStudentsResult(
                created: $created,
                updated: $updated,
                rejected: $rejected,
                message: "Importação concluída. Criados: {$created}, Atualizados: {$updated}, Rejeitados: {$rejected}."
            );
        } catch (Exception $e) {
            $pdo->rollBack();
            throw new ImportStudentsException($e->getMessage(), (int)$e->getCode(), $e);
        }
    }

    /**
     * Lê o arquivo CSV (simples).
     * TODO: suporte a XLSX futuramente.
     */
    private function readFile(string $filePath): array
    {
        $rows = [];
        if (($handle = fopen($filePath, "r")) !== false) {
            while (($data = fgetcsv($handle, 1000, ",")) !== false) {
                $rows[] = $data;
            }
            fclose($handle);
        }
        return $rows;
    }

    /**
     * Mapeia linha do CSV conforme configuração
     */
    private function mapRow(array $row, array $mapping): array
    {
        $mapped = [];
        foreach ($mapping as $field => $index) {
            $mapped[$field] = $row[$index] ?? null;
        }
        return $mapped;
    }
}
