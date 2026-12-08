<?php

error_reporting(E_ALL);
ini_set('display_errors', 0);

$GLOBAL_CONFIG = [
    'bot_token' => 'BOT_TOKENI', 
    'bot_username' => 'BOT_HAVOLASI',                                 
    'admin_id' => 7497765846,                              
    'db_host' => 'localhost',
    'db_name' => 'BazaNomi',
    'db_user' => 'BazaNomi',
    'db_pass' => 'BazaParoli'
];

function telegramApi($method, $params = [])
{
    global $GLOBAL_CONFIG;
    $botToken = $GLOBAL_CONFIG['bot_token'];
    $url = "https://api.telegram.org/bot" . $botToken . "/" . $method;

    if (function_exists('curl_init')) {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $params);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        $result = curl_exec($ch);
        curl_close($ch);
    } else {
        $options = [
            'http' => [
                'method'  => 'POST',
                'header'  => "Content-Type: application/x-www-form-urlencoded\r\n",
                'content' => http_build_query($params),
                'timeout' => 10
            ],
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false
            ]
        ];
        $context  = stream_context_create($options);
        $result = @file_get_contents($url, false, $context);
    }

    $decoded = !empty($result) ? json_decode($result, true) : null;
    
    return $decoded;
}

class Database
{
    private static $instance = null;
    private $pdo = null;

    private function __construct()
    {
        global $GLOBAL_CONFIG;

        if (extension_loaded('pdo_mysql')) {
            try {
                $host = $GLOBAL_CONFIG['db_host'];
                $dbname = $GLOBAL_CONFIG['db_name'];
                $user = $GLOBAL_CONFIG['db_user'];
                $pass = $GLOBAL_CONFIG['db_pass'];

                $dsn = "mysql:host={$host};dbname={$dbname};charset=utf8mb4";
                $this->pdo = new PDO($dsn, $user, $pass, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
                ]);
                $this->initTables();
                
            } catch (Exception $e) {}
        } 
    }

    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function initTables()
    {
        if (!$this->pdo) return;

        try {
            $this->pdo->exec("CREATE TABLE IF NOT EXISTS channels (
                channel_id VARCHAR(64) PRIMARY KEY,
                title VARCHAR(255),
                username VARCHAR(255),
                contests_count INT DEFAULT 0,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            $this->pdo->exec("CREATE TABLE IF NOT EXISTS contests (
                id INT AUTO_INCREMENT PRIMARY KEY,
                channel_id VARCHAR(64),
                post_message_id INT,
                status VARCHAR(32) DEFAULT 'active',
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                ended_at DATETIME DEFAULT NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            $this->pdo->exec("CREATE TABLE IF NOT EXISTS participants (
                id INT AUTO_INCREMENT PRIMARY KEY,
                contest_id INT,
                user_id VARCHAR(64),
                user_name VARCHAR(255),
                media_type VARCHAR(32) DEFAULT 'text',
                file_id VARCHAR(255) DEFAULT NULL,
                caption TEXT DEFAULT NULL,
                votes_count INT DEFAULT 0,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                UNIQUE KEY unique_user_contest (contest_id, user_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            $this->pdo->exec("CREATE TABLE IF NOT EXISTS votes (
                id INT AUTO_INCREMENT PRIMARY KEY,
                contest_id INT,
                participant_id INT,
                voter_id VARCHAR(64),
                voter_username VARCHAR(255) DEFAULT NULL,
                voter_name VARCHAR(255) DEFAULT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                UNIQUE KEY unique_vote (contest_id, voter_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            try {
                $this->pdo->exec("ALTER TABLE votes ADD UNIQUE KEY unique_vote (contest_id, voter_id)");
            } catch (Exception $e) {}

            $this->pdo->exec("CREATE TABLE IF NOT EXISTS user_states (
                user_id VARCHAR(128) NOT NULL PRIMARY KEY,
                state VARCHAR(255) NOT NULL,
                temp_data TEXT NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            try {
                $this->pdo->exec("ALTER TABLE user_states MODIFY user_id VARCHAR(128) NOT NULL");
            } catch (Exception $e) {}

            $this->pdo->exec("CREATE TABLE IF NOT EXISTS mandatory_channels (
                id INT AUTO_INCREMENT PRIMARY KEY,
                channel_id VARCHAR(64) UNIQUE,
                title VARCHAR(255),
                username VARCHAR(255) DEFAULT NULL,
                invite_link VARCHAR(255) DEFAULT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            $this->pdo->exec("CREATE TABLE IF NOT EXISTS processed_updates (
                update_id VARCHAR(128) PRIMARY KEY,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        } catch (Exception $e) {}
    }

    public function isUpdateProcessed($updateId)
    {
        if (empty($updateId) || !$this->pdo) return false;
        $updateIdStr = (string)$updateId;
        try {
            $this->pdo->exec("DELETE FROM processed_updates WHERE created_at < NOW() - INTERVAL 1 HOUR");
            $stmt = $this->pdo->prepare("INSERT INTO processed_updates (update_id) VALUES (:update_id)");
            $stmt->execute([':update_id' => $updateIdStr]);
            return false;
        } catch (Exception $e) {
            return true;
        }
    }

    public function saveChannel($channelId, $title, $username = null)
    {
        if (!$this->pdo) return;
        try {
            $stmt = $this->pdo->prepare("INSERT INTO channels (channel_id, title, username) VALUES (:channel_id, :title, :username) ON DUPLICATE KEY UPDATE title = VALUES(title), username = VALUES(username)");
            $stmt->execute([':channel_id' => (string)$channelId, ':title' => $title, ':username' => $username]);
        } catch (Exception $e) {}
    }

    public function removeChannel($channelId)
    {
        if (!$this->pdo) return;
        try {
            $stmt = $this->pdo->prepare("DELETE FROM channels WHERE channel_id = :channel_id");
            $stmt->execute([':channel_id' => (string)$channelId]);
        } catch (Exception $e) {}
    }

    public function getChannel($channelId)
    {
        if (!$this->pdo) return false;
        $stmt = $this->pdo->prepare("SELECT * FROM channels WHERE channel_id = :channel_id");
        $stmt->execute([':channel_id' => (string)$channelId]);
        return $stmt->fetch();
    }

    public function getAllChannels()
    {
        $list = [];
        $existingMap = [];

        if (!$this->pdo) return [];

        try {
            $stmt = $this->pdo->query("SELECT * FROM channels ORDER BY created_at DESC");
            $dbList = $stmt->fetchAll();
            if (!empty($dbList)) {
                foreach ($dbList as $item) {
                    if (!empty($item['channel_id'])) {
                        $list[] = $item;
                        $existingMap[(string)$item['channel_id']] = true;
                    }
                }
            }

            $stmtContests = $this->pdo->query("SELECT DISTINCT channel_id FROM contests WHERE channel_id IS NOT NULL AND channel_id != ''");
            $contestChannels = $stmtContests->fetchAll();
            if (!empty($contestChannels)) {
                foreach ($contestChannels as $cItem) {
                    $cIdStr = (string)$cItem['channel_id'];
                    if (!isset($existingMap[$cIdStr])) {
                        $list[] = ['channel_id' => $cIdStr, 'title' => 'Kanal ' . $cIdStr, 'username' => ''];
                        $existingMap[$cIdStr] = true;
                    }
                }
            }

            $stmtMand = $this->pdo->query("SELECT * FROM mandatory_channels");
            $mandList = $stmtMand->fetchAll();
            if (!empty($mandList)) {
                foreach ($mandList as $mItem) {
                    if (!empty($mItem['channel_id'])) {
                        $mIdStr = (string)$mItem['channel_id'];
                        if (!isset($existingMap[$mIdStr])) {
                            $list[] = $mItem;
                            $existingMap[$mIdStr] = true;
                        }
                    }
                }
            }
        } catch (Exception $e) {}

        return $list;
    }

    public function getTopChannels($limit = 10)
    {
        if (!$this->pdo) return [];
        $stmt = $this->pdo->prepare("SELECT 
            c.*, 
            COUNT(DISTINCT ct.id) as total_contests,
            COUNT(DISTINCT CASE WHEN ct.status = 'active' THEN ct.id END) as active_contests,
            COUNT(DISTINCT p.id) as total_participants,
            COALESCE(SUM(p.votes_count), 0) as total_votes
        FROM channels c
        LEFT JOIN contests ct ON CAST(c.channel_id AS CHAR) = CAST(ct.channel_id AS CHAR)
        LEFT JOIN participants p ON ct.id = p.contest_id
        GROUP BY c.channel_id
        ORDER BY total_contests DESC, total_votes DESC, total_participants DESC
        LIMIT :limit");
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function createContest($channelId, $postMessageId)
    {
        if (!$this->pdo) return false;
        try {
            $stmt = $this->pdo->prepare("INSERT INTO contests (channel_id, post_message_id, status) VALUES (:channel_id, :post_message_id, 'active')");
            $stmt->execute([':channel_id' => (string)$channelId, ':post_message_id' => (int)$postMessageId]);
            $contestId = (int)$this->pdo->lastInsertId();
            
            $stmt2 = $this->pdo->prepare("UPDATE channels SET contests_count = contests_count + 1 WHERE channel_id = :channel_id");
            $stmt2->execute([':channel_id' => (string)$channelId]);

            return $contestId;
        } catch (Exception $e) {
            return false;
        }
    }

    public function getActiveContestByChannel($channelId)
    {
        if (!$this->pdo) return false;
        $stmt = $this->pdo->prepare("SELECT * FROM contests WHERE channel_id = :channel_id AND status = 'active' ORDER BY id DESC LIMIT 1");
        $stmt->execute([':channel_id' => (string)$channelId]);
        return $stmt->fetch();
    }

    public function getLatestContestByChannel($channelId)
    {
        if (!$this->pdo) return false;
        $stmt = $this->pdo->prepare("SELECT ct.*, COALESCE(c.title, 'Kanal') as channel_title, c.username as channel_username 
            FROM contests ct 
            LEFT JOIN channels c ON CAST(ct.channel_id AS CHAR) = CAST(c.channel_id AS CHAR) 
            WHERE CAST(ct.channel_id AS CHAR) = CAST(:channel_id AS CHAR) ORDER BY ct.id DESC LIMIT 1");
        $stmt->execute([':channel_id' => (string)$channelId]);
        return $stmt->fetch();
    }

    public function getContestById($contestId)
    {
        if (!$this->pdo) return false;
        $stmt = $this->pdo->prepare("SELECT ct.*, COALESCE(c.title, 'Kanal') as channel_title, c.username as channel_username 
            FROM contests ct 
            LEFT JOIN channels c ON CAST(ct.channel_id AS CHAR) = CAST(c.channel_id AS CHAR) 
            WHERE ct.id = :id");
        $stmt->execute([':id' => (int)$contestId]);
        return $stmt->fetch();
    }

    public function getContestByPostMessage($channelId, $postMessageId)
    {
        if (!$this->pdo) return false;
        $stmt = $this->pdo->prepare("SELECT ct.*, COALESCE(c.title, 'Kanal') as channel_title, c.username as channel_username 
            FROM contests ct 
            LEFT JOIN channels c ON CAST(ct.channel_id AS CHAR) = CAST(c.channel_id AS CHAR) 
            WHERE CAST(ct.channel_id AS CHAR) = CAST(:channel_id AS CHAR) AND ct.post_message_id = :post_message_id");
        $stmt->execute([':channel_id' => (string)$channelId, ':post_message_id' => (int)$postMessageId]);
        return $stmt->fetch();
    }

    public function endContest($contestId)
    {
        if (!$this->pdo) return;
        $stmt = $this->pdo->prepare("UPDATE contests SET status = 'ended', ended_at = CURRENT_TIMESTAMP WHERE id = :id");
        $stmt->execute([':id' => $contestId]);
    }

    public function addParticipant($contestId, $userId, $userName, $mediaType = 'text', $fileId = null, $caption = null)
    {
        if (!$this->pdo) return false;
        try {
            $stmt = $this->pdo->prepare("INSERT INTO participants (contest_id, user_id, user_name, media_type, file_id, caption) 
                VALUES (:contest_id, :user_id, :user_name, :media_type, :file_id, :caption)");
            $stmt->bindValue(':contest_id', (int)$contestId, PDO::PARAM_INT);
            $stmt->bindValue(':user_id', (string)$userId, PDO::PARAM_STR);
            $stmt->bindValue(':user_name', (string)$userName, PDO::PARAM_STR);
            $stmt->bindValue(':media_type', (string)$mediaType, PDO::PARAM_STR);
            $stmt->bindValue(':file_id', $fileId);
            $stmt->bindValue(':caption', $caption);
            $stmt->execute();
            return (int)$this->pdo->lastInsertId();
        } catch (Exception $e) {
            return false;
        }
    }

    public function getParticipant($contestId, $userId)
    {
        if (!$this->pdo) return false;
        $stmt = $this->pdo->prepare("SELECT * FROM participants WHERE contest_id = :contest_id AND user_id = :user_id LIMIT 1");
        $stmt->bindValue(':contest_id', (int)$contestId, PDO::PARAM_INT);
        $stmt->bindValue(':user_id', (string)$userId, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function getParticipantById($participantId)
    {
        if (!$this->pdo) return false;
        $stmt = $this->pdo->prepare("SELECT * FROM participants WHERE id = :id");
        $stmt->bindValue(':id', (int)$participantId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function getParticipantsByContest($contestId)
    {
        if (!$this->pdo) return [];
        $stmt = $this->pdo->prepare("SELECT * FROM participants WHERE contest_id = :contest_id ORDER BY votes_count DESC, id ASC");
        $stmt->bindValue(':contest_id', (int)$contestId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getContestParticipants($contestId)
    {
        return $this->getParticipantsByContest($contestId);
    }

    public function addVote($contestId, $participantId, $voterId, $voterUsername = null, $voterName = null)
    {
        if (!$this->pdo) return false;

        if ($this->hasVoted($contestId, $voterId)) {
            return false;
        }

        $this->pdo->beginTransaction();
        try {
            $stmt = $this->pdo->prepare("INSERT INTO votes (contest_id, participant_id, voter_id, voter_username, voter_name) VALUES (:contest_id, :participant_id, :voter_id, :voter_username, :voter_name)");
            $stmt->bindValue(':contest_id', (int)$contestId, PDO::PARAM_INT);
            $stmt->bindValue(':participant_id', (int)$participantId, PDO::PARAM_INT);
            $stmt->bindValue(':voter_id', (string)$voterId, PDO::PARAM_STR);
            $stmt->bindValue(':voter_username', $voterUsername);
            $stmt->bindValue(':voter_name', $voterName);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                $stmtUpdate = $this->pdo->prepare("UPDATE participants SET votes_count = votes_count + 1 WHERE id = :id");
                $stmtUpdate->bindValue(':id', (int)$participantId, PDO::PARAM_INT);
                $stmtUpdate->execute();

                $this->pdo->commit();
                return true;
            }

            $this->pdo->rollBack();
            return false;
        } catch (Exception $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            return false;
        }
    }

    public function getVotesByParticipant($participantId)
    {
        if (!$this->pdo) return [];
        $stmt = $this->pdo->prepare("SELECT * FROM votes WHERE participant_id = :participant_id ORDER BY id ASC");
        $stmt->bindValue(':participant_id', (int)$participantId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function hasVoted($contestId, $voterId)
    {
        if (!$this->pdo) return false;
        $stmt = $this->pdo->prepare("SELECT id FROM votes WHERE contest_id = :contest_id AND CAST(voter_id AS CHAR) = CAST(:voter_id AS CHAR) LIMIT 1");
        $stmt->bindValue(':contest_id', (int)$contestId, PDO::PARAM_INT);
        $stmt->bindValue(':voter_id', (string)$voterId, PDO::PARAM_STR);
        $stmt->execute();
        return (bool)$stmt->fetch();
    }

    public function setState($userId, $state, $tempData = null)
    {
        $userIdStr = (string)$userId;
        $jsonTemp = is_array($tempData) ? json_encode($tempData) : $tempData;

        

        if (!$this->pdo) return;

        try {
            $stmt = $this->pdo->prepare("REPLACE INTO user_states (user_id, state, temp_data) VALUES (:user_id, :state, :temp_data)");
            $stmt->execute([':user_id' => $userIdStr, ':state' => $state, ':temp_data' => $jsonTemp]);
        } catch (Exception $e) {}
    }

    public function getState($userId)
    {
        $userIdStr = (string)$userId;

        if (!$this->pdo) return false;

        try {
            $stmt = $this->pdo->prepare("SELECT * FROM user_states WHERE user_id = :user_id");
            $stmt->execute([':user_id' => $userIdStr]);
            $row = $stmt->fetch();
            if ($row && !empty($row['state'])) {
                if (!empty($row['temp_data'])) {
                    $row['temp_data_decoded'] = json_decode($row['temp_data'], true);
                }
                
                return $row;
            }
        } catch (Exception $e) {}

        
        return false;
    }

    public function clearState($userId)
    {
        $userIdStr = (string)$userId;
        

        if (!$this->pdo) return;

        try {
            $stmt = $this->pdo->prepare("DELETE FROM user_states WHERE user_id = :user_id");
            $stmt->execute([':user_id' => $userIdStr]);
        } catch (Exception $e) {}
    }

    public function addMandatoryChannel($channelId, $title, $username = null, $inviteLink = null)
    {
        if (!$this->pdo) return false;
        $stmt = $this->pdo->prepare("INSERT INTO mandatory_channels (channel_id, title, username, invite_link) VALUES (:channel_id, :title, :username, :invite_link) ON DUPLICATE KEY UPDATE title = VALUES(title), username = VALUES(username), invite_link = VALUES(invite_link)");
        $stmt->execute([
            ':channel_id' => $channelId,
            ':title' => $title,
            ':username' => $username,
            ':invite_link' => $inviteLink
        ]);
        return (int)$this->pdo->lastInsertId();
    }

    public function removeMandatoryChannel($id)
    {
        if (!$this->pdo) return;
        $stmt = $this->pdo->prepare("DELETE FROM mandatory_channels WHERE id = :id");
        $stmt->execute([':id' => $id]);
    }

    public function getMandatoryChannels()
    {
        if (!$this->pdo) return [];
        $stmt = $this->pdo->query("SELECT * FROM mandatory_channels ORDER BY id ASC");
        return $stmt->fetchAll();
    }

    public function getMandatoryChannelById($id)
    {
        if (!$this->pdo) return false;
        $stmt = $this->pdo->prepare("SELECT * FROM mandatory_channels WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function getStats()
    {
        if (!$this->pdo) return [];
        return [
            'total_channels' => (int)$this->pdo->query("SELECT COUNT(*) FROM channels")->fetchColumn(),
            'total_contests' => (int)$this->pdo->query("SELECT COUNT(*) FROM contests")->fetchColumn(),
            'active_contests' => (int)$this->pdo->query("SELECT COUNT(*) FROM contests WHERE status = 'active'")->fetchColumn(),
            'ended_contests' => (int)$this->pdo->query("SELECT COUNT(*) FROM contests WHERE status = 'ended'")->fetchColumn(),
            'total_participants' => (int)$this->pdo->query("SELECT COUNT(*) FROM participants")->fetchColumn(),
            'total_votes' => (int)$this->pdo->query("SELECT COUNT(*) FROM votes")->fetchColumn(),
            'unique_voters' => (int)$this->pdo->query("SELECT COUNT(DISTINCT voter_id) FROM votes")->fetchColumn(),
            'mandatory_channels' => (int)$this->pdo->query("SELECT COUNT(*) FROM mandatory_channels")->fetchColumn()
        ];
    }
}

class KonkursBot
{
    private $config;
    private $db;
    private $botToken;
    private $botUsername;

    public function __construct()
    {
        global $GLOBAL_CONFIG;
        $this->config = $GLOBAL_CONFIG;
        $this->botToken = $this->config['bot_token'];
        $this->botUsername = !empty($this->config['bot_username']) ? ltrim($this->config['bot_username'], '@') : '';
        $this->db = Database::getInstance();

        if (empty($this->botUsername)) {
            $me = $this->telegramApi('getMe');
            if ($me && isset($me['ok']) && $me['ok'] && isset($me['result']['username'])) {
                $this->botUsername = $me['result']['username'];
            }
        }
    }

    private function telegramApi($method, $params = [])
    {
        return telegramApi($method, $params);
    }

    private function isDuplicateUpdate($updateId)
    {
        if (empty($updateId)) return false;
        return $this->db->isUpdateProcessed($updateId);
    }

    public function handleUpdate($update)
    {
        $updateId = isset($update['update_id']) ? $update['update_id'] : null;
        if ($updateId && $this->isDuplicateUpdate($updateId)) {
            
            return;
        }

        

        if (isset($update['my_chat_member'])) {
            $this->handleMyChatMember($update['my_chat_member']);
            return;
        }

        if (isset($update['chat_member'])) {
            $this->handleMyChatMember($update['chat_member']);
            return;
        }

        if (isset($update['channel_post']) || isset($update['edited_channel_post'])) {
            $post = isset($update['channel_post']) ? $update['channel_post'] : $update['edited_channel_post'];
            $this->handleChannelPost($post);
            return;
        }

        if (isset($update['message'])) {
            $this->handleMessage($update['message']);
            return;
        }

        if (isset($update['callback_query'])) {
            $this->handleCallbackQuery($update['callback_query']);
            return;
        }
    }

    private function handleMyChatMember($data)
    {
        $chat = isset($data['chat']) ? $data['chat'] : null;
        $newMember = isset($data['new_chat_member']) ? $data['new_chat_member'] : null;

        if (!$chat || !$newMember) return;

        $chatId = $chat['id'];
        $title = isset($chat['title']) ? $chat['title'] : 'Kanal';
        $username = isset($chat['username']) ? $chat['username'] : '';
        $status = isset($newMember['status']) ? $newMember['status'] : '';

        

        if (in_array($status, ['administrator', 'member'])) {
            $this->db->saveChannel($chatId, $title, $username);
            
        } elseif (in_array($status, ['left', 'kicked', 'restricted'])) {
            $this->db->removeChannel($chatId);
            
        }
    }

    private function handleChannelPost($post)
    {
        $chatId = $post['chat']['id'];
        $messageId = $post['message_id'];
        $title = isset($post['chat']['title']) ? $post['chat']['title'] : 'Kanal';
        $username = isset($post['chat']['username']) ? $post['chat']['username'] : '';
        $text = isset($post['text']) ? $post['text'] : (isset($post['caption']) ? $post['caption'] : '');

        $this->db->saveChannel($chatId, $title, $username);

        if (mb_stripos($text, '#boshlash') !== false) {
            $contestId = $this->db->createContest($chatId, $messageId);

            if (!$contestId || $contestId <= 0) {
                $this->telegramApi('sendMessage', [
                    'chat_id' => $chatId,
                    'text' => "⚠️ <b>Xatolik:</b> Konkurs ma'lumotlar bazasiga saqlanmadi. Iltimos MySQL ulanishini va ma'lumotlar bazasi sozlamalarini tekshiring!",
                    'parse_mode' => 'HTML'
                ]);
                return;
            }
            $joinUrl = "https://t.me/" . $this->botUsername . "?start=join_" . $contestId;
            $resultsUrl = "https://t.me/" . $this->botUsername . "?start=contest_" . $contestId;

            $postText = "<blockquote>🏆 <b>BATL Boshlandi🥳</b>\n\n";
            $postText .= "❗ Konkurs shartlari shu kanalga obuna bo'lish va do'stlaringiz sizga ovoz berishini so'rashdan iborat. Agar kanalga qo'shilib ovoz berib chiqib ketsa ovozi avtomatik olib tashlanadi ⛔\n\n";
            $postText .= "🎁 Konkursga qo'yilgan yutuqlar hozircha sir 🤫\n\n";
            $postText .= "➕ Konkursga qo'shilish uchun quyidagi tugmani bosing 👇</blockquote>";

            $keyboard = [
                'inline_keyboard' => [
                    [
                        ['text' => "🏆 Konkursga Qo'shilish ➕", 'url' => $joinUrl, 'style' => 'success']
                    ],
                    [
                        ['text' => "📊 Natijalar", 'callback_data' => "results_" . $contestId, 'style' => 'danger']
                    ]
                ]
            ];

            $this->telegramApi('editMessageText', [
                'chat_id' => $chatId,
                'message_id' => $messageId,
                'text' => $postText,
                'parse_mode' => 'HTML',
                'reply_markup' => json_encode($keyboard)
            ]);
            return;
        }

        if (mb_stripos($text, '#end') !== false) {
            $replyMsgId = isset($post['reply_to_message']['message_id']) ? $post['reply_to_message']['message_id'] : null;
            $contest = null;

            if ($replyMsgId) {
                $contest = $this->db->getContestByPostMessage($chatId, $replyMsgId);
            }

            if (!$contest) {
                $activeContest = $this->db->getActiveContestByChannel($chatId);
                if ($activeContest && (!empty($activeContest['post_message_id']) && (int)$activeContest['post_message_id'] === (int)$replyMsgId)) {
                    $contest = $activeContest;
                }
            }

            if (!$contest) {
                $this->telegramApi('sendMessage', [
                    'chat_id' => $chatId,
                    'text' => "⚠️ <b>Iltimos, konkursni yakunlash uchun aynan o'sha konkurs postiga reply (javob) qilib #end yuboring!</b>",
                    'parse_mode' => 'HTML',
                    'reply_to_message_id' => $messageId
                ]);
                return;
            }

            $this->telegramApi('deleteMessage', [
                'chat_id' => $chatId,
                'message_id' => $messageId
            ]);

            $targetReplyId = !empty($contest['post_message_id']) ? $contest['post_message_id'] : $replyMsgId;

            if (isset($contest['status']) && $contest['status'] === 'ended') {
                $this->telegramApi('sendMessage', [
                    'chat_id' => $chatId,
                    'text' => "❌ <b>Ushbu konkurs allaqachon yakunlangan!</b>",
                    'parse_mode' => 'HTML',
                    'reply_to_message_id' => $targetReplyId
                ]);
                return;
            }

            $contestId = $contest['id'];
            $this->db->endContest($contestId);

            $targetReplyId = !empty($contest['post_message_id']) ? $contest['post_message_id'] : $replyMsgId;

            $participants = $this->db->getParticipantsByContest($contestId);

            $resText = "🏆 <b>KONKURS NATIJALARI</b> 🏆\n\n";

            if (empty($participants)) {
                $resText .= "<i>Hech kim ishtirok etmadi.</i>";
            } else {
                $medals = ["🥇", "🥈", "🥉", "4️⃣", "5️⃣", "6️⃣", "7️⃣", "8️⃣", "9️⃣", "🔟"];
                $idx = 0;
                foreach ($participants as $p) {
                    $icon = isset($medals[$idx]) ? $medals[$idx] : ($idx + 1) . ".";
                    $pName = htmlspecialchars($p['user_name']);
                    $resText .= $icon . " " . $pName . " — " . (int)$p['votes_count'] . " ovoz\n";
                    $idx++;
                }
            }

            $resText .= "\n🎉 <b>Konkurs rasman yakunlandi! Barcha g'oliblarni tabriklaymiz!</b>";

            $sendParams = [
                'chat_id' => $chatId,
                'text' => trim($resText),
                'parse_mode' => 'HTML'
            ];
            if ($targetReplyId) {
                $sendParams['reply_to_message_id'] = $targetReplyId;
            }

            $this->telegramApi('sendMessage', $sendParams);
            return;
        }
    }

    private function handleMessage($message)
    {
        $chatId = $message['chat']['id'];
        $userId = $message['from']['id'];
        $text = isset($message['text']) ? trim($message['text']) : '';

        $userState = $this->db->getState($userId);
        if (!$userState && $chatId) {
            $userState = $this->db->getState($chatId);
        }

        

        if ($text === '/cancel') {
            $this->db->clearState($userId);
            $this->telegramApi('sendMessage', [
                'chat_id' => $chatId,
                'text' => "❌ Amaliyot bekor qilindi.",
                'parse_mode' => 'HTML'
            ]);
            $this->sendMainMenu($chatId);
            return;
        }

        if ($text === '/admin' && $this->isAdmin($userId)) {
            $this->sendAdminPanel($chatId);
            return;
        }

        if ($userState && (empty($text) || strpos($text, '/start') !== 0)) {
            $stateName = $userState['state'];

            if (strpos($stateName, 'awaiting_submission_') === 0) {
                $contestId = (int)str_replace('awaiting_submission_', '', $stateName);
                $this->processParticipantSubmission($message, $contestId);
                return;
            }

            if ($stateName === 'awaiting_check_channel') {
                $this->processCheckChannelInput($chatId, $userId, $message);
                return;
            }

            if ($stateName === 'awaiting_add_mand_channel') {
                $this->processAddMandatoryChannelInput($chatId, $userId, $message);
                return;
            }

            if ($stateName === 'awaiting_channel_broadcast_msg') {
                $this->processChannelBroadcastInput($chatId, $userId, $message);
                return;
            }
        }

        $unsubscribedMandatory = $this->checkGlobalMandatorySubscription($userId);
        if (!empty($unsubscribedMandatory)) {
            $this->promptMandatorySubscription($chatId, $unsubscribedMandatory);
            return;
        }

        if (mb_stripos($text, '#end') !== false) {
            $replyMsgId = isset($message['reply_to_message']['message_id']) ? $message['reply_to_message']['message_id'] : null;
            $contest = null;

            if ($replyMsgId) {
                $contest = $this->db->getContestByPostMessage($chatId, $replyMsgId);
            }

            if (!$contest) {
                $activeContest = $this->db->getActiveContestByChannel($chatId);
                if ($activeContest && (!empty($activeContest['post_message_id']) && (int)$activeContest['post_message_id'] === (int)$replyMsgId)) {
                    $contest = $activeContest;
                }
            }

            if (!$contest) {
                $this->telegramApi('sendMessage', [
                    'chat_id' => $chatId,
                    'text' => "⚠️ <b>Iltimos, konkursni yakunlash uchun aynan o'sha konkurs postiga reply (javob) qilib #end yuboring!</b>",
                    'parse_mode' => 'HTML',
                    'reply_to_message_id' => $message['message_id']
                ]);
                return;
            }

            $this->telegramApi('deleteMessage', [
                'chat_id' => $chatId,
                'message_id' => $message['message_id']
            ]);

            $targetReplyId = !empty($contest['post_message_id']) ? $contest['post_message_id'] : $replyMsgId;

            if (isset($contest['status']) && $contest['status'] === 'ended') {
                $this->telegramApi('sendMessage', [
                    'chat_id' => $chatId,
                    'text' => "❌ <b>Ushbu konkurs allaqachon yakunlangan!</b>",
                    'parse_mode' => 'HTML',
                    'reply_to_message_id' => $targetReplyId
                ]);
                return;
            }

            $contestId = $contest['id'];
            $this->db->endContest($contestId);

            $targetReplyId = !empty($contest['post_message_id']) ? $contest['post_message_id'] : $replyMsgId;

            $participants = $this->db->getParticipantsByContest($contestId);

            $resText = "🏆 <b>KONKURS NATIJALARI</b> 🏆\n\n";

            if (empty($participants)) {
                $resText .= "<i>Hech kim ishtirok etmadi.</i>";
            } else {
                $medals = ["🥇", "🥈", "🥉", "4️⃣", "5️⃣", "6️⃣", "7️⃣", "8️⃣", "9️⃣", "🔟"];
                $idx = 0;
                foreach ($participants as $p) {
                    $icon = isset($medals[$idx]) ? $medals[$idx] : ($idx + 1) . ".";
                    $pName = htmlspecialchars($p['user_name']);
                    $resText .= $icon . " " . $pName . " — " . (int)$p['votes_count'] . " ovoz\n";
                    $idx++;
                }
            }

            $resText .= "\n🎉 <b>Konkurs rasman yakunlandi! Barcha g'oliblarni tabriklaymiz!</b>";

            $sendParams = [
                'chat_id' => $chatId,
                'text' => trim($resText),
                'parse_mode' => 'HTML'
            ];
            if ($targetReplyId) {
                $sendParams['reply_to_message_id'] = $targetReplyId;
            }

            $this->telegramApi('sendMessage', $sendParams);
            return;
        }

        if (strpos($text, '/start') === 0) {
            $parts = explode(' ', $text);
            $param = isset($parts[1]) ? trim($parts[1]) : '';

            if (empty($param)) {
                $this->sendMainMenu($chatId);
                return;
            }

            if (strpos($param, 'join_') === 0 || strpos($param, 'join') === 0) {
                $contestId = (int)preg_replace('/[^0-9]/', '', $param);
                $this->promptJoinContest($chatId, $userId, $contestId, $message['from']);
                return;
            }

            if (strpos($param, 'contest_') === 0 || strpos($param, 'results_') === 0) {
                $contestId = (int)preg_replace('/[^0-9]/', '', $param);
                $this->sendContestDetails($chatId, $contestId);
                return;
            }

            if (strpos($param, 'vote_') === 0) {
                $voteParts = explode('_', $param);
                if (count($voteParts) >= 3) {
                    $contestId = (int)$voteParts[1];
                    $participantId = (int)$voteParts[2];
                    $this->processVote($chatId, $userId, $contestId, $participantId, isset($message['from']) ? $message['from'] : null);
                    return;
                }
            }

            $this->sendMainMenu($chatId);
            return;
        }

        $this->sendMainMenu($chatId);
    }

    private function sendMainMenu($chatId)
    {
        $text = "✅ <b>Xush kelibsiz!</b>\n\n";
        $text .= "⚡ <b>Bot ishga tushdi!</b>\n\n";
        $text .= "📑 <b>Konkurs qanday ishlaydi:</b>\n";
        $text .= "• Botni istalgan kanalingizga <b>admin</b> qilib qo'shing (buning uchun oldindan bizga murojaat qilish shart emas)\n";
        $text .= "• Kanalga matnida #boshlash so'zi bo'lgan post joylang — bot avtomatik \"Qo'shilish\" va \"Natijalar\" tugmalarini biriktiradi\n";
        $text .= "• Ishtirokchi tugmasi bosilsa, shu yerda ovoz berish oynasi ochiladi\n";
        $text .= "• Konkursni tugatish uchun o'sha kanalga #end so'zi bo'lgan post joylang — bot natijalarni avtomatik e'lon qiladi\n\n";
        $text .= "👇 <b>Kerakli bo'limni tanlang:</b>";

        $keyboard = [
            'inline_keyboard' => [
                [
                    ['text' => "🏆 Top 10 kanal", 'callback_data' => "top_channels", 'style' => 'primary'],
                    ['text' => "🔍 Ovoz batl tekshirish", 'callback_data' => "check_battle", 'style' => 'primary']
                ]
            ]
        ];

        if ($this->isAdmin($chatId)) {
            $keyboard['inline_keyboard'][] = [
                ['text' => "👑 Admin Panel", 'callback_data' => "admin_panel", 'style' => 'success']
            ];
        }

        $this->telegramApi('sendMessage', [
            'chat_id' => $chatId,
            'text' => $text,
            'parse_mode' => 'HTML',
            'reply_markup' => json_encode($keyboard)
        ]);
    }

    private function editToMainMenu($chatId, $messageId)
    {
        $text = "✅ <b>Xush kelibsiz!</b>\n\n";
        $text .= "⚡ <b>Bot ishga tushdi!</b>\n\n";
        $text .= "📑 <b>Konkurs qanday ishlaydi:</b>\n";
        $text .= "• Botni istalgan kanalingizga <b>admin</b> qilib qo'shing (buning uchun oldindan bizga murojaat qilish shart emas)\n";
        $text .= "• Kanalga matnida #boshlash so'zi bo'lgan post joylang — bot avtomatik \"Qo'shilish\" va \"Natijalar\" tugmalarini biriktiradi\n";
        $text .= "• Ishtirokchi tugmasi bosilsa, shu yerda ovoz berish oynasi ochiladi\n";
        $text .= "• Konkursni tugatish uchun o'sha kanalga #end so'zi bo'lgan post joylang — bot natijalarni avtomatik e'lon qiladi\n\n";
        $text .= "👇 <b>Kerakli bo'limni tanlang:</b>";

        $keyboard = [
            'inline_keyboard' => [
                [
                    ['text' => "🏆 Top 10 kanal", 'callback_data' => "top_channels", 'style' => 'primary'],
                    ['text' => "🔍 Ovoz batl tekshirish", 'callback_data' => "check_battle", 'style' => 'primary']
                ]
            ]
        ];

        if ($this->isAdmin($chatId)) {
            $keyboard['inline_keyboard'][] = [
                ['text' => "👑 Admin Panel", 'callback_data' => "admin_panel", 'style' => 'success']
            ];
        }

        $res = $this->telegramApi('editMessageText', [
            'chat_id' => $chatId,
            'message_id' => $messageId,
            'text' => $text,
            'parse_mode' => 'HTML',
            'reply_markup' => json_encode($keyboard)
        ]);

        if (!$res || (isset($res['ok']) && !$res['ok'])) {
            $this->sendMainMenu($chatId);
        }
    }

    private function handleCallbackQuery($cb)
    {
        $cbId = $cb['id'];
        $chatId = $cb['message']['chat']['id'];
        $messageId = $cb['message']['message_id'];
        $userId = $cb['from']['id'];
        $data = $cb['data'];

        if ($data === 'check_global_sub') {
            $unsubscribed = $this->checkGlobalMandatorySubscription($userId);
            if (empty($unsubscribed)) {
                $this->telegramApi('answerCallbackQuery', [
                    'callback_query_id' => $cbId,
                    'text' => "✅ Obuna tasdiqlandi!",
                    'show_alert' => false
                ]);
                $this->editToMainMenu($chatId, $messageId);
            } else {
                $this->telegramApi('answerCallbackQuery', [
                    'callback_query_id' => $cbId,
                    'text' => "⚠️ Hali barcha kanallarga obuna bo'lmadingiz!",
                    'show_alert' => true
                ]);
                $this->promptMandatorySubscription($chatId, $unsubscribed, $messageId);
            }
            return;
        }

        if ($data === 'admin_panel' && $this->isAdmin($userId)) {
            $this->db->clearState($userId);
            $this->sendAdminPanel($chatId, $messageId);
            $this->telegramApi('answerCallbackQuery', ['callback_query_id' => $cbId]);
            return;
        }

        if ($data === 'admin_stats' && $this->isAdmin($userId)) {
            $this->sendAdminStats($chatId, $messageId);
            $this->telegramApi('answerCallbackQuery', ['callback_query_id' => $cbId]);
            return;
        }

        if ($data === 'admin_channels_menu' && $this->isAdmin($userId)) {
            $this->db->clearState($userId);
            $this->sendAdminChannelsMenu($chatId, $messageId);
            $this->telegramApi('answerCallbackQuery', ['callback_query_id' => $cbId]);
            return;
        }

        if ($data === 'admin_list_channels' && $this->isAdmin($userId)) {
            $this->sendAdminListChannels($chatId, $messageId);
            $this->telegramApi('answerCallbackQuery', ['callback_query_id' => $cbId]);
            return;
        }

        if ($data === 'admin_add_channel' && $this->isAdmin($userId)) {
            $this->db->setState($userId, 'awaiting_add_mand_channel');
            if ((string)$userId !== (string)$chatId) {
                $this->db->setState($chatId, 'awaiting_add_mand_channel');
            }
            $msg = "📢 <b>MAJBURIY OBUNAGA KANAL QO'SHISH</b>\n\n";
            $msg .= "Iltimos, kanaldagi istalgan postni <b>forward</b> qilib yuboring yoki kanal username-ini yuboring (masalan: <code>@education_coders</code>).\n\n";
            $msg .= "⚠️ <i>Bot o'sha kanalda <b>Admin</b> qilinganiga ishonch hosil qiling!</i>";

            $keyboard = [
                'inline_keyboard' => [
                    [['text' => "❌ Bekor qilish", 'callback_data' => "admin_channels_menu", 'style' => 'danger']]
                ]
            ];

            $this->telegramApi('editMessageText', [
                'chat_id' => $chatId,
                'message_id' => $messageId,
                'text' => $msg,
                'parse_mode' => 'HTML',
                'reply_markup' => json_encode($keyboard)
            ]);
            $this->telegramApi('answerCallbackQuery', ['callback_query_id' => $cbId]);
            return;
        }

        if ($data === 'admin_broadcast_channels' && $this->isAdmin($userId)) {
            $this->db->setState($userId, 'awaiting_channel_broadcast_msg');
            if ((string)$userId !== (string)$chatId) {
                $this->db->setState($chatId, 'awaiting_channel_broadcast_msg');
            }
            $msg = "📣 <b>KANALLARGA XABAR YUBORISH</b>\n\n";
            $msg .= "Iltimos, bot admin bo'lgan barcha kanallarga yubormoqchi bo'lgan xabaringizni (matn, rasm, video, audio) yuboring:\n\n";
            $msg .= "❌ Bekor qilish uchun quyidagi tugmani bosing:";

            $keyboard = [
                'inline_keyboard' => [
                    [['text' => "❌ Bekor qilish", 'callback_data' => "admin_panel", 'style' => 'danger']]
                ]
            ];

            $this->telegramApi('editMessageText', [
                'chat_id' => $chatId,
                'message_id' => $messageId,
                'text' => $msg,
                'parse_mode' => 'HTML',
                'reply_markup' => json_encode($keyboard)
            ]);
            $this->telegramApi('answerCallbackQuery', ['callback_query_id' => $cbId]);
            return;
        }

        if ($data === 'admin_del_channel' && $this->isAdmin($userId)) {
            $this->sendAdminDeleteChannelMenu($chatId, $messageId);
            $this->telegramApi('answerCallbackQuery', ['callback_query_id' => $cbId]);
            return;
        }

        if (strpos($data, 'del_mand_') === 0 && $this->isAdmin($userId)) {
            $mandId = (int)str_replace('del_mand_', '', $data);
            $this->db->removeMandatoryChannel($mandId);

            $this->telegramApi('answerCallbackQuery', [
                'callback_query_id' => $cbId,
                'text' => "✅ Kanal o'chirildi!",
                'show_alert' => true
            ]);
            $this->sendAdminDeleteChannelMenu($chatId, $messageId);
            return;
        }

        $unsubscribedMandatory = $this->checkGlobalMandatorySubscription($userId);
        if (!empty($unsubscribedMandatory)) {
            $this->telegramApi('answerCallbackQuery', [
                'callback_query_id' => $cbId,
                'text' => "⚠️ Avval majburiy kanallarga obuna bo'ling!",
                'show_alert' => true
            ]);
            $this->promptMandatorySubscription($chatId, $unsubscribedMandatory, $messageId);
            return;
        }

        if ($data === 'top_channels') {
            $this->sendTopChannels($chatId, $messageId);
            $this->telegramApi('answerCallbackQuery', ['callback_query_id' => $cbId]);
            return;
        }

        if ($data === 'check_battle') {
            $this->db->setState($userId, 'awaiting_check_channel');
            $msg = "🔍 <b>OVOZ BATL TEKSHIRISH</b> 🔍\n\n";
            $msg .= "Iltimos, kanaldagi konkurs postini (#boshlash bilan boshlangan) forward qilib yuboring.\n\n";
            $msg .= "❌ Bekor qilish uchun /cancel yoki quyidagi tugmani bosing";

            $keyboard = [
                'inline_keyboard' => [
                    [['text' => "❌ Bekor qilish", 'callback_data' => "back_to_main", 'style' => 'danger']]
                ]
            ];

            $this->telegramApi('editMessageText', [
                'chat_id' => $chatId,
                'message_id' => $messageId,
                'text' => $msg,
                'parse_mode' => 'HTML',
                'reply_markup' => json_encode($keyboard)
            ]);
            $this->telegramApi('answerCallbackQuery', ['callback_query_id' => $cbId]);
            return;
        }

        if ($data === 'back_to_main') {
            $this->db->clearState($userId);
            $this->editToMainMenu($chatId, $messageId);
            $this->telegramApi('answerCallbackQuery', ['callback_query_id' => $cbId]);
            return;
        }

        if (strpos($data, 'vote_') === 0) {
            $parts = explode('_', $data);
            if (count($parts) >= 3) {
                $contestId = (int)$parts[1];
                $participantId = (int)$parts[2];

                $contest = $this->db->getContestById($contestId);
                if (!$contest) {
                    $this->telegramApi('answerCallbackQuery', [
                        'callback_query_id' => $cbId,
                        'text' => "❌ Konkurs topilmadi.",
                        'show_alert' => true
                    ]);
                    return;
                }

                if (isset($contest['status']) && $contest['status'] !== 'active') {
                    $this->telegramApi('answerCallbackQuery', [
                        'callback_query_id' => $cbId,
                        'text' => "🔴 Ushbu konkurs allaqachon yakunlangan! Ovoz berish to'xtatilgan.",
                        'show_alert' => true
                    ]);
                    return;
                }

                $participant = $this->db->getParticipantById($participantId);
                if ($participant && (string)$participant['user_id'] === (string)$userId) {
                    $this->telegramApi('answerCallbackQuery', [
                        'callback_query_id' => $cbId,
                        'text' => "❌ O'zingizga ovoz bera olmaysiz!",
                        'show_alert' => true
                    ]);
                    return;
                }

                if (!empty($contest['channel_id'])) {
                    if (!$this->checkUserSubscribed($userId, $contest['channel_id'])) {
                        $chName = htmlspecialchars($contest['channel_title']);
                        $this->telegramApi('answerCallbackQuery', [
                            'callback_query_id' => $cbId,
                            'text' => "⚠️ Ovoz berish uchun «{$chName}» kanaliga obuna bo'lishingiz kerak!",
                            'show_alert' => true
                        ]);
                        return;
                    }
                }

                $success = $this->db->addVote($contestId, $participantId, $userId, isset($cb['from']['username']) ? $cb['from']['username'] : null, isset($cb['from']['first_name']) ? $cb['from']['first_name'] : null);

                if ($success) {
                    $this->telegramApi('answerCallbackQuery', [
                        'callback_query_id' => $cbId,
                        'text' => "🎉 Ovozingiz qabul qilindi!",
                        'show_alert' => true
                    ]);
                    $this->sendContestDetails($chatId, $contestId, $messageId);
                } else {
                    $this->telegramApi('answerCallbackQuery', [
                        'callback_query_id' => $cbId,
                        'text' => "⚠️ Siz allaqachon ushbu konkursda ovoz bergansiz!",
                        'show_alert' => true
                    ]);
                }
                return;
            }
        }

        if (strpos($data, 'results_') === 0 || strpos($data, 'contest_') === 0) {
            $contestId = (int)preg_replace('/[^0-9]/', '', $data);
            $contest = $this->db->getContestById($contestId);

            if (!$contest) {
                $this->telegramApi('answerCallbackQuery', [
                    'callback_query_id' => $cbId,
                    'text' => "❌ Konkurs topilmadi.",
                    'show_alert' => true
                ]);
                return;
            }

            if (isset($contest['status']) && $contest['status'] === 'ended') {
                $this->telegramApi('answerCallbackQuery', [
                    'callback_query_id' => $cbId,
                    'text' => "🔴 Ushbu konkurs allaqachon yakunlangan!",
                    'show_alert' => true
                ]);
                return;
            }

            $channelId = $contest ? $contest['channel_id'] : null;
            if (!$this->isChannelAdmin($userId, $channelId)) {
                $this->telegramApi('answerCallbackQuery', [
                    'callback_query_id' => $cbId,
                    'text' => "❌ Ushbu tugmani faqat kanal adminlari yoki egasi bosishi mumkin!",
                    'show_alert' => true
                ]);
                return;
            }

            $this->telegramApi('answerCallbackQuery', ['callback_query_id' => $cbId]);

            $participants = $this->db->getParticipantsByContest($contestId);

            
            $this->db->endContest($contestId);

            $resText = "🏆 <b>KONKURS NATIJALARI</b> 🏆\n\n";

            if (empty($participants)) {
                $resText .= "<i>Hozircha ishtirokchilar yo'q.</i>";
            } else {
                $medals = ["🥇", "🥈", "🥉"];
                $idx = 0;
                foreach ($participants as $p) {
                    $icon = isset($medals[$idx]) ? $medals[$idx] : ($idx + 1) . ".";
                    $pName = htmlspecialchars(!empty($p['user_name']) ? $p['user_name'] : 'Ishtirokchi');
                    $resText .= $icon . " <b>" . $pName . "</b> — <b>" . (int)$p['votes_count'] . "</b> ovoz\n";
                    $idx++;
                }
            }

            $resText .= "\n🎉 <b>Konkurs rasman yakunlandi! Barcha g'oliblarni tabriklaymiz!</b>";

            $targetChatId = isset($cb['message']['chat']['id']) ? $cb['message']['chat']['id'] : $chatId;
            $replyMsgId = isset($cb['message']['message_id']) ? $cb['message']['message_id'] : ($contest ? $contest['post_message_id'] : null);

            $sendParams = [
                'chat_id' => $targetChatId,
                'text' => trim($resText),
                'parse_mode' => 'HTML'
            ];

            if ($replyMsgId) {
                $sendParams['reply_to_message_id'] = $replyMsgId;
            }

            $this->telegramApi('sendMessage', $sendParams);
            return;
        }
    }

    private function sendTopChannels($chatId, $editMessageId = null)
    {
        $topChannels = $this->db->getTopChannels(10);

        $txt = "🏆 <b>TOP 10 KANAL</b> 🏆\n\n";

        if (empty($topChannels)) {
            $txt .= "<i>Hozircha faol kanallar mavjud emas.</i>";
        } else {
            $medals = ["🥇", "🥈", "🥉"];
            $i = 0;
            foreach ($topChannels as $ch) {
                $cName = htmlspecialchars($ch['title']);
                $cUsername = !empty($ch['username']) ? "@" . ltrim($ch['username'], '@') : $cName;
                $totalContests = (int)$ch['total_contests'];
                $activeContests = (int)$ch['active_contests'];
                $totalParticipants = (int)$ch['total_participants'];
                $totalVotes = (int)$ch['total_votes'];

                $icon = isset($medals[$i]) ? $medals[$i] : ($i + 1) . ".";

                $txt .= "{$icon} <b>{$cUsername}</b>\n";
                $txt .= "🏆 Konkurslar: {$totalContests} ta | Aktiv: {$activeContests} ta\n";
                $txt .= "👥 Qatnashchilar: {$totalParticipants} ta | 📦 Ovozlar: {$totalVotes} ta\n\n";
                $i++;
            }
            $txt .= "<i>Reyting konkurslar, qatnashchilar va ovozlar bo'yicha hisoblanadi.</i>";
        }

        $keyboard = [
            'inline_keyboard' => [
                [['text' => "🔙 Orqaga", 'callback_data' => "back_to_main", 'style' => 'primary']]
            ]
        ];

        if ($editMessageId) {
            $this->telegramApi('editMessageText', [
                'chat_id' => $chatId,
                'message_id' => $editMessageId,
                'text' => $txt,
                'parse_mode' => 'HTML',
                'reply_markup' => json_encode($keyboard)
            ]);
        } else {
            $this->telegramApi('sendMessage', [
                'chat_id' => $chatId,
                'text' => $txt,
                'parse_mode' => 'HTML',
                'reply_markup' => json_encode($keyboard)
            ]);
        }
    }

    private function sendContestDetails($chatId, $contestId, $editMessageId = null)
    {
        $contest = $this->db->getContestById($contestId);
        if (!$contest) {
            $this->telegramApi('sendMessage', [
                'chat_id' => $chatId,
                'text' => "❌ Konkurs topilmadi.",
                'parse_mode' => 'HTML'
            ]);
            return;
        }

        $participants = $this->db->getParticipantsByContest($contestId);

        $chUsername = !empty($contest['channel_username']) ? "@" . ltrim($contest['channel_username'], '@') : htmlspecialchars($contest['channel_title']);
        $createdAt = isset($contest['created_at']) ? date('Y-m-d\TH:i', strtotime($contest['created_at'])) : date('Y-m-d\TH:i');
        $statusStr = (isset($contest['status']) && $contest['status'] === 'active') ? "✅ Aktiv" : "🔴 Yakunlangan";

        $txt = "🏆 <b>KONKURS MA'LUMOTLARI</b>\n\n";
        $txt .= "Kanal: {$chUsername}\n";
        $txt .= "Yaratilgan: {$createdAt}\n";
        $txt .= "Status: {$statusStr}\n\n";

        $pCount = count($participants);
        $txt .= "👥 <b>QATNASHCHILAR ({$pCount} ta):</b>\n\n";

        if (empty($participants)) {
            $txt .= "<i>Hozircha ishtirokchilar yo'q.</i>";
        } else {
            $i = 0;
            foreach ($participants as $p) {
                $pName = htmlspecialchars($p['user_name']);
                $votesCount = (int)$p['votes_count'];
                $icon = ($i < 3) ? "🏅" : ($i + 1) . ".";

                $txt .= "{$icon} <b>{$pName}</b> — {$votesCount} ovoz\n";

                $voters = $this->db->getVotesByParticipant($p['id']);
                if (!empty($voters)) {
                    $voterList = [];
                    foreach ($voters as $v) {
                        if (!empty($v['voter_username'])) {
                            $voterList[] = "@" . ltrim($v['voter_username'], '@');
                        } elseif (!empty($v['voter_name'])) {
                            $voterList[] = htmlspecialchars($v['voter_name']);
                        } else {
                            $voterList[] = "Ishtirokchi (" . $v['voter_id'] . ")";
                        }
                    }
                    $txt .= "   Ovoz berganlar: " . implode(', ', $voterList) . "\n\n";
                } else {
                    $txt .= "   Ovoz berganlar: —\n\n";
                }

                $i++;
            }
        }

        $keyboard = [
            'inline_keyboard' => [
                [['text' => "🔙 Asosiy Menyu", 'callback_data' => "back_to_main", 'style' => 'primary']]
            ]
        ];

        if ($editMessageId) {
            $this->telegramApi('editMessageText', [
                'chat_id' => $chatId,
                'message_id' => $editMessageId,
                'text' => trim($txt),
                'parse_mode' => 'HTML',
                'reply_markup' => json_encode($keyboard)
            ]);
        } else {
            $this->telegramApi('sendMessage', [
                'chat_id' => $chatId,
                'text' => trim($txt),
                'parse_mode' => 'HTML',
                'reply_markup' => json_encode($keyboard)
            ]);
        }
    }

    private function promptJoinContest($chatId, $userId, $contestId, $userObj)
    {
        if ($contestId <= 0) {
            $this->telegramApi('sendMessage', [
                'chat_id' => $chatId,
                'text' => "❌ Noto'g'ri konkurs havolasi.",
                'parse_mode' => 'HTML'
            ]);
            return;
        }

        $contest = $this->db->getContestById($contestId);
        if (!$contest) {
            $this->telegramApi('sendMessage', [
                'chat_id' => $chatId,
                'text' => "❌ Ushbu konkurs ma'lumotlar bazasidan topilmadi.",
                'parse_mode' => 'HTML'
            ]);
            return;
        }

        if (isset($contest['status']) && $contest['status'] !== 'active') {
            $this->telegramApi('sendMessage', [
                'chat_id' => $chatId,
                'text' => "❌ Ushbu konkurs allaqachon yakunlangan.",
                'parse_mode' => 'HTML'
            ]);
            return;
        }

        if (!empty($contest['channel_id'])) {
            if (!$this->checkUserSubscribed($userId, $contest['channel_id'])) {
                $chTitle = htmlspecialchars($contest['channel_title']);
                $chUname = !empty($contest['channel_username']) ? "@" . ltrim($contest['channel_username'], '@') : null;
                $chLink = $chUname ? "https://t.me/" . ltrim($chUname, '@') : "#";

                $msg = "⚠️ <b>Konkursda qatnashish uchun avval «{$chTitle}» kanaliga obuna bo'lishingiz kerak!</b>";
                $keyboard = [
                    'inline_keyboard' => [
                        [['text' => "📢 Kanalga obuna bo'lish", 'url' => $chLink, 'style' => 'primary']],
                        [['text' => "✅ Obunani tekshirish", 'url' => "https://t.me/" . $this->botUsername . "?start=join_" . $contestId, 'style' => 'success']]
                    ]
                ];
                $this->telegramApi('sendMessage', [
                    'chat_id' => $chatId,
                    'text' => $msg,
                    'parse_mode' => 'HTML',
                    'reply_markup' => json_encode($keyboard)
                ]);
                return;
            }
        }

        $existing = $this->db->getParticipant($contestId, $userId);
        if ($existing) {
            $shareUrl = "https://t.me/" . $this->botUsername . "?start=vote_" . $contestId . "_" . $existing['id'];
            $txt = "❌ <b>Siz allaqachon ishtirokchisiz!</b>\n\n";
            $txt .= "📊 Sizdagi ovozlar soni: <b>" . $existing['votes_count'] . " ta</b>\n\n";
            $txt .= "🔗 <b>Ovoz yig'ish uchun shaxsiy havolangiz:</b>\n<code>{$shareUrl}</code>\n\n";
            $txt .= "Ushbu linkni do'stlaringizga tarqating!";

            $keyboard = [
                'inline_keyboard' => [
                    [['text' => "🚀 Linkni Ulashish", 'url' => "https://t.me/share/url?url=" . urlencode($shareUrl) . "&text=" . urlencode("Menga ovoz bering! 🏆"), 'style' => 'success']]
                ]
            ];

            $this->telegramApi('sendMessage', [
                'chat_id' => $chatId,
                'text' => $txt,
                'parse_mode' => 'HTML',
                'reply_markup' => json_encode($keyboard)
            ]);
            return;
        }

        $userName = !empty($userObj['username']) ? "@" . ltrim($userObj['username'], '@') : (isset($userObj['first_name']) ? $userObj['first_name'] : 'Ishtirokchi');
        if (empty($userObj['username']) && isset($userObj['last_name'])) {
            $userName .= ' ' . $userObj['last_name'];
        }

        $participantId = $this->db->addParticipant($contestId, $userId, $userName, 'text', null, null);
        $this->db->clearState($userId);

        $this->updateContestPost($contestId);

        $shareUrl = "https://t.me/" . $this->botUsername . "?start=vote_" . $contestId . "_" . $participantId;

        $txt = "✅ <b>Konkursga qo'shildingiz!</b>\n\n";
        $txt .= "🔗 <b>Sizning shaxsiy ovoz yig'ish havolangiz:</b>\n<code>{$shareUrl}</code>\n\n";
        $txt .= "Ushbu havolani do'stlaringizga yuboring va ovoz yig'ing!";

        $keyboard = [
            'inline_keyboard' => [
                [['text' => "🚀 Linkni Ulashish", 'url' => "https://t.me/share/url?url=" . urlencode($shareUrl) . "&text=" . urlencode("Menga ovoz bering! 🏆"), 'style' => 'success']]
            ]
        ];

        $this->telegramApi('sendMessage', [
            'chat_id' => $chatId,
            'text' => $txt,
            'parse_mode' => 'HTML',
            'reply_markup' => json_encode($keyboard)
        ]);
    }

    private function processParticipantSubmission($message, $contestId)
    {
        $chatId = $message['chat']['id'];
        $userId = $message['from']['id'];
        $userObj = $message['from'];
        $userName = !empty($userObj['username']) ? "@" . ltrim($userObj['username'], '@') : (isset($userObj['first_name']) ? $userObj['first_name'] : 'Ishtirokchi');
        if (empty($userObj['username']) && isset($userObj['last_name'])) {
            $userName .= ' ' . $userObj['last_name'];
        }

        $mediaType = 'text';
        $fileId = null;
        $caption = isset($message['caption']) ? $message['caption'] : null;

        if (isset($message['photo'])) {
            $mediaType = 'photo';
            $photoArr = $message['photo'];
            $fileId = end($photoArr)['file_id'];
        } elseif (isset($message['audio'])) {
            $mediaType = 'audio';
            $fileId = $message['audio']['file_id'];
        } elseif (isset($message['voice'])) {
            $mediaType = 'voice';
            $fileId = $message['voice']['file_id'];
        }

        $participantId = $this->db->addParticipant($contestId, $userId, $userName, $mediaType, $fileId, $caption);
        $this->db->clearState($userId);

        $this->updateContestPost($contestId);

        $shareUrl = "https://t.me/" . $this->botUsername . "?start=vote_" . $contestId . "_" . $participantId;

        $txt = "🎉 <b>Tabriklaymiz! Siz konkursga muvaffaqiyatli qo'shildingiz!</b>\n\n";
        $txt .= "🔗 <b>Sizning shaxsiy ovoz yig'ish havolangiz:</b>\n<code>{$shareUrl}</code>\n\n";
        $txt .= "Ushbu havolani do'stlaringizga yuboring va ovoz yig'ing!";

        $keyboard = [
            'inline_keyboard' => [
                [['text' => "🚀 Linkni Ulashish", 'url' => "https://t.me/share/url?url=" . urlencode($shareUrl) . "&text=" . urlencode("Menga ovoz bering! 🏆"), 'style' => 'success']]
            ]
        ];

        $this->telegramApi('sendMessage', [
            'chat_id' => $chatId,
            'text' => $txt,
            'parse_mode' => 'HTML',
            'reply_markup' => json_encode($keyboard)
        ]);
    }

    private function processVote($chatId, $userId, $contestId, $participantId, $userObj = null)
    {
        $contest = $this->db->getContestById($contestId);
        if (!$contest) {
            $this->telegramApi('sendMessage', [
                'chat_id' => $chatId,
                'text' => "❌ Konkurs topilmadi.",
                'parse_mode' => 'HTML'
            ]);
            return;
        }

        if (isset($contest['status']) && $contest['status'] !== 'active') {
            $this->telegramApi('sendMessage', [
                'chat_id' => $chatId,
                'text' => "🔴 <b>Ushbu konkurs allaqachon yakunlangan! Ovoz berish to'xtatilgan.</b>",
                'parse_mode' => 'HTML'
            ]);
            return;
        }

        $participant = $this->db->getParticipantById($participantId);
        if (!$participant) {
            $this->telegramApi('sendMessage', [
                'chat_id' => $chatId,
                'text' => "❌ Ishtirokchi topilmadi.",
                'parse_mode' => 'HTML'
            ]);
            return;
        }

        if ((string)$participant['user_id'] === (string)$userId) {
            $this->telegramApi('sendMessage', [
                'chat_id' => $chatId,
                'text' => "❌ <b>O'zingizga ovoz bera olmaysiz!</b>",
                'parse_mode' => 'HTML'
            ]);
            return;
        }
        if ($contest && !empty($contest['channel_id'])) {
            if (!$this->checkUserSubscribed($userId, $contest['channel_id'])) {
                $chTitle = htmlspecialchars($contest['channel_title']);
                $chUname = !empty($contest['channel_username']) ? "@" . ltrim($contest['channel_username'], '@') : null;
                $chLink = $chUname ? "https://t.me/" . ltrim($chUname, '@') : "#";

                $msg = "⚠️ <b>Ovoz berish uchun avval «{$chTitle}» kanaliga obuna bo'lishingiz kerak!</b>";
                $keyboard = [
                    'inline_keyboard' => [
                        [['text' => "📢 Kanalga obuna bo'lish", 'url' => $chLink, 'style' => 'primary']],
                        [['text' => "✅ Obunani tekshirish & Ovoz berish", 'url' => "https://t.me/" . $this->botUsername . "?start=vote_" . $contestId . "_" . $participantId, 'style' => 'success']]
                    ]
                ];

                $this->telegramApi('sendMessage', [
                    'chat_id' => $chatId,
                    'text' => $msg,
                    'parse_mode' => 'HTML',
                    'reply_markup' => json_encode($keyboard)
                ]);
                return;
            }
        }

        $voterUsername = (is_array($userObj) && !empty($userObj['username'])) ? $userObj['username'] : null;
        $voterName = (is_array($userObj) && isset($userObj['first_name'])) ? $userObj['first_name'] : 'Ishtirokchi';
        if (is_array($userObj) && empty($userObj['username']) && isset($userObj['last_name'])) {
            $voterName .= ' ' . $userObj['last_name'];
        }

        $success = $this->db->addVote($contestId, $participantId, $userId, $voterUsername, $voterName);

        if ($success) {
            $this->updateContestPost($contestId);
            $pName = htmlspecialchars($participant['user_name']);
            $txt = "🎉 <b>Ovozingiz «{$pName}» uchun muvaffaqiyatli qabul qilindi!</b>";
            $this->telegramApi('sendMessage', [
                'chat_id' => $chatId,
                'text' => $txt,
                'parse_mode' => 'HTML'
            ]);
            $this->sendContestDetails($chatId, $contestId);
        } else {
            $this->telegramApi('sendMessage', [
                'chat_id' => $chatId,
                'text' => "⚠️ <b>Siz ushbu konkursda allaqachon ovoz bergansiz!</b>",
                'parse_mode' => 'HTML'
            ]);
        }
    }

    private function updateContestPost($contestId)
    {
        $contest = $this->db->getContestById($contestId);
        if (!$contest || empty($contest['channel_id']) || empty($contest['post_message_id'])) {
            return;
        }

        $participants = $this->db->getContestParticipants($contestId);
        $joinUrl = "https://t.me/" . $this->botUsername . "?start=join_" . $contestId;
        $resultsUrl = "https://t.me/" . $this->botUsername . "?start=contest_" . $contestId;

        $keyboard = ['inline_keyboard' => []];

        foreach ($participants as $p) {
            $pName = !empty($p['user_name']) ? $p['user_name'] : 'Ishtirokchi';
            $voteUrl = "https://t.me/" . $this->botUsername . "?start=vote_" . $contestId . "_" . $p['id'];
            $btnText = "{$pName} — " . $p['votes_count'] . " 🗳";
            $keyboard['inline_keyboard'][] = [
                ['text' => $btnText, 'url' => $voteUrl, 'style' => 'primary']
            ];
        }

        $keyboard['inline_keyboard'][] = [
            ['text' => "🏆 Konkursga Qo'shilish ➕", 'url' => $joinUrl, 'style' => 'success']
        ];
        $keyboard['inline_keyboard'][] = [
            ['text' => "📊 Natijalar", 'callback_data' => "results_" . $contestId, 'style' => 'danger']
        ];

        $postText = "<blockquote>🏆 <b>BATL Boshlandi🥳</b>\n\n";
        $postText .= "❗ Konkurs shartlari shu kanalga obuna bo'lish va do'stlaringiz sizga ovoz berishini so'rashdan iborat. Agar kanalga qo'shilib ovoz berib chiqib ketsa ovozi avtomatik olib tashlanadi ⛔\n\n";
        $postText .= "🎁 Konkursga qo'yilgan yutuqlar hozircha sir 🤫\n\n";
        $postText .= "➕ Konkursga qo'shilish uchun quyidagi tugmani bosing 👇</blockquote>";

        $this->telegramApi('editMessageText', [
            'chat_id' => $contest['channel_id'],
            'message_id' => $contest['post_message_id'],
            'text' => $postText,
            'parse_mode' => 'HTML',
            'reply_markup' => json_encode($keyboard)
        ]);
    }

    private function processCheckChannelInput($chatId, $userId, $message)
    {
        $this->db->clearState($userId);

        $contest = null;

        if (isset($message['forward_from_chat'])) {
            $fChannelId = $message['forward_from_chat']['id'];
            if (isset($message['forward_from_message_id'])) {
                $fMsgId = $message['forward_from_message_id'];
                $contest = $this->db->getContestByPostMessage($fChannelId, $fMsgId);
            }

            if (!$contest) {
                $contest = $this->db->getActiveContestByChannel($fChannelId);
            }
        }

        if ($contest) {
            $this->sendContestDetails($chatId, $contest['id']);
        } else {
            $this->telegramApi('sendMessage', [
                'chat_id' => $chatId,
                'text' => "❌ Bu post uchun konkurs topilmadi. Faqat #boshlash bilan yaratilgan konkurs postlari tekshiriladi.",
                'parse_mode' => 'HTML'
            ]);
        }
    }

    private function sendAdminPanel($chatId, $editMessageId = null)
    {
        $txt = "👑 <b>BOT ADMIN PANEL</b>\n\n";
        $txt .= "Kerakli bo'limni tanlang:";

        $keyboard = [
            'inline_keyboard' => [
                [
                    ['text' => "📊 Bot Statistikasi", 'callback_data' => "admin_stats", 'style' => 'primary'],
                    ['text' => "📢 Majburiy Kanallar", 'callback_data' => "admin_channels_menu", 'style' => 'primary']
                ],
                [
                    ['text' => "📣 Kanallarga Xabar", 'callback_data' => "admin_broadcast_channels", 'style' => 'success'],
                    ['text' => "🔙 Asosiy Menyu", 'callback_data' => "back_to_main", 'style' => 'primary']
                ]
            ]
        ];

        if ($editMessageId) {
            $this->telegramApi('editMessageText', [
                'chat_id' => $chatId,
                'message_id' => $editMessageId,
                'text' => $txt,
                'parse_mode' => 'HTML',
                'reply_markup' => json_encode($keyboard)
            ]);
        } else {
            $this->telegramApi('sendMessage', [
                'chat_id' => $chatId,
                'text' => $txt,
                'parse_mode' => 'HTML',
                'reply_markup' => json_encode($keyboard)
            ]);
        }
    }

    private function sendAdminChannelsMenu($chatId, $editMessageId = null)
    {
        $mandChannels = $this->db->getMandatoryChannels();

        $txt = "📢 <b>MAJBURIY KANALLAR BO'LIMI</b>\n\n";
        $txt .= "Hozirda <b>" . count($mandChannels) . " ta</b> majburiy obuna kanali sozlangay.\n\n";
        $txt .= "Kerakli bo'limni tanlang:";

        $keyboard = [
            'inline_keyboard' => [
                [
                    ['text' => "📋 Kanallar Ro'yxati", 'callback_data' => "admin_list_channels", 'style' => 'primary']
                ],
                [
                    ['text' => "➕ Kanal qo'shish", 'callback_data' => "admin_add_channel", 'style' => 'success'],
                    ['text' => "🗑 Kanal o'chirish", 'callback_data' => "admin_del_channel", 'style' => 'danger']
                ],
                [
                    ['text' => "⬅️ Admin Panelga Qaytish", 'callback_data' => "admin_panel", 'style' => 'primary']
                ]
            ]
        ];

        if ($editMessageId) {
            $this->telegramApi('editMessageText', [
                'chat_id' => $chatId,
                'message_id' => $editMessageId,
                'text' => $txt,
                'parse_mode' => 'HTML',
                'reply_markup' => json_encode($keyboard)
            ]);
        } else {
            $this->telegramApi('sendMessage', [
                'chat_id' => $chatId,
                'text' => $txt,
                'parse_mode' => 'HTML',
                'reply_markup' => json_encode($keyboard)
            ]);
        }
    }

    private function sendAdminListChannels($chatId, $editMessageId = null)
    {
        $mandChannels = $this->db->getMandatoryChannels();

        $txt = "📋 <b>MAJBURIY KANALLAR RO'YXATI</b> (" . count($mandChannels) . " ta)\n\n";

        if (empty($mandChannels)) {
            $txt .= "<i>Hozircha majburiy obuna kanallari yo'q.</i>\n\n";
        } else {
            $i = 1;
            foreach ($mandChannels as $ch) {
                $uname = !empty($ch['username']) ? "@" . ltrim($ch['username'], '@') : "Shaxsiy havola";
                $txt .= "{$i}. 📢 <b>" . htmlspecialchars($ch['title']) . "</b> ({$uname})\n";
                $i++;
            }
            $txt .= "\n";
        }

        $keyboard = [
            'inline_keyboard' => [
                [
                    ['text' => "➕ Kanal qo'shish", 'callback_data' => "admin_add_channel", 'style' => 'success'],
                    ['text' => "🗑 Kanal o'chirish", 'callback_data' => "admin_del_channel", 'style' => 'danger']
                ],
                [
                    ['text' => "⬅️ Kanallar Bo'limiga Qaytish", 'callback_data' => "admin_channels_menu", 'style' => 'primary']
                ]
            ]
        ];

        if ($editMessageId) {
            $this->telegramApi('editMessageText', [
                'chat_id' => $chatId,
                'message_id' => $editMessageId,
                'text' => $txt,
                'parse_mode' => 'HTML',
                'reply_markup' => json_encode($keyboard)
            ]);
        } else {
            $this->telegramApi('sendMessage', [
                'chat_id' => $chatId,
                'text' => $txt,
                'parse_mode' => 'HTML',
                'reply_markup' => json_encode($keyboard)
            ]);
        }
    }

    private function sendAdminStats($chatId, $editMessageId = null)
    {
        $stats = $this->db->getStats();

        $txt = "📊 <b>BOT STATISTIKASI</b> 📊\n\n";
        $txt .= "📢 <b>Ulangan kanallar:</b> " . $stats['total_channels'] . " ta\n";
        $txt .= "🏆 <b>Jami Batllar:</b> " . $stats['total_contests'] . " ta\n";
        $txt .= "  ├ 🟢 Aktiv: " . $stats['active_contests'] . " ta\n";
        $txt .= "  └ 🔴 Yakunlangan: " . $stats['ended_contests'] . " ta\n\n";
        $txt .= "👥 <b>Jami Qatnashchilar:</b> " . $stats['total_participants'] . " ta\n";
        $txt .= "🗳 <b>Jami Ovozlar:</b> " . $stats['total_votes'] . " ta\n";
        $txt .= "👤 <b>Unikal Ovoz Beruvchilar:</b> " . $stats['unique_voters'] . " ta\n";
        $txt .= "📢 <b>Majburiy Obuna Kanallari:</b> " . $stats['mandatory_channels'] . " ta";

        $keyboard = [
            'inline_keyboard' => [
                [['text' => "⬅️ Admin panelga qaytish", 'callback_data' => "admin_panel", 'style' => 'primary']]
            ]
        ];

        if ($editMessageId) {
            $this->telegramApi('editMessageText', [
                'chat_id' => $chatId,
                'message_id' => $editMessageId,
                'text' => $txt,
                'parse_mode' => 'HTML',
                'reply_markup' => json_encode($keyboard)
            ]);
        } else {
            $this->telegramApi('sendMessage', [
                'chat_id' => $chatId,
                'text' => $txt,
                'parse_mode' => 'HTML',
                'reply_markup' => json_encode($keyboard)
            ]);
        }
    }

    private function sendAdminDeleteChannelMenu($chatId, $editMessageId = null)
    {
        $mandChannels = $this->db->getMandatoryChannels();

        $txt = "🗑 <b>MAJBURIY KANALNI O'CHIRISH</b>\n\n";
        if (empty($mandChannels)) {
            $txt .= "O'chirish uchun kanallar mavjud emas.";
            $keyboard = [
                'inline_keyboard' => [
                    [['text' => "⬅️ Kanallar Bo'limiga Qaytish", 'callback_data' => "admin_channels_menu", 'style' => 'primary']]
                ]
            ];
        } else {
            $txt .= "O'chirmoqchi bo'lgan kanalingiz ustiga bosing:";
            $keyboard = ['inline_keyboard' => []];
            foreach ($mandChannels as $ch) {
                $keyboard['inline_keyboard'][] = [
                    ['text' => "❌ " . $ch['title'], 'callback_data' => "del_mand_" . $ch['id'], 'style' => 'danger']
                ];
            }
            $keyboard['inline_keyboard'][] = [
                ['text' => "⬅️ Kanallar Bo'limiga Qaytish", 'callback_data' => "admin_channels_menu", 'style' => 'primary']
            ];
        }

        if ($editMessageId) {
            $this->telegramApi('editMessageText', [
                'chat_id' => $chatId,
                'message_id' => $editMessageId,
                'text' => $txt,
                'parse_mode' => 'HTML',
                'reply_markup' => json_encode($keyboard)
            ]);
        } else {
            $this->telegramApi('sendMessage', [
                'chat_id' => $chatId,
                'text' => $txt,
                'parse_mode' => 'HTML',
                'reply_markup' => json_encode($keyboard)
            ]);
        }
    }

    private function processAddMandatoryChannelInput($chatId, $userId, $message)
    {
        $channelId = null;
        $title = null;
        $username = null;

        if (isset($message['forward_from_chat'])) {
            $channelId = $message['forward_from_chat']['id'];
            $title = $message['forward_from_chat']['title'];
            $username = isset($message['forward_from_chat']['username']) ? $message['forward_from_chat']['username'] : null;
        } else {
            $input = isset($message['text']) ? trim($message['text']) : '';
            if (empty($input)) {
                $this->telegramApi('sendMessage', [
                    'chat_id' => $chatId,
                    'text' => "❌ Noto'g'ri kiritish. Iltimos kanal postini forward qiling yoki username yuboring.",
                    'parse_mode' => 'HTML'
                ]);
                return;
            }

            $cleanUsername = ltrim($input, '@');
            if (strpos($cleanUsername, 't.me/') !== false) {
                $cleanUsername = explode('t.me/', $cleanUsername)[1];
                $cleanUsername = trim(explode('/', $cleanUsername)[0]);
            }

            $chatInfo = $this->telegramApi('getChat', ['chat_id' => '@' . $cleanUsername]);
            if ($chatInfo['ok'] && isset($chatInfo['result'])) {
                $channelId = $chatInfo['result']['id'];
                $title = $chatInfo['result']['title'];
                $username = isset($chatInfo['result']['username']) ? $chatInfo['result']['username'] : $cleanUsername;
            } else {
                $this->telegramApi('sendMessage', [
                    'chat_id' => $chatId,
                    'text' => "❌ Kanal topilmadi. Bot ushbu kanalda admin qilinganiga va username to'g'riligiga ishonch hosil qiling.",
                    'parse_mode' => 'HTML'
                ]);
                return;
            }
        }

        $this->db->addMandatoryChannel($channelId, $title, $username);
        $this->db->clearState($userId);

        $this->telegramApi('sendMessage', [
            'chat_id' => $chatId,
            'text' => "✅ <b>" . htmlspecialchars($title) . "</b> kanali majburiy obunalar ro'yxatiga muvaffaqiyatli qo'shildi!",
            'parse_mode' => 'HTML'
        ]);

        $this->sendAdminChannelsMenu($chatId);
    }

    private function processChannelBroadcastInput($chatId, $userId, $message)
    {
        

        $this->db->clearState($userId);
        if ((string)$userId !== (string)$chatId) {
            $this->db->clearState($chatId);
        }

        $statusMsg = $this->telegramApi('sendMessage', [
            'chat_id' => $chatId,
            'text' => "⏳ <b>Xabaringiz kanallarga tarqatilmoqda...</b>\n\n<i>Iltimos, jarayon yakunlanishini kuting.</i>",
            'parse_mode' => 'HTML'
        ]);

        $statusMsgId = ($statusMsg && isset($statusMsg['result']['message_id'])) ? $statusMsg['result']['message_id'] : null;

        $channels = $this->db->getAllChannels();
        $mandChannels = $this->db->getMandatoryChannels();

        $targetChannelIds = [];
        if (!empty($channels)) {
            foreach ($channels as $c) {
                if (!empty($c['channel_id'])) {
                    $targetChannelIds[(string)$c['channel_id']] = true;
                }
            }
        }
        if (!empty($mandChannels)) {
            foreach ($mandChannels as $mc) {
                if (!empty($mc['channel_id'])) {
                    $targetChannelIds[(string)$mc['channel_id']] = true;
                }
            }
        }

        

        if (empty($targetChannelIds)) {
            
            $noChanText = "⚠️ <b>Hozircha bot qo'shilgan yoki ro'yxatdan o'tgan hech qanday kanal topilmadi.</b>\n\nKanalda <code>#boshlash</code> posti joylanganda yoki Majburiy Kanallar bo'limida kanal qo'shilganda bot avtomatik kanallarni ro'yxatga oladi.";
            if ($statusMsgId) {
                $this->telegramApi('editMessageText', [
                    'chat_id' => $chatId,
                    'message_id' => $statusMsgId,
                    'text' => $noChanText,
                    'parse_mode' => 'HTML'
                ]);
            } else {
                $this->telegramApi('sendMessage', [
                    'chat_id' => $chatId,
                    'text' => $noChanText,
                    'parse_mode' => 'HTML'
                ]);
            }
            $this->sendAdminPanel($chatId);
            return;
        }

        $successCount = 0;
        $failCount = 0;

        foreach (array_keys($targetChannelIds) as $chId) {
            $res = $this->telegramApi('copyMessage', [
                'chat_id' => $chId,
                'from_chat_id' => $chatId,
                'message_id' => $message['message_id']
            ]);

            

            if ((!$res || !isset($res['ok']) || !$res['ok']) && isset($message['text'])) {
                $res = $this->telegramApi('sendMessage', [
                    'chat_id' => $chId,
                    'text' => $message['text'],
                    'parse_mode' => 'HTML'
                ]);
                
            }

            if ($res && isset($res['ok']) && $res['ok']) {
                $successCount++;
            } else {
                $failCount++;
                if (isset($res['description']) && (strpos($res['description'], 'kicked') !== false || strpos($res['description'], 'not a member') !== false || strpos($res['description'], 'not found') !== false || strpos($res['description'], 'Forbidden') !== false)) {
                    $this->db->removeChannel($chId);
                    
                }
            }
        }

        $reportText = "📣 <b>KANALLARGA XABAR TARQATILDI!</b>\n\n";
        $reportText .= "🟢 Muvaffaqiyatli jo'natildi: <b>{$successCount}</b> ta kanal\n";
        $reportText .= "🔴 Xatolik: <b>{$failCount}</b> ta kanal";

        

        if ($statusMsgId) {
            $this->telegramApi('editMessageText', [
                'chat_id' => $chatId,
                'message_id' => $statusMsgId,
                'text' => $reportText,
                'parse_mode' => 'HTML'
            ]);
        } else {
            $this->telegramApi('sendMessage', [
                'chat_id' => $chatId,
                'text' => $reportText,
                'parse_mode' => 'HTML'
            ]);
        }

        $this->sendAdminPanel($chatId);
    }

    public function checkUserSubscribed($userId, $channelId)
    {
        if (!$channelId) {
            return true;
        }

        $res = $this->telegramApi('getChatMember', [
            'chat_id' => $channelId,
            'user_id' => $userId
        ]);

        if ($res && isset($res['ok']) && $res['ok'] && isset($res['result']['status'])) {
            $status = $res['result']['status'];
            return in_array($status, ['creator', 'administrator', 'member']);
        }

        return false;
    }

    public function isChannelAdmin($userId, $channelId)
    {
        if ($this->isAdmin($userId)) {
            return true;
        }

        if (!$channelId) {
            return false;
        }

        $res = $this->telegramApi('getChatMember', [
            'chat_id' => $channelId,
            'user_id' => $userId
        ]);

        if ($res && isset($res['ok']) && $res['ok'] && isset($res['result']['status'])) {
            $status = $res['result']['status'];
            return in_array($status, ['creator', 'administrator']);
        }

        return false;
    }

    private function checkGlobalMandatorySubscription($userId)
    {
        if ($this->isAdmin($userId)) {
            return [];
        }

        $mandChannels = $this->db->getMandatoryChannels();
        if (empty($mandChannels)) {
            return [];
        }

        $unsubscribed = [];
        foreach ($mandChannels as $ch) {
            if (!$this->checkUserSubscribed($userId, $ch['channel_id'])) {
                $unsubscribed[] = $ch;
            }
        }

        return $unsubscribed;
    }

    private function promptMandatorySubscription($chatId, $unsubscribedChannels, $editMessageId = null)
    {
        $txt = "⚠️ <b>BOTDAN FOYDALANISH UCHUN QUYIDAGI KANALLARGA OBUNA BO'LING!</b>\n\n";
        $txt .= "Botdan foydalanishni davom ettirish uchun barcha majburiy obuna kanallariga a'zo bo'ling va «✅ Obunani tekshirish» tugmasini bosing:\n\n";

        $keyboard = ['inline_keyboard' => []];
        $i = 1;

        foreach ($unsubscribedChannels as $ch) {
            $cName = htmlspecialchars($ch['title']);
            $txt .= "{$i}. 📢 <b>{$cName}</b>\n";

            $url = "#";
            if (!empty($ch['username'])) {
                $url = "https://t.me/" . ltrim($ch['username'], '@');
            } elseif (!empty($ch['invite_link'])) {
                $url = $ch['invite_link'];
            }

            $keyboard['inline_keyboard'][] = [
                ['text' => "📢 {$cName}", 'url' => $url, 'style' => 'primary']
            ];
            $i++;
        }

        $keyboard['inline_keyboard'][] = [
            ['text' => "✅ Obunani tekshirish", 'callback_data' => "check_global_sub", 'style' => 'success']
        ];

        if ($editMessageId) {
            $this->telegramApi('editMessageText', [
                'chat_id' => $chatId,
                'message_id' => $editMessageId,
                'text' => $txt,
                'parse_mode' => 'HTML',
                'reply_markup' => json_encode($keyboard)
            ]);
        } else {
            $this->telegramApi('sendMessage', [
                'chat_id' => $chatId,
                'text' => $txt,
                'parse_mode' => 'HTML',
                'reply_markup' => json_encode($keyboard)
            ]);
        }
    }

    private function isAdmin($userId)
    {
        $adminId = isset($this->config['admin_id']) ? (string)$this->config['admin_id'] : '';
        if (empty($adminId)) {
            return false;
        }
        return (string)$userId === $adminId;
    }

}

$bot = new KonkursBot();

$content = file_get_contents("php://input");
if (!empty($content)) {
    
    $update = json_decode($content, true);
    if ($update) {
        $bot->handleUpdate($update);
    }
}

