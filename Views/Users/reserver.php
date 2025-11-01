<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<?php if (!empty($successMessage)): ?>
    <div class="alert alert-success">
        <p><?= htmlspecialchars($successMessage) ?></p>
    </div>
<?php endif; ?>

<?php if (!empty($offre) && is_array($offre)): ?>
    <section class="reservation-details">
        <h1>Détails de la réservation pour : <?= htmlspecialchars($offre['titre']) ?></h1>
        <p>Lieu : <?= htmlspecialchars($offre['lieu']) ?>, <?= htmlspecialchars($offre['pays']) ?></p>
        <p>Places disponibles : <?= htmlspecialchars($offre['places_disponibles']) ?></p>
        <?php if (!empty($offre['description'])): ?>
            <p><?= nl2br(htmlspecialchars($offre['description'])) ?></p>
        <?php endif; ?>

        <?php $placesDisponibles = isset($offre['places_disponibles']) ? (int) $offre['places_disponibles'] : 1; ?>
        <form method="POST" class="reservation-form">
            <label for="nombre_places">Nombre de places à réserver :</label>
            <input
                type="number"
                name="nombre_places"
                id="nombre_places"
                required
                min="1"
                max="<?= max(1, $placesDisponibles) ?>"
                value="<?= isset($_POST['nombre_places']) ? htmlspecialchars((string) $_POST['nombre_places']) : '' ?>"
            >

            <button type="submit" name="btnReserver">Réserver</button>
        </form>
    </section>
<?php else: ?>
    <p>Impossible d'afficher les détails de l'offre.</p>
<?php endif; ?>
