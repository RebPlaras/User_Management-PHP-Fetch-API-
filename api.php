<?php
session_start();

// Database connection
$conn = new mysqli('localhost', 'root', '', 'plaras_fetchapi');

if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

$action = isset($_GET['action']) ? $_GET['action'] : '';

switch ($action) {
    case 'register':
        $username = $_POST['username'];
        $firstname = $_POST['firstname'];
        $lastname = $_POST['lastname'];
        $password = $_POST['password'];

        if (empty($username) || empty($firstname) || empty($lastname) || empty($password)) {
            echo json_encode(['error' => 'All fields are required']);
            break;
        }

        $stmt = $conn->prepare('SELECT id FROM users WHERE username = ?');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            echo json_encode(['error' => 'Username already exists']);
            break;
        }

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare('INSERT INTO users (username, firstname, lastname, password) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('ssss', $username, $firstname, $lastname, $hashed_password);

        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['error' => 'Something went wrong']);
        }

        break;
    case 'login':
        $username = $_POST['username'];
        $password = $_POST['password'];

        if (empty($username) || empty($password)) {
            echo json_encode(['error' => 'All fields are required']);
            break;
        }

        $stmt = $conn->prepare('SELECT id, username, password, is_admin FROM users WHERE username = ?');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['is_admin'] = $user['is_admin'];
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['error' => 'Invalid username or password']);
            }
        } else {
            echo json_encode(['error' => 'Invalid username or password']);
        }

        break;
    case 'get_all_users':
        $result = $conn->query('SELECT id, username, firstname, lastname, is_admin, date_added FROM users');
        $users = [];
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
        echo json_encode($users);
        break;
    case 'add_user':
        $username = $_POST['username'];
        $firstname = $_POST['firstname'];
        $lastname = $_POST['lastname'];
        $password = $_POST['password'];
        $is_admin = isset($_POST['is_admin']) ? 1 : 0;

        if (empty($username) || empty($firstname) || empty($lastname) || empty($password)) {
            echo json_encode(['error' => 'All fields are required']);
            break;
        }

        $stmt = $conn->prepare('SELECT id FROM users WHERE username = ?');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            echo json_encode(['error' => 'Username already exists']);
            break;
        }

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare('INSERT INTO users (username, firstname, lastname, password, is_admin) VALUES (?, ?, ?, ?, ?)');
        $stmt->bind_param('ssssi', $username, $firstname, $lastname, $hashed_password, $is_admin);

        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['error' => 'Something went wrong']);
        }

        break;
    default:
        echo json_encode(['error' => 'Invalid action']);
        break;
}

$conn->close();
?>