<?php
session_start();
require __DIR__ . '/../config/database.php';

// search
$q      = trim((string) filter_input(INPUT_GET, 'q'));
$type   = filter_input(INPUT_GET, 'type', FILTER_VALIDATE_INT) ?: null;
$tagId  = filter_input(INPUT_GET, 'tag', FILTER_VALIDATE_INT) ?: null;
$niveau = (string) filter_input(INPUT_GET, 'niveau');
$age    = filter_input(INPUT_GET, 'age', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: null;

$niveaux = ['beginner' => 'Débutant', 'intermediate' => 'Intermédiaire', 'advanced' => 'Avancé'];
$types = $pdo->query('SELECT id, name FROM activity_types ORDER BY name')->fetchAll();
$tags  = $pdo->query('SELECT id, name FROM tags ORDER BY name')->fetchAll();

$where  = ['s.session_date >= CURDATE()'];
$params = [];
if ($q !== '') {
    $where[] = 's.title LIKE ?';
    $params[] = '%' . addcslashes($q, '%_\\') . '%';
}
if ($type) {
    $where[] = 's.type_id = ?';
    $params[] = $type;
}
if ($tagId) {
    $where[] = 'EXISTS (SELECT 1 FROM session_tag f WHERE f.session_id = s.id AND f.tag_id = ?)';
    $params[] = $tagId;
}
if (isset($niveaux[$niveau])) {
    $where[] = 's.level = ?';
    $params[] = $niveau;
}
if ($age) {
    $where[] = 's.minimum_age <= ?';
    $params[] = $age;
}
$filtre = count($where) > 1;

$stmt = $pdo->prepare("
    SELECT s.*, t.name AS type_name, GROUP_CONCAT(tg.name ORDER BY tg.name SEPARATOR ',') AS tags,
        s.capacity - (
            SELECT COALESCE(SUM(rs.quantity), 0)
            FROM reservation_session rs
            JOIN reservations r ON r.id = rs.reservation_id
            WHERE rs.session_id = s.id AND r.status IN ('confirmed', 'completed')
        ) AS places_restantes
    FROM sessions s
    JOIN activity_types t ON t.id = s.type_id
    LEFT JOIN session_tag st ON st.session_id = s.id
    LEFT JOIN tags tg ON tg.id = st.tag_id
    WHERE " . implode(' AND ', $where) . "
    GROUP BY s.id
    ORDER BY s.session_date ASC, s.start_time ASC
");
$stmt->execute($params);
$sessions = $stmt->fetchAll();

// Message flash
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

// role authentication
$isAdmin = true;

// Les links et boutons à venir s'affichent dès que leur fichier existe
$reservable = is_file(__DIR__ . '/../reservations/add.php');
$links = [
    'types/index.php' => 'Types d’activité',
    'tags/index.php' => 'Tags',
    'reservations/index.php' => 'Ma réservation',
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AstroNight</title>
    <style>
        :root {
            color-scheme: dark;
            --bg: #050304;
            --panel: rgba(28,17,16,.82);
            --line: #4a2f29;
            --text: #fff0e8;
            --muted: #c9a79a;
            --accent: #ffb38a;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            padding: 2rem 1.25rem;
            font-family: system-ui, sans-serif;
            line-height: 1.5;
            color: var(--text);
            background: var(--bg);
        }

        #logo {
            display: flex;
            justify-content: center;
            padding-bottom: 1rem; 
            img {
                width: 15rem;
            }
        }
        /* bg animations */
        .sky { position: fixed; inset: 0; z-index: -1; overflow: hidden; pointer-events: none; }
        .sky::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image:
                radial-gradient(1.5px 1.5px at 40px 60px, #ffd9c4, transparent),
                radial-gradient(1px 1px at 180px 140px, #fff, transparent),
                radial-gradient(1px 1px at 110px 230px, #ffb38a, transparent);
            background-size: 260px 260px;
            animation: twinkle 4s ease-in-out infinite alternate;
        }
        .fall {
            position: absolute;
            top: -10vh;
            width: 120px;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--accent));
            opacity: 0;
            animation: fall 7s linear infinite;
        }
        .fall:nth-child(1) { left: 20%; }
        .fall:nth-child(2) { left: 45%; animation-delay: 2s; }
        .fall:nth-child(3) { left: 70%; animation-delay: 4.5s; }
        .fall:nth-child(4) { left: 95%; animation-delay: 1s; animation-duration: 9s; }
        .orbit { position: absolute; border-radius: 50%; }
        .orbit { bottom: -180px; right: -180px; width: 420px; height: 420px; border: 1px dashed var(--line); animation: spin 40s linear infinite; }
        .orbit::after { content: ""; position: absolute; top: 55px; left: 55px; width: 14px; height: 14px; border-radius: 50%; background: var(--accent); }
        @keyframes twinkle { from { opacity: .35; } to { opacity: .9; } }
        @keyframes fall {
            0% { transform: translate(0, 0) rotate(120deg); opacity: 0; }
            5% { opacity: 1; }
            35%, 100% { transform: translate(-60vh, 105vh) rotate(120deg); opacity: 0; }
        }
        @keyframes spin { to { transform: rotate(360deg); } }
        @media (prefers-reduced-motion: reduce) { .sky::before, .fall, .orbit { animation: none; } }

        main { max-width: 46rem; margin: 0 auto; }
        header, .row, nav, .filters, .actions { display: flex; flex-wrap: wrap; gap: .75rem 1.25rem; }
        header, .row { justify-content: space-between; align-items: center; }
        header { margin-bottom: 1.5rem; }
        h1 { font-size: 2rem; font-weight: 600; }
        h2 { font-size: 1.15rem; font-weight: 600; }
        a, summary { color: var(--accent); }
        .muted, dt { color: var(--muted); }
        .message { padding: .75rem 1rem; margin-bottom: 1rem; border: 1px solid var(--accent); border-radius: .5rem; }
        .filters { margin-bottom: 1.5rem; align-items: center; }
        input, select, button { font: inherit; color: var(--text); background: var(--panel); border: 1px solid var(--line); border-radius: .4rem; padding: .35rem .6rem; }
        button { cursor: pointer; }
        .seance { padding: 1.5rem 0; border-top: 1px solid var(--line); }
        .complet { color: var(--bg); background: var(--accent); border-radius: 99px; padding: 0 .6rem; font-size: .85rem; }
        .tags { display: flex; flex-wrap: wrap; gap: .4rem; margin-top: .6rem; list-style: none; }
        .tags li { padding: 0 .6rem; border: 1px solid var(--line); border-radius: 99px; font-size: .85rem; }
        details { margin-top: .9rem; }
        summary { cursor: pointer; }
        details p { margin: .75rem 0; }
        dl { display: grid; grid-template-columns: max-content 1fr; gap: .25rem 1.5rem; }
        .actions { margin-top: .9rem; align-items: center; }
        .actions input { width: 5rem; }
        .edit { color: #008B8B}
        .delete { border: 0; background: none; color: #be2525; text-decoration: underline; padding: 0; }
    </style>
</head>
<body>
    <div class="sky" aria-hidden="true">
        <span class="fall"></span><span class="fall"></span><span class="fall"></span><span class="fall"></span>
        <span class="planet"></span><span class="moon"></span><span class="orbit"></span>
    </div>
    <main>
        <div id="logo">
            <img src="../assets/astronight-logo.png" alt="astronight logo" class="width: ">
        </div>
        <header>
            <h1>Sessions</h1>
            <nav>
                <?php foreach ($links as $fichier => $libelle): ?>
                    <?php if (is_file(__DIR__ . '/../' . $fichier) && ($isAdmin || $fichier === 'reservations/index.php')): ?>
                        <a href="../<?= $fichier ?>"><?= $libelle ?></a>
                    <?php endif; ?>
                <?php endforeach; ?>
                <?php if ($isAdmin): ?>
                    <a href="create.php">Add session</a>
                <?php endif; ?>
            </nav>
        </header>

        <?php if ($flash): ?>
            <p class="message" role="status"><?= htmlspecialchars($flash) ?></p>
        <?php endif; ?>

        <form class="filters" method="get">
            <input type="search" name="q" placeholder="Title" aria-label="Rechercher par titre" value="<?= htmlspecialchars($q) ?>">
            <select name="type" aria-label="Type d’activité">
                <option value="">All types</option>
                <?php foreach ($types as $t): ?>
                    <option value="<?= (int) $t['id'] ?>" <?= $type === (int) $t['id'] ? 'selected' : '' ?>><?= htmlspecialchars($t['name']) ?></option>
                <?php endforeach; ?>
            </select>
            <select name="tag" aria-label="Tag">
                <option value="">All tags</option>
                <?php foreach ($tags as $t): ?>
                    <option value="<?= (int) $t['id'] ?>" <?= $tagId === (int) $t['id'] ? 'selected' : '' ?>><?= htmlspecialchars($t['name']) ?></option>
                <?php endforeach; ?>
            </select>
            <select name="niveau" aria-label="Niveau">
                <option value="">All levels</option>
                <?php foreach ($niveaux as $valeur => $libelle): ?>
                    <option value="<?= $valeur ?>" <?= $niveau === $valeur ? 'selected' : '' ?>><?= $libelle ?></option>
                <?php endforeach; ?>
            </select>
            <input type="number" name="age" min="1" placeholder="Age" aria-label="Votre âge" value="<?= $age ?>">
            <button type="submit">Filter</button>
            <?php if ($filtre): ?>
                <a href="index.php">Reset</a>
            <?php endif; ?>
        </form>

        <?php if (empty($sessions)): ?>
            <p class="muted"><?= $filtre ? 'No session corresponds to your search.' : 'No sessions are currently available.' ?></p>
        <?php else: ?>
            <?php foreach ($sessions as $s): ?>
                <?php $places = max(0, (int) $s['places_restantes']); ?>
                <article class="seance">
                    <div class="row">
                        <h2>
                            <?= htmlspecialchars($s['title']) ?>
                            <?php if ($places === 0): ?>
                                <span class="complet">Complet</span>
                            <?php endif; ?>
                        </h2>
                        <strong><?= number_format($s['price'], 2) ?> DH</strong>
                    </div>
                    <p class="muted">
                        <?= date('d/m/Y', strtotime($s['session_date'])) ?> à <?= date('H:i', strtotime($s['start_time'])) ?>,
                        <?= htmlspecialchars($s['type_name']) ?>
                    </p>
                    <ul class="tags">
                        <?php foreach (array_filter(explode(',', $s['tags'] ?? '')) as $tag): ?>
                            <li><?= htmlspecialchars($tag) ?></li>
                        <?php endforeach; ?>
                    </ul>

                    <details>
                        <summary>Details</summary>
                        <p><?= htmlspecialchars($s['description']) ?></p>
                        <dl>
                            <dt>Durée</dt>
                            <dd><?= (int) $s['duration'] ?> min</dd>
                            <dt>Niveau</dt>
                            <dd><?= htmlspecialchars($niveaux[$s['level']] ?? $s['level']) ?></dd>
                            <dt>Âge minimum</dt>
                            <dd><?= (int) $s['minimum_age'] ?> ans</dd>
                            <dt>Équipement fourni</dt>
                            <dd><?= htmlspecialchars($s['equipment']) ?></dd>
                            <dt>Places restantes</dt>
                            <dd><?= $places ?> sur <?= (int) $s['capacity'] ?></dd>
                        </dl>
                    </details>

                    <div class="actions">
                        <?php if ($reservable && $places > 0): ?>
                            <form action="../reservations/add.php" method="post">
                                <input type="hidden" name="id" value="<?= (int) $s['id'] ?>">
                                <input type="number" name="quantite" value="1" min="1" max="<?= $places ?>" aria-label="Nombre de places">
                                <button type="submit">Reserve</button>
                            </form>
                        <?php endif; ?>
                        <?php if ($isAdmin): ?>
                            <a class="edit" href="edit.php?id=<?= (int) $s['id'] ?>">Edit</a>
                            <form action="delete.php" method="post" onsubmit="return confirm('Supprimer cette séance ?');">
                                <input type="hidden" name="id" value="<?= (int) $s['id'] ?>">
                                <button class="delete" type="submit">Delete</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </main>
</body>
</html>
