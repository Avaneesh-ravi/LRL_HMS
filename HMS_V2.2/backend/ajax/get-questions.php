<?php
require_once '../config/database.php';
require_once '../includes/functions.php';
ensureSession();
ob_start();
header('Content-Type: application/json');

// Public access allowed to fetch questions for feedback form

try {
    $pdo = getDBConnection();
    $hospitalId = (int)($_GET['hospital_id'] ?? $_SESSION['hospital_id'] ?? 1);

    // Get the first form for this hospital
    $stmt = $pdo->prepare("SELECT feedback_form_id FROM feedback_form WHERE hospital_id = ? LIMIT 1");
    $stmt->execute([$hospitalId]);
    $formId = $stmt->fetchColumn();

    if (!$formId) {
        ob_clean();
        echo json_encode(['success' => true, 'data' => []]);
        exit;
    }

    $sql = "SELECT rq.*, ffrq.display_order 
            FROM rating_question rq 
            JOIN feedback_form_rating_question ffrq ON rq.question_id = ffrq.question_id 
            WHERE ffrq.feedback_form_id = ? 
            ORDER BY ffrq.display_order ASC, ffrq.id ASC";
            
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$formId]);
    $questionsRaw = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $questions = [];
    foreach ($questionsRaw as $row) {
        $ratingMode = 'emoji';
        $bgColor = '';
        if ($row['rating_grade']) {
            $parts = explode('|', $row['rating_grade']);
            if (isset($parts[0]) && in_array($parts[0], ['emoji', 'star'])) {
                $ratingMode = $parts[0];
            }
            if (isset($parts[1])) {
                $bgColor = $parts[1];
            }
        }
        
        $questions[] = [
            'id' => (string)$row['question_id'],
            'category' => $row['question_tag'] ?: 'overall',
            'label' => $row['question_text_en'],
            'tamilLabel' => $row['question_text_ta'],
            'ratingMode' => $ratingMode,
            'backgroundColor' => $bgColor
        ];
    }

    $sqlYesNo = "SELECT * FROM yesno_question WHERE feedback_form_id = ? AND status = 'Active' ORDER BY yesno_question_id ASC";
    $stmt = $pdo->prepare($sqlYesNo);
    $stmt->execute([$formId]);
    $yesnoRaw = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $yesnoQuestions = [];
    foreach ($yesnoRaw as $row) {
        $yesnoQuestions[] = [
            'id' => (string)$row['yesno_question_id'],
            'label' => $row['question_en'],
            'tamilLabel' => $row['question_ta']
        ];
    }

    ob_clean();
    echo json_encode(['success' => true, 'data' => $questions, 'yesno_data' => $yesnoQuestions]);

} catch (Exception $e) {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
