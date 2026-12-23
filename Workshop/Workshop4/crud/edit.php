<?php
require_once __DIR__ . '/../connect.php';
require_once __DIR__ . '/../functions.php';

startSession();
$pageTitle = 'Edit resource';
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: ../resources.php');
    exit;
}
$stmt = $pdo->prepare('SELECT * FROM LearningResource WHERE ResourceID = :id');
$stmt->execute(['id' => $id]);
$resource = $stmt->fetch();
if (!$resource) exit('Record not found.');

$errors = [];
$title = $resource['ResourceName'];
$description = $resource['Description'];
$resourceUrl = $resource['ResourceURL'];
$courseId = $resource['CourseID'] === null ? null : (int) $resource['CourseID'];
$categoryId = (int) $resource['CategoryID'];
$hasThumbnailFile = tableHasColumn($pdo, 'LearningResource', 'ThumbnailFile');
$courses = $pdo->query('SELECT CourseID, CourseName FROM Course ORDER BY CourseName')->fetchAll();
$categories = $pdo->query('SELECT CategoryID, CategoryName FROM ResourceCategory ORDER BY CategoryName')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validCsrfToken($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Your form session expired. Please try again.';
    } else {
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $resourceUrl = trim($_POST['resource_url'] ?? '');
        $courseId = $_POST['course_id'] === '' ? null : filter_var($_POST['course_id'] ?? '', FILTER_VALIDATE_INT);
        $categoryId = filter_var($_POST['category_id'] ?? '', FILTER_VALIDATE_INT);
        if ($title === '' || mb_strlen($title) > 100) $errors[] = 'Title is required and must fit the title column.';
        if ($description === '' || mb_strlen($description) > 255) $errors[] = 'Description is required and must fit the description column.';
        if (safeWebUrl($resourceUrl) === null || mb_strlen($resourceUrl) > 500) $errors[] = 'Enter a valid HTTP or HTTPS resource URL.';
        if ($categoryId === false || $categoryId < 1) $errors[] = 'Please choose a valid category.';

        $thumbnailFile = null;
        $uploadedPath = null;
        $file = $_FILES['file'] ?? null;
        $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        $mime = null;
        if (!$hasThumbnailFile && $file !== null && ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $errors[] = 'Image uploads require a ThumbnailFile column in LearningResource.';
        }
        if ($hasThumbnailFile && $file !== null && ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) $errors[] = 'The upload failed. Please try again.';
            elseif (($file['size'] ?? 0) > 2 * 1024 * 1024) $errors[] = 'File is too large (maximum 2 MB).';
            else {
                $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
                if (!isset($allowed[$mime])) $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
            }
        }
        if (!$errors && $mime !== null) {
            $thumbnailFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
            $uploadedPath = __DIR__ . '/../uploads/' . $thumbnailFile;
            if (!move_uploaded_file($file['tmp_name'], $uploadedPath)) {
                $errors[] = 'The image could not be saved.';
                $uploadedPath = null;
                $thumbnailFile = null;
            }
        }
        if (!$errors) {
            try {
                $update = $pdo->prepare(
                    $hasThumbnailFile
                        ? 'UPDATE LearningResource
                           SET ResourceName = :title, Description = :description, ResourceURL = :url,
                               CourseID = :course, CategoryID = :category,
                               ThumbnailFile = COALESCE(:thumbnail, ThumbnailFile)
                           WHERE ResourceID = :id'
                        : 'UPDATE LearningResource
                           SET ResourceName = :title, Description = :description, ResourceURL = :url,
                               CourseID = :course, CategoryID = :category
                           WHERE ResourceID = :id'
                );
                $parameters = [
                    'title' => $title,
                    'description' => $description,
                    'url' => $resourceUrl,
                    'course' => $courseId,
                    'category' => $categoryId,
                    'id' => $id,
                ];
                if ($hasThumbnailFile) {
                    $parameters['thumbnail'] = $thumbnailFile;
                }
                $update->execute($parameters);
                if ($thumbnailFile !== null && !empty($resource['ThumbnailFile'])) {
                    $oldPath = __DIR__ . '/../uploads/' . basename($resource['ThumbnailFile']);
                    if (is_file($oldPath)) unlink($oldPath);
                }
                header('Location: ../resources.php?saved=1');
                exit;
            } catch (PDOException $exception) {
                if ($uploadedPath !== null && is_file($uploadedPath)) unlink($uploadedPath);
                error_log($exception->getMessage());
                $errors[] = 'The record could not be saved. Please try again.';
            }
        }
    }
}

include __DIR__ . '/../header.php';
?>
<main class="page-content">
  <section class="form-panel">
    <div class="section-heading"><div><p class="eyebrow">Update the details</p><h1>Edit resource</h1></div><a class="text-link" href="../resources.php">Cancel</a></div>
    <?php if ($errors): ?><div class="error-box"><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <form method="post" enctype="multipart/form-data" class="resource-form">
      <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
      <div class="form-grid">
        <label>Title<input type="text" name="title" maxlength="100" required value="<?= e($title) ?>"></label>
        <label>Resource URL<input type="url" name="resource_url" maxlength="500" required value="<?= e($resourceUrl) ?>"></label>
        <label>Category<select name="category_id" required><?php foreach ($categories as $category): ?><option value="<?= (int) $category['CategoryID'] ?>"<?= (int) $category['CategoryID'] === $categoryId ? ' selected' : '' ?>><?= e($category['CategoryName']) ?></option><?php endforeach; ?></select></label>
        <label>Course (optional)<select name="course_id"><option value="">All courses</option><?php foreach ($courses as $course): ?><option value="<?= (int) $course['CourseID'] ?>"<?= (int) $course['CourseID'] === $courseId ? ' selected' : '' ?>><?= e($course['CourseName']) ?></option><?php endforeach; ?></select></label>
        <label class="form-wide">Description<textarea name="description" rows="4" maxlength="255" required><?= e($description) ?></textarea></label>
        <label class="form-wide">Image (JPG, PNG or WEBP, maximum 2 MB)<input type="file" name="file" accept="image/jpeg,image/png,image/webp"></label>
      </div>
      <?php if (thumbnailUrl($resource['ThumbnailFile'] ?? null)): ?><p class="current-image">Current image: <img src="<?= e(thumbnailUrl($resource['ThumbnailFile'])) ?>" alt="Current resource thumbnail"></p><?php endif; ?>
      <button class="btn" type="submit">Save changes</button>
    </form>
  </section>
</main>
<?php include __DIR__ . '/../footer.php'; ?>
