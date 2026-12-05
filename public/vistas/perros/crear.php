<?php
$escapar = static fn (string $valor): string => htmlspecialchars($valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<a class="back-link" href="?pagina=mis-perros">Volver a Mis perros</a>
<div class="dashboard-card pet-create">
    <form class="form" method="post" action="?pagina=mis-perros&amp;accion=crear">
        <input type="hidden" name="csrf" value="<?= $escapar($_SESSION['csrf_crear_perro']) ?>">
        <?php if ($errorPerro !== null): ?>
            <p class="form-error" role="alert"><?= $escapar($errorPerro) ?></p>
        <?php endif; ?>
        <div class="form-row">
            <div class="form-field">
                <label class="form-label" for="perro-nombre">Nombre</label>
                <input class="form-input" id="perro-nombre" name="nombre" maxlength="100"
                    value="<?= $escapar($camposPerro['nombre']) ?>" required>
            </div>
            <div class="form-field">
                <label class="form-label" for="perro-fecha">Fecha de nacimiento (opcional)</label>
                <input class="form-input" id="perro-fecha" name="fecha_nacimiento" type="date"
                    min="1000-01-01" max="<?= date('Y-m-d') ?>" value="<?= $escapar($camposPerro['fecha_nacimiento']) ?>">
            </div>
        </div>
        <div class="form-row">
            <div class="form-field" id="filtro-raza" hidden>
                <label class="form-label" for="buscar-raza">Buscar raza</label>
                <input class="form-input" id="buscar-raza" type="search" autocomplete="off" aria-controls="perro-raza">
                <span class="form-help" id="resultado-razas" role="status"></span>
            </div>
            <div class="form-field">
                <label class="form-label" for="perro-raza">Raza</label>
                <select class="form-select" id="perro-raza" name="raza" required>
                    <option value="">Selecciona una raza</option>
                    <?php foreach (Perro::RAZAS as $raza): ?>
                        <option value="<?= $escapar($raza) ?>" <?= $camposPerro['raza'] === $raza ? 'selected' : '' ?>><?= $escapar($raza) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <button class="btn btn--primary" type="submit">Guardar perro</button>
    </form>
</div>
