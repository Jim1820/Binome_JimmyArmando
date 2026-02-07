<?php
class MessageController
{
    public static function showMessage()
    {
        if (!isset($_SESSION['user'])) {
            Flight::redirect('/register');
            return;
        }
        $userId = $_SESSION['user']['id'];

        $pdo = Flight::db();

        // Récupérer les conversations de l'utilisateur
        $stmt = $pdo->prepare("SELECT * FROM conversations WHERE user_1 = ? OR user_2 = ?");
        $stmt->execute([$userId, $userId]);
        $conversations = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Récupérer les messages de la première conversation (par défaut)
        $messages = [];
        if (!empty($conversations)) {
            $convId = $conversations[0]['id'];
            $stmt = $pdo->prepare("SELECT m.*, u.nom, u.prenom FROM messages m JOIN users u ON m.sender_id = u.id WHERE conversation_id = ? ORDER BY m.created_at ASC");
            $stmt->execute([$convId]);
            $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        Flight::render('pages/message', [
            'conversations' => $conversations,
            'messages' => $messages,
            'userId' => $userId
        ]);
    }
}