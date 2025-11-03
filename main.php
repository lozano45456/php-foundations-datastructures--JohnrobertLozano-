<?php
function loadBooks() {
    $path = __DIR__ . '/books.json';
    if (!file_exists($path)) return [];
    $json = file_get_contents($path);
    return json_decode($json, true);
}

class Node {
    public $data;
    public $left;
    public $right;
    public function __construct($data) { $this->data = $data; $this->left = $this->right = null; }
}

class BST {
    public $root;
    public function __construct() { $this->root = null; }
    public function insert($data) { $this->root = $this->insertRec($this->root, $data); }
    private function insertRec($root, $data) {
        if ($root === null) return new Node($data);
        if (strcasecmp($data['title'], $root->data['title']) < 0) $root->left = $this->insertRec($root->left, $data);
        else $root->right = $this->insertRec($root->right, $data);
        return $root;
    }
    public function inorder($root, &$res) {
        if ($root !== null) {
            $this->inorder($root->left, $res);
            $res[] = $root->data;
            $this->inorder($root->right, $res);
        }
    }
}

class HashTable {
    private $table;
    public function __construct() { $this->table = []; }
    private function hash($key) { return crc32(strtolower($key)) % 50; }
    public function insert($key, $value) {
        $index = $this->hash($key);
        $this->table[$index][] = $value;
    }
    public function search($key) {
        $index = $this->hash($key);
        if (isset($this->table[$index])) {
            foreach ($this->table[$index] as $item) {
                if (strcasecmp($item['title'], $key) == 0) return $item;
            }
        }
        return null;
    }
}

function countBooksRecursively($books) {
    if (empty($books)) return 0;
    array_pop($books);
    return 1 + countBooksRecursively($books);
}

$books = loadBooks();
$bst = new BST();
$hash = new HashTable();
foreach ($books as $book) {
    $bst->insert($book);
    $hash->insert($book['title'], $book);
}

// Determine which books to show
$resultBooks = [];
if (isset($_GET['view'])) {
    $view = $_GET['view'];
    if ($view == 'bst') $bst->inorder($bst->root, $resultBooks);
    elseif ($view == 'hash' && isset($_GET['search'])) {
        $searchKey = $_GET['search'];
        $b = $hash->search($searchKey);
        if ($b) $resultBooks[] = $b;
    } elseif ($view == 'recursive') {
        $total = countBooksRecursively($books);
        $resultBooks = $books;
    } else $resultBooks = $books;
} else $resultBooks = $books;

// Randomize the books
shuffle($resultBooks);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Library Mini System v8</title>
<style>
body {
    background: #0a0a0f;
    color: #e0e0e0;
    font-family: 'Poppins', sans-serif;
    margin: 0;
    padding: 0;
}
header {
    background: linear-gradient(90deg, #00e0ff, #ff00ff);
    padding: 20px;
    text-align: center;
    color: #fff;
    font-weight: bold;
    font-size: 1.8em;
    letter-spacing: 2px;
    text-transform: uppercase;
    text-shadow: 0 0 8px #0ff, 0 0 12px #f0f;
}
.container { width: 95%; margin: 30px auto; }
.nav { display: flex; justify-content: center; gap: 15px; margin-bottom: 25px; flex-wrap: wrap; }
.nav a {
    text-decoration: none;
    background: linear-gradient(135deg, #00e0ff, #ff00ff);
    color: #000;
    padding: 12px 25px;
    border-radius: 15px;
    font-weight: bold;
    transition: 0.3s;
    box-shadow: 0 0 10px #0ff, 0 0 20px #f0f;
}
.nav a:hover { transform: scale(1.1); box-shadow: 0 0 20px #0ff, 0 0 30px #f0f; }

.search-box { text-align: center; margin-bottom: 35px; }
.search-box input {
    padding: 12px;
    width: 45%;
    border-radius: 10px;
    border: none;
    outline: none;
    font-size: 1em;
    background: #111;
    color: #fff;
    box-shadow: 0 0 5px #0ff inset;
}
.search-box button {
    padding: 12px 25px;
    border: none;
    border-radius: 10px;
    margin-left: 10px;
    background: linear-gradient(135deg, #ff00ff, #00e0ff);
    color: #000;
    font-weight: bold;
    cursor: pointer;
    box-shadow: 0 0 5px #0ff, 0 0 10px #f0f;
}
.search-box button:hover { transform: scale(1.05); }

.books {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
    gap: 25px;
}

.book {
    border-radius: 15px;
    overflow: hidden;
    background: #111;
    box-shadow: 0 0 15px #0ff3, 0 0 25px #f0f3 inset;
    transition: 0.3s;
    cursor: pointer;
    color: #fff;
    position: relative;
}
.book:hover { transform: scale(1.05); box-shadow: 0 0 25px #0ff, 0 0 35px #f0f inset; }
.book img {
    width: 100%;
    height: 280px;
    object-fit: cover;
    border-bottom: 2px solid #0ff;
}
.book-content {
    padding: 12px;
    background: linear-gradient(180deg, rgba(0,0,0,0.8), #111);
}
.book h3 { color: #ff0; margin: 8px 0; font-size: 1.2em; text-shadow: 0 0 6px #ff0; }
.book p { margin: 4px 0; font-size: 0.9em; }

footer {
    text-align: center;
    padding: 20px;
    color: #aaa;
    margin-top: 40px;
    border-top: 1px solid #222;
    text-shadow: 0 0 4px #0ff;
}

.modal-bg {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.9);
    justify-content: center;
    align-items: center;
    z-index: 50;
}
.modal {
    background: #111;
    border: 1px solid #ff00ff;
    padding: 30px;
    border-radius: 15px;
    width: 90%;
    max-width: 520px;
    color: #fff;
    box-shadow: 0 0 25px #ff00ff, 0 0 35px #0ff;
    position: relative;
}
.modal h2 { margin-top: 0; color: #0ff; text-shadow: 0 0 8px #0ff; }
.modal button.close {
    position: absolute;
    top: 12px;
    right: 12px;
    background: none;
    border: none;
    color: #ff0;
    font-size: 1.5em;
    cursor: pointer;
}
.modal a {
    display: inline-block;
    margin-top: 15px;
    padding: 12px 25px;
    background: linear-gradient(90deg, #ff00ff, #00e0ff);
    color: #000;
    font-weight: bold;
    text-decoration: none;
    border-radius: 10px;
    box-shadow: 0 0 10px #ff0, 0 0 20px #0ff;
}
</style>
</head>
<body>
<header>Library Mini System</header>
<div class="container">
    <div class="nav">
        <a href="?view=all">All Books</a>
        <a href="?view=bst">BST View</a>
        <a href="?view=recursive">Recursive View</a>
    </div>
    <div class="search-box">
        <form method="get">
            <input type="text" name="search" placeholder="Search by title...">
            <input type="hidden" name="view" value="hash">
            <button type="submit">Search</button>
        </form>
    </div>

    <div class="books">
        <?php if (!empty($resultBooks)): ?>
            <?php foreach ($resultBooks as $book): 
                $img = !empty($book['imageLink'])
                    ? $book['imageLink']
                    : 'https://upload.wikimedia.org/wikipedia/commons/thumb/a/ac/No_image_available.svg/480px-No_image_available.svg.png';
                $desc = htmlspecialchars($book['description'] ?? 'No description available');
                $link = htmlspecialchars($book['link'] ?? '#');
            ?>
                <div class="book" 
                     data-title="<?= htmlspecialchars($book['title']) ?>" 
                     data-author="<?= htmlspecialchars($book['author'] ?? 'Unknown') ?>"
                     data-genre="<?= htmlspecialchars($book['genre'] ?? 'N/A') ?>"
                     data-year="<?= htmlspecialchars($book['year'] ?? 'N/A') ?>"
                     data-desc="<?= $desc ?>"
                     data-link="<?= $link ?>">
                    <img src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($book['title']) ?>">
                    <div class="book-content">
                        <h3><?= htmlspecialchars($book['title']) ?></h3>
                        <p><strong>Author:</strong> <?= htmlspecialchars($book['author'] ?? 'Unknown') ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="text-align:center;">No books found.</p>
        <?php endif; ?>
    </div>
</div>

<div class="modal-bg" id="modal">
    <div class="modal">
        <button class="close" onclick="closeModal()">×</button>
        <h2 id="mTitle"></h2>
        <p><strong>Author:</strong> <span id="mAuthor"></span></p>
        <p><strong>Genre:</strong> <span id="mGenre"></span></p>
        <p><strong>Year:</strong> <span id="mYear"></span></p>
        <p id="mDesc"></p>
        <a id="mLink" href="#" target="_blank">Read Book</a>
    </div>
</div>

<script>
const books = document.querySelectorAll('.book');
const modal = document.getElementById('modal');
const mTitle = document.getElementById('mTitle');
const mAuthor = document.getElementById('mAuthor');
const mGenre = document.getElementById('mGenre');
const mYear = document.getElementById('mYear');
const mDesc = document.getElementById('mDesc');
const mLink = document.getElementById('mLink');

books.forEach(b => {
    b.addEventListener('click', () => {
        mTitle.textContent = b.dataset.title;
        mAuthor.textContent = b.dataset.author;
        mGenre.textContent = b.dataset.genre;
        mYear.textContent = b.dataset.year;
        mDesc.textContent = b.dataset.desc;
        mLink.href = b.dataset.link;
        modal.style.display = 'flex';
    });
});
function closeModal() { modal.style.display = 'none'; }
modal.addEventListener('click', e => { if (e.target === modal) closeModal(); });
</script>
</body>
</html>
