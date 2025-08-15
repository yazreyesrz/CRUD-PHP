<?php require __DIR__ . "/../layout/header.php"; ?>

<?php $isEdit = !empty($note['id']); ?>
<h1 class="h4 mb-3"><?= $isEdit ? "Editar nota" : "Nueva nota" ?></h1>

<?php if (!empty($error)): ?>
  <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="card shadow-sm">
  <div class="card-body">
    <form method="post" action="index.php?action=<?= $isEdit ? "update" : "store" ?>">
      <?php if ($isEdit): ?>
        <input type="hidden" name="id" value="<?= (int)$note['id'] ?>">
      <?php endif; ?>

      <div class="mb-3">
        <label class="form-label">Título</label>
        <input type="text" name="title" class="form-control" required
               value="<?= htmlspecialchars($note['title']) ?>">
      </div>

      <div class="mb-3">
        <label class="form-label">Contenido</label>
        <textarea name="content" class="form-control" rows="6" required><?= htmlspecialchars($note['content']) ?></textarea>
      </div>

      <div class="d-flex gap-2">
        <button class="btn btn-primary">
          <i class="fa-solid fa-floppy-disk"></i> Guardar
        </button>
        <a class="btn btn-light border" href="index.php">
          <i class="fa-solid fa-arrow-left"></i> Volver
        </a>
      </div>
    </form>
  </div>
</div>

<?php require __DIR__ . "/../layout/footer.php"; ?>
