<?php
session_start();
require_once __DIR__ . '/../../model/database.php'; 
$db = new Database();

?>

<html lang="it">
    <?php require_once __DIR__ . '/components/head.php'; ?>
    <body>
        <?php require_once __DIR__ . '/components/navbar.php'; ?>

        <div id="div_titolo">
            <h1 class="titolo">Veggie Community</h1>
            <p id="sottotitolo">Ricette</p>
        </div>

        <div id="modifiche">
            <button onclick="location.href='aggiungi.php'">Aggiungi nuova</button>
        </div>

        <div id="tabella">
            <h2>Elenco Ricette</h2>
            <?php if (empty($ricette)): ?>
                <p>Nessuna ricetta presente.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Difficoltà</th>
                            <th>Tempo</th>
                            <th>Ingredienti</th>
                            <th>Autore</th>
                            <th>Azioni</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $utente_corrente = $_SESSION['username'] ?? null;
                        foreach ($ricette as $ricetta): 
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($ricetta['nome']) ?></td>
                            <td><?= htmlspecialchars($ricetta['difficolta'] ?? 'N/A') ?></td>
                            <td><?= htmlspecialchars($ricetta['ore'] ?? '0') . ':' . htmlspecialchars($ricetta['minuti'] ?? '00') ?></td>
                            <td><?= nl2br(htmlspecialchars($ricetta['ingredienti'])) ?></td>
                            <td><?= htmlspecialchars($ricetta['autore']) ?></td>
                            <td>
                                <?php 
                                // IMPLEMENTAZIONE MODULO 3/4: Mostra Modifica/Elimina solo se l'utente è l'autore
                                if ($utente_corrente && $utente_corrente === $ricetta['autore']): ?>
                                    <a href="modifica.php?nome=<?= urlencode($ricetta['nome']) ?>&autore=<?= urlencode($ricetta['autore']) ?>">Modifica</a> |
                                    <a href="elimina.php?nome=<?= urlencode($ricetta['nome']) ?>&autore=<?= urlencode($ricetta['autore']) ?>" 
                                       onclick="return confirm('Confermi l\'eliminazione di <?= addslashes($ricetta['nome']) ?>?')">Elimina</a>
                                <?php else: ?>
                                    Non modificabile
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
        <?php require_once __DIR__ . '/components/footer.php'; ?>
    </body>
</html>