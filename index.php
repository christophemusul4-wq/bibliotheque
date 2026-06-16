<?php
session_start();

// ------------------------------------------------------------
// PETITE APPLICATION DE BIBLIOTHEQUE - TP PHP / HTML / CSS
// Les donnees sont gardees dans des fichiers JSON pour eviter
// une base de donnees. Cela marche bien avec XAMPP en local.
// ------------------------------------------------------------

const DATA_DIR = __DIR__ . '/data';
const BOOKS_FILE = DATA_DIR . '/books.json';
const LOANS_FILE = DATA_DIR . '/loans.json';
const STUDENTS_FILE = DATA_DIR . '/students.json';

// Comptes fixes de l'administration.
// Les etudiants, eux, seront crees avec le formulaire d'inscription.
$staffUsers = [
    'bibliothecaire' => [
        'password' => 'fidele@12345',
        'role' => 'bibliothecaire',
        'name' => 'Fidele Masengo',
    ],
    'directeur' => [
        'password' => 'directeur@12345',
        'role' => 'directeur',
        'name' => 'Directeur',
    ],
];

function prepare_data_files()
{
    if (!is_dir(DATA_DIR)) {
        mkdir(DATA_DIR, 0777, true);
    }

    if (!file_exists(BOOKS_FILE)) {
        $books = [
            [
                'id' => uniqid('book_'),
                'title' => 'Introduction a la programmation PHP',
                'author' => 'Departement Informatique',
                'category' => 'Informatique',
                'total' => 5,
                'available' => 5,
                'created_at' => date('Y-m-d'),
            ],
            [
                'id' => uniqid('book_'),
                'title' => 'Comptabilite generale',
                'author' => 'UNIKAM Press',
                'category' => 'Gestion',
                'total' => 3,
                'available' => 3,
                'created_at' => date('Y-m-d'),
            ],
        ];
        save_json(BOOKS_FILE, $books);
    }

    if (!file_exists(LOANS_FILE)) {
        save_json(LOANS_FILE, []);
    }

    if (!file_exists(STUDENTS_FILE)) {
        save_json(STUDENTS_FILE, []);
    }
}

function load_json($file)
{
    if (!file_exists($file)) {
        return [];
    }

    $content = file_get_contents($file);
    $data = json_decode($content, true);

    if (is_array($data)) {
        return $data;
    }

    return [];
}

function save_json($file, $data)
{
    file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

function clean($value)
{
    return trim(htmlspecialchars($value, ENT_QUOTES, 'UTF-8'));
}

function show_message($message, $type = 'success')
{
    $_SESSION['message'] = $message;
    $_SESSION['message_type'] = $type;
    header('Location: index.php');
    exit;
}

function logged_user()
{
    if (isset($_SESSION['user'])) {
        return $_SESSION['user'];
    }

    return null;
}

function only_for($allowedRoles)
{
    $user = logged_user();

    if (!$user || !in_array($user['role'], $allowedRoles)) {
        header('Location: index.php');
        exit;
    }
}

function find_book($books, $bookId)
{
    foreach ($books as $book) {
        if ($book['id'] === $bookId) {
            return $book;
        }
    }

    return null;
}

function find_student_by_username($students, $username)
{
    foreach ($students as $student) {
        if (strtolower($student['username']) === strtolower($username)) {
            return $student;
        }
    }

    return null;
}

function text_contains($text, $search)
{
    return strpos(strtolower($text), strtolower($search)) !== false;
}

function starts_with($text, $start)
{
    return substr($text, 0, strlen($start)) === $start;
}

function month_label($month)
{
    $date = DateTime::createFromFormat('Y-m', $month);

    if ($date) {
        return $date->format('m/Y');
    }

    return date('m/Y');
}

prepare_data_files();

$action = $_POST['action'] ?? $_GET['action'] ?? '';

// ------------------------------------------------------------
// TRAITEMENT DES FORMULAIRES
// ------------------------------------------------------------

if ($action === 'register_student') {
    $name = clean($_POST['name'] ?? '');
    $matricule = clean($_POST['matricule'] ?? '');
    $username = clean($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name === '' || $matricule === '' || $username === '' || $password === '') {
        show_message('Veuillez remplir tous les champs pour creer le compte etudiant.', 'error');
    }

    if (strlen($password) < 4) {
        show_message('Le mot de passe etudiant doit avoir au moins 4 caracteres.', 'error');
    }

    if (isset($staffUsers[$username])) {
        show_message('Ce nom utilisateur est reserve a l administration.', 'error');
    }

    $students = load_json(STUDENTS_FILE);

    if (find_student_by_username($students, $username)) {
        show_message('Ce nom utilisateur existe deja.', 'error');
    }

    $students[] = [
        'id' => uniqid('student_'),
        'name' => $name,
        'matricule' => $matricule,
        'username' => $username,
        'password' => $password,
        'role' => 'etudiant',
        'created_at' => date('Y-m-d'),
    ];

    save_json(STUDENTS_FILE, $students);
    show_message('Compte etudiant cree. Vous pouvez maintenant vous connecter.');
}

if ($action === 'login') {
    $username = clean($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $students = load_json(STUDENTS_FILE);
    $student = find_student_by_username($students, $username);

    if (isset($staffUsers[$username]) && $staffUsers[$username]['password'] === $password) {
        $_SESSION['user'] = [
            'username' => $username,
            'name' => $staffUsers[$username]['name'],
            'role' => $staffUsers[$username]['role'],
        ];
        show_message('Connexion reussie. Bienvenue.');
    }

    if ($student && $student['password'] === $password) {
        $_SESSION['user'] = [
            'username' => $student['username'],
            'name' => $student['name'],
            'matricule' => $student['matricule'],
            'role' => 'etudiant',
        ];
        show_message('Connexion reussie. Bienvenue.');
    }

    show_message('Nom utilisateur ou mot de passe incorrect.', 'error');
}

if ($action === 'logout') {
    session_destroy();
    header('Location: index.php');
    exit;
}

if ($action === 'add_book') {
    only_for(['bibliothecaire']);

    $title = clean($_POST['title'] ?? '');
    $author = clean($_POST['author'] ?? '');
    $category = clean($_POST['category'] ?? '');
    $total = (int)($_POST['total'] ?? 1);

    if ($title === '' || $author === '' || $category === '' || $total < 1) {
        show_message('Tous les champs du livre sont obligatoires.', 'error');
    }

    $books = load_json(BOOKS_FILE);
    $books[] = [
        'id' => uniqid('book_'),
        'title' => $title,
        'author' => $author,
        'category' => $category,
        'total' => $total,
        'available' => $total,
        'created_at' => date('Y-m-d'),
    ];

    save_json(BOOKS_FILE, $books);
    show_message('Livre ajoute avec succes.');
}

if ($action === 'borrow') {
    only_for(['bibliothecaire']);

    $bookId = $_POST['book_id'] ?? '';
    $studentName = clean($_POST['student_name'] ?? '');
    $studentCode = clean($_POST['student_code'] ?? '');
    $returnDate = clean($_POST['return_date'] ?? '');

    if ($bookId === '' || $studentName === '' || $studentCode === '' || $returnDate === '') {
        show_message('Completez les informations de l emprunt.', 'error');
    }

    $books = load_json(BOOKS_FILE);
    $bookWasFound = false;

    foreach ($books as $key => $book) {
        if ($book['id'] === $bookId) {
            $bookWasFound = true;

            if ((int)$book['available'] <= 0) {
                show_message('Ce livre n est pas disponible.', 'error');
            }

            $books[$key]['available'] = (int)$book['available'] - 1;
            break;
        }
    }

    if (!$bookWasFound) {
        show_message('Livre introuvable.', 'error');
    }

    $loans = load_json(LOANS_FILE);
    $loans[] = [
        'id' => uniqid('loan_'),
        'book_id' => $bookId,
        'student_name' => $studentName,
        'student_code' => $studentCode,
        'borrowed_at' => date('Y-m-d'),
        'expected_return' => $returnDate,
        'returned_at' => '',
        'status' => 'en cours',
    ];

    save_json(BOOKS_FILE, $books);
    save_json(LOANS_FILE, $loans);
    show_message('Emprunt enregistre. Le stock est mis a jour automatiquement.');
}

if ($action === 'return_book') {
    only_for(['bibliothecaire']);

    $loanId = $_POST['loan_id'] ?? '';
    $loans = load_json(LOANS_FILE);
    $books = load_json(BOOKS_FILE);
    $bookId = '';

    foreach ($loans as $key => $loan) {
        if ($loan['id'] === $loanId && $loan['status'] === 'en cours') {
            $loans[$key]['status'] = 'retourne';
            $loans[$key]['returned_at'] = date('Y-m-d');
            $bookId = $loan['book_id'];
            break;
        }
    }

    if ($bookId === '') {
        show_message('Emprunt introuvable ou deja retourne.', 'error');
    }

    foreach ($books as $key => $book) {
        if ($book['id'] === $bookId) {
            $books[$key]['available'] = min((int)$book['total'], (int)$book['available'] + 1);
            break;
        }
    }

    save_json(LOANS_FILE, $loans);
    save_json(BOOKS_FILE, $books);
    show_message('Retour confirme. Le stock est mis a jour.');
}

// ------------------------------------------------------------
// DONNEES A AFFICHER SUR LA PAGE
// ------------------------------------------------------------

$user = logged_user();
$books = load_json(BOOKS_FILE);
$loans = load_json(LOANS_FILE);
$students = load_json(STUDENTS_FILE);
$search = clean($_GET['q'] ?? '');
$selectedMonth = clean($_GET['month'] ?? date('Y-m'));

$filteredBooks = [];
foreach ($books as $book) {
    $line = $book['title'] . ' ' . $book['author'] . ' ' . $book['category'];

    if ($search === '' || text_contains($line, $search)) {
        $filteredBooks[] = $book;
    }
}

$activeLoans = [];
$monthlyLoans = [];
$monthlyReturns = [];
$lateLoans = [];

foreach ($loans as $loan) {
    if ($loan['status'] === 'en cours') {
        $activeLoans[] = $loan;

        if ($loan['expected_return'] < date('Y-m-d')) {
            $lateLoans[] = $loan;
        }
    }

    if (starts_with($loan['borrowed_at'], $selectedMonth)) {
        $monthlyLoans[] = $loan;
    }

    if (!empty($loan['returned_at']) && starts_with($loan['returned_at'], $selectedMonth)) {
        $monthlyReturns[] = $loan;
    }
}

$totalStock = 0;
$availableStock = 0;
foreach ($books as $book) {
    $totalStock += (int)$book['total'];
    $availableStock += (int)$book['available'];
}

$message = $_SESSION['message'] ?? '';
$messageType = $_SESSION['message_type'] ?? 'success';
unset($_SESSION['message'], $_SESSION['message_type']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bibliotheque UNIKAM</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="topbar">
        <div>
            <p class="eyebrow">TP - GENIE LOGICIEL - Ir. Fidèle MASENGO</p>
            <h1>Gestion de la bibliotheque</h1>
        </div>

        <?php if ($user): ?>
            <div class="userbox">
                <span><?= clean($user['name']) ?></span>
                <strong><?= clean(ucfirst($user['role'])) ?></strong>
                <a class="button ghost" href="?action=logout">Quitter</a>
            </div>
        <?php endif; ?>
    </header>

    <main class="layout">
        <?php if ($message !== ''): ?>
            <div class="alert <?= $messageType ?>"><?= $message ?></div>
        <?php endif; ?>

        <?php if (!$user): ?>
            <section class="auth-grid">
                <div class="login-panel">
                    <p class="eyebrow">Connexion</p>
                    <h2>Entrer dans l application</h2>
                    <p class="muted">Le bibliothecaire et le directeur ont des comptes precrées.</p>

                    <form method="post" class="form">
                        <input type="hidden" name="action" value="login">
                        <label>Nom utilisateur
                            <input name="username" required placeholder="saisissez votre nom d'utilisateur">
                        </label>
                        <label>Mot de passe
                            <input type="password" name="password" required placeholder="Mot de passe">
                        </label>
                        <button class="button primary" type="submit">Se connecter</button>
                    </form>

                    <div class="credentials">
                       
                    </div>
                </div>

                <div class="login-panel">
                    <p class="eyebrow">Compte etudiant</p>
                    <h2>Creer un compte</h2>
                    <p class="muted">Veuillez créer un compte pour pouvoir chercher un livre</p>

                    <form method="post" class="form">
                        <input type="hidden" name="action" value="register_student">
                        <label>Nom complet
                            <input name="name" required placeholder="Nom de l etudiant">
                        </label>
                        <label>Matricule
                            <input name="matricule" required placeholder="Matricule">
                        </label>
                        <label>Nom utilisateur
                            <input name="username" required placeholder="ex: Chris0044">
                        </label>
                        <label>Mot de passe
                            <input type="password" name="password" required placeholder="Minimum 4 caracteres">
                        </label>
                        <button class="button primary" type="submit">Creer le compte</button>
                    </form>
                </div>
            </section>
        <?php else: ?>
            <section class="stats">
                <article><span>Livres differents</span><strong><?= count($books) ?></strong></article>
                <article><span>Exemplaires</span><strong><?= $totalStock ?></strong></article>
                <article><span>Disponibles</span><strong><?= $availableStock ?></strong></article>
                <article><span>Emprunts en cours</span><strong><?= count($activeLoans) ?></strong></article>
            </section>

            <section class="toolbar">
                <form method="get" class="search">
                    <input type="search" name="q" value="<?= $search ?>" placeholder="Chercher par titre, auteur ou categorie">
                    <button class="button primary" type="submit">Chercher</button>
                </form>
            </section>

            <?php if ($user['role'] === 'bibliothecaire'): ?>
                <section class="grid two">
                    <div class="panel">
                        <h2>Ajouter un livre</h2>
                        <form method="post" class="form">
                            <input type="hidden" name="action" value="add_book">
                            <label>Titre <input name="title" required></label>
                            <label>Auteur <input name="author" required></label>
                            <label>Categorie <input name="category" required></label>
                            <label>Nombre d exemplaires <input type="number" name="total" min="1" value="1" required></label>
                            <button class="button primary" type="submit">Ajouter</button>
                        </form>
                    </div>

                    <div class="panel">
                        <h2>Enregistrer un emprunt</h2>
                        <form method="post" class="form">
                            <input type="hidden" name="action" value="borrow">
                            <label>Livre
                                <select name="book_id" required>
                                    <?php foreach ($books as $book): ?>
                                        <option value="<?= $book['id'] ?>" <?= (int)$book['available'] <= 0 ? 'disabled' : '' ?>>
                                            <?= $book['title'] ?> - <?= $book['available'] ?> disponible(s)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </label>
                            <label>Nom etudiant <input name="student_name" required></label>
                            <label>Matricule <input name="student_code" required></label>
                            <label>Date prevue de retour <input type="date" name="return_date" required></label>
                            <button class="button primary" type="submit">Enregistrer</button>
                        </form>
                    </div>
                </section>
            <?php endif; ?>

            <section class="panel">
                <div class="section-head">
                    <div>
                        <p class="eyebrow">Catalogue</p>
                        <h2>Livres</h2>
                    </div>
                    <span class="muted"><?= count($filteredBooks) ?> resultat(s)</span>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Titre</th>
                                <th>Auteur</th>
                                <th>Categorie</th>
                                <th>Stock</th>
                                <th>Disponibilite</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($filteredBooks as $book): ?>
                                <tr>
                                    <td><?= $book['title'] ?></td>
                                    <td><?= $book['author'] ?></td>
                                    <td><?= $book['category'] ?></td>
                                    <td><?= $book['available'] ?> / <?= $book['total'] ?></td>
                                    <td>
                                        <span class="badge <?= (int)$book['available'] > 0 ? 'ok' : 'danger' ?>">
                                            <?= (int)$book['available'] > 0 ? 'Disponible' : 'Indisponible' ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <?php if ($user['role'] === 'bibliothecaire'): ?>
                <section class="panel">
                    <div class="section-head">
                        <div>
                            <p class="eyebrow">Suivi</p>
                            <h2>Emprunts en cours</h2>
                        </div>
                    </div>

                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Livre</th>
                                    <th>Etudiant</th>
                                    <th>Sortie</th>
                                    <th>Retour prevu</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($activeLoans as $loan): ?>
                                    <?php $book = find_book($books, $loan['book_id']); ?>
                                    <tr>
                                        <td><?= $book ? $book['title'] : 'Livre supprime' ?></td>
                                        <td><?= $loan['student_name'] ?> (<?= $loan['student_code'] ?>)</td>
                                        <td><?= $loan['borrowed_at'] ?></td>
                                        <td class="<?= $loan['expected_return'] < date('Y-m-d') ? 'text-danger' : '' ?>"><?= $loan['expected_return'] ?></td>
                                        <td>
                                            <form method="post">
                                                <input type="hidden" name="action" value="return_book">
                                                <input type="hidden" name="loan_id" value="<?= $loan['id'] ?>">
                                                <button class="button small" type="submit">Retour</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </section>
            <?php endif; ?>

            <?php if ($user['role'] === 'directeur'): ?>
                <section class="panel report">
                    <div class="section-head">
                        <div>
                            <p class="eyebrow">Direction</p>
                            <h2>Rapport mensuel</h2>
                        </div>
                        <form method="get" class="month-form">
                            <input type="month" name="month" value="<?= $selectedMonth ?>">
                            <button class="button" type="submit">Afficher</button>
                        </form>
                    </div>

                    <div class="report-grid">
                        <article><span>Mois</span><strong><?= month_label($selectedMonth) ?></strong></article>
                        <article><span>Etudiants inscrits</span><strong><?= count($students) ?></strong></article>
                        <article><span>Emprunts du mois</span><strong><?= count($monthlyLoans) ?></strong></article>
                        <article><span>Retards actuels</span><strong><?= count($lateLoans) ?></strong></article>
                    </div>

                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Livre</th>
                                    <th>Etudiant</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($monthlyLoans as $loan): ?>
                                    <?php $book = find_book($books, $loan['book_id']); ?>
                                    <tr>
                                        <td><?= $loan['borrowed_at'] ?></td>
                                        <td><?= $book ? $book['title'] : 'Livre supprime' ?></td>
                                        <td><?= $loan['student_name'] ?></td>
                                        <td><?= $loan['status'] ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </section>
            <?php endif; ?>
        <?php endif; ?>
    </main>
</body>
</html>
