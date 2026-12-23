<?php
require_once __DIR__ . '/../connect.php';
require_once __DIR__ . '/../functions.php';

startSession();
$pageTitle = 'Delete resource';
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: ../resources.php');
    exit;
}
$hasThumbnailFile = tableHasColumn($pdo, 'LearningResource', 'ThumbnailFile');
$stmt = $pdo->prepare(
    $hasThumbnailFile
        ? 'SELECT ResourceID, ResourceName, ThumbnailFile FROM LearningResource WHERE ResourceID = :id'
        : 'SELECT ResourceID, ResourceName FROM LearningResource WHERE ResourceID = :id'
);
$stmt->execute(['id' => $id]);
$resource = $stmt->fetch();
if (!$resource) exit('Record not found.');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validCsrfToken($_POST['csrf_token'] ?? null)) {
        $error = 'Your form session expired. Please try again.';
    } else {
        try {
            $del = $pdo->prepare('DELETE FROM LearningResource WHERE ResourceID = :id');
            $del->execute(['id' => $id]);
            if (!empty($resource['ThumbnailFile'])) {
                $path = __DIR__ . '/../uploads/' . basename($resource['ThumbnailFile']);
                if (is_file($path)) unlink($path);
            }
            header('Location: ../resources.php?deleted=1');
            exit;
        } catch (PDOException $exception) {
            error_log($exception->getMessage());
            $error = 'This record could not be deleted.';
        }
    }
}

include __DIR__ . '/../header.php';
?>
<main class="page-content">
  <section class="form-panel">
    <h1>Delete resource</h1>
    <?php if ($error): ?><p class="error-box"><?= e($error) ?></p><?php endif; ?>
    <p>Are you sure you want to delete <strong><?= e($resource['ResourceName']) ?></strong>?</p>
    <form method="post" class="resource-form">
      <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
      <div class="resource-actions"><button class="btn" type="submit">Yes, delete</button><a class="text-link" href="../resources.php">Cancel</a></div>
    </form>
  </section>
</main>
<?php include __DIR__ . '/../footer.php'; ?>
