<?php
require_once __DIR__ . '/functions.php';

startSession();
$pageTitle = 'Resource library';
$databaseError = '';
try {
    $pdo = db();
    $courses = $pdo->query('SELECT CourseID, CourseName FROM Course ORDER BY CourseName')->fetchAll();
    $categories = $pdo->query('SELECT CategoryID, CategoryName FROM ResourceCategory ORDER BY CategoryName')->fetchAll();
    $hasThumbnailFile = tableHasColumn($pdo, 'LearningResource', 'ThumbnailFile');
} catch (RuntimeException | PDOException $exception) {
    error_log($exception->getMessage());
    $pdo = null;
    $courses = [];
    $categories = [];
    $hasThumbnailFile = false;
    $databaseError = 'The database is currently unavailable. Start the MySQL tunnel at 127.0.0.1:3307 and set the DB_USER and DB_PASSWORD environment variables.';
}
$courseIds = array_map('intval', array_column($courses, 'CourseID'));
$categoryIds = array_map('intval', array_column($categories, 'CategoryID'));

if ($pdo === null) {
    include __DIR__ . '/header.php';
    ?>
    <main class="page-content">
      <div class="error-box" role="alert">
        <strong>Database setup required</strong>
        <p><?= e($databaseError) ?></p>
      </div>
    </main>
    <?php
    include __DIR__ . '/footer.php';
    exit;
}

$errors = [];
$flash = '';
$mode = 'list';
$formValues = [
    'ResourceID' => '',
    'ResourceName' => '',
    'Description' => '',
    'ResourceURL' => '',
    'CourseID' => '',
    'CategoryID' => '',
    'ThumbnailFile' => null,
];

if (isset($_GET['saved'])) {
    $flash = 'Resource saved successfully.';
} elseif (isset($_GET['deleted'])) {
    $flash = 'Resource deleted successfully.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if (!validCsrfToken($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Your form session expired. Please try again.';
    } elseif ($action === 'delete') {
        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
        if ($id === false || $id < 1) {
            $errors[] = 'The resource ID is invalid.';
        } else {
            try {
                $find = $pdo->prepare(
                    $hasThumbnailFile
                        ? 'SELECT ThumbnailFile FROM LearningResource WHERE ResourceID = :id'
                        : 'SELECT ResourceID FROM LearningResource WHERE ResourceID = :id'
                );
                $find->execute(['id' => $id]);
                $existing = $find->fetch();

                if ($existing === false) {
                    $errors[] = 'That resource no longer exists.';
                } else {
                    $delete = $pdo->prepare('DELETE FROM LearningResource WHERE ResourceID = :id');
                    $delete->execute(['id' => $id]);

                    if (!removeThumbnail($existing['ThumbnailFile'] ?? null)) {
                        error_log('Unable to remove thumbnail for deleted resource ' . $id);
                        $flash = 'Resource deleted, but its uploaded image could not be removed.';
                    } else {
                        header('Location: resources.php?deleted=1');
                        exit;
                    }
                }
            } catch (PDOException $exception) {
                error_log($exception->getMessage());
                $errors[] = 'The resource could not be deleted. Check the database connection and try again.';
            }
        }
    } elseif ($action === 'create' || $action === 'update') {
        $mode = $action === 'create' ? 'add' : 'edit';
        $formValues['ResourceID'] = inputString($_POST['id'] ?? '');
        $formValues['ResourceName'] = inputString($_POST['resource_name'] ?? '');
        $formValues['Description'] = inputString($_POST['description'] ?? '');
        $formValues['ResourceURL'] = inputString($_POST['resource_url'] ?? '');
        $formValues['CourseID'] = inputString($_POST['course_id'] ?? '');
        $formValues['CategoryID'] = inputString($_POST['category_id'] ?? '');

        $id = null;
        $existing = null;
        if ($action === 'update') {
            $id = filter_var($formValues['ResourceID'], FILTER_VALIDATE_INT);
            if ($id === false || $id < 1) {
                $errors[] = 'The resource ID is invalid.';
            } else {
                $find = $pdo->prepare(
                    $hasThumbnailFile
                        ? 'SELECT ThumbnailFile FROM LearningResource WHERE ResourceID = :id'
                        : 'SELECT ResourceID FROM LearningResource WHERE ResourceID = :id'
                );
                $find->execute(['id' => $id]);
                $existing = $find->fetch();
                if ($existing === false) {
                    $errors[] = 'That resource no longer exists.';
                } else {
                    $formValues['ThumbnailFile'] = $existing['ThumbnailFile'] ?? null;
                }
            }
        }

        if ($formValues['ResourceName'] === '' || strlen($formValues['ResourceName']) > 100) {
            $errors[] = 'Enter a resource title of no more than 100 characters.';
        }
        if ($formValues['Description'] === '' || strlen($formValues['Description']) > 255) {
            $errors[] = 'Enter a description of no more than 255 characters.';
        }
        $url = safeWebUrl($formValues['ResourceURL']);
        if ($url === null || strlen($formValues['ResourceURL']) > 500) {
            $errors[] = 'Enter a valid HTTP or HTTPS resource URL (maximum 500 characters).';
        }

        $categoryId = filter_var($formValues['CategoryID'], FILTER_VALIDATE_INT);
        if ($categoryId === false || !in_array((int) $categoryId, $categoryIds, true)) {
            $errors[] = 'Choose a valid resource category.';
        }

        $courseId = null;
        if ($formValues['CourseID'] !== '') {
            $courseId = filter_var($formValues['CourseID'], FILTER_VALIDATE_INT);
            if ($courseId === false || !in_array((int) $courseId, $courseIds, true)) {
                $errors[] = 'Choose a valid course or leave the course field blank.';
            }
        }

        if ($errors === []) {
            $newThumbnail = null;
            try {
                $uploadedThumbnail = $_FILES['thumbnail'] ?? [];
                if (!$hasThumbnailFile && is_array($uploadedThumbnail)
                    && (($uploadedThumbnail['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE)) {
                    throw new InvalidArgumentException(
                        'Image uploads require a ThumbnailFile column in LearningResource. Add that nullable column through phpMyAdmin, then try again.'
                    );
                }
                $newThumbnail = saveThumbnail($uploadedThumbnail);
                $thumbnail = $newThumbnail ?? ($formValues['ThumbnailFile'] ?: null);
                if ($action === 'create') {
                    if ($hasThumbnailFile) {
                        $save = $pdo->prepare(
                            'INSERT INTO LearningResource
                                (ResourceName, Description, ResourceURL, CourseID, CategoryID, ThumbnailFile)
                             VALUES (:name, :description, :url, :course_id, :category_id, :thumbnail)'
                        );
                    } else {
                        $save = $pdo->prepare(
                            'INSERT INTO LearningResource
                                (ResourceName, Description, ResourceURL, CourseID, CategoryID)
                             VALUES (:name, :description, :url, :course_id, :category_id)'
                        );
                    }
                } else {
                    if ($hasThumbnailFile) {
                        $save = $pdo->prepare(
                            'UPDATE LearningResource
                             SET ResourceName = :name, Description = :description, ResourceURL = :url,
                                 CourseID = :course_id, CategoryID = :category_id, ThumbnailFile = :thumbnail
                             WHERE ResourceID = :id'
                        );
                    } else {
                        $save = $pdo->prepare(
                            'UPDATE LearningResource
                             SET ResourceName = :name, Description = :description, ResourceURL = :url,
                                 CourseID = :course_id, CategoryID = :category_id
                             WHERE ResourceID = :id'
                        );
                    }
                }
                $save->bindValue(':name', $formValues['ResourceName']);
                $save->bindValue(':description', $formValues['Description']);
                $save->bindValue(':url', $formValues['ResourceURL']);
                $save->bindValue(':course_id', $courseId, $courseId === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
                $save->bindValue(':category_id', (int) $categoryId, PDO::PARAM_INT);
                if ($hasThumbnailFile) {
                    $save->bindValue(':thumbnail', $thumbnail, $thumbnail === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
                }
                if ($action === 'update') {
                    $save->bindValue(':id', $id, PDO::PARAM_INT);
                }
                $save->execute();

                if ($newThumbnail !== null && !removeThumbnail($formValues['ThumbnailFile'])) {
                    error_log('Unable to remove replaced thumbnail for resource ' . ($id ?? 'new'));
                    $flash = 'Resource saved, but its previous uploaded image could not be removed.';
                    $formValues['ThumbnailFile'] = $newThumbnail;
                } else {
                    header('Location: resources.php?saved=1');
                    exit;
                }
            } catch (PDOException $exception) {
                if ($newThumbnail !== null) {
                    removeThumbnail($newThumbnail);
                }
                error_log($exception->getMessage());
                $errors[] = 'The resource could not be saved. Check the database connection and that LearningResource has a ThumbnailFile column.';
            } catch (InvalidArgumentException | RuntimeException $exception) {
                if ($newThumbnail !== null) {
                    removeThumbnail($newThumbnail);
                }
                $errors[] = $exception->getMessage();
            }
        }
    } else {
        $errors[] = 'The requested action is not valid.';
    }
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' && ($_GET['action'] ?? '') === 'add') {
    $mode = 'add';
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' && ($_GET['action'] ?? '') === 'edit') {
    $mode = 'edit';
    $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
    if ($id === false || $id < 1) {
        $errors[] = 'The resource ID is invalid.';
        $mode = 'list';
    } else {
        $find = $pdo->prepare('SELECT * FROM LearningResource WHERE ResourceID = :id');
        $find->execute(['id' => $id]);
        $resource = $find->fetch();
        if ($resource === false) {
            $errors[] = 'That resource could not be found.';
            $mode = 'list';
        } else {
            $formValues = $resource;
        }
    }
}

$search = inputString($_GET['q'] ?? '');
if (strlen($search) > 100) {
    $errors[] = 'Search terms must be no more than 100 characters.';
    $search = substr($search, 0, 100);
}

$selectedCourse = '';
if (isset($_GET['course_id']) && $_GET['course_id'] !== '' && !is_string($_GET['course_id'])) {
    $errors[] = 'The selected course filter is invalid.';
} elseif (isset($_GET['course_id']) && $_GET['course_id'] !== '') {
    $selectedCourse = (string) filter_var($_GET['course_id'], FILTER_VALIDATE_INT);
    if ($selectedCourse === '' || $selectedCourse === '0' || !in_array((int) $selectedCourse, $courseIds, true)) {
        $errors[] = 'The selected course filter is invalid.';
        $selectedCourse = '';
    }
}

$selectedCategory = '';
if (isset($_GET['category_id']) && $_GET['category_id'] !== '' && !is_string($_GET['category_id'])) {
    $errors[] = 'The selected category filter is invalid.';
} elseif (isset($_GET['category_id']) && $_GET['category_id'] !== '') {
    $selectedCategory = (string) filter_var($_GET['category_id'], FILTER_VALIDATE_INT);
    if ($selectedCategory === '' || $selectedCategory === '0' || !in_array((int) $selectedCategory, $categoryIds, true)) {
        $errors[] = 'The selected category filter is invalid.';
        $selectedCategory = '';
    }
}

$conditions = [];
$parameters = [];
if ($search !== '') {
    $conditions[] = '(lr.ResourceName LIKE :name_search OR lr.Description LIKE :description_search)';
    $parameters['name_search'] = '%' . $search . '%';
    $parameters['description_search'] = '%' . $search . '%';
}
if ($selectedCourse !== '') {
    $conditions[] = 'lr.CourseID = :course_filter';
    $parameters['course_filter'] = (int) $selectedCourse;
}
if ($selectedCategory !== '') {
    $conditions[] = 'lr.CategoryID = :category_filter';
    $parameters['category_filter'] = (int) $selectedCategory;
}
$where = $conditions === [] ? '' : ' WHERE ' . implode(' AND ', $conditions);

$count = $pdo->prepare('SELECT COUNT(*) FROM LearningResource lr' . $where);
$count->execute($parameters);
$totalResources = (int) $count->fetchColumn();
$perPage = 10;
$totalPages = max(1, (int) ceil($totalResources / $perPage));
$page = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT);
if ($page === false || $page < 1) {
    $page = 1;
}
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$list = $pdo->prepare(
    'SELECT lr.ResourceID, lr.ResourceName, lr.Description, lr.ResourceURL, lr.CourseID,
            lr.CategoryID, ' . ($hasThumbnailFile ? 'lr.ThumbnailFile' : 'NULL AS ThumbnailFile') . ', c.CourseName, rc.CategoryName
     FROM LearningResource lr
     LEFT JOIN Course c ON c.CourseID = lr.CourseID
     INNER JOIN ResourceCategory rc ON rc.CategoryID = lr.CategoryID'
     . $where .
    ' ORDER BY lr.ResourceID DESC LIMIT :limit OFFSET :offset'
);
foreach ($parameters as $name => $value) {
    $list->bindValue(':' . $name, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
}
$list->bindValue(':limit', $perPage, PDO::PARAM_INT);
$list->bindValue(':offset', $offset, PDO::PARAM_INT);
$list->execute();
$resources = $list->fetchAll();

$pageTitle = 'Resource library';
include __DIR__ . '/header.php';
?>
<main class="page-content">
  <?php if ($databaseError !== ''): ?>
    <div class="error-box" role="alert">
      <strong>Database setup required</strong>
      <p><?= e($databaseError) ?></p>
    </div>
  <?php endif; ?>
  <section class="page-intro resource-intro">
    <div>
      <p class="eyebrow">Learn beyond the lesson</p>
      <h1>Resource library</h1>
      <p>Search free learning material, filter by course or category, and save useful links for later.</p>
    </div>
    <a class="btn" href="crud/add.php">Add a resource</a>
  </section>

  <?php if ($flash !== ''): ?>
    <p class="notice" role="status"><?= e($flash) ?></p>
  <?php endif; ?>
  <?php if ($errors !== []): ?>
    <div class="error-box" role="alert">
      <p>Please review the following:</p>
      <ul>
        <?php foreach ($errors as $error): ?>
          <li><?= e($error) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <?php if ($mode === 'add' || $mode === 'edit'): ?>
    <section class="form-panel" aria-labelledby="resource-form-heading">
      <div class="section-heading">
        <div>
          <p class="eyebrow"><?= $mode === 'edit' ? 'Update the details' : 'Share something useful' ?></p>
          <h2 id="resource-form-heading"><?= $mode === 'edit' ? 'Edit resource' : 'Add a resource' ?></h2>
        </div>
        <a class="text-link" href="resources.php">Cancel</a>
      </div>
      <form method="post" enctype="multipart/form-data" class="resource-form">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <input type="hidden" name="action" value="<?= $mode === 'edit' ? 'update' : 'create' ?>">
        <?php if ($mode === 'edit'): ?>
          <input type="hidden" name="id" value="<?= e($formValues['ResourceID']) ?>">
        <?php endif; ?>
        <div class="form-grid">
          <label>
            Resource title
            <input type="text" name="resource_name" maxlength="100" required value="<?= e($formValues['ResourceName'] ?? '') ?>">
          </label>
          <label>
            Resource URL
            <input type="url" name="resource_url" maxlength="500" required value="<?= e($formValues['ResourceURL'] ?? '') ?>">
          </label>
          <label>
            Category
            <select name="category_id" required>
              <option value="">Choose a category</option>
              <?php foreach ($categories as $category): ?>
                <option value="<?= e($category['CategoryID']) ?>"<?= (string) ($formValues['CategoryID'] ?? '') === (string) $category['CategoryID'] ? ' selected' : '' ?>>
                  <?= e($category['CategoryName']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </label>
          <label>
            Course <span class="optional">(optional)</span>
            <select name="course_id">
              <option value="">All courses</option>
              <?php foreach ($courses as $course): ?>
                <option value="<?= e($course['CourseID']) ?>"<?= (string) ($formValues['CourseID'] ?? '') === (string) $course['CourseID'] ? ' selected' : '' ?>>
                  <?= e($course['CourseName']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </label>
          <label class="form-wide">
            Description
            <textarea name="description" rows="4" maxlength="255" required><?= e($formValues['Description'] ?? '') ?></textarea>
          </label>
          <label class="form-wide">
            Thumbnail image <span class="optional">(JPG, PNG, or WEBP; max 2 MB)</span>
            <input type="file" name="thumbnail" accept="image/jpeg,image/png,image/webp">
          </label>
        </div>
        <?php if (thumbnailUrl($formValues['ThumbnailFile'] ?? null) !== null): ?>
          <p class="current-image">Current uploaded image: <img src="<?= e(thumbnailUrl($formValues['ThumbnailFile'])) ?>" alt="Current resource thumbnail"></p>
        <?php endif; ?>
        <button class="btn" type="submit"><?= $mode === 'edit' ? 'Save changes' : 'Create resource' ?></button>
      </form>
    </section>
  <?php endif; ?>

  <section aria-labelledby="resource-list-heading">
    <div class="section-heading">
      <div>
        <p class="eyebrow"><?= e((string) $totalResources) ?> resources</p>
        <h2 id="resource-list-heading">Find your next useful link</h2>
      </div>
    </div>

    <form method="get" action="resources.php" class="filter-form">
      <label class="search-field">
        Search
        <input type="search" name="q" maxlength="100" value="<?= e($search) ?>" placeholder="Search titles and descriptions">
      </label>
      <label>
        Course
        <select name="course_id">
          <option value="">All courses</option>
          <?php foreach ($courses as $course): ?>
            <option value="<?= e($course['CourseID']) ?>"<?= $selectedCourse === (string) $course['CourseID'] ? ' selected' : '' ?>>
              <?= e($course['CourseName']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </label>
      <label>
        Category
        <select name="category_id">
          <option value="">All categories</option>
          <?php foreach ($categories as $category): ?>
            <option value="<?= e($category['CategoryID']) ?>"<?= $selectedCategory === (string) $category['CategoryID'] ? ' selected' : '' ?>>
              <?= e($category['CategoryName']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </label>
      <div class="filter-actions">
        <button class="btn" type="submit">Apply filters</button>
        <a class="text-link" href="resources.php">Clear</a>
      </div>
    </form>

    <?php if ($resources === []): ?>
      <p class="empty-state">No resources match those filters. Try a different search or add a resource.</p>
    <?php else: ?>
      <div class="resource-grid">
        <?php foreach ($resources as $resource): ?>
          <?php
            $image = thumbnailUrl($resource['ThumbnailFile']) ?? 'Photos/freeAccess.jpeg';
            $resourceUrl = safeWebUrl($resource['ResourceURL']);
          ?>
          <article class="resource-card">
            <img class="resource-thumbnail" src="<?= e($image) ?>" alt="">
            <div class="resource-card-content">
              <div class="resource-meta">
                <span class="tag"><?= e($resource['CategoryName']) ?></span>
                <?php if ($resource['CourseName'] !== null): ?>
                  <span><?= e($resource['CourseName']) ?></span>
                <?php endif; ?>
              </div>
              <h3><?= e($resource['ResourceName']) ?></h3>
              <p><?= e($resource['Description']) ?></p>
              <?php if ($resourceUrl !== null): ?>
                <a class="text-link" href="<?= e($resourceUrl) ?>" target="_blank" rel="noopener noreferrer">Open resource <span aria-hidden="true">&rarr;</span></a>
              <?php else: ?>
                <p class="muted">No valid web link is available.</p>
              <?php endif; ?>
              <div class="resource-actions">
                <a href="crud/edit.php?id=<?= e($resource['ResourceID']) ?>">Edit</a>
                <a href="crud/delete.php?id=<?= e($resource['ResourceID']) ?>">Delete</a>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>

      <?php if ($totalPages > 1): ?>
        <?php
          $query = ['q' => $search, 'course_id' => $selectedCourse, 'category_id' => $selectedCategory];
          $query = array_filter($query, static fn ($value): bool => $value !== '');
        ?>
        <nav class="pagination" aria-label="Resource pages">
          <?php if ($page > 1): ?>
            <a href="resources.php?<?= e(http_build_query($query + ['page' => $page - 1])) ?>">&larr; Previous</a>
          <?php endif; ?>
          <span>Page <?= e((string) $page) ?> of <?= e((string) $totalPages) ?></span>
          <?php if ($page < $totalPages): ?>
            <a href="resources.php?<?= e(http_build_query($query + ['page' => $page + 1])) ?>">Next &rarr;</a>
          <?php endif; ?>
        </nav>
      <?php endif; ?>
    <?php endif; ?>
  </section>
</main>
<?php include __DIR__ . '/footer.php'; ?>
