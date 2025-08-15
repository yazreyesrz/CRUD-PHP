<?php require __DIR__ . "/../layout/header.php"; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h4 m-0">Notas</h1>
  <a href="index.php?action=create" class="btn btn-primary">
    <i class="fa-solid fa-plus"></i> Nueva nota
  </a>
</div>

<?php if (!empty($_GET['msg'])): ?>
  <?php
    $msgs = [
      'created' => ['success','Nota creada correctamente.'],
      'updated' => ['success','Nota actualizada.'],
      'deleted' => ['warning','Nota eliminada.']
    ];
    [$type, $text] = $msgs[$_GET['msg']] ?? ['info','Acción realizada.'];
  ?>
  <div class="alert alert-<?= $type ?>"><?= htmlspecialchars($text) ?></div>
<?php endif; ?>

<?php if (empty($notes)): ?>
  <div class="text-center text-muted py-5">
    <i class="fa-regular fa-face-smile-beam fa-2x mb-2"></i>
    <p class="mb-0">No hay notas aún. ¡Crea la primera!</p>
  </div>
<?php else: ?>
  <div class="card shadow-sm">
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th>#</th>
            <th>Título</th>
            <th>Contenido</th>
            <th>Creada</th>
            <th class="text-end">Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($notes as $n): ?>
            <tr>
              <td><?= (int)$n['id'] ?></td>
              <td class="fw-semibold"><?= htmlspecialchars($n['title']) ?></td>
              <td class="text-muted"><?= nl2br(htmlspecialchars(mb_strimwidth($n['content'], 0, 80, '…'))) ?></td>
              <td><span class="badge text-bg-secondary"><?= htmlspecialchars($n['created_at']) ?></span></td>
              <td class="text-end">
                <a class="btn btn-sm btn-outline-secondary" href="index.php?action=edit&id=<?= (int)$n['id'] ?>">
                  <i class="fa-solid fa-pen-to-square"></i>
                </a>
                <a class="btn btn-sm btn-outline-danger" 
                   href="index.php?action=destroy&id=<?= (int)$n['id'] ?>"
                   onclick="return confirm('¿Eliminar esta nota?');">
                  <i class="fa-solid fa-trash"></i>
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
<?php endif; ?>

<?php require __DIR__ . "/../layout/footer.php"; ?>
