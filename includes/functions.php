<?php
// ============================================================
// Innovate Ethiopia - Full Functions (No Database)
// ============================================================

define('DATA_DIR', __DIR__ . '/../data/');
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('LANG_DIR', __DIR__ . '/../languages/');

define('USERS_FILE', DATA_DIR . 'users.json');
define('MESSAGES_FILE', DATA_DIR . 'messages.json');
define('SETTINGS_FILE', DATA_DIR . 'settings.json');
define('IDEAS_FILE', DATA_DIR . 'ideas.json');
define('STARTUPS_FILE', DATA_DIR . 'startups.json');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ============================================================
// መረጃ ማግኘት እና ማስቀመጥ
// ============================================================
function getData($file)
{
    if (file_exists($file)) {
        $content = file_get_contents($file);
        return json_decode($content, true) ?: [];
    }
    return [];
}

function saveData($file, $data)
{
    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    return file_put_contents($file, $json) !== false;
}

// ============================================================
// ቋንቋ (10 Languages)
// ============================================================
function getLanguages()
{
    return [
        'am' => 'አማርኛ',
        'en' => 'English',
        'or' => 'Oromiffa',
        'ti' => 'ትግርኛ',
        'so' => 'Soomaali',
        'af' => 'Afar',
        'sid' => 'Sidaamu',
        'wal' => 'Wolayttato',
        'had' => 'Hadiyya',
        'kem' => 'Kembata'
    ];
}

function getCurrentLang()
{
    $lang = $_GET['lang'] ?? $_SESSION['lang'] ?? 'am';
    $allowed = array_keys(getLanguages());
    return in_array($lang, $allowed) ? $lang : 'am';
}

function __($key)
{
    $lang = getCurrentLang();
    $langFile = LANG_DIR . $lang . '.php';
    if (file_exists($langFile)) {
        $translations = include $langFile;
        return $translations[$key] ?? $key;
    }
    return $key;
}

// ============================================================
// ሃሳቦች (Ideas)
// ============================================================
function getIdeas()
{
    return getData(IDEAS_FILE);
}

function getPopularIdeas($limit = 3)
{
    $ideas = getIdeas();
    usort($ideas, function ($a, $b) {
        return ($b['votes'] ?? 0) - ($a['votes'] ?? 0);
    });
    return array_slice($ideas, 0, $limit);
}

function getStartups()
{
    return getData(STARTUPS_FILE);
}

// ============================================================
// ተጠቃሚ (User)
// ============================================================
function getUsers()
{
    return getData(USERS_FILE);
}

function getUserByEmail($email)
{
    foreach (getUsers() as $u) {
        if ($u['email'] === $email) return $u;
    }
    return null;
}

function getUserById($id)
{
    foreach (getUsers() as $u) {
        if ($u['id'] == $id) return $u;
    }
    return null;
}

function registerUser($data)
{
    if (getUserByEmail($data['email'])) {
        return ['success' => false, 'message' => 'ይህ ኢሜል ቀድሞ ተመዝግቧል'];
    }

    $users = getUsers();
    $newUser = [
        'id' => count($users) + 1,
        'fullname' => htmlspecialchars($data['fullname']),
        'email' => htmlspecialchars($data['email']),
        'phone' => htmlspecialchars($data['phone'] ?? ''),
        'location' => htmlspecialchars($data['location'] ?? ''),
        'password' => password_hash($data['password'], PASSWORD_DEFAULT),
        'role' => $data['role'] ?? 'customer',
        'fayda_card' => htmlspecialchars($data['fayda_card'] ?? ''),
        'what_i_do' => htmlspecialchars($data['what_i_do'] ?? ''),
        'created_at' => date('Y-m-d H:i:s'),
        'online' => false,
        'status' => 'active',
        'profile_image' => '',
        'last_login' => null
    ];
    $users[] = $newUser;
    saveData(USERS_FILE, $users);
    return ['success' => true, 'message' => 'ምዝገባ ተሳክቷል!'];
}

function loginUser($email, $password)
{
    $user = getUserByEmail($email);
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['fullname'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];

        $users = getUsers();
        foreach ($users as &$u) {
            if ($u['id'] == $user['id']) {
                $u['online'] = true;
                $u['last_login'] = date('Y-m-d H:i:s');
                break;
            }
        }
        saveData(USERS_FILE, $users);
        return ['success' => true, 'message' => 'እንኳን በደህና መጡ!'];
    }
    return ['success' => false, 'message' => 'ትክክል ያልሆነ ኢሜል ወይም የይለፍ ቃል'];
}

function logoutUser()
{
    if (isset($_SESSION['user_id'])) {
        $users = getUsers();
        foreach ($users as &$u) {
            if ($u['id'] == $_SESSION['user_id']) {
                $u['online'] = false;
                break;
            }
        }
        saveData(USERS_FILE, $users);
    }
    $_SESSION = [];
    session_destroy();
}

function isLoggedIn()
{
    return isset($_SESSION['user_id']);
}

function isAdmin()
{
    return isLoggedIn() && ($_SESSION['user_role'] ?? '') === 'admin';
}

function isCustomer()
{
    return isLoggedIn() && ($_SESSION['user_role'] ?? '') === 'customer';
}

function currentUser()
{
    if (isLoggedIn()) {
        return getUserById($_SESSION['user_id']);
    }
    return null;
}

function updateUser($id, $data)
{
    $users = getUsers();
    foreach ($users as &$u) {
        if ($u['id'] == $id) {
            foreach ($data as $key => $value) {
                if ($key !== 'id' && $key !== 'password') {
                    $u[$key] = htmlspecialchars($value);
                }
            }
            break;
        }
    }
    return saveData(USERS_FILE, $users);
}

// ============================================================
// መልእክት (Messages)
// ============================================================
function getMessages()
{
    return getData(MESSAGES_FILE);
}

function sendMessage($senderId, $senderName, $message, $receiverId = null)
{
    $messages = getMessages();
    $messages[] = [
        'id' => count($messages) + 1,
        'sender_id' => $senderId,
        'sender_name' => htmlspecialchars($senderName),
        'receiver_id' => $receiverId,
        'message' => htmlspecialchars($message),
        'timestamp' => date('Y-m-d H:i:s'),
        'read' => false
    ];
    return saveData(MESSAGES_FILE, $messages);
}

function getConversation($userId1, $userId2)
{
    $messages = getMessages();
    return array_filter($messages, function ($m) use ($userId1, $userId2) {
        return ($m['sender_id'] == $userId1 && $m['receiver_id'] == $userId2) ||
            ($m['sender_id'] == $userId2 && $m['receiver_id'] == $userId1);
    });
}

// ============================================================
// ፋይል መስቀል (Upload)
// ============================================================
function uploadFile($file, $userId)
{
    if (!file_exists(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0777, true);
    }

    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = 'user_' . $userId . '_' . time() . '.' . $ext;
    $target = UPLOAD_DIR . $filename;

    if (move_uploaded_file($file['tmp_name'], $target)) {
        return ['success' => true, 'filename' => $filename];
    }
    return ['success' => false, 'message' => 'ፋይል መስቀል አልተሳካም'];
}

// ============================================================
// ማሳወቂያ (Messages)
// ============================================================
function setMessage($message, $type = 'success')
{
    $_SESSION['message'] = $message;
    $_SESSION['message_type'] = $type;
}

function getMessage()
{
    if (isset($_SESSION['message']) && !empty($_SESSION['message'])) {
        $msg = $_SESSION['message'];
        $type = $_SESSION['message_type'] ?? 'info';
        unset($_SESSION['message']);
        unset($_SESSION['message_type']);
        return ['message' => $msg, 'type' => $type];
    }
    return null;
}

// ============================================================
// ስታቲስቲክስ (Stats)
// ============================================================
function getStats()
{
    $users = getUsers();
    $messages = getMessages();
    $online = array_filter($users, function ($u) {
        return $u['online'] === true;
    });

    return [
        'total_users' => count($users),
        'online_users' => count($online),
        'total_messages' => count($messages),
        'admin_count' => count(array_filter($users, function ($u) {
            return $u['role'] === 'admin';
        })),
        'customer_count' => count(array_filter($users, function ($u) {
            return $u['role'] === 'customer';
        }))
    ];
}
