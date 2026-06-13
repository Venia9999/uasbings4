<?php
require_once '../includes/config.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(APP_URL . '/peserta/exam.php');
}

$userId = $_SESSION['user_id'];

// ===== Hitung Listening Score =====
$listeningQs = $pdo->query("SELECT id, correct_answer FROM listening_questions")->fetchAll();
$listeningCorrect = 0;
foreach ($listeningQs as $q) {
    $key = 'listening_' . $q['id'];
    if (isset($_POST[$key]) && strtoupper($_POST[$key]) === strtoupper($q['correct_answer'])) {
        $listeningCorrect++;
    }
}
$listeningScore = calculateTOEFLScore($listeningCorrect, count($listeningQs));

// ===== Hitung Structure Score =====
$structureQs = $pdo->query("SELECT id, correct_answer FROM structure_questions")->fetchAll();
$structureCorrect = 0;
foreach ($structureQs as $q) {
    $key = 'structure_' . $q['id'];
    if (isset($_POST[$key]) && strtoupper($_POST[$key]) === strtoupper($q['correct_answer'])) {
        $structureCorrect++;
    }
}
$structureScore = calculateTOEFLScore($structureCorrect, count($structureQs));

// ===== Hitung Reading Score =====
$readingQs = $pdo->query("SELECT id, correct_answer FROM reading_questions")->fetchAll();
$readingCorrect = 0;
foreach ($readingQs as $q) {
    $key = 'reading_' . $q['id'];
    if (isset($_POST[$key]) && strtoupper($_POST[$key]) === strtoupper($q['correct_answer'])) {
        $readingCorrect++;
    }
}
$readingScore = calculateTOEFLScore($readingCorrect, count($readingQs));

// ===== Total TOEFL Score (PBT format) =====
// Rata-rata 3 section * 10 (skala 310-677)
$totalScore = round((($listeningScore + $structureScore + $readingScore) / 3) * 10);
$totalScore = min(677, max(310, $totalScore));

// ===== Simpan ke database =====
$stmt = $pdo->prepare("INSERT INTO exam_results (user_id, listening_score, structure_score, reading_score, total_score) VALUES (?,?,?,?,?)");
$stmt->execute([$userId, $listeningScore, $structureScore, $readingScore, $totalScore]);
$resultId = $pdo->lastInsertId();

redirect(APP_URL . '/peserta/result.php?id=' . $resultId);
