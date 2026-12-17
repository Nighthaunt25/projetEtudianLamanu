<?php

namespace Models;


class Student extends Database {

    public function findByCriteria(?string $specialite, ?string $contrat, ?string $niveau): array {
        $sql = "SELECT DISTINCT s.*, u.email 
                FROM student s
                JOIN `user` u ON s.id_user = u.id
                WHERE 1=1";
        $params = [];

        if (!empty($specialite)) {
            $sql .= " AND s.id IN (
                SELECT st.id_student FROM student_tag st 
                JOIN tag t ON st.id_tag = t.id 
                WHERE t.category = 'specialite' AND t.name = :specialite
            )";
            $params['specialite'] = $specialite;
        }

        if (!empty($contrat) && $contrat !== 'Je ne sais pas encore') {
            $sql .= " AND s.id IN (
                SELECT st.id_student FROM student_tag st 
                JOIN tag t ON st.id_tag = t.id 
                WHERE t.category = 'recherche' AND (t.name = :contrat OR t.name = 'Les deux')
            )";
            $params['contrat'] = $contrat;
        }

        if (!empty($niveau) && $niveau !== 'Peu importe') {
            $sql .= " AND s.id IN (
                SELECT st.id_student FROM student_tag st 
                JOIN tag t ON st.id_tag = t.id 
                WHERE t.category = 'niveau' AND t.name = :niveau
            )";
            $params['niveau'] = $niveau;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $students = $stmt->fetchAll();

        // Récupérer les badges de chaque étudiant trouvé
        foreach ($students as &$student) {
            $student['tags'] = $this->getStudentTags($student['id']);
        }

        return $students;
    }

    public function getStudentTags(int $studentId): array {
        $stmt = $this->db->prepare("
            SELECT t.name, t.category 
            FROM tag t
            JOIN student_tag st ON t.id = st.id_tag
            WHERE st.id_student = :id_student
        ");
        $stmt->execute(['id_student' => $studentId]);
        return $stmt->fetchAll();
    }
}